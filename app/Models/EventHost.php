<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventHost extends Model
{
    protected $table = 'event_hosts';

    protected $fillable = [
        'host_type',
        'ref_id',
        'status',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class, 'ref_id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'ref_id');
    }
}

