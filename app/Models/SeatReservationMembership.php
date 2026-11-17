<?php

namespace App\Models; 
use Illuminate\Database\Eloquent\Model;

class SeatReservationMembership extends Model
{ 
    protected $table = 'seat_reservation_memberships';

    protected $fillable = [
        'event_id',
        'member_id', 
        'ref_no', 
        'card_holder_name',
        'quantity',
        'currency',
        'total_amount',
        'paid_amount',
        'payment_status',
        'status',
        'inline_payment',
        'attendance_status',
        'refund_reason',
        'host_fee',
        'comments',
        'payment_method',
        'transaction_id',
        'reserved_at',
        'cancelled_at',
        'created_by',
    ];

    protected $casts = [
        'cancelled_at' => 'datetime',
    ];

    public function scopeHoldingSeat($query)
    {
        return $query
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', '!=', 'cancelled');
            })
            ->where(function ($q) {
                $q->whereNull('attendance_status')->orWhere('attendance_status', '!=', 'withdrawn');
            });
    }

    //  Relationships
    // public function user()
    // {
    //     return $this->belongsTo(User::class);
    // }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function member()
    {
        return $this->belongsTo(ResearchCafe::class, 'member_id');
    }
}
