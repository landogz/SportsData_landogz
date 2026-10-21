<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The NFL Raiders show as "Las Vegas" on the boards; Marc wants "Raiders".
 *
 * teams.team_name is not only a label - it is the key several surfaces match
 * on. The Score Buzz board pairs a team against score_buzz_series.foe_name by
 * normalised name, ByeWeeks::homeSides() finds the host the same way, and
 * ImportMarcSchedule stamps it onto upcoming_events.team_name. Renaming the
 * teams row alone would leave 60 rows of stored text saying "Las Vegas" while
 * the team said "Raiders", and those two would stop pairing: Raiders games
 * would appear twice on the board, once per perspective, and their home games
 * would drop out of Home ATS.
 *
 * So the stored text moves with it. REPLACE rather than assignment, to keep
 * the "@ " home prefix and the trailing conference bullet intact.
 *
 * Scoped to league 1. Las Vegas Aces (WNBA) and the Las Vegas soccer clubs
 * share the city and must not be touched.
 */
return new class extends Migration
{
    /** Both NFL Raiders rows: 31 is canonical, 21835 the feed's duplicate. */
    private const TEAM_IDS = [31, 21835];

    public function up(): void
    {
        $this->rename('Las Vegas', 'Raiders', 'LAS VEGAS', 'RAIDERS');
    }

    public function down(): void
    {
        $this->rename('Raiders', 'Las Vegas', 'RAIDERS', 'LAS VEGAS');
    }

    private function rename(string $from, string $to, string $fromUpper, string $toUpper): void
    {
        DB::table('teams')
            ->whereIn('team_id', self::TEAM_IDS)
            ->where('league_id', 1)
            ->update(['team_name' => $to]);

        // upcoming_events carries "Las Vegas", "@ Las Vegas" and an uppercase
        // form with a trailing bullet; REPLACE preserves all of that.
        DB::table('upcoming_events')->where('league', 1)->whereIn('team_id', self::TEAM_IDS)
            ->update(['team_name' => DB::raw("REPLACE(REPLACE(team_name, '{$from}', '{$to}'), '{$fromUpper}', '{$toUpper}')")]);

        // The opponent side is stored by name, not id, so every row naming the
        // Raiders as the foe has to move too - whichever team it belongs to.
        DB::table('upcoming_events')->where('league', 1)
            ->where('team_name', 'like', "%{$from}%")
            ->update(['team_name' => DB::raw("REPLACE(REPLACE(team_name, '{$from}', '{$to}'), '{$fromUpper}', '{$toUpper}')")]);

        DB::table('score_buzz_series')->where('league', 1)
            ->where('foe_name', 'like', "%{$fromUpper}%")
            ->update(['foe_name' => DB::raw("REPLACE(REPLACE(foe_name, '{$fromUpper}', '{$toUpper}'), '{$from}', '{$to}')")]);
    }
};
