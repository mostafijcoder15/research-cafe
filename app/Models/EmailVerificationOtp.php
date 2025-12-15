<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailVerificationOtp extends Model
{
    
    protected $table = 'email_verification_otps';
    protected $fillable = [
        'email',
        'otp',
        'expires_at',
        'is_verified',
        'user_id',
        'user_type',
    ];
}
