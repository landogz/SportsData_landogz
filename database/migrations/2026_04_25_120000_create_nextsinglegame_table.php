<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Used by nba:fetch-games (NbaFetchGames::storeSingleGame).
     */
    public function up(): void
    {
        Schema::create('nextsinglegame', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('team_id');
            $table->string('game', 32);
            $table->longText('games')->nullable();
            $table->timestamps();

            $table->unique(['team_id', 'game']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nextsinglegame');
    }
};
