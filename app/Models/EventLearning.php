<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventLearning extends Model
{
    protected $fillable = ['event_id', 'learning'];
    public $timestamps = false;

}
