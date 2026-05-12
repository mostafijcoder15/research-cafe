<?php

namespace App\Models; 
use Illuminate\Database\Eloquent\Model;

class SeatReservation extends Model
{ 
     protected $fillable = [
        'event_id',
        'user_id', 
        'ref_no', 
        'card_holder_name',
        'quantity',
        'currency',
        'total_amount',
        'paid_amount',
        'payment_status',
        'status',
        'payment_method',
        'transaction_id',
        'reserved_at',
    ];

    //  Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
