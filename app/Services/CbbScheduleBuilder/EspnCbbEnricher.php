<?php

namespace App\Services\CbbScheduleBuilder;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Gap-fill Line / OULine / TScore / FScore from ESPN (does not overwrite non-zero values).
 */
class EspnCbbEnricher
{
    /**
     * @param  list<array<string, mixed>>  $rows
     * @return list<array<string, mixed>>
     */
    public function enrich(array $rows): array
    {
        $byDate = [];
        foreach ($rows as $i => $row) {
            $ymd = ScheduleRowHelper::dateToYmd((string) ($row['date'] ?? ''));
            if ($ymd === '') {
                continue;
            }
            if ($this->needsFill($row)) {
                $byDate[$ymd][] = $i;
            }
        }

        if ($byDate === []) {
            return $rows;
        }

        foreach ($byDate as $ymd => $indexes) {
            $events = $this->fetchScoreboard($ymd);
            if ($events === []) {
                continue;
            }
            $index = $this->indexEvents($events);

            foreach ($indexes as $i) {
                $row = $rows[$i];
                $match = $this->matchEvent($row, $index);
                if ($match === null) {
                    continue;
                }

                $filled = false;
                if (ScheduleRowHelper::isBlankOrZeroInt($row['t_score'] ?? null) && $match['t_score'] !== null) {
                    $row['t_score'] = $match['t_score'];
                    $filled = true;
                }
                if (ScheduleRowHelper::isBlankOrZeroInt($row['f_score'] ?? null) && $match['f_score'] !== null) {
                    $row['f_score'] = $match['f_score'];
                    $filled = true;
                }

                $odds = $match['odds'] ?? null;
                if ($odds === null && ! empty($match['event_id'])) {
                    $odds = $this->fetchOdds((string) $match['event_id']);
                }

                if (is_array($odds)) {
                    $homeSpread = $odds['home_spread'] ?? null;
                    $ou = $odds['ou'] ?? null;
                    if (ScheduleRowHelper::isBlankOrZero($row['ou_line'] ?? null) && $ou !== null) {
                        $row['ou_line'] = $ou;
                        $filled = true;
                    }
                    if (ScheduleRowHelper::isBlankOrZero($row['line'] ?? null) && $homeSpread !== null) {
                        $site = (string) ($row['site'] ?? '');
                        $isHome = str_starts_with(strtoupper($site), 'H');
                        $isAway = str_starts_with(strtoupper($site), 'A');
                        if ($isHome) {
                            $row['line'] = $homeSpread;
                        } elseif ($isAway) {
                            $row['line'] = -1 * (float) $homeSpread;
                        } else {
                            // Neutral: keep subject as listed — treat as home-side if team matches home name
                            $row['line'] = ($match['subject_is_home'] ?? true)
                                ? $homeSpread
                                : -1 * (float) $homeSpread;
                        }
                        $filled = true;
                    }
                }

                if ($filled) {
                    $row['source'] = 'espn';
                }
                $rows[$i] = $row;
            }
        }

        return $rows;
    }

    /** @param  array<string, mixed>  $row */
    private function needsFill(array $row): bool
    {
        return ScheduleRowHelper::isBlankOrZeroInt($row['t_score'] ?? null)
            || ScheduleRowHelper::isBlankOrZeroInt($row['f_score'] ?? null)
            || ScheduleRowHelper::isBlankOrZero($row['line'] ?? null)
            || ScheduleRowHelper::isBlankOrZero($row['ou_line'] ?? null);
    }

    /** @return list<array<string, mixed>> */
    private function fetchScoreboard(string $ymd): array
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
                return [];
            }
            $data = $resp->json();

            return is_array($data['events'] ?? null) ? $data['events'] : [];
        } catch (\Throwable $e) {
            Log::warning('CbbScheduleBuilder ESPN scoreboard failed', [
                'ymd' => $ymd,
                'error' => $e->getMessage(),
            ]);

            return [];
        }
    }

    /**
     * @param  list<array<string, mixed>>  $events
     * @return array{by_pair: array<string, array<string, mixed>>}
     */
    private function indexEvents(array $events): array
    {
        $byPair = [];
        foreach ($events as $ev) {
            $comps = (($ev['competitions'] ?? [null])[0]) ?? [];
            $clist = $comps['competitors'] ?? [];
            if (count($clist) < 2) {
                continue;
            }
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

            $hName = $this->espnName($home);
            $aName = $this->espnName($away);
            $hScore = $this->scoreOf($home);
            $aScore = $this->scoreOf($away);
            $eid = (string) ($ev['id'] ?? '');

            $payload = [
                'event_id' => $eid,
                'home' => $hName,
                'away' => $aName,
                'home_score' => $hScore,
                'away_score' => $aScore,
                'odds' => null,
            ];

            $byPair[$this->pairKey($hName, $aName)] = $payload;
            $byPair[$this->pairKey($aName, $hName)] = $payload;
        }

        return ['by_pair' => $byPair];
    }

    /**
     * @param  array<string, mixed>  $row
     * @param  array{by_pair: array<string, array<string, mixed>>}  $index
     * @return array<string, mixed>|null
     */
    private function matchEvent(array $row, array $index): ?array
    {
        $team = $this->baseName((string) ($row['team'] ?? ''));
        $foe = $this->baseName((string) ($row['foe'] ?? ''));
        if ($team === '' || $foe === '') {
            return null;
        }

        $payload = $index['by_pair'][$this->pairKey($team, $foe)]
            ?? $this->fuzzyFind($team, $foe, $index['by_pair']);

        if ($payload === null) {
            return null;
        }

        $subjectIsHome = $this->namesMatch($team, (string) $payload['home']);
        $tScore = $subjectIsHome ? $payload['home_score'] : $payload['away_score'];
        $fScore = $subjectIsHome ? $payload['away_score'] : $payload['home_score'];

        return [
            'event_id' => $payload['event_id'],
            't_score' => $tScore,
            'f_score' => $fScore,
            'subject_is_home' => $subjectIsHome,
            'odds' => $payload['odds'],
        ];
    }

    /**
     * @param  array<string, array<string, mixed>>  $byPair
     * @return array<string, mixed>|null
     */
    private function fuzzyFind(string $team, string $foe, array $byPair): ?array
    {
        foreach ($byPair as $payload) {
            $h = (string) ($payload['home'] ?? '');
            $a = (string) ($payload['away'] ?? '');
            $teamHome = $this->namesMatch($team, $h);
            $teamAway = $this->namesMatch($team, $a);
            $foeHome = $this->namesMatch($foe, $h);
            $foeAway = $this->namesMatch($foe, $a);
            if (($teamHome && $foeAway) || ($teamAway && $foeHome)) {
                return $payload;
            }
        }

        return null;
    }

    /** @return array{home_spread: ?float, ou: ?float}|null */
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
            $odds = $data['odds'] ?? [];
            if (is_array($odds) && isset($odds[0]) && is_array($odds[0])) {
                $o0 = $odds[0];

                return [
                    'home_spread' => isset($o0['spread']) && is_numeric($o0['spread']) ? (float) $o0['spread'] : null,
                    'ou' => isset($o0['overUnder']) && is_numeric($o0['overUnder']) ? (float) $o0['overUnder'] : null,
                ];
            }
        } catch (\Throwable $e) {
            Log::warning('CbbScheduleBuilder ESPN odds failed', [
                'event' => $eventId,
                'error' => $e->getMessage(),
            ]);
        }

        return null;
    }

    /** @param  array<string, mixed>  $comp */
    private function espnName(array $comp): string
    {
        $team = $comp['team'] ?? [];
        $loc = (string) ($team['location'] ?? '');
        $name = (string) ($team['name'] ?? '');
        $display = (string) ($team['displayName'] ?? '');
        $raw = $loc !== '' ? $loc : ($display !== '' ? $display : $name);

        return strtoupper(trim($raw));
    }

    /** @param  array<string, mixed>  $comp */
    private function scoreOf(array $comp): ?int
    {
        $s = $comp['score'] ?? null;
        if ($s === null || $s === '') {
            return null;
        }
        if (! is_numeric($s)) {
            return null;
        }
        $n = (int) round((float) $s);

        return $n > 0 ? $n : null;
    }

    private function baseName(string $name): string
    {
        $name = preg_replace('/^Z+/i', '', $name) ?? $name;

        return strtoupper(trim($name));
    }

    private function pairKey(string $a, string $b): string
    {
        return $this->normKey($a).'|'.$this->normKey($b);
    }

    private function normKey(string $s): string
    {
        $s = strtoupper($s);
        $s = preg_replace('/[^A-Z0-9]/', '', $s) ?? $s;

        return $s;
    }

    private function namesMatch(string $a, string $b): bool
    {
        $ka = $this->normKey($a);
        $kb = $this->normKey($b);
        if ($ka === '' || $kb === '') {
            return false;
        }
        if ($ka === $kb) {
            return true;
        }

        return str_contains($ka, $kb) || str_contains($kb, $ka);
    }
}
