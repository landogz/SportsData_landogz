<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Picks page database connection
    |--------------------------------------------------------------------------
    |
    | Separate from the main Laravel DB. Set SPORTS_DB_* in .env.
    | Quote passwords that contain special characters, e.g. SPORTS_DB_PASSWORD="..."
    |
    | Production example (Eric 2026-06-22):
    |   SPORTS_DB_HOST=sportsdatadb-1....rds.amazonaws.com
    |   SPORTS_DB_DATABASE=sportsdatadb
    |   SPORTS_DB_USERNAME=sddb_picks
    |
    | Legacy picksite direct (if app server is on same network):
    |   SPORTS_DB_HOST=10.0.0.120
    |   SPORTS_DB_PORT=9306
    |   SPORTS_DB_DATABASE=sports
    |
    */

    'connection' => env('PICKS_DB_CONNECTION', 'sports_db'),

    'required_database' => env('SPORTS_DB_DATABASE', 'sportsdatadb'),

    'required_tables' => ['picks2', 'ecappers'],

];
