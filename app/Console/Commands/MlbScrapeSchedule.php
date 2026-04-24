<?php

namespace App\Console\Commands;

use App\Services\MlbScheduleScraper;
use Illuminate\Console\Command;

class MlbScrapeSchedule extends Command
{
    protected $signature = 'mlb:scrape-schedule';
    protected $description = 'Scrape the full 2026 MLB schedule into mlb_games';

    public function handle(MlbScheduleScraper $scraper): int
    {
        $this->info('Scraping 2026 MLB schedule...');
        $result = $scraper->scrapeFullSchedule();
        $this->info('Games processed: ' . $result['games_processed']);
        return self::SUCCESS;
    }
}
