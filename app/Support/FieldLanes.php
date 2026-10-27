<?php

namespace App\Support;

/**
 * Who last wrote a cell on a board the automation and a person share.
 *
 * The rule the 4 Core commands follow is "an empty cell is ours to fill, a
 * filled one is theirs". That is safe but one-way: once a cell holds anything,
 * no command can keep it current, because nothing records whether the value
 * came from the feed or from Marc. Their values are the same shape, so no
 * amount of inspecting the value can tell them apart.
 *
 * So the row carries the answer instead. nba4s.auto_fields is a list of the
 * columns the automation last wrote. A command may write a cell that is empty
 * or one it still owns; the admin drops a column from the list the moment a
 * person saves it, and from then on it is theirs until the rollover clears the
 * row for a new day.
 */
class FieldLanes
{
    /** Does the automation still own this column on this row? */
    public static function owns(?string $lanes, string $column): bool
    {
        return in_array($column, self::list($lanes), true);
    }

    /** May a command write this column - because it is empty, or still ours? */
    public static function mayWrite(?string $lanes, string $column, $current): bool
    {
        return trim((string) $current) === '' || self::owns($lanes, $column);
    }

    /** Record that the automation wrote these columns. */
    public static function claim(?string $lanes, array $columns): ?string
    {
        return self::pack(array_merge(self::list($lanes), $columns));
    }

    /** A person saved this column: it leaves the automation's lane. */
    public static function release(?string $lanes, string $column): ?string
    {
        return self::pack(array_values(array_diff(self::list($lanes), [$column])));
    }

    /** @return list<string> */
    public static function list(?string $lanes): array
    {
        $raw = array_map('trim', explode(',', (string) $lanes));

        return array_values(array_filter($raw, static fn ($c) => $c !== ''));
    }

    /** @param list<string> $columns */
    private static function pack(array $columns): ?string
    {
        $columns = array_values(array_unique($columns));
        sort($columns);

        return $columns === [] ? null : implode(',', $columns);
    }
}
