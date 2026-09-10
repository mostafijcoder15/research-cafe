<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommunityPost extends Model
{
    use HasFactory;

    protected $table = 'community_posts';

    public const TYPE_POST = 'post';
    public const TYPE_RESOURCE = 'resource';

    public const STATUS_ACTIVE = 1;
    public const STATUS_HIDDEN = 0;

    protected $fillable = [
        'community_id',
        'member_id',
        'created_by',
        'updated_by',
        'type',
        'title',
        'body',
        'image',
        'link_url',
        'link_title',
        'link_meta',
        'is_pinned',
        'likes_count',
        'comments_count',
        'status',
    ];

    protected $casts = [
        'is_pinned' => 'boolean',
        'likes_count' => 'integer',
        'comments_count' => 'integer',
        'status' => 'integer',
    ];

    public function community()
    {
        return $this->belongsTo(Community::class, 'community_id');
    }

    public function member()
    {
        return $this->belongsTo(ResearchCafe::class, 'member_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(Admin::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(Admin::class, 'updated_by');
    }

    public function likes()
    {
        return $this->hasMany(CommunityPostLike::class, 'community_post_id');
    }

    public function comments()
    {
        return $this->hasMany(CommunityPostComment::class, 'community_post_id');
    }

    public function activeComments()
    {
        return $this->hasMany(CommunityPostComment::class, 'community_post_id')
            ->where('status', CommunityPostComment::STATUS_ACTIVE)
            ->orderBy('created_at');
    }

    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopePinnedFirst($query)
    {
        return $query->orderByDesc('is_pinned')->orderByDesc('created_at');
    }
}
