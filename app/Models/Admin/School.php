<?php

namespace App\Models\Admin;

use App\Models\Setup\Status;
use Illuminate\Database\Eloquent\Model;

class School extends Model
{
    protected $table = 'school';
    protected $primaryKey = 'schoolId';
    public $incrementing = false;
    protected $keyType = 'string';

    public function status()
    {
        return $this->belongsTo(Status::class, 'statusId');
    }

    public function staffData()
    {
        return $this->hasMany(SchoolStaff::class, 'schoolId');
    }
}
