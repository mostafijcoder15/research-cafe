<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventSpeaker extends Model
{
    protected $fillable = [
        'event_id',
        'name',
        'designation',
        'university',
        'country_id'
    ];

    public $timestamps = false;

}
