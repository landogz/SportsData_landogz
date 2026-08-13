<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ComputeRevengeFlags extends Command
{
    protected $signature = 'compute:revenge-flags {--league= : 1=NFL, 2=CFB, omit for both} {--season= : e.g. 2025, omit for all}';

    protected $description = 'Auto-assign RVNG column (Y<n>/N<n>/Z0) on upcoming_events based on prior meetings';

    public function handle(): int
    {
        $leagues = $this->option('league')
            ? [(int) $this->option('league')]
            : [1, 2];

        foreach ($leagues as $league) {
            $this->computeForLeague($league);
        }

        return 0;
    }

    private function computeForLeague(int $league): void
    {
        $seasonFilter = $this->option('season');

        $query = DB::table('upcoming_events as ue1')
            ->join('upcoming_events as ue2', function ($join) {
                $join->on('ue1.event_id', '=', 'ue2.event_id')
                     ->whereColumn('ue1.team_id', '!=', 'ue2.team_id');
            })
            ->where('ue1.league', $league)
            ->whereNotNull('ue1.event_id');

        if ($seasonFilter) {
            $query->where('ue1.season', $seasonFilter);
        }

        $rows = $query->orderBy('ue1.game_date')
            ->get([
                'ue1.id',
                'ue1.team_id',
                'ue1.event_id',
                'ue1.game_date',
                'ue1.su',
                'ue1.season',
                'ue1.rvng',
                'ue2.team_id as opp_team_id',
            ]);

        $allMeetings = DB::table('upcoming_events as ue1')
            ->join('upcoming_events as ue2', function ($join) {
                $join->on('ue1.event_id', '=', 'ue2.event_id')
                     ->whereColumn('ue1.team_id', '!=', 'ue2.team_id');
            })
            ->where('ue1.league', $league)
            ->whereIn('ue1.su', ['W', 'L'])
            ->orderBy('ue1.game_date')
            ->get([
                'ue1.team_id',
                'ue1.game_date',
                'ue1.su',
                'ue1.season',
                'ue2.team_id as opp_team_id',
            ]);

        $meetingIndex = [];
        foreach ($allMeetings as $m) {
            $key = $m->team_id . '-' . $m->opp_team_id;
            $meetingIndex[$key][] = $m;
        }

        $updated = 0;
        $skipped = 0;

        foreach ($rows as $row) {
            if ($row->opp_team_id === null) {
                continue;
            }

            $key = $row->team_id . '-' . $row->opp_team_id;
            $priorMeetings = $meetingIndex[$key] ?? [];

            $priorSu = null;
            $priorSeason = null;

            foreach ($priorMeetings as $m) {
                if ($m->game_date < $row->game_date) {
                    $priorSu = $m->su;
                    $priorSeason = $m->season;
                }
            }

            $seasonsBack = $priorSu !== null ? $this->seasonDiff($row->season, $priorSeason) : null;

            // Convention taken from the 4D team's authored schedule
            // (docs/samples/cfb-2026/CFB_2026Claude_schedule.txt):
            //   Y<n> = this team LOST the last meeting, n seasons back — out for revenge
            //   N<n> = this team WON it — the opponent is the one seeking revenge
            //   Z0   = the two have never met
            // The paired rows of a game are always Y<n>/N<n> with the same n, or
            // Z0/Z0. There is NO age cutoff: that file carries gaps as large as 18
            // seasons, so an old meeting still counts as revenge context.
            if ($priorSu === null) {
                $rvng = 'Z0';
            } else {
                $prefix = ($priorSu === 'L') ? 'Y' : 'N';
                $rvng = $prefix . ($seasonsBack > 0 ? $seasonsBack : '1');
            }

            if ($row->rvng !== $rvng) {
                DB::table('upcoming_events')
                    ->where('id', $row->id)
                    ->update(['rvng' => $rvng]);
                $updated++;
            } else {
                $skipped++;
            }
        }

        $leagueName = $league === 1 ? 'NFL' : 'CFB';
        $this->info("✅ {$leagueName}: updated {$updated} rows, {$skipped} already correct");
    }

    private function seasonDiff(?string $currentSeason, ?string $priorSeason): int
    {
        if (!$currentSeason || !$priorSeason) {
            return 1;
        }

        $currentYear = (int) substr($currentSeason, 0, 4);
        $priorYear = (int) substr($priorSeason, 0, 4);

        return max(1, $currentYear - $priorYear);
    }
}
