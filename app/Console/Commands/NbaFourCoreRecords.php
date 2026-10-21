<?php

namespace App\Console\Commands;

use App\Services\Wnba4Core\Wnba4CoreQualificationHelper;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Carries the four Core records from team_situational_records onto the NBA
 * 4 Core board, keeping only the splits that qualify.
 *
 * The elimination is the point. Marc's board does not show four records per
 * team - it shows the one split that cleared, which is why New York carries a
 * Home of 12-1 and nothing else. Computing all four and writing only the
 * qualifiers is the step he described as happening "before final display".
 *
 * The rule is not reinvented: Wnba4CoreQualificationHelper has been running it
 * for WNBA for a while - at least five decisions and better than 2.5 to 1, or
 * the same inverted as a fade, with 4-0 and 4-1 as a weaker tier.
 *
 * What it will not do is decide a bet. Active and Play On are the switches that
 * publish a play to the site, and nothing here flips them; a record is
 * information, a play is a decision. Marc keeps those.
 */
class NbaFourCoreRecords extends Command
{
    protected $signature = 'nba4core:records
        {--write : Apply; without it the command only reports}';

    protected $description = 'Write qualifying Home / Away / Favs / Dogs records onto the NBA 4 Core board';

    private const LEAGUE_ID = 3;

    /** Board column => the situational columns it is built from. */
    private const CORES = [
        'home' => ['home_w', 'home_l'],
        'away' => ['away_w', 'away_l'],
        // Marc's Favs is "Line < 0" and Dogs is "Line >= 0" - the site does
        // not come into it, so the neutral buckets belong here too. They are
        // empty for NBA today, but the league plays in Paris, Mexico City and
        // Abu Dhabi, and those games would otherwise fall out of both columns.
        'favs' => [['hfav_w', 'afav_w', 'nfav_w'], ['hfav_l', 'afav_l', 'nfav_l']],
        'dogs' => [['hdog_w', 'adog_w', 'ndog_w'], ['hdog_l', 'adog_l', 'ndog_l']],
    ];

    public function handle(Wnba4CoreQualificationHelper $qualifier): int
    {
        $write = (bool) $this->option('write');

        // teams.team_id is what the situational table keys on; nba4s.team_id
        // holds teams.id. One query, matched in PHP.
        $records = DB::table('team_situational_records as r')
            ->join('teams as t', function ($j) {
                $j->on('t.team_id', '=', 'r.team_id')->where('t.league_id', '=', self::LEAGUE_ID);
            })
            ->where('r.league', self::LEAGUE_ID)
            ->select(['t.id as teams_id', 't.team_name', 'r.*'])
            ->get()
            ->keyBy('teams_id');

        if ($records->isEmpty()) {
            $this->warn('  no NBA situational records yet - run compute:situational-records first');

            return self::SUCCESS;
        }

        $board = DB::table('nba4s')->where('game', 'today')->get()->keyBy('team_id');

        $updates = [];
        $qualified = 0;
        $short = 0;
        $occupied = 0;

        foreach ($records as $teamsId => $r) {
            $row = $board->get($teamsId);

            if (! $row) {
                continue;
            }

            $set = [];
            $tiers = [];

            foreach (self::CORES as $column => [$wCols, $lCols]) {
                $w = $this->sum($r, $wCols);
                $l = $this->sum($r, $lCols);
                $tier = $qualifier->qualifies($w, $l);

                if ($tier === 'none') {
                    continue;
                }

                $tiers[] = $tier;
                $value = $w.'-'.$l;

                // A cell someone typed is theirs; Clear is how you ask for it back.
                if (trim((string) $row->{$column}) === '') {
                    $set[$column] = $value;
                } elseif ($row->{$column} !== $value) {
                    $occupied++;
                }
            }

            if ($tiers === []) {
                $short++;

                continue;
            }

            $qualified++;

            // Series is the tier that cleared, in Marc's wording. The stronger
            // one wins when a team qualifies on more than one split.
            $series = in_array('5series', $tiers, true) ? 'Series 5' : 'Series 4';

            if (trim((string) $row->series) === '') {
                $set['series'] = $series;
            }

            if ($set !== []) {
                $updates[$row->id] = $set;
            }
        }

        $this->line(sprintf('  %d teams with records · %d qualify · %d short of the rule',
            $records->count(), $qualified, $short));
        $this->line(sprintf('  fill %d rows / typed by hand, left alone %d', count($updates), $occupied));

        if (! $write) {
            $this->comment('  Dry run - re-run with --write to apply.');

            return self::SUCCESS;
        }

        foreach ($updates as $id => $set) {
            DB::table('nba4s')->where('id', $id)->update($set + ['updated_at' => now()]);
        }

        $this->info(sprintf('  wrote %d rows', count($updates)));

        return self::SUCCESS;
    }

    /** @param  string|array<int,string>  $cols */
    private function sum(object $r, string|array $cols): int
    {
        $total = 0;
        foreach ((array) $cols as $c) {
            $total += (int) ($r->{$c} ?? 0);
        }

        return $total;
    }
}
