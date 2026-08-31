<?php

namespace App\Support;

/**
 * How a played game turned out, read off the row rather than trusted.
 *
 * Two commands need this - compute:situational-records and
 * compute:quarter-records - and they must agree, or the same game lands in
 * different columns on the card and on the admin screen.
 *
 * The against-the-spread result is not here: it is the third letter of the
 * role code, which both callers already parse for site and fav/dog.
 */
class GameOutcome
{
    /**
     * Won or lost on the scoreline.
     *
     * pf_pa is the source. su is derived from the same scores and only stands
     * in when pf_pa is malformed.
     *
     * @return string 'W', 'L', 'T', or '' when neither field is usable
     */
    public static function straightUp($game): string
    {
        if (preg_match('/^\s*(\d+)\s*-\s*(\d+)\s*$/', (string) ($game->pf_pa ?? ''), $m)) {
            return (int) $m[1] > (int) $m[2] ? 'W' : ((int) $m[1] < (int) $m[2] ? 'L' : 'T');
        }

        return trim((string) ($game->su ?? ''));
    }

    /**
     * Over, under or push, from the combined score against the posted total.
     *
     * The ou column holds both, as "44' Und" - the number is the total and the
     * apostrophe is this system's half point, as it is on the line. The word
     * is not trusted: it disagrees with the scoreline on 212 settled rows, all
     * of them aged out of the feed and so never recomputed after the sync last
     * wrote them. The scores decide it.
     *
     * @return string 'O', 'U', 'P', or '' when there is no usable total
     */
    public static function overUnder($game): string
    {
        if (! preg_match("/^\s*([0-9]+)('?)\s*(?:OVR|Und|Tie|Psh|Push)?\s*$/i", (string) ($game->ou ?? ''), $m)) {
            return '';
        }
        if (! preg_match('/^\s*(\d+)\s*-\s*(\d+)\s*$/', (string) ($game->pf_pa ?? ''), $s)) {
            return '';
        }

        $total = (float) $m[1] + ($m[2] === "'" ? 0.5 : 0.0);
        $combined = (int) $s[1] + (int) $s[2];

        return $combined > $total ? 'O' : ($combined < $total ? 'U' : 'P');
    }
}
