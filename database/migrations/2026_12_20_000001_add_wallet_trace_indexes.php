<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Wallet ledger rows link to a booking via (source_type, source_id):
     *   source_type = 'seat_booking', source_id = seat_reservation_memberships.id
     * The booking points back via seat_reservation_memberships.transaction_id
     * = cafe_wallet_transactions.transaction_ref.
     *
     * These indexes make both directions fast. Safe to re-run.
     */
    public function up(): void
    {
        if (Schema::hasTable('cafe_wallet_transactions')
            && !$this->indexExists('cafe_wallet_transactions', 'cafe_wallet_tx_source_type_source_id_idx')) {
            Schema::table('cafe_wallet_transactions', function (Blueprint $table) {
                $table->index(['source_type', 'source_id'], 'cafe_wallet_tx_source_type_source_id_idx');
            });
        }

        if (Schema::hasTable('seat_reservation_memberships')
            && !$this->indexExists('seat_reservation_memberships', 'seat_reservation_memberships_transaction_id_index')) {
            Schema::table('seat_reservation_memberships', function (Blueprint $table) {
                $table->index('transaction_id', 'seat_reservation_memberships_transaction_id_index');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('cafe_wallet_transactions')
            && $this->indexExists('cafe_wallet_transactions', 'cafe_wallet_tx_source_type_source_id_idx')) {
            Schema::table('cafe_wallet_transactions', function (Blueprint $table) {
                $table->dropIndex('cafe_wallet_tx_source_type_source_id_idx');
            });
        }

        if (Schema::hasTable('seat_reservation_memberships')
            && $this->indexExists('seat_reservation_memberships', 'seat_reservation_memberships_transaction_id_index')) {
            Schema::table('seat_reservation_memberships', function (Blueprint $table) {
                $table->dropIndex('seat_reservation_memberships_transaction_id_index');
            });
        }
    }

    private function indexExists(string $table, string $index): bool
    {
        if (DB::connection()->getDriverName() === 'sqlite') {
            return collect(DB::select("PRAGMA index_list('{$table}')"))
                ->contains(fn ($row) => ($row->name ?? null) === $index);
        }

        return collect(DB::select(
            'SELECT INDEX_NAME FROM information_schema.STATISTICS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND INDEX_NAME = ?',
            [$table, $index]
        ))->isNotEmpty();
    }
};
