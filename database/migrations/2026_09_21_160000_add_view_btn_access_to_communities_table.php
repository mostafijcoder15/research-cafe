<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('communities', function (Blueprint $table) {
            $table->unsignedTinyInteger('view_btn_access')
                ->default(1)
                ->after('status')
                ->comment('1 = Active (View allowed), 0 = Suspend (View blocked)');
        });

        DB::table('communities')
            ->where('status', 'suspended')
            ->update([
                'status' => 'published',
                'view_btn_access' => 0,
            ]);
    }

    public function down(): void
    {
        Schema::table('communities', function (Blueprint $table) {
            $table->dropColumn('view_btn_access');
        });
    }
};
