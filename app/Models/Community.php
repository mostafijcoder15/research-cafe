<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Community extends Model
{
    use HasFactory;

    protected $fillable = [
        'community_type',
        'community_name',
        'slug',
        'short_description',
        'community_bio',
        'country_id',
        'institute',
        'city',
        'advisor_id',
        'secretary_id',
        'ambassador_id',
        'join_policy',
        'visibility',
        'welcome_msg',
        'status',
    ];

    public function country()
    {
        return $this->belongsTo(\App\Country::class, 'country_id');
    }

    public function advisor()
    {
        return $this->belongsTo(ResearchCafe::class, 'advisor_id','id');
    }

    public function advisors()
    {
        return $this->hasMany(CommunityAdvisor::class);
    }

    public function secretary()
    {
        return $this->belongsTo(ResearchCafe::class, 'secretary_id','id');
    }

    public function ambassador()
    {
        return $this->belongsTo(ResearchCafe::class, 'ambassador_id','id');
    }

    public function audiences()
    {
        return $this->hasMany(CommunityAudience::class);
    }

    public function events()
    {
        return $this->hasMany(Event::class);
    }

    public function groupMembers()
    {
        return $this->hasMany(CommunityGroupMember::class, 'community_id');
    }

    public function posts()
    {
        return $this->hasMany(CommunityPost::class, 'community_id');
    }

}
