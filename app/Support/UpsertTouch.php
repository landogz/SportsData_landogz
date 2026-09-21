<?php

namespace App\Support;

use Illuminate\Database\Query\Expression;
use Illuminate\Support\Facades\DB;

/**
 * Keep updated_at honest in upserts and updates that run on a timer.
 *
 * A pipeline command that re-writes the same rows every five minutes must not
 * touch rows whose data did not change: with binlog_format=ROW every UPDATE
 * logs the full before and after image, and MySQL only skips the write when
 * every assigned value equals the stored one. Putting `updated_at => now()` in
 * the update list defeats that for every row, every run.
 * See docs/incident-2026-09-21-binlog-growth.md.
 */
final class UpsertTouch
{
    /**
     * Build the update list for DB::table()->upsert() so updated_at is bumped
     * only when one of $columns actually changes.
     *
     * The conditional MUST be the first assignment. MySQL evaluates
     * ON DUPLICATE KEY UPDATE assignments left to right, and a later
     * assignment sees the earlier ones - after `su = VALUES(su)` the
     * comparison `su <=> VALUES(su)` is always true.
     *
     * @param  list<string>  $columns  data columns to compare and assign
     * @return array<int|string, string|Expression>
     */
    public static function updateList(array $columns, string $timestamp = 'updated_at'): array
    {
        $same = implode(' AND ', array_map(
            fn (string $c) => "`{$c}` <=> VALUES(`{$c}`)",
            $columns
        ));

        return array_merge(
            [$timestamp => DB::raw("IF({$same}, `{$timestamp}`, VALUES(`{$timestamp}`))")],
            $columns
        );
    }

    /**
     * For a plain ->update(): true when $payload differs from the row as
     * loaded, comparing as MySQL returns values (strings, null). Callers skip
     * the update - and the timestamp bump - when this is false.
     *
     * @param  array<string, mixed>  $payload
     */
    public static function differs(object $row, array $payload): bool
    {
        foreach ($payload as $column => $value) {
            $current = $row->{$column} ?? null;
            if ($current === null && $value === null) {
                continue;
            }
            if ($current === null || $value === null || (string) $current !== (string) $value) {
                return true;
            }
        }

        return false;
    }
}
