<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UniversityDepartment extends Model
{
    
    protected $table= 'university_departments'; 
    protected $guarded=['id']; 

    public function university()
    {
        return $this->belongsTo('App\Models\University','university_id','id');
    }
}
