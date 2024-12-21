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
    public function fetchData_yesterday(Request $request)
    {
        $response = Http::get('https://www.playbooksports.com/sdexperts/api.php', [
            'timeframe' => 'yesterday'
        ]);

        return response()->json($response->json());
    }
    public function fetchData_7(Request $request)
    {
        $response = Http::get('https://www.playbooksports.com/sdexperts/api.php', [
            'timeframe' => 'last_7_days'
        ]);

        return response()->json($response->json());
    }
    public function fetchData_30(Request $request)
    {
        $response = Http::get('https://www.playbooksports.com/sdexperts/api.php', [
            'timeframe' => 'last_30_days'
        ]);

        return response()->json($response->json());
    }
    public function fetchData_all(Request $request)
    {
        $response = Http::get('https://www.playbooksports.com/sdexperts/api.php', [
            'timeframe' => 'overall'
        ]);

        return response()->json($response->json());
    }
}
