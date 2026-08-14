<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/**
 * Live odds for a team's next upcoming game, for the team-card "Live Odds" tab.
 *
 * The odds page (/odds) renders a full matchup block per event. The team cards
 * need the opposite shape: one row for one team, looked up by team_id. Rather
 * than let 30-60 cards each issue their own query, this loads the whole league
 * in one pass and returns an array keyed by team_id.
 *
 * Columns mirror the odds page: Open | Last Hour | Current | 1st Half | M Line
 * (see docs/odds.md). Open comes from open_odds, Last Hour from last_hour, the
 * rest from odds itself.
 */
class TeamLiveOdds
{
    /**
     * One entry per team that has an upcoming game in this league.
     *
     * @return array<string, array<string, mixed>> keyed by team_id (string)
     */
    public static function forLeague(int $leagueId): array
    {
        $rows = DB::table('odds')
            ->leftJoin('open_odds', function ($join) {
                $join->on('open_odds.event_id', '=', 'odds.event_id')
                     ->on('open_odds.rot', '=', 'odds.rot');
            })
            ->leftJoin('last_hour', function ($join) {
                $join->on('last_hour.event_id', '=', 'odds.event_id')
                     ->on('last_hour.rot', '=', 'odds.rot');
            })
            // the other side of the same event, for the "vs OPPONENT" label
            ->leftJoin('odds as foe', function ($join) {
                $join->on('foe.event_id', '=', 'odds.event_id')
                     ->whereColumn('foe.team_id', '!=', 'odds.team_id');
            })
            ->where('odds.league_id', $leagueId)
            ->select([
                'odds.team_id',
                'odds.event_id',
                'odds.team_name',
                'odds.rot',
                'odds.game',
                'odds.ov_un',
                'odds.first_half_game',
                'odds.first_half_ov_un',
                'odds.money_line',
                'odds.event_datetime_input',
                // Display string, e.g. "3:00 PM EDT". The clock in
                // event_datetime_input is 12-hour with no meridiem ("3:00:00"
                // is a 3 PM kickoff), so it can only be trusted for its date.
                'odds.time_input',
                'open_odds.game as open_game',
                'open_odds.ov_un as open_ov_un',
                'last_hour.last_hour_value',
                DB::raw('foe.team_name as opponent_name'),
                DB::raw('DATE(odds.event_datetime_input) as event_date_only'),
            ])
            ->orderBy('event_date_only')
            ->get();

        $activeDate = self::activeDate();
        $out        = [];

        foreach ($rows as $r) {
            $teamId = (string) $r->team_id;
            if ($teamId === '' || $r->event_date_only === null) {
                continue;
            }

            // Game-day board: shown all day and held until 2am NY the next
            // morning (see activeDate()).
            if ($r->event_date_only === $activeDate) {
                $out[$teamId] = [
                    'live'       => true,
                    'event_id'   => $r->event_id,
                    'team_name'  => $r->team_name,
                    'opponent'   => $r->opponent_name,
                    'game_date'  => $r->event_date_only,
                    'kickoff'    => self::clean($r->time_input),
                    'open'       => self::pick($r->open_game, $r->open_ov_un),
                    'last_hour'  => self::clean($r->last_hour_value),
                    'current'    => self::pick($r->game, $r->ov_un),
                    'first_half' => self::pick($r->first_half_game, $r->first_half_ov_un),
                    'money_line' => self::clean($r->money_line),
                ];
                continue;
            }

            // Otherwise announce the next game. Rows are date-ordered, so the
            // first future one wins; never overwrite a live board.
            if ($r->event_date_only > $activeDate
                && ! isset($out[$teamId])) {
                $out[$teamId] = [
                    'live'      => false,
                    'next_date' => $r->event_date_only,
                    'opponent'  => $r->opponent_name,
                ];
            }
        }

        return $out;
    }

    /**
     * The game day currently on display, in New York time.
     *
     * A day's odds stay up until 2am the following morning, so between
     * midnight and 2am the board still belongs to the previous day.
     */
    private static function activeDate(): string
    {
        $ny = now('America/New_York');

        return $ny->hour < 2
            ? $ny->copy()->subDay()->toDateString()
            : $ny->toDateString();
    }

    /**
     * Spread when present, otherwise the total. Matches the odds page, which
     * shows the total (o/u) for total-style rows and the spread otherwise.
     * A ±0 spread is a pick'em.
     */
    private static function pick($spread, $total): string
    {
        $spread = self::clean($spread);
        if ($spread !== '') {
            return is_numeric($spread) && (float) $spread === 0.0 ? 'pk' : $spread;
        }

        return self::clean($total);
    }

    private static function clean($v): string
    {
        $v = trim((string) ($v ?? ''));

        return $v === 'N/A' ? '' : $v;
    }
}
