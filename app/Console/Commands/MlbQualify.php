<?php

namespace App\Console\Commands;

use App\Services\MlbQualificationEngine;
use Illuminate\Console\Command;

class MlbQualify extends Command
{
    protected $signature = 'mlb:qualify {--date=}';
    protected $description = 'Run the 2.5:1 + congruence qualification engine for today\'s games';

    public function handle(MlbQualificationEngine $engine): int
    {
        $date = $this->option('date');
        $this->info('Qualifying games for ' . ($date ?: 'today') . '...');
        $count = $engine->qualifyTodaysGames($date);
        $this->info("Evaluated {$count} team-games.");
        return self::SUCCESS;
    }
}
