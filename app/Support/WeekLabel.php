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
     * A date_week value on its way INTO the table, in canonical "2026-W51".
     *
     * The Four Core admin forms use <input type="week">, which Safari and
     * Firefox do not support - both quietly render a plain text box, so what
     * arrives is whatever the admin typed. That is where "2026-51" came from.
     * The control cannot be relied on, so the shape is settled here instead.
     *
     * Canonical form is "o-\WW", matching what FourCoreRepository already
     * writes, so hand-entered rows and generated ones agree.
     *
     * @return string|null  null when there is nothing usable to store
     */
    public static function normalize($value): ?string
    {
        $raw = trim((string) $value);

        if ($raw === '') {
            return null;
        }

        if (preg_match('/^(\d{4})-W?(\d{1,2})$/i', $raw, $m)) {
            $week = (int) $m[2];

            return $week >= 1 && $week <= 53
                ? sprintf('%04d-W%02d', (int) $m[1], $week)
                : null;
        }

        // A full date is acceptable too - the column is a week, so store the
        // week it falls in rather than the date itself.
        try {
            return Carbon::parse($raw)->format('o-\WW');
        } catch (\Throwable $e) {
            return null;
        }
    }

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
