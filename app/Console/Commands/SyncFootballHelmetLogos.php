<?php

namespace App\Console\Commands;

use App\Services\CfbHelmet\CfbHelmetService;
use App\Services\NflHelmet\NflHelmetService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Persist mapped NFL/CFB helmet paths onto teams.logo so odds/admin
 * show helmets even when the runtime OddsController override is not deployed yet.
 */
class SyncFootballHelmetLogos extends Command
{
    protected $signature = 'football:sync-helmet-logos
                            {--league=both : nfl, cfb, or both}
                            {--dry-run : Show changes without writing}';

    protected $description = 'Set teams.logo to mapped helmet assets for NFL and/or CFB franchises';

    public function handle(NflHelmetService $nflHelmets, CfbHelmetService $cfbHelmets): int
    {
        $league = strtolower((string) $this->option('league'));
        $dry = (bool) $this->option('dry-run');
        $updated = 0;

        if (in_array($league, ['nfl', 'both'], true)) {
            $updated += $this->syncLeague(1, $nflHelmets, $dry, 'NFL');
        }

        if (in_array($league, ['cfb', 'both', 'ncaaf'], true)) {
            $updated += $this->syncLeague(2, $cfbHelmets, $dry, 'CFB');
        }

        $this->info(($dry ? 'Dry-run: would update ' : 'Updated ') . $updated . ' team logo(s).');

        return self::SUCCESS;
    }

    private function syncLeague(int $leagueId, object $service, bool $dry, string $label): int
    {
        $rows = DB::table('teams')
            ->where('league_id', $leagueId)
            ->whereNotNull('team_id')
            ->get(['id', 'team_id', 'team_name', 'team_abbreviation', 'logo']);

        $count = 0;
        foreach ($rows as $row) {
            $path = $service->pathForOddsTeam(
                (int) $row->team_id,
                $row->team_name ?? null,
                $row->team_abbreviation ?? null
            );
            if ($path === null || $path === $row->logo) {
                continue;
            }

            $this->line(sprintf(
                '[%s] %s (%s) %s → %s',
                $label,
                $row->team_name ?? '?',
                $row->team_abbreviation ?? '',
                $row->logo ?? '(empty)',
                $path
            ));

            if (! $dry) {
                DB::table('teams')->where('id', $row->id)->update(['logo' => $path]);
            }
            $count++;
        }

        return $count;
    }
}
