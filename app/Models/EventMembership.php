<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventMembership extends Model
{
    protected $fillable = [
        'event_id',
        'member_id',
        'inline_payment',
        'comments',
        'created_by',
    ];

    public function member()
    {
        return $this->belongsTo(ResearchCafe::class, 'member_id');
    }


}
