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
    | Base URL of the sportsdata-experts app, which serves the get_featured and
    | get_matchuphelper endpoints consumed by ProxyController and
    | MatchupController.
    |
    | These were hardcoded in those controllers and pointed at the retired
    | server: http://18.235.249.51/sportsdata-experts and http://test.sdxperts.com.
    | Note the path prefix is gone — the current server serves at the domain root.
    |
    | Currently the preview host; change when production is provisioned.
    | Set SDXPERTS_API_BASE in .env. No trailing slash.
    */
    'sdxperts_api_base' => rtrim(env('SDXPERTS_API_BASE', 'https://devexperts.sportsdataodds.com'), '/'),

    /*
    | Optional full-URL override for the get_featured endpoint used by
    | ProxyController::fetchData. Leave unset to build it from sdxperts_api_base.
    */
    'featured_api_url' => env('FEATURED_API_URL'),

    /*
    | Storefront catalogue (GET api/get_picks). Off by default → sample JSON.
    | Set PICKS_API_ACTIVE=true and PICKS_STOREFRONT_API_KEY when Ian turns the key on.
    */
    'storefront_api_active' => filter_var(env('PICKS_API_ACTIVE', false), FILTER_VALIDATE_BOOLEAN),
    'storefront_api_key' => env('PICKS_STOREFRONT_API_KEY', ''),
    'storefront_signing_secret' => env('PICKS_STOREFRONT_SIGNING_SECRET', ''),
    // Relative to resource_path() — tracked in git (not storage/app).
    'storefront_sample_path' => 'fixtures/picks/get_picks.sample.json',

    /*
    | Local headshot filenames under public/img/headshots/ when the API
    | omits expert_photo. Keys: ecapper_id and lowercase expert_name.
    */
    'headshots' => [
        '12' => 'jamesp.png',
        'jp' => 'jamesp.png',
        '18' => 'rvinci_sm.png',
        'rv' => 'rvinci_sm.png',
        '21' => 'cd.jpg',
        'cd' => 'cd.jpg',
    ],

    /*
    | Days to keep released PENDING picks on Today's Picks after create date
    | (grading lists by created_date; event may already have started).
    */
    'active_pending_days' => (int) env('PICKS_ACTIVE_PENDING_DAYS', 3),

];
