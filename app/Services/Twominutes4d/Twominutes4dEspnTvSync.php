<?php

namespace App\Services\Twominutes4d;

use App\Models\Twominutes4dRecord;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Cross-ref CFB National TV from ESPN scoreboard API against Marc's station allow-list.
 * Does not scrape espn.com HTML; uses site.api.espn.com (same pattern as Romper).
 */
class Twominutes4dEspnTvSync
{
    private const TIMEOUT = 8;

    public function __construct(
        private Twominutes4dWeekCalendar $weeks,
        private Twominutes4dQualifier $qualifier,
        private Twominutes4dTop24Sync $top24Sync
    ) {}

    /**
     * Sync is_national_tv for CFB rows in a week or single date.
     *
     * @return array{
     *   dates:list<string>,
     *   espn_games:int,
     *   national_games:int,
     *   flagged:int,
     *   already:int,
     *   unmatched_teams:list<string>,
     *   errors:list<string>
     * }
     */
    public function syncCfb(?int $week = null, ?string $dateYmd = null): array
    {
        $dates = $this->resolveDates($week, $dateYmd);
        $errors = [];
        $espnGames = 0;
        $nationalGames = 0;
        $flagged = 0;
        $already = 0;
        $unmatched = [];

        /** @var array<string, array{date:string,networks:list<string>}> $nationalByNorm */
        $nationalByNorm = [];

        foreach ($dates as $date) {
            $payload = $this->fetchScoreboard($date);
            if ($payload === null) {
                $errors[] = "ESPN unreachable for {$date}";
                continue;
            }
            foreach ($this->extractNationalGames($payload) as $game) {
                $espnGames++;
                if ($game['networks'] === []) {
                    continue;
                }
                $nationalGames++;
                foreach ($game['teams'] as $teamName) {
                    $norm = $this->top24Sync->normalizeName($teamName);
                    if ($norm === '') {
                        continue;
                    }
                    $key = $game['date'] . '|' . $norm;
                    $nationalByNorm[$key] = [
                        'date' => $game['date'],
                        'networks' => $game['networks'],
                        'espn_name' => $teamName,
                    ];
                }
            }
        }

        if ($nationalByNorm === []) {
            return [
                'dates' => $dates,
                'espn_games' => $espnGames,
                'national_games' => $nationalGames,
                'flagged' => 0,
                'already' => 0,
                'unmatched_teams' => [],
                'errors' => $errors,
            ];
        }

        $datesTouched = array_values(array_unique(array_column($nationalByNorm, 'date')));
        $records = Twominutes4dRecord::query()
            ->where('sport', 'cfb')
            ->whereIn('game_date', $datesTouched)
            ->get(['id', 'team', 'game_date', 'is_national_tv']);

        $matchedKeys = [];
        foreach ($records as $row) {
            $date = optional($row->game_date)->format('Y-m-d');
            if (! $date) {
                continue;
            }
            $norm = $this->top24Sync->normalizeName((string) $row->team);
            $key = $date . '|' . $norm;
            if (! isset($nationalByNorm[$key])) {
                continue;
            }
            $matchedKeys[$key] = true;
            if ($row->is_national_tv) {
                $already++;
                continue;
            }
            $row->is_national_tv = true;
            $row->save();
            $flagged++;
        }

        foreach ($nationalByNorm as $key => $meta) {
            if (! isset($matchedKeys[$key])) {
                $unmatched[] = ($meta['espn_name'] ?? $key) . ' @ ' . ($meta['date'] ?? '');
            }
        }

        return [
            'dates' => $dates,
            'espn_games' => $espnGames,
            'national_games' => $nationalGames,
            'flagged' => $flagged,
            'already' => $already,
            'unmatched_teams' => array_values(array_unique(array_slice($unmatched, 0, 40))),
            'errors' => $errors,
        ];
    }

    /**
     * @return list<string>
     */
    private function resolveDates(?int $week, ?string $dateYmd): array
    {
        if ($dateYmd) {
            return [Carbon::parse($dateYmd, 'America/New_York')->format('Y-m-d')];
        }

        if ($week === null) {
            $week = $this->weeks->weekIndex('cfb', Carbon::now('America/New_York')->format('Y-m-d'));
            if ($week === null) {
                $week = 0;
            }
        }

        $bounds = $this->weeks->weekBounds('cfb', $week);
        if (! $bounds) {
            return [];
        }

        $dates = [];
        $cursor = Carbon::parse($bounds['from'], 'America/New_York')->startOfDay();
        $end = Carbon::parse($bounds['to'], 'America/New_York')->startOfDay();
        while ($cursor->lte($end)) {
            $dates[] = $cursor->format('Y-m-d');
            $cursor->addDay();
        }

        return $dates;
    }

    /**
     * @return array<string, mixed>|null
     */
    private function fetchScoreboard(string $dateYmd): ?array
    {
        $url = (string) config(
            'twominutes_4d.espn_cfb_scoreboard',
            'https://site.api.espn.com/apis/site/v2/sports/football/college-football/scoreboard'
        );

        try {
            // Laravel 8: PendingRequest has timeout() only (no connectTimeout).
            $response = Http::timeout(self::TIMEOUT)
                ->withHeaders(['Accept' => 'application/json'])
                ->get($url, [
                    'dates' => str_replace('-', '', $dateYmd),
                    'limit' => 300,
                ]);

            if (! $response->successful()) {
                $this->logSoft('twominutes4d.espn_tv_sync.http', [
                    'date' => $dateYmd,
                    'status' => $response->status(),
                ]);

                return null;
            }

            $json = $response->json();

            return is_array($json) ? $json : null;
        } catch (\Throwable $e) {
            $this->logSoft('twominutes4d.espn_tv_sync.exception', [
                'date' => $dateYmd,
                'message' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * @param  array<string, mixed>  $context
     */
    private function logSoft(string $message, array $context = []): void
    {
        try {
            Log::warning($message, $context);
        } catch (\Throwable $e) {
            // EC2 often has storage/logs owned by www-data; artisan as ec2-user can't append.
            @error_log($message . ' ' . json_encode($context));
        }
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return list<array{date:string,teams:list<string>,networks:list<string>}>
     */
    private function extractNationalGames(array $payload): array
    {
        $out = [];
        foreach ($payload['events'] ?? [] as $event) {
            if (! is_array($event)) {
                continue;
            }
            $comp = $event['competitions'][0] ?? null;
            if (! is_array($comp)) {
                continue;
            }

            $date = null;
            $rawDate = $comp['date'] ?? $event['date'] ?? null;
            if ($rawDate) {
                try {
                    $date = Carbon::parse($rawDate, 'America/New_York')->format('Y-m-d');
                } catch (\Throwable $e) {
                    $date = null;
                }
            }
            if (! $date) {
                continue;
            }

            $networks = $this->collectNetworks($comp);
            $national = [];
            foreach ($networks as $net) {
                if ($this->qualifier->looksLikeNationalTv($net)) {
                    $national[] = $net;
                }
            }
            $national = array_values(array_unique($national));

            $teams = [];
            foreach ($comp['competitors'] ?? [] as $c) {
                if (! is_array($c)) {
                    continue;
                }
                $team = is_array($c['team'] ?? null) ? $c['team'] : [];
                $aliases = array_filter([
                    trim((string) ($team['location'] ?? '')),
                    trim((string) ($team['shortDisplayName'] ?? '')),
                ], static fn ($n) => $n !== '');
                if ($aliases === []) {
                    $fallback = trim((string) ($team['displayName'] ?? $team['abbreviation'] ?? ''));
                    if ($fallback !== '') {
                        $aliases = [$fallback];
                    }
                }
                foreach ($aliases as $name) {
                    if (! in_array($name, $teams, true)) {
                        $teams[] = $name;
                    }
                }
            }

            if ($teams === []) {
                continue;
            }

            $out[] = [
                'date' => $date,
                'teams' => $teams,
                'networks' => $national,
            ];
        }

        return $out;
    }

    /**
     * @param  array<string, mixed>  $comp
     * @return list<string>
     */
    private function collectNetworks(array $comp): array
    {
        $names = [];

        foreach ($comp['broadcasts'] ?? [] as $b) {
            if (! is_array($b)) {
                continue;
            }
            foreach ($b['names'] ?? [] as $n) {
                $n = trim((string) $n);
                if ($n !== '') {
                    $names[] = $n;
                }
            }
            $media = trim((string) ($b['media']['shortName'] ?? $b['media']['name'] ?? ''));
            if ($media !== '') {
                $names[] = $media;
            }
        }

        foreach ($comp['geoBroadcasts'] ?? [] as $g) {
            if (! is_array($g)) {
                continue;
            }
            $media = $g['media'] ?? [];
            foreach (['shortName', 'name', 'callLetters'] as $k) {
                $v = trim((string) ($media[$k] ?? ''));
                if ($v !== '') {
                    $names[] = $v;
                }
            }
            $type = trim((string) ($g['type']['shortName'] ?? ''));
            if ($type !== '') {
                $names[] = $type;
            }
        }

        // Some payloads expose a flat broadcasts string list under competition notes
        foreach ($comp['broadcast'] ?? [] as $b) {
            if (is_string($b) && trim($b) !== '') {
                $names[] = trim($b);
            }
        }

        return array_values(array_unique($names));
    }
}
