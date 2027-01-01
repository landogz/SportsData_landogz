<?php

namespace App\Services\ScheduleBuilder;

use App\Repositories\ScheduleBuilder\SportScheduleBuilderRepository;
use App\Services\CbbScheduleBuilder\ScheduleRowHelper;

class SportTeamMapper
{
    public function __construct(
        private SportScheduleBuilderRepository $repository,
    ) {}

    /**
     * @param  array<string, mixed>  $espnTeam
     * @param  array<string, string>  $teams
     * @return array{name: string, edit: bool}
     */
    public function mapEspn(string $sport, array $espnTeam, array $teams): array
    {
        $sport = strtolower($sport);
        $abbr = strtoupper(trim((string) ($espnTeam['abbreviation'] ?? '')));
        $location = trim((string) ($espnTeam['location'] ?? ''));
        $nick = trim((string) ($espnTeam['name'] ?? ''));
        $display = trim((string) ($espnTeam['displayName'] ?? ''));

        if ($sport === 'nfl' && $abbr !== '') {
            $mapped = $this->nflAbbr($abbr);
            if ($mapped !== '' && isset($teams[strtoupper($mapped)])) {
                return ['name' => $this->repository->spell($teams, $mapped), 'edit' => true];
            }
        }

        $candidates = array_filter([$display, trim($location.' '.$nick), $location, $nick, $abbr]);
        foreach ($candidates as $raw) {
            $hit = $this->mapName($sport, (string) $raw, $teams);
            if ($hit['edit']) {
                return $hit;
            }
        }

        $fallback = $display !== '' ? $display : ($location !== '' ? $location : $abbr);

        return $this->mapName($sport, $fallback, $teams);
    }

    /**
     * @param  array<string, string>  $teams
     * @return array{name: string, edit: bool}
     */
    public function mapName(string $sport, string $raw, array $teams): array
    {
        $n = $this->norm($raw);
        if ($n === '') {
            return ['name' => 'ZUNKNOWN', 'edit' => false];
        }

        $aliases = $this->aliases($sport);
        if (isset($aliases[$n])) {
            $n = $this->norm($aliases[$n]);
        }

        foreach ($teams as $upper => $_) {
            if (str_starts_with((string) $upper, '_SPELL:')) {
                continue;
            }
            if ($this->norm((string) $upper) === $n) {
                return ['name' => $this->repository->spell($teams, (string) $upper), 'edit' => true];
            }
        }

        $kn = ScheduleRowHelper::teamMatchKey($n);
        foreach ($teams as $upper => $_) {
            if (str_starts_with((string) $upper, '_SPELL:')) {
                continue;
            }
            if ($kn !== '' && ScheduleRowHelper::teamMatchKey((string) $upper) === $kn) {
                return ['name' => $this->repository->spell($teams, (string) $upper), 'edit' => true];
            }
        }

        return ['name' => 'Z'.$this->norm($raw), 'edit' => false];
    }

    private function nflAbbr(string $abbr): string
    {
        $map = [
            'ARI' => 'ARIZ', 'ATL' => 'ATLA', 'BAL' => 'BALT', 'BUF' => 'BUFF',
            'CAR' => 'CARO', 'CHI' => 'CHIC', 'CIN' => 'CINC', 'CLE' => 'CLEV',
            'DAL' => 'DALL', 'DEN' => 'DENV', 'DET' => 'DETR', 'GB' => 'GBAY',
            'HOU' => 'HOUS', 'IND' => 'INDY', 'JAX' => 'JACK', 'JAC' => 'JACK',
            'KC' => 'KCTY', 'LV' => 'OAKL', 'LVR' => 'OAKL', 'MIA' => 'MIAM',
            'MIN' => 'MINN', 'NE' => 'NENG', 'NO' => 'NORL', 'NYG' => 'NYGN',
            'NYJ' => 'NYJT', 'PHI' => 'PHIL', 'PIT' => 'PITT', 'LAC' => 'SDGO',
            'SD' => 'SDGO', 'SEA' => 'SEAT', 'SF' => 'SFRN', 'LAR' => 'SLOU',
            'STL' => 'SLOU', 'LA' => 'SLOU', 'TB' => 'TBAY', 'TEN' => 'TENN',
            'WAS' => 'WASH', 'WSH' => 'WASH',
        ];

        return $map[$abbr] ?? '';
    }

    /** @return array<string, string> */
    private function aliases(string $sport): array
    {
        if ($sport === 'nba') {
            // Sample logs keep the old city names.
            return [
                'BROOKLYN' => 'New Jersey',
                'BROOKLYN NETS' => 'New Jersey',
                'BKN' => 'New Jersey',
                'OKLAHOMA CITY' => 'Seattle',
                'OKLAHOMA CITY THUNDER' => 'Seattle',
                'OKC' => 'Seattle',
                'LA CLIPPERS' => 'LA Clippers',
                'LOS ANGELES CLIPPERS' => 'LA Clippers',
                'LAC' => 'LA Clippers',
                'LA' => 'LA Clippers',
                'LOS ANGELES' => 'LA Lakers',
                'LOS ANGELES LAKERS' => 'LA Lakers',
                'LAL' => 'LA Lakers',
                'GOLDEN STATE' => 'Golden State',
                'GOLDEN STATE WARRIORS' => 'Golden State',
                'GS' => 'Golden State',
                'PORTLAND TRAIL BLAZERS' => 'Portland',
            ];
        }

        if ($sport === 'cfb') {
            return [
                'APP STATE' => 'APPALACHIAN ST',
                'APPALACHIAN STATE' => 'APPALACHIAN ST',
                'MIAMI' => 'MIAMI FLA',
                'MIAMI FL' => 'MIAMI FLA',
                'MIAMI FLORIDA' => 'MIAMI FLA',
                'MIAMI OH' => 'MIAMI OH',
                'MIAMI OHIO' => 'MIAMI OH',
                'MIAMI (OH)' => 'MIAMI OH',
                'BOSTON COLLEGE' => 'BOSTON COLL',
                'FLORIDA ATLANTIC' => 'FLORIDA ATL',
                'FAU' => 'FLORIDA ATL',
                'FLORIDA INTERNATIONAL' => 'FLORIDA INTL',
                'FIU' => 'FLORIDA INTL',
                'UCF' => 'C FLORIDA',
                'CENTRAL FLORIDA' => 'C FLORIDA',
                'OLE MISS' => 'MISSISSIPPI',
                'MIDDLE TENNESSEE' => 'MID TENNESSEE ST',
                'MIDDLE TENNESSEE STATE' => 'MID TENNESSEE ST',
                'MTSU' => 'MID TENNESSEE ST',
                'OHIO' => 'OHIO U',
                'OHIO UNIVERSITY' => 'OHIO U',
                'TROY' => 'TROY ST',
                'PITT' => 'PITTSBURGH',
                'SOUTHERN MISS' => 'S MISSISSIPPI',
                'SOUTHERN MISSISSIPPI' => 'S MISSISSIPPI',
                'LOUISIANA' => 'LA LAFAYETTE',
                'UL LAFAYETTE' => 'LA LAFAYETTE',
                'LOUISIANA LAFAYETTE' => 'LA LAFAYETTE',
                'UL MONROE' => 'LA MONROE',
                'LOUISIANA MONROE' => 'LA MONROE',
                'LOUISIANA TECH' => 'LA TECH',
                'UTEP' => 'TEXAS EL PASO',
                'UTSA' => 'TEXAS SAN ANTONIO',
                'UCONN' => 'CONNECTICUT',
                'UMASS' => 'MASSACHUSETTS',
                'NC STATE' => 'NC STATE',
                'NORTH CAROLINA STATE' => 'NC STATE',
                'NORTH CAROLINA' => 'N CAROLINA',
                'SOUTH CAROLINA' => 'S CAROLINA',
                'NORTH TEXAS' => 'N TEXAS',
                'NORTHERN ILLINOIS' => 'N ILLINOIS',
                'NORTH DAKOTA STATE' => 'N DAKOTA ST',
                'EASTERN MICHIGAN' => 'E MICHIGAN',
                'WESTERN MICHIGAN' => 'W MICHIGAN',
                'CENTRAL MICHIGAN' => 'C MICHIGAN',
                'WESTERN KENTUCKY' => 'W KENTUCKY',
                'EASTERN CAROLINA' => 'E CAROLINA',
                'EAST CAROLINA' => 'E CAROLINA',
                'JAMES MADISON' => 'J MADISON',
                'SAM HOUSTON' => 'SAM HOUSTON ST',
                'SAM HOUSTON STATE' => 'SAM HOUSTON ST',
                'GEORGIA SOUTHERN' => 'GEO SOUTHERN',
                'KENNESAW STATE' => 'KENNESAW ST',
                'HAWAII' => 'HAWAII',
                'HAWAI I' => 'HAWAII',
                'SAN JOSE STATE' => 'SAN JOSE ST',
                'SOUTHERN CALIFORNIA' => 'USC',
                'SOUTHERN CAL' => 'USC',
                'UNLV' => 'UNLV',
                'SMU' => 'SMU',
                'TCU' => 'TCU',
                'BYU' => 'BYU',
                'LSU' => 'LSU',
            ];
        }

        return [];
    }

    private function norm(string $s): string
    {
        $s = strtoupper(trim(\Illuminate\Support\Str::ascii($s)));
        $s = str_replace(["'", '.', ',', '(', ')'], ['', '', '', ' ', ' '], $s);
        $s = preg_replace('/\s+/', ' ', $s) ?? $s;

        return trim($s);
    }
}
