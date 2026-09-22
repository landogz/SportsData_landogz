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
                            {--dry-run : Show changes without writing}
                            {--diagnose : Print resolver diagnostics}';

    protected $description = 'Set teams.logo to mapped helmet assets for NFL and/or CFB franchises';

    public function handle(NflHelmetService $nflHelmets, CfbHelmetService $cfbHelmets): int
    {
        $league = strtolower((string) $this->option('league'));
        $dry = (bool) $this->option('dry-run');
        $updated = 0;

        if ((bool) $this->option('diagnose') || in_array($league, ['nfl', 'both'], true)) {
            $this->printNflDiagnostics();
        }

        if (in_array($league, ['nfl', 'both'], true)) {
            $updated += $this->syncLeague(1, $nflHelmets, $dry, 'NFL');
        }

        if (in_array($league, ['cfb', 'both', 'ncaaf'], true)) {
            $updated += $this->syncLeague(2, $cfbHelmets, $dry, 'CFB');
        }

        $this->info(($dry ? 'Dry-run: would update ' : 'Updated ') . $updated . ' team logo(s).');

        if ($updated === 0 && in_array($league, ['nfl', 'both'], true)) {
            $this->warn('0 NFL updates. Try: php artisan config:clear && php artisan football:sync-helmet-logos --league=nfl --diagnose');
        }

        return self::SUCCESS;
    }

    private function printNflDiagnostics(): void
    {
        $map = config('nfl_helmets.team_ids', []);
        $dir = public_path('img/helmets');
        $sample = 'DETROIT LIONS.png';

        $this->line('--- NFL helmet diagnostics ---');
        $this->line('config nfl_helmets.team_ids count: ' . (is_array($map) ? count($map) : 0));
        $this->line('public_path img/helmets: ' . $dir);
        $this->line('dir exists: ' . (is_dir($dir) ? 'yes' : 'no'));
        $this->line('sample file [' . $sample . ']: ' . (is_file($dir . DIRECTORY_SEPARATOR . $sample) ? 'yes' : 'no'));

        $nflTeams = DB::table('teams')->where('league_id', 1)->count();
        $this->line('teams league_id=1 count: ' . $nflTeams);

        $sampleTeam = DB::table('teams')->where('league_id', 1)->where('team_id', 7)->first();
        if ($sampleTeam) {
            $this->line(sprintf(
                'sample team_id=7: name=%s abbr=%s logo=%s',
                $sampleTeam->team_name ?? '',
                $sampleTeam->team_abbreviation ?? '',
                $sampleTeam->logo ?? ''
            ));
        }
        $this->line('------------------------------');
    }

    private function syncLeague(int $leagueId, object $service, bool $dry, string $label): int
    {
        $rows = DB::table('teams')
            ->where('league_id', $leagueId)
            ->whereNotNull('team_id')
            ->get(['id', 'team_id', 'team_name', 'team_abbreviation', 'logo']);

        $count = 0;
        $unresolved = 0;
        foreach ($rows as $row) {
            $path = $service->pathForOddsTeam(
                (int) $row->team_id,
                $row->team_name ?? null,
                $row->team_abbreviation ?? null
            );
            if ($path === null) {
                $unresolved++;
                continue;
            }
            if ($path === $row->logo) {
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

        if ($unresolved > 0) {
            $this->warn("{$label}: {$unresolved} team(s) could not resolve a helmet path.");
        }

        return $count;
    }
}
