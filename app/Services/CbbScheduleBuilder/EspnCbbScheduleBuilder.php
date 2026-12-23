<?php

namespace App\Services\CbbScheduleBuilder;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Build full schedule rows from ESPN scoreboard (no upload).
 */
class EspnCbbScheduleBuilder
{
    /** True when the last fetchOdds() was served from cache (so no ESPN pause is needed). */
    private bool $lastOddsCached = false;

    public function __construct(
        private EspnTeamMapper $mapper,
    ) {}

    /**
     * @param  array<string, string>  $teams
     * @param  array{h?: array<string, int>, a?: array<string, int>}|null  $siteCounters
     * @return list<array<string, mixed>>
     */
    public function buildDay(string $dateMdY, array $teams, ?array &$siteCounters = null, bool $withOdds = true, bool $includeZ = false): array
    {
        $ymd = ScheduleRowHelper::dateToYmd($dateMdY);
        if ($ymd === '') {
            return [];
        }

        if ($siteCounters === null) {
            $siteCounters = ['h' => [], 'a' => []];
        }
        if (! isset($siteCounters['h'])) {
            $siteCounters['h'] = [];
        }
        if (! isset($siteCounters['a'])) {
            $siteCounters['a'] = [];
        }

        $events = $this->cachedScoreboard($ymd);
        $rows = [];
        $pause = (int) config('cbb_schedule_builder.espn.odds_pause_ms', 80);

        foreach ($events as $ev) {
            $comps = (($ev['competitions'] ?? [null])[0]) ?? [];
            $clist = $comps['competitors'] ?? [];
            if (count($clist) < 2) {
                continue;
            }
            $neutral = (bool) ($comps['neutralSite'] ?? false);
            $home = null;
            $away = null;
            foreach ($clist as $c) {
                if (($c['homeAway'] ?? '') === 'home') {
                    $home = $c;
                } elseif (($c['homeAway'] ?? '') === 'away') {
                    $away = $c;
                }
            }
            if (! $home || ! $away) {
                $home = $clist[0];
                $away = $clist[1];
            }

            $hRaw = $this->espnLocation($home);
            $aRaw = $this->espnLocation($away);
            $hMap = $this->mapper->map($hRaw, $teams);
            $aMap = $this->mapper->map($aRaw, $teams);
            $hName = $hMap['name'];
            $aName = $aMap['name'];
            $hEdit = $hMap['edit'];
            $aEdit = $aMap['edit'];

            if (! $includeZ && ! $hEdit && ! $aEdit) {
                continue;
            }

            $hScore = $this->scoreOf($home);
            $aScore = $this->scoreOf($away);

            if ($neutral) {
                $hSite = $aSite = 'N';
            } else {
                if ($hEdit || $includeZ) {
                    $siteCounters['h'][$hName] = ($siteCounters['h'][$hName] ?? 0) + 1;
                    $hSite = 'H'.$siteCounters['h'][$hName];
                } else {
                    $hSite = 'H1';
                }
                if ($aEdit || $includeZ) {
                    $siteCounters['a'][$aName] = ($siteCounters['a'][$aName] ?? 0) + 1;
                    $aSite = 'A'.$siteCounters['a'][$aName];
                } else {
                    $aSite = 'A1';
                }
            }

            $homeSpread = null;
            $ou = null;
            $eid = (string) ($ev['id'] ?? '');
            if ($withOdds && $eid !== '') {
                $odds = $this->cachedOdds($eid, $ymd);
                if (is_array($odds)) {
                    $homeSpread = $odds['home_spread'] ?? null;
                    $ou = $odds['ou'] ?? null;
                }
                if ($pause > 0 && ! $this->lastOddsCached) {
                    usleep($pause * 1000);
                }
            }

            if ($hEdit || $includeZ) {
                $foe = $aName;
                $rows[] = [
                    'team' => $hName,
                    'foe' => $foe,
                    'date' => $dateMdY,
                    'site' => $hSite,
                    'line' => $homeSpread,
                    'ou_line' => $ou,
                    't_score' => $hScore,
                    'f_score' => $aScore,
                    't_conf' => (string) ($teams[strtoupper($hName)] ?? ''),
                    'f_conf' => str_starts_with(strtoupper($foe), 'Z') ? '' : (string) ($teams[strtoupper($foe)] ?? ''),
                    'rvng' => 'Z0',
                    'key' => ScheduleRowHelper::makeKey($hName, $dateMdY),
                    'source' => 'espn',
                    'rot' => null,
                ];
            }
            if ($aEdit || $includeZ) {
                $foe = $hName;
                $awayLine = $homeSpread !== null ? -1 * (float) $homeSpread : null;
                $rows[] = [
                    'team' => $aName,
                    'foe' => $foe,
                    'date' => $dateMdY,
                    'site' => $aSite,
                    'line' => $awayLine,
                    'ou_line' => $ou,
                    't_score' => $aScore,
                    'f_score' => $hScore,
                    't_conf' => (string) ($teams[strtoupper($aName)] ?? ''),
                    'f_conf' => str_starts_with(strtoupper($foe), 'Z') ? '' : (string) ($teams[strtoupper($foe)] ?? ''),
                    'rvng' => 'Z0',
                    'key' => ScheduleRowHelper::makeKey($aName, $dateMdY),
                    'source' => 'espn',
                    'rot' => null,
                ];
            }
        }

        return $rows;
    }

    /**
     * @param  array<string, string>  $teams
     * @return array{by_date: array<string, list<array<string, mixed>>>, all: list<array<string, mixed>>}
     */
    public function buildRange(string $fromMdY, string $toMdY, array $teams, bool $withOdds = true, bool $includeZ = false): array
    {
        $from = Carbon::createFromFormat('Ymd', ScheduleRowHelper::dateToYmd($fromMdY))->startOfDay();
        $to = Carbon::createFromFormat('Ymd', ScheduleRowHelper::dateToYmd($toMdY))->startOfDay();
        if ($from->gt($to)) {
            [$from, $to] = [$to, $from];
        }

        $siteCounters = ['h' => [], 'a' => []];
        $byDate = [];
        $all = [];
        $cursor = $from->copy();
        while ($cursor->lte($to)) {
            $mdY = $cursor->format('m/d/y');
            $dayRows = $this->buildDay($mdY, $teams, $siteCounters, $withOdds, $includeZ);
            $byDate[$mdY] = $dayRows;
            foreach ($dayRows as $r) {
                $all[] = $r;
            }
            $cursor->addDay();
        }

        return ['by_date' => $byDate, 'all' => $all];
    }

    private function cacheTtl(string $ymd): int
    {
        $isPast = $ymd < Carbon::now('America/New_York')->format('Ymd');

        return (int) config($isPast ? 'cbb_schedule_builder.espn.ttl_past' : 'cbb_schedule_builder.espn.ttl_live', 300);
    }

    /** @return list<array<string, mixed>> */
    private function cachedScoreboard(string $ymd): array
    {
        $key = "cbb_sb:v1:{$ymd}";
        $hit = Cache::get($key);
        if (is_array($hit)) {
            return $hit;
        }
        $events = $this->fetchScoreboard($ymd);
        if ($events === null) {
            return [];
        }
        Cache::put($key, $events, $this->cacheTtl($ymd));

        return $events;
    }

    /** @return array{home_spread: ?float, ou: ?float}|null */
    private function cachedOdds(string $eventId, string $ymd): ?array
    {
        $key = "cbb_odds:v1:{$eventId}";
        $hit = Cache::get($key);
        if (is_array($hit)) {
            $this->lastOddsCached = true;

            return $hit === [] ? null : $hit;
        }
        $this->lastOddsCached = false;
        $odds = $this->fetchOdds($eventId);
        if ($odds !== null) {
            Cache::put($key, $odds, $this->cacheTtl($ymd));
        }

        return $odds === [] ? null : $odds;
    }

    /** @return list<array<string, mixed>>|null null = request failed (never cached) */
    private function fetchScoreboard(string $ymd): ?array
    {
        $base = (string) config('cbb_schedule_builder.espn.scoreboard');
        $ua = (string) config('cbb_schedule_builder.espn.user_agent');
        $timeout = (int) config('cbb_schedule_builder.espn.timeout', 45);

        try {
            $resp = Http::withHeaders(['User-Agent' => $ua])
                ->timeout($timeout)
                ->get($base, [
                    'dates' => $ymd,
                    'groups' => 50,
                    'limit' => 400,
                ]);
            if (! $resp->successful()) {
                return null;
            }
            $data = $resp->json();

            return is_array($data['events'] ?? null) ? $data['events'] : [];
        } catch (\Throwable $e) {
            Log::warning('CbbScheduleBuilder ESPN day scoreboard failed', [
                'ymd' => $ymd,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /** @return array{home_spread: ?float, ou: ?float}|array{}|null [] = ESPN answered without lines; null = request failed */
    private function fetchOdds(string $eventId): ?array
    {
        $base = (string) config('cbb_schedule_builder.espn.summary');
        $ua = (string) config('cbb_schedule_builder.espn.user_agent');
        $timeout = (int) config('cbb_schedule_builder.espn.timeout', 45);

        try {
            $resp = Http::withHeaders(['User-Agent' => $ua])
                ->timeout($timeout)
                ->get($base, ['event' => $eventId]);
            if (! $resp->successful()) {
                return null;
            }
            $data = $resp->json();
            $picks = $data['pickcenter'] ?? [];
            if (is_array($picks) && $picks !== []) {
                $p0 = $picks[0];

                return [
                    'home_spread' => isset($p0['spread']) && is_numeric($p0['spread']) ? (float) $p0['spread'] : null,
                    'ou' => isset($p0['overUnder']) && is_numeric($p0['overUnder']) ? (float) $p0['overUnder'] : null,
                ];
            }

            return []; // ESPN answered, game has no lines (cache it so it is not re-fetched)
        } catch (\Throwable $e) {
            Log::warning('CbbScheduleBuilder ESPN day odds failed', [
                'event' => $eventId,
                'error' => $e->getMessage(),
            ]);
        }

        return null;
    }

    /** @param  array<string, mixed>  $comp */
    private function espnLocation(array $comp): string
    {
        $team = $comp['team'] ?? [];
        $loc = (string) ($team['location'] ?? '');
        $display = (string) ($team['displayName'] ?? '');
        $short = (string) ($team['shortDisplayName'] ?? '');
        $raw = $loc !== '' ? $loc : ($display !== '' ? $display : $short);

        return strtoupper(trim($raw));
    }

    /** @param  array<string, mixed>  $comp */
    private function scoreOf(array $comp): ?int
    {
        $s = $comp['score'] ?? null;
        if ($s === null || $s === '' || ! is_numeric($s)) {
            return null;
        }
        $n = (int) round((float) $s);

        return $n > 0 ? $n : null;
    }
}
