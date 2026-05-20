<?php

namespace App\Services\Wnba4Core;

/**
 * YTD scoreboard: wins/losses from Active "Meat & Potatoes" (positive Play On) results only.
 */
class Wnba4CoreYtdService
{
    public function __construct(
        protected Wnba4CoreQualificationHelper $qualification
    ) {
    }

    /**
     * @param  array<int, array<string, mixed>>  $rawGames  Frontend-shaped game rows
     * @param  array<string, array<string, mixed>>  $oddsByKey
     * @return array{wins: int, losses: int}
     */
    public function fromActiveMeatAndPotatoes(array $rawGames, array $oddsByKey, string $seasonFilter = 'all'): array
    {
        $wins = 0;
        $losses = 0;
        $ytdSeason = $seasonFilter === 'all' ? (string) date('Y') : $seasonFilter;

        foreach ($rawGames as $game) {
            if (($game['season'] ?? '') !== $ytdSeason) {
                continue;
            }

            $ats = $game['ats_result'] ?? '';
            if ($ats !== 'W' && $ats !== 'L') {
                continue;
            }

            $team = (string) ($game['team'] ?? '');
            $month = (string) ($game['month'] ?? '');
            $season = (string) ($game['season'] ?? '');

            if (! $this->qualification->hadPositivePlayOn($team, $month, $season, $rawGames, $oddsByKey, true)) {
                continue;
            }

            $splits = $this->qualification->positiveSplits($team, $month, $season, $rawGames, $oddsByKey, true);
            if (! $this->qualification->gameMatchesSplits($game, $splits)) {
                continue;
            }

            if ($ats === 'W') {
                $wins++;
            } else {
                $losses++;
            }
        }

        $seasonForToday = $ytdSeason;

        foreach ($oddsByKey as $teamKey => $odds) {
            if (! $this->qualification->hadPositivePlayOn($teamKey, $this->currentMonthName(), $seasonForToday, $rawGames, $oddsByKey, false)) {
                continue;
            }

            $status = $odds['status'] ?? null;
            if ($status !== 'Win' && $status !== 'Loss') {
                continue;
            }

            $gameDate = (string) ($odds['game_date'] ?? '');
            if ($gameDate === '') {
                continue;
            }

            $alreadyLogged = collect($rawGames)->contains(function ($g) use ($teamKey, $gameDate) {
                return ($g['team'] ?? '') === $teamKey
                    && ($g['date'] ?? '') === $gameDate
                    && in_array($g['ats_result'] ?? '', ['W', 'L'], true);
            });

            if ($alreadyLogged) {
                continue;
            }

            if ($status === 'Win') {
                $wins++;
            } else {
                $losses++;
            }
        }

        return ['wins' => $wins, 'losses' => $losses];
    }

    protected function currentMonthName(): string
    {
        return match ((int) date('n')) {
            5 => 'May',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Aug',
            9 => 'Sep',
            default => 'May',
        };
    }
}
