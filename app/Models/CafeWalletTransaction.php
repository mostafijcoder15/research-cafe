<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CafeWalletTransaction extends Model
{
    protected $table = 'cafe_wallet_transactions';

    protected $fillable = [
        'wallet_id',
        'transaction_ref',
        'type',
        'status',
        'amount',
        'currency',
        'balance_before',
        'balance_after',
        'held_balance_before',
        'held_balance_after',
        'description',
        'note',
        'source_type',
        'source_id',
        'external_reference',
        'related_transaction_id',
        'idempotency_key',
        'admin_id',
        'metadata',
        'processed_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'balance_before' => 'decimal:2',
        'balance_after' => 'decimal:2',
        'held_balance_before' => 'decimal:2',
        'held_balance_after' => 'decimal:2',
        'metadata' => 'array',
        'processed_at' => 'datetime',
    ];

    public function wallet()
    {
        return $this->belongsTo(CafeWallet::class, 'wallet_id');
    }

    public function relatedTransaction()
    {
        return $this->belongsTo(self::class, 'related_transaction_id');
    }
}
