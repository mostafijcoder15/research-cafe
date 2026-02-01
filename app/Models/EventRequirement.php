<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventRequirement extends Model
{
    protected $fillable = ['event_id', 'requirement'];
    public $timestamps = false;

}
