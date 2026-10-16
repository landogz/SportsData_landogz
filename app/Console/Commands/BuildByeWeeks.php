<?php

namespace App\Console\Commands;

use App\Services\GameCard\ByeWeeks;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Fills team_bye_weeks from holes in the schedule.
 *
 * Marc's own BYE / OPEN rows arrive through import:marc-schedule and are the
 * authority; this fills in the teams and weeks he has not written down. Rows
 * marked 'marc' are never touched here, in either direction.
 */
class BuildByeWeeks extends Command
{
    protected $signature = 'bye-weeks:build
        {--league=1 : 1 = NFL, 2 = CFB (derivation is NFL only)}
        {--season=2026 : Season tag on the rows}
        {--write : Apply; without it the command only reports}';

    protected $description = 'Derive bye weeks from the schedule and store them as rows';

    public function handle(ByeWeeks $byes): int
    {
        $league = (int) $this->option('league');
        $season = (string) $this->option('season');
        $write = (bool) $this->option('write');

        $derived = $byes->derive($league, $season);

        if ($derived === []) {
            $this->warn("  no byes derivable for league {$league} {$season} (CFB open dates are Marc's to label)");

            return self::SUCCESS;
        }

        $existing = DB::table('team_bye_weeks')
            ->where('league', $league)->where('season', $season)
            ->get()
            ->groupBy('team_id');

        $insert = [];
        $kept = 0;        // already on file, nothing to write
        $authored = 0;    // Marc said so; the derivation defers
        $stale = [];      // derived rows the schedule no longer supports

        foreach ($derived as $teamId => $weeks) {
            $have = ($existing[$teamId] ?? collect())->keyBy('week_start');

            foreach (array_keys($weeks) as $week) {
                $row = $have[$week] ?? null;

                if ($row && str_starts_with($row->source, 'marc')) {
                    $authored++;
                } elseif ($row) {
                    $kept++;
                } else {
                    $insert[] = [
                        'league' => $league,
                        'season' => $season,
                        'team_id' => $teamId,
                        'week_start' => $week,
                        'row_date' => null,
                        'label' => 'BYE',
                        'source' => 'derived',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }
        }

        // A derived row for a week the team now has a game in was an artefact
        // of a half-published schedule, so it goes. Marc's rows stay.
        foreach ($existing as $teamId => $rows) {
            foreach ($rows as $row) {
                if (! str_starts_with($row->source, 'marc') && ! isset($derived[$teamId][$row->week_start])) {
                    $stale[] = $row->id;
                }
            }
        }

        $this->line(sprintf('  league %d %s: %d byes across %d teams', $league, $season,
            array_sum(array_map('count', $derived)), count($derived)));
        $this->line(sprintf('  new %d / unchanged %d / authored %d / stale %d',
            count($insert), $kept, $authored, count($stale)));

        $short = $byes->incompleteTeams($league, $season);
        if ($short !== []) {
            // Said out loud rather than quietly skipped: a hole in one of
            // these teams is as likely to be an unpublished fixture as a bye.
            $this->line(sprintf('  %d teams skipped, schedule not complete on the feed: %s',
                count($short), implode(', ', array_keys($short))));
        }

        if (! $write) {
            $this->comment('Dry run - re-run with --write to apply.');

            return self::SUCCESS;
        }

        DB::transaction(function () use ($insert, $stale) {
            foreach (array_chunk($insert, 200) as $chunk) {
                DB::table('team_bye_weeks')->insert($chunk);
            }

            if ($stale !== []) {
                DB::table('team_bye_weeks')->whereIn('id', $stale)->delete();
            }
        });

        $this->info(sprintf('  wrote %d, removed %d', count($insert), count($stale)));

        return self::SUCCESS;
    }
}
