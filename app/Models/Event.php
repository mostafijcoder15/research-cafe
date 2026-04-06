<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Country;
use App\Models\Company;

class Event extends Model
{
    protected $fillable = [
        'create_type',
        'action_type',
        'title',
        'summary',
        'description',

        'session_format', 
         
        'venue_session_link',
        'venue_name',
        'venue_address',
        'venue_city',
        'venue_post_code',
        'venue_country',

        'start_date',
        'start_time',
        'end_date',
        'end_time',

        'registration_deadline',
        'registration_deadline_time',
        'time_zone',

        'level',
        'capacity',
        'max_reservation',
        'event_category',

        'certificate_completion',
        'certificate_participation',

        'admission_type',
        'admission_currency',
        'admission_amount',

        'host_type',
        'host_member_id',
        'host_company_id',
        'status',
        'featured_status',
        'banner',
        'created_by',
        'updated_by',
    ];

    /* ================= Relationships ================= */

    // public function host()
    // {
    //     return $this->belongsTo(Host::class);
    // }

    public function learnings()
    {
        return $this->hasMany(EventLearning::class);
    }

    public function skills()
    {
        return $this->hasMany(EventSkill::class);
    }

    public function requirements()
    {
        return $this->hasMany(EventRequirement::class);
    }

    public function sessions()
    {
        return $this->hasMany(EventSession::class);
    }

    public function speakers()
    {
        return $this->hasMany(EventSpeaker::class);
    }

    public function languages()
    {
        return $this->hasMany(EventLanguage::class);
    }

    public function audiences()
    {
        return $this->hasMany(EventAudience::class);
    }

    public function audienceCountries()
    {
        return $this->hasMany(EventAudienceCountry::class);
    }

    public function hostMember()
    {
        return $this->belongsTo(ResearchCafe::class, 'host_member_id','id');
    }
    public function hostCompany()
    {
        return $this->belongsTo(Company::class, 'host_company_id', 'id');
    }

    public function venueCountry()
    {
        return $this->belongsTo(Country::class, 'venue_country');
    }

    public function tags()
    {
        return $this->hasMany(EventTag::class);
    }

    public function getCompletionStatsAttribute()
    {
        $score = 0;
        $total = 100;

        // ✅ Base Fields (always required)
        $baseWeights = [
            'title' => 8,
            'summary' => 6,
            'description' => 10,
            'session_format' => 5,
            'admission_type' => 5,
            'host_type' => 5,
            'banner' => 4,
        ];

        foreach ($baseWeights as $field => $weight) {
            if (!empty($this->$field)) {
                $score += $weight;
            }
        }

        // ✅ Session Format ভিত্তিক
        if ($this->session_format == 'online') {

            $onlineWeights = [
                'start_date' => 6,
                'start_time' => 4,
                'end_date' => 6,
                'end_time' => 4,
                'venue_session_link' => 8,
            ];

            foreach ($onlineWeights as $field => $weight) {
                if (!empty($this->$field)) {
                    $score += $weight;
                }
            }

        } elseif ($this->session_format == 'in_person') {

            $offlineWeights = [
                'start_date' => 6,
                'start_time' => 4,
                'end_date' => 6,
                'end_time' => 4,
                'venue_name' => 5,
                'venue_address' => 5,
                'venue_city' => 3,
                'venue_post_code' => 2,
                'venue_country' => 3,
            ];

            foreach ($offlineWeights as $field => $weight) {
                if (!empty($this->$field)) {
                    $score += $weight;
                }
            }
        }

        // ✅ Paid Event
        if ($this->admission_type == 'paid') {

            $paidWeights = [
                'admission_amount' => 6,
                'admission_currency' => 4,
            ];

            foreach ($paidWeights as $field => $weight) {
                if (!empty($this->$field)) {
                    $score += $weight;
                }
            }
        }

        // ✅ Relations (important blocks)
        $relationWeights = [
            'sessions' => 6,
            'speakers' => 4,
            'requirements' => 3,
            'learnings' => 3,
            'skills' => 3,
        ];

        foreach ($relationWeights as $relation => $weight) {
            if ($this->$relation && $this->$relation->count() > 0) {
                $score += $weight;
            }
        }

        // ✅ Final শতাংশ (max 100)
        $percentage = min(round($score), 100);

        return [
            'filled' => $score,
            'total' => $total,
            'percentage' => $percentage
        ];
    }

}
