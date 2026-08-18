<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Landing table for the 4 Core situational trend exports (e.g.
 * OhioSt4Core23a.txt) — one row per team / type / criteria.
 *
 * Kept as its own table rather than merged into team_situational_records:
 * the export carries full history plus fields we do not compute (MRT windows,
 * average line, result strings), and its totals cover far more seasons than
 * upcoming_events holds. Keeping them side by side makes them comparable.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('four_core_trends', function (Blueprint $table) {
            $table->id();
            $table->string('team_name', 60);
            $table->unsignedBigInteger('team_id')->nullable();   // resolved where possible
            $table->unsignedTinyInteger('league')->nullable();
            $table->string('type', 10);                          // SU | ATS | OUATS
            $table->string('criteria', 40);                      // HOME, ROAD FAVORITES, ...

            $table->date('next_game_date')->nullable();
            $table->string('trend', 60)->nullable();
            $table->string('mrt2', 20)->nullable();
            $table->string('mrt3', 20)->nullable();
            $table->string('mrt4', 20)->nullable();
            $table->string('ty', 30)->nullable();                // "37-5|88%"

            $table->string('next_game_line', 20)->nullable();    // number, or "Z"
            $table->string('avg_line', 20)->nullable();
            $table->string('avg_ld', 20)->nullable();
            $table->string('this_year', 30)->nullable();

            $table->unsignedSmallInteger('overall_w')->nullable();
            $table->unsignedSmallInteger('overall_l')->nullable();
            $table->string('overall_pct', 10)->nullable();
            $table->text('result_string')->nullable();           // W|L|W... or O|U|U...

            $table->string('source_file', 120)->nullable();
            $table->timestamps();

            $table->unique(['team_name', 'type', 'criteria'], 'fct_team_type_criteria');
            $table->index(['team_id', 'league']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('four_core_trends');
    }
};
