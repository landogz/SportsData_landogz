<?php

return [
    'brand' => 'SportsData Odds',
    'hero_title' => 'SDXperts Marquee',
    'schedule_note' => 'Mon–Sat after 4:20 - Sun after 11am',
    'preview_label' => 'Morning Card — Preview Mode',
    'strip_label' => 'SPORTSDATA ODDS · 2 MINS REPORTS',
    'locked_label' => 'Marquee locked',
    // Daypart windows (America/New_York)
    // 4am–12pm Morning Review | 12pm–4pm Afternoon | 4pm–4am Evening Marquee
    'dayparts' => [
        'morning' => [
            'key' => 'morning',
            'label' => 'Morning Review',
            'start_hour' => 4,
            'end_hour' => 12,
            'image' => 'img/romper-marquee/skyline-morning.jpg',
        ],
        'afternoon' => [
            'key' => 'afternoon',
            'label' => 'Afternoon',
            'start_hour' => 12,
            'end_hour' => 16,
            'image' => 'img/romper-marquee/afternoon.jpeg',
        ],
        'evening' => [
            'key' => 'evening',
            'label' => 'Evening Marquee',
            'start_hour' => 16,
            'end_hour' => 4,
            'image' => 'img/romper-marquee/skyline-evening.jpg',
        ],
    ],
    'mood' => null,
    'mood_evening_from_hour' => 16,
    'skylines' => [
        'morning' => 'img/romper-marquee/skyline-morning.jpg',
        'afternoon' => 'img/romper-marquee/afternoon.jpeg',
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
        'wins' => '4',
        'losses' => '1',
        'units' => '+375',
        'profit' => '+375',
        'risk_value' => 'xxxx',
        'roi_value' => '%x.x',
        'risk_label' => 'Risk xxxx',
        'roi_label' => 'ROI %x.x',
    ],
    'flex_note' => 'Think of this like a Flex Box what we are selling maybe this is the product - after auth',
    'risk_return' => [
        // Used for ROI on capital (~$290K style) from spotlight_alltime daily picks
        'avg_risk_per_pick' => 110,
    ],
    'kpi' => [
        // Energy/Pleasure panel. risk, actual and roi are computed from the
        // spotlight rows; "potential" has no source in the data, so it is
        // expressed as a multiple of risk. Adjust once the intended
        // definition is confirmed.
        'potential_multiplier' => 1.2926,
        'window_days' => 7,
    ],
    // Static until Ian connects devexperts VIP assignment. No charge on this page.
    'purchase_special' => [
        'title' => '5-Pack',
        'subtitle' => '',
        'vip_line' => 'Marquee included',
        'button' => 'Join VIP · $98',
        'save' => 'Save $42',
        'pack' => [
            ['name' => 'James', 'price' => '$20', 'title' => 'James Patrick', 'photo' => 'img/headshots/jamesp.png'],
            ['name' => 'Rob', 'price' => '$20', 'title' => 'Rob Vinciletti', 'photo' => 'img/headshots/rvinci_sm.png'],
            ['name' => 'Damian', 'price' => '$35', 'title' => 'Damian Sosh', 'photo' => 'img/headshots/ds_sm.jpg'],
            ['name' => 'Dionne', 'price' => '$35', 'title' => "Dionne D'Amico", 'photo' => 'img/headshots/ddamico-sm.jpg'],
            ['name' => 'Brian', 'price' => '$30', 'title' => 'Brian Bitler', 'photo' => 'img/headshots/bitler.png'],
        ],
        'retail' => '$140',
        'prepaid' => '$98',
        'prepaid_note' => '30% off',
        // Marc names the $ later — show the nugget seat on Your Picks / marquee.
        'token_bonus' => 'Token Bonus TBD',
    ],
    'choices_note' => 'Visit to Picks Page',
    'tagline' => 'May The Ball Bounce Our Way',
];
