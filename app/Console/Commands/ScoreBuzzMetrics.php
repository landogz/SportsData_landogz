<?php

namespace App\Console\Commands;

use App\Services\ScoreBuzz\SlateMetrics;
use Illuminate\Console\Command;

/**
 * Prints the same standard metric set the homepage "Slate Pulse" shows, so a
 * number on the page can be checked without opening a browser.
 *
 * Read-only: it writes nothing and is safe to run on live.
 */
class ScoreBuzzMetrics extends Command
{
    protected $signature = 'score-buzz:metrics
        {--league= : 1=NFL, 2=CFB, omit for both}
        {--games=40 : how many of the most recent graded games to read}';

    protected $description = 'Standard wagering metrics (ATS / SU / O-U / scoring) for the most recent graded slate';

    public function handle(SlateMetrics $metrics): int
    {
        $leagues = $this->option('league')
            ? [(int) $this->option('league')]
            : [2, 1];

        $games = max(1, (int) $this->option('games'));

        foreach ($leagues as $league) {
            $name = $league === 1 ? 'NFL' : 'CFB';
            $m = $metrics->forLeague($league, $games);

            $this->newLine();
            $this->line("<fg=white;options=bold>{$name} — last {$m['games']} graded games</>");

            if ($m['games'] === 0) {
                $this->warn('  no graded games in score_buzz_series for this league');

                continue;
            }

            $this->table(
                ['Metric', 'Record', 'Pct', 'Read'],
                [
                    [
                        'Favorites ATS',
                        $m['ats']['record'],
                        $m['ats']['pct'] . '%',
                        $this->lean($m['ats']['pct'], 'favorites', 'dogs'),
                    ],
                    [
                        'Favorites SU',
                        $m['su']['record'],
                        $m['su']['pct'] . '%',
                        $m['su']['upsets'] . ' outright dog win' . ($m['su']['upsets'] === 1 ? '' : 's'),
                    ],
                    [
                        'Over / Under',
                        $m['ou']['record'],
                        $m['ou']['pct'] . '%',
                        $this->lean($m['ou']['pct'], 'overs', 'unders'),
                    ],
                    new \Symfony\Component\Console\Helper\TableSeparator,
                    [
                        'Points per game',
                        $m['scoring']['avgPoints'] . ' vs ' . $m['scoring']['avgTotal'] . ' posted',
                        '',
                        $this->signed($m['scoring']['edge']) . ' vs the total',
                    ],
                    [
                        'Cover margin',
                        $m['spread']['avgMargin'] . ' won by, ' . $m['spread']['avgLine'] . ' laid',
                        '',
                        $this->signed($m['spread']['edge']) . ' for the favorite',
                    ],
                ]
            );
        }

        $this->newLine();
        $this->line('<fg=gray>Pushes are excluded from every percentage, so records may not add to the slate size.</>');

        return self::SUCCESS;
    }

    private function lean(int $pct, string $high, string $low): string
    {
        if ($pct >= 55) {
            return ucfirst($high) . ' running hot';
        }
        if ($pct <= 45) {
            return ucfirst($low) . ' running hot';
        }

        return 'Coin flip';
    }

    private function signed(float $n): string
    {
        if (abs($n) < 0.05) {
            return 'even';
        }

        return ($n > 0 ? '+' : '') . number_format($n, 1);
    }
}
