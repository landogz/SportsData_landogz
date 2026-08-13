<?php

require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

// File name → team_id mapping
$nameToId = [
    'AIR FORCE'         => 119,
    'AKRON'             => 89,
    'ALABAMA'           => 116,
    'APPALACHIAN ST'    => 243,
    'ARIZONA'           => 102,
    'ARIZONA ST'        => 99,
    'ARKANSAS'          => 115,
    'ARKANSAS ST'       => 143,
    'ARMY'              => 82,
    'AUBURN'            => 113,
    'BALL ST'           => 93,
    'BAYLOR'            => 52,
    'BOISE ST'          => 130,
    'BOSTON COLL'       => 70,
    'BOWLING GREEN'     => 92,
    'BUFFALO'           => 85,
    'BYU'               => 121,
    'CALIFORNIA'        => 100,
    'C FLORIDA'         => 88,
    'C MICHIGAN'        => 90,
    'CHARLOTTE'         => 6486,
    'CINCINNATI'        => 75,
    'CLEMSON'           => 35,
    'COASTAL CAROLINA'  => 4571,
    'COLORADO'          => 46,
    'COLORADO ST'       => 120,
    'CONNECTICUT'       => 139,
    'DELAWARE'          => 150,
    'DUKE'              => 41,
    'E CAROLINA'        => 76,
    'E MICHIGAN'        => 96,
    'FLORIDA'           => 108,
    'FLORIDA ATL'       => 178,
    'FLORIDA INTL'      => 179,
    'FLORIDA ST'        => 33,
    'FRESNO ST'         => 132,
    'GEO SOUTHERN'      => 246,
    'GEORGIA'           => 107,
    'GEORGIA ST'        => 5247,
    'GEORGIA TECH'      => 37,
    'HAWAII'            => 127,
    'HOUSTON'           => 81,
    'ILLINOIS'          => 64,
    'INDIANA'           => 60,
    'IOWA'              => 58,
    'IOWA ST'           => 42,
    'J MADISON'         => 152,
    'JACKSONVILLE ST'   => 252,
    'KANSAS'            => 47,
    'KANSAS ST'         => 43,
    'KENNESAW ST'       => 16418,
    'KENT ST'           => 87,
    'KENTUCKY'          => 109,
    'LA LAFAYETTE'      => 145,
    'LA MONROE'         => 149,
    'LA TECH'           => 129,
    'LIBERTY'           => 280,
    'LSU'               => 117,
    'LOUISVILLE'        => 74,
    'MARSHALL'          => 83,
    'MARYLAND'          => 38,
    'MASSACHUSETTS'     => 154,
    'MEMPHIS'           => 77,
    'MIAMI FLA'         => 65,
    'MIAMI OH'          => 84,
    'MICHIGAN'          => 59,
    'MICHIGAN ST'       => 61,
    'MID TENNESSEE ST'  => 148,
    'MINNESOTA'         => 55,
    'MISSISSIPPI'       => 114,
    'MISSISSIPPI ST'    => 118,
    'MISSOURI'          => 45,
    'MISSOURI ST'       => 3165,
    'N CAROLINA'        => 36,
    'N ILLINOIS'        => 95,
    'N TEXAS'           => 147,
    'NAVY'              => 140,
    'NC STATE'          => 34,
    'NEBRASKA'          => 44,
    'NEVADA'            => 128,
    'NEW MEXICO'        => 126,
    'NEW MEXICO ST'     => 144,
    'NOTRE DAME'        => 137,
    'OHIO ST'           => 56,
    'OHIO U'            => 86,
    'OKLAHOMA'          => 48,
    'OKLAHOMA ST'       => 51,
    'OLD DOMINION'      => 6037,
    'OREGON'            => 97,
    'OREGON ST'         => 98,
    'PENN ST'           => 57,
    'PITTSBURGH'        => 66,
    'PURDUE'            => 63,
    'RICE'              => 134,
    'RUTGERS'           => 71,
    'S ALABAMA'         => 5819,
    'S CAROLINA'        => 111,
    'S FLORIDA'         => 138,
    'S MISSISSIPPI'     => 73,
    'SACRAMENTO ST'     => 15905,
    'SAM HOUSTON ST'    => 256,
    'SAN DIEGO ST'      => 124,
    'SAN JOSE ST'       => 131,
    'SMU'               => 133,
    'STANFORD'          => 106,
    'SYRACUSE'          => 69,
    'TCU'               => 80,
    'TEMPLE'            => 72,
    'TENNESSEE'         => 110,
    'TEXAS'             => 49,
    'TEXAS A&M'         => 50,
    'TEXAS EL PASO'     => 135,
    'TEXAS ST'          => 258,
    'TEXAS SAN ANTONIO' => 6183,
    'TEXAS TECH'        => 53,
    'TOLEDO'            => 91,
    'TROY ST'           => 142,
    'TULANE'            => 79,
    'TULSA'             => 136,
    'UAB'               => 78,
    'UCLA'              => 103,
    'UNLV'              => 123,
    'USC'               => 104,
    'UTAH'              => 122,
    'UTAH ST'           => 141,
    'VANDERBILT'        => 112,
    'VIRGINIA'          => 39,
    'VIRGINIA TECH'     => 67,
    'W KENTUCKY'        => 175,
    'W MICHIGAN'        => 94,
    'W VIRGINIA'        => 68,
    'WAKE FOREST'       => 40,
    'WASHINGTON'        => 105,
    'WASHINGTON ST'     => 101,
    'WISCONSIN'         => 54,
    'WYOMING'           => 125,
    'NORTHWESTERN'      => 62,
    // FCS teams (foes only — skip when team)
    'N DAKOTA ST'       => null,
    'IDAHO'             => null,
    'NC A&T'            => null,
    'MERCER'            => 16035,
];

// The file has no newlines — each row's RVNG value runs directly
// into the next row's Team name in the same tab-delimited token.
//
// Structure when split by \t:
//   [0..5]  = header fields (Team Foe Date Site TConf FConf)
//   [6]     = "RVNG" + team[1]          (header-RVNG merged with row-1 team)
//   [7]     = foe[1]
//   [8]     = date[1]
//   [9]     = site[1]
//   [10]    = tconf[1]
//   [11]    = fconf[1]
//   [12]    = rvng[1] + team[2]         (row-1 RVNG merged with row-2 team)
//   [13]    = foe[2]  ...and so on every 6 tokens
//
// Combined tokens are at indices 6, 12, 18, ... (step 6).
// From combined token: leading pattern = rvng of PREVIOUS row; remainder = team of THIS row.
// The RVNG of the very last row is a standalone token at the end.

$raw    = file_get_contents('C:/Users/ianzky/Downloads/CFB_2026Claude_schedule.txt');
$tokens = explode("\t", $raw);
$total  = count($tokens);

$records = [];

// Walk combined tokens at 6, 12, 18, ...
// Each combined token: {rvng_prev}{team_curr}
// The rvng for the CURRENT record is at the START of the NEXT combined token.
for ($ci = 6; $ci < $total - 5; $ci += 6) {
    $combined = trim($tokens[$ci]);

    // Strip leading RVNG pattern to get the team name for this record
    if ($ci === 6) {
        // First: prefix is literal "RVNG" column header
        $team = preg_replace('/^RVNG\s*/', '', $combined);
    } else {
        // Subsequent: prefix is previous record's RVNG value
        $team = preg_replace('/^[YNZ]\d*/', '', $combined);
    }
    $team = trim($team);

    $foe  = trim($tokens[$ci + 1] ?? '');
    $date = trim($tokens[$ci + 2] ?? '');
    // $site = $tokens[$ci + 3];  // unused
    // $tc   = $tokens[$ci + 4];
    // $fc   = $tokens[$ci + 5];

    // The RVNG for this record is the leading pattern of the NEXT combined token
    $nextCi = $ci + 6;
    if ($nextCi < $total) {
        $nextCombined = trim($tokens[$nextCi]);
        preg_match('/^([YNZ]\d*)/', $nextCombined, $rm);
        $rvng = $rm[1] ?? 'Z';
    } else {
        // Last record: RVNG is a standalone token at $ci+6 or last token
        $rvng = trim($tokens[$total - 1] ?? 'Z');
        preg_match('/^([YNZ]\d*)/', $rvng, $rm);
        $rvng = $rm[1] ?? 'Z';
    }

    $records[] = [$team, $foe, $date, $rvng];
}

echo 'Parsed ' . count($records) . " records\n";

// Validate a few
foreach (array_slice($records, 0, 5) as [$t, $f, $d, $r]) {
    echo "  $t | $f | $d | $r\n";
}
echo "  ...\n";
foreach (array_slice($records, -3) as [$t, $f, $d, $r]) {
    echo "  $t | $f | $d | $r\n";
}
echo "\n";

$updated  = 0;
$notFound = 0;
$skipped  = 0;
$unknown  = [];
$sqlLines = [];

foreach ($records as [$team, $foe, $date, $rvng]) {
    // Skip FCS foes (Z-prefix) or FCS teams
    if (str_starts_with($team, 'Z') || str_starts_with($foe, 'Z')) {
        $skipped++;
        continue;
    }
    // Skip blank
    if ($team === '' || !preg_match('#\d{2}/\d{2}/\d{2}#', $date)) {
        $skipped++;
        continue;
    }

    // Look up team_id
    if (!array_key_exists($team, $nameToId)) {
        $unknown[$team] = ($unknown[$team] ?? 0) + 1;
        continue;
    }
    $teamId = $nameToId[$team];
    if ($teamId === null) { $skipped++; continue; } // FCS

    // Convert date MM/DD/YY → YYYY-MM-DD
    preg_match('#(\d{2})/(\d{2})/(\d{2})#', $date, $m);
    $sqlDate = "20{$m[3]}-{$m[1]}-{$m[2]}";

    $cnt = DB::table('upcoming_events')
        ->where('team_id', $teamId)
        ->where('season', '2026')
        ->where('league', 2)
        ->whereRaw('DATE(game_date) = ?', [$sqlDate])
        ->count();

    if ($cnt === 0) {
        $notFound++;
        continue;
    }

    DB::table('upcoming_events')
        ->where('team_id', $teamId)
        ->where('season', '2026')
        ->where('league', 2)
        ->whereRaw('DATE(game_date) = ?', [$sqlDate])
        ->update(['rvng' => $rvng]);

    $sqlLines[] = "UPDATE upcoming_events SET rvng='$rvng' WHERE team_id=$teamId AND season='2026' AND league=2 AND DATE(game_date)='$sqlDate';";
    $updated += $cnt;
}

echo "Done.\n";
echo "Updated : $updated rows\n";
echo "Not found: $notFound\n";
echo "Skipped  : $skipped\n";
if ($unknown) {
    echo "Unknown team names (" . count($unknown) . " unique):\n";
    arsort($unknown);
    foreach (array_slice($unknown, 0, 20, true) as $n => $c) echo "  $n ($c times)\n";
}

if ($sqlLines) {
    $sqlFile = __DIR__ . '/cfb_rvng_production.sql';
    file_put_contents($sqlFile, implode("\n", $sqlLines) . "\n");
    echo "\nProduction SQL written to: cfb_rvng_production.sql (" . count($sqlLines) . " statements)\n";
}
