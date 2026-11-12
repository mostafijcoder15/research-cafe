<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFreeReservationCancellation extends Migration
{
    public function up()
    {
        Schema::table('seat_reservation_memberships', function (Blueprint $table) {
            if (!Schema::hasColumn('seat_reservation_memberships', 'cancelled_at')) {
                $table->timestamp('cancelled_at')->nullable()->after('reserved_at');
            }
        });

        if (!Schema::hasTable('seat_reservation_cancellation_logs')) {
            Schema::create('seat_reservation_cancellation_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('reservation_id');
                $table->unsignedBigInteger('event_id');
                $table->unsignedBigInteger('member_id');
                $table->string('ref_no')->nullable();
                $table->dateTime('cancelled_at');

                $table->index('reservation_id');
                $table->index('event_id');
                $table->index('member_id');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('seat_reservation_cancellation_logs');

        Schema::table('seat_reservation_memberships', function (Blueprint $table) {
            if (Schema::hasColumn('seat_reservation_memberships', 'cancelled_at')) {
                $table->dropColumn('cancelled_at');
            }
        });
    }
}
