<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ExtractAndSaveNfl4BoxesData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'nfl4:extract-boxes-data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Extract ATS results data from NFL blade files and save to database';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Starting extraction of NFL ATS results data...');
        
        $bladePath = resource_path('views/pages/sub-tables-2025_reg');
        $saved = 0;
        $skipped = 0;
        $errors = 0;

        // Get all NFL team files from the directory
        $files = File::files($bladePath);
        
        foreach ($files as $file) {
            $filename = $file->getFilenameWithoutExtension();
            
            // Skip non-team files
            if (strpos($filename, 'light-green') !== false || strpos($filename, 'template') !== false) {
                continue;
            }

            try {
                // Find nfl4s record by team name (matching logic)
                $teamName = $this->extractTeamNameFromFilename($filename);
                $nfl4Record = $this->findNfl4RecordByTeamName($teamName);
                
                if (!$nfl4Record) {
                    $this->warn("No nfl4s record found for {$filename} (Team: {$teamName})");
                    $skipped++;
                    continue;
                }

                // Fetch current BoxesData from database
                $existingData = [];
                if ($nfl4Record->BoxesData) {
                    $decoded = json_decode($nfl4Record->BoxesData, true);
                    if ($decoded && is_array($decoded)) {
                        $existingData = $decoded;
                    }
                }

                // Extract data from blade file
                $content = File::get($file->getPathname());
                $extractedData = $this->extractBoxesData($content, $filename);
                
                if ($extractedData) {
                    // Merge existing data with extracted data (extracted data takes precedence)
                    $mergedData = $this->mergeBoxesData($existingData, $extractedData);
                    
                    // Save merged data
                    DB::table('nfl4s')
                        ->where('id', $nfl4Record->id)
                        ->update(['BoxesData' => json_encode($mergedData)]);
                    
                    $this->info("✓ Saved data for {$filename} (Team: {$teamName}, ID: {$nfl4Record->id})");
                    $saved++;
                } else {
                    // If no data extracted but existing data exists, keep existing data
                    if (!empty($existingData)) {
                        $this->info("✓ Preserved existing data for {$filename} (Team: {$teamName}) - no new data extracted");
                        $saved++;
                    } else {
                        $this->warn("No data extracted for {$filename} and no existing data");
                        $skipped++;
                    }
                }
            } catch (\Exception $e) {
                $this->error("Error processing {$filename}: " . $e->getMessage());
                $errors++;
            }
        }

        $this->info("\n=== Summary ===");
        $this->info("Saved: {$saved}");
        $this->info("Skipped: {$skipped}");
        $this->info("Errors: {$errors}");

        return 0;
    }

    /**
     * Extract team name from filename
     */
    protected function extractTeamNameFromFilename($filename)
    {
        // Convert filename like "dallas-cowboys" or "DALLAS-COWBOYS" to team name
        // Remove hyphens and convert to title case, then match with database
        $parts = explode('-', strtolower($filename));
        $teamName = implode(' ', array_map('ucfirst', $parts));
        
        // Handle special cases
        $specialCases = [
            'dallas cowboys' => 'Dallas',
            'ny giants' => 'NY Giants',
            'la rams' => 'LA Rams',
            'las vegas raiders' => 'Las Vegas',
            'los angeles chargers' => 'Los Angeles',
            'san francisco 49ers' => 'San Francisco',
            'tampa bay bucaneers' => 'Tampa Bay',
            'new england patriots' => 'New England',
            'new orleans saints' => 'New Orleans',
            'new york jets' => 'NY Jets',
            'kansas city chiefs' => 'Kansas City',
            'green bay packers' => 'Green Bay',
        ];
        
        if (isset($specialCases[strtolower($teamName)])) {
            return $specialCases[strtolower($teamName)];
        }
        
        // For most teams, return first word (e.g., "Dallas", "Arizona", "Atlanta")
        return ucfirst($parts[0]);
    }

    /**
     * Find nfl4s record by team name
     */
    protected function findNfl4RecordByTeamName($teamName)
    {
        // Try to find by matching team_name in teams table
        $record = DB::table('nfl4s')
            ->join('teams', 'nfl4s.team_id', '=', 'teams.id')
            ->join('teams_name', 'teams.team_id', '=', 'teams_name.team_id')
            ->where('nfl4s.game', 'today')
            ->where(function($query) use ($teamName) {
                $query->where('teams_name.team_location', 'LIKE', "%{$teamName}%")
                      ->orWhere('teams_name.team_nickname', 'LIKE', "%{$teamName}%");
            })
            ->select('nfl4s.*')
            ->first();
        
        return $record;
    }

    /**
     * Extract boxes data from blade file content
     */
    protected function extractBoxesData($content, $teamFile)
    {
        $data = [
            'all_foes' => [],
            'division_data' => [],
            'q3' => []
        ];

        // Helper function to extract value after label and @auth
        $extractValue = function($content, $label, $sectionStart = '') {
            $pattern = $sectionStart 
                ? '/' . preg_quote($sectionStart, '/') . '.*?<h6[^>]*>' . preg_quote($label, '/') . '<\/h6>.*?@auth.*?<h6>([\d-]+)<\/h6>/s'
                : '/<h6[^>]*>' . preg_quote($label, '/') . '<\/h6>.*?@auth.*?<h6>([\d-]+)<\/h6>/s';
            
            if (preg_match($pattern, $content, $matches)) {
                return trim($matches[1] ?? '');
            }
            return '';
        };

        // Extract ALL FOES section
        $allFoesStart = 'ATS RESULTS VS ALL FOES SINCE';
        $data['all_foes']['home'] = $extractValue($content, 'Home', $allFoesStart);
        $data['all_foes']['h_fav'] = $extractValue($content, 'H Fav', $allFoesStart);
        $data['all_foes']['h_dog'] = $extractValue($content, 'H Dog', $allFoesStart);
        $data['all_foes']['h_conf'] = $extractValue($content, 'H Conf', $allFoesStart);
        $data['all_foes']['away'] = $extractValue($content, 'Away', $allFoesStart);
        $data['all_foes']['a_fav'] = $extractValue($content, 'A Fav', $allFoesStart);
        $data['all_foes']['a_dog'] = $extractValue($content, 'A Dog', $allFoesStart);
        $data['all_foes']['a_conf'] = $extractValue($content, 'A Conf', $allFoesStart);
        $data['all_foes']['hm_off_away'] = $extractValue($content, 'Hm off Away', $allFoesStart);
        $data['all_foes']['second_bb_home'] = $extractValue($content, '2nd BB Home', $allFoesStart);
        $data['all_foes']['aw_off_home'] = $extractValue($content, 'Aw off Home', $allFoesStart);
        $data['all_foes']['second_bb_away'] = $extractValue($content, '2nd BB Away', $allFoesStart);

        // Extract DIVISION DATA section
        $divisionStart = 'DIVISION DATA SINCE';
        $data['division_data']['h_favs'] = $extractValue($content, 'H Favs', $divisionStart);
        $data['division_data']['h_dogs'] = $extractValue($content, 'H Dogs', $divisionStart);
        $data['division_data']['h_vrvg'] = $extractValue($content, 'H vRvg', $divisionStart);
        $data['division_data']['a_favs'] = $extractValue($content, 'A Favs', $divisionStart);
        $data['division_data']['a_dogs'] = $extractValue($content, 'A Dogs', $divisionStart);
        $data['division_data']['a_wrvg'] = $extractValue($content, 'A wRvg', $divisionStart);
        $data['division_data']['before_div'] = $extractValue($content, 'Before Div', $divisionStart);
        $data['division_data']['second_bb_div'] = $extractValue($content, '2nd BB Div', $divisionStart);
        $data['division_data']['after_div'] = $extractValue($content, 'After Div', $divisionStart);

        // Extract Q3 section title and values
        // First, try to extract the title - format: "TEAMNAME Q3 • ATS RESULTS GAMES 9-12 • 2022"
        if (preg_match('/<h6[^>]*>([^<]*Q3[^<]*ATS RESULTS[^<]*GAMES 9-12[^<]*2022[^<]*)<\/h6>/i', $content, $titleMatches)) {
            $data['q3']['title'] = trim($titleMatches[1] ?? 'Q3 • ATS RESULTS GAMES 9-12 • 2022');
        } else {
            $data['q3']['title'] = 'Q3 • ATS RESULTS GAMES 9-12 • 2022';
        }
        
        // Extract Q3 values - format: HOME: 6-4 • AWAY: 5-5 • FAVS: 7-2 • DOGS: 3-5
        if (preg_match('/Q3.*ATS RESULTS.*GAMES 9-12.*2022.*?HOME:\s*([\d-]+).*?AWAY:\s*([\d-]+).*?FAVS:\s*([\d-]+).*?DOGS:\s*([\d-]+)/s', $content, $matches)) {
            $data['q3']['home'] = trim($matches[1] ?? '');
            $data['q3']['away'] = trim($matches[2] ?? '');
            $data['q3']['favs'] = trim($matches[3] ?? '');
            $data['q3']['dogs'] = trim($matches[4] ?? '');
        }

        // Check if we extracted any data
        $hasData = false;
        foreach ($data as $section) {
            if (!empty($section)) {
                $hasData = true;
                break;
            }
        }

        return $hasData ? $data : null;
    }

    /**
     * Merge existing boxes data with extracted data
     * Extracted data takes precedence, but existing data is preserved if not found in extracted data
     */
    protected function mergeBoxesData($existingData, $extractedData)
    {
        // Start with existing data
        $merged = $existingData;

        // Merge each section from extracted data
        foreach ($extractedData as $section => $sectionData) {
            // Initialize section if it doesn't exist
            if (!isset($merged[$section])) {
                $merged[$section] = [];
            }

            // If extracted section data is an array, merge it
            if (is_array($sectionData)) {
                foreach ($sectionData as $key => $value) {
                    // Use extracted value if it's not empty (including '0' as valid)
                    // Otherwise, preserve existing value if it exists
                    if ($value !== '' && $value !== null) {
                        $merged[$section][$key] = $value;
                    } elseif (!isset($merged[$section][$key])) {
                        // Only set empty value if no existing value exists
                        $merged[$section][$key] = $value;
                    }
                    // If extracted is empty but existing has value, keep existing (already in $merged)
                }
            } else {
                // If it's a direct value (like a string), use extracted value if not empty
                if ($sectionData !== '' && $sectionData !== null) {
                    $merged[$section] = $sectionData;
                } elseif (!isset($merged[$section])) {
                    $merged[$section] = $sectionData;
                }
                // If extracted is empty but existing has value, keep existing (already in $merged)
            }
        }

        return $merged;
    }
}

