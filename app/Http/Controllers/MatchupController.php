<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use App\Models\Teams;
use App\Models\Odds;




class MatchupController extends Controller
{
    public function index(){
        $targetUrl = 'http://test.sdxperts.com/api/get_matchuphelper';
        // $targetUrl = 'http://18.235.249.51/sportsdata-experts/api/get_matchuphelper' ;
        
        // Use Laravel's HTTP client to fetch data
        $response = Http::get($targetUrl);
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

    // $team = Teams::where('team_id', $id)->first();
            // Access the database using the DB facade
            $team = Teams::from('teams as t1')
            ->join('teams as t2', 't1.team_id', '<>', 't2.team_id')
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
            ])
            ->first();
        dd($team);
            // Process the result or perform any database-related logic
            return $team;

}
public function getLines($id, $rot)
{
    $team = Odds::where('event_id', $id)
    ->where('rot', $rot) // Assuming there's a 'rotation' column
    ->first();
            // Access the database using the DB facade
         
    
            // Process the result or perform any database-related logic
            return $team;
}
      
    }

