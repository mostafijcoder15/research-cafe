<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampusSuggestion extends Model
{
    public const STATUS_PENDING = 0;
    public const STATUS_APPROVED = 1;
    public const STATUS_DENIED = 2;

    protected $fillable = [
        'member_id',
        'university_name',
        'country_id',
        'country_name',
        'member_name',
        'member_email',
        'programmes',
        'faculty_name',
        'faculty_designation',
        'faculty_email',
        'interested_students',
        'additional_notes',
        'status',
        'rejection_remarks',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'programmes' => 'array',
        'reviewed_at' => 'datetime',
    ];

    public function member()
    {
        return $this->belongsTo(ResearchCafe::class, 'member_id');
    }

    public function country()
    {
        return $this->belongsTo(\App\Country::class, 'country_id');
    }
}
