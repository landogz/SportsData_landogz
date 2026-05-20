<?php

namespace App\Services\Wnba4Core;

/**
 * YTD scoreboard: wins/losses from Active "Meat & Potatoes" (positive Play On + negative fade foe) only.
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
        $teamKeys = array_keys($oddsByKey);
        $month = $this->currentMonthName();

        foreach ($rawGames as $game) {
            if (($game['season'] ?? '') !== $ytdSeason) {
                continue;
            }

            $ats = $game['ats_result'] ?? '';
            if ($ats !== 'W' && $ats !== 'L') {
                continue;
            }

            $team = (string) ($game['team'] ?? '');
            $gameMonth = (string) ($game['month'] ?? '');
            $season = (string) ($game['season'] ?? '');

            if ($this->qualification->hadPositivePlayOn($team, $gameMonth, $season, $rawGames, $oddsByKey, true)) {
                $splits = $this->qualification->positiveSplits($team, $gameMonth, $season, $rawGames, $oddsByKey, true);
                if ($this->qualification->gameMatchesSplits($game, $splits)) {
                    if ($ats === 'W') {
                        $wins++;
                    } else {
                        $losses++;
                    }
                }

                continue;
            }

            if ($this->qualification->hadNegativePlayOn($team, $gameMonth, $season, $rawGames, $oddsByKey, true)) {
                $splits = $this->qualification->negativeSplits($team, $gameMonth, $season, $rawGames, $oddsByKey, true);
                if ($this->qualification->gameMatchesSplits($game, $splits)) {
                    if ($ats === 'W') {
                        $losses++;
                    } else {
                        $wins++;
                    }
                }
            }
        }

        $seasonForToday = $ytdSeason;

        foreach ($oddsByKey as $teamKey => $odds) {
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

            if ($this->qualification->hadPositivePlayOn($teamKey, $month, $seasonForToday, $rawGames, $oddsByKey, false)) {
                if ($status === 'Win') {
                    $wins++;
                } else {
                    $losses++;
                }

                continue;
            }

            if (! $this->qualification->isFoePromotedActive($teamKey, $teamKeys, $month, $seasonForToday, $rawGames, $oddsByKey)) {
                continue;
            }

            foreach ($teamKeys as $fadeKey) {
                $fadeOdds = $oddsByKey[$fadeKey] ?? [];
                if (($fadeOdds['foe_key'] ?? null) !== $teamKey) {
                    continue;
                }

                if (! $this->qualification->hadNegativePlayOn($fadeKey, $month, $seasonForToday, $rawGames, $oddsByKey, false)) {
                    continue;
                }

                $fadeStatus = $fadeOdds['status'] ?? null;
                if ($fadeStatus !== 'Win' && $fadeStatus !== 'Loss') {
                    continue;
                }

                if ($fadeStatus === 'Win') {
                    $losses++;
                } else {
                    $wins++;
                }

                break;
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
