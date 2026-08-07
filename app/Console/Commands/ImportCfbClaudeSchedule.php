<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Import CFB 2026 schedule rows from Marc/Claude TSV into upcoming_events.
 *
 * Default: Texas only. SITE/FOE resolves via paired opponent rows (shared event_id).
 * Page default mode stays ATS (labels/emphasis); this only fills schedule shell data.
 *
 * php artisan cfb:import-claude-schedule
 * php artisan cfb:import-claude-schedule --team=TEXAS --fresh
 */
class ImportCfbClaudeSchedule extends Command
{
    protected $signature = 'cfb:import-claude-schedule
        {--team=TEXAS : Team name as it appears in the Team column (uppercase)}
        {--file= : Absolute path to TSV; defaults to docs/samples/cfb-2026/CFB_2026Claude_schedule.txt}
        {--fresh : Delete existing season=2026 rows for this team (and paired foes for those events) before insert}
        {--season=2026 : Season tag written on rows}';

    protected $description = 'Import Claude CFB schedule TSV into upcoming_events (Texas pilot by default)';

    /** Claude foe label → teams.team_id (league_id=2 CFB) */
    private const FOE_TEAM_IDS = [
        'TEXAS ST' => 258,
        'OHIO ST' => 56,
        'TEXAS SAN ANTONIO' => 6183,
        'TENNESSEE' => 110,
        'OKLAHOMA' => 48,
        'FLORIDA' => 108,
        'MISSISSIPPI' => 114,
        'MISSISSIPPI ST' => 118,
        'MISSOURI' => 45,
        'LSU' => 117,
        'ARKANSAS' => 115,
        'TEXAS A&M' => 50,
        'TEXAS' => 49,
    ];

    /** Display names used in SITE/FOE (opponent team_name). */
    private const FOE_DISPLAY = [
        'TEXAS ST' => 'TEXAS ST',
        'OHIO ST' => 'OHIO ST',
        'TEXAS SAN ANTONIO' => 'TEXAS SAN ANTONIO',
        'TENNESSEE' => 'TENNESSEE',
        'OKLAHOMA' => 'OKLAHOMA',
        'FLORIDA' => 'FLORIDA',
        'MISSISSIPPI' => 'MISSISSIPPI',
        'MISSISSIPPI ST' => 'MISSISSIPPI ST',
        'MISSOURI' => 'MISSOURI',
        'LSU' => 'LSU',
        'ARKANSAS' => 'ARKANSAS',
        'TEXAS A&M' => 'TEXAS A&M',
        'TEXAS' => 'TEXAS',
    ];

    public function handle(): int
    {
        $team = strtoupper(trim((string) $this->option('team')));
        $season = (string) $this->option('season');
        $file = $this->option('file')
            ?: base_path('docs/samples/cfb-2026/CFB_2026Claude_schedule.txt');

        if (! is_readable($file)) {
            $this->error("Schedule file not readable: {$file}");

            return 1;
        }

        if (! isset(self::FOE_TEAM_IDS[$team])) {
            $this->error("Unknown --team={$team}. Add it to FOE_TEAM_IDS first.");

            return 1;
        }

        $teamId = self::FOE_TEAM_IDS[$team];
        $games = $this->parseTeamGames($file, $team);

        if ($games === []) {
            $this->warn("No rows for Team={$team} in {$file}");

            return 0;
        }

        if ($this->option('fresh')) {
            $this->purgeTeamSeason($teamId, $season);
        }

        $now = Carbon::now();
        $inserted = 0;
        $skipped = 0;

        foreach ($games as $i => $g) {
            $foeKey = $g['foe'];
            if (! isset(self::FOE_TEAM_IDS[$foeKey])) {
                $this->warn("Skip {$g['date']} vs {$foeKey}: no team_id mapping");
                $skipped++;
                continue;
            }

            $foeId = self::FOE_TEAM_IDS[$foeKey];
            $eventId = $this->syntheticEventId($season, $g['date'], $teamId, $foeId);

            $exists = DB::table('upcoming_events')
                ->where('event_id', $eventId)
                ->where('team_id', $teamId)
                ->exists();

            if ($exists) {
                $skipped++;
                continue;
            }

            [$teamSide, $foeSide, $teamSiteLabel, $foeSiteLabel] = $this->sidesFromSite($g['site']);

            $teamDisplay = self::FOE_DISPLAY[$team] ?? $team;
            $foeDisplay = self::FOE_DISPLAY[$foeKey] ?? $foeKey;

            // SITE/FOE reads the *opponent* row's team_name.
            // Texas card → foe row = "{TexasSite} {FOE}" e.g. "H1 TEXAS ST"
            // Foe card → Texas row = "{FoeSite} TEXAS" e.g. "A1 TEXAS"
            $teamRowName = $this->formatSiteFoe($foeSiteLabel, $teamDisplay);
            $foeRowName = $this->formatSiteFoe($teamSiteLabel, $foeDisplay);

            $gameDate = Carbon::createFromFormat('m/d/y', $g['date'])->setTime(12, 0, 0);

            $base = [
                'event_id' => $eventId,
                'game_date' => $gameDate,
                'su' => '',
                'pf_pa' => '',
                'line' => '',
                'role' => '',
                'ou' => '',
                'league' => 2,
                'season' => $season,
                'ats_series' => null,
                'game_no_mrt' => null,
                'is_manual' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ];

            DB::table('upcoming_events')->insert([
                array_merge($base, [
                    'team_id' => $teamId,
                    'team_name' => $teamRowName,
                    'side' => $teamSide,
                    'rvng' => $g['rvng'],
                ]),
                array_merge($base, [
                    'team_id' => $foeId,
                    'team_name' => $foeRowName,
                    'side' => $foeSide,
                    'rvng' => $this->invertRvng($g['rvng']),
                ]),
            ]);

            $inserted += 2;
            $this->line(sprintf(
                '  %s  %s %-18s  rvng=%s  event_id=%d',
                $g['date'],
                $g['site'],
                $foeKey,
                $g['rvng'],
                $eventId
            ));
        }

        $this->info("✅ {$team}: inserted {$inserted} rows ({$inserted}/2 games), skipped {$skipped}.");

        return 0;
    }

    /**
     * @return list<array{foe:string,date:string,site:string,rvng:string}>
     */
    private function parseTeamGames(string $file, string $team): array
    {
        $raw = file_get_contents($file);
        $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw) ?? $raw;
        $lines = preg_split("/\r\n|\n|\r/", trim($raw)) ?: [];

        $out = [];
        foreach ($lines as $idx => $line) {
            if ($idx === 0 || trim($line) === '') {
                continue;
            }
            $parts = explode("\t", $line);
            if (count($parts) < 7) {
                continue;
            }
            if (strtoupper(trim($parts[0])) !== $team) {
                continue;
            }
            $out[] = [
                'foe' => strtoupper(trim($parts[1])),
                'date' => trim($parts[2]),
                'site' => strtoupper(trim($parts[3])),
                'rvng' => strtoupper(trim($parts[6])),
            ];
        }

        return $out;
    }

    private function purgeTeamSeason(int $teamId, string $season): void
    {
        $eventIds = DB::table('upcoming_events')
            ->where('team_id', $teamId)
            ->where('season', $season)
            ->pluck('event_id')
            ->filter()
            ->unique()
            ->values();

        if ($eventIds->isEmpty()) {
            $this->line("No existing {$season} rows for team_id={$teamId} to purge.");

            return;
        }

        $deleted = DB::table('upcoming_events')
            ->whereIn('event_id', $eventIds)
            ->delete();

        $this->warn("Purged {$deleted} rows across ".count($eventIds)." events for season={$season}.");
    }

    /**
     * @return array{0:string,1:string,2:string,3:string} teamSide, foeSide, teamSiteLabel, foeSiteLabel
     */
    private function sidesFromSite(string $site): array
    {
        $code = strtoupper(trim($site));
        $letter = $code[0] ?? 'H';
        $num = substr($code, 1) ?: '';

        if ($letter === 'N') {
            return ['N', 'N', 'N', 'N'];
        }

        if ($letter === 'A') {
            // Team is away → foe is home
            return ['AWAY', 'HOME', 'A'.$num, 'H'.$num];
        }

        // H* — team home → foe away
        return ['HOME', 'AWAY', 'H'.$num, 'A'.$num];
    }

    private function formatSiteFoe(string $siteLabel, string $foeDisplay): string
    {
        return trim($siteLabel.' '.$foeDisplay);
    }

    private function invertRvng(?string $rvng): ?string
    {
        if ($rvng === null || $rvng === '') {
            return null;
        }
        $r = strtoupper($rvng);
        if (str_starts_with($r, 'Y')) {
            return 'N'.substr($r, 1);
        }
        if (str_starts_with($r, 'N')) {
            return 'Y'.substr($r, 1);
        }

        return $r; // Z0 etc.
    }

    private function syntheticEventId(string $season, string $mdY, int $teamId, int $foeId): int
    {
        // Negative synthetic id (real feed ids are positive). Stable per matchup.
        $ymd = Carbon::createFromFormat('m/d/y', $mdY)->format('ymd');
        $lo = min($teamId, $foeId);
        $hi = max($teamId, $foeId);

        // Keep within signed 32-bit-ish range; ymd(6) + lo(4) + hi mod
        return -1 * (int) sprintf('%s%04d%04d', $ymd, $lo % 10000, $hi % 10000);
    }
}
