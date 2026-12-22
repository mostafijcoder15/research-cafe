<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Consultant Q&A conversation per member booking (member portal
     * "Contact your Consultant" card + admin reply modal).
     *
     * Each table is created only when it does not already exist, so the
     * migration is safe to run on environments where the table was created
     * manually.
     */
    public function up(): void
    {
        if (!Schema::hasTable('consultant_conversations')) {
            Schema::create('consultant_conversations', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('event_id');
                $table->unsignedBigInteger('member_id'); // research_cafes.id (member who booked)
                $table->unsignedBigInteger('booking_id')->nullable(); // seat_reservation_memberships.id
                $table->unsignedBigInteger('consultant_member_id')->nullable(); // research_cafes.id of host (when host_type = member)
                $table->unsignedBigInteger('consultant_company_id')->nullable(); // companies.id (when host_type = company)
                $table->string('status', 16)->default('open'); // open | locked
                $table->timestamp('last_message_at')->nullable();
                $table->timestamp('member_last_read_at')->nullable();
                $table->timestamp('admin_last_read_at')->nullable();
                $table->timestamps();

                $table->unique(['event_id', 'member_id']);
                $table->index('member_id');
                $table->index('booking_id');
                $table->index('last_message_at');
            });
        }

        if (!Schema::hasTable('consultant_messages')) {
            Schema::create('consultant_messages', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('conversation_id');
                $table->string('sender_type', 16); // member | admin
                $table->unsignedBigInteger('sender_id')->nullable(); // research_cafes.id or admins.id
                $table->longText('body'); // sanitized HTML (Quill)
                $table->timestamps();

                $table->index(['conversation_id', 'id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('consultant_messages');
        Schema::dropIfExists('consultant_conversations');
    }
};
