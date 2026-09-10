<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommunityPostComment extends Model
{
    use HasFactory;

    protected $table = 'community_post_comments';

    public const STATUS_ACTIVE = 1;
    public const STATUS_DELETED = 0;

    protected $fillable = [
        'community_post_id',
        'admin_id',
        'member_id',
        'body',
        'status',
    ];

    protected $casts = [
        'status' => 'integer',
    ];

    public function post()
    {
        return $this->belongsTo(CommunityPost::class, 'community_post_id');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    public function member()
    {
        return $this->belongsTo(ResearchCafe::class, 'member_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }
}
