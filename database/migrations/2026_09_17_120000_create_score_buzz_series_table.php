<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Score Buzz — the full head-to-head series history a team carries against
 * each foe it meets (the "VS Conference" strip). One row per meeting, back as
 * far as the feed goes (1980 for the older Big Ten rivalries). This history is
 * curated reference data that predates the app's own scores table, so it lives
 * in its own table rather than being derived from upcoming_events/scores.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('score_buzz_series', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('team_id');          // logical team id (situational-record space)
            $table->unsignedTinyInteger('league')->default(2); // 1 = NFL, 2 = CFB
            $table->string('foe_name', 64);
            $table->date('game_date')->nullable();
            $table->decimal('line', 5, 1)->nullable();
            $table->smallInteger('team_score')->default(0);
            $table->smallInteger('foe_score')->default(0);
            $table->string('su', 3)->nullable();         // W / L / T / Z(unplayed)
            $table->string('ats', 3)->nullable();        // W / L / T / WX / LX / Z
            $table->decimal('ou_line', 5, 1)->nullable();
            $table->string('ou_ats', 2)->nullable();     // O / U / T / ''
            $table->boolean('played')->default(true);
            $table->unsignedInteger('row_order')->default(0);
            $table->timestamps();

            $table->unique(['team_id', 'league', 'foe_name', 'game_date'], 'sbs_team_foe_date_unq');
            $table->index(['team_id', 'league'], 'sbs_team_league_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('score_buzz_series');
    }
};
