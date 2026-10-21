<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Clears the nba4s rows nba:fetch-games misfiled.
 *
 * It keyed the board by odds.team_id, which is teams.team_id, while every
 * reader joins nba4s.team_id to teams.id. The numbers overlap, so the rows
 * landed on whichever team happened to own that primary key: Brooklyn's games
 * under Wagner, New York's under Murray St, a couple under Brazilian and
 * English football clubs. Running every minute, it kept them fresh.
 *
 * None of them carry board data - no line, no foe, no records - only the
 * scheduled-games JSON the command writes. So they are safe to drop, and the
 * command (fixed alongside this) will write the same JSON to the right rows.
 *
 * team_id 0 and -1 are left alone: they are not teams at all but the board's
 * banner and totals rows, which is why they match no league.
 */
return new class extends Migration
{
    public function up(): void
    {
        $ids = DB::table('nba4s as n')
            ->leftJoin('teams as t', 't.id', '=', 'n.team_id')
            ->whereNotIn('n.team_id', [0, -1])
            ->where(function ($q) {
                $q->whereNull('t.league_id')->orWhere('t.league_id', '<>', 3);
            })
            ->pluck('n.id');

        if ($ids->isNotEmpty()) {
            DB::table('nba4s')->whereIn('id', $ids)->delete();
        }
    }

    public function down(): void
    {
        // Nothing to restore: these rows held no board data, and the command
        // that made them no longer makes them.
    }
};
