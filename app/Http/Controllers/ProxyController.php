<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use App\Models\Teams;
use Illuminate\Support\Facades\DB;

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
    public function fetchTodayGames(Request $request)
    {
        try {
            // Get sport_id and league_id from query params, default to NBA
            $sportId = $request->query('sport_id', 2);
            $leagueId = $request->query('league_id', 3);

            // Format today's date in multiple formats to try matching the database
            $today = date('Y-m-d');
            $todayFormatted = date('l, F jS, Y');
            
            \Log::info("Searching for games on dates: $today and $todayFormatted, sport_id: $sportId, league_id: $leagueId");

            // Query the odds table for today's games with team information
            $games = DB::table('odds')
                ->join('teams', 'odds.team_id', '=', 'teams.team_id')
                ->where('odds.sport_id', $sportId)
                ->where('odds.league_id', $leagueId)
                ->where(function($query) use ($today, $todayFormatted) {
                    $query->where('odds.event_date', $today)
                          ->orWhere('odds.event_date', $todayFormatted);
                })
                ->select('odds.*', 'teams.team_abbreviation', 'teams.team_name', 'teams.logo')
                ->orderBy('odds.event_id')
                ->get();

            // Debug: Log the query results
            \Log::info('Found ' . count($games) . ' games');
            if (count($games) === 0) {
                \Log::info('No games found for dates: ' . $today . ' or ' . $todayFormatted);
                // Let's check what dates are actually in the database
                $availableDates = DB::table('odds')
                    ->where('sport_id', $sportId)
                    ->where('league_id', $leagueId)
                    ->distinct()
                    ->pluck('event_date');
                \Log::info('Available dates in database: ' . $availableDates->join(', '));
                
                return response()->json([
                    'success' => true,
                    'games' => [],
                    'date' => $todayFormatted,
                    'message' => 'No games found for today'
                ]);
            }

            // Group games by event_id
            $groupedGames = [];
            foreach ($games as $game) {
                $groupedGames[$game->event_id][] = $game;
            }

            // Format the games for display
            $formattedGames = [];
            foreach ($groupedGames as $eventId => $gamePair) {
                if (count($gamePair) === 2) {
                    $awayTeam = $gamePair[0]->side === 'AWAY' ? $gamePair[0] : $gamePair[1];
                    $homeTeam = $gamePair[0]->side === 'HOME' ? $gamePair[0] : $gamePair[1];

                    $formattedGames[] = [
                        'event_id' => $eventId,
                        'away_team' => [
                            'rot' => $awayTeam->rot,
                            'abbr' => $awayTeam->team_abbreviation,
                            'name' => $awayTeam->team_name,
                            'logo' => $awayTeam->logo,
                            'spread' => $awayTeam->game,
                            'total' => $awayTeam->ov_un,
                            'time' => $awayTeam->time_formatted
                        ],
                        'home_team' => [
                            'rot' => $homeTeam->rot,
                            'abbr' => $homeTeam->team_abbreviation,
                            'name' => $homeTeam->team_name,
                            'logo' => $homeTeam->logo,
                            'spread' => $homeTeam->game,
                            'total' => $homeTeam->ov_un,
                            'time' => $homeTeam->time_formatted
                        ]
                    ];
                }
            }

            return response()->json([
                'success' => true,
                'games' => $formattedGames,
                'date' => $todayFormatted,
                'debug' => [
                    'search_date' => $todayFormatted,
                    'games_found' => count($games),
                    'formatted_games' => count($formattedGames)
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('Error in fetchTodayGames: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            return response()->json([
                'success' => false,
                'message' => 'Error fetching games: ' . $e->getMessage()
            ], 500);
        }
    }
}
