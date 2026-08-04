<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ScheduleFillFromPriorSeason extends Command
{
    /**
     * php artisan schedule:fill-from-prior-season --league=1 --season=2026 --prior-season=2025
     *
     * Manual-only by design: this is a best-guess fill (opponent pairing
     * assumed unchanged from the prior season), not a real feed. It never
     * overwrites an already-known game for that team/week, and every row it
     * writes is flagged is_provisional so it's visually distinguishable and
     * gets auto-replaced once store:upcoming_events lands the real matchup.
     */
    protected $signature = 'schedule:fill-from-prior-season
        {--league= : 1=NFL, 2=CFB, omit for both}
        {--season=2026 : season to fill gaps for}
        {--prior-season= : season to use as the template, defaults to season-1}';

    protected $description = 'Fill missing weeks in the schedule using the prior season\'s opponent pairings as a provisional placeholder';

    /**
     * A generated game is treated as "the same week" as an existing row if
     * their dates fall within this many days of each other.
     */
    private const WEEK_WINDOW_DAYS = 4;

    public function handle(): int
    {
        $season = (string) $this->option('season');
        $priorSeason = $this->option('prior-season')
            ? (string) $this->option('prior-season')
            : (string) ((int) $season - 1);

        $leagues = $this->option('league')
            ? [(int) $this->option('league')]
            : [1, 2];

        foreach ($leagues as $league) {
            $this->fillForLeague($league, $season, $priorSeason);
        }

        return 0;
    }

    private function fillForLeague(int $league, string $season, string $priorSeason): void
    {
        $leagueName = $league === 1 ? 'NFL' : 'CFB';

        $priorGames = DB::table('upcoming_events')
            ->where('league', $league)
            ->where('season', $priorSeason)
            ->orderBy('game_date')
            ->get(['team_id', 'team_name', 'event_id', 'game_date']);

        if ($priorGames->isEmpty()) {
            $this->warn("⚠️  {$leagueName}: no {$priorSeason} data to use as a template, skipping.");
            return;
        }

        $existing = DB::table('upcoming_events')
            ->where('league', $league)
            ->where('season', $season)
            ->get(['team_id', 'game_date'])
            ->groupBy('team_id');

        $inserted = 0;
        $skipped = 0;
        $now = Carbon::now();
        $rows = [];

        foreach ($priorGames as $prior) {
            $estimatedDate = Carbon::parse($prior->game_date)->addYear();
            $teamExisting = $existing->get($prior->team_id, collect());

            $alreadyCovered = $teamExisting->contains(function ($row) use ($estimatedDate) {
                return abs(Carbon::parse($row->game_date)->diffInDays($estimatedDate, false)) <= self::WEEK_WINDOW_DAYS;
            });

            if ($alreadyCovered) {
                $skipped++;
                continue;
            }

            $rows[] = [
                'event_id' => null,
                'team_id' => $prior->team_id,
                'team_name' => $prior->team_name,
                'game_date' => $estimatedDate,
                'su' => '',
                'pf_pa' => '',
                'line' => '',
                'role' => '',
                'ou' => '',
                'rvng' => null,
                'league' => $league,
                'season' => $season,
                'is_manual' => 1,
                'is_provisional' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ];
            $inserted++;
        }

        if ($rows !== []) {
            foreach (array_chunk($rows, 500) as $chunk) {
                DB::table('upcoming_events')->insert($chunk);
            }
        }

        $this->info("✅ {$leagueName}: inserted {$inserted} provisional rows from {$priorSeason}, skipped {$skipped} (already covered).");
    }
}
