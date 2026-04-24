<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMlbQualifiersTable extends Migration
{
    public function up()
    {
        Schema::create('mlb_qualifiers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('game_id');
            $table->string('team_id', 10);
            $table->date('game_date');
            $table->enum('site', ['home','away']);

            $table->string('day_record', 10)->nullable();
            $table->string('day_site_record', 15)->nullable();
            $table->string('game_number_record', 20)->nullable();
            $table->string('series_mrt_record', 10)->nullable();
            $table->string('series_site_record', 20)->nullable();

            $table->decimal('core_ratio', 5, 2)->nullable();
            $table->decimal('mrt_ratio', 5, 2)->nullable();
            $table->tinyInteger('congruence_score')->nullable();
            $table->boolean('qualifies')->default(false);
            $table->enum('direction', ['good','bad','misc'])->nullable();
            $table->tinyInteger('conviction_score')->nullable();

            $table->integer('moneyline')->nullable();
            $table->timestamps();

            $table->index('game_date', 'idx_q_game_date');
            $table->index('direction', 'idx_q_direction');
            $table->unique(['game_id', 'team_id'], 'unique_game_team');
        });
    }

    public function down()
    {
        Schema::dropIfExists('mlb_qualifiers');
    }
}
