<?php

namespace App\Models\Setup;

use App\Models\Admin\Staff;
use Illuminate\Database\Eloquent\Model;

class Gender extends Model
{
    protected $table = 'setup_gender';

    public function staff()
    {
        return $this->hasMany(Staff::class, 'genderId');
    }
}
