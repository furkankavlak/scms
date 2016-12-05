<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEventsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('events', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('slug');
            $table->string('place');
            $table->longText('address');
            $table->longText('description');
            $table->datetime('start_at');
            $table->datetime('end_at');
            $table->float('price', 8, 2);
            $table->smallInteger('quota');
            $table->tinyInteger('organizer_id');
            $table->string('link');
            $table->string('photo')->nullable();
            $table->boolean('application_form');
            $table->boolean('hide_quota');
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
        Schema::drop('events');
    }
}
