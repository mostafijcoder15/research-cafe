<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CafeWallet extends Model
{
    protected $table = 'cafe_wallets';

    protected $fillable = [
        'member_id',
        'wallet_number',
        'status',
        'currency',
        'balance',
        'held_balance',
        'low_balance_threshold',
        'transaction_limit',
        'allow_card_topups',
        'email_on_activation',
        'activated_at',
        'activated_by_admin_id',
        'status_changed_at',
        'status_changed_by_admin_id',
        'status_reason',
    ];

    protected $casts = [
        'balance' => 'decimal:2',
        'held_balance' => 'decimal:2',
        'low_balance_threshold' => 'decimal:2',
        'transaction_limit' => 'decimal:2',
        'allow_card_topups' => 'boolean',
        'email_on_activation' => 'boolean',
        'activated_at' => 'datetime',
        'status_changed_at' => 'datetime',
    ];

    public function member()
    {
        return $this->belongsTo(ResearchCafe::class, 'member_id');
    }

    public function transactions()
    {
        return $this->hasMany(CafeWalletTransaction::class, 'wallet_id');
    }

    public function auditLogs()
    {
        return $this->hasMany(CafeWalletAuditLog::class, 'wallet_id');
    }

    public function isUsable(): bool
    {
        return $this->status === 'active';
    }
}
