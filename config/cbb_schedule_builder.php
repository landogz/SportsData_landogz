<?php

return [
    'teams_path' => storage_path('app/cbb-schedule-builder/CB_Teams.txt'),

    /*
    | Seeded 17 major betting conferences (Marc can refine via UI).
    | Unselected by default: ASC, HOR, IVY.
    */
    'default_conferences' => [
        'ACC', 'B10', 'B12', 'SEC', 'BES', 'AAC', 'A10', 'MWC', 'P10',
        'WCC', 'MVC', 'MAC', 'USA', 'CAA', 'SBT', 'BWS', 'MA',
    ],

    'all_conferences' => [
        'A10', 'AAC', 'ACC', 'ASC', 'B10', 'B12', 'BES', 'BWS', 'CAA',
        'HOR', 'IVY', 'MA', 'MAC', 'MVC', 'MWC', 'P10', 'SBT', 'SEC', 'USA', 'WCC',
    ],

    'export_header' => [
        'Team', 'Foe', 'Date', 'Site', 'Line', 'OULine', 'TScore', 'FScore',
        'TConf', 'FConf', 'RVNG', 'Key',
    ],

    'espn' => [
        'scoreboard' => 'https://site.api.espn.com/apis/site/v2/sports/basketball/mens-college-basketball/scoreboard',
        'summary' => 'https://site.api.espn.com/apis/site/v2/sports/basketball/mens-college-basketball/summary',
        'user_agent' => 'sportsdata-odds-cbb-schedule-builder/1.0',
        'timeout' => 45,
    ],
];
