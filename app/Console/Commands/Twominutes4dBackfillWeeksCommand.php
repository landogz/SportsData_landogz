<?php

namespace App\Console\Commands;

use App\Models\Twominutes4dRecord;
use App\Services\Twominutes4d\Twominutes4dQualifier;
use App\Services\Twominutes4d\Twominutes4dWeekCalendar;
use Illuminate\Console\Command;

class Twominutes4dBackfillWeeksCommand extends Command
{
    protected $signature = 'twominutes4d:backfill-weeks
        {--sport= : Optional sport filter (cfb, nfl, nba, cbb)}
        {--force : Recompute even when sport_week is already set}';

    protected $description = 'Backfill sport_week / streak W-L / qualify_bucket on existing twominutes_4d_records';

    public function handle(Twominutes4dWeekCalendar $weeks, Twominutes4dQualifier $qualifier): int
    {
        $sport = strtolower(trim((string) $this->option('sport')));
        $force = (bool) $this->option('force');

        $query = Twominutes4dRecord::query()->orderBy('id');
        if ($sport !== '') {
            $query->where('sport', $sport);
        }
        if (! $force) {
            $query->where(function ($q) {
                $q->whereNull('sport_week')
                    ->orWhereNull('streak_wins')
                    ->orWhereNull('qualify_bucket');
            });
        }

        $updated = 0;
        $skipped = 0;

        $query->chunkById(200, function ($rows) use ($weeks, $qualifier, $force, &$updated, &$skipped) {
            foreach ($rows as $row) {
                $gameDate = optional($row->game_date)->format('Y-m-d');
                $week = $weeks->weekIndex((string) $row->sport, $gameDate);
                $enrich = $qualifier->enrichFromStreak($row->streak);

                $dirty = false;
                if ($force || $row->sport_week === null) {
                    if ($row->sport_week !== $week) {
                        $row->sport_week = $week;
                        $dirty = true;
                    }
                }
                if ($force || $row->streak_wins === null) {
                    $row->streak_wins = $enrich['streak_wins'];
                    $row->streak_losses = $enrich['streak_losses'];
                    $dirty = true;
                }
                if ($force || $row->qualify_bucket === null || $row->qualify_bucket === '') {
                    $row->qualify_bucket = $enrich['qualify_bucket'];
                    $dirty = true;
                }

                if ($dirty) {
                    $row->save();
                    $updated++;
                } else {
                    $skipped++;
                }
            }
        });

        $this->info("Updated {$updated} rows · skipped {$skipped}.");

        return self::SUCCESS;
    }
}
