<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMeetingsUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('meetings_users', function (Blueprint $table) {
            $table->integer('meeting_id');
            $table->integer('user_id');
            // $table->timestamps();
        });

        Schema::table('meetings_users', function(Blueprint $table) {
            $table->primary(array('meeting_id', 'user_id'));
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('meetings_users');
    }
}
