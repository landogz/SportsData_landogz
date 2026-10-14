<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Teams;
use App\Models\Injuries;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;



class WeatherForecast extends Controller
{
    /**
     * A board draws ~130 cards and each one hits this endpoint, so an
     * uncached call meant ~390 requests to api.weather.gov per page load —
     * which is what the 429s and the "Weather unavailable" cards were.
     *
     * A stadium's grid point never moves, so that lookup is cached for a
     * month. The forecast is cached for half an hour, which is finer than
     * the data actually changes.
     */
    private const POINT_TTL = 60 * 60 * 24 * 30;

    private const FORECAST_TTL = 60 * 30;

    /** Enough to be useful, short enough that a stall cannot hold a worker. */
    private const HTTP_TIMEOUT = 8;

    /**
     * api.weather.gov asks for a contact in the User-Agent and throttles
     * generic ones harder. Set WEATHER_API_CONTACT in .env.
     */
    private function agent(): string
    {
        return sprintf(
            '%s (%s)',
            config('app.name', 'SportsData Odds'),
            config('services.weather.contact', env('WEATHER_API_CONTACT', 'support@sportsdata.com'))
        );
    }

    /**
     * One cached GET against the weather service. Returns null rather than
     * throwing so a single bad stadium cannot take the card down.
     *
     * @return array<string, mixed>|null
     */
    private function wxGet(string $url, int $ttl): ?array
    {
        $key = 'wx:' . sha1($url);

        $cached = Cache::get($key);
        if (is_array($cached)) {
            return $cached;
        }

        try {
            $res = Http::withHeaders(['User-Agent' => $this->agent()])
                ->timeout(self::HTTP_TIMEOUT)
                // Laravel 8's retry() has no $throw flag — it rethrows on the
                // last attempt, which the catch below turns into a null.
                ->retry(2, 250)
                ->get($url);

            if (! $res->successful()) {
                Log::warning('weather.gov returned ' . $res->status() . ' for ' . $url);

                return null;
            }

            $json = $res->json();
        } catch (\Throwable $e) {
            Log::warning('weather.gov unreachable: ' . $e->getMessage());

            return null;
        }

        if (! is_array($json)) {
            return null;
        }

        Cache::put($key, $json, $ttl);

        return $json;
    }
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

        // 84 of the 212 CFB teams on the 2026 board have no coordinates on
        // file. Without this the URL came out as "points/," — a guaranteed
        // round trip to weather.gov for an answer that cannot exist.
        if (trim((string) $lat) === '' || trim((string) $lon) === '') {
            return response()->json([
                'error' => 'No stadium coordinates on file for ' . $team->team_name . '.',
            ], 422);
        }

        // Step 1: grid point for the stadium. Cached for a month — a stadium
        // does not move, and this was a third of every page's weather traffic.
        $point = $this->wxGet("https://api.weather.gov/points/{$lat},{$lon}", self::POINT_TTL);

        $forecastUrl = $point['properties']['forecastHourly'] ?? null;
        $forecastUrl2 = $point['properties']['forecast'] ?? null;

        if (! $forecastUrl) {
            return response()->json([
                'error' => 'Forecast unavailable for this venue right now.',
            ], 503);
        }

        // Step 2: the forecasts themselves.
        $forecast = $this->wxGet($forecastUrl, self::FORECAST_TTL) ?? [];
        $forecast2 = $forecastUrl2 ? ($this->wxGet($forecastUrl2, self::FORECAST_TTL) ?? []) : [];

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
