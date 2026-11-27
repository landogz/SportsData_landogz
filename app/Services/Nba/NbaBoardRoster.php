<?php

namespace App\Services\Nba;

/**
 * NBA divisions and display names for the Score Buzz board.
 *
 * The board groups by division the way the NFL board does, so this plays the
 * part NflDivisionScoreboardService::DIVISION_TEAMS plays there.
 *
 * KEYED BY `teams.team_id`, the feed id - not `teams.id`. AdminController's
 * getAllNba4Boxes() holds the same roster keyed by `teams.id`, because the
 * 4 Core board joins on that column while this one joins on team_id. The two
 * are different numbers for every NBA team (Boston is id 469, team_id 314),
 * and mixing them is what put "Southern Miss" next to the Chargers on /nfl4.
 * This list was derived from that one and checked team by team: all 30 resolve
 * to a league-3 row and all 30 appear on the board.
 *
 * If the roster ever changes, both copies move together. Folding them into one
 * is worth doing, but it means touching the 4 Core admin and is not this
 * change's job.
 */
class NbaBoardRoster
{
    /** Division => teams.team_id[]. */
    public const DIVISION_TEAMS = [
        'Atlantic'  => [314, 311, 313, 316, 323],   // Boston, Brooklyn, New York, Philadelphia, Toronto
        'Central'   => [322, 324, 318, 319, 320],   // Chicago, Cleveland, Detroit, Indiana, Milwaukee
        'Southeast' => [321, 2884, 317, 315, 312],  // Atlanta, Charlotte, Miami, Orlando, Washington
        'Northwest' => [332, 328, 3877, 333, 330],  // Denver, Minnesota, Oklahoma City, Portland, Utah
        'Pacific'   => [338, 339, 337, 336, 334],   // Golden State, LA Clippers, LA Lakers, Phoenix, Sacramento
        'Southwest' => [327, 326, 331, 325, 329],   // Dallas, Houston, Memphis, New Orleans, San Antonio
    ];

    /** Badge colours, conference by conference: East cool, West warm. */
    public const DIVISION_COLORS = [
        'Atlantic'  => '#007a33',
        'Central'   => '#00471b',
        'Southeast' => '#0077c0',
        'Northwest' => '#c4ced4',
        'Pacific'   => '#552583',
        'Southwest' => '#c8102e',
    ];

    /**
     * Names `teams` cannot tell apart.
     *
     * `teams.team_name` is "Los Angeles" for BOTH the Lakers and the Clippers,
     * so a board that prints the stored name shows two different teams under
     * one label - and their head-to-head, which this slate has twice, reads
     * "Los Angeles vs Los Angeles". The id is unambiguous, so the label is
     * taken from it.
     */
    public const DISPLAY_NAMES = [
        337 => 'LA Lakers',
        339 => 'LA Clippers',
    ];

    /** teams.team_id => division. */
    public static function divisionByTeamId(): array
    {
        static $map = null;

        if ($map === null) {
            $map = [];
            foreach (self::DIVISION_TEAMS as $division => $teamIds) {
                foreach ($teamIds as $teamId) {
                    $map[(int) $teamId] = $division;
                }
            }
        }

        return $map;
    }

    /** The stored name unless the id names it better. */
    public static function displayName(?int $teamId, string $stored): string
    {
        return self::DISPLAY_NAMES[(int) $teamId] ?? $stored;
    }
}
