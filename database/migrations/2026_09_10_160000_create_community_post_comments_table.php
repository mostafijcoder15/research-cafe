<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCommunityPostCommentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('community_post_comments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('community_post_id');
            $table->unsignedBigInteger('admin_id')->nullable(); // admin commenter
            $table->unsignedBigInteger('member_id')->nullable(); // cafe member commenter
            $table->text('body');
            $table->unsignedTinyInteger('status')->default(1); // 1 = active, 0 = deleted
            $table->timestamps();

            $table->index('community_post_id');
            $table->index(['community_post_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('community_post_comments');
    }
}
