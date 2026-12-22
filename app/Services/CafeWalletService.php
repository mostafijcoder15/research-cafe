<?php

namespace App\Services;

use App\Models\CafeWallet;
use App\Models\CafeWalletAuditLog;
use App\Models\CafeWalletTransaction;
use App\Models\ResearchCafe;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use RuntimeException;

class CafeWalletService
{
    private const STATUSES = ['active', 'on_hold', 'frozen', 'closed'];

    /**
     * Transaction reference prefixes (see the "Transaction references" design table).
     * Format: PREFIX-YEAR-SEQUENCE, e.g. SYS-2026-001. The sequence is zero-padded
     * to three digits and simply grows beyond that (…-999 -> …-1000).
     */
    private const REFERENCE_PREFIXES = [
        'activation_credit' => 'SYS',  // wallet activated
        'status_change' => 'SYS',      // frozen / unfrozen / closed
        'credit' => 'ADM',             // admin credit or adjustment
        'top_up' => 'TOP',             // member card top-up
        'debit' => 'PAY',              // payment from the wallet
        'refund' => 'REF',             // refund approved
        'hold' => 'HLD',               // seat hold
        'hold_release' => 'HLD',       // seat hold released
        'hold_capture' => 'HLD',       // seat hold captured
    ];

    public function activate(ResearchCafe $member, ?int $adminId, array $settings = []): CafeWallet
    {
        return DB::transaction(function () use ($member, $adminId, $settings) {
            $lockedMember = ResearchCafe::whereKey($member->id)->lockForUpdate()->firstOrFail();

            if ((int) $lockedMember->has_cafe_wallet_access !== 1) {
                throw new RuntimeException('Enable Café Wallet access for this member before activation.');
            }

            $existing = CafeWallet::where('member_id', $lockedMember->id)->lockForUpdate()->first();
            if ($existing) {
                throw new RuntimeException('This member already has a wallet.');
            }

            $initialCredit = $this->toMinorUnits($settings['opening_credit'] ?? '0');
            $threshold = array_key_exists('low_balance_threshold', $settings)
                ? $settings['low_balance_threshold']
                : '5.00';
            $threshold = $threshold === null ? null : $this->formatMinorUnits($this->toMinorUnits($threshold));
            $limit = $settings['transaction_limit'] ?? null;
            $limit = $limit === null ? null : $this->formatMinorUnits($this->toMinorUnits($limit));

            $wallet = CafeWallet::create([
                'member_id' => $lockedMember->id,
                'wallet_number' => $this->newWalletNumber($lockedMember),
                'status' => 'active',
                'currency' => 'GBP',
                'balance' => $this->formatMinorUnits($initialCredit),
                'held_balance' => '0.00',
                'low_balance_threshold' => $threshold,
                'transaction_limit' => $limit,
                'allow_card_topups' => (bool) ($settings['allow_card_topups'] ?? true),
                'email_on_activation' => (bool) ($settings['email_on_activation'] ?? true),
                'activated_at' => now(),
                'activated_by_admin_id' => $adminId,
            ]);

            $activation = $this->recordTransaction($wallet, [
                'type' => 'activation_credit',
                'amount' => $initialCredit,
                'description' => $initialCredit > 0
                    ? ($settings['opening_credit_reason'] ?? 'Opening wallet credit')
                    : 'Wallet activated',
                'note' => $settings['opening_credit_note'] ?? null,
                'admin_id' => $adminId,
            ], 0, 0, $initialCredit, 0);

            $this->audit($wallet, $adminId, 'activated', null, [
                'wallet_number' => $wallet->wallet_number,
                'balance' => $wallet->balance,
                'low_balance_threshold' => $wallet->low_balance_threshold,
                'transaction_limit' => $wallet->transaction_limit,
                'allow_card_topups' => $wallet->allow_card_topups,
                'transaction_ref' => $activation->transaction_ref,
            ], null, $activation->transaction_ref);

            return $wallet->fresh();
        });
    }

    public function credit(int $walletId, $amount, string $description, ?int $adminId = null, array $details = []): CafeWalletTransaction
    {
        $minor = $this->toPositiveMinorUnits($amount);
        return DB::transaction(function () use ($walletId, $minor, $description, $adminId, $details) {
            $wallet = CafeWallet::whereKey($walletId)->lockForUpdate()->firstOrFail();
            if ($existing = $this->existingIdempotentTransaction($wallet, $details['idempotency_key'] ?? null, $details['type'] ?? 'credit', $minor)) {
                return $existing;
            }
            $this->assertCanReceiveFunds($wallet);

            $before = $this->toMinorUnits($wallet->balance);
            $held = $this->toMinorUnits($wallet->held_balance);
            $after = $before + $minor;
            $this->assertFitsDecimal($after);
            $wallet->balance = $this->formatMinorUnits($after);
            $wallet->save();

            return $this->recordTransaction($wallet, array_merge($details, [
                'type' => 'credit',
                'amount' => $minor,
                'description' => $description,
                'admin_id' => $adminId,
            ]), $before, $held, $after, $held);
        });
    }

    public function memberTopUp(int $walletId, $amount, string $description, ?array $details = []): CafeWalletTransaction
    {
        if (!(bool) CafeWallet::whereKey($walletId)->value('allow_card_topups')) {
            throw new RuntimeException('Card top-ups are disabled for this wallet.');
        }

        return $this->credit($walletId, $amount, $description, null, array_merge($details, [
            'reference_prefix' => 'TOP',
            'source_type' => $details['source_type'] ?? 'card',
        ]));
    }

    public function debit(int $walletId, $amount, string $description, ?int $adminId = null, array $details = []): CafeWalletTransaction
    {
        $minor = $this->toPositiveMinorUnits($amount);
        return DB::transaction(function () use ($walletId, $minor, $description, $adminId, $details) {
            $wallet = CafeWallet::whereKey($walletId)->lockForUpdate()->firstOrFail();
            if ($existing = $this->existingIdempotentTransaction($wallet, $details['idempotency_key'] ?? null, 'debit', $minor)) {
                return $existing;
            }
            $this->assertCanSpend($wallet, $minor);

            $before = $this->toMinorUnits($wallet->balance);
            $held = $this->toMinorUnits($wallet->held_balance);
            $after = $before - $minor;
            $wallet->balance = $this->formatMinorUnits($after);
            $wallet->save();

            return $this->recordTransaction($wallet, array_merge($details, [
                'type' => 'debit',
                'amount' => $minor,
                'description' => $description,
                'admin_id' => $adminId,
            ]), $before, $held, $after, $held);
        });
    }

    public function refund(int $walletId, int $debitTransactionId, $amount, string $description, ?int $adminId = null, array $details = []): CafeWalletTransaction
    {
        $minor = $this->toPositiveMinorUnits($amount);
        return DB::transaction(function () use ($walletId, $debitTransactionId, $minor, $description, $adminId, $details) {
            $wallet = CafeWallet::whereKey($walletId)->lockForUpdate()->firstOrFail();
            $original = CafeWalletTransaction::whereKey($debitTransactionId)->lockForUpdate()->firstOrFail();
            if ((int) $original->wallet_id !== $wallet->id || $original->type !== 'debit' || $original->status !== 'completed') {
                throw new RuntimeException('Refund must refer to a completed debit from this wallet.');
            }
            if ($existing = $this->existingIdempotentTransaction($wallet, $details['idempotency_key'] ?? null, 'refund', $minor, $original->id)) {
                return $existing;
            }
            $this->assertCanReceiveFunds($wallet);

            $refunded = CafeWalletTransaction::where('related_transaction_id', $original->id)
                ->where('type', 'refund')->where('status', 'completed')
                ->get(['amount'])->sum(fn ($transaction) => $this->toMinorUnits($transaction->amount));
            $remaining = $this->toMinorUnits($original->amount) - $refunded;
            if ($minor > $remaining) {
                throw new RuntimeException('Refund amount exceeds the remaining refundable amount.');
            }

            $before = $this->toMinorUnits($wallet->balance);
            $held = $this->toMinorUnits($wallet->held_balance);
            $after = $before + $minor;
            $this->assertFitsDecimal($after);
            $wallet->balance = $this->formatMinorUnits($after);
            $wallet->save();

            return $this->recordTransaction($wallet, array_merge($details, [
                'type' => 'refund',
                'amount' => $minor,
                'description' => $description,
                'related_transaction_id' => $original->id,
                'source_type' => $details['source_type'] ?? $original->source_type,
                'source_id' => $details['source_id'] ?? $original->source_id,
                'external_reference' => $details['external_reference'] ?? $original->external_reference,
                'metadata' => $details['metadata'] ?? $original->metadata,
                'admin_id' => $adminId,
            ]), $before, $held, $after, $held);
        });
    }

    public function placeHold(int $walletId, $amount, string $description, ?int $adminId = null, array $details = []): CafeWalletTransaction
    {
        $minor = $this->toPositiveMinorUnits($amount);
        return DB::transaction(function () use ($walletId, $minor, $description, $adminId, $details) {
            $wallet = CafeWallet::whereKey($walletId)->lockForUpdate()->firstOrFail();
            if ($existing = $this->existingIdempotentTransaction($wallet, $details['idempotency_key'] ?? null, 'hold', $minor)) {
                return $existing;
            }
            $this->assertCanSpend($wallet, $minor);

            $balanceBefore = $this->toMinorUnits($wallet->balance);
            $heldBefore = $this->toMinorUnits($wallet->held_balance);
            $balanceAfter = $balanceBefore - $minor;
            $heldAfter = $heldBefore + $minor;
            $this->assertFitsDecimal($heldAfter);
            $wallet->balance = $this->formatMinorUnits($balanceAfter);
            $wallet->held_balance = $this->formatMinorUnits($heldAfter);
            $wallet->save();

            return $this->recordTransaction($wallet, array_merge($details, [
                'type' => 'hold',
                'amount' => $minor,
                'description' => $description,
                'admin_id' => $adminId,
            ]), $balanceBefore, $heldBefore, $balanceAfter, $heldAfter);
        });
    }

    public function releaseHold(int $walletId, int $holdTransactionId, string $description, ?int $adminId = null, array $details = []): CafeWalletTransaction
    {
        return DB::transaction(function () use ($walletId, $holdTransactionId, $description, $adminId, $details) {
            $wallet = CafeWallet::whereKey($walletId)->lockForUpdate()->firstOrFail();
            $hold = CafeWalletTransaction::whereKey($holdTransactionId)->lockForUpdate()->firstOrFail();
            if ((int) $hold->wallet_id !== $wallet->id || $hold->type !== 'hold' || $hold->status !== 'completed') {
                throw new RuntimeException('Hold release must refer to a completed hold from this wallet.');
            }
            if ($existing = $this->existingIdempotentTransaction($wallet, $details['idempotency_key'] ?? null, 'hold_release', null, $hold->id)) {
                return $existing;
            }

            $remaining = $this->remainingHoldAmount($hold);
            if ($remaining <= 0) {
                throw new RuntimeException('This hold has already been fully released or captured.');
            }

            $balanceBefore = $this->toMinorUnits($wallet->balance);
            $heldBefore = $this->toMinorUnits($wallet->held_balance);
            if ($remaining > $heldBefore) {
                throw new RuntimeException('Wallet held balance is inconsistent with the hold transaction.');
            }
            $balanceAfter = $balanceBefore + $remaining;
            $heldAfter = $heldBefore - $remaining;
            $this->assertFitsDecimal($balanceAfter);
            $wallet->balance = $this->formatMinorUnits($balanceAfter);
            $wallet->held_balance = $this->formatMinorUnits($heldAfter);
            $wallet->save();

            return $this->recordTransaction($wallet, array_merge($details, [
                'type' => 'hold_release',
                'amount' => $remaining,
                'description' => $description,
                'related_transaction_id' => $hold->id,
                'source_type' => $details['source_type'] ?? $hold->source_type,
                'source_id' => $details['source_id'] ?? $hold->source_id,
                'external_reference' => $details['external_reference'] ?? $hold->external_reference,
                'metadata' => $details['metadata'] ?? $hold->metadata,
                'admin_id' => $adminId,
            ]), $balanceBefore, $heldBefore, $balanceAfter, $heldAfter);
        });
    }

    public function captureHold(int $walletId, int $holdTransactionId, string $description, ?int $adminId = null, array $details = []): CafeWalletTransaction
    {
        return DB::transaction(function () use ($walletId, $holdTransactionId, $description, $adminId, $details) {
            $wallet = CafeWallet::whereKey($walletId)->lockForUpdate()->firstOrFail();
            $hold = CafeWalletTransaction::whereKey($holdTransactionId)->lockForUpdate()->firstOrFail();
            if ((int) $hold->wallet_id !== $wallet->id || $hold->type !== 'hold' || $hold->status !== 'completed') {
                throw new RuntimeException('Hold capture must refer to a completed hold from this wallet.');
            }
            if ($existing = $this->existingIdempotentTransaction($wallet, $details['idempotency_key'] ?? null, 'hold_capture', null, $hold->id)) {
                return $existing;
            }
            if ($wallet->status !== 'active') {
                throw new RuntimeException('Only an active wallet can capture a hold.');
            }

            $remaining = $this->remainingHoldAmount($hold);
            if ($remaining <= 0) {
                throw new RuntimeException('This hold has already been fully released or captured.');
            }
            $balance = $this->toMinorUnits($wallet->balance);
            $heldBefore = $this->toMinorUnits($wallet->held_balance);
            if ($remaining > $heldBefore) {
                throw new RuntimeException('Wallet held balance is inconsistent with the hold transaction.');
            }
            $heldAfter = $heldBefore - $remaining;
            $wallet->held_balance = $this->formatMinorUnits($heldAfter);
            $wallet->save();

            return $this->recordTransaction($wallet, array_merge($details, [
                'type' => 'hold_capture',
                'amount' => $remaining,
                'description' => $description,
                'related_transaction_id' => $hold->id,
                'source_type' => $details['source_type'] ?? $hold->source_type,
                'source_id' => $details['source_id'] ?? $hold->source_id,
                'external_reference' => $details['external_reference'] ?? $hold->external_reference,
                'metadata' => $details['metadata'] ?? $hold->metadata,
                'admin_id' => $adminId,
            ]), $balance, $heldBefore, $balance, $heldAfter);
        });
    }

    public function changeStatus(int $walletId, string $status, ?int $adminId, ?string $reason = null): CafeWallet
    {
        if (!in_array($status, self::STATUSES, true)) {
            throw new InvalidArgumentException('Invalid wallet status.');
        }

        return DB::transaction(function () use ($walletId, $status, $adminId, $reason) {
            $wallet = CafeWallet::whereKey($walletId)->lockForUpdate()->firstOrFail();
            if ($wallet->status === 'closed' && $status !== 'closed') {
                throw new RuntimeException('A closed wallet cannot be reopened.');
            }
            if ($status === 'closed' && ($this->toMinorUnits($wallet->balance) !== 0 || $this->toMinorUnits($wallet->held_balance) !== 0)) {
                throw new RuntimeException('Wallet must have zero available and held balances before it can be closed.');
            }
            if ($wallet->status === $status && ($wallet->status_reason ?? null) === $reason) {
                return $wallet;
            }

            $oldStatus = $wallet->status;
            $oldValues = [
                'status' => $oldStatus,
                'status_reason' => $wallet->status_reason,
            ];
            $wallet->status = $status;
            $wallet->status_reason = $reason;
            $wallet->status_changed_at = now();
            $wallet->status_changed_by_admin_id = $adminId;
            $wallet->save();

            $reference = $this->nextReference('SYS');
            $balance = $this->toMinorUnits($wallet->balance);
            $held = $this->toMinorUnits($wallet->held_balance);
            $this->recordTransaction($wallet, [
                'type' => 'status_change',
                'reference' => $reference,
                'amount' => 0,
                'description' => 'Wallet status changed from ' . str_replace('_', ' ', $oldStatus) . ' to ' . str_replace('_', ' ', $status),
                'metadata' => ['from_status' => $oldStatus, 'to_status' => $status],
                'admin_id' => $adminId,
                'skip_audit' => true,
            ], $balance, $held, $balance, $held);

            $auditAction = $status === 'active'
                ? 'resumed'
                : ($status === 'on_hold' ? 'put_on_hold' : $status);
            $this->audit($wallet, $adminId, $auditAction, $oldValues, [
                'status' => $wallet->status,
                'status_reason' => $wallet->status_reason,
                'transaction_ref' => $reference,
            ], $reason, $reference);

            return $wallet->fresh();
        });
    }

    public function updateSettings(int $walletId, array $settings, ?int $adminId): CafeWallet
    {
        return DB::transaction(function () use ($walletId, $settings, $adminId) {
            $wallet = CafeWallet::whereKey($walletId)->lockForUpdate()->firstOrFail();
            $oldValues = $wallet->only(['low_balance_threshold', 'transaction_limit', 'allow_card_topups', 'email_on_activation']);
            $updates = [];

            if (array_key_exists('low_balance_threshold', $settings)) {
                $updates['low_balance_threshold'] = $settings['low_balance_threshold'] === null
                    ? null : $this->formatMinorUnits($this->toMinorUnits($settings['low_balance_threshold']));
            }
            if (array_key_exists('transaction_limit', $settings)) {
                $updates['transaction_limit'] = $settings['transaction_limit'] === null
                    ? null : $this->formatMinorUnits($this->toMinorUnits($settings['transaction_limit']));
            }
            foreach (['allow_card_topups', 'email_on_activation'] as $flag) {
                if (array_key_exists($flag, $settings)) {
                    $updates[$flag] = (bool) $settings[$flag];
                }
            }

            $wallet->fill($updates)->save();
            $this->audit($wallet, $adminId, 'settings_updated', $oldValues, $wallet->only(array_keys($updates)));

            return $wallet->fresh();
        });
    }

    private function recordTransaction(CafeWallet $wallet, array $details, int $balanceBefore, int $heldBefore, int $balanceAfter, int $heldAfter): CafeWalletTransaction
    {
        $reference = $details['reference'] ?? $this->nextReference(
            $details['reference_prefix'] ?? $this->prefixFor($details['type'])
        );

        $transaction = $wallet->transactions()->create([
            'transaction_ref' => $reference,
            'type' => $details['type'],
            'status' => 'completed',
            'amount' => $this->formatMinorUnits($details['amount']),
            'currency' => $wallet->currency,
            'balance_before' => $this->formatMinorUnits($balanceBefore),
            'balance_after' => $this->formatMinorUnits($balanceAfter),
            'held_balance_before' => $this->formatMinorUnits($heldBefore),
            'held_balance_after' => $this->formatMinorUnits($heldAfter),
            'description' => $details['description'],
            'note' => $details['note'] ?? null,
            'source_type' => $details['source_type'] ?? null,
            'source_id' => $details['source_id'] ?? null,
            'external_reference' => $details['external_reference'] ?? null,
            'related_transaction_id' => $details['related_transaction_id'] ?? null,
            'idempotency_key' => $details['idempotency_key'] ?? null,
            'admin_id' => $details['admin_id'] ?? null,
            'metadata' => $details['metadata'] ?? null,
            'processed_at' => now(),
        ]);

        if (!($details['skip_audit'] ?? false)) {
            $this->audit($wallet, $details['admin_id'] ?? null, $details['type'], [
                'balance' => $this->formatMinorUnits($balanceBefore),
                'held_balance' => $this->formatMinorUnits($heldBefore),
            ], [
                'transaction_ref' => $transaction->transaction_ref,
                'amount' => $transaction->amount,
                'balance' => $transaction->balance_after,
                'held_balance' => $transaction->held_balance_after,
                'related_transaction_id' => $transaction->related_transaction_id,
            ], $details['description'], $transaction->transaction_ref);
        }

        return $transaction;
    }

    private function audit(CafeWallet $wallet, ?int $adminId, string $action, ?array $oldValues, ?array $newValues, ?string $note = null, ?string $transactionRef = null): void
    {
        CafeWalletAuditLog::create([
            'wallet_id' => $wallet->id,
            'admin_id' => $adminId,
            'action' => $action,
            'transaction_ref' => $transactionRef,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'note' => $note,
            'ip_address' => request()->ip(),
            'user_agent' => substr((string) request()->userAgent(), 0, 65535) ?: null,
        ]);
    }

    private function nextReference(string $prefix): string
    {
        $year = (int) now()->format('Y');
        DB::table('cafe_wallet_reference_sequences')->insertOrIgnore([
            'prefix' => $prefix,
            'year' => $year,
            'next_value' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $sequence = DB::table('cafe_wallet_reference_sequences')
            ->where('prefix', $prefix)
            ->where('year', $year)
            ->lockForUpdate()
            ->first();

        if (!$sequence) {
            throw new RuntimeException('Unable to allocate a wallet transaction reference.');
        }

        $value = (int) $sequence->next_value;
        DB::table('cafe_wallet_reference_sequences')
            ->where('id', $sequence->id)
            ->update(['next_value' => $value + 1, 'updated_at' => now()]);

        return sprintf('%s-%d-%03d', $prefix, $year, $value);
    }

    /**
     * Resolve the reference prefix for a transaction type.
     * Throws instead of silently inventing a reference so money can never become untraceable.
     */
    private function prefixFor(string $type): string
    {
        if (!isset(self::REFERENCE_PREFIXES[$type])) {
            throw new InvalidArgumentException('No reference prefix is defined for transaction type "' . $type . '".');
        }

        return self::REFERENCE_PREFIXES[$type];
    }

    private function existingIdempotentTransaction(CafeWallet $wallet, ?string $key, ?string $type = null, ?int $amount = null, ?int $relatedTransactionId = null): ?CafeWalletTransaction
    {
        if ($key === null || $key === '') {
            return null;
        }

        $existing = CafeWalletTransaction::where('idempotency_key', $key)->first();
        if ($existing && (int) $existing->wallet_id !== $wallet->id) {
            throw new RuntimeException('This idempotency key has already been used for another wallet.');
        }
        if ($existing && (($type !== null && $existing->type !== $type)
            || ($amount !== null && $this->toMinorUnits($existing->amount) !== $amount)
            || ($relatedTransactionId !== null && (int) $existing->related_transaction_id !== $relatedTransactionId))) {
            throw new RuntimeException('This idempotency key was already used for a different wallet operation.');
        }

        return $existing;
    }

    private function remainingHoldAmount(CafeWalletTransaction $hold): int
    {
        $settled = CafeWalletTransaction::where('related_transaction_id', $hold->id)
            ->whereIn('type', ['hold_release', 'hold_capture'])
            ->where('status', 'completed')
            ->get(['amount'])->sum(fn ($transaction) => $this->toMinorUnits($transaction->amount));

        return $this->toMinorUnits($hold->amount) - $settled;
    }

    private function assertCanReceiveFunds(CafeWallet $wallet): void
    {
        if ($wallet->status === 'closed') {
            throw new RuntimeException('A closed wallet cannot receive funds.');
        }
    }

    private function assertCanSpend(CafeWallet $wallet, int $amount): void
    {
        if (!$wallet->member()->where('has_cafe_wallet_access', 1)->exists()) {
            throw new RuntimeException('Café Wallet access is disabled for this member.');
        }
        if ($wallet->status !== 'active') {
            throw new RuntimeException('Wallet is not active and cannot be used.');
        }
        if ($wallet->transaction_limit !== null && $amount > $this->toMinorUnits($wallet->transaction_limit)) {
            throw new RuntimeException('Amount exceeds the per-transaction limit.');
        }
        if ($amount > $this->toMinorUnits($wallet->balance)) {
            throw new RuntimeException('Insufficient wallet balance.');
        }
    }

    /**
     * Wallet number format: RCW YYUT XXXX
     *   RCW  - fixed prefix
     *   YY   - last two digits of the current year
     *   UT   - 2-digit member user type (research_cafes.current_level)
     *   XXXX - 4 random digits, unique across wallets
     * Example: RCW 2602 4827
     */
    private function newWalletNumber(ResearchCafe $member): string
    {
        $year = now()->format('y');
        $userType = str_pad((string) (int) ($member->current_level ?? 0), 2, '0', STR_PAD_LEFT);

        do {
            $number = 'RCW ' . $year . $userType . ' ' . random_int(1000, 9999);
        } while (CafeWallet::where('wallet_number', $number)->exists());

        return $number;
    }

    private function toPositiveMinorUnits($amount): int
    {
        $minor = $this->toMinorUnits($amount);
        if ($minor <= 0) {
            throw new InvalidArgumentException('Amount must be greater than zero.');
        }

        return $minor;
    }

    private function toMinorUnits($amount): int
    {
        $amount = trim((string) $amount);
        if (!preg_match('/^\d{1,12}(?:\.\d{1,2})?$/', $amount)) {
            throw new InvalidArgumentException('Amount must be a non-negative value with no more than two decimal places.');
        }

        [$whole, $fraction] = array_pad(explode('.', $amount, 2), 2, '');
        $minor = ((int) $whole * 100) + (int) str_pad($fraction, 2, '0');
        $this->assertFitsDecimal($minor);

        return $minor;
    }

    private function formatMinorUnits(int $minor): string
    {
        return intdiv($minor, 100) . '.' . str_pad((string) ($minor % 100), 2, '0', STR_PAD_LEFT);
    }

    private function assertFitsDecimal(int $minor): void
    {
        if ($minor < 0 || $minor > 99999999999999) {
            throw new InvalidArgumentException('Amount exceeds the wallet balance limit.');
        }
    }
}
