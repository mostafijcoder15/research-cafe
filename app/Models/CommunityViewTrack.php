<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommunityViewTrack extends Model
{
    protected $fillable = [
        'community_id',
        'member_id',
        'viewed_at',
    ];

    protected $casts = [
        'viewed_at' => 'datetime',
    ];

    public function community()
    {
        return $this->belongsTo(Community::class);
    }

    public function member()
    {
        return $this->belongsTo(ResearchCafe::class, 'member_id');
    }
}
