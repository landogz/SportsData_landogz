<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Teams;
use App\Models\Odds;





class MatchupController extends Controller
{
    public function index(){
        // Endpoint is config-driven (config/picks.php, SDXPERTS_API_BASE in .env).
        $targetUrl = config('picks.sdxperts_api_base') . '/api/get_matchuphelper';

        // Use Laravel's HTTP client to fetch data. Timeout matters: this runs on
        // a public page, and without one an unreachable API stalls the request.
        $response = Http::timeout((int) config('picks.api_timeout', 8))->get($targetUrl);
        $countNotVs = 0;
        
        // Check if the request was successful (status code 2xx)
        if ($response->successful()) {
            // Decode JSON data into PHP array
            $decodedData = $response->json();
            
            // Access data in the array
            foreach ($decodedData as $timestampKey => $timestampData) {
                $length = strlen($timestampKey);
                
                // Splice 3 characters from the end
                $splicedString = substr($timestampKey, 0, $length - 3);
                $lastThreeCharacters = substr($timestampKey, -3);
                $decodedData[$timestampKey]['event_id'] = $splicedString;
                $decodedData[$timestampKey]['rot'] = $lastThreeCharacters;
        
                // Reset countNotVs for each timestampKey
                $countNotVs = 0;
        
                foreach ($decodedData[$timestampKey]['colGameRoles'] as $role) {
                    // Count instances of game roles that do not contain "vs"
                    if (strpos($role, 'vs') === false) {
                        $countNotVs++;
                    }
                }
        
                // Assign the count to 'novs'
                $decodedData[$timestampKey]['novs'] = $countNotVs;
            }
        
        //    dd($decodedData);
            
            // You can return the data or perform additional actions as needed
            return view('pages.matchup')->with('data', $decodedData);
        } 
    }
    public function getLogo(Request $request)
{
    $id = $request->input('teamID');
    $id2 = $request->input('teamID2');
    $awayRot = $request->input('awayrot');
    $homeRot = $request->input('homerot');
    // $team = Teams::where('team_id', $id)->first();
            // Access the database using the DB facade
            $team = Teams::from('teams as t1')
            ->join('teams as t2', 't1.team_id', '<>', 't2.team_id')
            ->leftJoin('odds as o1', function ($join) use ($id, $awayRot) {
                $join->on('o1.team_id', '=', 't1.team_id')
                     ->where('o1.rot', '=', $awayRot); // Add AND condition for away_rot
            })
        
            // Join for team 2 odds using home_rot
            ->leftJoin('odds as o2', function ($join) use ($id2, $homeRot) {
                $join->on('o2.team_id', '=', 't2.team_id')
                     ->where('o2.rot', '=', $homeRot); // Add AND condition for home_rot
            })
            ->where('t1.team_id', $id)
            ->where('t2.team_id', $id2)
            ->select([
                't1.logo as team1_logo',
                't1.team_fullname as team1_name',
                't1.team_name as team1_city',
                't1.team_abbreviation as team1_abbr',
                't2.logo as team2_logo',
                't2.team_fullname as team2_name',
                't2.team_name as team2_city',
                't2.team_abbreviation as team2_abbr',
                DB::raw('COALESCE(o1.game_price, 0) as line1'),
                DB::raw('COALESCE(o2.game_price, 0) as line2'),
                DB::raw('COALESCE(o1.game, 0) as game1'),
                DB::raw('COALESCE(o2.game, 0) as game2'),
                DB::raw('COALESCE(o1.ov_un, 0) as ov_un1'),
                DB::raw('COALESCE(o2.ov_un, 0) as ov_un2'),
            ])
            ->first();
            // Process the result or perform any database-related logic
            return $team;

}
public function getLines(Request $request)
{
    $rot = $request->input('rot');

    $lines = Odds::where('rot', $rot)->first();

    if ($lines) {
        return response()->json($lines);
    } else {
        return response()->json(['message' => 'No data found'], 404);
    }
}

    public static function getCfbTeams() { return self::CFB_TEAMS; }

    private const CFB_TEAMS = [
        'texas'          => ['id' => 49,  'name' => 'Texas Longhorns',         'abbr' => 'TEX',  'conf' => 'SEC',         'helmet' => 'texas.png'],
        'penn-state'     => ['id' => 57,  'name' => 'Penn State Nittany Lions', 'abbr' => 'PSU',  'conf' => 'Big Ten',     'helmet' => 'pennstate.png'],
        'georgia'        => ['id' => 107, 'name' => 'Georgia Bulldogs',        'abbr' => 'UGA',  'conf' => 'SEC',         'helmet' => 'georgia.png'],
        'ohio-state'     => ['id' => 56,  'name' => 'Ohio State Buckeyes',     'abbr' => 'OSU',  'conf' => 'Big Ten',     'helmet' => 'ohiostate.png'],
        'clemson'        => ['id' => 35,  'name' => 'Clemson Tigers',          'abbr' => 'CLEM', 'conf' => 'ACC',         'helmet' => 'clemson.png'],
        'lsu'            => ['id' => 117, 'name' => 'LSU Tigers',              'abbr' => 'LSU',  'conf' => 'SEC',         'helmet' => 'lsu.png'],
        'miami'          => ['id' => 65,  'name' => 'Miami Hurricanes',        'abbr' => 'MIA',  'conf' => 'ACC',         'helmet' => 'miamifla.png'],
        'notre-dame'     => ['id' => 137, 'name' => 'Notre Dame Fighting Irish','abbr' => 'ND',  'conf' => 'Independent', 'helmet' => 'ndame.png'],
        'alabama'        => ['id' => 116, 'name' => 'Alabama Crimson Tide',    'abbr' => 'ALA',  'conf' => 'SEC',         'helmet' => 'alabama.png'],
        'oregon'         => ['id' => 97,  'name' => 'Oregon Ducks',            'abbr' => 'ORE',  'conf' => 'Big Ten',     'helmet' => 'oregon.png'],
        'south-carolina' => ['id' => 111, 'name' => 'South Carolina Gamecocks','abbr' => 'SC',   'conf' => 'SEC',         'helmet' => 'scarolina.png'],
        'texas-am'       => ['id' => 50,  'name' => 'Texas A&M Aggies',        'abbr' => 'TAM',  'conf' => 'SEC',         'helmet' => 'texasa&m.png'],
        'smu'            => ['id' => 133, 'name' => 'SMU Mustangs',            'abbr' => 'SMU',  'conf' => 'ACC',         'helmet' => 'smu.png'],
        'florida'        => ['id' => 108, 'name' => 'Florida Gators',          'abbr' => 'FLA',  'conf' => 'SEC',         'helmet' => 'florida.png'],
        'kansas-state'   => ['id' => 43,  'name' => 'Kansas State Wildcats',   'abbr' => 'KSU',  'conf' => 'Big 12',      'helmet' => 'kansasstate.png'],
        'michigan'       => ['id' => 59,  'name' => 'Michigan Wolverines',     'abbr' => 'MICH', 'conf' => 'Big Ten',     'helmet' => 'michigan.png'],
        'byu'            => ['id' => 121, 'name' => 'BYU Cougars',             'abbr' => 'BYU',  'conf' => 'Big 12',      'helmet' => 'byu.png'],
        'illinois'       => ['id' => 64,  'name' => 'Illinois Fighting Illini','abbr' => 'ILL',  'conf' => 'Big Ten',     'helmet' => 'illinois.png'],
        'iowa'           => ['id' => 58,  'name' => 'Iowa Hawkeyes',           'abbr' => 'IOWA', 'conf' => 'Big Ten',     'helmet' => 'iowa.png'],
        'missouri'       => ['id' => 45,  'name' => 'Missouri Tigers',         'abbr' => 'MIZ',  'conf' => 'SEC',         'helmet' => 'missouri.png'],
        'oklahoma'       => ['id' => 48,  'name' => 'Oklahoma Sooners',        'abbr' => 'OU',   'conf' => 'SEC',         'helmet' => 'oklahoma.png'],
        'auburn'         => ['id' => 113, 'name' => 'Auburn Tigers',           'abbr' => 'AUB',  'conf' => 'SEC',         'helmet' => 'auburn.png'],
        'usc'            => ['id' => 104, 'name' => 'USC Trojans',             'abbr' => 'USC',  'conf' => 'Big Ten',     'helmet' => 'usc.png'],
        'arizona-state'  => ['id' => 99,  'name' => 'Arizona State Sun Devils','abbr' => 'ASU',  'conf' => 'Big 12',      'helmet' => 'arizonast.png'],
        'ole-miss'       => ['id' => 114, 'name' => 'Ole Miss Rebels',         'abbr' => 'MISS', 'conf' => 'SEC',         'helmet' => 'mississippi.png'],
        'indiana'        => ['id' => 60,  'name' => 'Indiana Hoosiers',        'abbr' => 'IND',  'conf' => 'Big Ten',     'helmet' => 'indiana.png'],
        'texas-tech'     => ['id' => 53,  'name' => 'Texas Tech Red Raiders',  'abbr' => 'TTU',  'conf' => 'Big 12',      'helmet' => 'texastech.png'],
        'unlv'           => ['id' => 123, 'name' => 'UNLV Rebels',             'abbr' => 'UNLV', 'conf' => 'MWC',         'helmet' => 'unlv.png'],
        'memphis'        => ['id' => 77,  'name' => 'Memphis Tigers',          'abbr' => 'MEM',  'conf' => 'AAC',         'helmet' => 'memphis.png'],
        'georgia-tech'   => ['id' => 37,  'name' => 'Georgia Tech Yellow Jackets','abbr' => 'GT','conf' => 'ACC',         'helmet' => 'georgiatech.png'],
    ];

    public function cfbMatchup($slugs)
    {
        $season = request('season', date('Y'));
        $parts = explode('-vs-', $slugs);
        if (count($parts) !== 2) abort(404);

        $team1Slug = trim($parts[0]);
        $team2Slug = trim($parts[1]);

        $team1 = self::CFB_TEAMS[$team1Slug] ?? null;
        $team2 = self::CFB_TEAMS[$team2Slug] ?? null;
        if (!$team1 || !$team2) abort(404);

        $sit1 = (array) (DB::table('team_situational_records')
            ->where('team_id', $team1['id'])->where('league', 2)->first());
        $sit2 = (array) (DB::table('team_situational_records')
            ->where('team_id', $team2['id'])->where('league', 2)->first());

        $event = DB::table('upcoming_events as ue1')
            ->join('upcoming_events as ue2', function ($join) {
                $join->on('ue1.event_id', '=', 'ue2.event_id')
                     ->whereColumn('ue1.team_id', '!=', 'ue2.team_id');
            })
            ->where('ue1.team_id', $team1['id'])
            ->where('ue2.team_id', $team2['id'])
            ->where('ue1.season', $season)
            ->where('ue1.game_date', '>=', now()->subDay())
            ->select('ue1.game_date', 'ue1.line as line1', 'ue2.line as line2',
                     'ue1.ou', 'ue1.role as role1', 'ue2.role as role2',
                     'ue1.rvng as rvng1', 'ue2.rvng as rvng2')
            ->orderBy('ue1.game_date')
            ->first();

        $games1 = $this->recentGames($team1['id'], $season);
        $games2 = $this->recentGames($team2['id'], $season);

        $seoTitle = "{$team1['name']} vs {$team2['name']} ATS Matchup & Predictions {$season} | SportsData";
        $seoDesc  = "Free {$team1['name']} vs {$team2['name']} {$season} ATS matchup breakdown. Situational records, home/away ATS, favorites/dogs, tendencies, revenge spots and more at SportsData.";

        $idToSlug = [];
        foreach (self::CFB_TEAMS as $slug => $info) {
            $idToSlug[$info['id']] = $slug;
        }

        return view('pages.cfb-matchup', compact(
            'team1', 'team2', 'sit1', 'sit2', 'event',
            'games1', 'games2', 'season', 'seoTitle', 'seoDesc',
            'team1Slug', 'team2Slug', 'idToSlug'
        ));
    }

    public function cfbMatchupIndex()
    {
        $season = request('season', date('Y'));

        $matchups = DB::table('upcoming_events as ue1')
            ->join('upcoming_events as ue2', function ($join) {
                $join->on('ue1.event_id', '=', 'ue2.event_id')
                     ->whereColumn('ue1.team_id', '<', 'ue2.team_id');
            })
            ->where('ue1.season', $season)
            ->where('ue1.league', 2)
            ->where('ue1.game_date', '>=', now()->subDay())
            ->select('ue1.event_id', 'ue1.game_date',
                     'ue1.team_id as team1_id', 'ue1.team_name as team1_name', 'ue1.line as line1',
                     'ue2.team_id as team2_id', 'ue2.team_name as team2_name', 'ue2.line as line2',
                     'ue1.ou')
            ->orderBy('ue1.game_date')
            ->get();

        $idToSlug = [];
        foreach (self::CFB_TEAMS as $slug => $info) {
            $idToSlug[$info['id']] = $slug;
        }

        $seoTitle = "CFB ATS Matchups {$season} — All Games & Predictions | SportsData";
        $seoDesc  = "Browse every {$season} college football ATS matchup. Free situational records, tendencies, and predictions for all CFB games at SportsData.";

        return view('pages.cfb-matchup-index', compact('matchups', 'season', 'idToSlug', 'seoTitle', 'seoDesc'));
    }

    private function recentGames($teamId, $season, $limit = 5)
    {
        return DB::table('upcoming_events as ue1')
            ->leftJoin('upcoming_events as ue2', function ($join) {
                $join->on('ue1.event_id', '=', 'ue2.event_id')
                     ->whereColumn('ue1.team_id', '!=', 'ue2.team_id');
            })
            ->where('ue1.team_id', $teamId)
            ->where('ue1.season', $season)
            ->select('ue1.game_date', 'ue2.team_name as opponent', 'ue1.role',
                     'ue1.su', 'ue1.pf_pa', 'ue1.line', 'ue1.ou', 'ue1.rvng')
            ->orderBy('ue1.game_date')
            ->limit($limit)
            ->get();
    }

    }

