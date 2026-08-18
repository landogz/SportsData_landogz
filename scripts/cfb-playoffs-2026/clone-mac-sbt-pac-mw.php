<?php

/**
 * Clone GEORGIA-TECH 2026 cards onto MAC, Sun Belt, Pac-12, and remaining MW teams.
 * Usage: php scripts/cfb-playoffs-2026/clone-mac-sbt-pac-mw.php
 */

$root = dirname(__DIR__, 2);
$src = $root . '/resources/views/pages/sub-tables-cfb-2026/GEORGIA-TECH.blade.php';
$destDir = $root . '/resources/views/pages/sub-tables-cfb-2026';

$teams = [
    // MAC
    ['key' => 'AKRON', 'display' => 'Akron', 'header' => 'AKRON ZIPS', 'short' => 'ZIPS', 'compact' => 'akron', 'kebab' => 'akron', 'accent' => '#041E42', 'secondary' => '#A89968', 'teamId' => 89, 'helmet' => 'akron.png', 'conf' => 'mac'],
    ['key' => 'BALL-ST', 'display' => 'Ball State', 'header' => 'BALL STATE CARDINALS', 'short' => 'CARDINALS', 'compact' => 'ballst', 'kebab' => 'ball-st', 'accent' => '#BA0C2F', 'secondary' => '#000000', 'teamId' => 93, 'helmet' => 'ballst.png', 'conf' => 'mac'],
    ['key' => 'BOWLING-GREEN', 'display' => 'Bowling Green', 'header' => 'BOWLING GREEN FALCONS', 'short' => 'FALCONS', 'compact' => 'bowlinggreen', 'kebab' => 'bowling-green', 'accent' => '#FE5000', 'secondary' => '#4F2C1D', 'teamId' => 92, 'helmet' => 'bowlinggreen.png', 'conf' => 'mac'],
    ['key' => 'BUFFALO', 'display' => 'Buffalo', 'header' => 'BUFFALO BULLS', 'short' => 'BULLS', 'compact' => 'buffalo', 'kebab' => 'buffalo', 'accent' => '#005BBB', 'secondary' => '#000000', 'teamId' => 85, 'helmet' => 'buffalo.png', 'conf' => 'mac'],
    ['key' => 'CENTRAL-MICHIGAN', 'display' => 'Central Michigan', 'header' => 'CENTRAL MICHIGAN CHIPPEWAS', 'short' => 'CHIPS', 'compact' => 'centralmichigan', 'kebab' => 'central-michigan', 'accent' => '#6A0032', 'secondary' => '#FFC82E', 'teamId' => 90, 'helmet' => 'centralmichigan.png', 'conf' => 'mac'],
    ['key' => 'EASTERN-MICHIGAN', 'display' => 'Eastern Michigan', 'header' => 'EASTERN MICHIGAN EAGLES', 'short' => 'EAGLES', 'compact' => 'easternmichigan', 'kebab' => 'eastern-michigan', 'accent' => '#006633', 'secondary' => '#000000', 'teamId' => 96, 'helmet' => 'easternmichigan.png', 'conf' => 'mac'],
    ['key' => 'KENT-ST', 'display' => 'Kent State', 'header' => 'KENT STATE GOLDEN FLASHES', 'short' => 'FLASHES', 'compact' => 'kentst', 'kebab' => 'kent-st', 'accent' => '#002664', 'secondary' => '#EAAA00', 'teamId' => 87, 'helmet' => 'kentst.png', 'conf' => 'mac'],
    ['key' => 'MIAMI-OH', 'display' => 'Miami OH', 'header' => 'MIAMI OHIO REDHAWKS', 'short' => 'REDHAWKS', 'compact' => 'miamioh', 'kebab' => 'miami-oh', 'accent' => '#C41230', 'secondary' => '#000000', 'teamId' => 84, 'helmet' => 'miamioh.png', 'conf' => 'mac'],
    ['key' => 'OHIO', 'display' => 'Ohio', 'header' => 'OHIO UNIVERSITY BOBCATS', 'short' => 'BOBCATS', 'compact' => 'ohiou', 'kebab' => 'ohio', 'accent' => '#00694E', 'secondary' => '#000000', 'teamId' => 86, 'helmet' => 'ohiou.png', 'conf' => 'mac'],
    ['key' => 'SACRAMENTO-STATE', 'display' => 'Sacramento State', 'header' => 'SACRAMENTO STATE HORNETS', 'short' => 'HORNETS', 'compact' => 'sacramentostate', 'kebab' => 'sacramento-state', 'accent' => '#043927', 'secondary' => '#C4B581', 'teamId' => 15905, 'helmet' => 'sacramentostate.png', 'conf' => 'mac'],
    ['key' => 'TOLEDO', 'display' => 'Toledo', 'header' => 'TOLEDO ROCKETS', 'short' => 'ROCKETS', 'compact' => 'toledo', 'kebab' => 'toledo', 'accent' => '#15397F', 'secondary' => '#FFDA00', 'teamId' => 91, 'helmet' => 'toledo.png', 'conf' => 'mac'],
    ['key' => 'UMASS', 'display' => 'UMass', 'header' => 'UMASS MINUTEMEN', 'short' => 'MINUTEMEN', 'compact' => 'umass', 'kebab' => 'umass', 'accent' => '#881C1C', 'secondary' => '#000000', 'teamId' => 154, 'helmet' => 'umass.png', 'conf' => 'mac'],
    ['key' => 'WESTERN-MICHIGAN', 'display' => 'Western Michigan', 'header' => 'WESTERN MICHIGAN BRONCOS', 'short' => 'BRONCOS', 'compact' => 'westernmichigan', 'kebab' => 'western-michigan', 'accent' => '#6C4023', 'secondary' => '#B5A167', 'teamId' => 94, 'helmet' => 'westernmichigan.png', 'conf' => 'mac'],

    // Sun Belt
    ['key' => 'APPALACHIAN-ST', 'display' => 'Appalachian State', 'header' => 'APPALACHIAN STATE MOUNTAINEERS', 'short' => 'APPS', 'compact' => 'appalachianst', 'kebab' => 'appalachian-st', 'accent' => '#222222', 'secondary' => '#FFCC00', 'teamId' => 243, 'helmet' => 'appalachianst.png', 'conf' => 'sbt'],
    ['key' => 'ARKANSAS-ST', 'display' => 'Arkansas State', 'header' => 'ARKANSAS STATE RED WOLVES', 'short' => 'WOLVES', 'compact' => 'arkansasst', 'kebab' => 'arkansas-st', 'accent' => '#CC092F', 'secondary' => '#000000', 'teamId' => 143, 'helmet' => 'arkansasst.png', 'conf' => 'sbt'],
    ['key' => 'COASTAL-CAROLINA', 'display' => 'Coastal Carolina', 'header' => 'COASTAL CAROLINA CHANTICLEERS', 'short' => 'CHANTS', 'compact' => 'coastalcarolina', 'kebab' => 'coastal-carolina', 'accent' => '#006F71', 'secondary' => '#A2774E', 'teamId' => 4571, 'helmet' => 'coastalcarolina.png', 'conf' => 'sbt'],
    ['key' => 'GEORGIA-SOUTHERN', 'display' => 'Georgia Southern', 'header' => 'GEORGIA SOUTHERN EAGLES', 'short' => 'EAGLES', 'compact' => 'georgiasouthern', 'kebab' => 'georgia-southern', 'accent' => '#011E41', 'secondary' => '#A3AAAE', 'teamId' => 246, 'helmet' => 'georgiasouthern.png', 'conf' => 'sbt'],
    ['key' => 'GEORGIA-ST', 'display' => 'Georgia State', 'header' => 'GEORGIA STATE PANTHERS', 'short' => 'PANTHERS', 'compact' => 'georgiast', 'kebab' => 'georgia-st', 'accent' => '#0039A6', 'secondary' => '#CC0000', 'teamId' => 5247, 'helmet' => 'georgiast.png', 'conf' => 'sbt'],
    ['key' => 'JAMES-MADISON', 'display' => 'James Madison', 'header' => 'JAMES MADISON DUKES', 'short' => 'DUKES', 'compact' => 'jamesmadison', 'kebab' => 'james-madison', 'accent' => '#450084', 'secondary' => '#CBB677', 'teamId' => 152, 'helmet' => 'jamesmadison.png', 'conf' => 'sbt'],
    ['key' => 'LOUISIANA', 'display' => 'Louisiana', 'header' => 'LOUISIANA RAGIN CAJUNS', 'short' => 'CAJUNS', 'compact' => 'louisiana', 'kebab' => 'louisiana', 'accent' => '#CE181E', 'secondary' => '#C7B280', 'teamId' => 145, 'helmet' => 'louisiana.png', 'conf' => 'sbt'],
    ['key' => 'ULM', 'display' => 'ULM', 'header' => 'ULM WARHAWKS', 'short' => 'WARHAWKS', 'compact' => 'ulm', 'kebab' => 'ulm', 'accent' => '#800029', 'secondary' => '#C1C6C8', 'teamId' => 149, 'helmet' => 'ulm.png', 'conf' => 'sbt'],
    ['key' => 'LOUISIANA-TECH', 'display' => 'Louisiana Tech', 'header' => 'LOUISIANA TECH BULLDOGS', 'short' => 'BULLDOGS', 'compact' => 'louisianatech', 'kebab' => 'louisiana-tech', 'accent' => '#002F8B', 'secondary' => '#E31B23', 'teamId' => 129, 'helmet' => 'louisianatech.png', 'conf' => 'sbt'],
    ['key' => 'MARSHALL', 'display' => 'Marshall', 'header' => 'MARSHALL THUNDERING HERD', 'short' => 'HERD', 'compact' => 'marshall', 'kebab' => 'marshall', 'accent' => '#00B140', 'secondary' => '#A2AAAD', 'teamId' => 83, 'helmet' => 'marshall.png', 'conf' => 'sbt'],
    ['key' => 'OLD-DOMINION', 'display' => 'Old Dominion', 'header' => 'OLD DOMINION MONARCHS', 'short' => 'MONARCHS', 'compact' => 'olddominion', 'kebab' => 'old-dominion', 'accent' => '#003057', 'secondary' => '#7C878E', 'teamId' => 6037, 'helmet' => 'olddominion.png', 'conf' => 'sbt'],
    ['key' => 'SOUTH-ALABAMA', 'display' => 'South Alabama', 'header' => 'SOUTH ALABAMA JAGUARS', 'short' => 'JAGS', 'compact' => 'southalabama', 'kebab' => 'south-alabama', 'accent' => '#00205B', 'secondary' => '#BF0D3E', 'teamId' => 5819, 'helmet' => 'southalabama.png', 'conf' => 'sbt'],
    ['key' => 'SOUTHERN-MISS', 'display' => 'Southern Miss', 'header' => 'SOUTHERN MISS GOLDEN EAGLES', 'short' => 'EAGLES', 'compact' => 'southernmiss', 'kebab' => 'southern-miss', 'accent' => '#FFAA3C', 'secondary' => '#000000', 'teamId' => 73, 'helmet' => 'southernmiss.png', 'conf' => 'sbt', 'darkTextOnAccent' => true],
    ['key' => 'TROY', 'display' => 'Troy', 'header' => 'TROY TROJANS', 'short' => 'TROJANS', 'compact' => 'troy', 'kebab' => 'troy', 'accent' => '#8A2432', 'secondary' => '#8A8D8F', 'teamId' => 142, 'helmet' => 'troy.png', 'conf' => 'sbt'],

    // Pac-12
    ['key' => 'BOISE-ST', 'display' => 'Boise State', 'header' => 'BOISE STATE BRONCOS', 'short' => 'BRONCOS', 'compact' => 'boisest', 'kebab' => 'boise-st', 'accent' => '#D64309', 'secondary' => '#0033A0', 'teamId' => 130, 'helmet' => 'boisest.png', 'conf' => 'pac10'],
    ['key' => 'COLORADO-ST', 'display' => 'Colorado State', 'header' => 'COLORADO STATE RAMS', 'short' => 'RAMS', 'compact' => 'coloradost', 'kebab' => 'colorado-st', 'accent' => '#1E4D2B', 'secondary' => '#C8C372', 'teamId' => 120, 'helmet' => 'coloradost.png', 'conf' => 'pac10'],
    ['key' => 'FRESNO-ST', 'display' => 'Fresno State', 'header' => 'FRESNO STATE BULLDOGS', 'short' => 'DOGS', 'compact' => 'fresnost', 'kebab' => 'fresno-st', 'accent' => '#DB0032', 'secondary' => '#002E6D', 'teamId' => 132, 'helmet' => 'fresnost.png', 'conf' => 'pac10'],
    ['key' => 'OREGON-ST', 'display' => 'Oregon State', 'header' => 'OREGON STATE BEAVERS', 'short' => 'BEAVERS', 'compact' => 'oregonst', 'kebab' => 'oregon-st', 'accent' => '#DC4405', 'secondary' => '#000000', 'teamId' => 98, 'helmet' => 'oregonst.png', 'conf' => 'pac10'],
    ['key' => 'SAN-DIEGO-ST', 'display' => 'San Diego State', 'header' => 'SAN DIEGO STATE AZTECS', 'short' => 'AZTECS', 'compact' => 'sandiegost', 'kebab' => 'san-diego-st', 'accent' => '#A6192E', 'secondary' => '#000000', 'teamId' => 124, 'helmet' => 'sandiegost.png', 'conf' => 'pac10'],
    ['key' => 'TEXAS-ST', 'display' => 'Texas State', 'header' => 'TEXAS STATE BOBCATS', 'short' => 'BOBCATS', 'compact' => 'texasst', 'kebab' => 'texas-st', 'accent' => '#501214', 'secondary' => '#8D734A', 'teamId' => 258, 'helmet' => 'texasst.png', 'conf' => 'pac10'],
    ['key' => 'UTAH-ST', 'display' => 'Utah State', 'header' => 'UTAH STATE AGGIES', 'short' => 'AGGIES', 'compact' => 'utahst', 'kebab' => 'utah-st', 'accent' => '#0F2439', 'secondary' => '#8E6F3E', 'teamId' => 141, 'helmet' => 'utahst.png', 'conf' => 'pac10'],
    ['key' => 'WASHINGTON-ST', 'display' => 'Washington State', 'header' => 'WASHINGTON STATE COUGARS', 'short' => 'COUGARS', 'compact' => 'washingtonst', 'kebab' => 'washington-st', 'accent' => '#981E32', 'secondary' => '#5E6A71', 'teamId' => 101, 'helmet' => 'washingtonst.png', 'conf' => 'pac10'],

    // Mountain West extras (UNLV already exists)
    ['key' => 'AIR-FORCE', 'display' => 'Air Force', 'header' => 'AIR FORCE FALCONS', 'short' => 'FALCONS', 'compact' => 'airforce', 'kebab' => 'air-force', 'accent' => '#003087', 'secondary' => '#8A8D8F', 'teamId' => 119, 'helmet' => 'airforce.png', 'conf' => 'mwst'],
    ['key' => 'HAWAII', 'display' => 'Hawaii', 'header' => 'HAWAII RAINBOW WARRIORS', 'short' => 'WARRIORS', 'compact' => 'hawaii', 'kebab' => 'hawaii', 'accent' => '#024731', 'secondary' => '#C2A355', 'teamId' => 127, 'helmet' => 'hawaii.png', 'conf' => 'mwst'],
    ['key' => 'NEVADA', 'display' => 'Nevada', 'header' => 'NEVADA WOLF PACK', 'short' => 'PACK', 'compact' => 'nevada', 'kebab' => 'nevada', 'accent' => '#003366', 'secondary' => '#807F84', 'teamId' => 128, 'helmet' => 'nevada.png', 'conf' => 'mwst'],
    ['key' => 'NEW-MEXICO', 'display' => 'New Mexico', 'header' => 'NEW MEXICO LOBOS', 'short' => 'LOBOS', 'compact' => 'newmexico', 'kebab' => 'new-mexico', 'accent' => '#BA0C2F', 'secondary' => '#8A8D8F', 'teamId' => 126, 'helmet' => 'newmexico.png', 'conf' => 'mwst'],
    ['key' => 'WYOMING', 'display' => 'Wyoming', 'header' => 'WYOMING COWBOYS', 'short' => 'COWBOYS', 'compact' => 'wyoming', 'kebab' => 'wyoming', 'accent' => '#492F24', 'secondary' => '#FFC425', 'teamId' => 125, 'helmet' => 'wyoming.png', 'conf' => 'mwst'],
    ['key' => 'UTEP', 'display' => 'UTEP', 'header' => 'UTEP MINERS', 'short' => 'MINERS', 'compact' => 'utep', 'kebab' => 'utep', 'accent' => '#FF8200', 'secondary' => '#041E42', 'teamId' => 135, 'helmet' => 'utep.png', 'conf' => 'mwst'],
    ['key' => 'NORTHERN-ILLINOIS', 'display' => 'Northern Illinois', 'header' => 'NORTHERN ILLINOIS HUSKIES', 'short' => 'HUSKIES', 'compact' => 'northernillinois', 'kebab' => 'northern-illinois', 'accent' => '#BA0C2F', 'secondary' => '#000000', 'teamId' => 95, 'helmet' => 'northernillinois.png', 'conf' => 'mwst'],
];

$template = file_get_contents($src);
if ($template === false) {
    fwrite(STDERR, "Cannot read template\n");
    exit(1);
}

foreach ($teams as $team) {
    $html = $template;
    $repl = [
        'GEORGIA-TECH' => $team['key'],
        'Georgia Tech' => $team['display'],
        'GEORGIA TECH BEES' => $team['header'],
        'toggleColumnsgeorgiatech' => 'toggleColumns' . $team['compact'],
        'cfb-georgia-tech' => 'cfb-' . $team['kebab'],
        'georgiatechendencies' => $team['compact'] . 'endencies',
        'georgiatech.png' => $team['helmet'],
        'georgiatech' => $team['compact'],
        'georgia-tech' => $team['kebab'],
        'BEES' => $team['short'],
        '#003057' => strtoupper($team['secondary']),
        '#B3A369' => strtoupper($team['accent']),
        "'teamId'          => 37" => "'teamId'          => " . $team['teamId'],
    ];
    $html = str_replace(array_keys($repl), array_values($repl), $html);

    if (!empty($team['darkTextOnAccent'])) {
        $html = str_replace(
            [
                '.cfb-' . $team['kebab'] . '-q3-row .cfb-mode-tab.is-active {
        color: #fff;',
                '.cfb-' . $team['kebab'] . '-g-tab.is-active h6 {
        color: #fff !important;',
            ],
            [
                '.cfb-' . $team['kebab'] . '-q3-row .cfb-mode-tab.is-active {
        color: #000;',
                '.cfb-' . $team['kebab'] . '-g-tab.is-active h6 {
        color: #000 !important;',
            ],
            $html
        );
        $html = str_replace(
            "background: " . strtoupper($team['accent']) . ";\n        color: #fff;",
            "background: " . strtoupper($team['accent']) . ";\n        color: #000;",
            $html
        );
    }

    file_put_contents($destDir . '/' . $team['key'] . '.blade.php', $html);
    echo "Wrote {$team['key']}\n";
}

echo 'Done: ' . count($teams) . " blades\n";
