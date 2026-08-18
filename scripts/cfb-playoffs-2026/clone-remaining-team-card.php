<?php

/**
 * Clone GEORGIA-TECH 2026 Q3 G1/G2 card onto remaining FBS 2026 teams.
 * Usage: php scripts/cfb-playoffs-2026/clone-remaining-team-card.php
 */

$root = dirname(__DIR__, 2);
$src = $root . '/resources/views/pages/sub-tables-cfb-2026/GEORGIA-TECH.blade.php';
$destDir = $root . '/resources/views/pages/sub-tables-cfb-2026';

$teams = [
    // American
    ['key' => 'ARMY', 'display' => 'Army', 'header' => 'ARMY BLACK KNIGHTS', 'short' => 'ARMY', 'compact' => 'army', 'kebab' => 'army', 'accent' => '#D4BF91', 'secondary' => '#000000', 'teamId' => 82, 'helmet' => 'army.png', 'conf' => 'aac', 'darkTextOnAccent' => true],
    ['key' => 'CHARLOTTE', 'display' => 'Charlotte', 'header' => 'CHARLOTTE 49ERS', 'short' => '49ERS', 'compact' => 'charlotte', 'kebab' => 'charlotte', 'accent' => '#046A38', 'secondary' => '#B9975B', 'teamId' => 6486, 'helmet' => 'charlotte.png', 'conf' => 'aac'],
    ['key' => 'EAST-CAROLINA', 'display' => 'East Carolina', 'header' => 'EAST CAROLINA PIRATES', 'short' => 'PIRATES', 'compact' => 'eastcarolina', 'kebab' => 'east-carolina', 'accent' => '#592A8A', 'secondary' => '#FDC82F', 'teamId' => 76, 'helmet' => 'eastcarolina.png', 'conf' => 'aac'],
    ['key' => 'FLORIDA-ATLANTIC', 'display' => 'Florida Atlantic', 'header' => 'FLORIDA ATLANTIC OWLS', 'short' => 'OWLS', 'compact' => 'floridaatlantic', 'kebab' => 'florida-atlantic', 'accent' => '#003366', 'secondary' => '#CC0000', 'teamId' => 178, 'helmet' => 'floridaatlantic.png', 'conf' => 'aac'],
    ['key' => 'NAVY', 'display' => 'Navy', 'header' => 'NAVY MIDSHIPMEN', 'short' => 'NAVY', 'compact' => 'navy', 'kebab' => 'navy', 'accent' => '#00205B', 'secondary' => '#C5B783', 'teamId' => 140, 'helmet' => 'navy.png', 'conf' => 'aac'],
    ['key' => 'NORTH-TEXAS', 'display' => 'North Texas', 'header' => 'NORTH TEXAS MEAN GREEN', 'short' => 'MEAN GREEN', 'compact' => 'northtexas', 'kebab' => 'north-texas', 'accent' => '#00853E', 'secondary' => '#000000', 'teamId' => 147, 'helmet' => 'northtexas.png', 'conf' => 'aac'],
    ['key' => 'RICE', 'display' => 'Rice', 'header' => 'RICE OWLS', 'short' => 'OWLS', 'compact' => 'rice', 'kebab' => 'rice', 'accent' => '#00205B', 'secondary' => '#C1C6C8', 'teamId' => 134, 'helmet' => 'rice.png', 'conf' => 'aac'],
    ['key' => 'SOUTH-FLORIDA', 'display' => 'South Florida', 'header' => 'SOUTH FLORIDA BULLS', 'short' => 'BULLS', 'compact' => 'southflorida', 'kebab' => 'south-florida', 'accent' => '#006747', 'secondary' => '#CFC493', 'teamId' => 138, 'helmet' => 'southflorida.png', 'conf' => 'aac'],
    ['key' => 'TEMPLE', 'display' => 'Temple', 'header' => 'TEMPLE OWLS', 'short' => 'OWLS', 'compact' => 'temple', 'kebab' => 'temple', 'accent' => '#9D2235', 'secondary' => '#A7A8AA', 'teamId' => 72, 'helmet' => 'temple.png', 'conf' => 'aac'],
    ['key' => 'TULANE', 'display' => 'Tulane', 'header' => 'TULANE GREEN WAVE', 'short' => 'WAVE', 'compact' => 'tulane', 'kebab' => 'tulane', 'accent' => '#006747', 'secondary' => '#43B02A', 'teamId' => 79, 'helmet' => 'tulane.png', 'conf' => 'aac'],
    ['key' => 'TULSA', 'display' => 'Tulsa', 'header' => 'TULSA GOLDEN HURRICANE', 'short' => 'HURRICANE', 'compact' => 'tulsa', 'kebab' => 'tulsa', 'accent' => '#002D72', 'secondary' => '#C2A77A', 'teamId' => 136, 'helmet' => 'tulsa.png', 'conf' => 'aac'],
    ['key' => 'UAB', 'display' => 'UAB', 'header' => 'UAB BLAZERS', 'short' => 'BLAZERS', 'compact' => 'uab', 'kebab' => 'uab', 'accent' => '#1E6B52', 'secondary' => '#FBBF10', 'teamId' => 78, 'helmet' => 'uab.png', 'conf' => 'aac'],
    ['key' => 'UTSA', 'display' => 'UTSA', 'header' => 'UTSA ROADRUNNERS', 'short' => 'ROADRUNNERS', 'compact' => 'utsa', 'kebab' => 'utsa', 'accent' => '#0C2340', 'secondary' => '#F15A22', 'teamId' => 6183, 'helmet' => 'utsa.png', 'conf' => 'aac'],

    // Big 12
    ['key' => 'ARIZONA', 'display' => 'Arizona', 'header' => 'ARIZONA WILDCATS', 'short' => 'WILDCATS', 'compact' => 'arizona', 'kebab' => 'arizona', 'accent' => '#CC0033', 'secondary' => '#003366', 'teamId' => 102, 'helmet' => 'arizona.png', 'conf' => 'big12'],
    ['key' => 'BAYLOR', 'display' => 'Baylor', 'header' => 'BAYLOR BEARS', 'short' => 'BEARS', 'compact' => 'baylor', 'kebab' => 'baylor', 'accent' => '#154734', 'secondary' => '#FFB81C', 'teamId' => 52, 'helmet' => 'baylor.png', 'conf' => 'big12'],
    ['key' => 'CINCINNATI', 'display' => 'Cincinnati', 'header' => 'CINCINNATI BEARCATS', 'short' => 'BEARCATS', 'compact' => 'cincinnati', 'kebab' => 'cincinnati', 'accent' => '#E00122', 'secondary' => '#000000', 'teamId' => 75, 'helmet' => 'cincinnati.png', 'conf' => 'big12'],
    ['key' => 'COLORADO', 'display' => 'Colorado', 'header' => 'COLORADO BUFFALOES', 'short' => 'BUFFS', 'compact' => 'colorado', 'kebab' => 'colorado', 'accent' => '#CFB87C', 'secondary' => '#000000', 'teamId' => 46, 'helmet' => 'colorado.png', 'conf' => 'big12', 'darkTextOnAccent' => true],
    ['key' => 'HOUSTON', 'display' => 'Houston', 'header' => 'HOUSTON COUGARS', 'short' => 'COUGARS', 'compact' => 'houston', 'kebab' => 'houston', 'accent' => '#C8102E', 'secondary' => '#000000', 'teamId' => 81, 'helmet' => 'houston.png', 'conf' => 'big12'],
    ['key' => 'IOWA-STATE', 'display' => 'Iowa State', 'header' => 'IOWA STATE CYCLONES', 'short' => 'CYCLONES', 'compact' => 'iowastate', 'kebab' => 'iowa-state', 'accent' => '#C8102E', 'secondary' => '#F1BE48', 'teamId' => 42, 'helmet' => 'iowastate.png', 'conf' => 'big12'],
    ['key' => 'KANSAS', 'display' => 'Kansas', 'header' => 'KANSAS JAYHAWKS', 'short' => 'JAYHAWKS', 'compact' => 'kansas', 'kebab' => 'kansas', 'accent' => '#0051BA', 'secondary' => '#E8000D', 'teamId' => 47, 'helmet' => 'kansas.png', 'conf' => 'big12'],
    ['key' => 'OKLAHOMA-ST', 'display' => 'Oklahoma State', 'header' => 'OKLAHOMA STATE COWBOYS', 'short' => 'COWBOYS', 'compact' => 'oklahomast', 'kebab' => 'oklahoma-st', 'accent' => '#FF7300', 'secondary' => '#000000', 'teamId' => 51, 'helmet' => 'oklahomast.png', 'conf' => 'big12'],
    ['key' => 'TCU', 'display' => 'TCU', 'header' => 'TCU HORNED FROGS', 'short' => 'FROGS', 'compact' => 'tcu', 'kebab' => 'tcu', 'accent' => '#4D1979', 'secondary' => '#A3A9AC', 'teamId' => 80, 'helmet' => 'tcu.png', 'conf' => 'big12'],
    ['key' => 'UCF', 'display' => 'UCF', 'header' => 'UCF KNIGHTS', 'short' => 'KNIGHTS', 'compact' => 'ucf', 'kebab' => 'ucf', 'accent' => '#BA9B37', 'secondary' => '#000000', 'teamId' => 88, 'helmet' => 'ucf.png', 'conf' => 'big12', 'darkTextOnAccent' => true],
    ['key' => 'UTAH', 'display' => 'Utah', 'header' => 'UTAH UTES', 'short' => 'UTES', 'compact' => 'utah', 'kebab' => 'utah', 'accent' => '#CC0000', 'secondary' => '#808080', 'teamId' => 122, 'helmet' => 'utah.png', 'conf' => 'big12'],
    ['key' => 'WEST-VIRGINIA', 'display' => 'West Virginia', 'header' => 'WEST VIRGINIA MOUNTAINEERS', 'short' => 'MOUNTAINEERS', 'compact' => 'westvirginia', 'kebab' => 'west-virginia', 'accent' => '#002855', 'secondary' => '#EAAA00', 'teamId' => 68, 'helmet' => 'westvirginia.png', 'conf' => 'big12'],

    // Big Ten
    ['key' => 'MARYLAND', 'display' => 'Maryland', 'header' => 'MARYLAND TERRAPINS', 'short' => 'TERPS', 'compact' => 'maryland', 'kebab' => 'maryland', 'accent' => '#E03A3E', 'secondary' => '#FFD520', 'teamId' => 38, 'helmet' => 'maryland.png', 'conf' => 'big10'],
    ['key' => 'MICHIGAN-STATE', 'display' => 'Michigan State', 'header' => 'MICHIGAN STATE SPARTANS', 'short' => 'SPARTANS', 'compact' => 'michiganstate', 'kebab' => 'michigan-state', 'accent' => '#18453B', 'secondary' => '#000000', 'teamId' => 61, 'helmet' => 'michiganstate.png', 'conf' => 'big10'],
    ['key' => 'MINNESOTA', 'display' => 'Minnesota', 'header' => 'MINNESOTA GOLDEN GOPHERS', 'short' => 'GOPHERS', 'compact' => 'minnesota', 'kebab' => 'minnesota', 'accent' => '#7A0019', 'secondary' => '#FFCC33', 'teamId' => 55, 'helmet' => 'minnesota.png', 'conf' => 'big10'],
    ['key' => 'NEBRASKA', 'display' => 'Nebraska', 'header' => 'NEBRASKA CORNHUSKERS', 'short' => 'HUSKERS', 'compact' => 'nebraska', 'kebab' => 'nebraska', 'accent' => '#E41C38', 'secondary' => '#FDF2D9', 'teamId' => 44, 'helmet' => 'nebraska.png', 'conf' => 'big10'],
    ['key' => 'NORTHWESTERN', 'display' => 'Northwestern', 'header' => 'NORTHWESTERN WILDCATS', 'short' => 'WILDCATS', 'compact' => 'northwestern', 'kebab' => 'northwestern', 'accent' => '#4E2A84', 'secondary' => '#000000', 'teamId' => 62, 'helmet' => 'northwestern.png', 'conf' => 'big10'],
    ['key' => 'PURDUE', 'display' => 'Purdue', 'header' => 'PURDUE BOILERMAKERS', 'short' => 'BOILERS', 'compact' => 'purdue', 'kebab' => 'purdue', 'accent' => '#CEB888', 'secondary' => '#000000', 'teamId' => 63, 'helmet' => 'purdue.png', 'conf' => 'big10', 'darkTextOnAccent' => true],
    ['key' => 'RUTGERS', 'display' => 'Rutgers', 'header' => 'RUTGERS SCARLET KNIGHTS', 'short' => 'KNIGHTS', 'compact' => 'rutgers', 'kebab' => 'rutgers', 'accent' => '#CC0033', 'secondary' => '#5F6A72', 'teamId' => 71, 'helmet' => 'rutgers.png', 'conf' => 'big10'],
    ['key' => 'UCLA', 'display' => 'UCLA', 'header' => 'UCLA BRUINS', 'short' => 'BRUINS', 'compact' => 'ucla', 'kebab' => 'ucla', 'accent' => '#2D68C4', 'secondary' => '#F2A900', 'teamId' => 103, 'helmet' => 'ucla.png', 'conf' => 'big10'],
    ['key' => 'WASHINGTON', 'display' => 'Washington', 'header' => 'WASHINGTON HUSKIES', 'short' => 'HUSKIES', 'compact' => 'washington', 'kebab' => 'washington', 'accent' => '#4B2E83', 'secondary' => '#E8D3A2', 'teamId' => 105, 'helmet' => 'washington.png', 'conf' => 'big10'],
    ['key' => 'WISCONSIN', 'display' => 'Wisconsin', 'header' => 'WISCONSIN BADGERS', 'short' => 'BADGERS', 'compact' => 'wisconsin', 'kebab' => 'wisconsin', 'accent' => '#C5050C', 'secondary' => '#000000', 'teamId' => 54, 'helmet' => 'wisconsin.png', 'conf' => 'big10'],

    // CUSA
    ['key' => 'DELAWARE', 'display' => 'Delaware', 'header' => 'DELAWARE BLUE HENS', 'short' => 'HENS', 'compact' => 'delaware', 'kebab' => 'delaware', 'accent' => '#00539F', 'secondary' => '#FFD200', 'teamId' => 150, 'helmet' => 'delaware.png', 'conf' => 'cusa'],
    ['key' => 'FIU', 'display' => 'FIU', 'header' => 'FIU PANTHERS', 'short' => 'PANTHERS', 'compact' => 'fiu', 'kebab' => 'fiu', 'accent' => '#081E3F', 'secondary' => '#B6862C', 'teamId' => 179, 'helmet' => 'fiu.png', 'conf' => 'cusa'],
    ['key' => 'JACKSONVILLE-STATE', 'display' => 'Jacksonville State', 'header' => 'JACKSONVILLE STATE GAMECOCKS', 'short' => 'GAMECOCKS', 'compact' => 'jacksonvillestate', 'kebab' => 'jacksonville-state', 'accent' => '#CC0000', 'secondary' => '#000000', 'teamId' => 252, 'helmet' => 'jacksonvillestate.png', 'conf' => 'cusa'],
    ['key' => 'KENNESAW-STATE', 'display' => 'Kennesaw State', 'header' => 'KENNESAW STATE OWLS', 'short' => 'OWLS', 'compact' => 'kennesawstate', 'kebab' => 'kennesaw-state', 'accent' => '#FDBB30', 'secondary' => '#000000', 'teamId' => 16418, 'helmet' => 'kennesawstate.png', 'conf' => 'cusa', 'darkTextOnAccent' => true],
    ['key' => 'LIBERTY', 'display' => 'Liberty', 'header' => 'LIBERTY FLAMES', 'short' => 'FLAMES', 'compact' => 'liberty', 'kebab' => 'liberty', 'accent' => '#002D62', 'secondary' => '#A50034', 'teamId' => 280, 'helmet' => 'liberty.png', 'conf' => 'cusa'],
    ['key' => 'MIDDLE-TENNESSEE', 'display' => 'Middle Tennessee', 'header' => 'MIDDLE TENNESSEE BLUE RAIDERS', 'short' => 'RAIDERS', 'compact' => 'middletennessee', 'kebab' => 'middle-tennessee', 'accent' => '#0066CC', 'secondary' => '#000000', 'teamId' => 148, 'helmet' => 'middletennessee.png', 'conf' => 'cusa'],
    ['key' => 'MISSOURI-STATE', 'display' => 'Missouri State', 'header' => 'MISSOURI STATE BEARS', 'short' => 'BEARS', 'compact' => 'missouristate', 'kebab' => 'missouri-state', 'accent' => '#5E0009', 'secondary' => '#000000', 'teamId' => 3165, 'helmet' => 'missouristate.png', 'conf' => 'cusa'],
    ['key' => 'NEW-MEXICO-STATE', 'display' => 'New Mexico State', 'header' => 'NEW MEXICO STATE AGGIES', 'short' => 'AGGIES', 'compact' => 'newmexicostate', 'kebab' => 'new-mexico-state', 'accent' => '#891216', 'secondary' => '#000000', 'teamId' => 144, 'helmet' => 'newmexicostate.png', 'conf' => 'cusa'],
    ['key' => 'SAM-HOUSTON', 'display' => 'Sam Houston', 'header' => 'SAM HOUSTON BEARKATS', 'short' => 'BEARKATS', 'compact' => 'samhouston', 'kebab' => 'sam-houston', 'accent' => '#F47321', 'secondary' => '#005EB8', 'teamId' => 256, 'helmet' => 'samhouston.png', 'conf' => 'cusa'],
    ['key' => 'WESTERN-KENTUCKY', 'display' => 'Western Kentucky', 'header' => 'WESTERN KENTUCKY HILLTOPPERS', 'short' => 'TOPPERS', 'compact' => 'westernkentucky', 'kebab' => 'western-kentucky', 'accent' => '#C60C30', 'secondary' => '#1E1E1E', 'teamId' => 175, 'helmet' => 'westernkentucky.png', 'conf' => 'cusa'],

    // Independents
    ['key' => 'UCONN', 'display' => 'UConn', 'header' => 'UCONN HUSKIES', 'short' => 'HUSKIES', 'compact' => 'uconn', 'kebab' => 'uconn', 'accent' => '#000E2F', 'secondary' => '#E4002B', 'teamId' => 139, 'helmet' => 'uconn.png', 'conf' => 'indep'],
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
        '#B3A369' => strtoupper($team['accent']),
        '#003057' => strtoupper($team['secondary']),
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

    $path = $destDir . '/' . $team['key'] . '.blade.php';
    file_put_contents($path, $html);
    echo "Wrote {$team['key']}\n";
}

echo 'Done: ' . count($teams) . " blades\n";
