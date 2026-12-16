<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'donbest' => [
        'token' => env('DONBEST_TOKEN'),
        // DonBest v2: https://xml.donbest.com/v2/odds/{SPORT_ID}?token=... (not /v2/odds/{token})
        'mlb_sport_id' => env('DONBEST_MLB_SPORT_ID', '5'),
        // path_token = legacy: /v2/odds/{token}; query = default, token as ?token= (correct v2)
        'odds_url_mode' => env('DONBEST_ODDS_URL_MODE', 'query'),
    ],

    /*
    | mlb_games moneylines from internal `odds` + `teams` (SportsData), league_id 5 / sport_id 3.
    */
    'mlb' => [
        'internal_odds' => [
            'league_id'      => (int) env('MLB_INTERNAL_ODDS_LEAGUE_ID', 5),
            'sport_id'       => (int) env('MLB_INTERNAL_ODDS_SPORT_ID', 3),
            // Same book as Inmate Exchange / public odds (158). Null = no filter.
            'sportsbook_id'  => env('MLB_INTERNAL_ODDS_SPORTSBOOK_ID', 158),
            // Null = do not filter odds.type (Inmate Exchange does not filter by type).
            'type'           => env('MLB_INTERNAL_ODDS_TYPE'),
        ],
    ],

    'paypal' => [
        'client_id' => env('PAYPAL_CLIENT_ID'),
        'secret' => env('PAYPAL_SECRET'),
        'mode' => env('PAYPAL_MODE', 'sandbox'), // sandbox|live
        'webhook_id' => env('PAYPAL_WEBHOOK_ID'),
        'timeout' => (int) env('PAYPAL_TIMEOUT', 15),
        'connect_timeout' => (int) env('PAYPAL_CONNECT_TIMEOUT', 5),
    ],

];
