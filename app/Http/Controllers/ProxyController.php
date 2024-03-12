<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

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

  public function fetchData_api()
{
    $targetUrl = 'https://inmateexhange.com/run-a-script/api/';

    // Specify the headers to include in the request
    $headers = [
        'Origin' => 'http://localhost', // Add your actual origin here
        'Content-Type' => 'application/json',
    ];

    // Use Laravel's HTTP client to send a POST request with the required headers
    $response = Http::withHeaders($headers)->post($targetUrl, [
        "script" => "nhl/nhl",
        "params" => ["2024", "03", "10", "0", "0"]
    ]);

    // Check if the request was successful (status code 2xx)
    if ($response->successful()) {
        // Decode JSON data into PHP array
        $decodedData = $response->json();

        // Access data in the array
        // $home = $decodedData['home'];
        // $away = $decodedData['away'];

        // You can return the data or perform additional actions as needed
        return $decodedData;
    } else {
        // Handle request failure
        return response()->json(['error' => 'Failed to fetch data'], $response->status());
    }
}
}
