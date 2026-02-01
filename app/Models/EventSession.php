<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventSession extends Model
{
    protected $fillable = ['event_id', 'session', 'session_time'];
    public $timestamps = false;

}
