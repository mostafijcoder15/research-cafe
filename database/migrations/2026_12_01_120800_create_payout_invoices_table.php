<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payout_invoices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('event_id');
            $table->unsignedBigInteger('host_id');
            $table->string('approval_status', 20)->default('pending');
            $table->string('invoice_no', 50)->nullable();
            $table->date('invoice_date')->nullable();
            $table->decimal('amount', 12, 2)->nullable();
            $table->string('currency', 8)->nullable();
            $table->timestamps();

            $table->unique('event_id');
            $table->unique('invoice_no');
            $table->index('host_id');
            $table->index('approval_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payout_invoices');
    }
};
