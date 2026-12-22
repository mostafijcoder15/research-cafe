<?php

use App\Models\CafeWallet;
use App\Models\CafeWalletTransaction;
use App\Services\CafeWalletService;
use Illuminate\Database\Seeder;

/**
 * Demo card top-up transactions for the member portal wallet history.
 * Usage: php artisan db:seed --class=CafeWalletTopupDemoSeeder
 * Safe to re-run: each demo charge id is used as the idempotency key.
 */
class CafeWalletTopupDemoSeeder extends Seeder
{
    public function run()
    {
        $wallet = CafeWallet::where('member_id', 42)->first();

        if (!$wallet) {
            $this->command->warn('Member 42 wallet not found — skipping demo top-ups.');
            return;
        }

        $service = app(CafeWalletService::class);

        $topups = [
            ['amount' => 25, 'last4' => '4242', 'brand' => 'visa',       'charge_id' => 'ch_demo_topup_001'],
            ['amount' => 50, 'last4' => '4444', 'brand' => 'mastercard', 'charge_id' => 'ch_demo_topup_002'],
            ['amount' => 10, 'last4' => '1881', 'brand' => 'visa',       'charge_id' => 'ch_demo_topup_003'],
        ];

        foreach ($topups as $topup) {
            if (CafeWalletTransaction::where('external_reference', $topup['charge_id'])->exists()) {
                continue;
            }

            $transaction = $service->memberTopUp($wallet->id, $topup['amount'], 'Wallet top-up', [
                'source_type' => 'card',
                'external_reference' => $topup['charge_id'],
                'idempotency_key' => $topup['charge_id'],
                'metadata' => [
                    'last4' => $topup['last4'],
                    'card_brand' => $topup['brand'],
                    'charge_id' => $topup['charge_id'],
                ],
            ]);

            $this->command->info("Top-up {$transaction->transaction_ref} +£{$transaction->amount} (Card •••• {$topup['last4']})");
        }
    }
}
