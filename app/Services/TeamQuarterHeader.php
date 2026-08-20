<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The "Q3 • ATS RESULTS Games 7-9 • 2022" header on each team card.
 *
 * These figures were hardcoded into every card file, while the admin screen
 * that appears to edit them wrote q3_* columns nothing rendered. This reads
 * the computed splits from team_quarter_records instead, and lets a filled-in
 * q3_* row override them so the admin screen still wins when used.
 *
 * Keyed by the card's team label (TEXAS, PENN-ST, ...), matching the
 * $teamIds map the 2026 pages already build.
 */
class TeamQuarterHeader
{
    /** Which quarter the header describes. */
    public const QUARTER = 3;

    /**
     * @param  array<string,int>  $teamIds  label => team_id
     * @return array<string,array<string,string>|null>
     */
    public static function forLeague(int $league, array $teamIds, ?string $season = null): array
    {
        $ids = array_values($teamIds);
        if ($ids === []) {
            return [];
        }

        // The computed source is optional: if the migration has not run on this
        // environment yet, fall through to the manual q3_* columns rather than
        // taking the whole page down with a missing-table error.
        if (! Schema::hasTable('team_quarter_records')) {
            return self::manualOnly($league, $teamIds);
        }

        // Most recent season we hold quarter data for, unless pinned.
        $season ??= DB::table('team_quarter_records')
            ->where('league', $league)
            ->max('season');

        $computed = DB::table('team_quarter_records')
            ->where('league', $league)
            ->where('quarter', self::QUARTER)
            ->when($season !== null, fn ($q) => $q->where('season', $season))
            ->whereIn('team_id', $ids)
            ->get()
            ->keyBy('team_id');

        $manual = DB::table('team_situational_records')
            ->where('league', $league)
            ->whereIn('team_id', $ids)
            ->get()
            ->keyBy('team_id');

        $out = [];

        foreach ($teamIds as $label => $teamId) {
            $c = $computed->get($teamId);
            $m = $manual->get($teamId);

            // The admin row counts as set only when something was entered.
            $manualTotal = $m
                ? (int) $m->q3_home_w + (int) $m->q3_home_l + (int) $m->q3_away_w + (int) $m->q3_away_l
                    + (int) $m->q3_favs_w + (int) $m->q3_favs_l + (int) $m->q3_dogs_w + (int) $m->q3_dogs_l
                : 0;
            $useManual = $manualTotal > 0;

            if ($useManual) {
                // Quarter chosen on the admin screen; the range follows from it.
                $manualQuarter = (int) ($m->q3_quarter ?? 0) ?: self::QUARTER;
                $range = SeasonQuarters::label($league, $manualQuarter)
                    ?: trim((string) ($m->q3_game_range ?? ''));
                $year = trim((string) ($m->q3_year ?? ''));
                $out[$label] = [
                    'source' => 'manual',
                    'quarter' => $manualQuarter,
                    'range' => $range,
                    'year' => $year,
                    'home' => $m->q3_home_w.'-'.$m->q3_home_l,
                    'away' => $m->q3_away_w.'-'.$m->q3_away_l,
                    'favs' => $m->q3_favs_w.'-'.$m->q3_favs_l,
                    'dogs' => $m->q3_dogs_w.'-'.$m->q3_dogs_l,
                ];
                continue;
            }

            if ($c === null) {
                $out[$label] = null;
                continue;
            }

            $out[$label] = [
                'source' => 'computed',
                'quarter' => self::QUARTER,
                // e.g. "Games 7-9"
                'range' => trim((string) ($c->game_range ?? '')),
                'year' => (string) ($c->season ?? ''),
                'home' => $c->home_w.'-'.$c->home_l,
                'away' => $c->away_w.'-'.$c->away_l,
                'favs' => $c->favs_w.'-'.$c->favs_l,
                'dogs' => $c->dogs_w.'-'.$c->dogs_l,
            ];
        }

        return $out;
    }

    /**
     * Manual q3_* values only, for environments without team_quarter_records.
     *
     * @param  array<string,int>  $teamIds
     * @return array<string,array<string,string>|null>
     */
    private static function manualOnly(int $league, array $teamIds): array
    {
        $manual = DB::table('team_situational_records')
            ->where('league', $league)
            ->whereIn('team_id', array_values($teamIds))
            ->get()
            ->keyBy('team_id');

        $out = [];

        foreach ($teamIds as $label => $teamId) {
            $m = $manual->get($teamId);
            $total = $m
                ? (int) $m->q3_home_w + (int) $m->q3_home_l + (int) $m->q3_away_w + (int) $m->q3_away_l
                    + (int) $m->q3_favs_w + (int) $m->q3_favs_l + (int) $m->q3_dogs_w + (int) $m->q3_dogs_l
                : 0;

            $out[$label] = $total > 0 ? [
                'source' => 'manual',
                'range' => trim((string) ($m->q3_game_range ?? '')),
                'year' => trim((string) ($m->q3_year ?? '')),
                'home' => $m->q3_home_w.'-'.$m->q3_home_l,
                'away' => $m->q3_away_w.'-'.$m->q3_away_l,
                'favs' => $m->q3_favs_w.'-'.$m->q3_favs_l,
                'dogs' => $m->q3_dogs_w.'-'.$m->q3_dogs_l,
            ] : null;
        }

        return $out;
    }

    /** "LONGHORNS Q3 • ATS RESULTS • Games 7-9 • 2025" for a given mode. */
    public static function title(?array $header, string $nickname, string $mode = 'ATS'): string
    {
        $parts = array_filter([
            $nickname,
            'Q'.($header['quarter'] ?? self::QUARTER),
        ]);

        $tail = array_filter([
            strtoupper($mode).' RESULTS',
            $header['range'] ?? '',
            $header['year'] ?? '',
        ]);

        return implode(' ', $parts).' • '.implode(' • ', $tail);
    }
}
