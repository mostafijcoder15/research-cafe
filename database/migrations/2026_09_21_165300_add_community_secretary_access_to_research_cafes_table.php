<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('research_cafes', function (Blueprint $table) {
            $table->unsignedTinyInteger('has_community_secretary_access')
                ->default(0)
                ->after('has_community_ambassador_advisor_access')
                ->comment('1 = Yes community Secretary tools; 0 = No');
        });
    }

    public function down(): void
    {
        Schema::table('research_cafes', function (Blueprint $table) {
            $table->dropColumn('has_community_secretary_access');
        });
    }
};
