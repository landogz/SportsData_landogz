<?php

namespace App\Console\Commands;

use App\Services\MlbQualificationEngine;
use Illuminate\Console\Command;

class MlbQualify extends Command
{
    protected $signature = 'mlb:qualify
                            {--date= : Y-m-d (defaults to today when omitted, unless --yesterday)}
                            {--yesterday : Use the previous calendar day (all games including final)}';
    protected $description = 'Run the 2.5:1 + congruence engine. Omit = today, non-final only. --date= for a specific day. --yesterday for backfill.';

    public function handle(MlbQualificationEngine $engine): int
    {
        $date = $this->resolveDateOption();
        $this->info('Syncing moneylines into mlb_games…');
        $fromOdds = $engine->syncOddsTableLines();
        $this->info("Odds table: {$fromOdds} game(s) updated.");
        try {
            $engine->syncDonBestLines();
            $this->info('DonBest lines synced.');
        } catch (\Throwable $e) {
            $this->warn('DonBest sync skipped: ' . $e->getMessage());
        }
        $this->info('Qualifying games for ' . ($date ?? 'today') . '...');
        $count = $engine->qualifyTodaysGames($date);
        $this->info("Evaluated {$count} team-games.");
        return self::SUCCESS;
    }

    private function resolveDateOption(): ?string
    {
        if ($this->option('yesterday')) {
            return now()->copy()->subDay()->format('Y-m-d');
        }
        $d = $this->option('date');
        if (is_string($d) && $d !== '') {
            return $d;
        }

        return null;
    }
}
