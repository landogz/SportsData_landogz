<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Removes upcoming_events rows that are not in the Don Best feed.
 *
 * The 2026 schedules were padded out past the end of the feed with
 * hand-generated fixtures: negative event_ids, minute-level kickoff times
 * (15:09, 16:37, 20:52) and, on 2026-10-19, the same fixture entered twice
 * with home and away swapped between the copies. None of those ids appear in
 * `odds`, so nothing downstream can reconcile them.
 *
 * The three markers agree exactly — is_provisional=1, is_manual=1 and
 * event_id < 0 select the same rows — so a negative id is a safe test.
 * Rows are written to a JSON backup before deletion.
 */
class PruneProvisionalEvents extends Command
{
    protected $signature = 'prune:provisional-events
                            {--write : Apply the deletion; without it the command only reports}
                            {--season=2026 : Season to prune}
                            {--league= : Limit to one league id (1 = NFL, 2 = CFB)}';

    protected $description = 'Delete upcoming_events fixtures that are not in the Don Best feed';

    public function handle(): int
    {
        $write = (bool) $this->option('write');
        $season = (int) $this->option('season');

        $leagues = $this->option('league') !== null
            ? [(int) $this->option('league')]
            : [1, 2];

        $labels = [1 => 'NFL', 2 => 'CFB'];
        $grandTotal = 0;
        $backup = [];

        foreach ($leagues as $league) {
            $base = DB::table('upcoming_events')->where('season', $season)->where('league', $league);

            $doomed = (clone $base)->where('event_id', '<', 0);

            // Refuse to run if the markers ever disagree — that would mean a
            // real fixture could be caught, or a fabricated one missed.
            $mismatch = (clone $base)
                ->where(function ($q) {
                    $q->where(fn ($w) => $w->where('event_id', '<', 0)->where('is_provisional', '<>', 1))
                      ->orWhere(fn ($w) => $w->where('event_id', '>', 0)->where('is_provisional', 1));
                })->count();

            if ($mismatch > 0) {
                $this->error("{$labels[$league]}: {$mismatch} rows where event_id and is_provisional disagree — aborting.");

                return self::FAILURE;
            }

            $count = (clone $doomed)->count();
            $keep = (clone $base)->where('event_id', '>', 0)->count();
            $grandTotal += $count;

            $this->line(sprintf(
                '  %-4s %s %d row%s, keeping %d (feed: %s .. %s)',
                $labels[$league] ?? $league,
                $write ? 'deleting' : 'would delete',
                $count, $count === 1 ? '' : 's', $keep,
                substr((string) (clone $base)->where('event_id', '>', 0)->min('game_date'), 0, 10) ?: '-',
                substr((string) (clone $base)->where('event_id', '>', 0)->max('game_date'), 0, 10) ?: '-'
            ));

            if ($write && $count > 0) {
                $backup[$labels[$league] ?? $league] = (clone $doomed)->get()->toArray();
                (clone $doomed)->delete();
            }
        }

        if ($write && $backup) {
            $path = storage_path('app/backups/provisional-events-'.now()->format('Ymd-His').'.json');
            @mkdir(dirname($path), 0775, true);
            file_put_contents($path, json_encode($backup, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            $this->info('Backup written to '.$path);
        }

        $this->newLine();
        $this->info(sprintf('%s %d row%s.', $write ? 'Deleted' : 'Would delete',
            $grandTotal, $grandTotal === 1 ? '' : 's'));

        if (! $write) {
            $this->comment('Dry run — re-run with --write to apply.');
        }

        return self::SUCCESS;
    }
}
