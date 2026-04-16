<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Country;

class EventSpeaker extends Model
{
    protected $fillable = [
        'event_id',
        'name',
        'photo',
        'designation',
        'university',
        'email',
        'bio',
        'social_link',
    ];

    public $timestamps = false;

    public function country(){
        return $this->belongsTo(Country::class);
    }

}
