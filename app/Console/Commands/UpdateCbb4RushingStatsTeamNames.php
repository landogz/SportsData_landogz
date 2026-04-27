<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class UpdateCbb4RushingStatsTeamNames extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cbb4:update-rushing-stats-team-names {--dry-run : Run without making changes}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update team names in RushingStats JSON field for cbb4s table';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $dryRun = $this->option('dry-run');
        
        if ($dryRun) {
            $this->info('🔍 DRY RUN MODE - No changes will be made');
        }
        
        $this->info('Starting to update team names in RushingStats...');
        
        // Get all cbb4s records with RushingStats
        $records = DB::table('cbb4s')
            ->join('teams', 'cbb4s.team_id', '=', 'teams.id')
            ->select('cbb4s.id', 'cbb4s.team_id', 'cbb4s.RushingStats', 'teams.team_name', 'teams.team_fullname')
            ->whereNotNull('cbb4s.RushingStats')
            ->where('cbb4s.RushingStats', '!=', '')
            ->where('teams.league_id', 4)
            ->where('teams.sport_id', 2)
            ->get();
        
        $updated = 0;
        $skipped = 0;
        $errors = 0;
        
        foreach ($records as $record) {
            try {
                // Decode the RushingStats JSON
                $rushingStats = json_decode($record->RushingStats, true);
                
                if (!is_array($rushingStats)) {
                    $this->warn("⚠️  Record ID {$record->id}: Invalid JSON in RushingStats");
                    $errors++;
                    continue;
                }
                
                // Get the team name (use team_fullname if available, otherwise team_name)
                $teamName = $record->team_fullname ?: $record->team_name;
                $newTeamName = strtoupper($teamName);
                
                // Check if team_name exists and if it needs updating
                $currentTeamName = $rushingStats['team_name'] ?? '';
                
                if ($currentTeamName === $newTeamName) {
                    $this->line("✓ Record ID {$record->id} ({$teamName}): Already correct");
                    $skipped++;
                    continue;
                }
                
                // Update the team_name in the JSON
                $rushingStats['team_name'] = $newTeamName;
                
                // Encode back to JSON
                $updatedJson = json_encode($rushingStats, JSON_UNESCAPED_UNICODE);
                
                if ($dryRun) {
                    $this->info("🔍 Would update Record ID {$record->id}:");
                    $this->line("   Team: {$teamName}");
                    $this->line("   Old: {$currentTeamName}");
                    $this->line("   New: {$newTeamName}");
                } else {
                    // Update the database
                    DB::table('cbb4s')
                        ->where('id', $record->id)
                        ->update(['RushingStats' => $updatedJson]);
                    
                    $this->info("✓ Updated Record ID {$record->id}: {$teamName}");
                    $this->line("   Changed: '{$currentTeamName}' → '{$newTeamName}'");
                }
                
                $updated++;
                
            } catch (\Exception $e) {
                $this->error("✗ Error processing Record ID {$record->id}: " . $e->getMessage());
                $errors++;
            }
        }
        
        $this->newLine();
        $this->info('═══════════════════════════════════════');
        if ($dryRun) {
            $this->info("🔍 DRY RUN COMPLETE");
        } else {
            $this->info("✅ UPDATE COMPLETE");
        }
        $this->info("═══════════════════════════════════════");
        $this->info("Total records processed: " . $records->count());
        $this->info("Updated: {$updated}");
        $this->info("Skipped (already correct): {$skipped}");
        $this->info("Errors: {$errors}");
        
        if ($dryRun && $updated > 0) {
            $this->newLine();
            $this->comment("💡 Run without --dry-run to apply these changes");
        }
        
        return 0;
    }
}
