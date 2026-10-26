<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Put the Raiders' and Chargers' seasons back on one team row each.
 *
 * Marc's schedule codes OAKL and SDGO resolved to teams 31 and 29 - rows the
 * odds feed never writes to and which carry no nfl4s rows. So his imported
 * schedule landed on those ids while the feed put the played games on 21835
 * and 14369, and each franchise ran at roughly half a season on either id.
 * Marc spotted it from the outside: "you are using Oakland for the Raiders
 * ... San Diego for the Chargers".
 *
 * ImportMarcSchedule::TEAM_CODES now points both codes at the live ids, so
 * nothing new lands on 31 or 29. This moves what is already there, and takes
 * team_bye_weeks with it - the byes come out of the same import, and leaving
 * them behind would strand a team's bye from its own schedule.
 *
 * Rows are moved, never merged: upcoming_events is unique on
 * (event_id, team_id) and team_bye_weeks on (league, season, team_id,
 * week_start), so a row whose key already exists on the target is left where
 * it is rather than colliding.
 *
 * teams rows 29 and 31 are deliberately left in place. Deleting is
 * irreversible and buys nothing once nothing writes to them.
 *
 * NOT REVERSIBLE - see down(). The situational-records baselines are a
 * separate question that this migration deliberately does not touch; see the
 * note at the bottom.
 */
return new class extends Migration
{
    /** legacy teams.team_id => the live one the feed and nfl4s use */
    private const MOVES = [
        29 => 14369,   // San Diego -> Los Angeles Chargers
        31 => 21835,   // Oakland   -> Las Vegas Raiders
    ];

    private const LEAGUE = 1;

    public function up(): void
    {
        foreach (self::MOVES as $from => $to) {
            $this->moveEvents($from, $to);
            $this->moveByes($from, $to);
        }
    }

    /**
     * Deliberately irreversible.
     *
     * Once the rows are merged the two populations cannot be told apart: 21835
     * already held four hand-entered rows of its own before this ran, and they
     * carry the same is_manual flag as the seventeen that arrive from 31.
     * A down() that reversed on is_manual would hand those four back to the
     * wrong team - it did exactly that when this migration was first written.
     *
     * Restore from a database backup instead.
     */
    public function down(): void
    {
        throw new RuntimeException(
            'move_marc_schedule_rows_to_live_team_rows cannot be reversed: the '
            .'moved rows are indistinguishable from the ones already on the '
            .'target id. Restore from a backup taken before it ran.'
        );
    }

    private function moveEvents(int $from, int $to): void
    {
        $taken = DB::table('upcoming_events')
            ->where('league', self::LEAGUE)->where('team_id', $to)
            ->pluck('event_id')->all();

        $q = DB::table('upcoming_events')
            ->where('league', self::LEAGUE)->where('team_id', $from);

        if ($taken !== []) {
            $q->whereNotIn('event_id', $taken);
        }

        $moved = $q->update(['team_id' => $to]);
        $left = DB::table('upcoming_events')
            ->where('league', self::LEAGUE)->where('team_id', $from)->count();

        echo sprintf("  upcoming_events %d -> %d: moved %d%s\n", $from, $to, $moved,
            $left ? ", left {$left} (event already on the target)" : '');
    }

    private function moveByes(int $from, int $to): void
    {
        if (! DB::getSchemaBuilder()->hasTable('team_bye_weeks')) {
            return;
        }

        $taken = DB::table('team_bye_weeks')
            ->where('league', self::LEAGUE)->where('team_id', $to)
            ->get(['season', 'week_start'])
            ->map(fn ($r) => $r->season.'|'.$r->week_start)->all();

        $moved = 0;
        foreach (DB::table('team_bye_weeks')
            ->where('league', self::LEAGUE)->where('team_id', $from)->get() as $row) {
            if (in_array($row->season.'|'.$row->week_start, $taken, true)) {
                continue;
            }
            DB::table('team_bye_weeks')->where('id', $row->id)->update(['team_id' => $to]);
            $moved++;
        }

        echo sprintf("  team_bye_weeks  %d -> %d: moved %d\n", $from, $to, $moved);
    }
};

/*
 * Left for Marc, deliberately not done here: team_situational_records keys the
 * hand-entered baselines (baseline_through) to 29 and 31 - 67 and 66 games,
 * the normal range - while 14369 and 21835 carry no baseline at all. So the
 * boards, which read the live ids, show these two teams a fraction of their
 * real record. Moving someone's hand-entered history is his call, not ours.
 */
