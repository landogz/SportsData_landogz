<?php

namespace App\Services\TwominutesMatrix;

/**
 * Resolve sport-specific team logos for the Matrix Main Board.
 * CFB → public/img/CFB_Helmets · NFL → public/img/helmets · MLB → public/img/mlblogo
 */
class TwominutesMatrixLogoResolver
{
    /** @var array<string, string|null> */
    private array $cache = [];

    /**
     * 4D import team names → CFB helmet file stems (or special filenames).
     *
     * @var array<string, string>
     */
    private const CFB_ALIASES = [
        'AIR FORCE' => 'airforce',
        'APPALACHIAN ST' => 'appalachianst',
        'ARIZONA ST' => 'arizonast',
        'BOWLING GREEN' => 'bowlinggreen',
        'C FLORIDA' => 'ucf',
        'COLORADO ST' => 'coloradost',
        'CONNECTICUT' => 'uconn',
        'E MICHIGAN' => 'easternmichigan',
        'FLORIDA ST' => 'floridastate',
        'GEO SOUTHERN' => 'georgiasouthern',
        'GEORGIA ST' => 'georgiast',
        'GEORGIA TECH' => 'georgiatech',
        'IOWA ST' => 'iowastate',
        'J MADISON' => 'jamesmadison',
        'KANSAS ST' => 'kansasstate',
        'KENNESAW ST' => 'kennesawstate',
        'LA LAFAYETTE' => 'louisiana',
        'LA TECH' => 'louisianatech',
        'MICHIGAN ST' => 'michiganstate',
        'MID TENNESSEE ST' => 'middletennessee',
        'MISSISSIPPI' => 'mississippi',
        'MISSISSIPPI ST' => 'mississippistate',
        'N CAROLINA' => 'northcarolina',
        'NC STATE' => 'ncstate',
        'NEW MEXICO' => 'newmexico',
        'NOTRE DAME' => 'ndame',
        'OHIO ST' => 'ohiostate',
        'OLD DOMINION' => 'olddominion',
        'PENN ST' => 'pennstate',
        'S ALABAMA' => 'southalabama',
        'S CAROLINA' => 'scarolina',
        'S FLORIDA' => 'southflorida',
        'S MISSISSIPPI' => 'southernmiss',
        'SAN DIEGO ST' => 'sandiegost',
        'TEXAS A&M' => 'texasa&m',
        'TEXAS SAN ANTONIO' => 'utsa',
        'TEXAS TECH' => 'texastech',
        'TROY ST' => 'troy',
        'UTAH ST' => 'utahst',
        'VIRGINIA TECH' => 'virginiatech',
        'W VIRGINIA' => 'westvirginia',
        'WAKE FOREST' => 'wakeforest',
        'OLE MISS' => 'mississippi',
        'MIAMI' => 'miamifla',
        'MIAMI FL' => 'miamifla',
        'MIAMI OH' => 'miamioh',
    ];

    public function url(string $sport, string $team): ?string
    {
        $sport = strtolower(trim($sport));
        $team = strtoupper(trim($team));
        if ($team === '') {
            return null;
        }

        $key = $sport . '|' . $team;
        if (array_key_exists($key, $this->cache)) {
            return $this->cache[$key];
        }

        $url = match ($sport) {
            'cfb' => $this->cfbHelmet($team),
            'nfl' => $this->nflHelmet($team),
            'mlb' => $this->mlbLogo($team),
            default => $this->teamsTableLogo($team) ?? $this->cfbHelmet($team),
        };

        return $this->cache[$key] = $url;
    }

    private function cfbHelmet(string $team): ?string
    {
        $stem = self::CFB_ALIASES[$team] ?? null;
        $candidates = [];

        if ($stem !== null) {
            $candidates[] = $stem . '.png';
            $candidates[] = $stem . '.jpg';
        }

        $slug = $this->slug($team);
        $candidates[] = $slug . '.png';
        $candidates[] = $slug . '.jpg';
        $candidates[] = str_replace('st', 'state', $slug) . '.png';
        $candidates[] = str_replace('state', 'st', $slug) . '.png';

        // Title-case spaced names that exist as files (e.g. "washington huskies.png")
        $candidates[] = strtolower($team) . '.png';
        $candidates[] = strtolower($team) . '.jpg';

        foreach (array_unique($candidates) as $file) {
            if ($file === '' || $file === '.png' || $file === '.jpg') {
                continue;
            }
            $path = public_path('img/CFB_Helmets/' . $file);
            if (is_file($path)) {
                return '/img/CFB_Helmets/' . str_replace('%2F', '/', rawurlencode($file));
            }
        }

        return $this->teamsTableLogo($team);
    }

    private function nflHelmet(string $team): ?string
    {
        $dir = public_path('img/helmets');
        $candidates = [
            $team . '.png',
            str_replace(' ', '_', $team) . '.png',
            ucwords(strtolower($team)) . '.png',
        ];

        foreach ($candidates as $file) {
            if (is_file($dir . '/' . $file)) {
                return '/img/helmets/' . str_replace('%2F', '/', rawurlencode($file));
            }
        }

        return $this->teamsTableLogo($team);
    }

    private function mlbLogo(string $team): ?string
    {
        // Prefer nickname / city match against mlblogo files when abbr unknown.
        $fromTable = $this->teamsTableLogo($team);
        if ($fromTable) {
            return $fromTable;
        }

        $abbrMap = [
            'ARIZONA' => 'ARI', 'DIAMONDBACKS' => 'ARI',
            'ATLANTA' => 'ATL', 'BRAVES' => 'ATL',
            'BALTIMORE' => 'BAL', 'ORIOLES' => 'BAL',
            'BOSTON' => 'BOS', 'RED SOX' => 'BOS',
            'CHICAGO CUBS' => 'CUB', 'CUBS' => 'CUB',
            'CHICAGO WHITE SOX' => 'CWS', 'WHITE SOX' => 'CWS',
            'CINCINNATI' => 'CIN', 'REDS' => 'CIN',
            'CLEVELAND' => 'CLE', 'GUARDIANS' => 'CLE',
            'COLORADO' => 'COL', 'ROCKIES' => 'COL',
            'DETROIT' => 'DET', 'TIGERS' => 'DET',
            'HOUSTON' => 'HOU', 'ASTROS' => 'HOU',
            'KANSAS CITY' => 'KC', 'ROYALS' => 'KC',
            'LOS ANGELES ANGELS' => 'LAA', 'ANGELS' => 'LAA',
            'LOS ANGELES DODGERS' => 'LAD', 'DODGERS' => 'LAD',
            'MIAMI' => 'MIA', 'MARLINS' => 'MIA',
            'MILWAUKEE' => 'MIL', 'BREWERS' => 'MIL',
            'MINNESOTA' => 'MIN', 'TWINS' => 'MIN',
            'NEW YORK METS' => 'NYM', 'METS' => 'NYM',
            'NEW YORK YANKEES' => 'NYY', 'YANKEES' => 'NYY',
            'OAKLAND' => 'OAK', 'ATHLETICS' => 'OAK',
            'PHILADELPHIA' => 'PHI', 'PHILLIES' => 'PHI',
            'PITTSBURGH' => 'PIT', 'PIRATES' => 'PIT',
            'SAN DIEGO' => 'SD', 'PADRES' => 'SD',
            'SAN FRANCISCO' => 'SF', 'GIANTS' => 'SF',
            'SEATTLE' => 'SEA', 'MARINERS' => 'SEA',
            'ST LOUIS' => 'STL', 'CARDINALS' => 'STL',
            'TAMPA BAY' => 'TB', 'RAYS' => 'TB',
            'TEXAS' => 'TEX', 'RANGERS' => 'TEX',
            'TORONTO' => 'TOR', 'BLUE JAYS' => 'TOR',
            'WASHINGTON' => 'WSH', 'NATIONALS' => 'WSH',
        ];

        $abbr = $abbrMap[$team] ?? null;
        if ($abbr && is_file(public_path('img/mlblogo/' . $abbr . '.png'))) {
            return '/img/mlblogo/' . $abbr . '.png';
        }

        return null;
    }

    private function teamsTableLogo(string $team): ?string
    {
        try {
            $row = \Illuminate\Support\Facades\DB::table('teams')
                ->where(function ($q) use ($team) {
                    $q->whereRaw('UPPER(TRIM(team_name)) = ?', [$team])
                        ->orWhereRaw('UPPER(TRIM(team_nickname)) = ?', [$team])
                        ->orWhereRaw('UPPER(TRIM(team_abbreviation)) = ?', [$team]);
                })
                ->value('logo');
        } catch (\Throwable) {
            return null;
        }

        if (! is_string($row) || trim($row) === '') {
            return null;
        }

        $path = ltrim(str_replace('\\', '/', $row), '/');
        if (is_file(public_path($path))) {
            return '/' . $path;
        }

        return null;
    }

    private function slug(string $team): string
    {
        $s = strtolower($team);
        $s = str_replace(['&', '.', "'"], '', $s);
        $s = preg_replace('/\s+/', '', $s) ?? $s;

        return $s;
    }
}
