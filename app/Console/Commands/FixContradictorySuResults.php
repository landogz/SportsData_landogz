<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class FixContradictorySuResults extends Command
{
    protected $signature = 'fix:su-contradictions {--league= : 1=NFL, 2=CFB, omit for both}';

    protected $description = 'Repair upcoming_events rows where both teams in the same event were stored with the same su (both W or both L), using pf_pa as ground truth where available';

    public function handle(): int
    {
        $leagues = $this->option('league')
            ? [(int) $this->option('league')]
            : [1, 2];

        foreach ($leagues as $league) {
            $this->fixForLeague($league);
        }

        return 0;
    }

    private function fixForLeague(int $league): void
    {
        $leagueName = $league === 1 ? 'NFL' : 'CFB';

        $rows = DB::table('upcoming_events')
            ->where('league', $league)
            ->whereIn('su', ['W', 'L'])
            ->select('id', 'event_id', 'team_id', 'su', 'pf_pa')
            ->get()
            ->groupBy('event_id');

        $fixed = 0;
        $unresolvable = 0;

        foreach ($rows as $eventId => $group) {
            if ($group->count() < 2) {
                continue;
            }

            // Only interested in events where every row shares the same su
            // (a genuine 2-team event should have exactly one W and one L).
            if ($group->pluck('su')->unique()->count() !== 1) {
                continue;
            }

            $outcomes = [];
            $parseFailed = false;

            foreach ($group as $row) {
                $parts = explode('-', trim((string) $row->pf_pa));
                if (count($parts) !== 2 || !is_numeric($parts[0]) || !is_numeric($parts[1])) {
                    $parseFailed = true;
                    break;
                }
                $outcomes[$row->id] = (int) $parts[0] <=> (int) $parts[1];
            }

            if ($parseFailed || count(array_unique($outcomes)) < 2) {
                // Can't determine the true winner without score data.
                $unresolvable++;
                continue;
            }

            foreach ($group as $row) {
                $newSu = $outcomes[$row->id] > 0 ? 'W' : ($outcomes[$row->id] < 0 ? 'L' : 'T');
                if ($newSu !== $row->su) {
                    DB::table('upcoming_events')->where('id', $row->id)->update(['su' => $newSu]);
                    $fixed++;
                }
            }
        }

        $this->info("✅ {$leagueName}: fixed {$fixed} rows, {$unresolvable} events unresolvable (no usable pf_pa score data)");
    }
}
