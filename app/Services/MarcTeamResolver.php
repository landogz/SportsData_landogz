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
        foreach (DB::table('teams')->select('team_id', 'team_name')->get() as $team) {
            // The table holds rows with a null name.
            $k = self::key(self::normalise((string) ($team->team_name ?? '')));
            // First id wins: the table holds duplicates across sports.
            if ($k !== '' && ! isset($index[$k])) {
                $index[$k] = (int) $team->team_id;
            }
        }

        return self::$index = $index;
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
