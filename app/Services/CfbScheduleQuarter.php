<?php

namespace App\Services;

use Carbon\Carbon;

/**
 * Splits a CFB season into four quarters and picks the three games relevant to
 * "today", so the team cards can show a live quarter instead of a hardcoded
 * "Q3 • Games 7-9".
 *
 * Rules (SDX Schedule Book):
 *  - Quarters are cut on the count of REAL games; BYE weeks are never a slot.
 *  - The current quarter is the one containing today; before the season it is
 *    Q1, after it is Q4, and between two quarters it is the upcoming one.
 *  - Exactly three games come back. A short quarter (uneven split, or a season
 *    shorter than 12 games) is padded with the chronologically nearest games
 *    from the adjacent quarters.
 *  - Output is always in date order.
 */
class CfbScheduleQuarter
{
    public const GAMES_PER_RESULT = 3;
    public const QUARTERS = 4;

    /**
     * @param  array<int,array<string,mixed>>  $schedule  rows with at least date + opponent
     * @return array{team:string,current_quarter:string,quarter_range:string,games:array<int,array<string,mixed>>}
     */
    public function build(string $team, array $schedule, ?string $today = null): array
    {
        $now   = $today ? Carbon::parse($today) : Carbon::now();
        $games = $this->realGamesInOrder($schedule);

        if ($games === []) {
            return [
                'team' => $team,
                'current_quarter' => 'Q1',
                'quarter_range' => '',
                'games' => [],
            ];
        }

        $quarters = $this->splitIntoQuarters($games);
        $index    = $this->currentQuarterIndex($quarters, $now);
        $picked   = $this->threeGames($quarters, $index);

        return [
            'team' => $team,
            'current_quarter' => 'Q'.($index + 1),
            'quarter_range' => $this->range($quarters[$index]),
            'games' => array_map(fn ($g) => $this->present($g), $picked),
        ];
    }

    /** Drop BYE rows and anything undated, then sort by date. */
    private function realGamesInOrder(array $schedule): array
    {
        $games = array_values(array_filter($schedule, function ($g) {
            $opponent = trim((string) ($g['opponent'] ?? ''));
            if ($opponent === '' || $this->isBye($g)) {
                return false;
            }

            return ! empty($g['date']);
        }));

        usort($games, fn ($a, $b) => strcmp(
            Carbon::parse($a['date'])->toDateString(),
            Carbon::parse($b['date'])->toDateString()
        ));

        return $games;
    }

    private function isBye(array $g): bool
    {
        if (! empty($g['bye'])) {
            return true;
        }

        $opponent = strtoupper(trim((string) ($g['opponent'] ?? '')));

        return $opponent === 'BYE' || str_contains($opponent, 'BYE WEEK');
    }

    /**
     * Even split, remainder to the earliest quarters — 12 games give 3/3/3/3
     * (so Q3 is games 7-9, matching the printed book) and 13 give 4/3/3/3.
     *
     * @return array<int,array<int,array<string,mixed>>>
     */
    private function splitIntoQuarters(array $games): array
    {
        $quarters = [];
        $offset   = 0;
        foreach (self::quarterSizes(count($games)) as $q => $size) {
            // A season shorter than 4 games leaves trailing quarters empty.
            $quarters[$q] = $size > 0 ? array_slice($games, $offset, $size) : [];
            $offset += $size;
        }

        return $quarters;
    }

    /**
     * Games per quarter for a season of $total games, remainder to the
     * earliest quarters. Shared so anything splitting a season by quarter
     * (e.g. compute:quarter-records) draws the same boundaries.
     *
     * @return array<int,int>
     */
    public static function quarterSizes(int $total): array
    {
        $base      = intdiv($total, self::QUARTERS);
        $remainder = $total % self::QUARTERS;

        $sizes = [];
        for ($q = 0; $q < self::QUARTERS; $q++) {
            $sizes[$q] = $base + ($q < $remainder ? 1 : 0);
        }

        return $sizes;
    }

    /** Quarter containing today; else the upcoming one; else the last played. */
    private function currentQuarterIndex(array $quarters, Carbon $now): int
    {
        $today = $now->toDateString();
        $last  = null;

        foreach ($quarters as $i => $games) {
            if ($games === []) {
                continue;
            }
            $last  = $i;
            $first = Carbon::parse($games[0]['date'])->toDateString();
            $end   = Carbon::parse($games[count($games) - 1]['date'])->toDateString();

            if ($today <= $end) {
                // Inside this quarter, or in the gap before it — either way this
                // is the quarter in play.
                return $i;
            }

            // today > end: keep looking; if nothing later matches we fall through
            // to the final quarter below.
            unset($first);
        }

        return $last ?? 0;
    }

    /**
     * Three games: the quarter's own, then the nearest neighbours by date.
     */
    private function threeGames(array $quarters, int $index): array
    {
        $picked = $quarters[$index];

        if (count($picked) >= self::GAMES_PER_RESULT) {
            return array_slice($picked, 0, self::GAMES_PER_RESULT);
        }

        // Everything outside this quarter, ranked by distance from its midpoint.
        $others = [];
        foreach ($quarters as $q => $games) {
            if ($q === $index) {
                continue;
            }
            foreach ($games as $g) {
                $others[] = $g;
            }
        }

        if ($others === []) {
            return $picked;
        }

        $anchor = $picked !== []
            ? Carbon::parse($picked[0]['date'])
            : Carbon::parse($others[0]['date']);

        usort($others, function ($a, $b) use ($anchor) {
            return abs(Carbon::parse($a['date'])->diffInDays($anchor, false))
                 <=> abs(Carbon::parse($b['date'])->diffInDays($anchor, false));
        });

        while (count($picked) < self::GAMES_PER_RESULT && $others !== []) {
            $picked[] = array_shift($others);
        }

        usort($picked, fn ($a, $b) => strcmp(
            Carbon::parse($a['date'])->toDateString(),
            Carbon::parse($b['date'])->toDateString()
        ));

        return $picked;
    }

    private function range(array $games): string
    {
        if ($games === []) {
            return '';
        }

        return Carbon::parse($games[0]['date'])->format('m/d')
            .' - '
            .Carbon::parse($games[count($games) - 1]['date'])->format('m/d');
    }

    private function present(array $g): array
    {
        return [
            'date' => Carbon::parse($g['date'])->format('m/d'),
            'opponent' => strtoupper(trim((string) $g['opponent'])),
            'site' => $g['site'] ?? null,
            'line' => $g['line'] ?? null,
            'role' => $g['role'] ?? null,
            'rvng' => $g['rvng'] ?? null,
        ];
    }
}
