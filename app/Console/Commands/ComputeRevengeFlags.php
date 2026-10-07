<?php

namespace App\Console\Commands;

use App\Services\ScoreBuzz\SlateMetrics;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ComputeRevengeFlags extends Command
{
    protected $signature = 'compute:revenge-flags {--league= : 1=NFL, 2=CFB, omit for both} {--season= : e.g. 2025, omit for all}';

    protected $description = 'Auto-assign RVNG column (Y<n>/N<n>/Z0) on upcoming_events from the head-to-head series';

    /**
     * The series window, counting the upcoming season itself. A 2026 game sees
     * 2026, 2025 and 2024; a meeting in 2023 is already out, per Marc: "z means
     * zero games scheduled in series L3Y".
     */
    private const SERIES_WINDOW_SEASONS = 3;

    /**
     * Two results in one series this close together are one game the two
     * sources dated differently, not a rematch.
     */
    private const SAME_GAME_DAYS = 3;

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

        $names = DB::table('teams')->where('league_id', $league)->pluck('team_name', 'team_id');
        $meetings = $this->meetingLog($league, $names);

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
                'ue1.game_date',
                'ue1.rvng',
                'ue2.team_id as opp_team_id',
            ]);

        $updated = 0;
        $unchanged = 0;
        $zeroed = 0;
        $capped = 0;

        foreach ($rows as $row) {
            if ($row->opp_team_id === null) {
                continue;
            }

            $foeKey = SlateMetrics::normKey((string) ($names[$row->opp_team_id] ?? ''));
            $ownKey = SlateMetrics::normKey((string) ($names[$row->team_id] ?? ''));

            // RVNG is zero-sum, so the two sides must read the same series.
            // Each side's log is keyed by the other's name, and a name that
            // matches in one direction can miss in the other — which left 71
            // CFB pairs showing Z0 against a live code. Merge both views,
            // flipping the opponent's results to this team's point of view.
            $log = $this->mergeSeries(
                $meetings[(int) $row->team_id][$foeKey] ?? [],
                $meetings[(int) $row->opp_team_id][$ownKey] ?? []
            );

            [$rvng, $wasCapped] = $this->rate($log, (string) $row->game_date);

            if ($rvng === 'Z0') {
                $zeroed++;
            } elseif ($wasCapped) {
                $capped++;
            }

            if ($row->rvng !== $rvng) {
                DB::table('upcoming_events')->where('id', $row->id)->update(['rvng' => $rvng]);
                $updated++;
            } else {
                $unchanged++;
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
        $this->info("✅ {$leagueName}: updated {$updated}, unchanged {$unchanged}, Z0 {$zeroed}"
            .($cleared ? ", cleared {$cleared} provisional" : ''));

        if ($capped > 0) {
            $this->warn("   {$capped} streaks ran to the start of our game log, so their number is a floor, not the full run.");
        }
    }

    /**
     * Grade one fixture against its series history.
     *
     * In Marc's words:
     *   Y<n> = "yes I have revenge" — this team LOST the last n meetings
     *   N<n> = "no, they are mad as hell" — this team WON the last n
     *   Z0   = no meeting in the series window
     *
     * It is zero-sum: one side is Y<n> and the other N<n> with the same n, or
     * both are Z0.
     *
     * The number is the length of the CURRENT STREAK in the head-to-head, not
     * the gap since the last meeting. Verified against Marc's own file: he has
     * Ohio State N10 over Illinois (won every meeting 2008-2025), N11 over
     * Northwestern, N8 over Nebraska, N1 over Michigan (won 2025, lost 2024),
     * Y1 to Indiana — and his longest, Penn State N18 over Rutgers, is a real
     * eighteen-game run. An earlier reading of this file took those as season
     * gaps and called them impossible; they are meeting counts.
     *
     * Only the MOST RECENT meeting is tested against the window. The streak
     * itself may reach back as far as the log goes, which is how a three-year
     * window and an eighteen-game streak coexist.
     *
     * Do not try to re-derive Y/N from our stored results instead: 13% of
     * upcoming_events.su disagrees with its own pf_pa score, so that measures
     * bad win/loss data rather than the rule.
     *
     * @param  array<int,array{season:int,su:string}>  $log  newest first
     * @return array{0:string,1:bool}  the code, and whether the log ran out mid-streak
     */
    private function rate(array $log, string $gameDate): array
    {
        $season = $this->seasonOf($gameDate);

        $prior = array_values(array_filter(
            $log,
            static fn ($m) => $m['date'] < substr($gameDate, 0, 10)
        ));

        if ($prior === []) {
            return ['Z0', false];
        }

        if ($season - $prior[0]['season'] > self::SERIES_WINDOW_SEASONS - 1) {
            return ['Z0', false];
        }

        $su = $prior[0]['su'];
        $streak = 0;
        foreach ($prior as $m) {
            if ($m['su'] !== $su) {
                break;
            }
            $streak++;
        }

        return [($su === 'L' ? 'Y' : 'N') . $streak, $streak === count($prior)];
    }

    /**
     * Every meeting we can see, as [team_id][normalised foe] => newest first.
     *
     * Neither source is complete on its own. score_buzz_series is the deep log
     * — back to 2023 for most teams — but trails the current season by weeks.
     * upcoming_events carries this season's results but starts in Aug 2025 and
     * its su is unreliable, so it only fills days the series feed is missing.
     * Where a streak predates both, the number comes out short and the caller
     * is told.
     *
     * @param  \Illuminate\Support\Collection<int,string>  $names
     * @return array<int,array<string,array<int,array{date:string,season:int,su:string}>>>
     */
    private function meetingLog(int $league, $names): array
    {
        $series = [];   // [team][foe][day] => result, from the scored feed
        $filler = [];   // [team][foe][day] => result, from fixtures only

        // The series feed carries the actual scores, so read the result off
        // them rather than its su column.
        foreach (
            DB::table('score_buzz_series')
                ->where('league', $league)->where('played', 1)
                ->whereIn('su', ['W', 'L'])->whereNotNull('game_date')
                ->get(['team_id', 'foe_name', 'game_date', 'team_score', 'foe_score', 'su']) as $m
        ) {
            $key = SlateMetrics::normKey((string) $m->foe_name);
            if ($key === '') {
                continue;
            }

            $su = (int) $m->team_score === (int) $m->foe_score
                ? strtoupper(substr((string) $m->su, 0, 1))          // no score to read
                : ((int) $m->team_score > (int) $m->foe_score ? 'W' : 'L');

            $series[(int) $m->team_id][$key][substr((string) $m->game_date, 0, 10)] = $su;
        }

        // Fixtures only fill the gap the series feed leaves — it trails the
        // current season by weeks. They never override it: upcoming_events.su
        // is wrong often enough to matter (it has Army beating Tulsa 25-26),
        // and a flipped result flips Y to N.
        foreach (
            DB::table('upcoming_events as ue1')
                ->join('upcoming_events as ue2', function ($join) {
                    $join->on('ue1.event_id', '=', 'ue2.event_id')
                         ->whereColumn('ue1.team_id', '!=', 'ue2.team_id');
                })
                ->where('ue1.league', $league)
                ->whereIn('ue1.su', ['W', 'L'])
                // A guessed fixture is not evidence of a past meeting, so it
                // must not become the "last meeting" another game reads.
                ->where(function ($q) {
                    $q->whereNull('ue1.is_provisional')->orWhere('ue1.is_provisional', '<>', 1);
                })
                ->get(['ue1.team_id', 'ue1.game_date', 'ue1.su', 'ue2.team_id as opp_team_id']) as $m
        ) {
            $key = SlateMetrics::normKey((string) ($names[$m->opp_team_id] ?? ''));
            if ($key === '') {
                continue;
            }

            $filler[(int) $m->team_id][$key][substr((string) $m->game_date, 0, 10)]
                = strtoupper(substr((string) $m->su, 0, 1));
        }

        $log = [];

        foreach ($filler as $teamId => $byFoe) {
            foreach ($byFoe as $foe => $days) {
                foreach ($days as $day => $su) {
                    if (! $this->near($series[$teamId][$foe] ?? [], $day)) {
                        $series[$teamId][$foe][$day] = $su;
                    }
                }
            }
        }

        foreach ($series as $teamId => $byFoe) {
            foreach ($byFoe as $foe => $days) {
                krsort($days); // newest first

                // Within one source the same game can still appear twice, a
                // day apart. Two results days apart in one series are one game.
                $kept = [];
                foreach ($days as $day => $su) {
                    $prev = end($kept);
                    if ($prev !== false
                        && abs(strtotime($prev['date']) - strtotime($day)) <= self::SAME_GAME_DAYS * 86400) {
                        continue;
                    }
                    $kept[] = ['date' => $day, 'season' => $this->seasonOf($day), 'su' => $su];
                }

                $log[$teamId][$foe] = $kept;
            }
        }

        return $log;
    }

    /**
     * One series seen from both ends. The opponent's rows describe the same
     * games with the result the other way round, so they come in flipped and
     * only where this team's own log has nothing for that day.
     *
     * @param  array<int,array{date:string,season:int,su:string}>  $mine
     * @param  array<int,array{date:string,season:int,su:string}>  $theirs
     * @return array<int,array{date:string,season:int,su:string}>  newest first
     */
    private function mergeSeries(array $mine, array $theirs): array
    {
        if ($theirs === []) {
            return $mine;
        }

        $have = [];
        foreach ($mine as $m) {
            $have[$m['date']] = $m['su'];
        }

        foreach ($theirs as $m) {
            if ($this->near($have, $m['date'])) {
                continue;
            }
            $have[$m['date']] = $m['su'] === 'W' ? 'L' : 'W';
            $mine[] = ['date' => $m['date'], 'season' => $m['season'], 'su' => $have[$m['date']]];
        }

        usort($mine, static fn ($a, $b) => strcmp($b['date'], $a['date']));

        return $mine;
    }

    /**
     * Is this day already covered by a result in the same series? The two
     * sources disagree about dates — Indiana at Ohio State is 12/07 in one
     * and 12/06 in the other.
     *
     * @param  array<string,string>  $days
     */
    private function near(array $days, string $day): bool
    {
        foreach (array_keys($days) as $have) {
            if (abs(strtotime($have) - strtotime($day)) <= self::SAME_GAME_DAYS * 86400) {
                return true;
            }
        }

        return false;
    }
    /**
     * The season a date belongs to. A January bowl or playoff game is the
     * previous season's, so the calendar year alone would date it a year late
     * and push a live series out of the window.
     */
    private function seasonOf(string $date): int
    {
        $ts = strtotime($date);
        $year = (int) date('Y', $ts);

        return (int) date('n', $ts) <= 7 ? $year - 1 : $year;
    }
}
