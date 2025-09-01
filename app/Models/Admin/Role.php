<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'roles';

    public function roleData()
    {
        return $this->hasMany(SchoolStaff::class, 'roleId');
    }
}
