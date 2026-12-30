<?php

namespace App\Services\MorningScoreboard;

use App\Services\RomperLobby\RomperLobbyPageService;
use App\Services\ScoreBuzz\SlateMetrics;
use Illuminate\Support\Facades\Cache;

class MorningScoreboardService
{
    private const LEAGUES = ['CFB' => 2, 'NFL' => 1, 'NBA' => 3];

    public function __construct(
        private RomperLobbyPageService $lobby,
        private SlateMetrics $metrics
    ) {}

    /** @return array{tabs: array, featured: array, pulses: array} */
    public function get(array $resultsCenter): array
    {
        // The fragment renders on every /email-custom load; a failed feed must not take that page down.
        $tabs = $this->cached('tabs', fn () => $this->lobby->indicationTabs($resultsCenter['core'] ?? []));
        $tabs = array_column($tabs, null, 'id');

        $featured = $tabs['marquee']['featured'] ?? [];
        unset($tabs['marquee']);

        return [
            'tabs' => array_values($tabs),
            'featured' => ($featured['pick_loaded'] ?? true) === false ? [] : $featured,
            'pulses' => $this->cached('pulses', fn () => $this->pulses()),
        ];
    }

    private function pulses(): array
    {
        $pulses = [];
        foreach (self::LEAGUES as $label => $league) {
            $pulse = $this->metrics->forLeague($league);
            if ((int) ($pulse['games'] ?? 0) > 0) {
                $pulses[$label] = $pulse;
            }
        }

        return $pulses;
    }

    private function cached(string $key, \Closure $load): array
    {
        try {
            return Cache::remember("morning_scoreboard:v1:{$key}", now()->addMinutes(5), $load);
        } catch (\Throwable $e) {
            report($e);

            return [];
        }
    }
}
