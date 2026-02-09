<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class MigrateRushingStatsFromBoxesData extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Extract and save CFB4 rushing stats from blade files
        $bladeFilesPath = resource_path('views/pages/sub-tables-cfb-2025_reg_seasons');
        $files = File::glob($bladeFilesPath . '/*.blade.php');
        
        foreach ($files as $file) {
            $content = File::get($file);
            $fileName = basename($file, '.blade.php');
            
            // Extract rushing stats using regex
            // Pattern for home team stats (RUSH, OYPR, PASS)
            if (preg_match('/<h6>RUSH:\s*(\d+)<\/h6>\s*<h6>OYPR:\s*([\d.]+)<\/h6>\s*<h6>PASS:\s*(\d+)<\/h6>/', $content, $homeMatches)) {
                $homeRush = $homeMatches[1] ?? null;
                $homeOypr = $homeMatches[2] ?? null;
                $homePass = $homeMatches[3] ?? null;
            } else {
                $homeRush = null;
                $homeOypr = null;
                $homePass = null;
            }
            
            // Pattern for away team stats (RUSH, DYPR, PASS)
            if (preg_match('/<h6>RUSH:\s*(\d+)<\/h6>\s*<h6>DYPR:\s*([\d.]+)<\/h6>\s*<h6>PASS:\s*(\d+)<\/h6>/', $content, $awayMatches)) {
                $awayRush = $awayMatches[1] ?? null;
                $awayDypr = $awayMatches[2] ?? null;
                $awayPass = $awayMatches[3] ?? null;
            } else {
                $awayRush = null;
                $awayDypr = null;
                $awayPass = null;
            }
            
            // Extract team name and year/record
            if (preg_match('/<h6 class="team_name">([^<]+)<\/h6>/', $content, $teamNameMatch)) {
                $teamName = trim($teamNameMatch[1] ?? '');
            } else {
                $teamName = '';
            }
            
            // Extract year and record info (e.g., "2025 Wins 10 • SEC • Rank #1")
            if (preg_match('/<small class="team_rank">([^<]+)<\/small>/', $content, $yearRecordMatch)) {
                $yearRecord = trim($yearRecordMatch[1] ?? '');
            } else {
                $yearRecord = '';
            }
            
            // Only proceed if we have at least some data
            if ($homeRush || $awayRush || $teamName) {
                // Try to find matching team in cfb4s table
                // First try by team name (convert to uppercase and match)
                $teamNameUpper = strtoupper($teamName);
                
                // Try to find team by matching team name patterns
                $team = DB::table('cfb4s')
                    ->join('teams', 'cfb4s.team_id', '=', 'teams.team_id')
                    ->where('cfb4s.game', 'today')
                    ->where(function($query) use ($teamNameUpper, $fileName) {
                        $query->whereRaw('UPPER(teams.team_name) LIKE ?', ['%' . str_replace(' ', '%', $teamNameUpper) . '%'])
                              ->orWhereRaw('UPPER(teams.team_name) LIKE ?', ['%' . str_replace('-', '%', strtoupper($fileName)) . '%']);
                    })
                    ->select('cfb4s.id', 'cfb4s.team_id', 'teams.team_name')
                    ->first();
                
                if ($team) {
                    // Prepare rushing stats data
                    $rushingStats = [
                        'home_rush' => $homeRush,
                        'home_oypr' => $homeOypr,
                        'home_pass' => $homePass,
                        'away_rush' => $awayRush,
                        'away_dypr' => $awayDypr,
                        'away_pass' => $awayPass,
                        'year_record' => $yearRecord
                    ];
                    
                    // Remove null values
                    $rushingStats = array_filter($rushingStats, function($value) {
                        return $value !== null && $value !== '';
                    });
                    
                    if (!empty($rushingStats)) {
                        // Update the record
                        DB::table('cfb4s')
                            ->where('id', $team->id)
                            ->update([
                                'RushingStats' => json_encode($rushingStats),
                                'updated_at' => now()
                            ]);
                    }
                }
            }
        }
        
        // For NFL4, we would need to check if there are similar files
        // For now, we'll just migrate any existing rushing_stats from BoxesData
        $nfl4Records = DB::table('nfl4s')
            ->where('game', 'today')
            ->whereNotNull('BoxesData')
            ->get();

        foreach ($nfl4Records as $record) {
            $boxesData = json_decode($record->BoxesData, true);
            
            if ($boxesData && is_array($boxesData)) {
                $rushingStats = null;
                
                // Check if rushing_stats exists in BoxesData
                if (isset($boxesData['rushing_stats']) && is_array($boxesData['rushing_stats'])) {
                    $rushingStats = $boxesData['rushing_stats'];
                    // Remove from BoxesData
                    unset($boxesData['rushing_stats']);
                    
                    // Update the record
                    DB::table('nfl4s')
                        ->where('id', $record->id)
                        ->update([
                            'BoxesData' => json_encode($boxesData),
                            'RushingStats' => json_encode($rushingStats),
                            'updated_at' => now()
                        ]);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Move RushingStats back to BoxesData for NFL4
        $nfl4Records = DB::table('nfl4s')
            ->where('game', 'today')
            ->whereNotNull('RushingStats')
            ->get();

        foreach ($nfl4Records as $record) {
            $boxesData = json_decode($record->BoxesData, true) ?: [];
            $rushingStats = json_decode($record->RushingStats, true);
            
            if ($rushingStats && is_array($rushingStats)) {
                $boxesData['rushing_stats'] = $rushingStats;
                
                DB::table('nfl4s')
                    ->where('id', $record->id)
                    ->update([
                        'BoxesData' => json_encode($boxesData),
                        'RushingStats' => null,
                        'updated_at' => now()
                    ]);
            }
        }

        // Move RushingStats back to BoxesData for CFB4
        $cfb4Records = DB::table('cfb4s')
            ->where('game', 'today')
            ->whereNotNull('RushingStats')
            ->get();

        foreach ($cfb4Records as $record) {
            $boxesData = json_decode($record->BoxesData, true) ?: [];
            $rushingStats = json_decode($record->RushingStats, true);
            
            if ($rushingStats && is_array($rushingStats)) {
                $boxesData['rushing_stats'] = $rushingStats;
                
                DB::table('cfb4s')
                    ->where('id', $record->id)
                    ->update([
                        'BoxesData' => json_encode($boxesData),
                        'RushingStats' => null,
                        'updated_at' => now()
                    ]);
            }
        }
    }
}
