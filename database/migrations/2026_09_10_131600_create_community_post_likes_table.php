<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCommunityPostLikesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('community_post_likes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('community_post_id');
            $table->unsignedBigInteger('admin_id')->nullable(); // admin liker
            $table->unsignedBigInteger('member_id')->nullable(); // cafe member liker (research_cafes)
            $table->timestamps();

            $table->index('community_post_id');
            $table->unique(['community_post_id', 'admin_id'], 'cpl_post_admin_unique');
            $table->unique(['community_post_id', 'member_id'], 'cpl_post_member_unique');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('community_post_likes');
    }
}
