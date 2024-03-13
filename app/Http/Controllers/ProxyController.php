<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use App\Models\Teams;

class ProxyController extends Controller
{
    public function fetchData()
    {
        $targetUrl = 'http://18.235.249.51/sportsdata-experts/api/get_featured?req_from=odds';
        
        // Use Laravel's HTTP client to fetch data
        $response = Http::get($targetUrl);

        // Check if the request was successful (status code 2xx)
        if ($response->successful()) {
            // Decode JSON data into PHP array
            $decodedData = $response->json();
            
            // // Access data in the array
            // $home = $decodedData['home'];
            // $away = $decodedData['away'];

            // You can return the data or perform additional actions as needed
       
            return $decodedData;
        } else {
            // Handle request failure
            return response()->json(['error' => 'Failed to fetch data'], $response->status());
        }
    }
    public function get_logo($id)
    {
        $team = Teams::where('team_id', $id)->first();
            // Access the database using the DB facade
         
    
            // Process the result or perform any database-related logic
            return $team;
        
    }
    public function fetchMatchHelper()
    {
        $targetUrl = 'http://test.sdxperts.com/api/get_matchuphelper';
        $datas = [];
        // Use Laravel's HTTP client to fetch data
        $response = Http::get($targetUrl);

        // Check if the request was successful (status code 2xx)
        if ($response->successful()) {
            // Decode JSON data into PHP array
            $decodedData = $response->json();
            dd($decodedData);
            // // Access data in the array
            // $home = $decodedData['home'];
         // $home = $decodedData['home'];
         foreach ($decodedData as $timestampKey => $timestampData) {
            echo "Data for timestamp $timestampKey: \n";
     
            // Access specific details within a timestamp
            $teamName = $timestampData['tTeamName'] ?? 'N/A';
            $teamID = $timestampData['iTeamID'] ?? 'N/A';
            $foeName = $timestampData['tFoeName'] ?? 'N/A';
            $eventDate = $timestampData['dEventDate'] ?? 'N/A';
      
            $length = strlen($timestampKey);
           
            // Splice 3 characters from the end
            $splicedString = substr($timestampKey, 0, $length - 3);
            $lastThreeCharacters = substr($timestampKey, -3);
            echo $splicedString;
            echo "Team Name: $teamName\n";
            echo "Team ID: $teamID\n";

            echo "Foe Name: $foeName\n";
            echo "Foe Name: $lastThreeCharacters\n";
            $logo = $this->get_logo($teamID);
            // dd($team);
            // echo "team Name" . $team['team_fullname'];
            echo "Event Date: $eventDate\n\n <br>"; 
            $datas[] = [
				"teamName" => $teamName,
				"teamID" => $teamID,
				"foeName" =>  $foeName,
				"eventDate" =>$eventDate,
             
             
				"logo" => $logo['logo'] 
					];
           
        }
        dd($datas);
        } else {
            // Handle request failure
            return response()->json(['error' => 'Failed to fetch data'], $response->status());
        }
    }
}
