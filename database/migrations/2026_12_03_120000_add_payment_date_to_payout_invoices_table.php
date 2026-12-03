<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payout_invoices', function (Blueprint $table) {
            if (! Schema::hasColumn('payout_invoices', 'payment_date')) {
                $table->date('payment_date')->nullable()->after('invoice_date');
            }
        });
    }

    public function down(): void
    {
        Schema::table('payout_invoices', function (Blueprint $table) {
            if (Schema::hasColumn('payout_invoices', 'payment_date')) {
                $table->dropColumn('payment_date');
            }
        });
    }
};
