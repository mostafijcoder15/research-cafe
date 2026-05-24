<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommunityAudience extends Model
{
    use HasFactory;

    protected $fillable = [
        'community_id',
        'audience', 
    ];
}
