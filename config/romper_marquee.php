<?php

return [
    'brand' => 'SportsData Odds',
    'preview_label' => 'Morning Card — Preview Mode',
    'strip_label' => 'SPORTSDATA ODDS · 2 MINS REPORTS',
    'locked_label' => 'Marquee locked',
    // Auto-switches by America/New_York hour unless forced: morning | evening
    'mood' => null,
    'mood_evening_from_hour' => 17,
    'skylines' => [
        'morning' => 'img/romper-marquee/skyline-morning.jpg',
        'evening' => 'img/romper-marquee/skyline-evening.jpg',
    ],
    'weather' => [
        'greeting' => null,
        'temp' => '25',
        'condition' => 'Partly Cloudy',
        'name' => 'Marc Lawrence',
        // Optional override for WeatherAPI q= (IP or city). Blank = visitor IP, else New York.
        'query' => null,
        'fallback_query' => 'New York',
    ],
    'experts' => [
        ['name' => 'K. Thomas', 'initials' => 'KT', 'yday' => '1-0', 'l10' => '9-0'],
        ['name' => "D. D'Amico", 'initials' => 'DD', 'yday' => '1-0', 'l10' => '6-4'],
        ['name' => 'J. Feist', 'initials' => 'JF', 'yday' => '0-1', 'l10' => '5-4'],
        ['name' => 'B. Bitler', 'initials' => 'BB', 'yday' => '1-0', 'l10' => '5-3'],
        ['name' => 'M. Fargo', 'initials' => 'MF', 'yday' => '1-0', 'l10' => '5-3'],
    ],
    'featured' => [
        'name' => 'Matt Fargo',
        'photo' => 'img/marquee-fargo.png',
        'badge' => 'M',
        'odds' => '+140',
        'risk' => '100',
        'result_icon' => 'img/trophy.png',
        'period' => 'yday',
    ],
    'footer' => [
        'period' => 'yday',
        'wins' => 'W',
        'losses' => 'L',
        'units' => '+u',
        'risk_label' => 'Risk xxxx',
        'roi_label' => 'ROI %x.x',
    ],
    'flex_note' => 'Think of this like a Flex Box what we are selling maybe this is the product - after auth',
    'mix_note' => 'These are the 4 box companions mix N Match - choose - some text',
    'choices_note' => 'Visit to Picks Page',
    'tagline' => 'May the ball bounce our way',
];
