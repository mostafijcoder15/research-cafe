<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class UniversityAdmin extends Authenticatable
{
    use Notifiable;

    protected $guard_name = 'dept_admin';
    protected $table= 'university_admins'; 
    protected $fillable = [
        'destination_id', 'university_id', 'department_id', 'primary_email', 'password','given_name', 'family_name', 'key_email', 'contact_number', 'designation', 'status', 'last_logged_timezone','last_logged_at','remember_token', 'remember_token', 'email_verified_at', 'email_verification'
    ];

    public function getEmailForPasswordReset()
    {
        \Log::info("Reset email for user: " . $this->primary_email);
        return $this->primary_email;
    }

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];


    public function university()
    {
        return $this->belongsTo('App\Models\University','university_id','id');
    }
    public function destination()
    {
        return $this->belongsTo('App\Country', 'destination_id', 'id');
    }

    public function departmentName()
    {
        return $this->belongsTo('App\Models\UniversityDepartment', 'department_id', 'id');
    }
}
