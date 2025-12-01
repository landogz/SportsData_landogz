<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Cfb4sSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // First, remove all existing records to start fresh
        DB::table('cfb4s')->truncate();

        // Get all CFB teams from the teams table
        // CFB teams typically have sport_id = 1 (football) and league_id = 2 (college)
        $cfbTeams = DB::table('teams')
            ->where('sport_id', 1)
            ->where('league_id', 2)
            ->get();

        // If no teams found with sport_id=1 and league_id=2, try alternative criteria
        if ($cfbTeams->isEmpty()) {
            // Try to find CFB teams by looking for common CFB team names
            $cfbTeams = DB::table('teams')
                ->where(function($query) {
                    $query->where('team_name', 'like', '%Alabama%')
                          ->orWhere('team_name', 'like', '%Georgia%')
                          ->orWhere('team_name', 'like', '%Michigan%')
                          ->orWhere('team_name', 'like', '%Ohio State%')
                          ->orWhere('team_name', 'like', '%Clemson%')
                          ->orWhere('team_name', 'like', '%LSU%')
                          ->orWhere('team_name', 'like', '%Florida%')
                          ->orWhere('team_name', 'like', '%Texas%')
                          ->orWhere('team_name', 'like', '%Oklahoma%')
                          ->orWhere('team_name', 'like', '%USC%')
                          ->orWhere('team_name', 'like', '%Notre Dame%')
                          ->orWhere('team_name', 'like', '%Penn State%')
                          ->orWhere('team_name', 'like', '%Wisconsin%')
                          ->orWhere('team_name', 'like', '%Iowa%')
                          ->orWhere('team_name', 'like', '%Minnesota%')
                          ->orWhere('team_name', 'like', '%Nebraska%')
                          ->orWhere('team_name', 'like', '%Illinois%')
                          ->orWhere('team_name', 'like', '%Indiana%')
                          ->orWhere('team_name', 'like', '%Purdue%')
                          ->orWhere('team_name', 'like', '%Northwestern%')
                          ->orWhere('team_name', 'like', '%Michigan State%')
                          ->orWhere('team_name', 'like', '%Maryland%')
                          ->orWhere('team_name', 'like', '%Rutgers%')
                          ->orWhere('team_name', 'like', '%Auburn%')
                          ->orWhere('team_name', 'like', '%Arkansas%')
                          ->orWhere('team_name', 'like', '%Kentucky%')
                          ->orWhere('team_name', 'like', '%Missouri%')
                          ->orWhere('team_name', 'like', '%Mississippi State%')
                          ->orWhere('team_name', 'like', '%Ole Miss%')
                          ->orWhere('team_name', 'like', '%South Carolina%')
                          ->orWhere('team_name', 'like', '%Tennessee%')
                          ->orWhere('team_name', 'like', '%Vanderbilt%')
                          ->orWhere('team_name', 'like', '%Texas A&M%')
                          ->orWhere('team_name', 'like', '%Boston College%')
                          ->orWhere('team_name', 'like', '%Duke%')
                          ->orWhere('team_name', 'like', '%Florida State%')
                          ->orWhere('team_name', 'like', '%Georgia Tech%')
                          ->orWhere('team_name', 'like', '%Louisville%')
                          ->orWhere('team_name', 'like', '%Miami%')
                          ->orWhere('team_name', 'like', '%NC State%')
                          ->orWhere('team_name', 'like', '%North Carolina%')
                          ->orWhere('team_name', 'like', '%Pittsburgh%')
                          ->orWhere('team_name', 'like', '%Syracuse%')
                          ->orWhere('team_name', 'like', '%Virginia%')
                          ->orWhere('team_name', 'like', '%Virginia Tech%')
                          ->orWhere('team_name', 'like', '%Wake Forest%')
                          ->orWhere('team_name', 'like', '%Baylor%')
                          ->orWhere('team_name', 'like', '%Iowa State%')
                          ->orWhere('team_name', 'like', '%Kansas%')
                          ->orWhere('team_name', 'like', '%Kansas State%')
                          ->orWhere('team_name', 'like', '%Oklahoma State%')
                          ->orWhere('team_name', 'like', '%TCU%')
                          ->orWhere('team_name', 'like', '%Texas Tech%')
                          ->orWhere('team_name', 'like', '%West Virginia%')
                          ->orWhere('team_name', 'like', '%Arizona%')
                          ->orWhere('team_name', 'like', '%Arizona State%')
                          ->orWhere('team_name', 'like', '%California%')
                          ->orWhere('team_name', 'like', '%Colorado%')
                          ->orWhere('team_name', 'like', '%Oregon%')
                          ->orWhere('team_name', 'like', '%Oregon State%')
                          ->orWhere('team_name', 'like', '%Stanford%')
                          ->orWhere('team_name', 'like', '%UCLA%')
                          ->orWhere('team_name', 'like', '%Utah%')
                          ->orWhere('team_name', 'like', '%Washington%')
                          ->orWhere('team_name', 'like', '%Washington State%');
                })
                ->get();
        }

        // If still no teams found, get all teams and we'll filter them manually
        if ($cfbTeams->isEmpty()) {
            $cfbTeams = DB::table('teams')->get();
        }

        // Define CFB team names manually to ensure we get all the right teams
        $cfbTeamNames = [
            'Alabama', 'Arkansas', 'Auburn', 'Florida', 'Georgia', 'Kentucky', 'LSU', 'Mississippi State', 
            'Missouri', 'Ole Miss', 'South Carolina', 'Tennessee', 'Texas A&M', 'Vanderbilt',
            'Illinois', 'Indiana', 'Iowa', 'Maryland', 'Michigan', 'Michigan State', 'Minnesota', 
            'Nebraska', 'Northwestern', 'Ohio State', 'Penn State', 'Purdue', 'Rutgers', 'Wisconsin',
            'Boston College', 'Clemson', 'Duke', 'Florida State', 'Georgia Tech', 'Louisville', 
            'Miami', 'NC State', 'North Carolina', 'Pittsburgh', 'Syracuse', 'Virginia', 'Virginia Tech', 'Wake Forest',
            'Baylor', 'Iowa State', 'Kansas', 'Kansas State', 'Oklahoma', 'Oklahoma State', 
            'TCU', 'Texas', 'Texas Tech', 'West Virginia',
            'Arizona', 'Arizona State', 'California', 'Colorado', 'Oregon', 'Oregon State', 
            'Stanford', 'UCLA', 'USC', 'Utah', 'Washington', 'Washington State'
        ];

        // Filter teams to only include CFB teams
        $filteredTeams = $cfbTeams->filter(function($team) use ($cfbTeamNames) {
            return in_array($team->team_name, $cfbTeamNames);
        });

        // Insert teams into cfb4s table (only today records)
        foreach ($filteredTeams as $team) {
            DB::table('cfb4s')->insert([
                'team_id' => $team->id,
                'line' => null,
                'home' => null,
                'away' => null,
                'day' => null,
                'favs' => null,
                'dogs' => null,
                'foe' => null,
                'dup_line' => null,
                'game' => 'today',
                'Active' => 'no',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Add team IDs 33 to 280 (only today records)
        for ($teamId = 33; $teamId <= 280; $teamId++) {
            DB::table('cfb4s')->insert([
                'team_id' => $teamId,
                'line' => null,
                'home' => null,
                'away' => null,
                'day' => null,
                'favs' => null,
                'dogs' => null,
                'foe' => null,
                'dup_line' => null,
                'game' => 'today',
                'Active' => 'no',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Add a special record for settings (team_id = 0)
        DB::table('cfb4s')->insert([
            'team_id' => 0,
            'line' => 'CFB 4 Point Play',
            'home' => date('Y-m-d'),
            'away' => null,
            'day' => null,
            'favs' => null,
            'dogs' => null,
            'foe' => null,
            'dup_line' => null,
            'game' => 'today',
            'Active' => 'yes',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Add a special record for total (team_id = -1)
        DB::table('cfb4s')->insert([
            'team_id' => -1,
            'line' => 'Total Teams: ' . ($filteredTeams->count() + 248), // 248 = 280 - 33 + 1
            'home' => null,
            'away' => null,
            'day' => null,
            'favs' => null,
            'dogs' => null,
            'foe' => null,
            'dup_line' => null,
            'game' => 'today',
            'Active' => 'no',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->command->info('CFB4s table seeded successfully with ' . $filteredTeams->count() . ' filtered teams and team IDs 33-280 (today only, no duplicates).');
    }
}
