<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MyProject extends Model
{
    protected $guard_name = 'admin';
    protected $table = 'my_projects';

    public function co_supervisors(){ 
        
        return $this->hasMany('App\Models\MyProjectCoSupervisor', 'my_project_id', 'id');
    }
    public function batch_email_sections(){ 
        
        return $this->hasMany('App\Models\MyProjectBatchEmailSection', 'my_project_id', 'id');
    }
    public function keywords(){ 

        return $this->hasMany('App\Models\MyProjectKeyword', 'my_project_id', 'id');
    }
    public function teacher(){

        return $this->belongsTo('App\Models\Supervisor','teacher_id','id');
    } 

    public function proposal(){

        return $this->hasOne('App\Proposal','project_id','id');
    } 

    public function project_student(){

        return $this->belongsTo('App\User','student_id','id');
    }  

    public function savedAdvert()
    {
        return $this->hasOne(SavedAdvert::class, 'project_id', 'id');
    }

    
}
