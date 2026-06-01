<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Odds / SportsData API (RequestResponse + oddsscores:store)
    |--------------------------------------------------------------------------
    |
    | Use config() in app code — not env() — so `php artisan config:cache` works
    | in production. Missing AUTH_TOKEN_URI caused POST to host root (405).
    |
    */
    'enabled' => env('ODDS_API_ENABLED', true),

    // ?: not env(..., default) — empty AUTH_TOKEN_URI in .env must not cache as '' (POST to host root / 405).
    'auth_token_uri' => env('AUTH_TOKEN_URI') ?: 'oauth/token',

    'current_lines' => env('GET_CURRENT_LINES') ?: 'api/sportsdata/current_lines',

    'current_lines_all_books' => env('GET_CURRENT_LINES_ALL_BOOKS') ?: 'api/sportsdata/current_lines_all_books',

    'open_lines' => env('GET_OPEN_LINES') ?: 'api/sportsdata/open_lines',

    'open_lines_all_books' => env('GET_OPEN_LINES_ALL_BOOKS') ?: 'api/sportsdata/open_lines_all_books',

    'close_lines' => env('GET_CLOSE_LINES') ?: 'api/sportsdata/close_lines',

    'sport_scores' => env('GET_SPORT_SCORE') ?: 'api/sportsdata/scores',

    'degraded_message' => 'Live data temporarily unavailable',

    'alert_on_auth_failure' => env('ODDS_API_ALERT_AUTH_FAILURE', false),
];
