<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('research_cafes', function (Blueprint $table) {
            $table->unsignedTinyInteger('has_community_ambassador_access')
                ->default(0)
                ->after('has_community_ambassador_advisor_access')
                ->comment('1 = community Ambassador tools; 0 = No');

            $table->unsignedTinyInteger('has_community_advisor_access')
                ->default(0)
                ->after('has_community_ambassador_access')
                ->comment('1 = community Advisor tools; 0 = No');
        });

        if (Schema::hasColumn('research_cafes', 'has_community_ambassador_advisor_access')) {
            DB::table('research_cafes')
                ->where('has_community_ambassador_advisor_access', 1)
                ->update([
                    'has_community_ambassador_access' => 1,
                    'has_community_advisor_access' => 1,
                ]);
        }
    }

    public function down(): void
    {
        Schema::table('research_cafes', function (Blueprint $table) {
            $table->dropColumn([
                'has_community_ambassador_access',
                'has_community_advisor_access',
            ]);
        });
    }
};
