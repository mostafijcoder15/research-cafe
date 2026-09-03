<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateCommunityAdvisorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('community_advisors', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('community_id');
            $table->unsignedBigInteger('advisor_id');
            $table->timestamps();

            $table->unique(['community_id', 'advisor_id']);
            $table->index('advisor_id');
        });

        // Backfill from existing single advisor_id on communities
        $rows = DB::table('communities')
            ->whereNotNull('advisor_id')
            ->select('id', 'advisor_id', 'created_at', 'updated_at')
            ->get();

        foreach ($rows as $row) {
            DB::table('community_advisors')->insert([
                'community_id' => $row->id,
                'advisor_id'   => $row->advisor_id,
                'created_at'   => $row->created_at,
                'updated_at'   => $row->updated_at,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('community_advisors');
    }
}
