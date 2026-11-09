<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBlockColumnsToCommunityGroupMembersTable extends Migration
{
    public function up()
    {
        Schema::table('community_group_members', function (Blueprint $table) {
            $table->unsignedTinyInteger('is_blocked')->default(0)->after('status');
            $table->dateTime('blocked_at')->nullable()->after('is_blocked');
            $table->unsignedBigInteger('blocked_by')->nullable()->after('blocked_at');
        });
    }

    public function down()
    {
        Schema::table('community_group_members', function (Blueprint $table) {
            $table->dropColumn(['is_blocked', 'blocked_at', 'blocked_by']);
        });
    }
}
