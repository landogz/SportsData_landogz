<?php

namespace App\Services\GameCard;

use App\Services\ProvisionalEvents;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Bye weeks: the one place that knows when a team is not playing.
 *
 * Marc asked for bye weeks to exist as rows rather than as a silent hole in
 * the schedule - "bye or OPEN so claude has a place to grab". A card with no
 * row for this week cannot tell a bye from a fixture the feed has not
 * published, so it shows next week's game under a "this week" heading and asks
 * the weather service for a forecast at a stadium nobody is playing in.
 *
 * Two sources feed `team_bye_weeks`, and they do not compete:
 *   - Marc's schedule file, where a row's foe is BYE or OPEN (source 'marc').
 *   - The schedule itself, where a week the rest of the league played and this
 *     team did not is a bye (source 'derived').
 * Marc's rows are authored, so the derivation never overwrites one.
 *
 * Read for a whole board at once and keyed by team_id, like $liveOdds and
 * $matchupStrip - a per-card lookup would be a hundred queries a page view.
 */
class ByeWeeks
{
    /**
     * An NFL week runs Tuesday to Monday. Anchoring on the Tuesday keeps a
     * Thursday game, a Sunday game and a Monday game in the same week, which
     * is what makes "is this team off this week" answerable at all.
     */
    public static function weekOf($date): string
    {
        $c = Carbon::parse($date)->startOfDay();

        while ($c->dayOfWeek !== Carbon::TUESDAY) {
            $c->subDay();
        }

        return $c->toDateString();
    }

    /**
     * With 32 teams and at most six byes in a week, a week with fewer than 26
     * teams playing is one the feed has only half published - which looks
     * exactly like twenty byes. Only full weeks are evidence.
     */
    private const FULL_SLATE_TEAMS = 26;

    /**
     * @param  array<int,int|string>  $teamIds
     * @return array<int,array{byes:array<string,array{label:string,row_date:?string}>,current:?array{label:string,week_start:string}}>
     */
    public function forTeams(array $teamIds, int $league, string $season, $asOf = null): array
    {
        $teamIds = array_values(array_unique(array_map('intval', $teamIds)));

        if ($teamIds === [] || ! Schema::hasTable('team_bye_weeks')) {
            return [];
        }

        $thisWeek = self::weekOf($asOf ?: now());

        $rows = DB::table('team_bye_weeks')
            ->where('league', $league)
            ->where('season', $season)
            ->whereIn('team_id', $teamIds)
            ->orderBy('week_start')
            ->get();

        $out = [];

        foreach ($rows as $r) {
            $teamId = (int) $r->team_id;

            $out[$teamId]['byes'][$r->week_start] = [
                'label' => strtoupper((string) $r->label) ?: 'BYE',
                'row_date' => $r->row_date,
            ];

            if ($r->week_start === $thisWeek) {
                $out[$teamId]['current'] = [
                    'label' => strtoupper((string) $r->label) ?: 'BYE',
                    'week_start' => $r->week_start,
                ];
            }
        }

        foreach ($out as $teamId => $_) {
            $out[$teamId]['current'] ??= null;
        }

        return $out;
    }


    /**
     * Infer byes from holes in the schedule, for the teams and weeks nobody has
     * spelled out.
     *
     * This is the weaker of the two sources and it knows it. A game the feed
     * has not published looks exactly like a bye, and right now most of the
     * league is short a fixture or two, so a team is only read at all once we
     * hold a full season for it - the longest schedule any team in the league
     * has. Teams under that are left to Marc's file, which carries all 544.
     *
     * NFL only. College schedules have too many open dates, and no league-wide
     * slate to measure a week against, so a college OPEN week exists here only
     * if Marc wrote it down.
     *
     * @return array<int,array<string,true>>  team_id => [week_start => true]
     */
    public function derive(int $league, string $season): array
    {
        if ($league !== 1 || ! Schema::hasTable('upcoming_events')) {
            return [];
        }

        $rows = DB::table('upcoming_events as ue')
            // Provisional event_ids collide across leagues, so upcoming_events
            // carries ids that are not this league's teams at all; they would
            // be counted into the slate and inflate it past a real week.
            ->join('teams', 'teams.team_id', '=', 'ue.team_id')
            ->where('teams.league_id', $league)
            ->where('ue.league', $league)
            ->where('ue.season', $season)
            ->whereNull('ue.game_type')          // preseason is not part of the slate
            ->whereRaw(ProvisionalEvents::notSupersededSql('ue'))
            ->whereRaw(ProvisionalEvents::dedupedSql('ue'))
            ->select(['ue.team_id', 'ue.game_date'])
            ->get();

        $played = [];    // team => [week => true]
        $perWeek = [];   // week => teams playing

        foreach ($rows as $row) {
            $week = self::weekOf($row->game_date);
            $teamId = (int) $row->team_id;

            if (! isset($played[$teamId][$week])) {
                $played[$teamId][$week] = true;
                $perWeek[$week] = ($perWeek[$week] ?? 0) + 1;
            }
        }

        $full = array_keys(array_filter($perWeek, fn ($n) => $n >= self::FULL_SLATE_TEAMS));
        sort($full);

        if (count($full) < 2) {
            return [];
        }

        // A full season, as the league's own schedule defines it.
        $season_length = max(array_map('count', $played));

        $byes = [];

        foreach ($played as $teamId => $weeks) {
            if (count($weeks) < $season_length) {
                continue;   // short a fixture: every hole in it is ambiguous
            }

            // Only weeks inside this team's own season - the stretch before
            // their opener and after their finale are not byes.
            $first = null;
            $last = null;
            foreach ($full as $week) {
                if (isset($weeks[$week])) {
                    $first ??= $week;
                    $last = $week;
                }
            }

            foreach ($full as $week) {
                if (isset($weeks[$week]) || $week < $first || $week > $last) {
                    continue;
                }

                $byes[$teamId][$week] = true;
            }
        }

        return $byes;
    }

    /**
     * The teams this derivation had to pass over, and why, so a command can
     * say so out loud instead of quietly returning fewer byes.
     *
     * @return array<int,int>  team_id => weeks on file
     */
    public function incompleteTeams(int $league, string $season): array
    {
        if ($league !== 1 || ! Schema::hasTable('upcoming_events')) {
            return [];
        }

        $rows = DB::table('upcoming_events as ue')
            ->join('teams', 'teams.team_id', '=', 'ue.team_id')
            ->where('teams.league_id', $league)
            ->where('ue.league', $league)
            ->where('ue.season', $season)
            ->whereNull('ue.game_type')
            ->whereRaw(ProvisionalEvents::notSupersededSql('ue'))
            ->whereRaw(ProvisionalEvents::dedupedSql('ue'))
            ->select(['ue.team_id', 'ue.game_date'])
            ->get();

        $played = [];
        foreach ($rows as $row) {
            $played[(int) $row->team_id][self::weekOf($row->game_date)] = true;
        }

        if ($played === []) {
            return [];
        }

        $seasonLength = max(array_map('count', $played));

        return array_map('count', array_filter($played, fn ($w) => count($w) < $seasonLength));
    }
}
