<?php

/**
 * API paths and OAuth URI — read via config() so values survive `php artisan config:cache`
 * (env() returns null in application code when config is cached).
 */
return [

    'auth_token_uri' => env('AUTH_TOKEN_URI', 'oauth/token'),

    'get_current_lines' => env('GET_CURRENT_LINES', 'api/sportsdata/current_lines'),
    'get_current_lines_all_books' => env('GET_CURRENT_LINES_ALL_BOOKS', 'api/sportsdata/current_lines_all_books'),
    'get_open_lines' => env('GET_OPEN_LINES', 'api/sportsdata/open_lines'),
    'get_open_lines_all_books' => env('GET_OPEN_LINES_ALL_BOOKS', 'api/sportsdata/open_lines_all_books'),
    'get_close_lines' => env('GET_CLOSE_LINES', 'api/sportsdata/close_lines'),
    'get_sport_score' => env('GET_SPORT_SCORE', 'api/sportsdata/scores'),

];
