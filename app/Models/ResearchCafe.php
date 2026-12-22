<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
// use Illuminate\Database\Eloquent\Model;

class ResearchCafe extends Authenticatable
// class ResearchCafe extends Model
{
    use Notifiable;

    // protected $guard = 'researchcafe';
    protected $table = 'research_cafes';

    protected $fillable = [
        'current_level',
        'first_name',
        'last_name',
        'phone',
        'study_field',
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
        'study_field',
        'target_phd_country',
        'moderator_status', // 1 = Make Moderator; 2 = Remove Moderator
        'account_status', // 1= Active; 2 = Suspend
        'is_staff_member',
        'staff_role_type',
        'has_moderator_portal_access',
        'has_ambassador_portal_access',
        'host_dashboard_access',
        'has_community_ambassador_access',
        'has_community_advisor_access',
        'has_community_secretary_access',
        'has_cafe_wallet_access',
        'host_approved_at',
        // 'is_research_cafe_consultant',
        // 'is_research_cafe_peer',
        'admin_notes',
        'status',
        'last_logged_timezone',
        'last_logged_at',
        'last_session_id',
        'profile_photo',
        'designation',
        'member_type', // 1 for host ; 0 for normal
        'community_approve_status', // 0 = Delete; 1 = Pendign; 2 = Approved; 3 = Deny
        'community_approve_at',
        'community_joining_at',
    ];

    public $timestamps = true;

    protected $hidden = [
        'password', 'remember_token',
    ];

    public function getFullNameAttribute()
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    public function getInitialsAttribute()
    {
        return strtoupper(substr($this->first_name, 0, 1) . substr($this->last_name, 0, 1));
    }

    public function country(){
        return $this->belongsTo('App\Country', 'nationality');
    }


    public function presentLocation(){
        return $this->belongsTo('App\Country', 'present_location');
    }

    public function instituteCountry(){
        return $this->belongsTo('App\Country', 'institute_country');
    }

    public function targetCountry(){
        return $this->belongsTo('App\Country', 'target_phd_country');
    }

    public function host_member(){
        return $this->hasOne(HostManagement::class, 'user_id');
    }

    public function cafeWallet()
    {
        return $this->hasOne(CafeWallet::class, 'member_id');
    }

    /**
     * Member portal "My Wallet" visibility: wallet access must be enabled AND
     * the wallet must actually be activated (status = active).
     */
    public function hasActiveCafeWallet(): bool
    {
        if ((int) ($this->has_cafe_wallet_access ?? 0) !== 1) {
            return false;
        }

        return $this->cafeWallet()
            ->where('status', 'active')
            ->exists();
    }

    public function hasCommunityAmbassadorAccess(): bool
    {
        return (int) $this->has_community_ambassador_access === 1;
    }

    public function hasCommunityAdvisorAccess(): bool
    {
        return (int) $this->has_community_advisor_access === 1;
    }

}
