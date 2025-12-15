<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MyProjectKeyword extends Model
{
    protected $guard_name = 'admin';
    protected $table = 'my_project_keywords';

    public function my_project(){

        return $this->belongsTo('App\Models\MyProject','my_project_id','id');
    } 
}
