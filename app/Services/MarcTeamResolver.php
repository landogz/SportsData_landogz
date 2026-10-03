<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/**
 * Resolves the team names in Marc's CFB export to team_ids.
 *
 * His CFB file abbreviates differently from both our card names and the teams
 * table, and mixes FBS with FCS opponents (prefixed "Z"). Rather than a 239-row
 * hand-written table, most names fall out of two rules:
 *
 *   - a directional initial can be either form, so "N ILLINOIS" is tried as
 *     NORTH ILLINOIS and NORTHERN ILLINOIS;
 *   - "ST" can be State or the literal "St", because the teams table
 *     abbreviates some and spells out others.
 *
 * Those two cover 229 of 239. The rest are genuine irregulars and are listed
 * in ALIASES.
 */
class MarcTeamResolver
{
    /** Names no rule can reach; the value is looked up in the teams table. */
    private const ALIASES = [
        'TEXAS EL PASO' => 'UTEP',
        'MIAMI OH' => 'MIAMI OHIO',
        'J MADISON' => 'JAMES MADISON',
        'GEO SOUTHERN' => 'GEORGIA SOUTHERN',
        'LA MONROE' => 'LOUISIANA MONROE',
        'LA TECH' => 'LOUISIANA TECH',
        'FLORIDA ATL' => 'FLORIDA ATLANTIC',
        'MID TENNESSEE ST' => 'MIDDLE TENN ST',
        'ZCITADEL' => 'THE CITADEL',
        'ZARKANSAS PB' => 'ARK PINE BLUFF',
        'ZCAL DAVIS' => 'UC DAVIS',
    ];

    /** Irregulars resolved straight to an id, where no name spelling matches. */
    private const DIRECT_IDS = [
        'LA LAFAYETTE' => 145,        // UL Lafayette
        'S MISSISSIPPI' => 73,        // Southern Miss
        'ZALBANY ST' => 211,          // Albany
        'TEXAS SAN ANTONIO' => 6183,  // as used by ImportCfbClaudeSchedule
        'NC A&T' => 208,              // N. Carolina A & T
        'ZSE LOUSIANA' => 628,        // note: misspelt in the source file
        'ZSE LOUISIANA' => 628,
        'ZTOWSON ST' => 233,
        'ZMERCYHURST' => 34221,
        'ZGRAMBLING ST' => 263,
        'ZC CONNECTICUT ST' => 212,   // Central Conn.
        'ZE TEXAS A&M' => 29650,      // Texas A&M Commerce, renamed East Texas A&M
        // The teams table abbreviates these, so the spelling rules miss them:
        // "Ga Tech", "Miami Fla", "Western Ky".
        'GEORGIA TECH' => 37,
        'MIAMI FLA' => 65,
        'W KENTUCKY' => 175,
    ];

    /** @var array<string,int>|null */
    private static ?array $index = null;

    public static function resolve(string $name): ?int
    {
        $upper = strtoupper(trim($name));

        if (isset(self::DIRECT_IDS[$upper])) {
            return self::DIRECT_IDS[$upper];
        }

        $source = self::ALIASES[$upper] ?? $name;

        foreach (self::candidates($source) as $candidate) {
            $id = self::index()[self::key($candidate)] ?? null;
            if ($id !== null) {
                return $id;
            }
        }

        return null;
    }

    /** @return array<string,int> */
    private static function index(): array
    {
        if (self::$index !== null) {
            return self::$index;
        }

        $index = [];
        // This resolver only ever maps Marc's CFB export, so CFB (league 2)
        // must win a name shared across sports — otherwise crossover cities
        // (Washington, Tennessee, Houston) resolve to the lower NFL team_id
        // and those games land on the wrong team. Order league 2 first so it
        // claims the key; FCS/other-league names with no CFB twin still index.
        foreach (DB::table('teams')->select('team_id', 'team_name')
            ->orderByRaw('(league_id = 2) DESC')
            ->get() as $team) {
            // The table holds rows with a null name.
            $norm = self::normalise((string) ($team->team_name ?? ''));
            $id = (int) $team->team_id;
            // First id wins: the table holds duplicates across sports, and the
            // league-2-first ordering means a CFB team claims the key.
            self::put($index, self::key($norm), $id);
            // The teams table suffixes some CFB names with " U" (Tennessee U,
            // Pittsburgh U) while Marc's file uses the bare city; index that
            // form too so "Tennessee" reaches CFB (110) and not NFL (27).
            $bare = preg_replace('/\s+U$/', '', $norm);
            if ($bare !== $norm) {
                self::put($index, self::key($bare), $id);
            }
        }

        return self::$index = $index;
    }

    /**
     * Register a name key the first time it is seen (first id wins).
     *
     * @param  array<string,int>  $index
     */
    private static function put(array &$index, string $key, int $id): void
    {
        if ($key !== '' && ! isset($index[$key])) {
            $index[$key] = $id;
        }
    }

    private static function normalise(string $s): string
    {
        $s = strtoupper(trim($s));
        $s = preg_replace('/^Z(?=[A-Z])/', '', $s);   // the non-FBS marker
        $s = str_replace(['-', '.', ' & ', '&', "'"], [' ', ' ', ' AND ', ' AND ', ''], $s);

        return preg_replace('/\s+/', ' ', $s);
    }

    private static function key(string $s): string
    {
        return preg_replace('/[^A-Z0-9]/', '', strtoupper($s));
    }

    /** @return list<string> */
    private static function candidates(string $name): array
    {
        $forms = [
            'ST' => ['STATE', 'ST'],
            'COLL' => ['COLLEGE'],
            'INTL' => ['INTERNATIONAL'],
            'MISS' => ['MISSISSIPPI'],
            'FLA' => ['FLORIDA'],
            'TENN' => ['TENNESSEE', 'TENN'],
            'STHRN' => ['SOUTHERN'],
            'PB' => ['PINEBLUFF'],
            'N' => ['NORTH', 'NORTHERN', 'N'],
            'S' => ['SOUTH', 'SOUTHERN', 'S'],
            'E' => ['EAST', 'EASTERN', 'E'],
            'W' => ['WEST', 'WESTERN', 'W'],
            'C' => ['CENTRAL', 'C'],
            'SE' => ['SOUTHEASTERN', 'SOUTHEAST', 'SE'],
            'NC' => ['NORTHCAROLINA', 'NC'],
            'LA' => ['LOUISIANA', 'LA'],
            'CAL' => ['CALIFORNIA', 'CAL', 'UC'],
            'U' => ['', 'U'],
        ];

        $out = [''];
        foreach (preg_split('/\s+/', self::normalise($name)) as $word) {
            $options = $forms[$word] ?? [$word];
            $next = [];
            foreach ($out as $prefix) {
                foreach ($options as $option) {
                    $next[] = $prefix.$option;
                }
            }
            // Cap the fan-out; names with several directionals would explode.
            $out = array_slice(array_unique($next), 0, 64);
        }

        return $out;
    }
}
