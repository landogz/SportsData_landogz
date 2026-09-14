<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Imports a 4 Core situational trend export into four_core_trends.
 *
 * Format notes (see OhioSt4Core23a.txt):
 *  - The file has NO line terminators. Every record's last column (the result
 *    string) runs straight into the next record's date: "...|W|L9/5/26<TAB>OHIO ST".
 *  - Records are therefore located by anchoring on the Type column (SU / ATS /
 *    OUATS), which sits at a fixed offset from the team and the trailing
 *    fields, rather than by splitting on tabs or newlines.
 *  - A record whose split has no upcoming game leaves the date column empty.
 */
class ImportFourCoreTrends extends Command
{
    protected $signature = 'import:four-core
                            {file : Path to the export (.txt)}
                            {--league=2 : League id for team resolution (1 = NFL, 2 = CFB)}
                            {--dry-run : Parse and report without writing}';

    protected $description = 'Import a 4 Core situational trends export into four_core_trends';

    /** Field offsets relative to the Type column. */
    private const TYPES = ['SU', 'ATS', 'OUATS'];

    private const COLUMNS = [
        'team_name', 'trend', 'mrt2', 'mrt3', 'mrt4', 'ty', 'type', 'criteria',
        'next_game_line', 'avg_line', 'avg_ld', 'this_year', 'overall',
        'overall_pct', 'result_string',
    ];

    public function handle(): int
    {
        $path = $this->argument('file');

        if (! is_file($path)) {
            $this->error("File not found: {$path}");

            return 1;
        }

        $raw = file_get_contents($path);
        $tokens = explode("\t", $raw);
        $records = $this->parse($tokens);

        if (empty($records)) {
            $this->error('No records parsed — is this a 4 Core export?');

            return 1;
        }

        $league = (int) $this->option('league');

        // Resolve team ids by name once.
        $names = array_unique(array_column($records, 'team_name'));
        $teamIds = DB::table('teams')->where('league_id', $league)
            ->get(['team_id', 'team_name'])
            ->mapWithKeys(fn ($t) => [$this->normalizeName($t->team_name) => (int) $t->team_id])
            ->all();

        $rows = [];
        $unresolved = [];

        foreach ($records as $r) {
            $key = $this->normalizeName($r['team_name']);
            $teamId = $teamIds[$key] ?? null;
            // The NFL export uses four-letter codes (ARIZ, GBAY, KCTY, SLOU...)
            // that never match the full teams-table names, so fall back to a
            // direct code -> id map for league 1. Scoped to NFL so it cannot
            // clash with a CFB spelling.
            if ($teamId === null && $league === 1) {
                $teamId = self::NFL_ABBR[strtoupper(trim((string) $r['team_name']))] ?? null;
            }
            if ($teamId === null && ! in_array($r['team_name'], $unresolved, true)) {
                $unresolved[] = $r['team_name'];
            }

            [$w, $l] = $this->splitRecord($r['overall']);

            $rows[] = [
                'team_name' => $r['team_name'],
                'team_id' => $teamId,
                'league' => $league,
                'type' => $r['type'],
                'criteria' => $r['criteria'],
                'next_game_date' => $this->parseDate($r['next_game_date'] ?? null),
                'trend' => $this->clean($r['trend']),
                'mrt2' => $this->clean($r['mrt2']),
                'mrt3' => $this->clean($r['mrt3']),
                'mrt4' => $this->clean($r['mrt4']),
                'ty' => $this->clean($r['ty']),
                'next_game_line' => $this->clean($r['next_game_line']),
                'avg_line' => $this->clean($r['avg_line']),
                'avg_ld' => $this->clean($r['avg_ld']),
                'this_year' => $this->clean($r['this_year']),
                'overall_w' => $w,
                'overall_l' => $l,
                'overall_pct' => $this->clean($r['overall_pct']),
                'result_string' => $this->clean($r['result_string']),
                'source_file' => basename($path),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        $this->info('Parsed '.count($rows).' records for '.count($names).' team(s).');

        if ($unresolved) {
            $this->warn('  Unresolved team names: '.implode(', ', $unresolved));
        }

        if ($this->option('dry-run')) {
            foreach (array_slice($rows, 0, 8) as $row) {
                $this->line(sprintf('  %-6s %-20s overall %s-%s (%s)  next %s',
                    $row['type'], $row['criteria'], $row['overall_w'] ?? '-',
                    $row['overall_l'] ?? '-', $row['overall_pct'] ?: '-',
                    $row['next_game_date'] ?: '-'));
            }
            $this->info('Dry run — nothing written.');

            return 0;
        }

        foreach (array_chunk($rows, 200) as $chunk) {
            DB::table('four_core_trends')->upsert(
                $chunk,
                ['team_name', 'type', 'criteria'],
                ['team_id', 'league', 'next_game_date', 'trend', 'mrt2', 'mrt3', 'mrt4',
                    'ty', 'next_game_line', 'avg_line', 'avg_ld', 'this_year',
                    'overall_w', 'overall_l', 'overall_pct', 'result_string',
                    'source_file', 'updated_at']
            );
        }

        $this->info('✅ Imported '.count($rows).' rows into four_core_trends.');

        return 0;
    }

    /**
     * Walk the token stream, anchoring each record on its Type column.
     *
     * @param  array<int,string>  $tokens
     * @return array<int,array<string,string|null>>
     */
    private function parse(array $tokens): array
    {
        $records = [];

        foreach ($tokens as $i => $token) {
            if (! in_array(trim($token), self::TYPES, true)) {
                continue;
            }

            // team sits 6 before Type; result string 8 after.
            $start = $i - 6;
            if ($start < 0 || ! isset($tokens[$i + 8])) {
                continue;
            }

            $slice = array_slice($tokens, $start, 15);
            if (count($slice) < 15) {
                continue;
            }

            $record = array_combine(self::COLUMNS, $slice);

            // This record's own date is glued to the end of the preceding
            // token — the previous record's result string, or the header.
            $record['next_game_date'] = null;
            if (preg_match('#(\d{1,2}/\d{1,2}/\d{2})$#', $tokens[$start - 1] ?? '', $m)) {
                $record['next_game_date'] = $m[1];
            }

            // Strip the next record's date off this record's result string.
            // In the original export the two are glued together; in a
            // newline-delimited one they are separated by the line break, so
            // the whitespace has to come off too - a `.*?` never crosses \n
            // and used to leave "W|L\n9/12/26" sitting in the column.
            $record['result_string'] = trim(preg_replace(
                '#\s*\d{1,2}/\d{1,2}/\d{2}\s*$#', '', $record['result_string']
            ));

            $records[] = $record;
        }

        return $records;
    }

    /** "25-14" => [25, 14] */
    private function splitRecord(?string $value): array
    {
        if (preg_match('/(\d+)\s*-\s*(\d+)/', (string) $value, $m)) {
            return [(int) $m[1], (int) $m[2]];
        }

        return [null, null];
    }

    private function parseDate(?string $value): ?string
    {
        $value = trim((string) $value);
        if ($value === '' || ! preg_match('#^(\d{1,2})/(\d{1,2})/(\d{2})$#', $value, $m)) {
            return null;
        }

        return sprintf('20%02d-%02d-%02d', (int) $m[3], (int) $m[1], (int) $m[2]);
    }

    private function clean(?string $value): ?string
    {
        $value = trim(str_replace('"', '', (string) $value));

        return $value === '' ? null : $value;
    }

    /**
     * Export spellings that normalizeName() cannot reach on its own.
     *
     * The 4 Core feed abbreviates compass points and drops the qualifier the
     * teams table keeps ("CINCINNATI" vs "Cincinnati U"), so 35 of the 142
     * CFB teams resolved to no team_id at all. Keys are already normalized.
     */
    /**
     * NFL 4Core export team codes -> teams.team_id (league 1). The export uses
     * four-letter codes the name normaliser cannot reach, so they are mapped
     * straight to ids. SLOU/SFRN/OAKL/SDGO are the franchises' historical homes
     * (Rams, 49ers, Raiders, Chargers) as the export still labels them.
     */
    private const NFL_ABBR = [
        'ARIZ' => 16, 'ATLA' => 11, 'BALT' => 22, 'BUFF' => 20, 'CARO' => 10,
        'CHIC' => 5, 'CINC' => 24, 'CLEV' => 21, 'DALL' => 3, 'DENV' => 32,
        'DETR' => 7, 'GBAY' => 6, 'HOUS' => 26, 'INDY' => 25, 'JACK' => 28,
        'KCTY' => 30, 'MIAM' => 17, 'MINN' => 8, 'NENG' => 18, 'NORL' => 9,
        'NYGN' => 4, 'NYJT' => 19, 'OAKL' => 31, 'PHIL' => 2, 'PITT' => 23,
        'SDGO' => 29, 'SEAT' => 15, 'SFRN' => 13, 'SLOU' => 14, 'TBAY' => 12,
        'TENN' => 27, 'WASH' => 1,
    ];

    private const NAME_ALIASES = [
        'boston coll' => 'boston college',
        'buffalo' => 'buffalo u',
        'c florida' => 'central florida',
        'c michigan' => 'central michigan',
        'cincinnati' => 'cincinnati u',
        'e carolina' => 'east carolina',
        'e michigan' => 'eastern michigan',
        'florida atl' => 'florida atlantic',
        'geo southern' => 'georgia southern',
        'georgia tech' => 'ga tech',
        'j madison' => 'james madison',
        'la lafayette' => 'louisiana',
        'la monroe' => 'ul monroe',
        'la tech' => 'louisiana tech',
        'miami fla' => 'miami florida',
        'miami oh' => 'miami ohio',
        'mid tennessee state' => 'middle tenn state',
        'minnesota' => 'minnesota u',
        'n carolina' => 'north carolina',
        'n dakota state' => 'no dakota state',
        'n illinois' => 'no illinois',
        'n iowa' => 'northern iowa',
        'n texas' => 'north texas',
        'nc a&t' => 'n carolina a & t',
        'ohio u' => 'ohio',
        'pittsburgh' => 'pittsburgh u',
        's alabama' => 'south alabama',
        's florida' => 'south florida',
        's mississippi' => 'southern miss',
        'tennessee' => 'tennessee u',
        'texas el paso' => 'utep',
        'texas san antonio' => 'tex san antonio',
        'troy state' => 'troy',
        'w kentucky' => 'western ky',
        'w virginia' => 'west virginia',
    ];

    private function normalizeName(?string $name): string
    {
        $name = strtolower(trim((string) $name));
        $name = str_replace(['.', "'", '-'], '', $name);
        $name = preg_replace('/\bst\b/', 'state', $name) ?? $name;

        $name = preg_replace('/\s+/', ' ', $name) ?? $name;

        return self::NAME_ALIASES[$name] ?? $name;
    }
}
