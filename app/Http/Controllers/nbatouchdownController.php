<?php

namespace App\Http\Controllers;

use App\Support\RushingStats\RushingStatsSanitizer;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Http\Request;

class nbatouchdownController extends Controller
{
    public function index2025_reg(){
        // Bypass authentication check - set to true to show data without login
        $bypassAuth = true;
        
        // Static data for NBA Atlantic Division teams
        $teamIds = [
            'ATLANTA-HAWKS' => 476,
            'BOSTON-CELTICS' =>469,
            'BROOKLYN-NETS' => 466,
            'CHICAGO-BULLS' => 477,
            'CLEVELAND-CAVALIERS' => 479,
            'DENVER-NUGGETS' => 487,
            'DETROIT-PISTONS' => 473,
            'DALLAS-MAVERICKS' => 482,
            'INDIANA-PACERS' => 474,
            'MILWAUKEE-BUCKS' => 475,
            'CHARLOTTE-HORNETS' => 502,
            'HOUSTON-ROCKETS' => 481,
            'MEMPHIS-GRIZZLIES' => 486,
            'MIAMI-HEAT' => 472,
            'MINNESOTA-TIMBERWOLVES' => 483,
            'NEW-ORLEANS-PELICANS' => 480,
            'NEW-YORK-KNICKS' => 468,
            'GOLDEN-STATE-WARRIORS' => 493,
            'LOS-ANGELES-CLIPPERS' => 494,
            'LOS-ANGELES-LAKERS' => 492,
            'OKLAHOMA-CITY-THUNDER' => 503,
            'ORLANDO-MAGIC' => 470,
            'PHOENIX-SUNS' => 491,
            'PORTLAND-TRAIL-BLAZERS' => 488,
            'PHILADELPHIA-76ERS' => 471,
            'SACRAMENTO-KINGS' => 489,
            'SAN-ANTONIO-SPURS' => 484,
            'TORONTO-RAPTORS' => 478,
            'UTAH-JAZZ' => 485,
            'WASHINGTON-WIZARDS' => 467,
        ];

        // Initialize data arrays with static data
        $weatherData = [];
        $injuriesData = [];
        $marginsData = [];
        $games = []; 
        $teamStats = []; 
        $tendenciesData = [];
        $boxesData = [];
        $rushingStatsData = [];

        // DaysOfWeek data for each team
        $daysOfWeekData = [];

        // Static data for each team
        foreach ($teamIds as $teamName => $teamId) {
            // Get DaysOfWeek data from database using the correct database team ID
            $daysOfWeek = [];
            try {
                $nba4Record = DB::table('nba4s')
                    ->where('team_id', $teamId)
                    ->where('game', 'today')
                    ->first();

                if ($nba4Record && isset($nba4Record->DaysOfWeek) && $nba4Record->DaysOfWeek) {
                    $daysOfWeekJson = json_decode($nba4Record->DaysOfWeek, true);
                    if (is_array($daysOfWeekJson)) {
                        $daysOfWeek = $daysOfWeekJson;
                    }
                }
            } catch (\Exception $e) {
                // If database lookup fails, use empty array
                $daysOfWeek = [];
            }

            $daysOfWeekData[$teamName] = $daysOfWeek;

            // Get BoxesData, RushingStats, and Tendencies from database
            $boxes = [];
            $rushingStats = [];
            $nba4Record = null;
            try {
                $nba4Record = DB::table('nba4s')
                    ->select('BoxesData', 'RushingStats', 'GData', 'Gtendy')
                    ->where('team_id', $teamId)
                    ->where('game', 'today')
                    ->first();

                if ($nba4Record) {
                    // Parse BoxesData JSON
                    if ($nba4Record->BoxesData) {
                        $boxesDecoded = json_decode($nba4Record->BoxesData, true);
                        if (is_array($boxesDecoded)) {
                            $boxes = $boxesDecoded;
                        }
                    }
                    
                    // Parse RushingStats JSON
                    $rushingStats = RushingStatsSanitizer::fromJson($nba4Record->RushingStats ?? null);
                }
            } catch (\Exception $e) {
                // If database lookup fails, use empty arrays
                $boxes = [];
                $rushingStats = [];
                $nba4Record = null;
            }

            // Weather data (static)
            $weatherData[$teamName] = [
                'temperature' => '72°F',
                'condition' => 'Clear',
                'wind' => '5 mph',
                'humidity' => '45%'
            ];

            // Injuries data (static)
            $injuriesData[$teamName] = [
                'injured_players' => [],
                'total_injured' => 0
            ];

            // Margins data (static - empty for now)
            $marginsData[$teamName] = [];

            // Games data (static - upcoming games)
            $games[$teamName] = [];

            // Team stats (static - game results, 20 games)
            $teamStats[$teamName] = $this->getStaticGameStats($teamName);

            // Fetch tendencies data from database
            if (isset($nba4Record) && $nba4Record && isset($nba4Record->GData) && $nba4Record->GData) {
                $gdataDecoded = json_decode($nba4Record->GData, true);
                $tendenciesData[$teamName] = [
                    'data' => $gdataDecoded,
                    'gtendy' => $nba4Record->Gtendy ?? 'G1'
                ];
            } else {
                $tendenciesData[$teamName] = [
                    'data' => null,
                    'gtendy' => 'G1'
                ];
            }

            // Boxes data from database
            $boxesData[$teamName] = $boxes;

            // Rushing stats from database - use decoded JSON directly
            // The JSON structure: {"ppg":"1","fg_percent":"1","three_pt_percent":"1","right_3pt_percent":"1","asst":"1","topg":"1","su":"1-0","ats":"1-0","wins_2025":"68.5"}
            $rushingStatsData[$teamName] = $rushingStats ?: [
                'ppg' => '0',
                'fg_percent' => '0.0',
                'three_pt_percent' => '0',
                'right_3pt_percent' => '0',
                'asst' => '0',
                'topg' => '0',
                'su' => '0-0',
                'ats' => '0-0',
                'wins_2025' => '0'
            ];
        }

        // Four core data (static)
        $fourcore = (object)[
            'win' => 0,
            'loss' => 0,
            'profit' => 0,
            'date_week' => Carbon::now()
        ];

        $fourcorewinCount = $fourcore->win ?? 0;
        $fourcorelossCount = $fourcore->loss ?? 0;
        $fourcoreprofit = $fourcore->profit ?? 0;
        $fourcorerecordDate = \App\Support\WeekLabel::from($fourcore->date_week ?? null);

        // Static division data for Atlantic Division
        $headerWingsData = [
            'atlantic' => (object)[
                'division_name' => 'Atlantic',
                'division_full_name' => 'Atlantic Division',
                'division_rank' => '1',
                'su' => '0-0',
                'ats' => '0-0',
                'ou' => '0-0',
                'non_div_hf' => '0-0',
                'non_div_rf' => '0-0',
                'non_div_hd' => '0-0',
                'non_div_rd' => '0-0',
                'vs_divisions' => json_encode([
                    [
                        'division' => 'Central',
                        'hf' => '0-0',
                        'rf' => '0-0',
                        'hd' => '0-0',
                        'rd' => '0-0'
                    ],
                    [
                        'division' => 'Southeast',
                        'hf' => '0-0',
                        'rf' => '0-0',
                        'hd' => '0-0',
                        'rd' => '0-0'
                    ],
                    [
                        'division' => 'Northwest',
                        'hf' => '0-0',
                        'rf' => '0-0',
                        'hd' => '0-0',
                        'rd' => '0-0'
                    ]
                ])
            ]
        ];

        return view('pages.nbatouchdown-2025_reg', compact(
            'fourcorewinCount',
            'fourcorelossCount',
            'fourcorerecordDate',
            'fourcoreprofit',
            'weatherData',
            'injuriesData',
            'marginsData',
            'games',
            'teamStats',
            'tendenciesData',
            'boxesData',
            'rushingStatsData',
            'headerWingsData',
            'daysOfWeekData',
            'bypassAuth'
        ));
    }

    private function getStaticGameStats($teamName)
    {
        $baseDate = Carbon::parse('2024-10-22');
        $games = [];

        // Map team names to team IDs for database lookup
        $teamIds = [
            'ATLANTA-HAWKS' => 476,
            'BOSTON-CELTICS' => 469,
            'BROOKLYN-NETS' => 466,
            'CHICAGO-BULLS' => 477,
            'CLEVELAND-CAVALIERS' => 479,
            'DENVER-NUGGETS' => 487,
            'DETROIT-PISTONS' => 473,
            'DALLAS-MAVERICKS' => 482,
            'INDIANA-PACERS' => 474,
            'MILWAUKEE-BUCKS' => 475,
            'CHARLOTTE-HORNETS' => 502,
            'HOUSTON-ROCKETS' => 481,
            'MEMPHIS-GRIZZLIES' => 486,
            'MIAMI-HEAT' => 472,
            'MINNESOTA-TIMBERWOLVES' => 483,
            'NEW-ORLEANS-PELICANS' => 480,
            'NEW-YORK-KNICKS' => 468,
            'GOLDEN-STATE-WARRIORS' => 493,
            'LOS-ANGELES-CLIPPERS' => 494,
            'LOS-ANGELES-LAKERS' => 492,
            'OKLAHOMA-CITY-THUNDER' => 503,
            'ORLANDO-MAGIC' => 470,
            'PHOENIX-SUNS' => 491,
            'PORTLAND-TRAIL-BLAZERS' => 488,
            'PHILADELPHIA-76ERS' => 471,
            'SACRAMENTO-KINGS' => 489,
            'SAN-ANTONIO-SPURS' => 484,
            'TORONTO-RAPTORS' => 478,
            'UTAH-JAZZ' => 485,
            'WASHINGTON-WIZARDS' => 467,
        ];

        // Get the team_id for database lookup
        $teamId = $teamIds[$teamName] ?? null;

        // Get current team's division (team_information) for comparison
        $currentTeamDivision = null;
        $currentTeam = null;
        try {
            if ($teamId) {
                $currentTeam = DB::table('teams')
                    ->where('id', $teamId)
                    ->first();
                $currentTeamDivision = $currentTeam->team_information ?? null;
            }
        } catch (\Exception $e) {
            // If lookup fails, division will remain null
        }

        // Try to get scheduled games from database
        $scheduledGames = [];
        try {
            if ($teamId) {
                // Get scheduled_games from nba4s table using team_id
                // nba4s.team_id = teams.id
                $nba4Record = DB::table('nba4s')
                    ->join('teams', 'nba4s.team_id', '=', 'teams.id')
                    ->where('nba4s.team_id', $teamId)
                    ->where('nba4s.game', 'today')
                    ->select('nba4s.*')
                    ->first();

                if ($nba4Record && $nba4Record->scheduled_games) {
                    $scheduledGamesJson = json_decode($nba4Record->scheduled_games, true);
                    if (is_array($scheduledGamesJson)) {
                        $scheduledGames = $scheduledGamesJson;
                    }
                }
            }
        } catch (\Exception $e) {
            // If database lookup fails, fall back to empty array
            $scheduledGames = [];
        }

        // Transform scheduled games from database format to expected format
        if (!empty($scheduledGames)) {
            foreach ($scheduledGames as $game) {
                if (!isset($game['team_id'])) {
                    continue;
                }
                // Get opponent team name
                // The game['team_id'] in JSON corresponds to teams.team_id
                $opponentTeam = DB::table('teams')
                    ->where('team_id', $game['team_id'])
                    ->first();

                $opponentName = $opponentTeam ? ($opponentTeam->team_name ?? $opponentTeam->team_fullname ?? '') : '';
                $opponentAbbreviation = $opponentTeam ? ($opponentTeam->team_abbreviation ?? '') : '';
                $opponentDivision = $opponentTeam->team_information ?? null;
                
                // Check if teams are in the same division
                $isSameDivision = ($currentTeamDivision && $opponentDivision && $currentTeamDivision === $opponentDivision);
                
                // Build opponent string based on site
                $site = $game['site'] ?? '';
                $opponent = '';
                if ($site === 'Home') {
                    // Home: "vs [ABBREVIATION]"
                    $opponent = 'vs ' . ($opponentAbbreviation ? strtoupper($opponentAbbreviation) : strtoupper($opponentName));
                } elseif ($site === 'Away') {
                    // Away: "@ [ABBREVIATION]"
                    $opponent = '@ ' . ($opponentAbbreviation ? strtoupper($opponentAbbreviation) : ucwords(strtolower($opponentName)));
                } else {
                    // Fallback if site is not specified
                    $opponent = $opponentAbbreviation ? strtoupper($opponentAbbreviation) : $opponentName;
                }
                
                // Add dot (•) if teams are in the same division
                if ($isSameDivision) {
                    $opponent .= ' •';
                }

                // Transform to expected format
                $games[] = [
                    'opponent' => $opponent,
                    'team_id' => (int)$game['team_id'],
                    'team_abbreviation' => $opponentAbbreviation,
                    'site' => $site,
                    'foe_rest' => $game['foe_rest'] ?? '',
                    'result' => $game['result'] ?? '',
                    'pf_pa' => $game['pf_pa'] ?? '',
                    'line' => $game['line'] ?? '',
                    'role' => $game['role'] ?? '',
                    'ou' => $game['ou'] ?? '',
                    'ou_result' => $game['ou_result'] ?? '',
                    'marg' => $game['marg'] ?? '',
                    'rvng' => $game['rvng'] ?? '',
                    'date' => $game['date'] ?? null,
                    'time' => $game['time'] ?? ($game['game_time'] ?? null),
                ];
            }
        }

        // Fallback to hardcoded data if no database data found
        if (empty($games)) {
        $gameData = [
            'BROOKLYN-NETS' => [
                ['opponent' => 'vs Miami',        'team_id' => 317, 'result' => 'W', 'pf_pa' => '112-108', 'line' => '-3', 'role' => 'HFL', 'ou' => '225', 'ou_result' => 'Und', 'rvng' => 'Y1'],
                ['opponent' => '@Boston',         'team_id' => 314, 'result' => 'L', 'pf_pa' => '109-121', 'line' => '5',  'role' => 'RDL', 'ou' => '235', 'ou_result' => 'Und', 'rvng' => 'N1'],
                ['opponent' => 'vs New York',     'team_id' => 313, 'result' => 'L', 'pf_pa' => '105-112', 'line' => '-1', 'role' => 'HDL', 'ou' => '226', 'ou_result' => 'Und', 'rvng' => 'N2'],
                ['opponent' => '@Toronto',        'team_id' => 323, 'result' => 'W', 'pf_pa' => '115-107', 'line' => '-2', 'role' => 'RFW', 'ou' => '227', 'ou_result' => 'Und', 'rvng' => 'Y2'],
                ['opponent' => 'vs Philadelphia', 'team_id' => 316, 'result' => 'L', 'pf_pa' => '98-110',  'line' => '-4', 'role' => 'HDL', 'ou' => '228', 'ou_result' => 'Und', 'rvng' => 'N3'],
                ['opponent' => '@Atlanta',        'team_id' => 321, 'result' => 'W', 'pf_pa' => '118-114', 'line' => '1',  'role' => 'RFW', 'ou' => '229', 'ou_result' => 'OVR', 'rvng' => 'Y3'],
                ['opponent' => 'vs Charlotte',    'team_id' => 2884,'result' => 'W', 'pf_pa' => '120-102', 'line' => '-6', 'role' => 'HFL', 'ou' => '230', 'ou_result' => 'Und', 'rvng' => 'Y4'],
                ['opponent' => '@Chicago',        'team_id' => 322, 'result' => 'L', 'pf_pa' => '103-115', 'line' => '2',  'role' => 'RDL', 'ou' => '231', 'ou_result' => 'Und', 'rvng' => 'N4'],
                ['opponent' => 'vs Indiana',      'team_id' => 319, 'result' => 'W', 'pf_pa' => '116-109', 'line' => '-5', 'role' => 'HFL', 'ou' => '232', 'ou_result' => 'Und', 'rvng' => 'Y5'],
                ['opponent' => '@Washington',     'team_id' => 312, 'result' => 'L', 'pf_pa' => '107-118', 'line' => '1',  'role' => 'RDL', 'ou' => '233', 'ou_result' => 'Und', 'rvng' => 'N5'],
                ['opponent' => 'vs Orlando',      'team_id' => 315, 'result' => 'W', 'pf_pa' => '114-106', 'line' => '-4', 'role' => 'HFL', 'ou' => '234', 'ou_result' => 'Und', 'rvng' => 'Y6'],
                ['opponent' => '@Detroit',        'team_id' => 318, 'result' => 'W', 'pf_pa' => '119-111', 'line' => '-3', 'role' => 'RFW', 'ou' => '235', 'ou_result' => 'Und', 'rvng' => 'Y7'],
                ['opponent' => 'vs Boston',       'team_id' => 314, 'result' => 'L', 'pf_pa' => '99-128',  'line' => '11', 'role' => 'HDL', 'ou' => '236', 'ou_result' => 'Und', 'rvng' => 'N6'],
                ['opponent' => '@Miami',          'team_id' => 317, 'result' => 'L', 'pf_pa' => '108-120', 'line' => '3',  'role' => 'RDL', 'ou' => '237', 'ou_result' => 'Und', 'rvng' => 'N7'],
                ['opponent' => 'vs Toronto',      'team_id' => 323, 'result' => 'W', 'pf_pa' => '122-105', 'line' => '-7', 'role' => 'HFL', 'ou' => '238', 'ou_result' => 'Und', 'rvng' => 'Y8'],
                ['opponent' => '@New York',       'team_id' => 313, 'result' => 'L', 'pf_pa' => '104-115', 'line' => '2',  'role' => 'RDL', 'ou' => '239', 'ou_result' => 'Und', 'rvng' => 'N8'],
                ['opponent' => 'vs Cleveland',    'team_id' => 324, 'result' => 'W', 'pf_pa' => '117-110', 'line' => '-5', 'role' => 'HFL', 'ou' => '240', 'ou_result' => 'Und', 'rvng' => 'Y9'],
                ['opponent' => '@Philadelphia',   'team_id' => 316, 'result' => 'L', 'pf_pa' => '106-118', 'line' => '4',  'role' => 'RDL', 'ou' => '241', 'ou_result' => 'Und', 'rvng' => 'N9'],
                ['opponent' => 'vs Milwaukee',    'team_id' => 320, 'result' => 'W', 'pf_pa' => '113-107', 'line' => '-2', 'role' => 'HFL', 'ou' => '242', 'ou_result' => 'Und', 'rvng' => 'Y10'],
                ['opponent' => '@Indiana',        'team_id' => 319, 'result' => 'L', 'pf_pa' => '104-116', 'line' => '1',  'role' => 'RDL', 'ou' => '243', 'ou_result' => 'Und', 'rvng' => 'N10'],
            ],
            'CHICAGO-BULLS' => [
                ['opponent' => '@Boston',        'team_id' => 314, 'result' => 'W', 'pf_pa' => '105-95',  'line' => '-3', 'role' => 'RFW', 'ou' => '231', 'ou_result' => 'Und', 'rvng' => 'Y1'],
                ['opponent' => 'vs Brooklyn',    'team_id' => 311, 'result' => 'W', 'pf_pa' => '112-105', 'line' => '1',  'role' => 'HFL', 'ou' => '226', 'ou_result' => 'Und', 'rvng' => 'Y2'],
                ['opponent' => 'vs Toronto',     'team_id' => 323, 'result' => 'W', 'pf_pa' => '118-100', 'line' => '-8', 'role' => 'HFL', 'ou' => '227', 'ou_result' => 'Und', 'rvng' => 'Y3'],
                ['opponent' => '@Philadelphia',  'team_id' => 316, 'result' => 'L', 'pf_pa' => '108-115', 'line' => '2',  'role' => 'RDL', 'ou' => '228', 'ou_result' => 'Und', 'rvng' => 'N1'],
                ['opponent' => 'vs Miami',       'team_id' => 317, 'result' => 'W', 'pf_pa' => '120-112', 'line' => '-4', 'role' => 'HFL', 'ou' => '229', 'ou_result' => 'OVR', 'rvng' => 'Y4'],
                ['opponent' => '@Atlanta',       'team_id' => 321, 'result' => 'L', 'pf_pa' => '110-118', 'line' => '-1', 'role' => 'RDL', 'ou' => '230', 'ou_result' => 'Und', 'rvng' => 'N2'],
                ['opponent' => 'vs New York',    'team_id' => 313, 'result' => 'W', 'pf_pa' => '115-104', 'line' => '-6', 'role' => 'HFL', 'ou' => '231', 'ou_result' => 'Und', 'rvng' => 'Y5'],
                ['opponent' => '@Cleveland',     'team_id' => 324, 'result' => 'W', 'pf_pa' => '116-109', 'line' => '-2', 'role' => 'RFW', 'ou' => '232', 'ou_result' => 'Und', 'rvng' => 'Y6'],
                ['opponent' => 'vs Detroit',     'team_id' => 318, 'result' => 'W', 'pf_pa' => '122-98',  'line' => '-9', 'role' => 'HFL', 'ou' => '233', 'ou_result' => 'Und', 'rvng' => 'Y7'],
                ['opponent' => '@Orlando',       'team_id' => 315, 'result' => 'L', 'pf_pa' => '107-114', 'line' => '1',  'role' => 'RDL', 'ou' => '234', 'ou_result' => 'Und', 'rvng' => 'N3'],
                ['opponent' => 'vs Washington',  'team_id' => 312, 'result' => 'W', 'pf_pa' => '119-105', 'line' => '-7', 'role' => 'HFL', 'ou' => '235', 'ou_result' => 'Und', 'rvng' => 'Y8'],
                ['opponent' => '@Milwaukee',     'team_id' => 320, 'result' => 'L', 'pf_pa' => '103-120', 'line' => '3',  'role' => 'RDL', 'ou' => '236', 'ou_result' => 'Und', 'rvng' => 'N4'],
                ['opponent' => 'vs Brooklyn',    'team_id' => 311, 'result' => 'W', 'pf_pa' => '115-104', 'line' => '-2', 'role' => 'HFL', 'ou' => '239', 'ou_result' => 'Und', 'rvng' => 'Y9'],
                ['opponent' => '@Boston',        'team_id' => 314, 'result' => 'L', 'pf_pa' => '102-118', 'line' => '4',  'role' => 'RDL', 'ou' => '237', 'ou_result' => 'Und', 'rvng' => 'N5'],
                ['opponent' => 'vs Philadelphia','team_id' => 316, 'result' => 'W', 'pf_pa' => '114-108', 'line' => '-3', 'role' => 'HFL', 'ou' => '238', 'ou_result' => 'Und', 'rvng' => 'Y10'],
                ['opponent' => '@Toronto',       'team_id' => 323, 'result' => 'W', 'pf_pa' => '117-110', 'line' => '-2', 'role' => 'RFW', 'ou' => '240', 'ou_result' => 'Und', 'rvng' => 'Y11'],
                ['opponent' => 'vs Indiana',     'team_id' => 319, 'result' => 'W', 'pf_pa' => '121-106', 'line' => '-5', 'role' => 'HFL', 'ou' => '241', 'ou_result' => 'Und', 'rvng' => 'Y12'],
                ['opponent' => '@Charlotte',     'team_id' => 2884,'result' => 'L', 'pf_pa' => '109-116', 'line' => '-1', 'role' => 'RDL', 'ou' => '242', 'ou_result' => 'Und', 'rvng' => 'N6'],
                ['opponent' => 'vs Cleveland',   'team_id' => 324, 'result' => 'W', 'pf_pa' => '118-107', 'line' => '-4', 'role' => 'HFL', 'ou' => '243', 'ou_result' => 'Und', 'rvng' => 'Y13'],
                ['opponent' => '@Boston',        'team_id' => 314, 'result' => 'L', 'pf_pa' => '102-118', 'line' => '4',  'role' => 'RDL', 'ou' => '244', 'ou_result' => 'Und', 'rvng' => 'N7'],
            ],
            'NEW-YORK-KNICKS' => [
                ['opponent' => '@Boston',        'team_id' => 314, 'result' => 'W', 'pf_pa' => '105-95',  'line' => '-3', 'role' => 'RFW', 'ou' => '231', 'ou_result' => 'Und', 'rvng' => 'Y1'],
                ['opponent' => 'vs Brooklyn',    'team_id' => 311, 'result' => 'W', 'pf_pa' => '112-105', 'line' => '1',  'role' => 'HFL', 'ou' => '226', 'ou_result' => 'Und', 'rvng' => 'Y2'],
                ['opponent' => 'vs Toronto',     'team_id' => 323, 'result' => 'W', 'pf_pa' => '118-100', 'line' => '-8', 'role' => 'HFL', 'ou' => '227', 'ou_result' => 'Und', 'rvng' => 'Y3'],
                ['opponent' => '@Philadelphia',  'team_id' => 316, 'result' => 'L', 'pf_pa' => '108-115', 'line' => '2',  'role' => 'RDL', 'ou' => '228', 'ou_result' => 'Und', 'rvng' => 'N1'],
                ['opponent' => 'vs Miami',       'team_id' => 317, 'result' => 'W', 'pf_pa' => '120-112', 'line' => '-4', 'role' => 'HFL', 'ou' => '229', 'ou_result' => 'OVR', 'rvng' => 'Y4'],
                ['opponent' => '@Atlanta',       'team_id' => 321, 'result' => 'L', 'pf_pa' => '110-118', 'line' => '-1', 'role' => 'RDL', 'ou' => '230', 'ou_result' => 'Und', 'rvng' => 'N2'],
                ['opponent' => 'vs Chicago',     'team_id' => 322, 'result' => 'W', 'pf_pa' => '115-104', 'line' => '-6', 'role' => 'HFL', 'ou' => '231', 'ou_result' => 'Und', 'rvng' => 'Y5'],
                ['opponent' => '@Cleveland',     'team_id' => 324, 'result' => 'W', 'pf_pa' => '116-109', 'line' => '-2', 'role' => 'RFW', 'ou' => '232', 'ou_result' => 'Und', 'rvng' => 'Y6'],
                ['opponent' => 'vs Detroit',     'team_id' => 318, 'result' => 'W', 'pf_pa' => '122-98',  'line' => '-9', 'role' => 'HFL', 'ou' => '233', 'ou_result' => 'Und', 'rvng' => 'Y7'],
                ['opponent' => '@Orlando',       'team_id' => 315, 'result' => 'L', 'pf_pa' => '107-114', 'line' => '1',  'role' => 'RDL', 'ou' => '234', 'ou_result' => 'Und', 'rvng' => 'N3'],
                ['opponent' => 'vs Washington',  'team_id' => 312, 'result' => 'W', 'pf_pa' => '119-105', 'line' => '-7', 'role' => 'HFL', 'ou' => '235', 'ou_result' => 'Und', 'rvng' => 'Y8'],
                ['opponent' => '@Milwaukee',     'team_id' => 320, 'result' => 'L', 'pf_pa' => '103-120', 'line' => '3',  'role' => 'RDL', 'ou' => '236', 'ou_result' => 'Und', 'rvng' => 'N4'],
                ['opponent' => 'vs Brooklyn',    'team_id' => 311, 'result' => 'W', 'pf_pa' => '115-104', 'line' => '-2', 'role' => 'HFL', 'ou' => '239', 'ou_result' => 'Und', 'rvng' => 'Y9'],
                ['opponent' => '@Boston',        'team_id' => 314, 'result' => 'L', 'pf_pa' => '102-118', 'line' => '4',  'role' => 'RDL', 'ou' => '237', 'ou_result' => 'Und', 'rvng' => 'N5'],
                ['opponent' => 'vs Philadelphia','team_id' => 316, 'result' => 'W', 'pf_pa' => '114-108', 'line' => '-3', 'role' => 'HFL', 'ou' => '238', 'ou_result' => 'Und', 'rvng' => 'Y10'],
                ['opponent' => '@Toronto',       'team_id' => 323, 'result' => 'W', 'pf_pa' => '117-110', 'line' => '-2', 'role' => 'RFW', 'ou' => '240', 'ou_result' => 'Und', 'rvng' => 'Y11'],
                ['opponent' => 'vs Indiana',     'team_id' => 319, 'result' => 'W', 'pf_pa' => '121-106', 'line' => '-5', 'role' => 'HFL', 'ou' => '241', 'ou_result' => 'Und', 'rvng' => 'Y12'],
                ['opponent' => '@Charlotte',     'team_id' => 2884,'result' => 'L', 'pf_pa' => '109-116', 'line' => '-1', 'role' => 'RDL', 'ou' => '242', 'ou_result' => 'Und', 'rvng' => 'N6'],
                ['opponent' => 'vs Cleveland',   'team_id' => 324, 'result' => 'W', 'pf_pa' => '118-107', 'line' => '-4', 'role' => 'HFL', 'ou' => '243', 'ou_result' => 'Und', 'rvng' => 'Y13'],
                ['opponent' => '@Boston',        'team_id' => 314, 'result' => 'L', 'pf_pa' => '102-118', 'line' => '4',  'role' => 'RDL', 'ou' => '244', 'ou_result' => 'Und', 'rvng' => 'N7'],
            ],
            'PHILADELPHIA-76ERS' => [
                ['opponent' => '@Boston',        'team_id' => 314, 'result' => 'W', 'pf_pa' => '117-116', 'line' => '5',  'role' => 'RFW', 'ou' => '230', 'ou_result' => 'OVR', 'rvng' => 'Y1'],
                ['opponent' => 'vs Brooklyn',    'team_id' => 311, 'result' => 'W', 'pf_pa' => '110-98',  'line' => '4',  'role' => 'HFL', 'ou' => '228', 'ou_result' => 'Und', 'rvng' => 'Y2'],
                ['opponent' => 'vs New York',    'team_id' => 313, 'result' => 'W', 'pf_pa' => '115-108', 'line' => '-2', 'role' => 'HFL', 'ou' => '228', 'ou_result' => 'Und', 'rvng' => 'Y3'],
                ['opponent' => '@Toronto',       'team_id' => 323, 'result' => 'L', 'pf_pa' => '105-112', 'line' => '-3', 'role' => 'RDL', 'ou' => '227', 'ou_result' => 'Und', 'rvng' => 'N1'],
                ['opponent' => 'vs Miami',       'team_id' => 317, 'result' => 'W', 'pf_pa' => '118-110', 'line' => '-4', 'role' => 'HFL', 'ou' => '229', 'ou_result' => 'Und', 'rvng' => 'Y4'],
                ['opponent' => '@Atlanta',       'team_id' => 321, 'result' => 'L', 'pf_pa' => '106-115', 'line' => '-1', 'role' => 'RDL', 'ou' => '230', 'ou_result' => 'Und', 'rvng' => 'N2'],
                ['opponent' => 'vs Boston',      'team_id' => 314, 'result' => 'W', 'pf_pa' => '114-108', 'line' => '-2', 'role' => 'HFL', 'ou' => '231', 'ou_result' => 'Und', 'rvng' => 'Y5'],
                ['opponent' => '@Chicago',       'team_id' => 322, 'result' => 'W', 'pf_pa' => '116-109', 'line' => '-3', 'role' => 'RFW', 'ou' => '232', 'ou_result' => 'Und', 'rvng' => 'Y6'],
                ['opponent' => 'vs Orlando',     'team_id' => 315, 'result' => 'W', 'pf_pa' => '120-103', 'line' => '-6', 'role' => 'HFL', 'ou' => '233', 'ou_result' => 'Und', 'rvng' => 'Y7'],
                ['opponent' => '@Detroit',       'team_id' => 318, 'result' => 'L', 'pf_pa' => '107-114', 'line' => '-2', 'role' => 'RDL', 'ou' => '234', 'ou_result' => 'Und', 'rvng' => 'N3'],
                ['opponent' => 'vs Washington',  'team_id' => 312, 'result' => 'W', 'pf_pa' => '119-105', 'line' => '-7', 'role' => 'HFL', 'ou' => '235', 'ou_result' => 'Und', 'rvng' => 'Y8'],
                ['opponent' => '@Milwaukee',     'team_id' => 320, 'result' => 'L', 'pf_pa' => '102-118', 'line' => '3',  'role' => 'RDL', 'ou' => '236', 'ou_result' => 'Und', 'rvng' => 'N4'],
                ['opponent' => 'vs Cleveland',   'team_id' => 324, 'result' => 'W', 'pf_pa' => '115-108', 'line' => '-4', 'role' => 'HFL', 'ou' => '237', 'ou_result' => 'Und', 'rvng' => 'Y9'],
                ['opponent' => '@New York',      'team_id' => 313, 'result' => 'L', 'pf_pa' => '108-114', 'line' => '-2', 'role' => 'RDL', 'ou' => '238', 'ou_result' => 'Und', 'rvng' => 'N5'],
                ['opponent' => 'vs Toronto',     'team_id' => 323, 'result' => 'W', 'pf_pa' => '122-98',  'line' => '-9', 'role' => 'HFL', 'ou' => '239', 'ou_result' => 'Und', 'rvng' => 'Y10'],
                ['opponent' => '@Brooklyn',      'team_id' => 311, 'result' => 'W', 'pf_pa' => '118-106', 'line' => '-4', 'role' => 'RFW', 'ou' => '241', 'ou_result' => 'Und', 'rvng' => 'Y11'],
                ['opponent' => 'vs Indiana',     'team_id' => 319, 'result' => 'W', 'pf_pa' => '116-104', 'line' => '-5', 'role' => 'HFL', 'ou' => '240', 'ou_result' => 'Und', 'rvng' => 'Y12'],
                ['opponent' => '@Charlotte',     'team_id' => 2884,'result' => 'L', 'pf_pa' => '109-117', 'line' => '-1', 'role' => 'RDL', 'ou' => '242', 'ou_result' => 'Und', 'rvng' => 'N6'],
                ['opponent' => 'vs Boston',      'team_id' => 314, 'result' => 'L', 'pf_pa' => '111-119', 'line' => '-3', 'role' => 'HDL', 'ou' => '243', 'ou_result' => 'Und', 'rvng' => 'N7'],
                ['opponent' => '@Miami',         'team_id' => 317, 'result' => 'W', 'pf_pa' => '114-108', 'line' => '-2', 'role' => 'RFW', 'ou' => '244', 'ou_result' => 'Und', 'rvng' => 'Y13'],
            ],
            'TORONTO-RAPTORS' => [
                ['opponent' => 'vs Boston',       'team_id' => 314, 'result' => 'L', 'pf_pa' => '105-118', 'line' => '5',  'role' => 'HDL', 'ou' => '230', 'ou_result' => 'Und', 'rvng' => 'N1'],
                ['opponent' => '@New York',       'team_id' => 313, 'result' => 'L', 'pf_pa' => '100-118', 'line' => '8',  'role' => 'RDL', 'ou' => '227', 'ou_result' => 'Und', 'rvng' => 'N2'],
                ['opponent' => 'vs Brooklyn',     'team_id' => 311, 'result' => 'L', 'pf_pa' => '107-115', 'line' => '2',  'role' => 'HDL', 'ou' => '227', 'ou_result' => 'Und', 'rvng' => 'N3'],
                ['opponent' => 'vs Philadelphia', 'team_id' => 316, 'result' => 'W', 'pf_pa' => '112-105', 'line' => '3',  'role' => 'HFL', 'ou' => '227', 'ou_result' => 'Und', 'rvng' => 'Y1'],
                ['opponent' => '@Miami',          'team_id' => 317, 'result' => 'L', 'pf_pa' => '98-115',  'line' => '4',  'role' => 'RDL', 'ou' => '228', 'ou_result' => 'Und', 'rvng' => 'N4'],
                ['opponent' => 'vs Atlanta',      'team_id' => 321, 'result' => 'W', 'pf_pa' => '114-108', 'line' => '-2', 'role' => 'HFL', 'ou' => '229', 'ou_result' => 'Und', 'rvng' => 'Y2'],
                ['opponent' => '@Chicago',        'team_id' => 322, 'result' => 'L', 'pf_pa' => '103-116', 'line' => '1',  'role' => 'RDL', 'ou' => '230', 'ou_result' => 'Und', 'rvng' => 'N5'],
                ['opponent' => 'vs Orlando',      'team_id' => 315, 'result' => 'L', 'pf_pa' => '106-114', 'line' => '-3', 'role' => 'HDL', 'ou' => '231', 'ou_result' => 'Und', 'rvng' => 'N6'],
                ['opponent' => '@Detroit',        'team_id' => 318, 'result' => 'W', 'pf_pa' => '115-107', 'line' => '-2', 'role' => 'RFW', 'ou' => '232', 'ou_result' => 'Und', 'rvng' => 'Y3'],
                ['opponent' => 'vs Washington',   'team_id' => 312, 'result' => 'L', 'pf_pa' => '102-119', 'line' => '-4', 'role' => 'HDL', 'ou' => '233', 'ou_result' => 'Und', 'rvng' => 'N7'],
                ['opponent' => '@Milwaukee',      'team_id' => 320, 'result' => 'L', 'pf_pa' => '98-120',  'line' => '5',  'role' => 'RDL', 'ou' => '234', 'ou_result' => 'Und', 'rvng' => 'N8'],
                ['opponent' => 'vs Cleveland',    'team_id' => 324, 'result' => 'W', 'pf_pa' => '111-105', 'line' => '-3', 'role' => 'HFL', 'ou' => '235', 'ou_result' => 'Und', 'rvng' => 'Y4'],
                ['opponent' => '@New York',       'team_id' => 313, 'result' => 'L', 'pf_pa' => '110-117', 'line' => '2',  'role' => 'RDL', 'ou' => '240', 'ou_result' => 'Und', 'rvng' => 'N9'],
                ['opponent' => 'vs Brooklyn',     'team_id' => 311, 'result' => 'L', 'pf_pa' => '105-122', 'line' => '7',  'role' => 'HDL', 'ou' => '238', 'ou_result' => 'Und', 'rvng' => 'N10'],
                ['opponent' => '@Philadelphia',   'team_id' => 316, 'result' => 'L', 'pf_pa' => '98-122',  'line' => '9',  'role' => 'RDL', 'ou' => '239', 'ou_result' => 'Und', 'rvng' => 'N11'],
                ['opponent' => 'vs Indiana',      'team_id' => 319, 'result' => 'W', 'pf_pa' => '116-109', 'line' => '-4', 'role' => 'HFL', 'ou' => '241', 'ou_result' => 'Und', 'rvng' => 'Y5'],
                ['opponent' => '@Charlotte',      'team_id' => 2884,'result' => 'L', 'pf_pa' => '104-113', 'line' => '1',  'role' => 'RDL', 'ou' => '242', 'ou_result' => 'Und', 'rvng' => 'N12'],
                ['opponent' => 'vs Boston',       'team_id' => 314, 'result' => 'L', 'pf_pa' => '108-124', 'line' => '6',  'role' => 'HDL', 'ou' => '243', 'ou_result' => 'Und', 'rvng' => 'N13'],
                ['opponent' => '@Orlando',        'team_id' => 315, 'result' => 'W', 'pf_pa' => '112-108', 'line' => '-1', 'role' => 'RFW', 'ou' => '244', 'ou_result' => 'Und', 'rvng' => 'Y6'],
                ['opponent' => 'vs Atlanta',      'team_id' => 321, 'result' => 'L', 'pf_pa' => '103-115', 'line' => '-3', 'role' => 'HDL', 'ou' => '245', 'ou_result' => 'Und', 'rvng' => 'N14'],
            ],
        ];

            // Use hardcoded data as fallback
            $games = $gameData[$teamName] ?? [];
        }
        
        // Use database games if available, otherwise use hardcoded data
        $teamGames = $games;

        $tipByKey = [];
        $oddsTeamId = isset($currentTeam) ? ($currentTeam->team_id ?? null) : null;
        if ($oddsTeamId && !empty($teamGames)) {
            $dateValues = [];
            foreach ($teamGames as $g) {
                if (!empty($g['date'])) {
                    try {
                        $dateValues[] = Carbon::parse($g['date'])->format('Y-m-d');
                    } catch (\Exception $e) {
                        // skip unparseable dates
                    }
                }
            }
            if (!empty($dateValues)) {
                $from = Carbon::parse(min($dateValues))->startOfDay();
                $to = Carbon::parse(max($dateValues))->endOfDay();
                $oddsTips = DB::table('odds as self')
                    ->join('odds as foe', function ($join) {
                        $join->on('self.event_id', '=', 'foe.event_id')
                            ->whereColumn('self.team_id', '!=', 'foe.team_id');
                    })
                    ->where('self.team_id', $oddsTeamId)
                    ->whereBetween('self.event_datetime_input', [$from, $to])
                    ->select('self.event_datetime_input', 'foe.team_id as foe_team_id')
                    ->get();
                foreach ($oddsTips as $tip) {
                    if (empty($tip->event_datetime_input)) {
                        continue;
                    }
                    $tipAt = Carbon::parse($tip->event_datetime_input);
                    $key = $tipAt->format('Y-m-d') . ':' . (int) $tip->foe_team_id;
                    $tipByKey[$key] = $tipAt;
                }
            }
        }

        $result = [];

        // Build logo map from teams table (NBA league_id = 3, sport_id = 2)
        $teams = DB::table('teams')
            ->where('league_id', 3)
            ->where('sport_id', 2)
            ->get();

        // Map for resolving logos by team_id
        $logoById = [];  // keyed by team_id

        foreach ($teams as $team) {
            $logoPath = '/' . ltrim($team->logo ?? '', '/');

            if (!empty($team->team_id)) {
                $logoById[(int)$team->team_id] = $logoPath;
            }
        }

        foreach ($teamGames as $index => $game) {
            // Get date from JSON data if available, otherwise calculate from base date
            if (!empty($game['date'])) {
                try {
                    $gameDate = Carbon::parse($game['date']);
                } catch (\Exception $e) {
                    $gameDate = $baseDate->copy()->addDays($index * 2);
                }
            } else {
            $gameDate = $baseDate->copy()->addDays($index * 2);
            }
            
            // Get ROLE (e.g., "HFL" = Home Favorite Loss, "RDL" = Road Dog Loss, "RFW" = Road Favorite Win)
            $role = $game['role'] ?? '';

            // Determine role icon image (money for wins, trash for losses, noimage for no result)
            $roleIcon = 'noimage.png';
            if (isset($game['result']) && $game['result'] !== '') {
                if ($game['result'] === 'L') {
                    $roleIcon = 'trash.png';
                } elseif ($game['result'] === 'W') {
                    $roleIcon = 'money.png';
                }
            }

            // Determine opponent logo using team_id from game data
            $opponentTeamId = isset($game['team_id']) ? (int)$game['team_id'] : null;

            $teamLogo = null;

            // Use team_id if available and mapped
            if ($opponentTeamId && isset($logoById[$opponentTeamId])) {
                $teamLogo = $logoById[$opponentTeamId];
            }
            
            // Format OU result - show last 2 digits, some with apostrophe
                      // Format OU result - show 3 digits, some with apostrophe
            $ouNumber = $game['ou'] ?? ''; 
            $ouResult = ($ouNumber ? $ouNumber . ' ' : '') . ($game['ou_result'] ?? '');

            $tipAt = null;
            if (!empty($game['time'])) {
                try {
                    $tipAt = Carbon::parse($gameDate->format('Y-m-d') . ' ' . $game['time']);
                } catch (\Exception $e) {
                    $tipAt = null;
                }
            }
            if (!$tipAt && $gameDate->format('H:i') !== '00:00') {
                $tipAt = $gameDate->copy();
            }
            $oppId = isset($game['team_id']) ? (int) $game['team_id'] : 0;
            $tipKey = $gameDate->format('Y-m-d') . ':' . $oppId;
            if (!$tipAt && isset($tipByKey[$tipKey])) {
                $tipAt = $tipByKey[$tipKey];
            }
            $gameTimeLabel = $tipAt ? strtolower($tipAt->format('g:ia')) : '';
            $gameTimeLabel = preg_replace('/m$/', '', $gameTimeLabel);
            
            $result[] = (object)[
                'team_name' => $game['opponent'] ?? '',
                'team_abbreviation' => $game['team_abbreviation'] ?? '',
                'site' => $game['site'] ?? '',
                'foe_rest' => $game['foe_rest'] ?? '',
                'marg' => $game['marg'] ?? '',
                'rvng' => $game['rvng'] ?? '',
                'created_at' => $gameDate,
                'game_date' => $gameDate,
                'game_time' => $gameTimeLabel,
                'straight_up_result' => $game['result'],
                'points_summary' => $game['pf_pa'],
                'game_line' => $game['line'],
                'role_code' => $role,
                'role_icon' => $roleIcon,
                'team_logo' => $teamLogo,
                'over_under_result' => $ouResult,
            ];
        }

        return $result;
    }
}
