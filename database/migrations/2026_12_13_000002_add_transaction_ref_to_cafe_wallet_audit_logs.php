<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // sql/update.sql is the source of truth and may already define this column.
        if (!Schema::hasTable('cafe_wallet_audit_logs')
            || Schema::hasColumn('cafe_wallet_audit_logs', 'transaction_ref')) {
            return;
        }

        Schema::table('cafe_wallet_audit_logs', function (Blueprint $table) {
            $table->string('transaction_ref', 64)->nullable()->after('action');
            $table->index('transaction_ref', 'cafe_wallet_audit_logs_transaction_ref_index');
        });
    }

    public function down(): void
    {
        // Audit logs are immutable financial records; never drop this column.
        if (!Schema::hasTable('cafe_wallet_audit_logs')
            || !Schema::hasColumn('cafe_wallet_audit_logs', 'transaction_ref')) {
            return;
        }

        Schema::table('cafe_wallet_audit_logs', function (Blueprint $table) {
            $table->dropColumn('transaction_ref');
        });
    }
};
