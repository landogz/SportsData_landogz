<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class CfbHeaderWingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Truncate the table first
        DB::table('cfb_header_wings')->truncate();
        
        // Map file names to category names
        $fileCategoryMap = [
            'one-every-division-cfb.blade.php' => 'First Four',
            'two-every-division-cfb.blade.php' => 'Knockin On The Door',
            'three-every-division-cfb.blade.php' => 'Best Of the Rest',
            'four-every-division-cfb.blade.php' => 'Dirty Dozen',
            'five-every-division-cfb.blade.php' => 'Dirty Dozen 2',
            'six-every-division-cfb.blade.php' => 'Sleeper Cell'
        ];
        
        $bladeFilesPath = resource_path('views/pages/sub-title-division-cfb-2025_reg_seasons');
        $seasonType = 'regseason';
        $year = '2025';
        
        foreach ($fileCategoryMap as $fileName => $categoryName) {
            $filePath = $bladeFilesPath . '/' . $fileName;
            
            if (!File::exists($filePath)) {
                $this->command->warn("File not found: {$fileName}");
                continue;
            }
            
            $content = File::get($filePath);
            
            // Extract data using regex patterns
            $data = $this->extractData($content, $categoryName);
            
            if ($data) {
                DB::table('cfb_header_wings')->insert([
                    'category_name' => $categoryName,
                    'season_type' => $seasonType,
                    'year' => $year,
                    'favs' => $data['favs'] ?? '0-0',
                    'h_favs' => $data['h_favs'] ?? '0-0',
                    'dd_hf' => $data['dd_hf'] ?? '0-0',
                    'h_dogs' => $data['h_dogs'] ?? '0-0',
                    'su' => $data['su'] ?? '0-0',
                    'ats' => $data['ats'] ?? '0-0',
                    'ou' => $data['ou'] ?? '0-0',
                    'dogs' => $data['dogs'] ?? '0-0',
                    'r_dog' => $data['r_dog'] ?? '0-0',
                    'dd_rf' => $data['dd_rf'] ?? '0-0',
                    'r_favs' => $data['r_favs'] ?? '0-0',
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                
                $this->command->info("Processed: {$categoryName}");
            } else {
                $this->command->warn("Failed to extract data from: {$fileName}");
            }
        }
        
        $this->command->info("CFB Header Wings seeder completed!");
    }
    
    private function extractData($content, $categoryName)
    {
        $data = [];
        
        // Extract Favs (first occurrence after "Favs" label)
        // Handle both @auth and non-@auth patterns
        if (preg_match('/<h6>Favs<\/h6>\s*(?:@auth\s*)?<h6>(\d+-\d+)<\/h6>/s', $content, $matches)) {
            $data['favs'] = $matches[1];
        }
        
        // Extract H Favs
        if (preg_match('/<h6>H Favs<\/h6>\s*(?:@auth\s*)?<h6>(\d+-\d+)<\/h6>/s', $content, $matches)) {
            $data['h_favs'] = $matches[1];
        }
        
        // Extract DD HF
        if (preg_match('/<h6>DD HF<\/h6>\s*(?:@auth\s*)?<h6>(\d+-\d+)<\/h6>/s', $content, $matches)) {
            $data['dd_hf'] = $matches[1];
        }
        
        // Extract H Dogs
        if (preg_match('/<h6>H Dogs<\/h6>\s*(?:@auth\s*)?<h6>(\d+-\d+)<\/h6>/s', $content, $matches)) {
            $data['h_dogs'] = $matches[1];
        }
        
        // Extract SU (handle both with and without class)
        if (preg_match('/<h6[^>]*>SU<\/h6>\s*(?:@auth\s*)?<h6>(\d+-\d+)<\/h6>/s', $content, $matches)) {
            $data['su'] = $matches[1];
        }
        
        // Extract ATS (handle both with and without class)
        if (preg_match('/<h6[^>]*>ATS<\/h6>\s*(?:@auth\s*)?<h6>(\d+-\d+)<\/h6>/s', $content, $matches)) {
            $data['ats'] = $matches[1];
        }
        
        // Extract OU
        if (preg_match('/<h6>OU<\/h6>\s*(?:@auth\s*)?<h6>(\d+-\d+)<\/h6>/s', $content, $matches)) {
            $data['ou'] = $matches[1];
        }
        
        // Extract Dogs
        if (preg_match('/<h6>Dogs<\/h6>\s*(?:@auth\s*)?<h6>(\d+-\d+)<\/h6>/s', $content, $matches)) {
            $data['dogs'] = $matches[1];
        }
        
        // Extract R Dog
        if (preg_match('/<h6>R Dog<\/h6>\s*(?:@auth\s*)?<h6>(\d+-\d+)<\/h6>/s', $content, $matches)) {
            $data['r_dog'] = $matches[1];
        }
        
        // Extract DD RF
        if (preg_match('/<h6>DD RF<\/h6>\s*(?:@auth\s*)?<h6>(\d+-\d+)<\/h6>/s', $content, $matches)) {
            $data['dd_rf'] = $matches[1];
        }
        
        // Extract R Favs
        if (preg_match('/<h6>R Favs<\/h6>\s*(?:@auth\s*)?<h6>(\d+-\d+)<\/h6>/s', $content, $matches)) {
            $data['r_favs'] = $matches[1];
        }
        
        return $data;
    }
}
