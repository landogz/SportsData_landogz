<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use App\Models\Teams;
use Illuminate\Support\Facades\DB;

class ProxyController extends Controller
{
    /** Card sets the featured API exposes. Anything else falls back to recent. */
    private const FEATURED_STATUSES = ['recent', 'previous'];

    /*
     * Featured endpoint lives in config/picks.php (sdxperts_api_base /
     * featured_api_url). Stay on v1 (get_featured): the v2 endpoint answers
     * {"error":"No featured found"} even with req_from=odds, so pointing here
     * at v2 blanks the /home marquee.
     */

    public function fetchData(Request $request)
    {
        // ?status=recent (default) | previous — whitelisted so the value can't be
        // used to reshape the upstream query string.
        $status = strtolower(trim((string) $request->query('status', 'recent')));
        if (! in_array($status, self::FEATURED_STATUSES, true)) {
            $status = 'recent';
        }

        // Endpoint is config-driven (config/picks.php). picks.featured_api_url
        // (FEATURED_API_URL) overrides the full URL; otherwise it's built from
        // picks.sdxperts_api_base (SDXPERTS_API_BASE).
        // req_from is functional -- the API varies its response on it, so keep it.
        $base = rtrim((string) (config('picks.featured_api_url')
            ?: config('picks.sdxperts_api_base').'/api/get_featured'), '?&');
        $targetUrl = $base.'?req_from=odds&status='.$status;

        // Use Laravel's HTTP client to fetch data. Timeout matters: this runs on
        // a public page, and without one an unreachable API stalls the request.
        $response = Http::timeout((int) config('picks.api_timeout', 8))->get($targetUrl);

        // Check if the request was successful (status code 2xx)
        if ($response->successful()) {
            // Decode JSON data into PHP array
            $decodedData = $response->json();

            // The upstream answers 200 with {"error": "..."} when it has no
            // cards for this status. Surface that instead of handing the page a
            // body it will read as response[0] and render blank.
            if (is_array($decodedData) && isset($decodedData['error'])) {
                return response()->json([
                    'error' => $decodedData['error'],
                    'status' => $status,
                    'endpoint' => $base,
                ], 502);
            }

            // Resolve each team's logo from the local `teams` table (by team_id),
            // falling back to the external API's folder+image path when a team
            // isn't present locally (e.g. CFL teams not imported).
            if (is_array($decodedData)) {
                foreach ($decodedData as &$item) {
                    if (is_array($item)) {
                        $this->attachTeamLogos($item);
                    }
                }
                unset($item);
            }

            return $decodedData;
        } else {
            // Handle request failure
            return response()->json(['error' => 'Failed to fetch data'], $response->status());
        }
    }

    /**
     * Inject *_logo fields into a get_featured record, resolving each slot's
     * logo from teams.logo by team_id. Adds: mainAwayLogo, mainHomeLogo,
     * away1Logo..away4Logo, home1Logo..home4Logo — each a web path like
     * "/img/mlblogo/PHI.png". Falls back to the legacy "/img/{folder}{image}"
     * construction from the external response when no local team is found.
     */
    private function attachTeamLogos(array &$item): void
    {
        // newField => [team_id field, fallback folder field, fallback image field]
        $slots = [
            'mainAwayLogo' => ['main_away_team_id',     'location', 'awayImage'],
            'mainHomeLogo' => ['main_home_team_id',     'location', 'homeImage'],
            'away1Logo'    => ['sdxteam1_away_team_id', 'loc1', 'team1awayImage'],
            'home1Logo'    => ['sdxteam1_home_team_id', 'loc1', 'team1homeImage'],
            'away2Logo'    => ['sdxteam2_away_team_id', 'loc2', 'team2awayImage'],
            'home2Logo'    => ['sdxteam2_home_team_id', 'loc2', 'team2homeImage'],
            'away3Logo'    => ['sdxteam3_away_team_id', 'loc3', 'team3awayImage'],
            'home3Logo'    => ['sdxteam3_home_team_id', 'loc3', 'team3homeImage'],
            'away4Logo'    => ['sdxteam4_away_team_id', 'loc4', 'team4awayImage'],
            'home4Logo'    => ['sdxteam4_home_team_id', 'loc4', 'team4homeImage'],
        ];

        // One query for every team_id referenced in this record.
        $teamIds = [];
        foreach ($slots as [$idField]) {
            if (! empty($item[$idField])) {
                $teamIds[] = (int) $item[$idField];
            }
        }

        $logos = $teamIds
            ? DB::table('teams')->whereIn('team_id', array_unique($teamIds))->pluck('logo', 'team_id')
            : collect();

        foreach ($slots as $newField => [$idField, $folderField, $imageField]) {
            $teamId = isset($item[$idField]) ? (int) $item[$idField] : 0;
            $logo   = $teamId ? ($logos[$teamId] ?? null) : null;

            if (! empty($logo)) {
                // teams.logo is stored relative to public/ e.g. "img/mlblogo/PHI.png".
                $item[$newField] = '/' . ltrim($logo, '/');
            } else {
                // Fallback to the external API's path pieces (unchanged behaviour).
                $folder = $item[$folderField] ?? '';
                $image  = $item[$imageField] ?? '';
                $item[$newField] = '/img/' . $folder . $image;
            }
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
                ->where(function ($query) use ($today, $todayFormatted) {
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
}
