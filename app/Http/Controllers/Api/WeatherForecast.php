<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Teams;
use App\Models\Injuries;
use Illuminate\Support\Facades\DB;



class WeatherForecast extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function weather(Request $request, $id)
    {

     $fetchid = DB::table('odds as odds1')
    ->leftJoin('odds as odds2', 'odds1.event_id', '=', 'odds2.event_id')
    ->where('odds1.team_id', $id) // team must be in this game (home or away)
    ->where('odds2.side', 'HOME') // only fetch the HOME record
    ->whereDate('odds2.event_datetime_input', '>=', Carbon::today()) // today or future
    ->select('odds2.*') // get home side info
    ->orderBy('odds2.event_datetime_input', 'asc')
    ->first();
    if (!$fetchid) {
    return response()->json([
        'error' => 'No upcoming game found for this team.'
    ], 404);
}

        $team = Teams::where('team_id', $fetchid->team_id)->firstOrFail();
        $lat = $team->lat;
        $lon = $team->long;
        $dome = $team->dome;

        // Step 1: Get point metadata
        $point = Http::withHeaders([
            'User-Agent' => 'MyLaravelApp (me@example.com)',
        ])->get("https://api.weather.gov/points/{$lat},{$lon}")->json();

        $forecastUrl = $point['properties']['forecastHourly'] ?? null;
        $forecastUrl2 = $point['properties']['forecast'] ?? null;
        

        if (!$forecastUrl) {
            return response()->json(['error' => 'Forecast URL not found'], 500);
        }

        // Step 2: Get forecast
        $forecast = Http::withHeaders([
            'User-Agent' => 'MyLaravelApp (me@example.com)',
        ])->get($forecastUrl)->json();
        $forecast2 = Http::withHeaders([
            'User-Agent' => 'MyLaravelApp (me@example.com)',
        ])->get($forecastUrl2)->json();

        $periods = $forecast['properties']['periods'] ?? [];
        $periods2 = $forecast2['properties']['periods'] ?? [];

        // Step 3: Check for event_date
        $eventDate = $fetchid->event_datetime_input;
         
//this is for live
    // if ($eventDate) {
    //     try {
    //         $dt = new \DateTime($eventDate);
    //         $dt->setTimezone(new \DateTimeZone('-04:00'));
    //         $eventDateFormatted = $dt->format('Y-m-d\TH:i:sP');
    //     } catch (\Exception $e) {
    //         return response()->json(['error' => 'Invalid date format'], 400);
    //     }
    // } else {
    //     $eventDateFormatted = null; // or fallback default
    // }

       if ($eventDate) {
    $gameTime   = Carbon::parse($eventDate);
    $startOfDay = $gameTime->copy()->startOfDay();

    // Hourly: match the period that contains the exact kickoff time
    $periods = collect($periods)->filter(function ($period) use ($gameTime) {
        $pStart = Carbon::parse($period['startTime']);
        $pEnd   = Carbon::parse($period['endTime']);
        return $gameTime->between($pStart, $pEnd);
    })->values();

    // If exact hour not in forecast window (game > 7 days out), fall back to same day
    if ($periods->isEmpty()) {
        $periods = collect($forecast['properties']['periods'] ?? [])->filter(function ($period) use ($startOfDay) {
            return Carbon::parse($period['startTime'])->isSameDay($startOfDay);
        })->values();
    }

    // Daily forecast: match the period whose day contains the game date
    $periods2 = collect($periods2)->filter(function ($period2) use ($startOfDay) {
        $pStart2 = Carbon::parse($period2['startTime']);
        $pEnd2   = Carbon::parse($period2['endTime']);
        return $startOfDay->between($pStart2, $pEnd2);
    })->values();
    }

       $shortForecast = $periods[0]['shortForecast'] ?? null;
       $temperature =  $periods[0]['temperature'] ?? null;
       $detailedForecast =  $periods2[0]['detailedForecast']?? null;
       $rainChance =  $periods[0]['probabilityOfPrecipitation']['value']?? null;
       $windSpeed = $periods[0]['windSpeed']?? null;
       $windDirection = $periods[0]['windDirection']?? null;
       $time = $eventDate;
       $icon = '';
         switch (true) {
            case str_contains($shortForecast, 'Patchy Fog then Partly Sunny'):
                $icon = 'fog.png';
                 break;
            case str_contains($shortForecast, 'Rain Showers'):
            case str_contains($shortForecast, 'Showers Likely'):
            case str_contains($shortForecast, 'Chance Rain Showers'):
            case str_contains($shortForecast, 'Slight Chance Rain Showers'):
                $icon = 'rain.png';
                break;

            case str_contains($shortForecast, 'Thunderstorms'):
                $icon = 'thunder.png';
                 break;
            case str_contains($shortForecast, 'Partly Sunny'):
                $icon = 'haze.png';
                 break;
            case str_contains($shortForecast, 'Sunny'):
                $icon = 'sunny.png';
                 break;
            case str_contains($shortForecast, 'Cloudy'):
                $icon = 'cloudy.png';
                 break;
            case str_contains($shortForecast, 'Partly Clear'):
                $icon = 'partlyClear.png';
                 break;
            case str_contains($shortForecast, 'Patchy Fog'):
                $icon = 'fog.png';
                 break;
            case str_contains($shortForecast, 'Clear'):
                $icon = 'clear.png';
                 break;
            case str_contains($shortForecast, 'Fog'):
                $icon = 'fog.png';
                 break;
            case str_contains($shortForecast, 'Snow'):
                $icon = 'snow.png';
                 break;
            case str_contains($shortForecast, 'Sleet'):
            case str_contains($shortForecast, 'Freezing'):
            case str_contains($shortForecast, 'Ice'):
                $icon = 'sleet.png';
                 break;
            case str_contains($shortForecast, 'Haze'):
                $icon = 'haze.png';
                 break;
            case str_contains($shortForecast, 'Smoke'):
                $icon = 'smoke.png';
                 break;
            case str_contains($shortForecast, 'Dust'):
                $icon = 'dust.png';
                 break;
            case str_contains($shortForecast, 'Sand'):
                $icon = 'sand.png';
                 break;
            case str_contains($shortForecast, 'Windy'):
            case str_contains($shortForecast, 'Breezy'):
                $icon = 'wind.png';
                 break;
            default:
                $icon = 'default.png';
                 break;
        }
        if($team->dome == 1)
        {
           return response()->json([
            'team'     => $team->team_name,
            'city'     => $point['properties']['relativeLocation']['properties']['city'] ?? null,
            'state'    => $point['properties']['relativeLocation']['properties']['state'] ?? null,
            'weatherIcon' =>'/img/weather/dome.png',
            'shortForecast' => 'Controlled weather',
            'detailedForecast' => 'Controlled weather',
            'temperature' => '68°F to 72°F',
            'chanceofrain' => '0%',
            'windSpeed' => 'Controlled weather', 
            'windDirection' => 'Controlled weather',
             'time' => $time

        ]);  
        }
        else{
    return response()->json([
            'team'     => $team->team_name,
            'city'     => $point['properties']['relativeLocation']['properties']['city'] ?? null,
            'state'    => $point['properties']['relativeLocation']['properties']['state'] ?? null,
            'weatherIcon' =>'/img/weather/' . $icon,
            'shortForecast' =>$shortForecast,
            'detailedForecast' =>$detailedForecast,
            'temperature' => $temperature . '°F',
            'chanceofrain' => $rainChance . '%',
            'windSpeed' => $windSpeed, 
            'windDirection' => $windDirection,
             'time' => $time

        ]);
        }
    
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
