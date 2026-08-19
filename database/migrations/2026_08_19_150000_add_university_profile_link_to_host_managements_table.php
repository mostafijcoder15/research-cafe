<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('host_managements', function (Blueprint $table) {
            if (!Schema::hasColumn('host_managements', 'university_profile_link')) {
                $table->string('university_profile_link')->nullable()->after('academic_profile_linkedin');
            }
        });
    }

    public function down(): void
    {
        Schema::table('host_managements', function (Blueprint $table) {
            if (Schema::hasColumn('host_managements', 'university_profile_link')) {
                $table->dropColumn('university_profile_link');
            }
        });
    }
};
