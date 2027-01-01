<?php

namespace App\Services\ScheduleBuilder;

use App\Repositories\ScheduleBuilder\SportScheduleBuilderRepository;
use App\Services\CbbScheduleBuilder\ScheduleRowHelper;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EspnSportScheduleBuilder
{
    private bool $lastOddsCached = false;

    public function __construct(
        private SportScheduleBuilderRepository $repository,
        private SportTeamMapper $mapper,
    ) {}

    /**
     * @param  array<string, string>  $teams
     * @param  array{h?: array<string, int>, a?: array<string, int>}|null  $siteCounters
     * @return list<array<string, mixed>>
     */
    public function buildDay(string $sport, string $dateMdY, array $teams, ?array &$siteCounters = null, bool $withOdds = true): array
    {
        $ymd = ScheduleRowHelper::dateToYmd($dateMdY);
        if ($ymd === '') {
            return [];
        }

        if ($siteCounters === null) {
            $siteCounters = ['h' => [], 'a' => []];
        }
        $siteCounters['h'] = $siteCounters['h'] ?? [];
        $siteCounters['a'] = $siteCounters['a'] ?? [];

        $cfg = $this->repository->sportConfig($sport);
        $includeZ = (bool) ($cfg['include_z'] ?? false);
        $events = $this->cachedScoreboard($sport, $ymd);
        $rows = [];
        $pause = (int) config('schedule_builder.espn.odds_pause_ms', 80);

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

            $hMap = $this->mapper->mapEspn($sport, (array) ($home['team'] ?? []), $teams);
            $aMap = $this->mapper->mapEspn($sport, (array) ($away['team'] ?? []), $teams);
            $hName = $hMap['name'];
            $aName = $aMap['name'];
            $hEdit = $hMap['edit'];
            $aEdit = $aMap['edit'];

            if (! $includeZ && ! $hEdit && ! $aEdit) {
                continue;
            }
            if ($includeZ && ! $hEdit && ! $aEdit) {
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
                $odds = $this->cachedOdds($sport, $eid, $ymd);
                if (is_array($odds)) {
                    $homeSpread = $odds['home_spread'] ?? null;
                    $ou = $odds['ou'] ?? null;
                }
                if ($pause > 0 && ! $this->lastOddsCached) {
                    usleep($pause * 1000);
                }
            }

            if ($hEdit || $includeZ) {
                $rows[] = $this->row($hName, $aName, $dateMdY, $hSite, $homeSpread, $ou, $hScore, $aScore, $teams);
            }
            if ($aEdit || $includeZ) {
                $awayLine = $homeSpread !== null ? -1 * (float) $homeSpread : null;
                $rows[] = $this->row($aName, $hName, $dateMdY, $aSite, $awayLine, $ou, $aScore, $hScore, $teams);
            }
        }

        return $rows;
    }

    /**
     * @param  array<string, string>  $teams
     * @return array{by_date: array<string, list<array<string, mixed>>>, all: list<array<string, mixed>>}
     */
    public function buildRange(string $sport, string $fromMdY, string $toMdY, array $teams, bool $withOdds = true): array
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
            $dayRows = $this->buildDay($sport, $mdY, $teams, $siteCounters, $withOdds);
            $byDate[$mdY] = $dayRows;
            foreach ($dayRows as $r) {
                $all[] = $r;
            }
            $cursor->addDay();
        }

        return ['by_date' => $byDate, 'all' => $all];
    }

    /**
     * @param  array<string, string>  $teams
     * @return array<string, mixed>
     */
    private function row(
        string $team,
        string $foe,
        string $dateMdY,
        string $site,
        mixed $line,
        mixed $ou,
        ?int $tScore,
        ?int $fScore,
        array $teams
    ): array {
        return [
            'team' => $team,
            'foe' => $foe,
            'date' => $dateMdY,
            'site' => $site,
            'line' => $line,
            'ou_line' => $ou,
            't_score' => $tScore,
            'f_score' => $fScore,
            't_conf' => (string) ($teams[strtoupper($team)] ?? ''),
            'f_conf' => str_starts_with(strtoupper($foe), 'Z') ? '' : (string) ($teams[strtoupper($foe)] ?? ''),
            // shortcut: RVNG stays Z0 until a rest-day pass is added
            'rvng' => 'Z0',
            'key' => ScheduleRowHelper::makeKey($team, $dateMdY),
            'source' => 'espn',
            'rot' => null,
        ];
    }

    private function cacheTtl(string $ymd): int
    {
        $isPast = $ymd < Carbon::now('America/New_York')->format('Ymd');

        return (int) config($isPast ? 'schedule_builder.espn.ttl_past' : 'schedule_builder.espn.ttl_live', 300);
    }

    /** @return list<array<string, mixed>> */
    private function cachedScoreboard(string $sport, string $ymd): array
    {
        $key = "sport_sb:v1:{$sport}:{$ymd}";
        $hit = Cache::get($key);
        if (is_array($hit)) {
            return $hit;
        }
        $events = $this->fetchScoreboard($sport, $ymd);
        if ($events === null) {
            return [];
        }
        Cache::put($key, $events, $this->cacheTtl($ymd));

        return $events;
    }

    /** @return array{home_spread: ?float, ou: ?float}|null */
    private function cachedOdds(string $sport, string $eventId, string $ymd): ?array
    {
        $key = "sport_odds:v1:{$sport}:{$eventId}";
        $hit = Cache::get($key);
        if (is_array($hit)) {
            $this->lastOddsCached = true;

            return $hit === [] ? null : $hit;
        }
        $this->lastOddsCached = false;
        $odds = $this->fetchOdds($sport, $eventId);
        if ($odds !== null) {
            Cache::put($key, $odds, $this->cacheTtl($ymd));
        }

        return $odds === [] ? null : $odds;
    }

    /** @return list<array<string, mixed>>|null */
    private function fetchScoreboard(string $sport, string $ymd): ?array
    {
        $cfg = $this->repository->sportConfig($sport);
        $espn = (array) ($cfg['espn'] ?? []);
        $query = [
            'dates' => $ymd,
            'limit' => (int) ($espn['limit'] ?? 100),
        ];
        if (! empty($espn['groups'])) {
            $query['groups'] = $espn['groups'];
        }

        try {
            $resp = Http::withHeaders(['User-Agent' => (string) config('schedule_builder.espn.user_agent')])
                ->timeout((int) config('schedule_builder.espn.timeout', 45))
                ->get((string) $espn['scoreboard'], $query);
            if (! $resp->successful()) {
                return null;
            }
            $data = $resp->json();

            return is_array($data['events'] ?? null) ? $data['events'] : [];
        } catch (\Throwable $e) {
            Log::warning('ScheduleBuilder ESPN scoreboard failed', [
                'sport' => $sport,
                'ymd' => $ymd,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /** @return array{home_spread: ?float, ou: ?float}|array{}|null */
    private function fetchOdds(string $sport, string $eventId): ?array
    {
        $cfg = $this->repository->sportConfig($sport);
        $espn = (array) ($cfg['espn'] ?? []);

        try {
            $resp = Http::withHeaders(['User-Agent' => (string) config('schedule_builder.espn.user_agent')])
                ->timeout((int) config('schedule_builder.espn.timeout', 45))
                ->get((string) $espn['summary'], ['event' => $eventId]);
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

            return [];
        } catch (\Throwable $e) {
            Log::warning('ScheduleBuilder ESPN odds failed', [
                'sport' => $sport,
                'event' => $eventId,
                'error' => $e->getMessage(),
            ]);
        }

        return null;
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
