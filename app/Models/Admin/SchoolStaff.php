<?php

namespace App\Models\Admin;

use App\Models\Setup\Status;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Role;

class SchoolStaff extends Model
{
    protected $table = 'school_staff';
    protected $fillable = ['staffId', 'schoolId', 'roleId', 'statusId'];

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'staffId');
    }

    public function school()
    {
        return $this->belongsTo(School::class, 'schoolId');
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'roleId');
    }

    public function status()
    {
        return $this->belongsTo(Status::class, 'statusId');
    }
}
