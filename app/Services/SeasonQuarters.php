<?php

namespace App\Services;

/**
 * Fixed quarter definitions, per Marc: the game ranges are static per sport —
 * only the dates they fall on move.
 *
 *   CFB   Q1 1-3    Q2 4-6    Q3 7-9    Q4 10-12   Q5 13+  (bowls/playoff)
 *   NFL   Q1 1-4    Q2 5-8    Q3 9-12   Q4 13-16   Q5 17+  (playoffs)
 *   NBA   Q1 1-20   Q2 21-40  Q3 41-60  Q4 61-82   Q5 83+  (playoffs)
 *
 * Eighty-two does not quarter evenly, so Marc lumps the last twenty-two
 * into Q4 rather than splitting them: by the closing ten days three
 * quarters of the league is resting and the games stop saying much. His
 * own stored window agrees - "Q4 ATS RESULTS GAMES 61-82".
 *
 * This replaces splitting a season by however many games a team happens to
 * have played, which produced a different range per team — NFL Q1 was coming
 * out as "Games 1-3" for some teams and "Games 1-4" for others.
 */
class SeasonQuarters
{
    public const NFL = 1;
    public const CFB = 2;
    public const NBA = 3;

    /** league => [quarter => [first game, last game|null for open-ended]] */
    private const RANGES = [
        self::NFL => [
            1 => [1, 4],
            2 => [5, 8],
            3 => [9, 12],
            4 => [13, 16],
            5 => [17, null],
        ],
        self::CFB => [
            1 => [1, 3],
            2 => [4, 6],
            3 => [7, 9],
            4 => [10, 12],
            5 => [13, null],
        ],
        self::NBA => [
            1 => [1, 20],
            2 => [21, 40],
            3 => [41, 60],
            4 => [61, 82],
            5 => [83, null],
        ],
    ];

    private const POSTSEASON_LABEL = [
        self::NFL => 'Playoffs',
        self::CFB => 'Bowls',
        self::NBA => 'Playoffs',
    ];

    /** @return array<int,array{0:int,1:int|null}> */
    public static function ranges(int $league): array
    {
        return self::RANGES[$league] ?? self::RANGES[self::CFB];
    }

    /** Quarter a given game number falls in (1-based), or null if unmapped. */
    public static function quarterForGame(int $league, int $gameNumber): ?int
    {
        if ($gameNumber < 1) {
            return null;
        }

        foreach (self::ranges($league) as $quarter => [$from, $to]) {
            if ($gameNumber >= $from && ($to === null || $gameNumber <= $to)) {
                return $quarter;
            }
        }

        return null;
    }

    /** "Games 7-9", or "Bowls"/"Playoffs" for the open-ended final bucket. */
    public static function label(int $league, int $quarter): string
    {
        $range = self::ranges($league)[$quarter] ?? null;

        if ($range === null) {
            return '';
        }

        [$from, $to] = $range;

        if ($to === null) {
            return self::POSTSEASON_LABEL[$league] ?? 'Postseason';
        }

        return "Games {$from}-{$to}";
    }

    /** Quarters that carry a fixed game range (excludes the open-ended one). */
    public static function numbered(int $league): array
    {
        return array_keys(array_filter(
            self::ranges($league),
            fn ($r) => $r[1] !== null
        ));
    }
}
