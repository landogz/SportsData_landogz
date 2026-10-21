<?php

namespace App\Console\Commands;

use App\Support\UpsertTouch;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Imports Marc's NBA game log into nba_raw_games.
 *
 * His 4D export, one row per team per game, both sides present:
 *
 *   Team,Foe,Date,TScore,FScore,SU,ATS,OULINE,OUATS,RVNG
 *   Atlanta,New Jersey,10/23/24,120,116,W,L,224,O,Y3
 *
 * Two columns the 4 Core needs are not in it - Site and Line - so Home, Away,
 * Favs and Dogs cannot be built from this yet. What it does give is the
 * straight-up and over/under history, the revenge codes and the scores, over
 * two seasons the odds feed has long since rolled past.
 *
 * The file uses CR line endings and Marc's own franchise names: New Jersey is
 * Brooklyn, Seattle is Oklahoma City.
 */
class ImportNbaLogs extends Command
{
    protected $signature = 'import:nba-logs
        {--file= : Path to the CSV; defaults to the copy in docs/samples}
        {--write : Apply; without it the command only reports}';

    protected $description = "Import Marc's NBA game log into nba_raw_games";

    /**
     * Where his name differs from ours. The rest match teams.team_name for
     * league 3 exactly.
     *
     * Los Angeles is two franchises under one name in our teams table, so the
     * Clippers and the Lakers are pinned by id rather than matched.
     */
    private const RENAMES = [
        'New Jersey' => 'Brooklyn',
        'Seattle' => 'Oklahoma City',
    ];

    private const PINNED = [
        'LA Clippers' => 339,
        'LA Lakers' => 337,
    ];

    /** Columns a re-import can legitimately change. */
    private const DATA_COLUMNS = [
        'foe_team_id', 'team_score', 'foe_score', 'su', 'ats', 'ou_line', 'ou_ats', 'rvng', 'played',
    ];

    public function handle(): int
    {
        $file = $this->option('file') ?: base_path('docs/samples/nba/NBA_logs_2024.csv');
        $write = (bool) $this->option('write');

        if (! is_file($file)) {
            $this->error("No log file at {$file}. Pass --file=/path/to.csv");

            return self::FAILURE;
        }

        $names = $this->teamIds();
        $rows = [];
        $unknown = [];
        $undated = 0;

        foreach ($this->lines($file) as $c) {
            if (count($c) < 10) {
                continue;
            }

            [$team, $foe, $date, $ts, $fs, $su, $ats, $ouLine, $ouAts, $rvng] = $c;

            $teamId = $this->resolve($team, $names);
            if (! $teamId) {
                $unknown[$team] = true;

                continue;
            }

            try {
                $when = Carbon::createFromFormat('m/d/y', trim($date))->startOfDay();
            } catch (\Throwable $e) {
                $undated++;

                continue;
            }

            $su = strtoupper(trim($su));
            $played = $su !== '' && $su !== 'Z';

            $rows[] = [
                'team_id' => $teamId,
                // An October-to-June season belongs to the year it opened in,
                // the same rule store:upcoming_events uses.
                'season' => (string) ($when->month >= 8 ? $when->year : $when->year - 1),
                'game_date' => $when->toDateString(),
                'foe_name' => trim($foe),
                'foe_team_id' => $this->resolve($foe, $names),
                'team_score' => $played ? (int) $ts : 0,
                'foe_score' => $played ? (int) $fs : 0,
                'su' => $su,
                'ats' => strtoupper(trim($ats)) ?: null,
                'ou_line' => is_numeric(trim($ouLine)) ? (float) trim($ouLine) : null,
                'ou_ats' => strtoupper(trim($ouAts)) ?: null,
                'rvng' => strtoupper(trim($rvng)) ?: null,
                'played' => $played,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        if ($unknown) {
            $this->error('Unrecognised team names: '.implode(', ', array_keys($unknown)));

            return self::FAILURE;
        }

        $seasons = collect($rows)->countBy('season')->sortKeys();
        $this->line(sprintf('  %d rows · %d graded · %d still to play%s',
            count($rows),
            collect($rows)->where('played', true)->count(),
            collect($rows)->where('played', false)->count(),
            $undated ? sprintf(' · %d unparsable dates skipped', $undated) : ''));
        $this->line('  seasons: '.$seasons->map(fn ($n, $s) => "{$s} ({$n})")->implode(' · '));

        if (! $write) {
            $this->comment('  Dry run - re-run with --write to apply.');

            return self::SUCCESS;
        }

        foreach (array_chunk($rows, 500) as $chunk) {
            DB::table('nba_raw_games')->upsert(
                $chunk,
                ['team_id', 'game_date', 'foe_name'],
                // Re-importing the same file must not touch a single row.
                UpsertTouch::updateList(self::DATA_COLUMNS)
            );
        }

        $this->info(sprintf('  nba_raw_games now holds %d rows', DB::table('nba_raw_games')->count()));

        return self::SUCCESS;
    }

    /** @return array<string,int> normalised name => teams.team_id */
    private function teamIds(): array
    {
        $out = [];

        foreach (DB::table('teams')->where('league_id', 3)->get(['team_id', 'team_name']) as $t) {
            $out[$this->norm($t->team_name)] = (int) $t->team_id;
        }

        return $out;
    }

    /** @param  array<string,int>  $names */
    private function resolve(string $raw, array $names): ?int
    {
        $raw = trim($raw);

        if (isset(self::PINNED[$raw])) {
            return self::PINNED[$raw];
        }

        $key = $this->norm(self::RENAMES[$raw] ?? $raw);

        return $names[$key] ?? null;
    }

    private function norm(string $s): string
    {
        return preg_replace('/[^a-z0-9]/', '', strtolower($s)) ?? $s;
    }

    /**
     * The export is CR-terminated and carries a BOM, so neither fgetcsv on the
     * raw handle nor a plain explode on "\n" reads it.
     *
     * @return \Generator<int,array<int,string>>
     */
    private function lines(string $file): \Generator
    {
        $raw = preg_replace('/^\xEF\xBB\xBF/', '', (string) file_get_contents($file));

        foreach (preg_split('/\r\n|\r|\n/', $raw) as $i => $line) {
            if ($i === 0 || trim($line) === '') {
                continue;   // header, blanks
            }

            yield str_getcsv($line);
        }
    }
}
