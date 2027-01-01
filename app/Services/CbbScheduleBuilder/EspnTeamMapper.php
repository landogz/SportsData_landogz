<?php

namespace App\Services\CbbScheduleBuilder;

/**
 * Map ESPN location/display names → CB_Teams edit names.
 */
class EspnTeamMapper
{
    /** @var array<string, string> */
    private array $aliases = [
        'BYU' => 'BYU', 'BRIGHAM YOUNG' => 'BYU',
        'UCONN' => 'CONNECTICUT', 'CONNECTICUT' => 'CONNECTICUT',
        'USC' => 'USC', 'SOUTHERN CALIFORNIA' => 'USC', 'SOUTHERN CAL' => 'USC',
        'UNLV' => 'UNLV', 'NEVADA LAS VEGAS' => 'UNLV',
        'SAINT JOHNS' => 'ST JOHNS', 'ST JOHNS' => 'ST JOHNS', "ST. JOHN'S" => 'ST JOHNS',
        'CENTRAL FLORIDA' => 'C FLORIDA', 'UCF' => 'C FLORIDA',
        'CENTRAL MICHIGAN' => 'C MICHIGAN',
        'MIAMI' => 'MIAMI FL', 'MIAMI FL' => 'MIAMI FL', 'MIAMI FLORIDA' => 'MIAMI FL',
        'MIAMI OH' => 'MIAMI OH', 'MIAMI OHIO' => 'MIAMI OH', 'MIAMI (OH)' => 'MIAMI OH',
        'NC STATE' => 'NC STATE', 'NORTH CAROLINA STATE' => 'NC STATE',
        'NORTH CAROLINA' => 'N CAROLINA', 'N CAROLINA' => 'N CAROLINA',
        'OLE MISS' => 'MISSISSIPPI', 'MISSISSIPPI' => 'MISSISSIPPI',
        'MISSISSIPPI STATE' => 'MISSISSIPPI ST', 'MISSISSIPPI ST' => 'MISSISSIPPI ST',
        'LSU' => 'LSU', 'LOUISIANA STATE' => 'LSU',
        'TEXAS AM' => 'TEXAS A&M', 'TEXAS A&M' => 'TEXAS A&M',
        'TEXAS CHRISTIAN' => 'TCU', 'TCU' => 'TCU',
        'SMU' => 'SMU', 'SOUTHERN METHODIST' => 'SMU',
        'VCU' => 'VCU', 'VIRGINIA COMMONWEALTH' => 'VCU',
        'SAINT MARYS' => 'ST MARYS CAL', 'ST MARYS CA' => 'ST MARYS CAL', "SAINT MARY'S" => 'ST MARYS CAL', 'ST MARYS' => 'ST MARYS CAL',
        'UNC WILMINGTON' => 'NC WILMINGTON', 'NORTH CAROLINA WILMINGTON' => 'NC WILMINGTON',
        'KENNESAW STATE' => 'KENNESAW',
        'LOUISIANA TECH' => 'LA TECH',
        'NORTH CAROLINA A&T' => 'NC A&T', 'NC A&T' => 'NC A&T',
        'UC SANTA BARBARA' => 'UCSB',
        'UT ARLINGTON' => 'TEXAS ARLINGTON',
        'UTEP' => 'TEXAS EL PASO',
        'SEATTLE U' => 'SEATTLE', 'SEATTLE UNIVERSITY' => 'SEATTLE',
        'SAINT JOSEPHS' => 'ST JOSEPHS', 'ST JOSEPHS' => 'ST JOSEPHS',
        'SAINT BONAVENTURE' => 'ST BONAVENTURE', 'ST BONAVENTURE' => 'ST BONAVENTURE',
        'MIDDLE TENNESSEE' => 'MID TENN ST', 'MIDDLE TENNESSEE STATE' => 'MID TENN ST',
        'FLORIDA ATLANTIC' => 'FLORIDA ATLANTIC', 'FAU' => 'FLORIDA ATLANTIC',
        'FLORIDA INTERNATIONAL' => 'FLORIDA INTL', 'FIU' => 'FLORIDA INTL',
        'UTSA' => 'TEXAS SAN ANTONIO', 'TEXAS SAN ANTONIO' => 'TEXAS SAN ANTONIO',
        'CAL STATE FULLERTON' => 'FULLERTON ST', 'CSU FULLERTON' => 'FULLERTON ST',
        'CAL POLY' => 'CAL POLY SLO', 'CAL POLY SLO' => 'CAL POLY SLO',
        'UC SAN DIEGO' => 'CAL SAN DIEGO', 'UC IRVINE' => 'CAL IRVINE',
        'UC DAVIS' => 'CAL DAVIS', 'UC RIVERSIDE' => 'CAL RIVERSIDE',
        'CAL STATE BAKERSFIELD' => 'CAL BAKERSFIELD',
        'CALIFORNIA BAPTIST' => 'CAL BAPTIST', 'CAL BAPTIST' => 'CAL BAPTIST',
        'LONG BEACH STATE' => 'LONG BEACH ST',
        'DETROIT MERCY' => 'DETROIT',
        'GREEN BAY' => 'WISCONSIN GB', 'WISCONSIN GREEN BAY' => 'WISCONSIN GB',
        'MILWAUKEE' => 'WISCONSIN MILW', 'WISCONSIN MILWAUKEE' => 'WISCONSIN MILW',
        'COLLEGE OF CHARLESTON' => 'CHARLESTON COLL', 'CHARLESTON' => 'CHARLESTON COLL',
        'LITTLE ROCK' => 'ARKANSAS LR', 'ARKANSAS LITTLE ROCK' => 'ARKANSAS LR',
        'PENN' => 'PENN', 'PENNSYLVANIA' => 'PENN', 'U PENN' => 'PENN',
        'UMASS' => 'MASSACHUSETTS', 'MASSACHUSETTS' => 'MASSACHUSETTS',
        'JAMES MADISON' => 'J MADISON',
        'APP STATE' => 'APPALACHIAN ST', 'APPALACHIAN STATE' => 'APPALACHIAN ST',
        'GEORGIA SOUTHERN' => 'GEO SOUTHERN', 'GA SOUTHERN' => 'GEO SOUTHERN',
        'SOUTHERN MISS' => 'S MISSISSIPPI', 'SOUTHERN MISSISSIPPI' => 'S MISSISSIPPI',
        'SOUTH FLORIDA' => 'S FLORIDA',
        'NORTH TEXAS' => 'N TEXAS', 'NORTHERN ILLINOIS' => 'N ILLINOIS',
        'EASTERN MICHIGAN' => 'E MICHIGAN', 'WESTERN MICHIGAN' => 'W MICHIGAN',
        'WESTERN KENTUCKY' => 'W KENTUCKY', 'EASTERN KENTUCKY' => 'E KENTUCKY',
        'SAM HOUSTON' => 'SAM HOUSTON ST', 'SAM HOUSTON STATE' => 'SAM HOUSTON ST',
        'UL MONROE' => 'LA MONROE', 'LOUISIANA MONROE' => 'LA MONROE',
        'LOUISIANA' => 'LA LAFAYETTE', 'LOUISIANA LAFAYETTE' => 'LA LAFAYETTE', 'UL LAFAYETTE' => 'LA LAFAYETTE',
        'KENT STATE' => 'KENT ST', 'BALL STATE' => 'BALL ST',
        'OHIO' => 'OHIO', 'OHIO UNIVERSITY' => 'OHIO',
        'PURDUE FORT WAYNE' => 'IUPU-FT WAYNE', 'IPFW' => 'IUPU-FT WAYNE',
        'IU INDIANAPOLIS' => 'IUPUI',
        'GEORGE MASON' => 'G MASON', 'GEORGE WASHINGTON' => 'G WASHINGTON',
        'SAINT LOUIS' => 'ST LOUIS', 'ST LOUIS' => 'ST LOUIS',
        'LOYOLA CHICAGO' => 'LOYOLA CHI', 'LOYOLA MARYMOUNT' => 'LOYOLA CAL',
        'NORTHERN IOWA' => 'N IOWA',
        'ILLINOIS CHICAGO' => 'ILLINOIS CHI', 'UIC' => 'ILLINOIS CHI',
        'ILLINOIS STATE' => 'ILLINOIS ST', 'INDIANA STATE' => 'INDIANA ST',
        'MISSOURI STATE' => 'MISSOURI ST', 'SOUTHERN ILLINOIS' => 'S ILLINOIS',
        'WEBER STATE' => 'WEBER ST', 'MONTANA STATE' => 'MONTANA ST',
        'NORTH DAKOTA STATE' => 'N DAKOTA ST', 'SOUTH DAKOTA STATE' => 'S DAKOTA ST',
        'SOUTH DAKOTA' => 'S DAKOTA', 'NORTH DAKOTA' => 'N DAKOTA',
        'OMAHA' => 'NEBRASKA OMAHA', 'NEBRASKA OMAHA' => 'NEBRASKA OMAHA',
        'KANSAS CITY' => 'UMKC',
        'WESTERN ILLINOIS' => 'W ILLINOIS',
        'BOSTON COLLEGE' => 'BOSTON COLLEGE',
        'WEST VIRGINIA' => 'W VIRGINIA',
        'EAST TENNESSEE STATE' => 'E TENN ST',
        'TENNESSEE' => 'TENNESSEE',
        'VIRGINIA TECH' => 'VIRGINIA TECH',
        'GEORGIA TECH' => 'GEORGIA TECH',
        'COLORADO STATE' => 'COLORADO ST',
        'FRESNO STATE' => 'FRESNO ST',
        'SAN DIEGO STATE' => 'SAN DIEGO ST',
        'BOISE STATE' => 'BOISE ST',
        'OREGON STATE' => 'OREGON ST',
        'WASHINGTON STATE' => 'WASHINGTON ST',
        'OKLAHOMA STATE' => 'OKLAHOMA ST',
        'KANSAS STATE' => 'KANSAS ST',
        'IOWA STATE' => 'IOWA ST',
        'MICHIGAN STATE' => 'MICHIGAN ST',
        'OHIO STATE' => 'OHIO ST',
        'PENN STATE' => 'PENN ST',
        'FLORIDA STATE' => 'FLORIDA ST',
        'ARIZONA STATE' => 'ARIZONA ST',
        'TEXAS STATE' => 'TEXAS ST',
        'UTAH STATE' => 'UTAH ST',
        'NEW MEXICO STATE' => 'NEW MEXICO ST',
    ];

    /**
     * @param  array<string, string>  $teams  edit Team => Conf
     * @return array{name: string, edit: bool}
     */
    public function map(string $raw, array $teams): array
    {
        $n = $this->norm($raw);
        if ($n === '') {
            return ['name' => 'ZUNKNOWN', 'edit' => false];
        }

        if (isset($this->aliases[$n])) {
            $n = $this->aliases[$n];
        }

        $list = $this->listNames();
        if (isset($teams[$n])) {
            return ['name' => $list[strtoupper($n)] ?? $n, 'edit' => true];
        }

        // Fuzzy: strip punctuation and retry
        foreach ($teams as $team => $_) {
            if ($this->normKey($team) === $this->normKey($n)) {
                return ['name' => $list[strtoupper((string) $team)] ?? $team, 'edit' => true];
            }
        }

        // Same school spelled differently (MURRAY STATE = MURRAY ST). Never substring:
        // WEST FLORIDA must not become FLORIDA.
        $kn = ScheduleRowHelper::teamMatchKey($n);
        foreach ($teams as $team => $_) {
            if ($kn !== '' && ScheduleRowHelper::teamMatchKey((string) $team) === $kn) {
                return ['name' => $list[strtoupper((string) $team)] ?? $team, 'edit' => true];
            }
        }

        $z = 'Z'.$n;
        $zAliases = (array) config('cbb_schedule_builder.format_35_names', []);
        if (isset($zAliases[$z])) {
            return ['name' => (string) $zAliases[$z], 'edit' => false];
        }
        if (isset($list[$z])) {
            return ['name' => $list[$z], 'edit' => false];
        }
        $kz = ScheduleRowHelper::teamMatchKey($z);
        foreach ($this->zKeys() as $zk => $zName) {
            if ($kz !== '' && $zk === $kz) {
                return ['name' => $zName, 'edit' => false];
            }
        }

        return ['name' => $z, 'edit' => false];
    }

    /** @var array<string, string>|null */
    private ?array $zKeys = null;

    /** @return array<string, string> UPPER name => 4D list spelling */
    private function listNames(): array
    {
        return ScheduleRowHelper::listNames();
    }

    /** @return array<string, string> match key => 4D Z spelling */
    private function zKeys(): array
    {
        if ($this->zKeys !== null) {
            return $this->zKeys;
        }
        $this->zKeys = [];
        $z = [];
        foreach ($this->listNames() as $upper => $name) {
            if (str_starts_with($upper, 'Z')) {
                $z[] = $name;
            }
        }
        foreach ($z as $name) {
            $k = ScheduleRowHelper::teamMatchKey($name);
            if (! isset($this->zKeys[$k])) {
                $this->zKeys[$k] = $name;
            }
        }

        return $this->zKeys;
    }

    /** Alias-resolved, abbreviation-aware whole-name key for comparing two team names. */
    public function matchKey(string $raw): string
    {
        $n = $this->norm($raw);
        $n = $this->aliases[$n] ?? $n;

        return ScheduleRowHelper::teamMatchKey($n);
    }

    private function norm(string $s): string
    {
        $s = strtoupper(trim(\Illuminate\Support\Str::ascii($s)));
        $s = str_replace(["'", '.', ','], '', $s);
        $s = preg_replace('/\s+/', ' ', $s) ?? $s;

        return $s;
    }

    private function normKey(string $s): string
    {
        return preg_replace('/[^A-Z0-9]/', '', strtoupper($s)) ?? '';
    }
}
