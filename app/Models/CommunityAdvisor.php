<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommunityAdvisor extends Model
{
    use HasFactory;

    protected $fillable = [
        'community_id',
        'advisor_id',
    ];

    public function community()
    {
        return $this->belongsTo(Community::class);
    }

    public function advisor()
    {
        return $this->belongsTo(ResearchCafe::class, 'advisor_id', 'id');
    }
}
