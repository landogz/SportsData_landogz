<?php

namespace App\Services;

/**
 * Display rules for provisional fixtures.
 *
 * schedule:fill-from-prior-season pads the schedule past the end of the Don
 * Best feed using last season's opponent pairings, flagged is_provisional.
 * They are a best guess, so they show as an outline of the season to come —
 * but they must never be mistaken for a sourced fixture:
 *
 *  - a provisional row disappears as soon as the real game for that week
 *    lands, without waiting for the sync to delete it;
 *  - a provisional row never shows an RVNG code, because revenge is a claim
 *    about a specific prior meeting and we do not yet know the matchup.
 *
 * ComputeRevengeFlags applies the same rule at the source, skipping
 * provisional rows entirely rather than storing a value we then hide.
 */
class ProvisionalEvents
{
    /**
     * Days either side of a provisional fixture that a real one supersedes it.
     *
     * Matches StoreUpcomingEvents::PROVISIONAL_WEEK_WINDOW_DAYS — the sync
     * deletes within this window, and the display must hide within the same
     * one or a row would linger between the feed landing and the next sync.
     */
    public const SUPERSEDE_WINDOW_DAYS = 4;

    /**
     * SQL for the opponent label shown in a card's SITE/FOE column.
     *
     * The "@" belongs to the road team on its own row: the feed stores
     * "DALLAS" for the host and "@ Seattle" for the visitor. Taking the foe's
     * label verbatim therefore leaks the foe's own marker, and reads as the
     * opposite of the truth - a Dallas home game against Seattle rendered as
     * "@ Seattle", i.e. Dallas away, while ROLE correctly said HFL.
     *
     * The prefix has to come from the card team's own row, so it is "@ Foe"
     * only when this team is the visitor. That also makes SITE/FOE agree with
     * ROLE, which is derived the same way.
     */
    public static function foeLabelSql(string $alias = 'ue1', string $foe = 'ue2'): string
    {
        return "CASE
                    WHEN {$foe}.team_name IS NULL THEN 'TBD'
                    WHEN {$alias}.team_name LIKE '@%'
                        THEN CONCAT('@ ', TRIM(LEADING '@' FROM {$foe}.team_name))
                    ELSE TRIM(LEADING '@' FROM {$foe}.team_name)
                END as team_name";
    }

    /**
     * SQL predicate hiding preseason fixtures for a league.
     *
     * Returns a no-op while config('staticdata.season_opens.<league>') is null,
     * so the switch can ship dark and be turned on by editing config alone.
     * Filtering rather than deleting is deliberate: the feed carries preseason,
     * so deleted rows come back on the next sync.
     */
    public static function inSeasonSql(int $league, string $alias = 'ue1'): string
    {
        $opens = config('staticdata.season_opens.'.$league);

        if (! $opens) {
            return '1 = 1';
        }

        return "{$alias}.game_date >= '".addslashes($opens)."'";
    }

    /**
     * SQL for the rvng column that blanks it on provisional rows.
     */
    public static function rvngSelect(string $alias = 'ue1', string $as = 'rvng'): string
    {
        return "CASE WHEN COALESCE({$alias}.is_provisional, 0) = 1
                     THEN '' ELSE COALESCE({$alias}.rvng, '') END as {$as}";
    }

    /**
     * SQL predicate keeping one provisional fixture per team per week.
     *
     * The prior-season fill can emit a week twice — a team that played the
     * same opponent home and away last season yields both legs on one 2026
     * date, disagreeing about who is home. A card then shows "@Denver" and
     * "Denver" together, or Washington twice. Only the lowest event_id in the
     * week survives; the id is stable, so the choice does not move between
     * renders. Which leg is kept is arbitrary because both are a guess.
     */
    public static function dedupedSql(string $alias = 'ue1'): string
    {
        $days = self::SUPERSEDE_WINDOW_DAYS;

        return "({$alias}.event_id > 0 OR {$alias}.event_id = (
                    SELECT MIN(dupe.event_id)
                    FROM upcoming_events AS dupe
                    WHERE dupe.team_id = {$alias}.team_id
                      AND dupe.season  = {$alias}.season
                      AND dupe.league  = {$alias}.league
                      AND dupe.event_id < 0
                      AND dupe.game_date BETWEEN
                            DATE_SUB({$alias}.game_date, INTERVAL {$days} DAY)
                        AND DATE_ADD({$alias}.game_date, INTERVAL {$days} DAY)
                ))";
    }

    /**
     * SQL predicate keeping a row only if it is real, or provisional with no
     * real fixture for the same team in the same week.
     */
    public static function notSupersededSql(string $alias = 'ue1'): string
    {
        $days = self::SUPERSEDE_WINDOW_DAYS;

        return "({$alias}.event_id > 0 OR NOT EXISTS (
                    SELECT 1
                    FROM upcoming_events AS real_ue
                    WHERE real_ue.team_id = {$alias}.team_id
                      AND real_ue.season  = {$alias}.season
                      AND real_ue.league  = {$alias}.league
                      AND real_ue.event_id > 0
                      AND real_ue.game_date BETWEEN
                            DATE_SUB({$alias}.game_date, INTERVAL {$days} DAY)
                        AND DATE_ADD({$alias}.game_date, INTERVAL {$days} DAY)
                ))";
    }
}
