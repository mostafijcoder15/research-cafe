<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // sql/update.sql is the source of truth; skip if it already created the table.
        if (Schema::hasTable('cafe_wallet_reference_sequences')) {
            return;
        }

        Schema::create('cafe_wallet_reference_sequences', function (Blueprint $table) {
            $table->id();
            $table->string('prefix', 8);
            $table->unsignedSmallInteger('year');
            $table->unsignedBigInteger('next_value')->default(1);
            $table->timestamps();

            $table->unique(['prefix', 'year'], 'cafe_wallet_ref_seq_prefix_year_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cafe_wallet_reference_sequences');
    }
};
