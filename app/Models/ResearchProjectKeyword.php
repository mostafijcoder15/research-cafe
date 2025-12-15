<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchProjectKeyword extends Model
{
    protected $fillable =['id','student_id','keyword','created_at','updated_at'];
}
