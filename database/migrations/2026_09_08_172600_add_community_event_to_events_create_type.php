<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddCommunityEventToEventsCreateType extends Migration
{
    public function up()
    {
        DB::statement("ALTER TABLE events MODIFY create_type ENUM('event','workshop','course','community_event') NOT NULL DEFAULT 'event'");
    }

    public function down()
    {
        DB::statement("ALTER TABLE events MODIFY create_type ENUM('event','workshop','course') NOT NULL DEFAULT 'event'");
    }
}
