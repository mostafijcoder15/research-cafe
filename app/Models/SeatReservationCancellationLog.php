<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeatReservationCancellationLog extends Model
{
    protected $table = 'seat_reservation_cancellation_logs';

    public $timestamps = false;

    protected $fillable = [
        'reservation_id',
        'event_id',
        'member_id',
        'ref_no',
        'cancelled_at',
    ];

    protected $casts = [
        'cancelled_at' => 'datetime',
    ];
}
