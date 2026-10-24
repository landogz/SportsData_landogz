<?php

namespace App\Support;

use Carbon\Carbon;

/**
 * The "Week NN" label that sits beside a Four Core record.
 *
 * alltimes.date_week is hand-maintained and has drifted. The well-formed rows
 * are ISO week dates ("2026-W38"), but the table also holds "2026-51" with the
 * W missing, and "05-12-2026". Carbon::parse() throws on the first of those,
 * and every board built the label inside the request - so a single bad row
 * took /cfbtouchdown down with a 500 for signed-in users on 2026-10-24.
 *
 * A label is decoration. It must not be able to fail a page, so anything
 * unreadable degrades to "Week 00" rather than throwing.
 */
class WeekLabel
{
    /**
     * @param  mixed  $value  a date_week cell, in any of the shapes above
     */
    public static function from($value): string
    {
        $raw = trim((string) $value);

        if ($raw === '') {
            return 'Week 00';
        }

        // "2026-W38" and the malformed "2026-51" alike: the trailing number is
        // already the week, so read it rather than turning it into a date.
        // This is also why the fix is not simply a try/catch - "2026-51" would
        // then silently become Week 00 instead of the week someone meant.
        if (preg_match('/^\d{4}-W?(\d{1,2})$/i', $raw, $m)) {
            $week = (int) $m[1];

            return $week >= 1 && $week <= 53 ? 'Week '.$week : 'Week 00';
        }

        // Anything else gets the original treatment, including "05-12-2026",
        // which PHP reads as a day-first date and which has always resolved
        // to its own ISO week.
        try {
            return 'Week '.Carbon::parse($raw)->isoWeek;
        } catch (\Throwable $e) {
            return 'Week 00';
        }
    }
}
