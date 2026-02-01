<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventSkill extends Model
{
    protected $fillable = ['event_id', 'skill'];
   public $timestamps = false;

}
