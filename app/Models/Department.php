<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    // protected $guard_name = 'admin';
    protected $table = 'departments';

     public function supervisors()
    {
        return $this->hasMany(Supervisor::class, 'department_id');
    }

    public function category() {
        return $this->belongsTo(Category::class);
    }
}
