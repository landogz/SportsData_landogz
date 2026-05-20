<?php

namespace App\Services\Wnba4Core;

class Wnba4CoreQualificationHelper
{
    public function qualifies(int $w, int $l): string
    {
        if ($w + $l === 0) {
            return 'none';
        }

        if ($w >= 5 && $l * 2.5 < $w) {
            return '5series';
        }

        if ($l >= 5 && $w * 2.5 < $l) {
            return '5series';
        }

        if (($w === 4 && $l <= 1) || ($l === 4 && $w <= 1)) {
            return '4series';
        }

        return 'none';
    }

    /**
     * @param  array<int, array<string, mixed>>  $rawGames
     */
    public function splitRecord(string $teamKey, string $month, string $season, string $splitType, array $rawGames): array
    {
        $w = 0;
        $l = 0;
        $p = 0;

        foreach ($rawGames as $g) {
            if (($g['team'] ?? '') !== $teamKey) {
                continue;
            }
            if (($g['month'] ?? '') !== $month) {
                continue;
            }
            if ($season !== 'all' && ($g['season'] ?? '') !== $season) {
                continue;
            }

            $home = (bool) ($g['home'] ?? false);
            $fav = (bool) ($g['fav'] ?? false);

            if ($splitType === 'Home' && ! $home) {
                continue;
            }
            if ($splitType === 'Away' && $home) {
                continue;
            }
            if ($splitType === 'Fav' && ! $fav) {
                continue;
            }
            if ($splitType === 'Dog' && $fav) {
                continue;
            }

            $ats = $g['ats_result'] ?? '';
            if ($ats === 'W') {
                $w++;
            } elseif ($ats === 'L') {
                $l++;
            } elseif ($ats === 'P') {
                $p++;
            }
        }

        return ['W' => $w, 'L' => $l, 'P' => $p];
    }

    /**
     * @param  array<int, array<string, mixed>>  $rawGames
     * @param  array<string, array<string, mixed>>  $oddsByKey
     * @return array<int, array{split: string, dir: string}>
     */
    public function qualifyingFiveSeries(
        string $teamKey,
        string $month,
        string $season,
        array $rawGames,
        array $oddsByKey,
        bool $skipLineCheck = false
    ): array {
        $odds = $oddsByKey[$teamKey] ?? [];
        $candidates = [
            ['split' => 'Home', 'needsLine' => false],
            ['split' => 'Away', 'needsLine' => false],
            ['split' => 'Fav', 'needsLine' => true, 'requireFavorite' => true],
            ['split' => 'Dog', 'needsLine' => true, 'requireFavorite' => false],
        ];

        $out = [];

        foreach ($candidates as $c) {
            $rec = $this->splitRecord($teamKey, $month, $season, $c['split'], $rawGames);
            if ($this->qualifies($rec['W'], $rec['L']) !== '5series') {
                continue;
            }

            if ($c['needsLine'] && ! $skipLineCheck) {
                if (! $this->hasUsableLine($odds)) {
                    continue;
                }
                $isFav = $this->isFavoriteFromLine((string) ($odds['line'] ?? ''));
                if ($isFav === null || $isFav !== $c['requireFavorite']) {
                    continue;
                }
            }

            $dir = $this->playDirectionFromPct($rec['W'], $rec['L']);
            if ($dir !== null) {
                $out[] = ['split' => $c['split'], 'dir' => $dir];
            }
        }

        return $out;
    }

    /**
     * @param  array<int, array<string, mixed>>  $rawGames
     * @param  array<string, array<string, mixed>>  $oddsByKey
     */
    public function hadPositivePlayOn(
        string $teamKey,
        string $month,
        string $season,
        array $rawGames,
        array $oddsByKey,
        bool $skipLineCheck
    ): bool {
        foreach ($this->qualifyingFiveSeries($teamKey, $month, $season, $rawGames, $oddsByKey, $skipLineCheck) as $q) {
            if ($q['dir'] === 'on') {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  array<int, array<string, mixed>>  $rawGames
     * @param  array<string, array<string, mixed>>  $oddsByKey
     */
    public function hadNegativePlayOn(
        string $teamKey,
        string $month,
        string $season,
        array $rawGames,
        array $oddsByKey,
        bool $skipLineCheck
    ): bool {
        foreach ($this->qualifyingFiveSeries($teamKey, $month, $season, $rawGames, $oddsByKey, $skipLineCheck) as $q) {
            if ($q['dir'] === 'against') {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  array<int, array<string, mixed>>  $rawGames
     * @param  array<string, array<string, mixed>>  $oddsByKey
     * @return array<int, string>
     */
    public function negativeSplits(
        string $teamKey,
        string $month,
        string $season,
        array $rawGames,
        array $oddsByKey,
        bool $skipLineCheck
    ): array {
        $splits = [];
        foreach ($this->qualifyingFiveSeries($teamKey, $month, $season, $rawGames, $oddsByKey, $skipLineCheck) as $q) {
            if ($q['dir'] === 'against') {
                $splits[] = $q['split'];
            }
        }

        return $splits;
    }

    /**
     * @param  array<int, string>  $teamKeys
     * @param  array<string, array<string, mixed>>  $oddsByKey
     */
    public function isFoePromotedActive(
        string $playOnKey,
        array $teamKeys,
        string $month,
        string $season,
        array $rawGames,
        array $oddsByKey
    ): bool {
        foreach ($teamKeys as $key) {
            if ($key === $playOnKey) {
                continue;
            }

            $odds = $oddsByKey[$key] ?? [];
            if (($odds['foe_key'] ?? null) !== $playOnKey) {
                continue;
            }

            if ($this->hadNegativePlayOn($key, $month, $season, $rawGames, $oddsByKey, false)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  array<int, array<string, mixed>>  $rawGames
     * @param  array<string, array<string, mixed>>  $oddsByKey
     * @return array<int, string>
     */
    public function positiveSplits(
        string $teamKey,
        string $month,
        string $season,
        array $rawGames,
        array $oddsByKey,
        bool $skipLineCheck
    ): array {
        $splits = [];
        foreach ($this->qualifyingFiveSeries($teamKey, $month, $season, $rawGames, $oddsByKey, $skipLineCheck) as $q) {
            if ($q['dir'] === 'on') {
                $splits[] = $q['split'];
            }
        }

        return $splits;
    }

    /**
     * @param  array<int, string>  $splits
     * @param  array<string, mixed>  $game
     */
    public function gameMatchesSplits(array $game, array $splits): bool
    {
        if ($splits === []) {
            return false;
        }

        $home = (bool) ($game['home'] ?? false);
        $fav = (bool) ($game['fav'] ?? false);

        foreach ($splits as $split) {
            if ($split === 'Home' && $home) {
                return true;
            }
            if ($split === 'Away' && ! $home) {
                return true;
            }
            if ($split === 'Fav' && $fav) {
                return true;
            }
            if ($split === 'Dog' && ! $fav) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  array<string, mixed>  $odds
     */
    protected function hasUsableLine(array $odds): bool
    {
        $line = trim((string) ($odds['line'] ?? ''));

        return $line !== '' && $line !== '—' && $line !== '-';
    }

    protected function isFavoriteFromLine(string $lineStr): ?bool
    {
        if (! preg_match('/^([+-]?\d+(?:\.\d+)?)/', trim($lineStr), $m)) {
            return null;
        }

        $n = (float) $m[1];
        if ($n === 0.0) {
            return null;
        }

        return $n < 0;
    }

    protected function playDirectionFromPct(int $w, int $l): ?string
    {
        $decided = $w + $l;
        if ($decided === 0) {
            return null;
        }

        $pct = ($w / $decided) * 100;
        if ($pct > 50) {
            return 'on';
        }
        if ($pct < 50) {
            return 'against';
        }

        return null;
    }
}
