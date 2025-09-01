<?php

namespace App\Models\Admin;

use App\Models\Setup\Status;
use Illuminate\Database\Eloquent\Model;

class SchoolBranch extends Model
{
    protected $table = 'school_branch';
    protected $primaryKey = 'branchId';
    public $incrementing = false; 
    protected $keyType = 'string';

    public function status()
    {
        return $this->belongsTo(Status::class, 'statusId');
    }
}
