<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('seat_reservation_memberships', function (Blueprint $table) {
            if (!Schema::hasColumn('seat_reservation_memberships', 'refund_reason')) {
                $table->text('refund_reason')->nullable()->after('attendance_status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('seat_reservation_memberships', function (Blueprint $table) {
            if (Schema::hasColumn('seat_reservation_memberships', 'refund_reason')) {
                $table->dropColumn('refund_reason');
            }
        });
    }
};
