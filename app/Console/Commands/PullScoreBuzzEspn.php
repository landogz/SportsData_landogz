<?php

namespace App\Console\Commands;

use App\Models\ScoreBuzzSeries;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

/**
 * Pull a team's multi-year Score Buzz series from ESPN's public JSON feeds.
 *
 * Uses ESPN's core.api ($ref-linked) host, which — unlike site.api — is not
 * bot-blocked from a server. Per season it lists the team's events, then per
 * game reads the two scores, the opponent, and the odds (line + total), grades
 * SU / ATS / O-U, and upserts into score_buzz_series. One team at a time.
 *
 *   php artisan scorebuzz:pull --team=44 --espn=158 --years=2023,2024,2025
 *   php artisan scorebuzz:pull --team=44 --espn=158 --dry
 *
 * ESPN's line endpoint lists many books; we take the primary numeric line for
 * consistency. Games with no odds still import (score only). Factual scores and
 * lines, for this app's own use.
 */
class PullScoreBuzzEspn extends Command
{
    protected $signature = 'scorebuzz:pull
        {--team= : Our team_id (situational-record id) to store rows under}
        {--espn= : ESPN team id (required for single-team — site.api name lookup is bot-blocked)}
        {--map= : Path to a {ourTeamId:espnId} JSON for a full sweep of every mapped team}
        {--league=2 : 1 = NFL, 2 = CFB}
        {--years=2023,2024,2025 : Comma-separated seasons}
        {--sleep=80 : ms between requests (be polite)}
        {--skip=56 : Comma-separated our team_ids to skip in a sweep (curated feeds)}
        {--dry : Fetch and report only, write nothing}';

    protected $description = 'Pull a team\'s 3-year Score Buzz series (scores + lines) from ESPN';

    private const CORE = 'https://sports.core.api.espn.com/v2/sports/football/leagues/college-football';
    private const BOOK_PREF = ['ESPN BET', 'consensus', 'Caesars Sportsbook', 'William Hill (New Jersey)'];

    /** id => ['loc'=>, 'abbr'=>] so repeated opponents are fetched once per run. */
    private array $teamCache = [];
    private int $sleepUs = 0;

    public function handle(): int
    {
        $league = (int) $this->option('league');
        $dry    = (bool) $this->option('dry');
        $this->sleepUs = max(0, (int) $this->option('sleep')) * 1000;
        $years  = array_filter(array_map('trim', explode(',', (string) $this->option('years'))));

        // Sweep mode: loop every mapped team, reusing one opponent cache.
        if ($mapPath = $this->option('map')) {
            return $this->sweep($mapPath, $league, $years, $dry);
        }

        $teamId = (int) $this->option('team');
        $espnId = (string) $this->option('espn');
        if (! $teamId || $espnId === '') {
            $this->error('Pass --team=<our team_id> and --espn=<espn team id>, or --map=<file> for a sweep.');
            return self::FAILURE;
        }

        $ourName = DB::table('teams')->where('team_id', $teamId)->where('league_id', $league)->value('team_name') ?: "team {$teamId}";
        $ourAbbr = $this->teamInfo($espnId)['abbr'] ?? '';
        $this->info("Team: {$ourName} (our #{$teamId} → ESPN #{$espnId}, {$ourAbbr}), seasons: ".implode(', ', $years));

        $rows = $this->fetchTeamRows($espnId, $ourAbbr, $teamId, $league, $years, true);
        $this->info(sprintf('Fetched %d completed games.', count($rows)));

        if ($dry) {
            $this->table(['foe', 'date', 'line', 'score', 'su', 'ats', 'ou'],
                array_map(fn ($r) => [
                    $r['foe_name'], $r['game_date'], $r['line'],
                    $r['team_score'].'-'.$r['foe_score'], $r['su'], $r['ats'],
                    ($r['ou_line'] ?? '').' '.($r['ou_ats'] ?? ''),
                ], $rows));
            return self::SUCCESS;
        }
        $this->writeTeam($teamId, $league, $rows, $ourName);
        return self::SUCCESS;
    }

    private function sweep(string $mapPath, int $league, array $years, bool $dry): int
    {
        if (! is_file($mapPath)) {
            $this->error("Map file not found: {$mapPath}");
            return self::FAILURE;
        }
        $map = json_decode((string) file_get_contents($mapPath), true) ?: [];
        $skip = array_filter(array_map('intval', explode(',', (string) $this->option('skip'))));
        $names = DB::table('teams')->where('league_id', $league)->pluck('team_name', 'team_id');

        $total = count($map);
        $i = 0;
        $grand = 0;
        $done = 0;
        foreach ($map as $ourId => $espnId) {
            $i++;
            $ourId = (int) $ourId;
            if (in_array($ourId, $skip, true)) {
                $this->line("[{$i}/{$total}] skip #{$ourId} (curated)");
                continue;
            }
            $done++;
            $name = $names[$ourId] ?? "team {$ourId}";
            $abbr = $this->teamInfo((string) $espnId)['abbr'] ?? '';
            $rows = $this->fetchTeamRows((string) $espnId, $abbr, $ourId, $league, $years, false);
            $grand += count($rows);
            if (! $dry) { $this->writeTeam($ourId, $league, $rows, $name, false); }
            $this->line(sprintf('[%d/%d] %-22s ESPN#%-5s %d games%s',
                $i, $total, $name, $espnId, count($rows), $dry ? ' (dry)' : ''));
        }
        $this->info("Sweep complete: {$grand} games across {$done} teams."
            .($dry ? ' (dry — nothing written)' : ''));
        return self::SUCCESS;
    }

    /** Pull one team's completed games across the given seasons. */
    private function fetchTeamRows(string $espnId, string $ourAbbr, int $teamId, int $league, array $years, bool $progress): array
    {
        $rows = [];
        foreach ($years as $year) {
            foreach ([2, 3] as $type) {   // regular season + bowls/playoff
                $list = $this->getJson(self::CORE."/seasons/{$year}/types/{$type}/teams/{$espnId}/events", ['limit' => 100]);
                foreach (($list['items'] ?? []) as $item) {
                    $ref = $item['$ref'] ?? null;
                    if (! $ref) { continue; }
                    $row = $this->buildRow($ref, $espnId, $ourAbbr, $teamId, $league);
                    if ($row) { $rows[] = $row; }
                }
            }
            if ($progress) { $this->line("  {$year}: running total ".count($rows).' games'); }
        }
        return $rows;
    }

    /** Replace a team's rows with the freshly fetched set (ESPN is authoritative). */
    private function writeTeam(int $teamId, int $league, array $rows, string $name, bool $announce = true): void
    {
        if (empty($rows)) {
            if ($announce) { $this->warn('No games fetched — nothing written, existing rows kept.'); }
            return;
        }
        // ESPN foe spellings differ from the 1-season DB-derived rows, so replace
        // the team's rows wholesale rather than upserting duplicates alongside them.
        $removed = ScoreBuzzSeries::where('team_id', $teamId)->where('league', $league)->delete();
        foreach (array_chunk($rows, 300) as $chunk) {
            ScoreBuzzSeries::insert($chunk);
        }
        if ($announce) {
            $this->info("Replaced {$removed} existing rows. {$name} now holds "
                .ScoreBuzzSeries::where('team_id', $teamId)->where('league', $league)->count().' rows.');
        }
    }

    private function buildRow(string $eventRef, string $espnId, string $ourAbbr, int $teamId, int $league): ?array
    {
        $ev = $this->getJson($eventRef);
        $c = $ev['competitions'][0] ?? null;
        if (! $c) { return null; }

        $date = ($d = $ev['date'] ?? null) ? Carbon::parse($d)->toDateString() : null;
        if ($date === null || Carbon::parse($ev['date'])->isFuture()) { return null; }

        $me = $foe = null;
        foreach (($c['competitors'] ?? []) as $comp) {
            $tid = $this->refId($comp['team']['$ref'] ?? '');
            if ($tid === $espnId) { $me = $comp; } else { $foe = $comp; }
        }
        if (! $me || ! $foe) { return null; }

        $ts = $this->scoreOf($me);
        $fs = $this->scoreOf($foe);
        if ($ts === null || $fs === null) { return null; }   // not played / no score yet

        $foeInfo = $this->teamInfo($this->refId($foe['team']['$ref'] ?? ''));
        $foeName = strtoupper($foeInfo['loc'] ?? '');
        if ($foeName === '') { return null; }

        $su = $ts > $fs ? 'W' : ($ts < $fs ? 'L' : 'T');
        [$line, $ouLine] = $this->fetchLine((string) ($c['id'] ?? ''), $ourAbbr);

        $ats = null;
        if ($line !== null) { $m = $ts - $fs + $line; $ats = $m > 0 ? 'W' : ($m < 0 ? 'L' : 'T'); }
        $ouAts = null;
        if ($ouLine !== null) { $t = $ts + $fs; $ouAts = $t > $ouLine ? 'O' : ($t < $ouLine ? 'U' : 'T'); }

        return [
            'team_id' => $teamId, 'league' => $league, 'foe_name' => $foeName, 'game_date' => $date,
            'line' => $line, 'team_score' => $ts, 'foe_score' => $fs,
            'su' => $su, 'ats' => $ats, 'ou_line' => $ouLine, 'ou_ats' => $ouAts,
            'played' => true, 'row_order' => 0, 'created_at' => now(), 'updated_at' => now(),
        ];
    }

    private function scoreOf(array $comp): ?int
    {
        $ref = $comp['score']['$ref'] ?? null;
        if (! $ref) { return null; }
        $s = $this->getJson($ref);
        return isset($s['value']) ? (int) round((float) $s['value']) : null;
    }

    private function teamInfo(string $id): array
    {
        if ($id === '') { return []; }
        if (isset($this->teamCache[$id])) { return $this->teamCache[$id]; }
        $t = $this->getJson(self::CORE."/teams/{$id}");
        return $this->teamCache[$id] = [
            'loc'  => $t['location'] ?? ($t['shortDisplayName'] ?? ''),
            'abbr' => $t['abbreviation'] ?? '',
        ];
    }

    private function fetchLine(string $compId, string $ourAbbr): array
    {
        if ($compId === '') { return [null, null]; }
        $j = $this->getJson(self::CORE."/events/{$compId}/competitions/{$compId}/odds");
        $items = $j['items'] ?? [];
        if (! $items) { return [null, null]; }
        usort($items, fn ($a, $b) => $this->bookRank($a) <=> $this->bookRank($b));
        foreach ($items as $it) {
            $ou = isset($it['overUnder']) ? (float) $it['overUnder'] : null;
            $line = $this->parseDetails($it['details'] ?? '', $ourAbbr);
            if ($line !== null || $ou !== null) { return [$line, $ou]; }
        }
        return [null, null];
    }

    private function bookRank(array $item): int
    {
        $i = array_search((string) data_get($item, 'provider.name', ''), self::BOOK_PREF, true);
        return $i !== false ? $i : 50 + (int) data_get($item, 'provider.priority', 99);
    }

    /** "OSU -27.5" -> our spread (negative if we're the favorite); "EVEN"/"PK" -> 0. */
    private function parseDetails(string $details, string $ourAbbr): ?float
    {
        $d = strtoupper(trim($details));
        if ($d === '' || $d === 'OFF') { return null; }
        if ($d === 'EVEN' || $d === 'PK' || $d === 'PICK') { return 0.0; }
        if (preg_match('/^([A-Z&.]+)\s*(-?\d+(?:\.\d+)?)/', $d, $m)) {
            return $m[1] === strtoupper($ourAbbr) ? (float) $m[2] : -((float) $m[2]);
        }
        return null;
    }

    private function refId(string $ref): string
    {
        return preg_match('#/(\d+)(?:\?|$)#', $ref, $m) ? $m[1] : '';
    }

    private function getJson(string $url, array $query = []): array
    {
        if ($this->sleepUs) { usleep($this->sleepUs); }
        try {
            $r = Http::withHeaders(['User-Agent' => 'Mozilla/5.0 (sportsdata-odds importer)'])
                ->timeout(15)->retry(2, 300)->get($url, $query);
            return $r->ok() ? (array) $r->json() : [];
        } catch (\Throwable $e) {
            return [];
        }
    }
}
