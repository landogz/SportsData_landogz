<?php

namespace App\Services\RomperLobby;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Live Odds pills for Romper Lobby — same odds table / sportsbook as /odds.
 */
class RomperLiveOddsService
{
    public function forLobby(): array
    {
        $fallback = array_values(config('romper_lobby.live_odds', []));
        $limit = max(1, (int) config('romper_lobby.live_odds_limit', 2));
        $url = (string) config('romper_lobby.live_odds_url', '/odds');

        try {
            $fromDb = $this->fetchFromOddsTable($limit, $url);
            if ($fromDb !== []) {
                return $fromDb;
            }
        } catch (\Throwable $e) {
            // Fall through to config placeholders.
        }

        return array_map(static function ($row) use ($url) {
            $label = (string) ($row['label'] ?? '');
            $line = (string) ($row['line'] ?? '');
            if ($line === '' && preg_match('/\s([+\-]?\d+(?:\.\d+)?|pk)\s*$/i', $label, $m)) {
                $line = $m[1];
            }

            return [
                'label' => $label,
                'line' => $line,
                'url' => (string) ($row['url'] ?? $url),
            ];
        }, array_slice($fallback, 0, $limit));
    }

    private function fetchFromOddsTable(int $limit, string $url): array
    {
        $sportsbook = (int) config('romper_lobby.live_odds_sportsbook', 158);
        $leagueIds = config('romper_lobby.live_odds_league_ids', [1, 2, 3, 4, 8]);
        if (! is_array($leagueIds) || $leagueIds === []) {
            $leagueIds = [1, 2, 3, 4, 8];
        }

        $now = Carbon::now('America/New_York');
        $upcoming = true;
        $rows = $this->queryOddsRows($sportsbook, $leagueIds, $now->copy()->startOfDay());

        if ($rows->isEmpty()) {
            $upcoming = false;
            $rows = $this->queryOddsRows($sportsbook, $leagueIds, null);
        }

        if ($rows->isEmpty()) {
            return [];
        }

        $grouped = [];
        foreach ($rows as $row) {
            $eid = (string) ($row->event_id ?? '');
            if ($eid === '') {
                continue;
            }
            $grouped[$eid][] = $row;
        }

        uasort($grouped, static function (array $a, array $b) use ($now, $upcoming) {
            $ta = isset($a[0]->event_datetime_input) ? Carbon::parse($a[0]->event_datetime_input) : $now;
            $tb = isset($b[0]->event_datetime_input) ? Carbon::parse($b[0]->event_datetime_input) : $now;

            return $upcoming
                ? ($ta->timestamp <=> $tb->timestamp)
                : ($tb->timestamp <=> $ta->timestamp);
        });

        $items = [];
        foreach ($grouped as $pair) {
            $label = $this->labelForPair($pair);
            if ($label === '') {
                continue;
            }
            $items[] = [
                'label' => $label,
                'line' => $this->lineFromLabel($label, $pair),
                'url' => $url,
            ];
            if (count($items) >= $limit) {
                break;
            }
        }

        return $items;
    }

    /**
     * @param  array<int, object>  $pair
     */
    private function lineFromLabel(string $label, array $pair): string
    {
        if (preg_match('/\s([+\-]?\d+(?:\.\d+)?|pk)\s*$/i', $label, $m)) {
            return $m[1];
        }
        $pick = $pair[0] ?? null;
        if ($pick) {
            return $this->formatLine($pick->game ?? null);
        }

        return '';
    }

    private function queryOddsRows(int $sportsbook, array $leagueIds, ?Carbon $from)
    {
        $q = DB::table('odds')
            ->leftJoin('teams', 'teams.team_id', '=', 'odds.team_id')
            ->join('leagues', 'leagues.league_id', '=', 'odds.league_id')
            ->where('leagues.active', 1)
            ->where('odds.sportsbook', $sportsbook)
            ->whereIn('odds.league_id', $leagueIds)
            ->select([
                'odds.event_id',
                'odds.team_name',
                'odds.game',
                'odds.side',
                'odds.event_datetime_input',
                'odds.league_id',
                'teams.team_abbreviation',
                'teams.team_fullname',
            ])
            ->orderBy('odds.event_datetime_input', $from ? 'asc' : 'desc')
            ->orderBy('odds.rot', 'asc')
            ->limit(80);

        if ($from) {
            $q->where('odds.event_datetime_input', '>=', $from->format('Y-m-d H:i:s'));
        }

        return $q->get();
    }

    /**
     * @param  array<int, object>  $pair
     */
    private function labelForPair(array $pair): string
    {
        if ($pair === []) {
            return '';
        }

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

        $pick = $favorite ?? $pair[0];
        // Same label source as /odds details blade: odds.team_name (e.g. "Portland Fire").
        $name = $this->oddsPageTeamName($pick);
        $line = $this->formatLine($pick->game ?? null);

        if ($name === '' || $line === '') {
            return '';
        }

        return $name . ' ' . $line;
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
