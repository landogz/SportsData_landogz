<?php

namespace App\Repositories\CfbPlayoffs2026;

class CfbConferenceRepository
{
    public function find(string $id): ?array
    {
        $id = strtolower(trim($id));
        foreach ($this->all() as $conference) {
            if ($conference['id'] === $id) {
                return $conference;
            }
        }

        return null;
    }

    public function all(): array
    {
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
                'id' => 'acc',
                'code' => 'ACC',
                'label' => 'Atlantic Coast',
                'short' => 'ACC',
                'year' => 2026,
                'logo' => '/img/cfb-playoffs-2026/conferences/acc.png',
                'is_playoff' => false,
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
                'id' => 'big12',
                'code' => 'BIG12',
                'label' => 'Big 12',
                'short' => 'BIG12',
                'year' => 2026,
                'logo' => '/img/cfb-playoffs-2026/conferences/big12.png',
                'is_playoff' => false,
            ],
            [
                'id' => 'big10',
                'code' => 'BIG10',
                'label' => 'Big Ten',
                'short' => 'B1G',
                'year' => 2026,
                'logo' => '/img/cfb-playoffs-2026/conferences/big10.png',
                'is_playoff' => false,
            ],
            [
                'id' => 'cusa',
                'code' => 'CUSA',
                'label' => 'Conference USA',
                'short' => 'CUSA',
                'year' => 2026,
                'logo' => '/img/cfb-playoffs-2026/conferences/cusa.png',
                'is_playoff' => false,
            ],
            [
                'id' => 'indep',
                'code' => 'INDEP',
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
                'id' => 'mwst',
                'code' => 'MWST',
                'label' => 'Mountain West',
                'short' => 'MW',
                'year' => 2026,
                'logo' => '/img/cfb-playoffs-2026/conferences/mwst.png',
                'is_playoff' => false,
            ],
            [
                'id' => 'pac10',
                'code' => 'PAC10',
                'label' => 'Pac-12',
                'short' => 'PAC',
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
        ];
    }

    public function teamsByConference(): array
    {
        return [
            'acc' => [
                'CLEMSON', 'MIAMI', 'SMU', 'GEORGIA-TECH',
                'BOSTON-COLLEGE', 'CALIFORNIA', 'DUKE', 'FLORIDA-STATE',
                'LOUISVILLE', 'NC-STATE', 'NORTH-CAROLINA', 'PITTSBURGH',
                'STANFORD', 'SYRACUSE', 'VIRGINIA', 'VIRGINIA-TECH', 'WAKE-FOREST',
            ],
            'sec' => [
                'TEXAS', 'GEORGIA', 'LSU', 'ALABAMA', 'SOUTH-CAROLINA',
                'TEXAS-A-M', 'FLORIDA1', 'MISSOURI', 'OKLAHOMA', 'AUBURN', 'OLE-MISS',
            ],
            'big10' => [
                'PENN-ST', 'OHIO-STATE', 'OREGON', 'MICHIGAN',
                'ILLINOIS', 'IOWA', 'USC', 'INDIANA',
                'MARYLAND', 'MICHIGAN-STATE', 'MINNESOTA', 'NEBRASKA',
                'NORTHWESTERN', 'PURDUE', 'RUTGERS', 'UCLA', 'WASHINGTON', 'WISCONSIN',
            ],
            'big12' => [
                'KANSAS-ST', 'BYU', 'ARIZONA-STATE', 'TEXAS-TECH',
                'ARIZONA', 'BAYLOR', 'CINCINNATI', 'COLORADO', 'HOUSTON',
                'IOWA-STATE', 'KANSAS', 'OKLAHOMA-ST', 'TCU', 'UCF', 'UTAH', 'WEST-VIRGINIA',
            ],
            'aac' => [
                'MEMPHIS',
                'ARMY', 'CHARLOTTE', 'EAST-CAROLINA', 'FLORIDA-ATLANTIC', 'NAVY',
                'NORTH-TEXAS', 'RICE', 'SOUTH-FLORIDA', 'TEMPLE', 'TULANE', 'TULSA', 'UAB', 'UTSA',
            ],
            'cusa' => [
                'DELAWARE', 'FIU', 'JACKSONVILLE-STATE', 'KENNESAW-STATE', 'LIBERTY',
                'MIDDLE-TENNESSEE', 'MISSOURI-STATE', 'NEW-MEXICO-STATE', 'SAM-HOUSTON', 'WESTERN-KENTUCKY',
            ],
            'indep' => ['NOTRE-DAME', 'UCONN'],
            'mac' => [
                'AKRON', 'BALL-ST', 'BOWLING-GREEN', 'BUFFALO', 'CENTRAL-MICHIGAN',
                'EASTERN-MICHIGAN', 'KENT-ST', 'MIAMI-OH', 'OHIO', 'SACRAMENTO-STATE',
                'TOLEDO', 'UMASS', 'WESTERN-MICHIGAN',
            ],
            'mwst' => [
                'UNLV',
                'AIR-FORCE', 'HAWAII', 'NEVADA', 'NEW-MEXICO', 'WYOMING', 'UTEP', 'NORTHERN-ILLINOIS',
            ],
            'sbt' => [
                'APPALACHIAN-ST', 'ARKANSAS-ST', 'COASTAL-CAROLINA', 'GEORGIA-SOUTHERN',
                'GEORGIA-ST', 'JAMES-MADISON', 'LOUISIANA', 'ULM', 'LOUISIANA-TECH',
                'MARSHALL', 'OLD-DOMINION', 'SOUTH-ALABAMA', 'SOUTHERN-MISS', 'TROY',
            ],
            'pac10' => [
                'BOISE-ST', 'COLORADO-ST', 'FRESNO-ST', 'OREGON-ST',
                'SAN-DIEGO-ST', 'TEXAS-ST', 'UTAH-ST', 'WASHINGTON-ST',
            ],
        ];
    }

    public function playoffTeams(): array
    {
        return [
            'TEXAS', 'PENN-ST', 'GEORGIA', 'OHIO-STATE',
            'CLEMSON', 'LSU', 'MIAMI', 'NOTRE-DAME',
            'ALABAMA', 'OREGON', 'SOUTH-CAROLINA', 'TEXAS-A-M',
            'SMU', 'FLORIDA1', 'KANSAS-ST', 'MICHIGAN', 'BYU', 'ILLINOIS',
            'IOWA', 'MISSOURI', 'OKLAHOMA', 'AUBURN', 'USC', 'ARIZONA-STATE',
            'OLE-MISS', 'INDIANA', 'TEXAS-TECH', 'UNLV', 'MEMPHIS', 'GEORGIA-TECH',
        ];
    }
}
