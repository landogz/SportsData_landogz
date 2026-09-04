<?php

namespace App\Repositories\CfbPlayoffs2026;

class CfbConferenceRepository
{
    public static function top24Groups(): array
    {
        return [
            'first_four' => [
                'key' => 'first_four',
                'label' => 'First Four',
                'card_title' => 'Top 1-4',
                'slots' => 4,
                'rank_start' => 1,
                'required' => true,
            ],
            'knockin' => [
                'key' => 'knockin',
                'label' => 'Knockin On The Door',
                'card_title' => 'Top 5-8',
                'slots' => 4,
                'rank_start' => 5,
                'required' => true,
            ],
            'best_of_rest' => [
                'key' => 'best_of_rest',
                'label' => 'Best Of the Rest',
                'card_title' => 'Top 9-12',
                'slots' => 4,
                'rank_start' => 9,
                'required' => true,
            ],
            'dirty_dozen' => [
                'key' => 'dirty_dozen',
                'label' => 'Dirty Dozen',
                'card_title' => 'Top 13-18',
                'slots' => 6,
                'rank_start' => 13,
                'required' => true,
            ],
            'dirty_dozen_2' => [
                'key' => 'dirty_dozen_2',
                'label' => 'Dirty Dozen 2',
                'card_title' => 'Top 19-24',
                'slots' => 6,
                'rank_start' => 19,
                'required' => true,
            ],
            'sleeper_cell' => [
                'key' => 'sleeper_cell',
                'label' => 'Sleeper Cell',
                'card_title' => 'Sleeper Cell',
                'slots' => 6,
                'rank_start' => null,
                'required' => false,
            ],
        ];
    }

    /**
     * Top 24 group_key → cfb_header_wings.category_name
     *
     * @return array<string, string>
     */
    public static function headerWingsCategoryByGroup(): array
    {
        return [
            'first_four' => 'First Four',
            'knockin' => 'Knockin On The Door',
            'best_of_rest' => 'Best Of the Rest',
            'dirty_dozen' => 'Dirty Dozen',
            'dirty_dozen_2' => 'Dirty Dozen 2',
            'sleeper_cell' => 'Sleeper Cell',
        ];
    }

    /**
     * Default short titles (Top 1-4, Top 5-8, …) keyed by category_name.
     *
     * @return array<string, string>
     */
    public static function defaultHeaderWingsCodes(): array
    {
        $codes = [
            'First Four' => 'Top 1-4',
            'Knockin On The Door' => 'Top 5-8',
            'Best Of the Rest' => 'Top 9-12',
            'Dirty Dozen' => 'Top 13-18',
            'Dirty Dozen 2' => 'Top 19-24',
            'Sleeper Cell' => 'Sleeper Cell',
        ];

        foreach (self::headerWingsConferenceCategories() as $categoryName => $meta) {
            $codes[$categoryName] = $meta['short'] ?? $categoryName;
        }

        return $codes;
    }

    /**
     * Conference banner rows in cfb_header_wings (category_name => meta).
     * category_name matches public short labels (ACC, B1G, …).
     *
     * @return array<string, array{id:string,label:string,short:string,logo:string}>
     */
    public static function headerWingsConferenceCategories(): array
    {
        return [
            'ACC' => ['id' => 'acc', 'label' => 'Atlantic Coast', 'short' => 'ACC', 'logo' => '/img/cfb-playoffs-2026/conferences/acc.png'],
            'AAC' => ['id' => 'aac', 'label' => 'American', 'short' => 'AAC', 'logo' => '/img/cfb-playoffs-2026/conferences/aac.png'],
            'BIG12' => ['id' => 'big12', 'label' => 'Big 12', 'short' => 'B12', 'logo' => '/img/cfb-playoffs-2026/conferences/big12.png'],
            'B1G' => ['id' => 'big10', 'label' => 'Big Ten', 'short' => 'B10', 'logo' => '/img/cfb-playoffs-2026/conferences/big10.png'],
            'CUSA' => ['id' => 'usa', 'label' => 'Conference USA', 'short' => 'USA', 'logo' => '/img/cfb-playoffs-2026/conferences/cusa.png'],
            'IND' => ['id' => 'indep', 'label' => 'FBS Indep.', 'short' => 'IND', 'logo' => '/img/cfb-playoffs-2026/conferences/indep.png'],
            'MAC' => ['id' => 'mac', 'label' => 'Mid-American', 'short' => 'MAC', 'logo' => '/img/cfb-playoffs-2026/conferences/mac.png'],
            'MW' => ['id' => 'mwc', 'label' => 'Mountain West', 'short' => 'MWC', 'logo' => '/img/cfb-playoffs-2026/conferences/mwst.png'],
            'PAC' => ['id' => 'pac10', 'label' => 'Pac-12', 'short' => 'P12', 'logo' => '/img/cfb-playoffs-2026/conferences/pac10.png'],
            'SEC' => ['id' => 'sec', 'label' => 'Southeastern', 'short' => 'SEC', 'logo' => '/img/cfb-playoffs-2026/conferences/sec.png'],
            'SBT' => ['id' => 'sbt', 'label' => 'Sun Belt', 'short' => 'SBT', 'logo' => '/img/cfb-playoffs-2026/conferences/sbt.png'],
        ];
    }

    /**
     * Public logo path for a wings category_name, or null for Top 24 groups.
     */
    public static function logoForWingsCategory(string $categoryName): ?string
    {
        $meta = self::headerWingsConferenceCategories()[$categoryName] ?? null;

        return $meta['logo'] ?? null;
    }

    /**
     * @return array<int, string>
     */
    public static function headerWingsConferenceCategoryNames(): array
    {
        return array_keys(self::headerWingsConferenceCategories());
    }

    /**
     * Top 24 group category names (First Four … Sleeper Cell).
     *
     * @return array<int, string>
     */
    public static function headerWingsTop24CategoryNames(): array
    {
        return array_values(self::headerWingsCategoryByGroup());
    }

    /**
     * Conference id (acc, big10, …) for a wings category_name, or null.
     */
    public static function conferenceIdForWingsCategory(string $categoryName): ?string
    {
        $meta = self::headerWingsConferenceCategories()[$categoryName] ?? null;

        return $meta['id'] ?? null;
    }

    /**
     * Wings category_name for a conference id, or null.
     */
    public static function wingsCategoryForConferenceId(string $conferenceId): ?string
    {
        $conferenceId = strtolower(trim($conferenceId));
        foreach (self::headerWingsConferenceCategories() as $categoryName => $meta) {
            if (($meta['id'] ?? '') === $conferenceId) {
                return $categoryName;
            }
        }

        return null;
    }

    public function catalogTeamKeys(): array
    {
        $keys = [];
        foreach ($this->teamsByConference() as $teamKeys) {
            foreach ($teamKeys as $key) {
                $keys[$key] = true;
            }
        }

        return array_keys($keys);
    }

    public function teamLabel(string $key): string
    {
        $labels = [
            'FLORIDA1' => 'Florida',
            'TEXAS-A-M' => 'Texas A&M',
            'PENN-ST' => 'Penn State',
            'OHIO-STATE' => 'Ohio State',
            'NOTRE-DAME' => 'Notre Dame',
            'SOUTH-CAROLINA' => 'South Carolina',
            'KANSAS-ST' => 'Kansas State',
            'ARIZONA-STATE' => 'Arizona State',
            'OLE-MISS' => 'Ole Miss',
            'TENNESSEE' => 'Tennessee',
            'ARKANSAS' => 'Arkansas',
            'KENTUCKY' => 'Kentucky',
            'MISSISSIPPI-STATE' => 'Mississippi State',
            'VANDERBILT' => 'Vanderbilt',
            'TEXAS-TECH' => 'Texas Tech',
            'GEORGIA-TECH' => 'Georgia Tech',
            'NC-STATE' => 'NC State',
            'MIAMI-OH' => 'Miami (OH)',
            'BOSTON-COLLEGE' => 'Boston College',
            'FLORIDA-STATE' => 'Florida State',
            'NORTH-CAROLINA' => 'North Carolina',
            'VIRGINIA-TECH' => 'Virginia Tech',
            'WAKE-FOREST' => 'Wake Forest',
            'MICHIGAN-STATE' => 'Michigan State',
            'OKLAHOMA-ST' => 'Oklahoma State',
            'WEST-VIRGINIA' => 'West Virginia',
            'EAST-CAROLINA' => 'East Carolina',
            'FLORIDA-ATLANTIC' => 'Florida Atlantic',
            'NORTH-TEXAS' => 'North Texas',
            'SOUTH-FLORIDA' => 'South Florida',
            'JACKSONVILLE-STATE' => 'Jacksonville State',
            'KENNESAW-STATE' => 'Kennesaw State',
            'MIDDLE-TENNESSEE' => 'Middle Tennessee',
            'MISSOURI-STATE' => 'Missouri State',
            'NEW-MEXICO-STATE' => 'New Mexico State',
            'SAM-HOUSTON' => 'Sam Houston',
            'WESTERN-KENTUCKY' => 'Western Kentucky',
            'BALL-ST' => 'Ball State',
            'BOWLING-GREEN' => 'Bowling Green',
            'CENTRAL-MICHIGAN' => 'Central Michigan',
            'EASTERN-MICHIGAN' => 'Eastern Michigan',
            'KENT-ST' => 'Kent State',
            'SACRAMENTO-STATE' => 'Sacramento State',
            'WESTERN-MICHIGAN' => 'Western Michigan',
            'NORTHERN-ILLINOIS' => 'Northern Illinois',
            'NORTH-DAKOTA-ST' => 'North Dakota State',
            'SAN-JOSE-ST' => 'San Jose State',
            'APPALACHIAN-ST' => 'Appalachian State',
            'ARKANSAS-ST' => 'Arkansas State',
            'COASTAL-CAROLINA' => 'Coastal Carolina',
            'GEORGIA-SOUTHERN' => 'Georgia Southern',
            'GEORGIA-ST' => 'Georgia State',
            'JAMES-MADISON' => 'James Madison',
            'LOUISIANA-TECH' => 'Louisiana Tech',
            'OLD-DOMINION' => 'Old Dominion',
            'SOUTH-ALABAMA' => 'South Alabama',
            'SOUTHERN-MISS' => 'Southern Miss',
            'BOISE-ST' => 'Boise State',
            'COLORADO-ST' => 'Colorado State',
            'FRESNO-ST' => 'Fresno State',
            'OREGON-ST' => 'Oregon State',
            'SAN-DIEGO-ST' => 'San Diego State',
            'TEXAS-ST' => 'Texas State',
            'UTAH-ST' => 'Utah State',
            'WASHINGTON-ST' => 'Washington State',
            'AIR-FORCE' => 'Air Force',
        ];

        if (isset($labels[$key])) {
            return $labels[$key];
        }

        return ucwords(strtolower(str_replace(['-', '_'], ' ', $key)));
    }

    public function teamCatalog(): array
    {
        $catalog = [];
        foreach ($this->teamsByConference() as $conferenceId => $keys) {
            foreach ($keys as $key) {
                $catalog[] = [
                    'key' => $key,
                    'label' => $this->teamLabel($key),
                    'conference' => $conferenceId,
                    'helmet' => $this->helmetUrl($key),
                ];
            }
        }

        usort($catalog, function (array $a, array $b) {
            return strcasecmp($a['label'], $b['label']);
        });

        return $catalog;
    }

    public function helmetUrl(string $key): string
    {
        $slug = strtolower(str_replace(['-', '_', ' '], '', $key));
        $special = [
            'TEXAS-A-M' => ['texasa&m.png'],
            'NOTRE-DAME' => ['ndame.png'],
            'MIAMI' => ['miamifla.png'],
            'OLE-MISS' => ['mississippi.png'],
            'SOUTH-CAROLINA' => ['scarolina.png'],
            'PENN-ST' => ['pennstate.png'],
            'FLORIDA1' => ['florida.png'],
            'OHIO' => ['ohiou.png'],
            'KANSAS-ST' => ['kansasstate.png'],
            'ARIZONA-STATE' => ['arizonast.png'],
            'SMU' => ['smu.png', 'smu.jpg'],
            'MISSISSIPPI-STATE' => ['mississippistate.png'],
            'ARKANSAS' => ['arkansas.png'],
            'KENTUCKY' => ['kentucky.png'],
            'VANDERBILT' => ['vanderbilt.png'],
            'NORTH-DAKOTA-ST' => ['northdakotast.png'],
            'SAN-JOSE-ST' => ['sanjosest.png'],
        ];

        $files = $special[$key] ?? [];
        $files[] = $slug . '.png';
        $files[] = $slug . '.jpg';

        foreach (array_unique($files) as $file) {
            if (is_file(public_path('img/CFB_Helmets/' . $file))) {
                return '/img/CFB_Helmets/' . str_replace('%2F', '/', rawurlencode($file));
            }
        }

        return '/img/CFB_Helmets/_blank-shell.png';
    }

    public function find(string $id): ?array
    {
        $id = strtolower(trim($id));
        // Legacy URL / attribute aliases
        $aliases = ['cusa' => 'usa', 'mwst' => 'mwc'];
        $id = $aliases[$id] ?? $id;

        foreach ($this->all() as $conference) {
            if ($conference['id'] === $id) {
                return $conference;
            }
        }

        return null;
    }

    public function all(): array
    {
        // Order matches Marc's ConfListAlphabet_2026 (USA last after SBT).
        return [
            [
                'id' => 'playoff',
                'code' => 'PLAYOFF',
                'label' => 'CFB Playoff · Top 24',
                'short' => 'TOP 24',
                'year' => 2026,
                'logo' => '/img/cfb-playoffs-2026/conferences/playoff.png',
                'banner_logo' => '/img/cfb-playoffs-2026/sportsdata-orange.png',
                'is_playoff' => true,
            ],
            [
                'id' => 'aac',
                'code' => 'AAC',
                'label' => 'American',
                'short' => 'AAC',
                'year' => 2026,
                'logo' => '/img/cfb-playoffs-2026/conferences/aac.png',
                'is_playoff' => false,
            ],
            [
                'id' => 'acc',
                'code' => 'ACC',
                'label' => 'Atlantic Coast',
                'short' => 'ACC',
                'year' => 2026,
                'logo' => '/img/cfb-playoffs-2026/conferences/acc.png',
                'is_playoff' => false,
            ],
            [
                'id' => 'big12',
                'code' => 'B12',
                'label' => 'Big 12',
                'short' => 'B12',
                'year' => 2026,
                'logo' => '/img/cfb-playoffs-2026/conferences/big12.png',
                'is_playoff' => false,
            ],
            [
                'id' => 'big10',
                'code' => 'B10',
                'label' => 'Big Ten',
                'short' => 'B10',
                'year' => 2026,
                'logo' => '/img/cfb-playoffs-2026/conferences/big10.png',
                'is_playoff' => false,
            ],
            [
                'id' => 'indep',
                'code' => 'IND',
                'label' => 'FBS Indep.',
                'short' => 'IND',
                'year' => 2026,
                'logo' => '/img/cfb-playoffs-2026/conferences/indep.png',
                'is_playoff' => false,
            ],
            [
                'id' => 'mac',
                'code' => 'MAC',
                'label' => 'Mid-American',
                'short' => 'MAC',
                'year' => 2026,
                'logo' => '/img/cfb-playoffs-2026/conferences/mac.png',
                'is_playoff' => false,
            ],
            [
                'id' => 'mwc',
                'code' => 'MWC',
                'label' => 'Mountain West',
                'short' => 'MWC',
                'year' => 2026,
                'logo' => '/img/cfb-playoffs-2026/conferences/mwst.png',
                'is_playoff' => false,
            ],
            [
                'id' => 'pac10',
                'code' => 'P12',
                'label' => 'Pac-12',
                'short' => 'P12',
                'year' => 2026,
                'logo' => '/img/cfb-playoffs-2026/conferences/pac10.png',
                'is_playoff' => false,
            ],
            [
                'id' => 'sec',
                'code' => 'SEC',
                'label' => 'Southeastern',
                'short' => 'SEC',
                'year' => 2026,
                'logo' => '/img/cfb-playoffs-2026/conferences/sec.png',
                'is_playoff' => false,
            ],
            [
                'id' => 'sbt',
                'code' => 'SBT',
                'label' => 'Sun Belt',
                'short' => 'SBT',
                'year' => 2026,
                'logo' => '/img/cfb-playoffs-2026/conferences/sbt.png',
                'is_playoff' => false,
            ],
            [
                'id' => 'usa',
                'code' => 'USA',
                'label' => 'Conference USA',
                'short' => 'USA',
                'year' => 2026,
                'logo' => '/img/cfb-playoffs-2026/conferences/cusa.png',
                'is_playoff' => false,
            ],
        ];
    }

    public function teamsByConference(): array
    {
        return [
            'aac' => [
                'ARMY', 'CHARLOTTE', 'EAST-CAROLINA', 'FLORIDA-ATLANTIC', 'MEMPHIS',
                'NAVY', 'NORTH-TEXAS', 'RICE', 'SOUTH-FLORIDA', 'TEMPLE', 'TULANE', 'TULSA', 'UAB', 'UTSA',
            ],
            'acc' => [
                'BOSTON-COLLEGE', 'CALIFORNIA', 'CLEMSON', 'DUKE', 'FLORIDA-STATE', 'GEORGIA-TECH',
                'LOUISVILLE', 'MIAMI', 'NC-STATE', 'NORTH-CAROLINA', 'PITTSBURGH', 'SMU',
                'STANFORD', 'SYRACUSE', 'VIRGINIA', 'VIRGINIA-TECH', 'WAKE-FOREST',
            ],
            'big12' => [
                'ARIZONA', 'ARIZONA-STATE', 'BAYLOR', 'BYU', 'CINCINNATI', 'COLORADO', 'HOUSTON',
                'IOWA-STATE', 'KANSAS', 'KANSAS-ST', 'OKLAHOMA-ST', 'TCU', 'TEXAS-TECH', 'UCF', 'UTAH', 'WEST-VIRGINIA',
            ],
            'big10' => [
                'ILLINOIS', 'INDIANA', 'IOWA', 'MARYLAND', 'MICHIGAN', 'MICHIGAN-STATE', 'MINNESOTA',
                'NEBRASKA', 'NORTHWESTERN', 'OHIO-STATE', 'OREGON', 'PENN-ST', 'PURDUE', 'RUTGERS',
                'UCLA', 'USC', 'WASHINGTON', 'WISCONSIN',
            ],
            'indep' => ['NOTRE-DAME', 'UCONN'],
            'mac' => [
                'AKRON', 'BALL-ST', 'BOWLING-GREEN', 'BUFFALO', 'CENTRAL-MICHIGAN',
                'EASTERN-MICHIGAN', 'KENT-ST', 'MIAMI-OH', 'OHIO', 'SACRAMENTO-STATE',
                'TOLEDO', 'UMASS', 'WESTERN-MICHIGAN',
            ],
            'mwc' => [
                'AIR-FORCE', 'HAWAII', 'NEVADA', 'NEW-MEXICO', 'NORTH-DAKOTA-ST', 'NORTHERN-ILLINOIS',
                'SAN-JOSE-ST', 'UNLV', 'UTEP', 'WYOMING',
            ],
            'pac10' => [
                'BOISE-ST', 'COLORADO-ST', 'FRESNO-ST', 'OREGON-ST',
                'SAN-DIEGO-ST', 'TEXAS-ST', 'UTAH-ST', 'WASHINGTON-ST',
            ],
            'sec' => [
                'ALABAMA', 'ARKANSAS', 'AUBURN', 'FLORIDA1', 'GEORGIA', 'KENTUCKY',
                'LSU', 'MISSISSIPPI-STATE', 'MISSOURI', 'OKLAHOMA', 'OLE-MISS',
                'SOUTH-CAROLINA', 'TENNESSEE', 'TEXAS', 'TEXAS-A-M', 'VANDERBILT',
            ],
            'sbt' => [
                'APPALACHIAN-ST', 'ARKANSAS-ST', 'COASTAL-CAROLINA', 'GEORGIA-SOUTHERN',
                'GEORGIA-ST', 'JAMES-MADISON', 'LOUISIANA', 'LOUISIANA-TECH', 'MARSHALL',
                'OLD-DOMINION', 'SOUTH-ALABAMA', 'SOUTHERN-MISS', 'TROY', 'ULM',
            ],
            'usa' => [
                'DELAWARE', 'FIU', 'JACKSONVILLE-STATE', 'KENNESAW-STATE', 'LIBERTY',
                'MIDDLE-TENNESSEE', 'MISSOURI-STATE', 'NEW-MEXICO-STATE', 'SAM-HOUSTON', 'WESTERN-KENTUCKY',
            ],
        ];
    }

    public function playoffTeams(): array
    {
        return [
            'OHIO-STATE', 'OREGON', 'GEORGIA', 'NOTRE-DAME',
            'TEXAS', 'INDIANA', 'MIAMI', 'TEXAS-A-M',
            'OLE-MISS', 'OKLAHOMA', 'LSU', 'TEXAS-TECH',
            'ALABAMA', 'USC', 'BYU', 'MICHIGAN', 'WASHINGTON', 'PENN-ST',
            'SMU', 'TENNESSEE', 'UTAH', 'IOWA', 'HOUSTON', 'LOUISVILLE',
        ];
    }

    public function conferenceIdForTeam(string $teamKey): ?string
    {
        foreach ($this->teamsByConference() as $conferenceId => $teamKeys) {
            if (in_array($teamKey, $teamKeys, true)) {
                return $conferenceId;
            }
        }

        return null;
    }
}
