<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventSession extends Model
{
    protected $fillable = ['event_id', 'session', 'start_time', 'end_time', 'description'];
    public $timestamps = false;

}
