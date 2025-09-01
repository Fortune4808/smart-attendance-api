<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Auth\Auth as AdminAuth;

Route::post('/admin/resetPassword', [AdminAuth::class, 'resetPassword']);
Route::post('/admin/resendOtp', [AdminAuth::class, 'resendOtp']);
Route::post('/admin/finishResetPassword', [AdminAuth::class, 'finishResetPassword']);
Route::post('/admin/login', [AdminAuth::class, 'login']);
