<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCommunityMemberRemovalLogsTable extends Migration
{
    public function up()
    {
        Schema::create('community_member_removal_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('community_id');
            $table->unsignedBigInteger('member_id');
            $table->unsignedBigInteger('removed_by');
            $table->dateTime('removed_at');

            $table->index('community_id');
            $table->index('member_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('community_member_removal_logs');
    }
}
