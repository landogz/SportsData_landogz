<?php

namespace App\Services;

use App\Services\SeasonQuarters;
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
    /** Fallback when a league isn't listed below. */
    public const QUARTER = 3;

    /** Which quarter each league's cards show: CFB Q3, NFL Q2. */
    public const QUARTER_BY_LEAGUE = [
        1 => 2,   // NFL
        2 => 3,   // CFB
    ];

    public static function defaultQuarter(int $league): int
    {
        return self::QUARTER_BY_LEAGUE[$league] ?? self::QUARTER;
    }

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

        // Each team gets its own most recent season holding this quarter,
        // rather than one season for the whole league. A single season picked
        // 2026 for NFL, where only two teams have reached games 5-8, leaving
        // the other thirty reading 0-0 while a full 2025 quarter sat unused.
        // Ascending order plus keyBy means the newest row per team wins.
        // Every quarter, not just the default: the admin screen can point a
        // team at any of them, and that choice must work even when no manual
        // W/L have been entered.
        $computed = DB::table('team_quarter_records')
            ->where('league', $league)
            ->when($season !== null, fn ($q) => $q->where('season', $season))
            ->whereIn('team_id', $ids)
            ->orderBy('season')
            ->get()
            ->keyBy(fn ($r) => $r->team_id.'|'.$r->quarter);

        $manual = DB::table('team_situational_records')
            ->where('league', $league)
            ->whereIn('team_id', $ids)
            ->get()
            ->keyBy('team_id');

        $out = [];

        foreach ($teamIds as $label => $teamId) {
            $m = $manual->get($teamId);

            // The dropdown decides WHICH quarter the card shows, on its own —
            // it does not need W/L filled in to take effect.
            $quarter = (int) ($m->q3_quarter ?? 0) ?: self::defaultQuarter($league);
            $c = $computed->get($teamId.'|'.$quarter);

            // Manual W/L override the numbers, but only when something was
            // actually entered; otherwise the computed split is used.
            $manualTotal = $m
                ? (int) $m->q3_home_w + (int) $m->q3_home_l + (int) $m->q3_away_w + (int) $m->q3_away_l
                    + (int) $m->q3_favs_w + (int) $m->q3_favs_l + (int) $m->q3_dogs_w + (int) $m->q3_dogs_l
                : 0;

            $range = SeasonQuarters::label($league, $quarter)
                ?: trim((string) ($m->q3_game_range ?? ''));

            if ($manualTotal > 0) {
                $figures = [
                    'home' => $m->q3_home_w.'-'.$m->q3_home_l,
                    'away' => $m->q3_away_w.'-'.$m->q3_away_l,
                    'favs' => $m->q3_favs_w.'-'.$m->q3_favs_l,
                    'dogs' => $m->q3_dogs_w.'-'.$m->q3_dogs_l,
                ];

                $out[$label] = [
                    'source' => 'manual',
                    'quarter' => $quarter,
                    'range' => $range,
                    'year' => trim((string) ($m->q3_year ?? '')),
                    // The admin screen only holds against-the-spread figures,
                    // so SU and OU fall back to the computed row when there is
                    // one rather than repeating the ATS numbers under another
                    // name.
                    'modes' => [
                        'ats' => $figures,
                        'su' => $c && property_exists($c, 'su_home_w') ? self::figures($c, 'su_') : null,
                        'ou' => $c && property_exists($c, 'ou_home_w') ? self::figures($c, 'ou_') : null,
                    ],
                ] + $figures;
                continue;
            }

            // No games in this quarter yet — still report the quarter and its
            // fixed range, with zeros, rather than losing the quarter.
            if ($c === null) {
                $zero = ['home' => '0-0', 'away' => '0-0', 'favs' => '0-0', 'dogs' => '0-0'];

                $out[$label] = [
                    'source' => 'empty',
                    'quarter' => $quarter,
                    'range' => $range,
                    'year' => trim((string) ($m->q3_year ?? '')) ?: (string) ($season ?? ''),
                    'modes' => ['ats' => $zero, 'su' => $zero, 'ou' => $zero],
                ] + $zero;
                continue;
            }

            $out[$label] = [
                'source' => 'computed',
                'quarter' => $quarter,
                'range' => $range,
                'year' => trim((string) ($m->q3_year ?? '')) ?: (string) ($c->season ?? ''),
                'home' => $c->home_w.'-'.$c->home_l,
                'away' => $c->away_w.'-'.$c->away_l,
                'favs' => $c->favs_w.'-'.$c->favs_l,
                'dogs' => $c->dogs_w.'-'.$c->dogs_l,
                'modes' => self::modes($c),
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

    /**
     * The four banner figures for each of ATS, SU and OU.
     *
     * The buckets are identical across the three - HOME and AWAY from the
     * role's first letter, FAVS and DOGS from its second whether the game was
     * home or away - so only the win/loss key differs. Callers that only want
     * the against-the-spread figures can keep reading the flat home/away/favs/
     * dogs keys, which stay as they were.
     *
     * Returns null for a mode whose columns are not on this database yet, so
     * a card can fall back rather than print zeros as if they were counted.
     *
     * @return array<string,array<string,string>|null>
     */
    private static function modes($record): array
    {
        $out = ['ats' => self::figures($record, '')];

        foreach (['su', 'ou'] as $mode) {
            $out[$mode] = property_exists($record, $mode.'_home_w')
                ? self::figures($record, $mode.'_')
                : null;
        }

        return $out;
    }

    /** @return array<string,string> */
    private static function figures($record, string $prefix): array
    {
        $pair = fn (string $bucket) => ($record->{$prefix.$bucket.'_w'} ?? 0)
            .'-'.($record->{$prefix.$bucket.'_l'} ?? 0);

        return [
            'home' => $pair('home'),
            'away' => $pair('away'),
            'favs' => $pair('favs'),
            'dogs' => $pair('dogs'),
        ];
    }

    /**
     * "Q3" — the quarter this card's headings are showing.
     *
     * Anything on the card that names the quarter has to read it from here,
     * or it goes stale the moment the season moves on. The tendencies box
     * used to spell out "Q3" and disagreed with its own ATS header.
     */
    public static function quarter(?array $header): string
    {
        return 'Q'.($header['quarter'] ?? self::QUARTER);
    }

    /** "LONGHORNS Q3 • ATS RESULTS • Games 7-9 • 2025" for a given mode. */
    public static function title(?array $header, string $nickname, string $mode = 'ATS'): string
    {
        $parts = array_filter([
            $nickname,
            self::quarter($header),
        ]);

        $tail = array_filter([
            strtoupper($mode).' RESULTS',
            $header['range'] ?? '',
            $header['year'] ?? '',
        ]);

        return implode(' ', $parts).' • '.implode(' • ', $tail);
    }
}
