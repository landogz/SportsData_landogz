<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Picks page database connection
    |--------------------------------------------------------------------------
    |
    | Separate from the main Laravel DB. Requires SPORTS_DB_* variables in .env.
    | Do not point this at sportsdatadb — picks2 and ecappers live in sports_db.
    |
    */

    'connection' => env('PICKS_DB_CONNECTION', 'sports_db'),

    'required_database' => env('SPORTS_DB_DATABASE', 'sports_db'),

    'required_tables' => ['picks2', 'ecappers'],

];
