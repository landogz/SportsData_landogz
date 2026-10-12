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
            // The opponent's open and last-hour rows — must follow the `foe`
            // join, since they key off foe.rot. The feed stores the game line
            // on one side of a matchup and the total on the other, so when this
            // team's value is a total the line is read off the other side and
            // flipped.
            ->leftJoin('open_odds as foe_open', function ($join) {
                $join->on('foe_open.event_id', '=', 'odds.event_id')
                     ->on('foe_open.rot', '=', 'foe.rot');
            })
            ->leftJoin('last_hour as foe_lh', function ($join) {
                $join->on('foe_lh.event_id', '=', 'odds.event_id')
                     ->on('foe_lh.rot', '=', 'foe.rot');
            })
            // Live/final score for the same event. Sides are identified by rot,
            // not team_id, so the card works out which row is its own below.
            ->leftJoin('scores', 'scores.event_id', '=', 'odds.event_id')
            ->leftJoin('teams as t_self', 't_self.team_id', '=', 'odds.team_id')
            ->leftJoin('teams as t_foe', 't_foe.team_id', '=', 'foe.team_id')
            ->where('odds.league_id', $leagueId)
            ->select([
                'odds.team_id',
                'odds.event_id',
                'odds.team_name',
                'odds.rot',
                'scores.away_rot',
                'scores.home_rot',
                'scores.away_score',
                'scores.home_score',
                'scores.period as score_period',
                'scores.description as score_description',
                'scores.period_summary',
                DB::raw('t_self.team_abbreviation as self_abbr'),
                DB::raw('t_foe.team_abbreviation as foe_abbr'),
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
                DB::raw('foe_open.game as foe_open_game'),
                DB::raw('foe_lh.last_hour_value as foe_last_hour'),
                DB::raw('foe.ov_un as foe_ov_un'),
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
                    'kickoff'    => self::kickoffLabel($r->time_input),
                    // Game line only. The feed mixes totals into these fields —
                    // last_hour in particular stores whichever it last sent —
                    // so an over/under like "u37.5" would otherwise appear in
                    // a spread column.
                    'open'       => self::spreadOrMirror($r->open_game, $r->foe_open_game),
                    'last_hour'  => self::spreadOrMirror($r->last_hour_value, $r->foe_last_hour),
                    // odds.game carries both sides already, so no mirror needed.
                    'current'    => self::spread($r->game),
                    'first_half' => self::spread($r->first_half_game),
                    'money_line' => self::clean($r->money_line),
                    // Full-game total — feed parks o/u on one side of the matchup.
                    'total'      => self::total($r->ov_un, $r->foe_ov_un ?? null),
                    // Short city for weather hero: "Dallas -6 | 48" (not full mascot).
                    'team_short' => self::shortTeamLabel($r->team_name),
                    'score'      => self::score($r),
                ];
                continue;
            }

            // Otherwise announce the next game. Rows are date-ordered, so the
            // first future one wins; never overwrite a live board.
            // Kickoff / line / total still feed the Weather hero meta row.
            if ($r->event_date_only > $activeDate
                && ! isset($out[$teamId])) {
                $out[$teamId] = [
                    'live'       => false,
                    'next_date'  => $r->event_date_only,
                    'opponent'   => $r->opponent_name,
                    'team_name'  => $r->team_name,
                    'team_short' => self::shortTeamLabel($r->team_name),
                    'kickoff'    => self::kickoffLabel($r->time_input),
                    'current'    => self::spread($r->game),
                    'total'      => self::total($r->ov_un, $r->foe_ov_un ?? null),
                ];
            }
        }

        return $out;
    }

    /**
     * Scoreboard for the row's event, or null when the game has no score yet.
     *
     * The scores table names its sides by rotation number, so the team's own
     * rot decides which column belongs to it. period_summary holds one entry
     * per quarter, giving the 1/2/3/4 columns.
     *
     * @return array<string,mixed>|null
     */
    private static function score($r): ?array
    {
        $away = self::clean($r->away_score ?? null);
        $home = self::clean($r->home_score ?? null);

        if ($away === '' && $home === '') {
            return null;
        }

        $isAway = (string) $r->rot !== '' && (string) $r->rot === (string) ($r->away_rot ?? '');

        $periods = [];
        foreach (json_decode((string) ($r->period_summary ?? ''), true) ?: [] as $p) {
            if (! is_array($p)) {
                continue;
            }
            $periods[] = [
                'name' => self::clean($p['name'] ?? ''),
                'away' => self::clean($p['away_score'] ?? ''),
                'home' => self::clean($p['home_score'] ?? ''),
            ];
        }

        $period = self::clean($r->score_period ?? null);
        $final = strcasecmp($period, 'FINAL') === 0;

        return [
            'final'      => $final,
            // "FINAL", or the live period e.g. "3rd".
            'status'     => $final ? 'Final' : ($period !== '' ? $period : self::clean($r->score_description ?? null)),
            'away_abbr'  => self::clean($isAway ? $r->self_abbr : $r->foe_abbr),
            'home_abbr'  => self::clean($isAway ? $r->foe_abbr : $r->self_abbr),
            // The scoreboard's own rotation numbers, so a live game can be
            // called out by rot the way it is on the odds board. Already
            // selected for working out which side this card is on.
            'away_rot'   => self::clean($r->away_rot ?? null),
            'home_rot'   => self::clean($r->home_rot ?? null),
            'away_name'  => $isAway ? self::clean($r->team_name) : self::clean($r->opponent_name),
            'home_name'  => $isAway ? self::clean($r->opponent_name) : self::clean($r->team_name),
            'away_score' => $away,
            'home_score' => $home,
            'self_is_away' => $isAway,
            'away_won'   => $away !== '' && $home !== '' && (int) $away > (int) $home,
            'home_won'   => $away !== '' && $home !== '' && (int) $home > (int) $away,
            'periods'    => $periods,
        ];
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
     * The game line, or '' when the value is not one.
     *
     * Totals arrive prefixed with o/u ("o54", "u37.5"); anything that is not a
     * plain signed number is rejected rather than shown in a spread column.
     * A ±0 line is a pick 'em.
     */
    /**
     * This team's line, or the opponent's flipped when only theirs is a line.
     * A matchup has one number; the two sides are mirror images of it.
     */
    private static function spreadOrMirror($own, $foe): string
    {
        $mine = self::spread($own);
        if ($mine !== '') {
            return $mine;
        }

        return self::negate(self::spread($foe));
    }

    /** "+6" => "-6", "-2.5" => "+2.5", "pk" stays "pk". */
    private static function negate(string $line): string
    {
        if ($line === '' || strcasecmp($line, 'pk') === 0) {
            return $line;
        }

        $value = (float) $line;
        if ($value === 0.0) {
            return 'pk';
        }

        // Keep the feed's own decimal formatting.
        $abs = ltrim($line, '+-');

        return ($value > 0 ? '-' : '+').$abs;
    }

    private static function spread($value): string
    {
        $value = self::clean($value);

        if ($value === '' || preg_match('/^[ou]/i', $value)) {
            return '';
        }

        if (strcasecmp($value, 'pk') === 0) {
            return 'pk';
        }

        if (! preg_match('/^[+-]?\d+(\.\d+)?$/', $value)) {
            return '';
        }

        return (float) $value === 0.0 ? 'pk' : $value;
    }

    /**
     * Full-game total number only ("48", "37.5"), or '' when neither side has one.
     * Feed values arrive as "o54" / "u37.5" / plain digits.
     */
    private static function total($own, $foe = null): string
    {
        $mine = self::totalValue($own);
        if ($mine !== '') {
            return $mine;
        }

        return self::totalValue($foe);
    }

    private static function totalValue($value): string
    {
        $value = self::clean($value);
        if ($value === '') {
            return '';
        }

        if (preg_match('/^[ou]?(\d+(?:\.\d+)?)$/i', $value, $m)) {
            return $m[1];
        }

        return '';
    }

    /**
     * Marc mock: "1:00 pm est" — keep digits/colon, lowercase am/pm + zone.
     * Feed arrives as "1:00 PM EDT".
     */
    private static function kickoffLabel($value): string
    {
        $value = self::clean($value);
        if ($value === '') {
            return '';
        }

        return (string) preg_replace_callback(
            '/\b(AM|PM|EDT|EST|CDT|CST|MDT|MST|PDT|PST)\b/',
            static fn (array $m): string => strtolower($m[1]),
            $value
        );
    }

    /**
     * Drop the mascot for the hero line: "Dallas Cowboys" → "Dallas",
     * "Tampa Bay Buccaneers" → "Tampa Bay".
     */
    private static function shortTeamLabel($name): string
    {
        $name = self::clean($name);
        if ($name === '') {
            return '';
        }

        $parts = preg_split('/\s+/', $name) ?: [];
        if (count($parts) <= 1) {
            return $name;
        }

        array_pop($parts);

        return implode(' ', $parts);
    }

    private static function clean($v): string
    {
        $v = trim((string) ($v ?? ''));

        return $v === 'N/A' ? '' : $v;
    }
}
