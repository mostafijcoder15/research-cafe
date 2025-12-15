<?php

namespace App\Models;

use App\Country;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Supervisor extends Authenticatable{

    use Notifiable; 

    protected $guard_name = 'teacher';
     
    protected $table = 'supervisors';

    protected $fillable = [
        'first_name',
        'last_name', 
        'nationality', 
        'email',
        'password',
        'phone_number',
        'university_name',
        'department',
        'designation',
        'uni_website',
        'user_type',
        'ref_no',
        'others_department', 
        'is_available',
        'status',
        'apply_status',
        'register_type',
        'sign_up',
        'remember_token',
        'email_verification',
        'email_verified_at',
        'registered_date',
        'invitation_date',
        'last_logged_timezone',
        'last_logged_at',
        'payoff_status',
        'last_session_id',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];
    public function country_name()
    {
        return $this->belongsTo(Country::class, 'nationality', 'id');
    }
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function department_name()
    {
        return $this->belongsTo('App\Models\Department', 'department_id');
    }

    public function university()
    {
        return $this->belongsTo('App\Models\University', 'university_id');
    } 

    public function uniDepartment(){
        return $this->belongsTo('App\Models\UniversityDepartment','uni_dept_id','id');
    }

    public function researchInterests() {
        return $this->hasMany(ResearchInterestDetail::class, 'teacher_id', 'id');
    }

    public function myProjects() {
        return $this->hasMany(MyProject::class, 'teacher_id', 'id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

}
