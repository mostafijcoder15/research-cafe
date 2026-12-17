<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // sql/update.sql is the source of truth and may have added this column already.
        if (Schema::hasColumn('research_cafes', 'has_cafe_wallet_access')) {
            return;
        }

        Schema::table('research_cafes', function (Blueprint $table) {
            $table->unsignedTinyInteger('has_cafe_wallet_access')
                ->default(0)
                ->after('has_community_secretary_access')
                ->comment('1 = Yes Café Wallet access; 0 = No');
        });
    }

    public function down(): void
    {
        if (!Schema::hasColumn('research_cafes', 'has_cafe_wallet_access')) {
            return;
        }

        Schema::table('research_cafes', function (Blueprint $table) {
            $table->dropColumn('has_cafe_wallet_access');
        });
    }
};
