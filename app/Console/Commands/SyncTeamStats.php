<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class SyncTeamStats extends Command
{
    protected $signature = 'sync:team-stats {--league= : 1=NFL, 2=CFB, omit for both}';

    protected $description = 'Scrape rushing/passing/YPR stats from TeamRankings.com into team_situational_records';

    private const STAT_PAGES = [
        'rush_off' => 'rushing-yards-per-game',
        'pass_off'  => 'passing-yards-per-game',
        'oypr'      => 'yards-per-rush-attempt',
        'rush_def' => 'opponent-rushing-yards-per-game',
        'pass_def'  => 'opponent-passing-yards-per-game',
        'dypr'      => 'opponent-yards-per-rush-attempt',
    ];

    private const LEAGUE_PATHS = [
        1 => 'nfl',
        2 => 'college-football',
    ];

    public function handle(): int
    {
        $leagues = $this->option('league')
            ? [(int) $this->option('league')]
            : [1, 2];

        foreach ($leagues as $league) {
            $this->syncLeague($league);
        }

        return 0;
    }

    private function syncLeague(int $league): void
    {
        $leaguePath = self::LEAGUE_PATHS[$league] ?? null;
        if (!$leaguePath) {
            $this->error("Unknown league: $league");
            return;
        }

        $teamNameMap = $this->buildTeamNameMap($league);
        $stats = []; // team_id => [column => value]

        foreach (self::STAT_PAGES as $column => $statSlug) {
            $url = "https://www.teamrankings.com/{$leaguePath}/stat/{$statSlug}";
            $this->info("Fetching {$url}...");

            try {
                $html = Http::withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                ])->timeout(30)->get($url)->body();
            } catch (\Exception $e) {
                $this->error("  Failed to fetch: " . $e->getMessage());
                continue;
            }

            $parsed = $this->parseTable($html);
            if (empty($parsed)) {
                $this->warn("  No data parsed from {$statSlug}");
                continue;
            }

            $matched = 0;
            foreach ($parsed as $row) {
                $teamId = $this->matchTeamName($row['team'], $teamNameMap);
                if ($teamId === null) {
                    continue;
                }

                if (!isset($stats[$teamId])) {
                    $stats[$teamId] = [];
                }

                $isInteger = in_array($column, ['rush_off', 'pass_off', 'rush_def', 'pass_def']);
                $stats[$teamId][$column] = $isInteger
                    ? (int) round((float) $row['value'])
                    : round((float) $row['value'], 1);
                $matched++;
            }

            $this->info("  Parsed " . count($parsed) . " rows, matched {$matched} teams");
            sleep(2);
        }

        if (empty($stats)) {
            $this->warn("No stats collected for league {$league}");
            return;
        }

        $updated = 0;
        foreach ($stats as $teamId => $columns) {
            $columns['updated_at'] = now();

            DB::table('team_situational_records')->updateOrInsert(
                ['team_id' => $teamId, 'league' => $league],
                $columns
            );
            $updated++;
        }

        $this->info("✅ Updated {$updated} teams for league {$league} (" . implode(', ', array_keys(self::STAT_PAGES)) . ")");
    }

    private function parseTable(string $html): array
    {
        $results = [];

        if (!preg_match('/<table[^>]*class="[^"]*tr-table[^"]*"[^>]*>(.*?)<\/table>/si', $html, $tableMatch)) {
            return $results;
        }

        if (!preg_match('/<tbody>(.*?)<\/tbody>/si', $tableMatch[1], $tbodyMatch)) {
            return $results;
        }

        preg_match_all('/<tr[^>]*>(.*?)<\/tr>/si', $tbodyMatch[1], $rows);

        foreach ($rows[1] as $rowHtml) {
            preg_match_all('/<td[^>]*>(.*?)<\/td>/si', $rowHtml, $cells);
            if (count($cells[1]) < 3) {
                continue;
            }

            $team = html_entity_decode(strip_tags(trim($cells[1][1])), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $value = strip_tags(trim($cells[1][2]));

            if ($team !== '' && is_numeric($value)) {
                $results[] = ['team' => $team, 'value' => $value];
            }
        }

        return $results;
    }

    private function buildTeamNameMap(int $league): array
    {
        $teams = DB::table('teams')
            ->where('league_id', $league)
            ->orderBy('team_id')
            ->get(['team_id', 'team_name', 'team_fullname', 'team_abbreviation']);

        $map = [];
        foreach ($teams as $team) {
            $norm = $this->normalizeTeamName($team->team_name ?? '');
            if ($norm && !isset($map[$norm])) $map[$norm] = $team->team_id;

            $norm = $this->normalizeTeamName($team->team_fullname ?? '');
            if ($norm && !isset($map[$norm])) $map[$norm] = $team->team_id;

            $norm = $this->normalizeTeamName($team->team_abbreviation ?? '');
            if ($norm && !isset($map[$norm])) $map[$norm] = $team->team_id;
        }

        // Common TeamRankings name variants that differ from DonBest
        $aliases = $league === 2
            ? [
                'ole miss' => 'mississippi',
                'miami' => 'miami florida',
                'miami fl' => 'miami florida',
                'miami (fl)' => 'miami florida',
                'miami (oh)' => 'miami ohio',
                'lsu' => 'louisiana st',
                'usc' => 'southern california',
                'ucf' => 'central florida',
                'smu' => 'southern methodist',
                'byu' => 'brigham young',
                'pitt' => 'pittsburgh',
                'nc state' => 'north carolina st',
                'uab' => 'ala birmingham',
                'umass' => 'massachusetts',
                'utep' => 'texas el paso',
                'utsa' => 'texas san antonio',
                'unlv' => 'nevada las vegas',
                'fiu' => 'florida intl',
                'fau' => 'florida atlantic',
                'tcu' => 'texas christian',
                'conn' => 'connecticut',
                'uconn' => 'connecticut',
                'georgia so' => 'georgia southern',
                'la tech' => 'louisiana tech',
                's florida' => 'south florida',
                's alabama' => 'south alabama',
                's carolina' => 'south carolina',
                'app state' => 'appalachian st',
                'appalachian st' => 'appalachian st',
                'e michigan' => 'eastern michigan',
                'e carolina' => 'east carolina',
                'w michigan' => 'western michigan',
                'w virginia' => 'west virginia',
                'w kentucky' => 'western kentucky',
                'n illinois' => 'northern illinois',
                'c michigan' => 'central michigan',
                'n texas' => 'north texas',
                'mid tenn st' => 'middle tenn st',
                'middle tenn' => 'middle tenn st',
                'sam houston' => 'sam houston st',
                'san jose st' => 'san jose st',
                'bowling green' => 'bowling green',
                'j madison' => 'james madison',
                'jacksonville st' => 'jacksonville st',
                'kennesaw st' => 'kennesaw st',
                'ga southern' => 'georgia southern',
                'penn st' => 'penn st',
                'ohio st' => 'ohio st',
                'michigan st' => 'michigan st',
                'oregon st' => 'oregon st',
                'oklahoma st' => 'oklahoma st',
                'kansas st' => 'kansas st',
                'mississippi st' => 'mississippi st',
                'fresno st' => 'fresno st',
                'colorado st' => 'colorado st',
                'arizona st' => 'arizona st',
                'san diego st' => 'san diego st',
                'boise st' => 'boise st',
                'utah st' => 'utah st',
                'arkansas st' => 'arkansas st',
                'ball st' => 'ball st',
                'kent st' => 'kent st',
                'florida st' => 'florida st',
                'iowa st' => 'iowa st',
                'washington st' => 'washington st',
                'texas st' => 'texas st',
                'old dominion' => 'old dominion',
                'texas a&m' => 'texas a&m',
                'texas am' => 'texas a&m',
                'florida intl' => 'florida intl',
                'georgia st' => 'georgia st',
                'louisiana' => 'ul lafayette',
                'coastal car' => 'coastal carolina',
                'la monroe' => 'louisiana monroe',
                'so mississippi' => 'southern mississippi',
                'so miss' => 'southern mississippi',
                'tennessee u' => 'tennessee',
            ]
            : [
                'la rams' => 'los angeles rams',
                'la chargers' => 'los angeles chargers',
                'ny giants' => 'new york giants',
                'ny jets' => 'new york jets',
            ];

        foreach ($aliases as $alias => $canonical) {
            $normAlias = $this->normalizeTeamName($alias);
            $normCanonical = $this->normalizeTeamName($canonical);
            if (isset($map[$normCanonical]) && !isset($map[$normAlias])) {
                $map[$normAlias] = $map[$normCanonical];
            }
        }

        return $map;
    }

    private function matchTeamName(string $teamRankingsName, array $map): ?int
    {
        $norm = $this->normalizeTeamName($teamRankingsName);
        return $map[$norm] ?? null;
    }

    private function normalizeTeamName(string $name): string
    {
        $name = strtolower(trim($name));
        $name = preg_replace('/[^a-z0-9\s&]/', '', $name);
        $name = preg_replace('/\bstate\b/', 'st', $name);
        $name = preg_replace('/\s+/', ' ', $name);
        return trim($name);
    }
}
