<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ExtractAndSaveBoxesData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cfb4:extract-boxes-data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Extract ATS results data from blade files and save to database';

    /**
     * Team mapping: filename => team_id
     */
    protected $teamMapping = [
        'TEXAS' => 49,
        'PENN-ST' => 57,
        'GEORGIA' => 107,
        'OHIO-STATE' => 56,
        'CLEMSON' => 35,
        'LSU' => 117,
        'MIAMI' => 65,
        'NOTRE-DAME' => 137,
        'ALABAMA' => 116,
        'OREGON' => 97,
        'SOUTH-CAROLINA' => 111,
        'TEXAS-A-M' => 50,
        'SMU' => 133,
        'FLORIDA1' => 108,
        'KANSAS-ST' => 43,
        'MICHIGAN' => 59,
        'BYU' => 121,
        'ILLINOIS' => 64,
        'IOWA' => 58,
        'MISSOURI' => 45,
        'OKLAHOMA' => 48,
        'AUBURN' => 113,
        'USC' => 104,
        'ARIZONA-STATE' => 99,
        'OLE-MISS' => 4580,
        'INDIANA' => 60,
        'TEXAS-TECH' => 53,
        'UNLV' => 550,
        'MEMPHIS' => 77,
        'GEORGIA-TECH' => 37,
    ];

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Starting extraction of ATS results data...');
        
        $bladePath = resource_path('views/pages/sub-tables-cfb-2025_reg_seasons');
        $saved = 0;
        $skipped = 0;
        $errors = 0;

        foreach ($this->teamMapping as $teamFile => $teamId) {
            $filePath = $bladePath . '/' . $teamFile . '.blade.php';
            
            if (!File::exists($filePath)) {
                $this->warn("File not found: {$teamFile}.blade.php");
                $skipped++;
                continue;
            }

            try {
                // Find cfb4s record for this team first
                    $cfb4Record = DB::table('cfb4s')
                        ->where('team_id', $teamId)
                        ->where('game', 'today')
                        ->first();

                if (!$cfb4Record) {
                    $this->warn("No cfb4s record found for {$teamFile} (Team ID: {$teamId})");
                    $skipped++;
                    continue;
                }

                // Fetch current BoxesData from database
                $existingData = [];
                if ($cfb4Record->BoxesData) {
                    $decoded = json_decode($cfb4Record->BoxesData, true);
                    if ($decoded && is_array($decoded)) {
                        $existingData = $decoded;
                    }
                }

                // Extract data from blade file
                $content = File::get($filePath);
                $extractedData = $this->extractBoxesData($content, $teamFile);
                
                if ($extractedData) {
                    // Merge existing data with extracted data (extracted data takes precedence)
                    $mergedData = $this->mergeBoxesData($existingData, $extractedData);
                    
                    // Save merged data
                        DB::table('cfb4s')
                            ->where('id', $cfb4Record->id)
                        ->update(['BoxesData' => json_encode($mergedData)]);
                        
                        $this->info("✓ Saved data for {$teamFile} (Team ID: {$teamId})");
                    $saved++;
                } else {
                    // If no data extracted but existing data exists, keep existing data
                    if (!empty($existingData)) {
                        $this->info("✓ Preserved existing data for {$teamFile} (Team ID: {$teamId}) - no new data extracted");
                        $saved++;
                    } else {
                        $this->warn("No data extracted for {$teamFile} and no existing data");
                        $skipped++;
                    }
                }
            } catch (\Exception $e) {
                $this->error("Error processing {$teamFile}: " . $e->getMessage());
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
     * Extract boxes data from blade file content
     */
    protected function extractBoxesData($content, $teamFile)
    {
        $data = [
            'sec_foes' => [],
            'cfb_playoff' => [],
            'all_foes' => [],
            'q4' => []
        ];

        // Helper function to extract value from blade syntax with fallback
        $extractValueFromBlade = function($content, $label, $sectionKey, $sectionHeaderPattern = '') {
            // Pattern to match: label in h6, then @auth, then blade syntax with fallback value
            // Example: <h6>Home</h6> @auth <h6>{{ $boxes['sec_foes']['home'] ?? '7-6' }}</h6>
            if ($sectionHeaderPattern) {
                // sectionHeaderPattern is just the pattern content (without delimiters)
                $bladePattern = '/' . $sectionHeaderPattern . '.*?<h6[^>]*>' . preg_quote($label, '/') . '<\/h6>.*?@auth.*?<h6[^>]*>\{\{\s*\$boxes\[\'' . preg_quote($sectionKey, '/') . '\'\]\[[^\]]+\]\s*\?\?\s*\'([^\']+)\'\s*\}\}<\/h6>/is';
            } else {
                $bladePattern = '/<h6[^>]*>' . preg_quote($label, '/') . '<\/h6>.*?@auth.*?<h6[^>]*>\{\{\s*\$boxes\[\'' . preg_quote($sectionKey, '/') . '\'\]\[[^\]]+\]\s*\?\?\s*\'([^\']+)\'\s*\}\}<\/h6>/is';
            }
            
            if (preg_match($bladePattern, $content, $matches)) {
                return trim($matches[1] ?? '');
            }
            
            // Fallback: try old HTML pattern (rendered values)
            if ($sectionHeaderPattern) {
                $htmlPattern = '/' . $sectionHeaderPattern . '.*?<h6[^>]*>' . preg_quote($label, '/') . '<\/h6>.*?@auth.*?<h6>([\d-]+)<\/h6>/is';
            } else {
                $htmlPattern = '/<h6[^>]*>' . preg_quote($label, '/') . '<\/h6>.*?@auth.*?<h6>([\d-]+)<\/h6>/is';
            }
            
            if (preg_match($htmlPattern, $content, $matches)) {
                return trim($matches[1] ?? '');
            }
            
            return '';
        };

        // Extract SEC FOES section - match header with optional team name prefix in h6 tag
        // Pattern: <h6>TEAMNAME ATS RESULTS VS SEC FOES SINCE 2022</h6> or <h6>ATS RESULTS VS SEC FOES SINCE 2022</h6>
        $secStartPattern = '<h6[^>]*>[A-Z\s]*ATS RESULTS VS SEC FOES SINCE 2022<\/h6>';
        
        $data['sec_foes']['home'] = $extractValueFromBlade($content, 'Home', 'sec_foes', $secStartPattern);
        $data['sec_foes']['h_fav'] = $extractValueFromBlade($content, 'H Fav', 'sec_foes', $secStartPattern);
        $data['sec_foes']['h_dog'] = $extractValueFromBlade($content, 'H Dog', 'sec_foes', $secStartPattern);
        $data['sec_foes']['h_vrvg'] = $extractValueFromBlade($content, 'H vRvg', 'sec_foes', $secStartPattern);
        $data['sec_foes']['away'] = $extractValueFromBlade($content, 'Away', 'sec_foes', $secStartPattern);
        $data['sec_foes']['a_fav'] = $extractValueFromBlade($content, 'A Fav', 'sec_foes', $secStartPattern);
        $data['sec_foes']['a_dog'] = $extractValueFromBlade($content, 'A Dog', 'sec_foes', $secStartPattern);
        $data['sec_foes']['awrvg'] = $extractValueFromBlade($content, 'AwRvg', 'sec_foes', $secStartPattern);
        $data['sec_foes']['hm_off_away'] = $extractValueFromBlade($content, 'Hm off Away', 'sec_foes', $secStartPattern);
        $data['sec_foes']['second_bb_home'] = $extractValueFromBlade($content, '2nd BB Home', 'sec_foes', $secStartPattern);
        $data['sec_foes']['aw_off_home'] = $extractValueFromBlade($content, 'Aw off Home', 'sec_foes', $secStartPattern);
        $data['sec_foes']['second_bb_away'] = $extractValueFromBlade($content, '2nd BB Away', 'sec_foes', $secStartPattern);

        // Extract CFB PLAYOFF section - match header with optional team name prefix in h6 tag
        $playoffStartPattern = '<h6[^>]*>[A-Z\s]*vs CFB PLAYOFF TEAMS 2014<\/h6>';
        $data['cfb_playoff']['home'] = $extractValueFromBlade($content, 'Home', 'cfb_playoff', $playoffStartPattern);
        $data['cfb_playoff']['h_fav'] = $extractValueFromBlade($content, 'H Fav', 'cfb_playoff', $playoffStartPattern);
        $data['cfb_playoff']['h_dog'] = $extractValueFromBlade($content, 'H Dog', 'cfb_playoff', $playoffStartPattern);
        $data['cfb_playoff']['h_vrvg'] = $extractValueFromBlade($content, 'H vRvg', 'cfb_playoff', $playoffStartPattern);
        $data['cfb_playoff']['away'] = $extractValueFromBlade($content, 'Away', 'cfb_playoff', $playoffStartPattern);
        $data['cfb_playoff']['a_fav'] = $extractValueFromBlade($content, 'A Fav', 'cfb_playoff', $playoffStartPattern);
        $data['cfb_playoff']['a_dog'] = $extractValueFromBlade($content, 'A Dog', 'cfb_playoff', $playoffStartPattern);
        $data['cfb_playoff']['awrvg'] = $extractValueFromBlade($content, 'AwRvg', 'cfb_playoff', $playoffStartPattern);
        $data['cfb_playoff']['off_win'] = $extractValueFromBlade($content, 'Off Win', 'cfb_playoff', $playoffStartPattern);
        $data['cfb_playoff']['off_loss'] = $extractValueFromBlade($content, 'Off Loss', 'cfb_playoff', $playoffStartPattern);
        $data['cfb_playoff']['vs_conf'] = $extractValueFromBlade($content, 'vs Conf', 'cfb_playoff', $playoffStartPattern);
        $data['cfb_playoff']['non_conf'] = $extractValueFromBlade($content, 'Non Conf', 'cfb_playoff', $playoffStartPattern);

        // Extract ALL FOES section - match header with optional team name prefix in h6 tag
        $allFoesStartPattern = '<h6[^>]*>[A-Z\s]*ATS RESULTS vs ALL FOES SINCE 2022<\/h6>';
        $data['all_foes']['home'] = $extractValueFromBlade($content, 'Home', 'all_foes', $allFoesStartPattern);
        $data['all_foes']['h_fav'] = $extractValueFromBlade($content, 'H Fav', 'all_foes', $allFoesStartPattern);
        $data['all_foes']['h_dog'] = $extractValueFromBlade($content, 'H Dog', 'all_foes', $allFoesStartPattern);
        $data['all_foes']['h_vrvg'] = $extractValueFromBlade($content, 'H vRvg', 'all_foes', $allFoesStartPattern);
        $data['all_foes']['away'] = $extractValueFromBlade($content, 'Away', 'all_foes', $allFoesStartPattern);
        $data['all_foes']['a_fav'] = $extractValueFromBlade($content, 'A Fav', 'all_foes', $allFoesStartPattern);
        $data['all_foes']['a_dog'] = $extractValueFromBlade($content, 'A Dog', 'all_foes', $allFoesStartPattern);
        $data['all_foes']['awrvg'] = $extractValueFromBlade($content, 'AwRvg', 'all_foes', $allFoesStartPattern);
        $data['all_foes']['off_win'] = $extractValueFromBlade($content, 'Off Win', 'all_foes', $allFoesStartPattern);
        $data['all_foes']['off_loss'] = $extractValueFromBlade($content, 'Off Loss', 'all_foes', $allFoesStartPattern);
        $data['all_foes']['foe_off_win'] = $extractValueFromBlade($content, 'Foe off Win', 'all_foes', $allFoesStartPattern);
        $data['all_foes']['foe_off_loss'] = $extractValueFromBlade($content, 'Foe off Loss', 'all_foes', $allFoesStartPattern);

        // Extract Q4 section title and values
        // First, try to extract the title from blade syntax: {{ $boxes['q4']['title'] ?? 'TEAMNAME Q4 • ATS RESULTS Games 10-12 • 2022' }}
        if (preg_match('/\{\{\s*\$boxes\[\'q4\'\]\[\'title\'\]\s*\?\?\s*\'([^\']+)\'\s*\}\}/i', $content, $titleMatches)) {
            $data['q4']['title'] = trim($titleMatches[1] ?? 'Q4 • ATS RESULTS Games 10-12 • 2022');
        } else {
            // Fallback: try to extract from rendered HTML format
        if (preg_match('/<h6[^>]*>([^<]*Q4[^<]*ATS RESULTS[^<]*Games 10-12[^<]*2022[^<]*)<\/h6>/i', $content, $titleMatches)) {
            $data['q4']['title'] = trim($titleMatches[1] ?? 'Q4 • ATS RESULTS Games 10-12 • 2022');
        } else {
            $data['q4']['title'] = 'Q4 • ATS RESULTS Games 10-12 • 2022';
            }
        }
        
        // Extract Q4 values from blade syntax: HOME: {{ $boxes['q4']['home'] ?? '2-3' }} • AWAY: {{ $boxes['q4']['away'] ?? '2-2' }} • FAVS: {{ $boxes['q4']['favs'] ?? '4-5' }} • DOGS: {{ $boxes['q4']['dogs'] ?? '0-0' }}
        if (preg_match('/HOME:\s*\{\{\s*\$boxes\[\'q4\'\]\[\'home\'\]\s*\?\?\s*\'([^\']+)\'\s*\}\}.*?AWAY:\s*\{\{\s*\$boxes\[\'q4\'\]\[\'away\'\]\s*\?\?\s*\'([^\']+)\'\s*\}\}.*?FAVS:\s*\{\{\s*\$boxes\[\'q4\'\]\[\'favs\'\]\s*\?\?\s*\'([^\']+)\'\s*\}\}.*?DOGS:\s*\{\{\s*\$boxes\[\'q4\'\]\[\'dogs\'\]\s*\?\?\s*\'([^\']+)\'\s*\}\}/s', $content, $matches)) {
            $data['q4']['home'] = trim($matches[1] ?? '');
            $data['q4']['away'] = trim($matches[2] ?? '');
            $data['q4']['favs'] = trim($matches[3] ?? '');
            $data['q4']['dogs'] = trim($matches[4] ?? '');
        } else {
            // Fallback: try to extract from rendered HTML format
            if (preg_match('/Q4.*ATS RESULTS.*Games 10-12.*2022.*?HOME:\s*([\d-]+).*?AWAY:\s*([\d-]+).*?FAVS:\s*([\d-]+).*?DOGS:\s*([\d-]+)/s', $content, $matches)) {
                $data['q4']['home'] = trim($matches[1] ?? '');
                $data['q4']['away'] = trim($matches[2] ?? '');
                $data['q4']['favs'] = trim($matches[3] ?? '');
                $data['q4']['dogs'] = trim($matches[4] ?? '');
            }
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
