<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campus_suggestions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('member_id');
            $table->string('university_name', 255)->nullable();
            $table->unsignedInteger('country_id')->nullable();
            $table->string('country_name', 150)->nullable();
            $table->string('member_name', 255)->nullable();
            $table->string('member_email', 255)->nullable();
            $table->json('programmes')->nullable();
            $table->string('faculty_name', 255)->nullable();
            $table->string('faculty_designation', 255)->nullable();
            $table->string('faculty_email', 255)->nullable();
            $table->unsignedInteger('interested_students')->nullable();
            $table->text('additional_notes')->nullable();
            $table->tinyInteger('status')->default(0)->comment('0 = pending, 1 = approved, 2 = denied');
            $table->unsignedBigInteger('reviewed_by')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->index('member_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campus_suggestions');
    }
};
