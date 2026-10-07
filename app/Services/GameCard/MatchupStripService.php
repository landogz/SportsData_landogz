<?php

namespace App\Services\GameCard;

use App\Services\ProvisionalEvents;
use App\Services\ScoreBuzz\SlateMetrics;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The one-line matchup strip on a team card's Weather tab.
 *
 * It shows the last meeting against the upcoming opponent, and swaps to the
 * live score once that game is under way. A team with neither — no series
 * history and nothing in progress — gets nothing, and the strip is not drawn.
 *
 * Built for the whole page at once and keyed by team_id, the way $liveOdds and
 * $scoreBuzz already are. A board renders well over a hundred cards, so a
 * per-card lookup here would be a hundred round trips every page view.
 */
class MatchupStripService
{
    /**
     * A game is live when the feed is reporting a period for it that is not
     * the final one. Pre-kickoff rows carry no period at all.
     */
    private const FINAL_PERIODS = ['FINAL', 'F', 'FT', 'FINAL/OT'];

    /**
     * @param  array<int,int|string>  $teamIds
     * @return array<int,array<string,mixed>>  team_id => strip
     */
    public function forTeams(array $teamIds, int $league, string $season): array
    {
        $teamIds = array_values(array_unique(array_map('intval', $teamIds)));

        if ($teamIds === [] || ! Schema::hasTable('upcoming_events')) {
            return [];
        }

        $next = $this->nextGames($teamIds, $league, $season);

        if ($next === []) {
            return [];
        }

        $lastMeetings = $this->lastMeetings($next, $league);

        $strips = [];

        foreach ($next as $teamId => $g) {
            $live = $this->liveScore($g);
            $last = $lastMeetings[$teamId] ?? null;

            // Nothing to say about this matchup — the caller draws no strip.
            if ($live === null && $last === null) {
                continue;
            }

            $strips[$teamId] = [
                'foe' => $g->foe_display,
                'live' => $live,
                'last' => $last,
            ];
        }

        return $strips;
    }

    /**
     * Each team's next unplayed fixture — which is also the one in progress,
     * since a game stays unplayed until it is graded.
     *
     * @param  array<int,int>  $teamIds
     * @return array<int,object>
     */
    private function nextGames(array $teamIds, int $league, string $season): array
    {
        $rows = DB::table('upcoming_events as ue1')
            ->leftJoin('upcoming_events as ue2', function ($join) {
                $join->on('ue1.event_id', '=', 'ue2.event_id')
                     ->whereColumn('ue1.team_id', '!=', 'ue2.team_id');
            })
            ->leftJoin('scores', 'scores.event_id', '=', 'ue1.event_id')
            ->whereIn('ue1.team_id', $teamIds)
            ->where('ue1.league', $league)
            ->where('ue1.season', $season)
            ->whereRaw(ProvisionalEvents::notSupersededSql('ue1'))
            ->whereRaw(ProvisionalEvents::dedupedSql('ue1'))
            ->whereRaw(ProvisionalEvents::inSeasonSql($league, 'ue1'))
            // Ungraded: the next one up, or the one being played right now.
            ->where(function ($q) {
                $q->whereNull('ue1.su')->orWhere('ue1.su', '');
            })
            // From today on. Ungraded alone is not enough — a game that was
            // played and never graded stays ungraded forever, and it was being
            // picked as the next fixture, which then matched itself as the
            // last meeting. Today is included so a live game still counts.
            ->where('ue1.game_date', '>=', \Carbon\Carbon::now('America/New_York')->startOfDay())
            ->orderBy('ue1.game_date')
            ->get([
                'ue1.team_id',
                'ue1.team_name as self_name',
                'ue1.game_date',
                DB::raw('COALESCE(ue2.team_name, "") as foe_name'),
                'scores.away_score',
                'scores.home_score',
                'scores.period',
            ]);

        $next = [];

        foreach ($rows as $r) {
            // Ordered by date, so the first row for a team is its next game.
            if (isset($next[(int) $r->team_id])) {
                continue;
            }

            $foe = trim(preg_replace('/\s+/', ' ', preg_replace('/[•·@]+/u', ' ', (string) $r->foe_name)) ?? '');

            if ($foe === '' || strcasecmp($foe, 'TBD') === 0) {
                continue; // no opponent yet — nothing to show a meeting against
            }

            $r->foe_clean = $foe;
            $r->foe_display = strlen($foe) <= 4 ? strtoupper($foe) : ucwords(strtolower($foe));
            // "@" on a team's OWN row means the game is at their place.
            $r->is_home = str_starts_with(trim((string) $r->self_name), '@');

            $next[(int) $r->team_id] = $r;
        }

        return $next;
    }

    /**
     * @return array{team:int,foe:int,period:string}|null
     */
    private function liveScore(object $g): ?array
    {
        $period = strtoupper(trim((string) ($g->period ?? '')));

        if ($period === '' || in_array($period, self::FINAL_PERIODS, true)) {
            return null;
        }

        if ($g->away_score === null || $g->home_score === null) {
            return null;
        }

        return [
            'team' => (int) ($g->is_home ? $g->home_score : $g->away_score),
            'foe' => (int) ($g->is_home ? $g->away_score : $g->home_score),
            'period' => $period,
        ];
    }

    /**
     * The most recent played meeting with each team's next opponent.
     *
     * One query for the whole page: pull every series row for these teams and
     * match the opponent in PHP, because the feed's foe_name and our team
     * names only line up once normalised.
     *
     * @param  array<int,object>  $next
     * @return array<int,array<string,mixed>>
     */
    private function lastMeetings(array $next, int $league): array
    {
        if (! Schema::hasTable('score_buzz_series')) {
            return [];
        }

        $want = [];
        $before = [];
        foreach ($next as $teamId => $g) {
            $want[$teamId] = SlateMetrics::normKey($g->foe_clean);
            $before[$teamId] = substr((string) $g->game_date, 0, 10);
        }

        $rows = DB::table('score_buzz_series')
            ->where('league', $league)
            ->where('played', 1)
            ->whereIn('team_id', array_keys($want))
            ->whereNotNull('game_date')
            ->orderBy('game_date') // oldest first, so the last write wins
            ->get(['team_id', 'foe_name', 'game_date', 'team_score', 'foe_score', 'su', 'ats', 'ou_ats']);

        $found = [];

        foreach ($rows as $r) {
            $teamId = (int) $r->team_id;

            if (($want[$teamId] ?? null) !== SlateMetrics::normKey((string) $r->foe_name)) {
                continue;
            }

            // The series feed also holds the fixture we are looking ahead to.
            if (substr((string) $r->game_date, 0, 10) >= ($before[$teamId] ?? '')) {
                continue;
            }

            $found[$teamId] = [
                'date' => \Carbon\Carbon::parse($r->game_date)->format('m/d/y'),
                'team' => (int) $r->team_score,
                'foe' => (int) $r->foe_score,
                'su' => strtoupper(substr((string) $r->su, 0, 1)),
                'ats' => strtoupper(substr((string) $r->ats, 0, 1)),
                'ou' => strtoupper(substr((string) $r->ou_ats, 0, 1)),
            ];
        }

        return $found;
    }
}
