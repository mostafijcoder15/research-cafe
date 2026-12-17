<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CafeWalletAuditLog extends Model
{
    protected $table = 'cafe_wallet_audit_logs';

    protected $fillable = [
        'wallet_id',
        'admin_id',
        'action',
        'transaction_ref',
        'old_values',
        'new_values',
        'note',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    public function wallet()
    {
        return $this->belongsTo(CafeWallet::class, 'wallet_id');
    }
}
