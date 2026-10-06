<?php

namespace App\Services\RomperLobby;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Game Odds packs for Romper Lobby / homepage mirror — Live | Yday, per-league quotas.
 */
class RomperLiveOddsService
{
    public function forLobby(): array
    {
        $url = (string) config('romper_lobby.live_odds_url', '/odds');
        $rotateMs = max(3000, (int) config('romper_lobby.live_odds_rotate_ms', 20000));
        $packsCfg = $this->packQuotas();

        try {
            $live = $this->buildPacks('live', $packsCfg, $url);
            $yday = $this->buildPacks('yday', $packsCfg, $url);
            if ($live !== [] || $yday !== []) {
                return $this->payload($live, $yday, $rotateMs);
            }
        } catch (\Throwable $e) {
            // Fall through to config placeholders.
        }

        $fallback = $this->fallbackPacks($packsCfg, $url);

        return $this->payload($fallback, [], $rotateMs);
    }

    /**
     * @param  array<int, array<string, mixed>>  $live
     * @param  array<int, array<string, mixed>>  $yday
     * @return array{
     *   live: array{packs: array<int, array<string, mixed>>},
     *   yday: array{packs: array<int, array<string, mixed>>},
     *   rotate_ms: int,
     *   items: array<int, array<string, mixed>>,
     *   league: string,
     *   logo: string,
     *   league_id: int
     * }
     */
    private function payload(array $live, array $yday, int $rotateMs): array
    {
        $first = $live[0] ?? $yday[0] ?? null;
        $meta = $first
            ? $this->leagueMeta((int) ($first['league_id'] ?? 0), (string) ($first['league'] ?? ''), (string) ($first['logo'] ?? ''))
            : $this->leagueMeta(0, 'Odds', 'img/logos/default.png');

        $flat = [];
        foreach ($live as $pack) {
            foreach ($pack['items'] ?? [] as $item) {
                $flat[] = $item;
            }
        }

        return [
            'live' => ['packs' => array_values($live)],
            'yday' => ['packs' => array_values($yday)],
            'rotate_ms' => $rotateMs,
            // Legacy flatten (first live pack items) for any leftover callers.
            'items' => $flat !== [] ? array_slice($flat, 0, 2) : (($live[0]['items'] ?? []) ?: []),
            'league_id' => $meta['league_id'],
            'league' => $meta['league'],
            'logo' => $meta['logo'],
        ];
    }

    /**
     * @return array<int, int> league_id => quota
     */
    private function packQuotas(): array
    {
        $raw = config('romper_lobby.live_odds_packs');
        if (! is_array($raw) || $raw === []) {
            $ids = config('romper_lobby.live_odds_league_ids', [1, 3, 7]);
            $out = [];
            foreach ((array) $ids as $id) {
                $out[(int) $id] = ((int) $id === 1) ? 1 : 2;
            }

            return $out;
        }

        $out = [];
        foreach ($raw as $leagueId => $quota) {
            $out[(int) $leagueId] = max(1, (int) $quota);
        }

        return $out;
    }

    /**
     * @param  array<int, int>  $packsCfg
     * @return array<int, array<string, mixed>>
     */
    private function buildPacks(string $mode, array $packsCfg, string $url): array
    {
        $sportsbook = (int) config('romper_lobby.live_odds_sportsbook', 158);
        $now = Carbon::now('America/New_York');
        $packs = [];

        foreach ($packsCfg as $leagueId => $quota) {
            $leagueId = (int) $leagueId;
            $quota = max(1, (int) $quota);
            $rows = $mode === 'yday'
                ? $this->queryYdayRows($sportsbook, $leagueId, $now)
                : $this->queryLiveRows($sportsbook, $leagueId, $now);

            if ($rows->isEmpty()) {
                continue;
            }

            $grouped = $this->groupByEvent($rows);
            $this->sortGroups($grouped, $mode === 'live');

            $items = [];
            foreach ($grouped as $pair) {
                $item = $this->itemFromPair($pair, $url, $mode === 'yday');
                if ($item === null) {
                    continue;
                }
                $items[] = $item;
                if (count($items) >= $quota) {
                    break;
                }
            }

            if ($items === []) {
                continue;
            }

            $meta = $this->leagueMeta(
                $leagueId,
                (string) ($items[0]['league'] ?? ''),
                (string) ($items[0]['logo'] ?? '')
            );

            $packs[] = [
                'league_id' => $meta['league_id'],
                'league' => $meta['league'],
                'logo' => $meta['logo'],
                'items' => $items,
            ];
        }

        return $packs;
    }

    /**
     * @param  array<int, int>  $packsCfg
     * @return array<int, array<string, mixed>>
     */
    private function fallbackPacks(array $packsCfg, string $url): array
    {
        $rows = array_values(config('romper_lobby.live_odds', []));
        $byLeague = [];
        foreach ($rows as $row) {
            $leagueId = (int) ($row['league_id'] ?? 0);
            if ($leagueId === 0) {
                continue;
            }
            $byLeague[$leagueId][] = $row;
        }

        $packs = [];
        foreach ($packsCfg as $leagueId => $quota) {
            $leagueId = (int) $leagueId;
            $slice = array_slice($byLeague[$leagueId] ?? [], 0, max(1, (int) $quota));
            if ($slice === []) {
                continue;
            }
            $items = [];
            foreach ($slice as $row) {
                $label = (string) ($row['label'] ?? '');
                $line = (string) ($row['line'] ?? '');
                if ($line === '' && preg_match('/\s([+\-]?\d+(?:\.\d+)?|pk)\s*$/i', $label, $m)) {
                    $line = $m[1];
                }
                $meta = $this->leagueMeta($leagueId, (string) ($row['league'] ?? ''), (string) ($row['logo'] ?? ''));
                $items[] = [
                    'label' => $label,
                    'line' => $line,
                    'url' => (string) ($row['url'] ?? $url),
                    'league_id' => $meta['league_id'],
                    'league' => $meta['league'],
                    'logo' => $meta['logo'],
                    'team_logo' => (string) ($row['team_logo'] ?? ''),
                    'result' => null,
                ];
            }
            $meta = $this->leagueMeta($leagueId, (string) ($items[0]['league'] ?? ''), (string) ($items[0]['logo'] ?? ''));
            $packs[] = [
                'league_id' => $meta['league_id'],
                'league' => $meta['league'],
                'logo' => $meta['logo'],
                'items' => $items,
            ];
        }

        return $packs;
    }

    private function queryLiveRows(int $sportsbook, int $leagueId, Carbon $now): Collection
    {
        $from = $now->copy()->startOfDay();
        $rows = $this->baseOddsQuery($sportsbook, $leagueId)
            ->where('odds.event_datetime_input', '>=', $from->format('Y-m-d H:i:s'))
            ->orderBy('odds.event_datetime_input', 'asc')
            ->orderBy('odds.rot', 'asc')
            ->limit(80)
            ->get();

        if ($rows->isNotEmpty()) {
            return $rows;
        }

        return $this->baseOddsQuery($sportsbook, $leagueId)
            ->orderBy('odds.event_datetime_input', 'desc')
            ->orderBy('odds.rot', 'asc')
            ->limit(40)
            ->get();
    }

    private function queryYdayRows(int $sportsbook, int $leagueId, Carbon $now): Collection
    {
        $start = $now->copy()->subDay()->startOfDay();
        $end = $now->copy()->subDay()->endOfDay();

        return $this->baseOddsQuery($sportsbook, $leagueId)
            ->leftJoin('scores', function ($join) {
                $join->on('scores.event_id', '=', 'odds.event_id')
                    ->on('scores.league_id', '=', 'odds.league_id');
            })
            ->addSelect([
                'scores.away_score',
                'scores.home_score',
                'scores.away_rot',
                'scores.home_rot',
                'scores.period as score_period',
            ])
            ->whereBetween('odds.event_datetime_input', [
                $start->format('Y-m-d H:i:s'),
                $end->format('Y-m-d H:i:s'),
            ])
            ->where(function ($q) {
                $q->whereRaw("UPPER(COALESCE(scores.period, '')) LIKE ?", ['%FINAL%'])
                    ->orWhereNotNull('scores.away_score');
            })
            ->orderBy('odds.event_datetime_input', 'desc')
            ->orderBy('odds.rot', 'asc')
            ->limit(80)
            ->get();
    }

    private function baseOddsQuery(int $sportsbook, int $leagueId)
    {
        return DB::table('odds')
            ->leftJoin('teams', 'teams.team_id', '=', 'odds.team_id')
            ->join('leagues', 'leagues.league_id', '=', 'odds.league_id')
            ->where('leagues.active', 1)
            ->where('odds.sportsbook', $sportsbook)
            ->where('odds.league_id', $leagueId)
            ->select([
                'odds.event_id',
                'odds.team_name',
                'odds.game',
                'odds.side',
                'odds.rot',
                'odds.event_datetime_input',
                'odds.league_id',
                'leagues.league_name',
                'leagues.league_abbreviation',
                'leagues.logo_one',
                'teams.team_abbreviation',
                'teams.team_fullname',
                'teams.logo as team_logo',
            ]);
    }

    /**
     * @return array<string, array<int, object>>
     */
    private function groupByEvent(Collection $rows): array
    {
        $grouped = [];
        foreach ($rows as $row) {
            $eid = (string) ($row->event_id ?? '');
            if ($eid === '') {
                continue;
            }
            $grouped[$eid][] = $row;
        }

        return $grouped;
    }

    /**
     * @param  array<string, array<int, object>>  $grouped
     */
    private function sortGroups(array &$grouped, bool $upcoming): void
    {
        $now = Carbon::now('America/New_York');
        uasort($grouped, static function (array $a, array $b) use ($now, $upcoming) {
            $ta = isset($a[0]->event_datetime_input) ? Carbon::parse($a[0]->event_datetime_input) : $now;
            $tb = isset($b[0]->event_datetime_input) ? Carbon::parse($b[0]->event_datetime_input) : $now;

            return $upcoming
                ? ($ta->timestamp <=> $tb->timestamp)
                : ($tb->timestamp <=> $ta->timestamp);
        });
    }

    /**
     * @param  array<int, object>  $pair
     * @return array<string, mixed>|null
     */
    private function itemFromPair(array $pair, string $url, bool $withResult): ?array
    {
        $label = $this->labelForPair($pair);
        if ($label === '') {
            return null;
        }
        $pick = $this->favoriteRow($pair) ?? $pair[0];
        $leagueId = (int) ($pick->league_id ?? 0);
        $league = strtoupper(trim((string) ($pick->league_abbreviation ?? $pick->league_name ?? '')));
        $logo = trim((string) ($pick->logo_one ?? ''));
        $meta = $this->leagueMeta($leagueId, $league, $logo);

        $item = [
            'label' => $label,
            'line' => $this->lineFromLabel($label, $pair),
            'url' => $url,
            'league_id' => $meta['league_id'],
            'league' => $meta['league'],
            'logo' => $meta['logo'],
            'team_logo' => $this->teamLogoPath($pick),
            'result' => null,
        ];

        if ($withResult) {
            $item['result'] = $this->gradeAts($pick, $pair);
        }

        return $item;
    }

    /**
     * @param  array<int, object>  $pair
     */
    private function gradeAts(object $pick, array $pair): ?string
    {
        $line = $this->numericLine($pick->game ?? null);
        if ($line === null) {
            $raw = strtolower(trim((string) ($pick->game ?? '')));
            if ($raw === 'pk' || $raw === '0' || $raw === '+0' || $raw === '-0') {
                $line = 0.0;
            } else {
                return null;
            }
        }

        $awayScore = null;
        $homeScore = null;
        foreach ($pair as $row) {
            if (isset($row->away_score) && $row->away_score !== null && $row->away_score !== '') {
                $awayScore = (float) $row->away_score;
            }
            if (isset($row->home_score) && $row->home_score !== null && $row->home_score !== '') {
                $homeScore = (float) $row->home_score;
            }
        }

        if ($awayScore === null || $homeScore === null) {
            return null;
        }

        $side = strtoupper((string) ($pick->side ?? ''));
        if ($side === 'AWAY') {
            $teamScore = $awayScore;
            $oppScore = $homeScore;
        } elseif ($side === 'HOME') {
            $teamScore = $homeScore;
            $oppScore = $awayScore;
        } else {
            // Infer from rot vs score rots when side missing.
            $rot = (int) ($pick->rot ?? 0);
            $awayRot = (int) ($pair[0]->away_rot ?? 0);
            $homeRot = (int) ($pair[0]->home_rot ?? 0);
            if ($rot > 0 && $rot === $awayRot) {
                $teamScore = $awayScore;
                $oppScore = $homeScore;
            } else {
                $teamScore = $homeScore;
                $oppScore = $awayScore;
            }
        }

        $adjusted = $teamScore + $line;
        if ($adjusted > $oppScore) {
            return 'win';
        }
        if (abs($adjusted - $oppScore) < 0.0001) {
            return 'push';
        }

        return 'loss';
    }

    /**
     * @return array{league_id: int, league: string, logo: string}
     */
    private function leagueMeta(int $leagueId, string $league = '', string $logo = ''): array
    {
        $map = config('romper_lobby.live_odds_league_logos', []);
        $defaults = is_array($map[$leagueId] ?? null) ? $map[$leagueId] : [];

        if ($league === '') {
            $league = (string) ($defaults['league'] ?? '');
        }
        if ($logo === '') {
            $logo = (string) ($defaults['logo'] ?? 'img/logos/default.png');
        }

        return [
            'league_id' => $leagueId,
            'league' => $league !== '' ? $league : 'Odds',
            'logo' => $logo,
        ];
    }

    private function teamLogoPath(object $row): string
    {
        $logo = trim((string) ($row->team_logo ?? ''));
        if ($logo === '') {
            return '';
        }
        if (preg_match('#^https?://#i', $logo)) {
            return $logo;
        }

        return ltrim($logo, '/');
    }

    /**
     * @param  array<int, object>  $pair
     */
    private function lineFromLabel(string $label, array $pair): string
    {
        if (preg_match('/\s([+\-]?\d+(?:\.\d+)?|pk)\s*$/i', $label, $m)) {
            return $m[1];
        }
        $pick = $this->favoriteRow($pair) ?? ($pair[0] ?? null);
        if ($pick) {
            return $this->formatLine($pick->game ?? null);
        }

        return '';
    }

    /**
     * @param  array<int, object>  $pair
     */
    private function labelForPair(array $pair): string
    {
        if ($pair === []) {
            return '';
        }

        $pick = $this->favoriteRow($pair) ?? $pair[0];
        $name = $this->oddsPageTeamName($pick);
        $line = $this->formatLine($pick->game ?? null);

        if ($name === '' || $line === '') {
            return '';
        }

        return $name . ' ' . $line;
    }

    /**
     * @param  array<int, object>  $pair
     */
    private function favoriteRow(array $pair): ?object
    {
        $favorite = null;
        $bestAbs = null;
        foreach ($pair as $row) {
            $line = $this->numericLine($row->game ?? null);
            if ($line === null) {
                continue;
            }
            if ($line < 0 && ($bestAbs === null || abs($line) < $bestAbs)) {
                $favorite = $row;
                $bestAbs = abs($line);
            }
        }

        return $favorite;
    }

    private function oddsPageTeamName(object $row): string
    {
        $name = trim((string) ($row->team_name ?? ''));
        if ($name !== '') {
            return $name;
        }

        $full = trim((string) ($row->team_fullname ?? ''));
        if ($full !== '') {
            return $full;
        }

        return strtoupper(trim((string) ($row->team_abbreviation ?? '')));
    }

    private function formatLine($game): string
    {
        $raw = trim((string) $game);
        if ($raw === '') {
            return '';
        }
        if (strcasecmp($raw, 'pk') === 0 || $raw === '+0' || $raw === '-0' || $raw === '0') {
            return 'pk';
        }

        if (is_numeric($raw)) {
            $n = (float) $raw;
            if ($n == 0.0) {
                return 'pk';
            }
            if ($n > 0 && ! str_starts_with($raw, '+')) {
                return '+' . $this->trimNumber($n);
            }
            if ($n < 0) {
                return '-' . $this->trimNumber(abs($n));
            }
        }

        return $raw;
    }

    private function trimNumber(float $n): string
    {
        if (abs($n - round($n)) < 0.0001) {
            return (string) (int) round($n);
        }

        return rtrim(rtrim(number_format($n, 1, '.', ''), '0'), '.') ?: '0';
    }

    private function numericLine($game): ?float
    {
        $raw = trim((string) $game);
        if ($raw === '' || ! is_numeric($raw)) {
            return null;
        }

        return (float) $raw;
    }
}
