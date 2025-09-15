<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Teams;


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
$team = Teams::where('team_id', $id)->firstOrFail();

        $lat = $team->lat;
        $lon = $team->long;

        // Step 1: Get point metadata
        $point = Http::withHeaders([
            'User-Agent' => 'MyLaravelApp (me@example.com)',
        ])->get("https://api.weather.gov/points/{$lat},{$lon}")->json();

        $forecastUrl = $point['properties']['forecast'] ?? null;

        if (!$forecastUrl) {
            return response()->json(['error' => 'Forecast URL not found'], 500);
        }

        // Step 2: Get forecast
        $forecast = Http::withHeaders([
            'User-Agent' => 'MyLaravelApp (me@example.com)',
        ])->get($forecastUrl)->json();

        $periods = $forecast['properties']['periods'] ?? [];

        // Step 3: Check for event_date
        $eventDate = $request->query('event_date');
         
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
            $startOfDay = Carbon::parse($eventDate)->startOfDay();
            $endOfDay   = Carbon::parse($eventDate)->endOfDay();

            $periods = collect($periods)->filter(function ($period) use ($startOfDay, $endOfDay) {
                $pStart = Carbon::parse($period['startTime']);
                return $pStart->between($startOfDay, $endOfDay);
            })->values();
        }

        return response()->json([
            'team'     => $team->team_name,
            'city'     => $point['properties']['relativeLocation']['properties']['city'] ?? null,
            'state'    => $point['properties']['relativeLocation']['properties']['state'] ?? null,
            'forecast' => $periods,
        ]);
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
