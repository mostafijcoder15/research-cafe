<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('campus_suggestions', function (Blueprint $table) {
            $table->text('rejection_remarks')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('campus_suggestions', function (Blueprint $table) {
            $table->dropColumn('rejection_remarks');
        });
    }
};
