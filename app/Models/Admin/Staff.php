<?php

namespace App\Models\Admin;

use App\Models\Setup\Gender;
use App\Models\Setup\Status;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class Staff extends Authenticatable
{
    use HasApiTokens, HasRoles;

    protected $table = 'staff';
    protected $guard_name = 'admin';
    protected $primaryKey = 'staffId';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['staffId', 'titleId', 'statusId', 'genderId', 'firstName', 'middleName', 'lastName', 'emailAddress', 'mobileNumber', 'password', 'passport'];
    protected $hidden = ['password'];
    protected $casts = [
        'password' => 'hashed',
    ];

    public function status()
    {
        return $this->belongsTo(Status::class, 'statusId');
    }

     public function gender()
    {
        return $this->belongsTo(Gender::class, 'statusId');
    }

    public function schoolData()
    {
        return $this->hasMany(SchoolStaff::class, 'staffId');
    }
}
