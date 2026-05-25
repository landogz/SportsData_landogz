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
            // dd( $response);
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

            if (count($games) === 0) {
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
            return response()->json([
                'success' => false,
                'message' => 'Error fetching games: ' . $e->getMessage()
            ], 500);
        }
    }
    public function fetchNextGame(Request $request)
    {
        try {
            $sportId = $request->query('sport_id', 2);
            $leagueId = $request->query('league_id', 3);
            $today = date('Y-m-d');
            $maxLookahead = 7;
            $foundGames = [];
            $eventDate = null;

            // Try today first (long-form date string to match DB, with leading zero)
            $todayLong = date('l, F dS, Y', strtotime($today));
            $games = DB::table('odds')
                ->join('teams', 'odds.team_id', '=', 'teams.team_id')
                ->where('odds.sport_id', $sportId)
                ->where('odds.league_id', $leagueId)
                ->where('odds.event_date', $todayLong)
                ->select('odds.*', 'teams.team_abbreviation', 'teams.team_name', 'teams.logo')
                ->orderBy('odds.event_id')
                ->get();
            if (count($games) > 0) {
                $eventDate = $todayLong;
                $foundGames = $games;
            } else {
                // Look ahead up to 7 days
                for ($i = 1; $i <= $maxLookahead; $i++) {
                    $dateToCheck = date('l, F dS, Y', strtotime("+$i day", strtotime($today)));
                    $games = DB::table('odds')
                        ->join('teams', 'odds.team_id', '=', 'teams.team_id')
                        ->where('odds.sport_id', $sportId)
                        ->where('odds.league_id', $leagueId)
                        ->where('odds.event_date', $dateToCheck)
                        ->select('odds.*', 'teams.team_abbreviation', 'teams.team_name', 'teams.logo')
                        ->orderBy('odds.event_id')
                        ->get();
                    if (count($games) > 0) {
                        $eventDate = $dateToCheck;
                        $foundGames = $games;
                        break;
                    }
                }
            }

            if (count($foundGames) === 0) {
                return response()->json([
                    'success' => false,
                    'games' => [],
                    'message' => 'No Games available',
                    'date' => null
                ]);
            }

            // Group games by event_id (same as fetchTodayGames)
            $groupedGames = [];
            foreach ($foundGames as $game) {
                $groupedGames[$game->event_id][] = $game;
            }

            // Format all games for the found date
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
                            'time' => $awayTeam->time_formatted,
                            'event_date' => $awayTeam->event_date
                        ],
                        'home_team' => [
                            'rot' => $homeTeam->rot,
                            'abbr' => $homeTeam->team_abbreviation,
                            'name' => $homeTeam->team_name,
                            'logo' => $homeTeam->logo,
                            'spread' => $homeTeam->game,
                            'total' => $homeTeam->ov_un,
                            'time' => $homeTeam->time_formatted,
                            'event_date' => $homeTeam->event_date
                        ]
                    ];
                }
            }

            return response()->json([
                'success' => true,
                'games' => $formattedGames,
                'date' => $eventDate
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching next game: ' . $e->getMessage(),
                'date' => null
            ], 500);
        }
    }
    public function fetchNextNflGame(Request $request)
    {
        try {
            $sportId = $request->query('sport_id', 4);
            $leagueId = $request->query('league_id', 5);
            $today = date('Y-m-d');
            $maxLookahead = 7;
            $foundGames = [];
            $eventDate = null;
            $targetDays = [1, 2, 5, 6, 7];

            // Try today first (long-form date string to match DB, with leading zero)
            $todayLong = date('l, F dS, Y', strtotime($today));
            $dayOfWeek = date('w', strtotime($today)); // 0=Sunday, 1=Monday, ..., 6=Saturday
            $mysqlDayOfWeek = $dayOfWeek == 0 ? 1 : $dayOfWeek + 1;
            if (in_array($mysqlDayOfWeek, $targetDays)) {
                $games = DB::table('odds')
                    ->join('teams', 'odds.team_id', '=', 'teams.team_id')
                    ->where('odds.sport_id', $sportId)
                    ->where('odds.league_id', $leagueId)
                    ->where('odds.event_date', $todayLong)
                    ->select('odds.*', 'teams.team_abbreviation', 'teams.team_name', 'teams.logo')
                    ->orderBy('odds.event_id')
                    ->get();
                if (count($games) > 0) {
                    $eventDate = $todayLong;
                    $foundGames = $games;
                }
            }
            if (count($foundGames) === 0) {
                // Look ahead up to 7 days
                for ($i = 1; $i <= $maxLookahead; $i++) {
                    $dateToCheck = date('l, F dS, Y', strtotime("+$i day", strtotime($today)));
                    $dayOfWeek = date('w', strtotime("+$i day", strtotime($today))); // 0=Sunday, 1=Monday, ..., 6=Saturday
                    $mysqlDayOfWeek = $dayOfWeek == 0 ? 1 : $dayOfWeek + 1;
                    if (!in_array($mysqlDayOfWeek, $targetDays)) continue;
                    $games = DB::table('odds')
                        ->join('teams', 'odds.team_id', '=', 'teams.team_id')
                        ->where('odds.sport_id', $sportId)
                        ->where('odds.league_id', $leagueId)
                        ->where('odds.event_date', $dateToCheck)
                        ->select('odds.*', 'teams.team_abbreviation', 'teams.team_name', 'teams.logo')
                        ->orderBy('odds.event_id')
                        ->get();
                    if (count($games) > 0) {
                        $eventDate = $dateToCheck;
                        $foundGames = $games;
                        break;
                    }
                }
            }
            if (count($foundGames) === 0) {
                return response()->json([
                    'success' => false,
                    'games' => [],
                    'message' => 'No Games available',
                    'date' => null
                ]);
            }
            $groupedGames = [];
            foreach ($foundGames as $game) {
                $groupedGames[$game->event_id][] = $game;
            }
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
                            'time' => $awayTeam->time_formatted,
                            'event_date' => $awayTeam->event_date
                        ],
                        'home_team' => [
                            'rot' => $homeTeam->rot,
                            'abbr' => $homeTeam->team_abbreviation,
                            'name' => $homeTeam->team_name,
                            'logo' => $homeTeam->logo,
                            'spread' => $homeTeam->game,
                            'total' => $homeTeam->ov_un,
                            'time' => $homeTeam->time_formatted,
                            'event_date' => $homeTeam->event_date
                        ]
                    ];
                }
            }
            return response()->json([
                'success' => true,
                'games' => $formattedGames,
                'date' => $eventDate
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching next NFL game: ' . $e->getMessage(),
                'date' => null
            ], 500);
        }
    }

    /**
     * Proxy for ipsports lines page. Fetches HTML server-side, rewrites HTTP→HTTPS
     * to fix mixed content, and injects <base> so relative URLs resolve. Reduces
     * console errors when embedded in cube iframe (third-party script errors still
     * run in browser but mixed content is fixed).
     */
    public function linesProxy(Request $request)
    {
        $baseUrl = 'https://www.ipsports.net/ecps/cube-content/lines/lines.php';
        $query = $request->query();
        $query = array_merge(['sport' => 'nfl', 'period' => '0'], $query);
        $targetUrl = $baseUrl . '?' . http_build_query($query);

        try {
            $response = Http::timeout(15)
                ->withOptions(['verify' => true])
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
                    'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                ])
                ->get($targetUrl);

            if (!$response->successful()) {
                return response('<p>Unable to load lines. Try again later.</p>', 502)
                    ->header('Content-Type', 'text/html; charset=UTF-8');
            }

            $html = $response->body();

            // Fix mixed content: force HTTPS for asset URLs
            $html = preg_replace('#\bhttp://(www\.(ipsports\.net|sportsoptions\.com)[^\s"\'<>]*)#i', 'https://$1', $html);

            // Strip the problematic script that throws getElementsByTagName / className errors in iframe
            $html = preg_replace('#<script[^>]*\bsrc="[^"]*combined_Obfs\.js"[^>]*>\s*</script>#is', '<!-- combined_Obfs.js stripped by proxy -->', $html);

            // Inject <base> after <head> so relative URLs (scripts, images, CSS) resolve to ipsports
            $baseTag = '<base href="https://www.ipsports.net/ecps/cube-content/lines/">';
            if (stripos($html, '<head') !== false) {
                $html = preg_replace('/<head(\s[^>]*)?>/i', '<head$1>' . $baseTag, $html, 1);
            }

            return response($html)
                ->header('Content-Type', 'text/html; charset=UTF-8');
        } catch (\Exception $e) {
            return response('<p>Proxy error: ' . htmlspecialchars($e->getMessage()) . '</p>', 502)
                ->header('Content-Type', 'text/html; charset=UTF-8');
        }
    }

    /**
     * Proxy for Expert Picks (picksite.com). Fetches HTML server-side, rewrites
     * HTTP→HTTPS for mixed content, injects <base> so relative URLs resolve.
     */
    public function expertPicksProxy(Request $request)
    {
        $targetUrl = 'https://www.picksite.com/picks';

        try {
            $response = Http::timeout(15)
                ->withOptions(['verify' => true])
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
                    'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                ])
                ->get($targetUrl);

            if (!$response->successful()) {
                return response('<p>Unable to load Expert Picks. Try again later.</p>', 502)
                    ->header('Content-Type', 'text/html; charset=UTF-8');
            }

            $html = $response->body();

            // Fix mixed content: force HTTPS for picksite and common domains
            $html = preg_replace('#\bhttp://(www\.picksite\.com[^\s"\'<>]*)#i', 'https://$1', $html);

            // Inject <base> so relative URLs resolve to picksite
            $baseTag = '<base href="https://www.picksite.com/">';
            if (stripos($html, '<head') !== false) {
                $html = preg_replace('/<head(\s[^>]*)?>/i', '<head$1>' . $baseTag, $html, 1);
            }

            return response($html)
                ->header('Content-Type', 'text/html; charset=UTF-8');
        } catch (\Exception $e) {
            return response('<p>Proxy error: ' . htmlspecialchars($e->getMessage()) . '</p>', 502)
                ->header('Content-Type', 'text/html; charset=UTF-8');
        }
    }

    /**
     * Serve expert CDN images from the same origin (avoids mixed content on HTTPS pages).
     */
    public function expertAsset(string $path)
    {
        $path = ltrim(str_replace(['..', '\\'], '', $path), '/');
        if ($path === '') {
            abort(404);
        }

        $base = rtrim(config('services.experts.base_url', 'http://18.235.249.51/sportsdata-experts'), '/');
        $response = Http::timeout(15)->get($base . '/' . $path);

        if (!$response->successful()) {
            abort(404);
        }

        $contentType = $response->header('Content-Type') ?: 'application/octet-stream';

        return response($response->body(), 200)
            ->header('Content-Type', $contentType)
            ->header('Cache-Control', 'public, max-age=86400');
    }
}
