<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNfl4sTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('nfl4s', function (Blueprint $table) {
            $table->id();
            $table->integer('team_id');
            $table->string('line');
            $table->string('home');
            $table->string('away');
            $table->date('day');
            $table->string('favs');
            $table->string('dogs');
            $table->string('dup_line'); 
            $table->string('game'); 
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
        Schema::dropIfExists('nfl4s');
    }
}
