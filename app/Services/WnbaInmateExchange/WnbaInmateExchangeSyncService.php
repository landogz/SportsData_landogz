<?php

namespace App\Services\WnbaInmateExchange;

use App\Http\Controllers\OddsController;
use App\Models\WnbaRawGame;
use App\Repositories\WnbaRawGameRepository;
use Carbon\Carbon;

class WnbaInmateExchangeSyncService
{
    public function __construct(
        protected OddsController $oddsController,
        protected WnbaRawGameRepository $repository
    ) {
    }

    /**
     * Import completed WNBA games from odds (same source as Inmate Exchange) into wnba_raw_games.
     *
     * @return array{inserted: int, updated: int, skipped: int, dates: array<string>}
     */
    public function syncForDate(string $date, bool $includeFinalScore = true): array
    {
        [$pairs] = $this->oddsController->getFilteredOddsPairsForInmateExchange('WNBA', $date, 158, $includeFinalScore);

        $stats = ['inserted' => 0, 'updated' => 0, 'skipped' => 0, 'dates' => [$date]];

        foreach ($pairs as $pair) {
            if (! $this->pairHasFinalScore($pair)) {
                $stats['skipped'] += 2;

                continue;
            }

            foreach ($this->buildGameRowsFromPair($pair) as $attributes) {
                if ($attributes === null) {
                    $stats['skipped']++;

                    continue;
                }

                $existing = WnbaRawGame::query()
                    ->where('team', $attributes['team'])
                    ->whereDate('game_date', $attributes['game_date'])
                    ->where('opponent', $attributes['opponent'])
                    ->first();

                $this->repository->upsertByIdentity($attributes);

                if ($existing) {
                    $stats['updated']++;
                } else {
                    $stats['inserted']++;
                }
            }
        }

        return $stats;
    }

    /**
     * @return array{inserted: int, updated: int, skipped: int, dates: array<string>}
     */
    public function mergeStats(array $a, array $b): array
    {
        return [
            'inserted' => ($a['inserted'] ?? 0) + ($b['inserted'] ?? 0),
            'updated' => ($a['updated'] ?? 0) + ($b['updated'] ?? 0),
            'skipped' => ($a['skipped'] ?? 0) + ($b['skipped'] ?? 0),
            'dates' => array_values(array_unique(array_merge($a['dates'] ?? [], $b['dates'] ?? []))),
        ];
    }

    protected function pairHasFinalScore(array $pair): bool
    {
        foreach ($pair as $row) {
            $fs = $row->final_score ?? null;
            if ($fs !== null && $fs !== '' && (string) $fs !== 'N/A') {
                return true;
            }
        }

        $away = (int) ($pair[0]->away_score ?? 0);
        $home = (int) ($pair[0]->home_score ?? 0);

        return $away > 0 && $home > 0;
    }

    /**
     * @return array<int, array<string, mixed>|null>
     */
    protected function buildGameRowsFromPair(array $pair): array
    {
        if (count($pair) < 2) {
            return [null, null];
        }

        $awayScore = (int) ($pair[0]->away_score ?? 0);
        $homeScore = (int) ($pair[0]->home_score ?? 0);
        $gameDate = Carbon::parse($pair[0]->event_datetime_input ?? 'now', 'America/New_York');
        $rows = [];

        foreach ($pair as $row) {
            $rows[] = $this->buildGameRow($row, $pair, $awayScore, $homeScore, $gameDate);
        }

        return $rows;
    }

    /**
     * @param  array<int, object>  $pair
     * @return array<string, mixed>|null
     */
    protected function buildGameRow(object $row, array $pair, int $awayScore, int $homeScore, Carbon $gameDate): ?array
    {
        $teamKey = $this->resolveTeamKey((string) ($row->team_name ?? ''));
        if ($teamKey === null) {
            return null;
        }

        $other = $this->otherRow($row, $pair);
        $oppAbbr = $this->resolveOpponentAbbrev((string) ($other->team_name ?? ''));
        $isHome = strtoupper((string) ($row->side ?? '')) === 'HOME';
        $teamScore = $isHome ? $homeScore : $awayScore;
        $oppScore = $isHome ? $awayScore : $homeScore;
        $wonGame = $teamScore > $oppScore;
        $otSuffix = ! empty($row->ot) ? ' (OT)' : '';
        $atsMeta = $this->buildSpreadAndOuFields($row, $pair);
        $isFavorite = $this->isFavorite($row);

        return [
            'team' => $teamKey,
            'season' => $this->resolveSeason($gameDate),
            'game_date' => $gameDate->toDateString(),
            'month' => $gameDate->format('M'),
            'opponent' => $isHome ? $oppAbbr : '@ '.$oppAbbr,
            'score' => ($wonGame ? 'W' : 'L').' '.$teamScore.'-'.$oppScore.$otSuffix,
            'ats' => $atsMeta['ats'],
            'ats_result' => $atsMeta['ats_result'],
            'ou' => $atsMeta['ou'],
            'is_home' => $isHome,
            'is_favorite' => $isFavorite,
        ];
    }

    protected function otherRow(object $row, array $pair): object
    {
        foreach ($pair as $candidate) {
            if ($candidate !== $row) {
                return $candidate;
            }
        }

        return $pair[0];
    }

    protected function resolveTeamKey(string $teamName): ?string
    {
        $teamName = trim($teamName);
        if ($teamName === '') {
            return null;
        }

        $teams = config('wnba4core.teams', []);
        foreach ($teams as $key => $label) {
            if (strcasecmp($label, $teamName) === 0) {
                return $key;
            }
        }

        $lower = strtolower($teamName);
        foreach ($teams as $key => $label) {
            $labelLower = strtolower($label);
            if (str_contains($labelLower, $lower) || str_contains($lower, strtolower($key))) {
                return $key;
            }
        }

        $aliases = [
            'aces' => 'LasVegas',
            'dream' => 'Atlanta',
            'sky' => 'Chicago',
            'sun' => 'Connecticut',
            'fever' => 'Indiana',
            'liberty' => 'NewYork',
            'mystics' => 'Washington',
            'wings' => 'Dallas',
            'valkyries' => 'GoldenState',
            'sparks' => 'LosAngeles',
            'lynx' => 'Minnesota',
            'mercury' => 'Phoenix',
            'storm' => 'Seattle',
        ];
        foreach ($aliases as $needle => $key) {
            if (str_contains($lower, $needle) && isset($teams[$key])) {
                return $key;
            }
        }

        return null;
    }

    protected function resolveOpponentAbbrev(string $teamName): string
    {
        $key = $this->resolveTeamKey($teamName);
        $abbrev = config('wnba4core.abbrev', []);

        if ($key && isset($abbrev[$key])) {
            return $abbrev[$key];
        }

        $clean = preg_replace('/[^A-Za-z]/', '', $teamName) ?: 'OPP';

        return strtoupper(substr($clean, 0, 3));
    }

    protected function resolveSeason(Carbon $gameDate): string
    {
        return (string) $gameDate->year;
    }

    /**
     * @param  array<int, object>  $pair
     * @return array{ats: ?string, ats_result: ?string, ou: ?string}
     */
    protected function buildSpreadAndOuFields(object $row, array $pair): array
    {
        $atsResult = $this->resolveSpreadResult($row);
        $spread = $this->formatSpreadLine($row);
        $ats = ($atsResult && $spread !== null) ? $atsResult.' '.$spread : null;

        $ou = $this->resolveOuField($row, $pair);

        return [
            'ats' => $ats,
            'ats_result' => $atsResult,
            'ou' => $ou,
        ];
    }

    protected function resolveSpreadResult(object $row): ?string
    {
        $gameResult = strtolower((string) ($row->game_result ?? ''));
        if ($gameResult === 'win') {
            return 'W';
        }
        if ($gameResult === 'loss') {
            return 'L';
        }
        if ($gameResult === 'push') {
            return 'P';
        }

        $atsRaw = trim((string) ($row->ats ?? ''));
        if (preg_match('/^(Ovr|Over|Und|Under)\s/i', $atsRaw)) {
            return 'L';
        }
        if (preg_match('/^Push\s/i', $atsRaw)) {
            return 'P';
        }
        if (preg_match('/\b([WLP])\s*$/i', $atsRaw, $m)) {
            return strtoupper($m[1]);
        }

        return null;
    }

    protected function formatSpreadLine(object $row): ?string
    {
        $game = $row->game ?? null;
        if ($game === null || $game === '' || $game === 'N/A') {
            $ml = $row->money_line ?? null;
            if (is_numeric($ml) && (float) $ml !== 0.0) {
                return $this->formatSpreadNumber((float) $ml);
            }

            return null;
        }

        if (is_numeric($game) && (float) $game > 0) {
            return '+'.$this->trimSpread((float) $game);
        }

        if (is_numeric($game)) {
            return $this->formatSpreadNumber((float) $game);
        }

        return null;
    }

    protected function formatSpreadNumber(float $value): string
    {
        if ($value > 0) {
            return '+'.$this->trimSpread($value);
        }

        return $this->trimSpread($value);
    }

    protected function trimSpread(float $value): string
    {
        $formatted = number_format($value, 1, '.', '');
        if (str_ends_with($formatted, '.0')) {
            return (string) (int) $value;
        }

        return $formatted;
    }

    /**
     * @param  array<int, object>  $pair
     */
    protected function resolveOuField(object $row, array $pair): ?string
    {
        $ouResult = strtolower((string) ($row->ovun_result ?? ''));
        $total = $row->total ?? null;
        if ($total === null || $total === '' || $total === 'N/A') {
            $total = $this->pairTotalLine($pair);
        }

        if ($ouResult === 'over' && $total !== null) {
            return 'O '.$this->trimSpread((float) $total);
        }
        if ($ouResult === 'under' && $total !== null) {
            return 'U '.$this->trimSpread((float) $total);
        }
        if ($ouResult === 'push' && $total !== null) {
            return 'P '.$this->trimSpread((float) $total);
        }

        $atsRaw = trim((string) ($row->ats ?? ''));
        if (preg_match('/^(Ovr|Over)\s+(.+)$/i', $atsRaw, $m)) {
            return 'O '.trim($m[2]);
        }
        if (preg_match('/^(Und|Under)\s+(.+)$/i', $atsRaw, $m)) {
            return 'U '.trim($m[2]);
        }
        if (preg_match('/^Push\s+(.+)$/i', $atsRaw, $m)) {
            return 'P '.trim($m[1]);
        }

        return null;
    }

    /**
     * @param  array<int, object>  $pair
     */
    protected function pairTotalLine(array $pair): ?string
    {
        foreach ($pair as $row) {
            $total = $row->total ?? null;
            if ($total !== null && $total !== '' && $total !== 'N/A') {
                return (string) $total;
            }
        }

        return null;
    }

    protected function isFavorite(object $row): bool
    {
        $line = $row->money_line ?? null;
        if ($line === null || $line === '' || $line === 'N/A' || $line === '+0') {
            $game = $row->game ?? null;
            if (is_numeric($game) && (float) $game !== 0.0) {
                return (float) $game < 0;
            }

            return false;
        }
        if (is_numeric($line)) {
            return (float) $line < 0;
        }
        if (is_string($line) && preg_match('/^-/', $line)) {
            return true;
        }

        return false;
    }
}
