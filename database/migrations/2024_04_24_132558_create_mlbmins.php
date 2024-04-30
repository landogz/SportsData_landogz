<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMlbmins extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mlbmins', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('team_id')->nullable();
            $table->string('MLine');
            $table->string('Even');
            $table->string('Np');
            $table->string('Week_Text');
            $table->string('Series_Text');
            $table->string('Week_header_Text');
            $table->string('Game_Number');
            $table->string('Category');
            $table->string('Middle_text');
            $table->string('game')->default('today');
            $table->string('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mlbmins');
    }
}
