<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

/**
 * Nicknames for the 4 Core opponent dropdowns.
 *
 * The bug this exists to kill: /nfl4 offered "LAChargers (Southern Miss)" and
 * "Raiders (Eagles)" - two college nicknames on an NFL board.
 *
 * `teams` carries two ids. `teams.id` is ours; `teams.team_id` is the feed's,
 * and `teams_name.team_id` is keyed to the feed's. The dropdowns looked the
 * nickname up by whichever id their own board happened to hold, against
 * team_id alone with no sport filter:
 *
 *     DB::table('teams_name')->where('team_id', $opponent->team_id)
 *
 * For 30 of the 32 NFL teams `teams.id` and `teams.team_id` are the same
 * number, so that read the right row by luck. The two that differ are the
 * Chargers (ours 73, feed 14369) and the Raiders (ours 96, feed 21835), and
 * 73 and 96 are live feed ids in college football - Southern Miss and Eastern
 * Michigan. So those two boxes showed another sport's team, and had done since
 * the lookup was written.
 *
 * Resolving through `teams.team_id` fixes it at the root rather than naming the
 * two teams. The sport filter is belt and braces: it stops a future id that
 * only exists in another sport from answering at all.
 *
 * The two boards hold different ids, so they get different entry points -
 * labelByTeamsId() for the NFL boards, labelByFeedId() for CFB. Passing the
 * wrong one is the whole bug, so neither is the default.
 */
class TeamNicknames
{
    /** Per-request memo: one query per sport, however many options use it. */
    private static array $nicknames = [];

    /** Per-request memo: teams.id => teams.team_id. */
    private static ?array $feedIds = null;

    /**
     * Keyed by sport, then by FEED id (`teams.team_id`).
     *
     * Only for teams whose teams_name row carries something other than a
     * nickname. These two hold the full club name in the nickname column, so
     * without this the board would read "LAChargers (Los Angeles Chargers)".
     *
     * "Chargers", not "Los Angeles Chargers": Marc's own wording, 26 Nov 2026.
     */
    private const OVERRIDES = [
        'NFL' => [
            14369 => 'Chargers',   // teams_name: "Los Angeles Chargers"
            21835 => 'Raiders',    // teams_name: "Las Vegas Raiders"
        ],
    ];

    /** Feed id => nickname, for one sport. */
    public static function map(string $sport): array
    {
        if (array_key_exists($sport, self::$nicknames)) {
            return self::$nicknames[$sport];
        }

        $rows = [];

        // Ordered so a duplicate feed id within one sport resolves the same way
        // on every load, instead of however the rows happen to come back.
        $records = DB::table('teams_name')
            ->where('team_sport', $sport)
            ->orderBy('id')
            ->get(['team_id', 'team_nickname']);

        foreach ($records as $record) {
            $nickname = trim((string) $record->team_nickname);
            if ($nickname !== '') {
                $rows[(int) $record->team_id] = $nickname;
            }
        }

        // Left operand wins, so an override always beats the table.
        self::$nicknames[$sport] = (self::OVERRIDES[$sport] ?? []) + $rows;

        return self::$nicknames[$sport];
    }

    /** teams.id => teams.team_id. One query; `teams.id` is the primary key, so
     *  no sport scoping is needed to keep it unambiguous. */
    private static function feedIds(): array
    {
        if (self::$feedIds === null) {
            self::$feedIds = DB::table('teams')
                ->whereNotNull('team_id')
                ->pluck('team_id', 'id')
                ->map(fn ($id) => (int) $id)
                ->all();
        }

        return self::$feedIds;
    }

    /**
     * Nickname for a row holding OUR id (`teams.id`) - the NFL 4 Core boards,
     * whose nfl4s.team_id joins teams.id. Returns '' when nothing is known.
     */
    public static function byTeamsId(string $sport, $teamsId): string
    {
        $feedId = self::feedIds()[(int) $teamsId] ?? null;

        return $feedId === null ? '' : self::byFeedId($sport, $feedId);
    }

    /**
     * Nickname for a row holding the FEED id (`teams.team_id`) - the CFB board,
     * whose dropdown selects teams.team_id directly.
     */
    public static function byFeedId(string $sport, $feedId): string
    {
        return self::map($sport)[(int) $feedId] ?? '';
    }

    /** "Denver (Broncos)" for a board holding `teams.id`. */
    public static function labelByTeamsId(string $sport, $teamsId, ?string $displayName): string
    {
        return self::compose((string) $displayName, self::byTeamsId($sport, $teamsId));
    }

    /** "Alabama (Crimson Tide)" for a board holding `teams.team_id`. */
    public static function labelByFeedId(string $sport, $feedId, ?string $displayName): string
    {
        return self::compose((string) $displayName, self::byFeedId($sport, $feedId));
    }

    /**
     * The name alone when the nickname is unknown, or when it only repeats what
     * is already on its left - "Raiders (Raiders)" and "Colorado State
     * (Colorado State)" tell a bettor nothing and cost width in a dropdown that
     * already holds 343 options on the CFB board.
     */
    private static function compose(string $displayName, string $nickname): string
    {
        // teams.team_name is nullable, and a blank name with a nickname would
        // otherwise render as a bare " (Owls)".
        if ($displayName === '') {
            return $nickname;
        }

        if ($nickname === '' || strcasecmp($nickname, trim($displayName)) === 0) {
            return $displayName;
        }

        return $displayName . ' (' . $nickname . ')';
    }
}
