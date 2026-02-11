<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Country;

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

    public function country(){
        return $this->belongsTo(Country::class);
    }

}
