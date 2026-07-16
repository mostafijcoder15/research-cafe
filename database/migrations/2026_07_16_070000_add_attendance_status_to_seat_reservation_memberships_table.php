<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('seat_reservation_memberships', function (Blueprint $table) {
            if (!Schema::hasColumn('seat_reservation_memberships', 'attendance_status')) {
                $table->string('attendance_status', 20)
                    ->default('confirmed')
                    ->comment('confirmed|attended|absent|pending');
            }
        });
    }

    public function down(): void
    {
        Schema::table('seat_reservation_memberships', function (Blueprint $table) {
            if (Schema::hasColumn('seat_reservation_memberships', 'attendance_status')) {
                $table->dropColumn('attendance_status');
            }
        });
    }
};
