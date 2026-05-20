<?php

return [
    'sport_id' => 2,
    'league_id' => 8,

    'teams' => [
        'Atlanta' => 'Atlanta Dream',
        'Chicago' => 'Chicago Sky',
        'Connecticut' => 'Connecticut Sun',
        'Indiana' => 'Indiana Fever',
        'NewYork' => 'New York Liberty',
        'Washington' => 'Washington Mystics',
        'Toronto' => 'Toronto Tempo',
        'Dallas' => 'Dallas Wings',
        'GoldenState' => 'Golden State Valkyries',
        'LasVegas' => 'Las Vegas Aces',
        'LosAngeles' => 'Los Angeles Sparks',
        'Minnesota' => 'Minnesota Lynx',
        'Phoenix' => 'Phoenix Mercury',
        'Portland' => 'Portland Fire',
        'Seattle' => 'Seattle Storm',
    ],

    'conferences' => [
        'eastern' => ['Atlanta', 'Chicago', 'Connecticut', 'Indiana', 'NewYork', 'Washington', 'Toronto'],
        'western' => ['Dallas', 'GoldenState', 'LasVegas', 'LosAngeles', 'Minnesota', 'Phoenix', 'Portland', 'Seattle'],
    ],

    'seasons' => ['2023', '2024', '2025', '2026'],

    'months' => ['May', 'Jun', 'Jul', 'Aug', 'Sep'],

    'ats_results' => ['W', 'L', 'P'],

    'abbrev' => [
        'Atlanta' => 'ATL',
        'Chicago' => 'CHI',
        'Connecticut' => 'CON',
        'Indiana' => 'IND',
        'NewYork' => 'NYL',
        'Washington' => 'WAS',
        'Toronto' => 'TOR',
        'Dallas' => 'DAL',
        'GoldenState' => 'GSV',
        'LasVegas' => 'LVA',
        'LosAngeles' => 'LAS',
        'Minnesota' => 'MIN',
        'Phoenix' => 'PHO',
        'Portland' => 'POR',
        'Seattle' => 'SEA',
    ],

    'logos' => [
        'eastern' => 'img/eastern_logo_wnba.png',
        'western' => 'img/western_logo_wnba.png',
    ],

    /** 4 Core team key => public path (overrides teams.logo when set). */
    'team_logos' => [
        'Portland' => 'img/WNBA/PORT.png',
        'Toronto' => 'img/WNBA/TOR.png',
    ],

    'status_images' => [
        'Win' => 'img/adds/money.png',
        'Loss' => 'img/adds/trash.png',
        'Push' => 'img/adds/push.png',
        'Ghost' => 'img/adds/ghost.png',
        'Rain' => 'img/adds/rain.png',
        'Rain1' => 'img/adds/rain1.png',
    ],
];
