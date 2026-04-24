<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMlbMrtTable extends Migration
{
    public function up()
    {
        Schema::create('mlb_mrt', function (Blueprint $table) {
            $table->id();
            $table->string('team_id', 10);
            $table->string('metric', 50);
            $table->tinyInteger('wins')->default(0);
            $table->tinyInteger('losses')->default(0);
            $table->enum('streak_direction', ['W','L'])->nullable();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->unique(['team_id', 'metric'], 'unique_team_metric');
        });
    }

    public function down()
    {
        Schema::dropIfExists('mlb_mrt');
    }
}
