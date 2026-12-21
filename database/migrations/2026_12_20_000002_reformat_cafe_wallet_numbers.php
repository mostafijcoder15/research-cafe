<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Reformat existing wallet numbers to the new convention: RCW YYUT XXXX
     *   YY   - last two digits of the activation year
     *   UT   - 2-digit member user type (research_cafes.current_level)
     *   XXXX - 4 random digits, unique across wallets
     * Wallets already in the new format are skipped.
     */
    public function up(): void
    {
        if (!Schema::hasTable('cafe_wallets')) {
            return;
        }

        $wallets = DB::table('cafe_wallets as w')
            ->leftJoin('research_cafes as m', 'm.id', '=', 'w.member_id')
            ->select('w.id', 'w.wallet_number', 'w.activated_at', 'w.created_at', 'm.current_level')
            ->get();

        foreach ($wallets as $wallet) {
            if (preg_match('/^RCW \d{4} \d{4}$/', (string) $wallet->wallet_number)) {
                continue;
            }

            $stamp = $wallet->activated_at ?? $wallet->created_at;
            $year = $stamp ? \Carbon\Carbon::parse($stamp)->format('y') : now()->format('y');
            $userType = str_pad((string) (int) ($wallet->current_level ?? 0), 2, '0', STR_PAD_LEFT);

            do {
                $number = 'RCW ' . $year . $userType . ' ' . random_int(1000, 9999);
            } while (DB::table('cafe_wallets')->where('wallet_number', $number)->exists());

            DB::table('cafe_wallets')
                ->where('id', $wallet->id)
                ->update(['wallet_number' => $number, 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        // Wallet numbers are identifiers used on receipts/emails; do not revert.
    }
};
