<?php

namespace App\Models\Setup;

use App\Models\Admin\Staff;
use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    protected $table = 'setup_status';

    public function staff()
    {
        return $this->hasMany(Staff::class, 'statusId');
    }
}
