<?php

namespace App\Http\Controllers\Admin\Auth;

use Carbon\Carbon;
use App\Models\Admin\Staff;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Http\Resources\Admin\StaffResource;

class Auth extends Controller
{
    public function resetPassword(Request $request): JsonResponse
    {
        $incomingFields = $request->validate([
            'emailAddress' => 'required|email'
        ]);

        $user = Staff::where('emailAddress', $incomingFields['emailAddress'])->first();

        if ($user->statusId == 2) {
            return response()->json([
                'success' => false,
                'message' => 'Staff account has been suspended!'
            ], 403);
        }

        if ($user) {
            $otp = rand(100000, 999999);

            DB::table('password_reset_otp')->upsert([
                [
                    'userId' => $user['staffId'],
                    'otp' => $otp,
                    'expiryAt' => Carbon::now()->addMinutes(10),
                    'createdAt' => now(),
                ]
            ], ['userId'], ['otp', 'expiryAt']);
        }

        return response()->json([
            'success' => true,
            'message' => 'OTP successfully sent',
            'emailAddress' => $user['emailAddress'],
            'firstName' => $user['firstName'],
            'staffId' => $user['staffId'],
        ]);
    }

    public function resendOTP(Request $request): JsonResponse
    {
        $user = Staff::where('staffId', $request->staffId)->first();
        if ($user) {
            $otp = rand(100000, 999999);

            DB::table('password_reset_otp')->upsert([
                [
                    'userId' => $user['staffId'],
                    'otp' => $otp,
                    'expiryAt' => Carbon::now()->addMinutes(10),
                    'createdAt' => now(),
                ]
            ], ['userId'], ['otp', 'expiryAt']);
        }
        return response()->json([
            'success' => true,
            'message' => 'OTP successfully sent'
        ]);
    }

    public function finishResetPassword(Request $request): JsonResponse
    {
        $request->validate([
            'otp' => 'required|integer',
            'password' => 'required|min:8|confirmed'
        ]);

        $otp = DB::table('password_reset_otp')->where('userId', $request->staffId)->where('otp', $request->otp)->select('otp', 'expiryAt')->first();

        if (!$otp) {
            return response()->json([
                'success' => false,
                'message' => 'OTP is not valid'
            ], 403);
        }

        if (Carbon::now()->gt($otp->expiryAt)) {
            return response()->json([
                'success' => false,
                'message' => 'OTP has expired'
            ], 403);
        }

        $user = Staff::where('staffId', $request->staffId)->first();
        $user->password = Hash::make($request->password);
        $user->save();
        DB::table('password_reset_otp')->delete();

        return response()->json([
            'success' => true,
            'message' => 'Password reset successfully'
        ]);
    }

    public function login(Request $request): JsonResponse 
    {
        $request->validate([
            'emailAddress' => 'required|email',
            'password' => 'required'
        ]);

        $user = Staff::with(['gender', 'status', 'schoolData.school', 'schoolData.role'])->where('emailAddress', $request->emailAddress)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'The credentials provided are invalid.'
            ]);
        }

        if ($user->statusId==2){
            return response()->json([
                'success' => false,
                'message' => 'Staff account has been suspended!'
            ]);
        }

        $token = $user->createToken('admin-token')->plainTextToken; 

        return response()->json([
            'success' => true,
            'message' => 'Login successful.',
            'token' => $token,
            'data' => new StaffResource($user)
        ]);
    }
}
