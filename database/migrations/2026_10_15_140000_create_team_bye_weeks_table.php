<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Bye weeks as rows of their own.
 *
 * Marc: "some games are BYE Week - I want Ian to add these Rows - bye or OPEN
 * so claude has a place to grab - no update - weather - bye week image."
 *
 * A bye is not a game, so it cannot live in upcoming_events: there is no
 * opponent to join to, no line to grade, and every pipeline that walks that
 * table would have to learn to skip it. It gets its own table instead, and the
 * card reads the two together.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('team_bye_weeks', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('league');          // 1 = NFL, 2 = CFB
            $table->string('season', 10);
            $table->unsignedInteger('team_id');
            // Tuesday-anchored, so a bye matches the week a card is looking at
            // however the league moves kickoffs around inside it.
            $table->date('week_start');
            // What Marc dated the row, when he dated it at all.
            $table->date('row_date')->nullable();
            // Marc's own word for it: BYE in the pros, OPEN in college.
            $table->string('label', 8)->default('BYE');
            // 'marc'    = authored, never overwritten by the derivation
            // 'derived' = inferred from a hole in the schedule
            $table->string('source', 12)->default('derived');
            $table->timestamps();

            $table->unique(['league', 'season', 'team_id', 'week_start'], 'team_bye_weeks_unique');
            $table->index(['league', 'season', 'week_start']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('team_bye_weeks');
    }
};
