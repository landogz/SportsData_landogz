<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ComputeRevengeFlags extends Command
{
    protected $signature = 'compute:revenge-flags {--league= : 1=NFL, 2=CFB, omit for both} {--season= : e.g. 2025, omit for all}';

    protected $description = 'Auto-assign RVNG column (Y<n>/N<n>/Z0) on upcoming_events based on prior meetings';

    /**
     * "Last 3 years" — the series window. A meeting older than this is treated
     * as no series at all (Z0), per Marc: "z means zero games scheduled in
     * series L3Y — they played each other too long ago, 4 years or more".
     */
    private const SERIES_WINDOW_YEARS = 3;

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
            ->whereNotNull('ue1.event_id')
            // Marc's authored list is the authority: never recompute over a
            // value it supplied (is_manual = 1).
            ->where(function ($q) {
                $q->whereNull('ue1.is_manual')->orWhere('ue1.is_manual', '<>', 1);
            })
            // Provisional fixtures are last season's pairings copied forward,
            // not a known matchup, so there is no meeting for revenge to refer
            // to. They are neither flagged nor shown one.
            ->where(function ($q) {
                $q->whereNull('ue1.is_provisional')->orWhere('ue1.is_provisional', '<>', 1);
            });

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
            // A guessed fixture is not evidence of a past meeting either, so it
            // must not become the "last meeting" another game reads.
            ->where(function ($q) {
                $q->whereNull('ue1.is_provisional')->orWhere('ue1.is_provisional', '<>', 1);
            })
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

            // Convention, in Marc's words:
            //   Y<n> = "yes I have revenge — they beat me last time", so this
            //          team LOST the meeting n seasons back
            //   N<n> = "no — they are mad as hell", this team WON it and the
            //          opponent is the one carrying the grudge
            //   Z0   = no game in the series in the last three years — they
            //          have never met, or met too long ago (four years or more)
            //
            // It is zero-sum: one side of a game is always Y<n> and the other
            // N<n> with the same n, or both are Z0.
            //
            // Two traps, both of which have already caused a wrong "fix":
            //
            // 1. Do not re-derive the Y/N meaning from our stored results. 13%
            //    of upcoming_events.su disagrees with its own pf_pa score, so
            //    such a comparison measures bad win/loss data, not the rule.
            // 2. Do not take docs/samples/cfb-2026/CFB_2026Claude_schedule.txt
            //    as the authority. It carries Y/N for gaps up to 18 seasons,
            //    which breaks the three-year cutoff above; it is generated
            //    output, not Marc's source.
            if ($priorSu === null || $seasonsBack > self::SERIES_WINDOW_YEARS) {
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

        // Rows that became provisional after a value was stored, or that were
        // flagged by an earlier run, would otherwise keep a code the loop above
        // no longer maintains.
        $clearedQuery = DB::table('upcoming_events')
            ->where('league', $league)
            ->where('is_provisional', 1)
            ->where(function ($q) {
                $q->whereNotNull('rvng')->where('rvng', '<>', '');
            });

        if ($seasonFilter) {
            $clearedQuery->where('season', $seasonFilter);
        }

        $cleared = $clearedQuery->update(['rvng' => null]);

        $leagueName = $league === 1 ? 'NFL' : 'CFB';
        $this->info("✅ {$leagueName}: updated {$updated} rows, {$skipped} already correct"
            .($cleared ? ", cleared {$cleared} provisional" : ''));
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
