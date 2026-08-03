<?php

namespace App\Console\Commands;

use Database\Seeders\MarqueeIndicationsFromExcelSeeder;
use Illuminate\Console\Command;

class ImportMarqueeIndicationsCommand extends Command
{
    protected $signature = 'romper:import-marquee-indications
                            {--keep : Keep existing rows (append) instead of replacing}';

    protected $description = 'Import Week_Marquee_8_3.xlsx picks into romper_marquee_indications';

    public function handle(): int
    {
        $replace = ! $this->option('keep');
        $this->info($replace ? 'Replacing existing indications…' : 'Appending to existing indications…');

        (new MarqueeIndicationsFromExcelSeeder())->setCommand($this)->run($replace);

        return self::SUCCESS;
    }
}
