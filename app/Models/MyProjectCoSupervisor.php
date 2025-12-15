<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MyProjectCoSupervisor extends Model
{
    protected $guard_name = 'admin';
    protected $table = 'my_project_co_supervisors';
    protected $fillable = [
        'my_project_id', 'supervisor_name', 'university', 'email'
    ];

    public function my_project(){ 
        return $this->belongsTo('App\Models\MyProject','my_project_id','id');
    }

    public function co_sup_country(){
        return $this->belongsTo('App\Country','country_id','id');
    }
}
