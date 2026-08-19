<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;

class HostManagement extends Model
{
    protected $table = 'host_managements';

    protected $fillable = [
        'user_id',
        'host_code',
        'field_of_research',
        'about_yourself',
        'host_notes',
        'like_to_host_workshop',
        'like_to_host_course',
        'academic_profile_google_scholar',
        'academic_profile_linkedin',
        'university_profile_link',
        'academic_profile_orcid',
        'terms_condition',
        'host_submitted_at',
        'status',
        'approved_by',
        'approved_at',
        'reject_reason',
        'host_share',
        'research_share',
        'consultant_signature',
        'consultant_full_name',
        'consultant_signature_date',
        'consultant_signed_at',
    ];

    public function user()
    {
        return $this->belongsTo(ResearchCafe::class, 'user_id');
    }

    public function approvedBy()
    {
        return $this->belongsTo(Admin::class, 'approved_by');
    }
}
