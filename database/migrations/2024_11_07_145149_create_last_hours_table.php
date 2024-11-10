<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLastHourTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('last_hour', function (Blueprint $table) {
            $table->increments(id);
            $table->integer('event_id',)->nullable()->default('NULL');
            $table->integer('rot',)->nullable()->default('NULL');
            $table->string('last_hour_value',45)->nullable()->default('NULL');
            $table->datetime('created_at')->nullable()->default('NULL');
            $table->timestamp('updated_at')->nullable()->default('NULL');
            $table->primary('id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('last_hour');
    }
}