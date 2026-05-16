<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wnba_raw_games', function (Blueprint $table) {
            $table->id();
            $table->string('team', 64);
            $table->string('season', 8);
            $table->date('game_date');
            $table->string('month', 8);
            $table->string('opponent', 32);
            $table->string('score', 64)->nullable();
            $table->string('ats', 32)->nullable();
            $table->string('ats_result', 4)->nullable();
            $table->string('ou', 32)->nullable();
            $table->boolean('is_home')->default(false);
            $table->boolean('is_favorite')->default(false);
            $table->timestamps();

            $table->index(['team', 'season', 'month']);
            $table->index('game_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wnba_raw_games');
    }
};
