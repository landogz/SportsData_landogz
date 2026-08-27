<?php

return [
    'title' => '2 Mins Matrix',
    'subtitle' => '2 MINS MATRIX',
    'default_sport' => 'cfb',
    /*
     * Sport accent bar colors (Marc published table).
     * Sprinkle alternatives (swap when Marc confirms):
     *   cfb => '#6B0F2A' (cherry/purple-red) or '#8B1A1A' (deep red, default)
     *   cbb => '#0D47A1' (midnight) or '#4FC3F7' (sky) or '#1A3A5C' (dark blue, default)
     */
    'accent' => [
        'mlb' => '#5C3A1E',
        'nba' => '#F57C00',
        'nfl' => '#1A2744',
        'cfb' => '#8B1A1A',
        'cbb' => '#1A3A5C',
        'all' => '#7B4A2D',
    ],
    'tabs' => [
        ['key' => 'mainboard', 'label' => 'Main Board'],
        ['key' => 'matchup', 'label' => 'Matchup'],
        ['key' => 'smoves', 'label' => 'Smart Moves'],
    ],
    /** Overall DB search (Matchup) — Ed-style premium until Ian tier lands */
    'premium_overall_search' => true,
    'overall_search_per_page' => 40,
];
