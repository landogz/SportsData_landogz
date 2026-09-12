<?php

namespace App\Services\NflTouchdown;

use Illuminate\Support\Facades\DB;

/**
 * NFL Touchdown overtime situational tallies (public schedule OT grids).
 * Stored in nfl4s (team_id=0, game=ot_tallies_{year}).
 */
class NflOtTalliesService
{
    public const SITUATIONS = [
        'aft_ot_su' => 'AFT OT SU',
        'aft_ot_ats' => 'AFT OT ATS',
        'aft_ot_ou' => 'AFT OT O/U',
        'aft_ot_vs_div' => 'AFT OT VS DIV',
        'off_ot_win' => 'OFF OT WIN',
        'off_ot_dog_win' => 'OFF OT DOG WIN',
        'off_ot_loss' => 'OFF OT LOSS',
        'off_ot_fav_loss' => 'OFF OT FAV LOSS',
    ];

    public static function defaultYear(): int
    {
        return (int) date('Y');
    }

    /** @return list<list<array{key:string,label:string}>> */
    public function teamGroups(): array
    {
        return [
            [
                ['key' => 'arizona', 'label' => 'Arizona'],
                ['key' => 'atlanta', 'label' => 'Atlanta'],
                ['key' => 'baltimore', 'label' => 'Baltimore'],
                ['key' => 'buffalo', 'label' => 'Buffalo'],
                ['key' => 'carolina', 'label' => 'Carolina'],
                ['key' => 'chicago', 'label' => 'Chicago'],
                ['key' => 'cincinnati', 'label' => 'Cincinnati'],
                ['key' => 'cleveland', 'label' => 'Cleveland'],
            ],
            [
                ['key' => 'dallas', 'label' => 'Dallas'],
                ['key' => 'denver', 'label' => 'Denver'],
                ['key' => 'detroit', 'label' => 'Detroit'],
                ['key' => 'green_bay', 'label' => 'Green Bay'],
                ['key' => 'houston', 'label' => 'Houston'],
                ['key' => 'indianapolis', 'label' => 'Indianapolis'],
                ['key' => 'jacksonville', 'label' => 'Jacksonville'],
                ['key' => 'kansas_city', 'label' => 'Kansas City'],
            ],
            [
                ['key' => 'las_vegas', 'label' => 'Las Vegas'],
                ['key' => 'la_chargers', 'label' => 'LA Chargers'],
                ['key' => 'la_rams', 'label' => 'LA Rams'],
                ['key' => 'miami', 'label' => 'Miami'],
                ['key' => 'minnesota', 'label' => 'Minnesota'],
                ['key' => 'new_england', 'label' => 'New England'],
                ['key' => 'new_orleans', 'label' => 'New Orleans'],
                ['key' => 'ny_giants', 'label' => 'NY Giants'],
            ],
            [
                ['key' => 'ny_jets', 'label' => 'NY Jets'],
                ['key' => 'philadelphia', 'label' => 'Philadelphia'],
                ['key' => 'pittsburgh', 'label' => 'Pittsburgh'],
                ['key' => 'san_francisco', 'label' => "San Frans’co"],
                ['key' => 'seattle', 'label' => 'Seattle'],
                ['key' => 'tampa_bay', 'label' => 'Tampa Bay'],
                ['key' => 'tennessee', 'label' => 'Tennessee'],
                ['key' => 'washington', 'label' => 'Washington'],
            ],
        ];
    }

    public function gameKey(int $year): string
    {
        return 'ot_tallies_' . $year;
    }

    /**
     * @return array{year:int,situations:array<string,string>,groups:list<list<array{key:string,label:string}>>,records:array<string,array<string,string>>}
     */
    public function load(?int $year = null): array
    {
        $year = $year ?? self::defaultYear();
        if ($year < 2000 || $year > 2100) {
            $year = self::defaultYear();
        }
        $records = $this->emptyRecords();
        $row = DB::table('nfl4s')
            ->where('team_id', 0)
            ->where('game', $this->gameKey($year))
            ->first();

        $payload = null;
        if ($row) {
            // Prefer Gdata (longtext) — favs is varchar(1000) and truncates the full grid.
            if (! empty($row->Gdata)) {
                $payload = json_decode((string) $row->Gdata, true);
            } elseif (! empty($row->favs)) {
                $payload = json_decode((string) $row->favs, true);
            }
        }

        if (is_array($payload)) {
            foreach ($records as $sit => $teams) {
                if (! isset($payload[$sit]) || ! is_array($payload[$sit])) {
                    continue;
                }
                foreach ($teams as $teamKey => $_) {
                    $val = trim((string) ($payload[$sit][$teamKey] ?? ''));
                    $records[$sit][$teamKey] = $val !== '' ? $val : '—';
                }
            }
        }

        return [
            'year' => $year,
            'situations' => self::SITUATIONS,
            'groups' => $this->teamGroups(),
            'records' => $records,
        ];
    }

    /**
     * @param  array<string, array<string, string>>  $input
     */
    public function save(int $year, array $input): array
    {
        $clean = $this->emptyRecords();
        foreach ($clean as $sit => $teams) {
            foreach ($teams as $teamKey => $_) {
                $raw = $input[$sit][$teamKey] ?? '';
                $val = trim((string) $raw);
                if ($val === '' || $val === '—' || $val === '-') {
                    $clean[$sit][$teamKey] = '';
                } else {
                    $clean[$sit][$teamKey] = $val;
                }
            }
        }

        $json = json_encode($clean);
        $game = $this->gameKey($year);
        $exists = DB::table('nfl4s')
            ->where('team_id', 0)
            ->where('game', $game)
            ->exists();

        if ($exists) {
            DB::table('nfl4s')
                ->where('team_id', 0)
                ->where('game', $game)
                ->update([
                    'Gdata' => $json,
                    'favs' => null,
                    'updated_at' => now(),
                ]);
        } else {
            DB::table('nfl4s')->insert([
                'team_id' => 0,
                'game' => $game,
                'Gdata' => $json,
                'favs' => null,
                'Active' => 'no',
                'line' => null,
                'home' => null,
                'away' => null,
                'day' => null,
                'dogs' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return $this->load($year);
    }

    /**
     * @return list<int>
     */
    public function listYears(): array
    {
        $games = DB::table('nfl4s')
            ->where('team_id', 0)
            ->where('game', 'like', 'ot_tallies_%')
            ->pluck('game')
            ->all();

        $years = [];
        foreach ($games as $game) {
            if (preg_match('/^ot_tallies_(\d{4})$/', (string) $game, $m)) {
                $years[] = (int) $m[1];
            }
        }
        foreach ([self::defaultYear() - 1, self::defaultYear()] as $seed) {
            if (! in_array($seed, $years, true)) {
                $years[] = $seed;
            }
        }
        sort($years);

        return array_values(array_unique($years));
    }

    /**
     * @return array{year:int,situations:array<string,string>,groups:list<list<array{key:string,label:string}>>,records:array<string,array<string,string>>}
     */
    public function ensureYear(int $year): array
    {
        if ($year < 2000 || $year > 2100) {
            $year = self::defaultYear();
        }
        $exists = DB::table('nfl4s')
            ->where('team_id', 0)
            ->where('game', $this->gameKey($year))
            ->exists();
        if (! $exists) {
            $this->save($year, []);
        }

        return $this->load($year);
    }

    /**
     * @return array<string, array<string, string>>
     */
    private function emptyRecords(): array
    {
        $out = [];
        foreach (array_keys(self::SITUATIONS) as $sit) {
            $out[$sit] = [];
            foreach ($this->teamGroups() as $group) {
                foreach ($group as $team) {
                    $out[$sit][$team['key']] = '—';
                }
            }
        }

        return $out;
    }
}
