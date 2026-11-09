<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommunityMemberRemovalLog extends Model
{
    protected $table = 'community_member_removal_logs';

    public $timestamps = false;

    protected $fillable = [
        'community_id',
        'member_id',
        'removed_by',
        'removed_at',
    ];

    protected $casts = [
        'removed_at' => 'datetime',
    ];
}
