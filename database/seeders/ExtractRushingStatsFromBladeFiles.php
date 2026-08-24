<?php

namespace Database\Seeders;

use App\Support\RushingStats\RushingStatsSanitizer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ExtractRushingStatsFromBladeFiles extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Extract and save CFB4 rushing stats from blade files
        $this->extractFromCfbFiles();
        
        // Extract and save NFL4 rushing stats from blade files
        $this->extractFromNflFiles();
        
        // Also migrate any existing rushing_stats from BoxesData for both CFB4 and NFL4
        $this->migrateFromBoxesData();
    }
    
    private function extractFromCfbFiles()
    {
        $bladeFilesPath = resource_path('views/pages/sub-tables-cfb-2025_reg_seasons');
        $files = File::glob($bladeFilesPath . '/*.blade.php');
        
        $processed = 0;
        $skipped = 0;
        
        foreach ($files as $file) {
            $content = File::get($file);
            $fileName = basename($file, '.blade.php');
            
            // Skip .lnk files
            if (strpos($fileName, '.lnk') !== false) {
                continue;
            }
            
            // Extract data
            $data = $this->extractRushingStats($content);
            
            if ($data && ($data['home_rush'] || $data['away_rush'] || $data['team_name'])) {
                // Try to find matching team in cfb4s table
                $team = $this->findTeam('cfb4s', $data['team_name'], $fileName);
                
                if ($team) {
                    $rushingStats = array_filter([
                        'home_rush' => $data['home_rush'],
                        'home_oypr' => $data['home_oypr'],
                        'home_pass' => $data['home_pass'],
                        'away_rush' => $data['away_rush'],
                        'away_dypr' => $data['away_dypr'],
                        'away_pass' => $data['away_pass'],
                        'year_record' => $data['year_record']
                    ], function($value) {
                        return $value !== null && $value !== '';
                    });
                    
                    if (!empty($rushingStats)) {
                        DB::table('cfb4s')
                            ->where('id', $team->id)
                            ->update([
                                'RushingStats' => json_encode($rushingStats),
                                'updated_at' => now()
                            ]);
                        
                        $processed++;
                        $this->command->info("CFB4 Processed: {$data['team_name']} ({$fileName}) - Team ID: {$team->team_id}");
                    }
                } else {
                    $skipped++;
                    $this->command->warn("CFB4 Skipped: {$data['team_name']} ({$fileName}) - No matching team found");
                }
            }
        }
        
        $this->command->info("CFB4 Migration complete! Processed: {$processed}, Skipped: {$skipped}");
    }
    
    private function extractFromNflFiles()
    {
        $bladeFilesPath = resource_path('views/pages/sub-tables-2025_reg');
        $files = File::glob($bladeFilesPath . '/*.blade.php');
        
        $processed = 0;
        $skipped = 0;
        
        foreach ($files as $file) {
            $content = File::get($file);
            $fileName = basename($file, '.blade.php');
            
            // Skip non-team files
            if (in_array($fileName, ['light-green-dark-tables'])) {
                continue;
            }
            
            // Extract data
            $data = $this->extractRushingStats($content, true);
            
            if ($data && ($data['home_rush'] || $data['away_rush'] || $data['team_name'])) {
                // Try to find matching team in nfl4s table
                $team = $this->findTeam('nfl4s', $data['team_name'], $fileName);
                
                if ($team) {
                    $rushingStats = array_filter([
                        'home_rush' => $data['home_rush'],
                        'home_oypr' => $data['home_oypr'],
                        'home_pass' => $data['home_pass'],
                        'away_rush' => $data['away_rush'],
                        'away_dypr' => $data['away_dypr'],
                        'away_pass' => $data['away_pass'],
                        'year_record' => $data['year_record']
                    ], function($value) {
                        return $value !== null && $value !== '';
                    });
                    
                    if (!empty($rushingStats)) {
                        DB::table('nfl4s')
                            ->where('id', $team->id)
                            ->update([
                                'RushingStats' => json_encode($rushingStats),
                                'updated_at' => now()
                            ]);
                        
                        $processed++;
                        $this->command->info("NFL4 Processed: {$data['team_name']} ({$fileName}) - Team ID: {$team->team_id}");
                    }
                } else {
                    $skipped++;
                    $this->command->warn("NFL4 Skipped: {$data['team_name']} ({$fileName}) - No matching team found");
                }
            }
        }
        
        $this->command->info("NFL4 Migration complete! Processed: {$processed}, Skipped: {$skipped}");
    }
    
    private function extractRushingStats($content, $isNfl = false)
    {
        $data = [
            'home_rush' => null,
            'home_oypr' => null,
            'home_pass' => null,
            'away_rush' => null,
            'away_dypr' => null,
            'away_pass' => null,
            'team_name' => '',
            'year_record' => ''
        ];
        
        // Find all RUSH/OYPR/DYPR/PASS patterns - handle @auth blocks
        // Match pattern: RUSH: number, then OYPR or DYPR: number, then PASS: number
        preg_match_all('/<h6>RUSH:\s*(?:@auth\s*)?(\d+)(?:@else[^<]*@endauth)?<\/h6>\s*<h6>(?:OYPR|DYPR|@auth\s*(?:OYPR|DYPR)):\s*(?:@auth\s*)?([\d.]+)(?:@else[^<]*@endauth)?<\/h6>\s*<h6>PASS:\s*(?:@auth\s*)?(\d+)(?:@else[^<]*@endauth)?<\/h6>/s', $content, $allMatches, PREG_SET_ORDER);
        
        if (count($allMatches) >= 2) {
            // Find which one is OYPR (home) and which is DYPR (away)
            foreach ($allMatches as $match) {
                $fullMatch = $match[0];
                if (strpos($fullMatch, 'OYPR') !== false && !$data['home_rush']) {
                    $data['home_rush'] = $match[1] ?? null;
                    $data['home_oypr'] = $match[2] ?? null;
                    $data['home_pass'] = $match[3] ?? null;
                } elseif (strpos($fullMatch, 'DYPR') !== false && !$data['away_rush']) {
                    $data['away_rush'] = $match[1] ?? null;
                    $data['away_dypr'] = $match[2] ?? null;
                    $data['away_pass'] = $match[3] ?? null;
                }
            }
            
            // If we still don't have both, use position (first = home, second = away)
            if (!$data['home_rush'] && isset($allMatches[0])) {
                $data['home_rush'] = $allMatches[0][1] ?? null;
                $data['home_oypr'] = $allMatches[0][2] ?? null;
                $data['home_pass'] = $allMatches[0][3] ?? null;
            }
            if (!$data['away_rush'] && isset($allMatches[1])) {
                $data['away_rush'] = $allMatches[1][1] ?? null;
                $data['away_dypr'] = $allMatches[1][2] ?? null;
                $data['away_pass'] = $allMatches[1][3] ?? null;
            }
        }
        
        // Extract team name
        if ($isNfl) {
            // NFL format: <h6>TAMPA BAY BUCANEERS • NFC SOUTH</h6>
            if (preg_match('/<h6>([A-Z][A-Z\s]+(?:COWBOYS|GIANTS|EAGLES|COMMANDERS|BEARS|LIONS|PACKERS|VIKINGS|FALCONS|PANTHERS|SAINTS|BUCCANEERS|CARDINALS|RAMS|49ERS|SEAHAWKS|BILLS|DOLPHINS|PATRIOTS|JETS|RAVENS|BENGALS|BROWNS|STEELERS|TEXANS|COLTS|JAGUARS|TITANS|BRONCOS|CHIEFS|RAIDERS|CHARGERS)[^<]*)<\/h6>/', $content, $teamNameMatch)) {
                $data['team_name'] = trim($teamNameMatch[1] ?? '');
                // Remove division part if present (e.g., " • NFC SOUTH")
                $data['team_name'] = preg_replace('/\s*•\s*[A-Z\s]+$/', '', $data['team_name']);
            }
        } else {
            // CFB format: <h6 class="team_name">TEXAS LONGHORNS</h6>
            if (preg_match('/<h6[^>]*class="team_name"[^>]*>([^<]+)<\/h6>/', $content, $teamNameMatch)) {
                $data['team_name'] = trim($teamNameMatch[1] ?? '');
            }
        }
        
        // Extract year and record info
        // CFB format: <small class="team_rank">2025 Wins 10 • SEC • Rank #1</small>
        // NFL format: <small>2024 • 10-7 | 1st • Win Total: 9.5</small>
        if (preg_match('/<small[^>]*>([^<]+(?:2024|2025)[^<]*(?:\d+-\d+|\d+\.\d+|Wins\s+\d+)[^<]*)<\/small>/', $content, $yearRecordMatch)) {
            $yearRecord = trim($yearRecordMatch[1] ?? '');

            // These views are database-driven now, so the <small> often holds a
            // Blade echo. Keep its fallback text, never the expression itself.
            if (RushingStatsSanitizer::looksLikeBlade($yearRecord)) {
                $yearRecord = RushingStatsSanitizer::unwrap($yearRecord) ?? '';
            }

            $data['year_record'] = $yearRecord;
        }
        
        return $data;
    }
    
    private function findTeam($table, $teamName, $fileName)
    {
        $teamNameUpper = strtoupper($teamName);
        $fileNameUpper = strtoupper(str_replace('-', ' ', $fileName));
        
        // CFB team name cleaning
        $cfbSuffixes = [' LONGHORNS', ' TIGERS', ' BULLDOGS', ' BUCKEYES', ' SOONERS', ' AGGIES', ' REBELS', ' TAR HEELS', ' WOLFPACK', ' HURRICANES', ' FIGHTING IRISH', ' TROJANS', ' DUCKS', ' BEAVERS', ' COUGARS', ' HUSKIES', ' UTAH', ' WILDCATS', ' JAYHAWKS', ' CARDINALS', ' GATORS', ' VOLUNTEERS', ' GAMECOCKS', ' RAZORBACKS', ' CRIMSON TIDE'];
        
        // NFL team name cleaning
        $nflSuffixes = [' COWBOYS', ' GIANTS', ' EAGLES', ' COMMANDERS', ' BEARS', ' LIONS', ' PACKERS', ' VIKINGS', ' FALCONS', ' PANTHERS', ' SAINTS', ' BUCCANEERS', ' CARDINALS', ' RAMS', ' 49ERS', ' SEAHAWKS', ' BILLS', ' DOLPHINS', ' PATRIOTS', ' JETS', ' RAVENS', ' BENGALS', ' BROWNS', ' STEELERS', ' TEXANS', ' COLTS', ' JAGUARS', ' TITANS', ' BRONCOS', ' CHIEFS', ' RAIDERS', ' CHARGERS'];
        
        $suffixes = $table === 'cfb4s' ? $cfbSuffixes : $nflSuffixes;
        $teamNameClean = str_replace($suffixes, '', $teamNameUpper);
        
        return DB::table($table)
            ->join('teams', $table . '.team_id', '=', 'teams.team_id')
            ->where($table . '.game', 'today')
            ->where(function($query) use ($teamNameUpper, $fileNameUpper, $teamNameClean) {
                $query->whereRaw('UPPER(teams.team_name) LIKE ?', ['%' . $teamNameClean . '%'])
                      ->orWhereRaw('UPPER(teams.team_name) LIKE ?', ['%' . str_replace(' ', '%', $teamNameUpper) . '%'])
                      ->orWhereRaw('UPPER(teams.team_name) LIKE ?', ['%' . $fileNameUpper . '%'])
                      ->orWhereRaw('UPPER(teams.team_name) = ?', [$teamNameUpper]);
            })
            ->select($table . '.id', $table . '.team_id', 'teams.team_name')
            ->first();
    }
    
    private function migrateFromBoxesData()
    {
        // Migrate CFB4 data from BoxesData
        $cfb4Records = DB::table('cfb4s')
            ->where('game', 'today')
            ->whereNotNull('BoxesData')
            ->whereNull('RushingStats')
            ->get();

        $cfb4Migrated = 0;
        foreach ($cfb4Records as $record) {
            $boxesData = json_decode($record->BoxesData, true);
            
            if ($boxesData && is_array($boxesData) && isset($boxesData['rushing_stats'])) {
                $rushingStats = $boxesData['rushing_stats'];
                unset($boxesData['rushing_stats']);
                
                DB::table('cfb4s')
                    ->where('id', $record->id)
                    ->update([
                        'BoxesData' => json_encode($boxesData),
                        'RushingStats' => json_encode($rushingStats),
                        'updated_at' => now()
                    ]);
                
                $cfb4Migrated++;
            }
        }
        
        // Migrate NFL4 data from BoxesData
        $nfl4Records = DB::table('nfl4s')
            ->where('game', 'today')
            ->whereNotNull('BoxesData')
            ->whereNull('RushingStats')
            ->get();

        $nfl4Migrated = 0;
        foreach ($nfl4Records as $record) {
            $boxesData = json_decode($record->BoxesData, true);
            
            if ($boxesData && is_array($boxesData) && isset($boxesData['rushing_stats'])) {
                $rushingStats = $boxesData['rushing_stats'];
                unset($boxesData['rushing_stats']);
                
                DB::table('nfl4s')
                    ->where('id', $record->id)
                    ->update([
                        'BoxesData' => json_encode($boxesData),
                        'RushingStats' => json_encode($rushingStats),
                        'updated_at' => now()
                    ]);
                
                $nfl4Migrated++;
            }
        }
        
        if ($cfb4Migrated > 0 || $nfl4Migrated > 0) {
            $this->command->info("Migrated from BoxesData - CFB4: {$cfb4Migrated}, NFL4: {$nfl4Migrated}");
        }
    }
}
