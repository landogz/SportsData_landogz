<?php

namespace App\Services\Insidescore\InmateExchangeEspn;

use Carbon\Carbon;
use Illuminate\Http\Client\Pool;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * ESPN scoreboard (+ per-game pickcenter lines) fetch and normalise for Inmate Exchange.
 */
class InmateExchangeEspnClient
{
    public const TZ = 'America/New_York';

    /** Unix time until which ESPN is treated as down (set after the first timeout / 5xx). */
    private static int $downUntil = 0;

    /** Master switch (INMATE_EXCHANGE_ESPN_FALLBACK, default off). */
    public static function fallbackEnabled(): bool
    {
        return (bool) config('inmate_exchange_espn.fallback_enabled', false);
    }

    private static function markDown(): void
    {
        self::$downUntil = time() + (int) config('inmate_exchange_espn.down_seconds', 60);
    }

    private static function isDown(): bool
    {
        return time() < self::$downUntil;
    }

    public function supports(int $leagueId): bool
    {
        return is_array(config("inmate_exchange_espn.leagues.{$leagueId}"));
    }

    /**
     * @return list<array<string, mixed>> normalised events, start-time ordered
     */
    public function events(int $leagueId, string $date): array
    {
        $cfg = config("inmate_exchange_espn.leagues.{$leagueId}");
        if (! is_array($cfg)) {
            return [];
        }

        $isPast = $date < Carbon::now(self::TZ)->toDateString();
        $ttl = (int) config($isPast ? 'inmate_exchange_espn.ttl_past' : 'inmate_exchange_espn.ttl_live', 60);
        $key = "ie_espn:v3:{$leagueId}:{$date}";

        $cached = Cache::get($key);
        if (is_array($cached)) {
            return $this->hydrate($cached);
        }

        if (self::isDown()) {
            return [];
        }

        $out = [];
        $ok = true;
        foreach ($cfg['groups'] ?? [null] as $group) {
            if (self::isDown()) {
                $ok = false;
                break;
            }
            $raw = $this->fetchScoreboard((string) $cfg['path'], $date, $group);
            if ($raw === null) {
                $ok = false;
                continue;
            }
            foreach ($raw as $event) {
                $norm = $this->normalise($event);
                if ($norm !== null) {
                    $out[(string) $norm['id']] = $norm;
                }
            }
        }
        $out = array_values($out);

        $linesFailed = 0;
        $out = $this->withLines((string) $cfg['path'], $out, $linesFailed);
        if ($linesFailed > 0) {
            // Games would otherwise be cached (and sent) with blank lines.
            $ok = false;
            Log::warning('InmateExchange ESPN lines incomplete, not caching', [
                'league_id' => $leagueId, 'date' => $date, 'failed' => $linesFailed, 'games' => count($out),
            ]);
        }
        usort($out, fn ($a, $b) => [$a['start']?->timestamp ?? 0, $a['home'][0] ?? ''] <=> [$b['start']?->timestamp ?? 0, $b['home'][0] ?? '']);

        // Never cache a failed pull — the next request retries ESPN.
        if ($ok) {
            Cache::put($key, array_map(fn ($e) => $this->dehydrate($e), $out), $ttl);
        }

        return $out;
    }

    private function http(): \Illuminate\Http\Client\PendingRequest
    {
        return Http::withHeaders(['User-Agent' => (string) config('inmate_exchange_espn.user_agent')])
            ->withOptions(['connect_timeout' => (int) config('inmate_exchange_espn.connect_timeout', 3)])
            ->timeout((int) config('inmate_exchange_espn.timeout', 5));
    }

    private function base(string $path): string
    {
        return rtrim((string) config('inmate_exchange_espn.base'), '/').'/'.$path;
    }

    /** @return list<array<string, mixed>>|null null = request failed */
    private function fetchScoreboard(string $path, string $date, ?int $group): ?array
    {
        $params = ['dates' => str_replace('-', '', $date), 'limit' => 400];
        if ($group !== null) {
            $params['groups'] = $group;
        }

        try {
            $resp = $this->http()->get($this->base($path).'/scoreboard', $params);
            if (! $resp->successful()) {
                if ($resp->serverError()) {
                    self::markDown();
                }
                Log::warning('InmateExchange ESPN scoreboard HTTP error', ['path' => $path, 'date' => $date, 'status' => $resp->status()]);

                return null;
            }
            $events = $resp->json('events');

            return is_array($events) ? $events : [];
        } catch (\Throwable $e) {
            self::markDown();
            Log::warning('InmateExchange ESPN scoreboard failed', ['path' => $path, 'date' => $date, 'error' => $e->getMessage()]);

            return null;
        }
    }

    /**
     * Lines (open / current spread, total, moneyline) come from the small ESPN core odds endpoint per game.
     *
     * @param  list<array<string, mixed>>  $events
     * @param  int  $failed  set to the number of games whose lines could not be fetched (404 = no lines, not a failure)
     * @return list<array<string, mixed>>
     */
    private function withLines(string $path, array $events, int &$failed = 0): array
    {
        [$sport, $league] = explode('/', $path, 2) + [1 => ''];
        $core = rtrim((string) config('inmate_exchange_espn.core_base'), '/')."/{$sport}/leagues/{$league}/events";

        foreach (array_chunk(array_keys($events), 20) as $chunk) {
            try {
                $responses = Http::pool(function (Pool $pool) use ($chunk, $events, $core) {
                    foreach ($chunk as $i) {
                        $id = $events[$i]['id'];
                        $pool->as((string) $i)
                            ->withHeaders(['User-Agent' => (string) config('inmate_exchange_espn.user_agent')])
                            ->withOptions(['connect_timeout' => (int) config('inmate_exchange_espn.connect_timeout', 3)])
                            ->timeout((int) config('inmate_exchange_espn.timeout', 5))
                            ->get("{$core}/{$id}/competitions/{$id}/odds");
                    }
                });
            } catch (\Throwable $e) {
                self::markDown();
                $failed += count($chunk);
                Log::warning('InmateExchange ESPN lines failed', ['path' => $path, 'error' => $e->getMessage()]);
                continue;
            }
            foreach ($chunk as $i) {
                $r = $responses[(string) $i] ?? null;
                if ($r instanceof \Illuminate\Http\Client\Response && $r->successful()) {
                    $events[$i]['line'] = $this->parseOdds($r->json('items.0') ?? []);
                } elseif ($r instanceof \Illuminate\Http\Client\Response && $r->status() === 404) {
                    // ESPN has no odds for this game: legitimate, cacheable.
                } else {
                    $failed++;
                    if (! $r instanceof \Illuminate\Http\Client\Response || $r->serverError()) {
                        self::markDown();
                    }
                }
            }
        }

        return $events;
    }

    /**
     * @param  array<string, mixed>  $item
     * @return array{away: array<string, mixed>, home: array<string, mixed>, total: ?string, open_total: ?string}|null
     */
    private function parseOdds(array $item): ?array
    {
        if ($item === []) {
            return null;
        }
        $sides = [];
        foreach (['away' => 'awayTeamOdds', 'home' => 'homeTeamOdds'] as $k => $key) {
            $t = $item[$key] ?? [];
            $sides[$k] = [
                'game' => $this->spreadText($t['current']['pointSpread']['american'] ?? null),
                'open_game' => $this->spreadText($t['open']['pointSpread']['american'] ?? null),
                'price' => $this->american($t['current']['spread']['american'] ?? ($t['spreadOdds'] ?? null)),
                'ml' => $this->american($t['current']['moneyLine']['american'] ?? ($t['moneyLine'] ?? null)),
                'favorite' => ! empty($t['favorite']),
            ];
        }
        // Older items without current.pointSpread: rebuild from favorite + spread magnitude.
        if ($sides['away']['game'] === null && $sides['home']['game'] === null
            && isset($item['spread']) && is_numeric($item['spread']) && (float) $item['spread'] > 0
            && ($sides['away']['favorite'] || $sides['home']['favorite'])) {
            $mag = rtrim(rtrim(number_format(abs((float) $item['spread']), 2, '.', ''), '0'), '.');
            foreach (['away', 'home'] as $k) {
                $sides[$k]['game'] = ($sides[$k]['favorite'] ? '-' : '+').$mag;
            }
        }
        $total = $item['current']['total']['american'] ?? ($item['overUnder'] ?? null);

        return [
            'away' => $sides['away'],
            'home' => $sides['home'],
            'total' => $this->totalText($total),
            'open_total' => $this->totalText($item['open']['total']['american'] ?? null),
        ];
    }

    private function spreadText(mixed $v): ?string
    {
        $v = is_string($v) ? trim($v) : $v;
        if (! is_numeric($v)) {
            return null;
        }

        return ((float) $v > 0 ? '+' : '').rtrim(rtrim(number_format((float) $v, 2, '.', ''), '0'), '.');
    }

    private function totalText(mixed $v): ?string
    {
        $v = is_string($v) ? ltrim(trim($v), 'ouOU') : $v;

        return is_numeric($v) ? rtrim(rtrim(number_format((float) $v, 2, '.', ''), '0'), '.') : null;
    }

    private function american(mixed $v): ?string
    {
        if (! is_numeric($v)) {
            return null;
        }
        $n = (int) round((float) $v);

        return $n > 0 ? '+'.$n : (string) $n;
    }

    /** @param array<string, mixed> $event */
    private function normalise(array $event): ?array
    {
        $comp = $event['competitions'][0] ?? null;
        if (! is_array($comp) || empty($event['id'])) {
            return null;
        }
        $away = $home = null;
        foreach ($comp['competitors'] ?? [] as $c) {
            if (($c['homeAway'] ?? '') === 'away') {
                $away = $c;
            } elseif (($c['homeAway'] ?? '') === 'home') {
                $home = $c;
            }
        }
        if (! $away || ! $home) {
            return null;
        }

        $start = null;
        if (! empty($event['date'])) {
            try {
                $start = Carbon::parse($event['date'])->setTimezone(self::TZ);
            } catch (\Throwable $e) {
                $start = null;
            }
        }

        return [
            'id' => (string) $event['id'],
            'away' => $this->names($away['team'] ?? []),
            'home' => $this->names($home['team'] ?? []),
            'away_name' => (string) ($away['team']['location'] ?? $away['team']['displayName'] ?? ''),
            'home_name' => (string) ($home['team']['location'] ?? $home['team']['displayName'] ?? ''),
            'away_display' => (string) ($away['team']['displayName'] ?? ''),
            'home_display' => (string) ($home['team']['displayName'] ?? ''),
            'away_abbr' => (string) ($away['team']['abbreviation'] ?? ''),
            'home_abbr' => (string) ($home['team']['abbreviation'] ?? ''),
            'away_score' => $this->num($away['score'] ?? null),
            'home_score' => $this->num($home['score'] ?? null),
            'completed' => (bool) ($event['status']['type']['completed'] ?? false),
            'away_periods' => $this->lines($away),
            'home_periods' => $this->lines($home),
            'away_pitcher' => $this->probable($away),
            'home_pitcher' => $this->probable($home),
            'start' => $start,
            'line' => null,
        ];
    }

    /** @param array<string, mixed> $team @return list<string> */
    private function names(array $team): array
    {
        $out = [];
        foreach (['location', 'shortDisplayName', 'name', 'displayName', 'abbreviation'] as $k) {
            $v = trim((string) ($team[$k] ?? ''));
            if ($v !== '') {
                $out[] = $v;
            }
        }

        return array_values(array_unique($out));
    }

    private function num(mixed $v): ?int
    {
        return is_numeric($v) ? (int) round((float) $v) : null;
    }

    /** @param array<string, mixed> $competitor @return list<int> */
    private function lines(array $competitor): array
    {
        $out = [];
        foreach ($competitor['linescores'] ?? [] as $l) {
            $out[] = (int) round((float) ($l['value'] ?? 0));
        }

        return $out;
    }

    /** @param array<string, mixed> $competitor */
    private function probable(array $competitor): string
    {
        return (string) ($competitor['probables'][0]['athlete']['displayName'] ?? '');
    }

    /** @param array<string, mixed> $e */
    private function dehydrate(array $e): array
    {
        $e['start'] = $e['start'] instanceof Carbon ? $e['start']->toIso8601String() : null;

        return $e;
    }

    /** @param list<array<string, mixed>> $rows */
    private function hydrate(array $rows): array
    {
        return array_map(function (array $e) {
            $e['start'] = $e['start'] ? Carbon::parse($e['start'])->setTimezone(self::TZ) : null;

            return $e;
        }, $rows);
    }
}
