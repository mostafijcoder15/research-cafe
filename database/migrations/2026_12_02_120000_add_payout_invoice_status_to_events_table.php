<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            if (Schema::hasColumn('events', 'payout_invoice_status')) {
                return;
            }

            $column = $table->string('payout_invoice_status', 20)->default('pending');

            if (Schema::hasColumn('events', 'earnings_accepted')) {
                $column->after('earnings_accepted');
            }

            $column->index();
        });

        // Sync already approved / on-hold payouts that existed before this column.
        if (Schema::hasTable('payout_invoices')) {
            DB::statement(
                "UPDATE events e
                 INNER JOIN payout_invoices p ON p.event_id = e.id
                 SET e.payout_invoice_status = p.approval_status
                 WHERE p.approval_status IN ('pending','hold','approved')"
            );
        }
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            if (Schema::hasColumn('events', 'payout_invoice_status')) {
                $table->dropColumn('payout_invoice_status');
            }
        });
    }
};
