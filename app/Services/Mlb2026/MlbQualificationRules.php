<?php

namespace App\Services\Mlb2026;

/**
 * Matrix v1.3 §7 — shared qualification rule helpers.
 */
class MlbQualificationRules
{
    public const RATIO_THRESHOLD = 2.5;

    public const MIN_GAMES = 5;

    public const ML_DISQUALIFIER = 225;

    /**
     * Core: min 5 GP, 5-0 auto-qual, else W:L >= 2.5:1 (or inverse for negative).
     *
     * @return array{qualifies: bool, positive: bool, negative: bool, ratio: float}
     */
    public static function coreCategory(int $w, int $l): array
    {
        $total = $w + $l;
        if ($total < self::MIN_GAMES) {
            return ['qualifies' => false, 'positive' => false, 'negative' => false, 'ratio' => 0.0];
        }
        if ($l === 0 && $w >= self::MIN_GAMES) {
            return ['qualifies' => true, 'positive' => true, 'negative' => false, 'ratio' => 99.0];
        }
        if ($w === 0 && $l >= self::MIN_GAMES) {
            return ['qualifies' => true, 'positive' => false, 'negative' => true, 'ratio' => 0.0];
        }
        $ratio = $l > 0 ? $w / $l : ($w > 0 ? 99.0 : 1.0);
        $positive = $ratio >= self::RATIO_THRESHOLD;
        $negative = $ratio > 0 && $ratio <= (1 / self::RATIO_THRESHOLD);

        return [
            'qualifies' => $positive || $negative,
            'positive'  => $positive,
            'negative'  => $negative,
            'ratio'     => $ratio,
        ];
    }

    /**
     * MRT streak qualifies (§5b / §7 MRT Streaks).
     */
    public static function mrtStreakPositive(string $wl): bool
    {
        $parts = explode('-', preg_replace('/\s+.*/', '', $wl));
        $w = (int) ($parts[0] ?? 0);
        $l = (int) ($parts[1] ?? 0);
        if ($w >= 5 && $l === 0) {
            return true;
        }

        return $w >= 5 && $l >= 1 && ($w - $l) >= 4;
    }

    public static function mrtStreakNegative(string $wl): bool
    {
        $parts = explode('-', preg_replace('/\s+.*/', '', $wl));
        $w = (int) ($parts[0] ?? 0);
        $l = (int) ($parts[1] ?? 0);
        if ($l >= 5 && $w === 0) {
            return true;
        }

        return $l >= 5 && $w >= 1 && ($l - $w) >= 4;
    }

    /**
     * §7 — sum of (W-L) across the four core categories.
     *
     * @param  list<array{w: int, l: int}>  $categories
     */
    public static function marginConviction(array $categories): int
    {
        $sum = 0;
        foreach ($categories as $c) {
            $sum += (int) ($c['w'] ?? 0) - (int) ($c['l'] ?? 0);
        }

        return $sum;
    }

    /**
     * Other categories congruent (all same sign margin) or each at least .500.
     *
     * @param  list<array{w: int, l: int}>  $categories
     */
    public static function categoriesCongruent(array $categories): bool
    {
        if ($categories === []) {
            return true;
        }
        $margins = [];
        foreach ($categories as $c) {
            $margins[] = (int) $c['w'] - (int) $c['l'];
        }
        $allPos = collect($margins)->every(fn ($m) => $m >= 0);
        $allNeg = collect($margins)->every(fn ($m) => $m <= 0);
        if ($allPos || $allNeg) {
            return true;
        }

        foreach ($categories as $c) {
            $w = (int) $c['w'];
            $l = (int) $c['l'];
            $t = $w + $l;
            if ($t < self::MIN_GAMES) {
                return false;
            }
            if ($w / $t < 0.5) {
                return false;
            }
        }

        return true;
    }

    /**
     * Display qual: core first; else MRT streak when siblings congruent.
     *
     * @param  list<array{w: int, l: int}>  $allCategories
     */
    public static function displayQualifies(int $w, int $l, string $displayWl, array $allCategories, bool $useMrtRules = false): bool
    {
        $core = self::coreCategory($w, $l);
        if ($core['qualifies']) {
            return true;
        }
        if (! $useMrtRules) {
            return false;
        }
        if (! self::mrtStreakPositive($displayWl) && ! self::mrtStreakNegative($displayWl)) {
            return false;
        }
        $others = [];
        foreach ($allCategories as $c) {
            if ((int) $c['w'] === $w && (int) $c['l'] === $l) {
                continue;
            }
            $others[] = $c;
        }

        return self::categoriesCongruent($others);
    }

    public static function convictionBeatsFoe(int $myMargin, int $foeMargin): bool
    {
        $a = abs($myMargin);
        $b = abs($foeMargin);
        if ($a <= 2) {
            return false;
        }
        if ($b === 0) {
            return $a > 2;
        }

        return $a / $b >= self::RATIO_THRESHOLD;
    }

    public static function moneylineDisqualified(?int $ml): bool
    {
        return $ml !== null && (int) $ml <= -self::ML_DISQUALIFIER;
    }

    /**
     * §TAB3 $Money Moves — Pure Doves (dual metrics) vs Dirty White Boys (exactly 1+1).
     */
    public static function qualificationDirection(int $positives, int $negatives): ?string
    {
        if ($positives > 0 && $negatives === 0) {
            return 'good';
        }
        if ($negatives > 0 && $positives === 0) {
            return 'bad';
        }
        if ($positives === 1 && $negatives === 1) {
            return 'misc';
        }
        if ($positives > 0 && $negatives > 0) {
            return 'pure';
        }

        return null;
    }

    /**
     * Sort key for Good/Bad column headers (W:L ratio, first N-N in label).
     */
    public static function parseWlRatioSort(mixed $label): ?float
    {
        if ($label === null || $label === '') {
            return null;
        }
        $s = strip_tags((string) $label);
        if (! preg_match('/(\d+)\s*-\s*(\d+)/', $s, $m)) {
            return null;
        }
        $w = (int) $m[1];
        $l = (int) $m[2];
        if ($l === 0) {
            return $w > 0 ? 99.0 : 0.0;
        }
        if ($w === 0) {
            return 0.0;
        }

        return $w / $l;
    }

    /**
     * MRT Goal Room — peak window on MRT sequence only (v1.4).
     *
     * @param  list<string>  $sequenceNewestFirst
     */
    public static function mrtCategoryQualifies(int $windowW, int $windowL, array $sequenceNewestFirst = []): bool
    {
        if ($sequenceNewestFirst === []) {
            return false;
        }
        $svc = app(MlbMrtWaterfallService::class);
        $peak = $svc->huntPeakRatioWindow($sequenceNewestFirst, self::RATIO_THRESHOLD, self::MIN_GAMES);

        return $peak !== null;
    }

    /**
     * P&L Category 1: qualified plays with ratio under 2.5:1 (recertify / sub-threshold).
     */
    public static function isPnlRatioBelowCategory(bool $recertifyFlag, ?string $direction, float $coreRatio): bool
    {
        if ($recertifyFlag) {
            return true;
        }
        if ($direction === 'good') {
            return $coreRatio >= 1.0 && $coreRatio < self::RATIO_THRESHOLD;
        }
        if ($direction === 'bad') {
            return $coreRatio > 0 && $coreRatio < (1 / self::RATIO_THRESHOLD);
        }

        return false;
    }
}
