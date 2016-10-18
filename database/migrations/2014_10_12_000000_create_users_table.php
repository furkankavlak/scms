<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->tinyInteger('group_id')->default(1);
            $table->tinyInteger('team_id')->default(0);
            $table->mediumInteger('department_id');
            $table->tinyInteger('grade')->nullable();
            $table->tinyInteger('gender')->nullable();
            $table->string('student_number');
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone');
            $table->date('birthday');
            $table->string('photo', 44)->nullable();
            $table->longText('bio')->nullable();
            $table->string('website')->nullable();
            $table->string('password');
            $table->boolean('whatsapp')->default(0);
            $table->boolean('confirmed')->default(0);
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('users');
    }
}
