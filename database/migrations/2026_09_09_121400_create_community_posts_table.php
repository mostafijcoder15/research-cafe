<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCommunityPostsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('community_posts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('community_id');
            $table->unsignedBigInteger('member_id')->nullable(); // feed author (research_cafes)
            $table->unsignedBigInteger('created_by')->nullable(); // admin audit
            $table->unsignedBigInteger('updated_by')->nullable(); // admin audit
            $table->string('type', 20)->default('post'); // post | resource
            $table->string('title')->nullable();
            $table->longText('body')->nullable();
            $table->unsignedBigInteger('image')->nullable(); // media id (AWS)
            $table->string('link_url', 500)->nullable();
            $table->string('link_title')->nullable();
            $table->string('link_meta')->nullable();
            $table->boolean('is_pinned')->default(false);
            $table->unsignedInteger('likes_count')->default(0);
            $table->unsignedInteger('comments_count')->default(0);
            $table->tinyInteger('status')->default(1); // 1 = active; 0 = hidden/deleted
            $table->timestamps();

            $table->index('community_id');
            $table->index(['community_id', 'type', 'status']);
            $table->index(['community_id', 'is_pinned', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('community_posts');
    }
}
