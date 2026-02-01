<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventAudienceCountry extends Model
{
    protected $fillable = ['event_id', 'country_id'];

    public $timestamps = false;

}
