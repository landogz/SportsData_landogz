<?php

namespace App\Console\Commands;

use App\Services\Twominutes4d\Twominutes4dEspnTvSync;
use Illuminate\Console\Command;

class Twominutes4dSyncTvCommand extends Command
{
    protected $signature = 'twominutes4d:sync-tv
        {--sport=cfb : Sport (cfb only in this pass)}
        {--week= : CFB Tue–Mon week index (default: current week)}
        {--date= : Single game date YYYY-MM-DD (overrides --week)}';

    protected $description = 'Flag CFB twominutes_4d_records.is_national_tv from ESPN scoreboard broadcasts (Marc allow-list)';

    public function handle(Twominutes4dEspnTvSync $sync): int
    {
        $sport = strtolower(trim((string) $this->option('sport')));
        if ($sport !== 'cfb') {
            $this->error('Only --sport=cfb is supported in this pass.');

            return self::FAILURE;
        }

        $weekOpt = $this->option('week');
        $week = ($weekOpt !== null && $weekOpt !== '') ? (int) $weekOpt : null;
        $date = trim((string) ($this->option('date') ?? ''));
        $date = $date !== '' ? $date : null;

        $result = $sync->syncCfb($week, $date);

        $this->info(sprintf(
            'TV sync (CFB): dates %s · ESPN games %d · national %d · flagged %d · already %d',
            implode(',', $result['dates'] ?: ['—']),
            $result['espn_games'],
            $result['national_games'],
            $result['flagged'],
            $result['already']
        ));

        if ($result['errors'] !== []) {
            foreach ($result['errors'] as $err) {
                $this->warn($err);
            }
        }

        if ($result['unmatched_teams'] !== []) {
            $this->line('Unmatched ESPN teams (no 4D row):');
            foreach (array_slice($result['unmatched_teams'], 0, 15) as $u) {
                $this->line('  · ' . $u);
            }
        }

        return $result['errors'] !== [] && $result['espn_games'] === 0
            ? self::FAILURE
            : self::SUCCESS;
    }
}
