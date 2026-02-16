<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
// use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;

// class ResearchCafe extends Authenticatable
class ResearchCafe extends Model
{
    use Notifiable;  
    
    // protected $guard = 'researchcafe'; 
    protected $table = 'research_cafes';

    protected $fillable = [
        'current_level',
        'first_name',
        'last_name',
        'email',
        'membership_number',
        'password',
        'dob',
        'nationality',
        'gender',
        'university',
        'institute_country',
        'height_academic_level',
        'present_location',
        'is_academic',
        'is_research_professional',
        'joining_purpose',
        'others_joining_purpose_reaseons',
        'status',
        'last_logged_timezone',
        'last_logged_at',
        'last_session_id',
    ];

    public $timestamps = true;

    protected $hidden = [
        'password', 'remember_token',
    ];

    public function country(){
        return $this->belongsTo('App\Country', 'nationality');
    }

    public function presentLocation(){
        return $this->belongsTo('App\Country', 'present_location');
    }

    public function instituteCountry(){
        return $this->belongsTo('App\Country', 'institute_country');
    }
    
}
