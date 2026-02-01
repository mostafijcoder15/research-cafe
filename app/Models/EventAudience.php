<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventAudience extends Model
{
   protected $fillable = ['event_id', 'audience'];
   public $timestamps = false;

}
