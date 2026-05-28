<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCfb4sTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('cfb4s')) {
            return;
        }

        Schema::create('cfb4s', function (Blueprint $table) {
            $table->id();
            $table->integer('team_id');
            $table->string('Active');
            $table->string('line')->nullable();
            $table->string('home')->nullable();
            $table->string('away')->nullable();
            $table->string('day', 50)->default('');
            $table->string('favs')->nullable();
            $table->string('dogs')->nullable();
            $table->string('foe')->nullable();
            $table->string('foe_play')->nullable();
            $table->string('dup_line')->nullable();
            $table->string('game')->nullable();
            $table->string('status')->nullable();
            $table->string('series')->nullable();
            $table->string('Gtendy')->nullable();
            $table->longText('Gdata')->nullable();
            $table->longText('BoxesData')->nullable();
            $table->longText('RushingStats')->nullable();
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
        Schema::dropIfExists('cfb4s');
    }
}
