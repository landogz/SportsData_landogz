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

    /*
    | Database containing picks + ecappers. Defaults to SPORTS_DB_DATABASE.
    | Use when login database differs from picks data (e.g. connect to sportsdatadb,
    | but tables live in sports): SPORTS_DB_PICKS_DATABASE=sports
    */
    'data_database' => env('SPORTS_DB_PICKS_DATABASE'),

    'required_tables' => ['picks', 'ecappers'],

    /*
    | Try Sports Data API token refresh + scores on grading table load.
    | Fails silently when API host is unreachable (normal on local dev).
    */
    'auto_grade_on_load' => env('PICKS_AUTO_GRADE_ON_LOAD', true),

    /*
    | Run full grading_automation() when scores are returned (not yet ported).
    | Keep false until automation is ported from sportsdata-experts.
    */
    'run_grading_automation' => env('PICKS_RUN_GRADING_AUTOMATION', false),

    'api_timeout' => (int) env('PICKS_API_TIMEOUT', 8),

    /*
    | Days to keep released PENDING picks on Today's Picks after create date
    | (grading lists by created_date; event may already have started).
    */
    'active_pending_days' => (int) env('PICKS_ACTIVE_PENDING_DAYS', 3),

];
