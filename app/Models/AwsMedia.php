<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AwsMedia extends Model{

	protected $guarded=['id'], $table='aws_media'; 
	 

	// public function attachment_by(){

    // 	return $this->belongsTo('App\Models\ManageTicket','model_id','id');
    // }

}
