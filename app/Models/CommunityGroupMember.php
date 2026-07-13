<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommunityGroupMember extends Model
{
    use HasFactory;

    protected $table = 'community_group_members';

    public $timestamps = false;

    protected $fillable = [
        'community_id',
        'member_id',
        'joined_at',
        'approved_at',
        'status', // 0 = Pending; 1 = Approved; 2 = Denied
    ];

    protected $casts = [
        'joined_at' => 'datetime',
        'approved_at' => 'datetime',
    ];

    public function community()
    {
        return $this->belongsTo(Community::class, 'community_id');
    }

    public function member()
    {
        return $this->belongsTo(ResearchCafe::class, 'member_id');
    }
}
