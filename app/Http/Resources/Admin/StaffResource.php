<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StaffResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'staffId' => $this->staffId,
            'firstName' => $this->firstName,
            'middleName' => $this->middleName,
            'lastName' => $this->lastName,
            'emailAddress' => $this->emailAddress,
            'mobileNumber' => $this->mobileNumber,
            'gender' => [
                'genderId' => $this->gender?->id,
                'genderName' => $this->gender?->genderName,
            ],
            'status' => [
                'statusId' => $this->status?->id,
                'statusName' => $this->status?->statusName,
            ],
            'schoolData' => $this->schoolData->map(function ($item) {
                return [
                    'schoolId' => $item->school?->schoolId,
                    'schoolName' => $item->school?->schoolName,
                    'roleId' => $item->role?->id,
                    'roleName' => $item->role?->name,
                ];
            }),
            'primaryRole' => [
                'roleId' => $this->roles->first()?->id,
                'roleName' => $this->roles->first()?->name,
            ],
            'permissions' => $this->getAllPermissions()->pluck('name'),
            'passportUrl' => $this->passport ? asset('storage/passports/admin/' . $this->passport) : null,
            'createdAt' => $this->created_at?->toDateTimeString(),
            'updatedAt' => $this->updated_at?->toDateTimeString(),
        ];
    }
}
