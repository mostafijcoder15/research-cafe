<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Requirement extends Model
{
    public $fillable =['std_proposal_id','requirement_title','need_upload','created_by','updated_by'];

    public function requirements_doc(){
        return $this->belongsTo('App\Models\AwsMedia','document_file','id');
    }

    public function requirements_comments(){
        return $this->hasMany('App\Models\RequirementComment','requirement_id');
    }
}
