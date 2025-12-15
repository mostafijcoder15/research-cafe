<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Proposal extends Model
{
    protected $table = 'proposal';

    public function department(){
        return $this->belongsTo('App\Models\Department','department');
    }

    public function proposal_document(){

    	return $this->belongsTo('App\Models\AwsMedia','document_file','id');
    }

    public function project(){

    	return $this->belongsTo('App\Models\MyProject','project_id');
    }
}
