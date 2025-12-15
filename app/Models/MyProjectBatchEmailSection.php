<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MyProjectBatchEmailSection extends Model
{
    protected $guard_name = 'admin';
    protected $table = 'my_project_batch_email_sections';
    protected $fillable = [
        'my_project_id', 'description', 'title'
    ];

    public function my_project(){

        return $this->belongsTo('App\Models\MyProject','my_project_id','id');
    }
}
