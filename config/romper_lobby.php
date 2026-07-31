<?php

return [
    'feeds' => [
        ['label' => 'CFB Playoffs', 'url' => '/cfbplayoffs2025', 'icon' => '🏈'],
        ['label' => 'NFL Touchdown', 'url' => '/nfltouchdown2025', 'icon' => ''],
    ],
    // Fallback only when the odds table has no spread rows (same source as /odds).
    'live_odds' => [
        ['label' => 'Denver Nuggets -4.5', 'line' => '-4.5', 'url' => '/odds'],
        ['label' => 'Boston Celtics -3', 'line' => '-3', 'url' => '/odds'],
    ],
    'live_odds_limit' => 2,
    'live_odds_url' => '/odds',
    'live_odds_sportsbook' => 158,
    // NFL, CFB, NBA, NCAAB, WNBA
    'live_odds_league_ids' => [1, 2, 3, 4, 8],
    'live_picks' => [
        ['label' => 'Marquee Lock', 'url' => '/picks'],
    ],
    'buzz' => [
        'greeting' => '🌅 Good Morning Everyone 🌿 Taco Tue, March 17th 🍀',
        'body' => "An Absolute Double Mint Double Take on this Taco Tuesday… Happy St. Patrick's Day Everyone (( Irish & All - Green Eggs & Ham !! ))\n\nThe 🐊 Gators are feeling the Heat — Vanderbilt train wreak beatdown last week. Florida HC:\n\n\"If we have to run into that issue, there's worse problems in the world\" Gators HC Todd Golden said earlier this week.\n\n\"[But] I would enjoy somebody else in Houston [rather] than Houston.\"\n\nHouston… Do we have a problem? Florida finished the season 1-7 when trailing at the Half… guess who they came back to defeat 98-94 earlier in Tennessee 🌅\n\nPotential Toxic: Runaway train derailment — Sweet 16 Kiner… Mark Your Calendar",
        'ticker_left' => 'Real-Time Overview',
        'ticker_right' => 'Today · Tomorrow',
    ],
    'marquee' => [
        'score' => 'FALCONS WIN 108–99',
        'odds' => '+450',
        'streak' => '12-1',
        'trend' => '98% UP',
        'badge' => 'LIVE MARQUEE',
        'hero_image' => 'img/romper-lobby/marquee-hero.jpg',
        'hero_images' => [
            'img/romper-lobby/marquee-hero.jpg',
        ],
    ],
    'deep_dive' => [
        'philosophy' => 'Set',
        'cash_flow' => 'On Track',
    ],
    'magic_marquee' => [
        'time' => 'Update aft 4:20pm',
        'subtitle' => 'Roster lock window',
    ],
    'matchups' => [
        'title' => "Today's Board",
        'subtitle' => 'Tap to expand',
        'url' => '/matchup',
    ],
    'analyzer' => [
        'title' => 'Club Access',
        'subtitle' => 'Member only',
        'url' => '/lobby',
    ],
    'chat' => [
        'status' => 'VIP room active',
        'url' => '/live-chat',
    ],
];
