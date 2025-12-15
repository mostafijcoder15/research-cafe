<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReferUser extends Model
{
    protected $guarded=['id']; 

    public function refer_by_user(){
        return $this->belongsTo('App\User','student_id');
    }

    public function refer_signup_user(){
        return $this->belongsTo('App\User','email');
    }

    public function teacher(){
        return $this->belongsTo('App\Models\Supervisor','teacher_id');
    }

    public function my_project(){
        return $this->belongsTo('App\Models\MyProject','project_id');
    } 

}
