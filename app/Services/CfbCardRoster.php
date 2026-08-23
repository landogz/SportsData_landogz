<?php

namespace App\Services;

/**
 * The CFB 2026 team roster, read straight from the card views.
 *
 * The ATS / Qx admin screens used to carry a hand-written 30-team list, so
 * every team added to the page afterwards was uneditable — 102 of the 121
 * teams on cfbplayoffs2026 had no row on the Qx header screen. Deriving the
 * roster from the same `teamId` the card renders with means the two cannot
 * disagree: add a card, it shows up on the admin screens.
 */
class CfbCardRoster
{
    private const CARD_DIR = 'views/pages/sub-tables-cfb-2026';

    /** @var array<string,int>|null */
    private static ?array $memo = null;

    /**
     * Card name => team_id, e.g. ['ALABAMA' => 116, ...], sorted by card name.
     *
     * @return array<string,int>
     */
    public static function teamIds(): array
    {
        if (self::$memo !== null) {
            return self::$memo;
        }

        $roster = [];

        foreach (glob(resource_path(self::CARD_DIR).'/*.blade.php') ?: [] as $file) {
            $source = file_get_contents($file);

            // Every card passes its id to pages._game_tabs; that is the id the
            // page actually queries with, so it is the one the admin must edit.
            if (preg_match("#'teamId'\s*=>\s*(\d+)#", $source, $m)) {
                $roster[basename($file, '.blade.php')] = (int) $m[1];
            }
        }

        ksort($roster);

        return self::$memo = $roster;
    }
}
