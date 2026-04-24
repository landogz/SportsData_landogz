<?php

namespace App\Console\Commands;

use App\Services\MlbScheduleScraper;
use Illuminate\Console\Command;

class MlbUpdateResults extends Command
{
    protected $signature = 'mlb:update-results';
    protected $description = 'Update yesterday\'s MLB final scores and recalculate rolling stats';

    public function handle(MlbScheduleScraper $scraper): int
    {
        $this->info('Updating yesterday\'s MLB final scores...');
        $scraper->updateYesterdayResults();
        $this->info('Done.');
        return self::SUCCESS;
    }
}
