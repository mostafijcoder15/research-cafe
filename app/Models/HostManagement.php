<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;

class HostManagement extends Model
{
    protected $table = 'host_managements';

    protected $fillable = [
        'user_id',
        'field_of_research',
        'about_yourself',
        'host_notes',
        'like_to_host_workshop',
        'like_to_host_course',
        'terms_condition',
        'host_submitted_at',
        'status',
        'approved_by',
        'approved_at',
        'reject_reason',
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
