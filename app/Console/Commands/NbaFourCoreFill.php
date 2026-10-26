<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Fills the two columns of the NBA 4 Core board that the odds feed can answer:
 * tonight's line and tonight's opponent.
 *
 * The other columns on /nba4 - Home, Favs, Away, Dogs, Play On, Series - are
 * the Core records, and they need two seasons of games we do not hold. See
 * docs/nba-4core-automation.md. This command deliberately does not touch them.
 *
 * It never overwrites a value a person typed. /nba4 is an editing surface and
 * Marc works in it daily; a timer that reaches in and rewrites his entries is
 * worse than no timer at all. Only empty cells are filled, so a human always
 * wins, and Clear is how you ask for a cell to be filled again.
 */
class NbaFourCoreFill extends Command
{
    protected $signature = 'nba4core:fill
        {--date= : The slate to fill, Y-m-d; defaults to today}
        {--write : Apply; without it the command only reports}';

    protected $description = "Fill tonight's line and foe on the NBA 4 Core board from the odds feed";

    /** NBA, as the odds feed and the teams table both label it. */
    private const LEAGUE_ID = 3;

    public function handle(): int
    {
        $date = $this->option('date') ? Carbon::parse($this->option('date')) : Carbon::today();
        $write = (bool) $this->option('write');

        $sides = $this->sidesFor($date);

        if ($sides === []) {
            $this->warn('  no NBA games on the feed for '.$date->toDateString());

            return self::SUCCESS;
        }

        // One query for the board rows, matched in PHP - a lookup per team
        // would be sixty round trips on a five-minute timer.
        $board = DB::table('nba4s')->where('game', 'today')->get()->keyBy('team_id');

        $updates = [];
        $filled = 0;
        $occupied = 0;
        $unchanged = 0;
        $noRow = 0;

        foreach ($sides as $teamsId => $side) {
            $row = $board->get($teamsId);

            if (! $row) {
                $noRow++;

                continue;
            }

            $set = [];

            // An empty cell is ours to fill. A cell that already holds a line
            // is not, whatever shape it is in.
            //
            // This used to refresh any line that looked like one we could have
            // written, so the board would follow the book. That was written for
            // a board nobody rolled: lines went stale and drifted, and Brooklyn
            // sat at -2' while the book had moved to -1.5. The rollover now
            // clears the board at 5:55 and this fills it from the feed at 6:00,
            // so a line is never older than that morning and there is nothing
            // stale left to chase. What the refresh did catch instead was Marc
            // correcting a line by hand - his corrections are written in the
            // same shape we write, so they were indistinguishable and they lost.
            // He reported it on 2026-10-26: "Claude is coming in and overriding
            // my fixes".
            //
            // So: the feed opens the board each morning, and anything changed
            // after that was changed on purpose. If following the book during
            // the day is wanted, that needs a column saying who last wrote the
            // cell - not a guess at its shape.
            if (trim((string) $row->line) === '') {
                $set['line'] = $side['line'];
            } elseif ($row->line !== $side['line']) {
                $occupied++;
            } else {
                $unchanged++;
            }

            if (trim((string) $row->foe) === '') {
                $set['foe'] = (string) $side['foe'];
            } elseif ((string) $row->foe !== (string) $side['foe']) {
                $occupied++;
            } else {
                $unchanged++;
            }

            if ($set !== []) {
                $updates[$row->id] = $set;
                $filled++;
            }
        }

        $this->line(sprintf('  %s: %d games on the feed, %d sides',
            $date->toDateString(), count($sides) / 2, count($sides)));
        $this->line(sprintf('  fill %d / already right %d / already written, left alone %d / no board row %d',
            $filled, $unchanged, $occupied, $noRow));

        if (! $write) {
            $this->comment('  Dry run - re-run with --write to apply.');

            return self::SUCCESS;
        }

        foreach ($updates as $id => $set) {
            // Only rows that genuinely change reach here, so updated_at moves
            // only when something moved.
            DB::table('nba4s')->where('id', $id)->update($set + ['updated_at' => now()]);
        }

        $this->info(sprintf('  wrote %d rows', count($updates)));

        return self::SUCCESS;
    }

    /**
     * Both sides of every NBA game on a date, keyed by teams.id - which is what
     * nba4s.team_id holds, not teams.team_id.
     *
     * @return array<int,array{line:string,foe:int}>
     */
    private function sidesFor(Carbon $date): array
    {
        $rows = DB::table('odds as o')
            ->join('teams as t', function ($j) {
                $j->on('t.team_id', '=', 'o.team_id')->where('t.league_id', '=', self::LEAGUE_ID);
            })
            ->where('o.league_id', self::LEAGUE_ID)
            // event_datetime_input is a varchar and the feed does not pad the
            // hour - "2026-10-21 7:10:00". Compared as a string against a
            // padded range, every evening game sorts above "23:59:59" and
            // falls out: eleven games on the feed became three. Match the
            // date prefix instead, which does not care how the time is written.
            ->where('o.event_datetime_input', 'like', $date->toDateString().'%')
            ->select(['o.event_id', 't.id as teams_id', 'o.game as spread'])
            ->get();

        $byEvent = [];
        foreach ($rows as $r) {
            $byEvent[$r->event_id][] = $r;
        }

        $out = [];

        foreach ($byEvent as $pair) {
            // A half-published event has one side and no opponent to name.
            if (count($pair) !== 2) {
                continue;
            }

            [$a, $b] = $pair;
            $out[(int) $a->teams_id] = ['line' => $this->marcLine($a->spread), 'foe' => (int) $b->teams_id];
            $out[(int) $b->teams_id] = ['line' => $this->marcLine($b->spread), 'foe' => (int) $a->teams_id];
        }

        return $out;
    }


    /**
     * The feed writes a half point as ".5"; Marc writes it as a trailing
     * apostrophe, and the board is his. "+4.5" becomes "+4'", "-2" stays "-2".
     */
    private function marcLine(?string $spread): string
    {
        $s = trim((string) $spread);

        if ($s === '' || ! preg_match('/^([+-]?)(\d+)(\.5)?$/', $s, $m)) {
            return $s;
        }

        return $m[1].$m[2].(($m[3] ?? '') !== '' ? "'" : '');
    }
}
