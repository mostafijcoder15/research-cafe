<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Country;
use App\Models\Company;

class Event extends Model
{
    const TYPE_EVENT = 'event';
    const TYPE_WORKSHOP = 'workshop';
    const TYPE_COURSE = 'course';

    const ACTION_PUBLISH = 'publish';
    const ACTION_DRAFT   = 'draft';
    const ACTION_PENDING = 'pending';
    const ACTION_UPDATED = 'updated';

    const ADMISSION_PAID = 'paid';
    const ADMISSION_FREE = 'free';

    const FORMAT_ONLINE     = 'online';
    const FORMAT_IN_PERSON  = 'in_person';

    /** Admin-only optional session types (Research Café formats) */
    const SESSION_TYPE_ESPRESSO = 'espresso';
    const SESSION_TYPE_DOUBLE_SHOT = 'double_shot';
    const SESSION_TYPE_CAFE_TALK = 'cafe_talk';

    /** Payout / invoice statuses stored on `events.payout_invoice_status` */
    const PAYOUT_STATUS_PENDING  = 'pending';
    const PAYOUT_STATUS_HOLD     = 'hold';
    const PAYOUT_STATUS_APPROVED = 'approved';

    public static function payoutStatuses(): array
    {
        return [self::PAYOUT_STATUS_PENDING, self::PAYOUT_STATUS_HOLD, self::PAYOUT_STATUS_APPROVED];
    }

    /** Publicly visible workflow statuses (other members) */
    public static function liveActionTypes(): array
    {
        return [self::ACTION_PUBLISH];
    }

    public function scopeLive($query)
    {
        return $query->whereIn('action_type', self::liveActionTypes());
    }

    public function isLive(): bool
    {
        return in_array($this->action_type, self::liveActionTypes(), true);
    }

    public function needsAdminReview(): bool
    {
        return in_array($this->action_type, [self::ACTION_PENDING, self::ACTION_UPDATED], true);
    }

    /**
     * pending_start_date is used only AFTER admin has published.
     * Workflow: draft → pending → publish → (host edits start) updated + pending_start_date
     * Draft / pending never use pending_start_date.
     */
    public function requiresStartDateApproval(): bool
    {
        return in_array($this->action_type, [self::ACTION_PUBLISH, self::ACTION_UPDATED], true);
    }

    protected $fillable = [
        'create_type',
        'action_type',
        'event_by',
        'community_id',
        'generate_code',
        'content_serial',
        'title',
        'summary',
        'description',

        'session_format',
        'audience_country',
        'venue_session_link',
        'venue_name',
        'venue_address',
        'venue_city',
        'venue_post_code',
        'venue_country',

        'start_date',
        'pending_start_date',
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
        'session_type',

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
        'host_status',
        'banner',
        'published_at',
        'created_by',
        'updated_by',
        'session_status', // 1 = Active; 2 = Completed; 3 = Cancelled
        'earnings_accepted', // 0 = hidden from host; 1 = visible to host
        'payout_invoice_status', // pending | hold | approved
    ];

    protected $casts = [
        'earnings_accepted' => 'boolean',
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

    public function audienceCountry()
    {
        return $this->belongsTo(Country::class, 'audience_country');
    }

    public function tags()
    {
        return $this->hasMany(EventTag::class);
    }

    public function event_reg_members()
    {
        return $this->hasMany(SeatReservationMembership::class);
    }

    public function added_by(){
       return $this->belongsTo(Admin::class, 'created_by');
    }



}
