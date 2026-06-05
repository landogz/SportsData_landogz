<?php

namespace App\Services\Mlb2026;

use App\Models\MlbMrt;

/**
 * MRT dual display and category waterfall — Matrix spec v1.4 (Core / MRT two-room engine).
 */
class MlbMrtWaterfallService
{
    public const STEP_GOAL_ROOM = 2;

    public const STEP_KNOCK = 3;

    public const STEP_STRING = 4;

    public const STEP_SOLO = 5;

    /**
     * Core view (#1): full YTD split + optional suffix — no waterfall.
     */
    public function resolveCoreDisplay(int $coreW, int $coreL, string $suffix = ''): string
    {
        $display = $coreW . '-' . $coreL;
        if ($suffix !== '' && ! str_contains($display, $suffix)) {
            $display .= ' ' . $suffix;
        }

        return $display;
    }

    /**
     * MRT view (#2): Goal Room then Knockin' Room (KNOCK → STRING → SOLO).
     *
     * @param  list<string>  $sequenceNewestFirst
     * @return array{display: string, left: string, right: string, step: int, qualifies: bool}
     */
    public function resolveMrtWaterfall(
        array $sequenceNewestFirst = [],
        int $windowW = 0,
        int $windowL = 0,
        int $streakW = 0,
        int $streakL = 0,
        ?string $streakDirection = null
    ): array {
        $threshold = (float) config('mlb_matrix.ratio_threshold', 2.5);
        $left = $windowW . '-' . $windowL;

        if ($sequenceNewestFirst !== []) {
            $peak = $this->huntPeakRatioWindow($sequenceNewestFirst, $threshold);
            if ($peak !== null) {
                $display = $peak['w'] . '-' . $peak['l'];
                $right = $this->continuousStreakFromSequence($sequenceNewestFirst);

                return [
                    'display'    => $display,
                    'left'       => $left,
                    'right'      => $right !== '0-0' ? $right : $display,
                    'step'       => self::STEP_GOAL_ROOM,
                    'qualifies'  => true,
                ];
            }
        }

        $knock = $this->resolveKnockDisplay($sequenceNewestFirst);
        if ($knock !== null) {
            return [
                'display'   => $knock,
                'left'      => $left,
                'right'     => $knock,
                'step'      => self::STEP_KNOCK,
                'qualifies' => false,
            ];
        }

        $streak = $this->formatContinuousStreak($streakW, $streakL, $streakDirection);
        if ($this->isCleanStringDisplay($streak)) {
            return [
                'display'   => $streak,
                'left'      => $left,
                'right'     => $streak,
                'step'      => self::STEP_STRING,
                'qualifies' => false,
            ];
        }

        if ($sequenceNewestFirst !== []) {
            $head = $sequenceNewestFirst[0] ?? null;
            if ($head === 'W') {
                return [
                    'display'   => '1-0',
                    'left'      => $left,
                    'right'     => '1-0',
                    'step'      => self::STEP_SOLO,
                    'qualifies' => false,
                ];
            }
            if ($head === 'L') {
                return [
                    'display'   => '0-1',
                    'left'      => $left,
                    'right'     => '0-1',
                    'step'      => self::STEP_SOLO,
                    'qualifies' => false,
                ];
            }
        }

        return [
            'display'   => '0-0',
            'left'      => $left,
            'right'     => '0-0',
            'step'      => self::STEP_SOLO,
            'qualifies' => false,
        ];
    }

    /**
     * v1.4 Series MRT column: Core YTD W-L | MRT waterfall display.
     */
    public function formatSeriesMrtDual(int $coreW, int $coreL, ?MlbMrt $mrtRow): string
    {
        $core = $coreW . '-' . $coreL;
        $sequence = $this->parseSequence($mrtRow);
        $mrt = $this->resolveMrtWaterfall(
            $sequence,
            (int) ($mrtRow?->wins ?? 0),
            (int) ($mrtRow?->losses ?? 0),
            (int) ($mrtRow?->streak_w ?? 0),
            (int) ($mrtRow?->streak_l ?? 0),
            $mrtRow?->streak_direction
        );

        return $core . ' | ' . $mrt['display'];
    }

    /**
     * @param  list<string>  $sequenceNewestFirst
     * @return array{w: int, l: int}
     */
    public function lastFiveFlatRecord(array $sequenceNewestFirst): array
    {
        $w = 0;
        $l = 0;
        $n = 0;
        foreach ($sequenceNewestFirst as $ch) {
            if ($n >= 5) {
                break;
            }
            if ($ch === 'W') {
                $w++;
                $n++;
            } elseif ($ch === 'L') {
                $l++;
                $n++;
            }
        }

        return ['w' => $w, 'l' => $l];
    }

    /**
     * KNOCK — last-5 flat 4-0/4-1 (pos) or 0-4/1-4 (neg); window-first (L-W-W-W-W → 4-1).
     *
     * @param  list<string>  $sequenceNewestFirst
     */
    public function resolveKnockDisplay(array $sequenceNewestFirst): ?string
    {
        if ($sequenceNewestFirst === []) {
            return null;
        }
        $flat = $this->lastFiveFlatRecord($sequenceNewestFirst);
        $w = $flat['w'];
        $l = $flat['l'];
        if ($w === 4 && $l <= 1) {
            return $w . '-' . $l;
        }
        if ($l === 4 && $w <= 1) {
            return $w . '-' . $l;
        }

        return null;
    }

    /**
     * STRING — clean consecutive 3-0/2-0 or 0-3/0-2 only (no 3-1, 2-1).
     */
    public function isCleanStringDisplay(string $streak): bool
    {
        return in_array($streak, ['3-0', '2-0', '0-3', '0-2'], true);
    }

    /**
     * Left = MRT window W-L; right = continuous streak only (not a duplicate of window totals).
     */
    public function formatMrtDualDisplay(int $wins, int $losses, int $streakW, int $streakL, ?string $streakDirection): string
    {
        $left = $wins . '-' . $losses;
        $right = $this->formatContinuousStreak($streakW, $streakL, $streakDirection);

        return $left . ' | ' . $right;
    }

    public function formatContinuousStreak(int $streakW, int $streakL, ?string $streakDirection): string
    {
        if ($streakDirection === 'W' && $streakW > 0) {
            return $streakW . '-0';
        }
        if ($streakDirection === 'L' && $streakL > 0) {
            return '0-' . $streakL;
        }

        return '0-0';
    }

    public function formatFromMrtModel(?MlbMrt $mrt): string
    {
        return $this->formatMrtDualFromModel($mrt);
    }

    /**
     * Bug #1 — left = rolling MRT window; right = continuous streak from sequence (never mirror left).
     */
    public function formatMrtDualFromModel(?MlbMrt $mrt): string
    {
        if (! $mrt) {
            return '0-0 | 0-0';
        }

        $left = (int) $mrt->wins . '-' . (int) $mrt->losses;
        $seq = $this->parseSequence($mrt);
        $right = $seq !== []
            ? $this->continuousStreakFromSequence($seq)
            : $this->formatContinuousStreak(
                (int) ($mrt->streak_w ?? 0),
                (int) ($mrt->streak_l ?? 0),
                $mrt->streak_direction
            );

        if ($right === $left) {
            $fromStreak = $this->formatContinuousStreak(
                (int) ($mrt->streak_w ?? 0),
                (int) ($mrt->streak_l ?? 0),
                $mrt->streak_direction
            );
            if ($fromStreak !== '0-0' && $fromStreak !== $left) {
                $right = $fromStreak;
            }
        }

        return $left . ' | ' . $right;
    }

    /**
     * @return array{qualifies: bool, ratio: float}
     */
    public function coreQualifies(int $w, int $l, float $threshold = 2.5, int $minGames = 5): array
    {
        $total = $w + $l;
        if ($total < $minGames) {
            return ['qualifies' => false, 'ratio' => $total > 0 ? $w / max(1, $l) : 0.0];
        }
        if ($l === 0 && $w >= 5) {
            return ['qualifies' => true, 'ratio' => 99.0];
        }
        if ($w === 0 && $l >= 5) {
            return ['qualifies' => true, 'ratio' => 0.0];
        }
        $ratio = $l > 0 ? $w / $l : ($w > 0 ? 99.0 : 1.0);

        return [
            'qualifies' => $ratio >= $threshold || ($l > 0 && $ratio <= (1 / $threshold)),
            'ratio'     => $ratio,
        ];
    }

    /**
     * §5a Step 2 — expand newest-first; keep peak qualifying win% snapshot; stop when extension breaks threshold.
     *
     * @param  list<string>  $sequenceNewestFirst  W|L
     * @return array{w: int, l: int}|null
     */
    public function huntPeakRatioWindow(array $sequenceNewestFirst, ?float $threshold = null, ?int $minGames = null): ?array
    {
        $threshold = $threshold ?? (float) config('mlb_matrix.ratio_threshold', 2.5);
        $minGames = $minGames ?? (int) config('mlb_matrix.min_games_core', 5);

        $best = null;
        $bestPct = -1.0;
        $w = 0;
        $l = 0;

        foreach ($sequenceNewestFirst as $ch) {
            if ($ch === 'W') {
                $w++;
            } elseif ($ch === 'L') {
                $l++;
            } else {
                continue;
            }

            $total = $w + $l;
            if ($total < $minGames) {
                continue;
            }

            if ($this->windowQualifiesRatio($w, $l, $threshold)) {
                $pct = $w >= $l
                    ? ($total > 0 ? $w / $total : 0.0)
                    : ($total > 0 ? $l / $total : 0.0);
                if ($pct > $bestPct) {
                    $bestPct = $pct;
                    $best = ['w' => $w, 'l' => $l];
                }
            } elseif ($best !== null) {
                break;
            }
        }

        return $best;
    }

    public function windowQualifiesRatio(int $w, int $l, float $threshold): bool
    {
        $total = $w + $l;
        if ($total < (int) config('mlb_matrix.min_games_core', 5)) {
            return false;
        }
        if ($l === 0 && $w >= 5) {
            return true;
        }
        if ($w === 0 && $l >= 5) {
            return true;
        }
        $ratio = $l > 0 ? $w / $l : ($w > 0 ? 99.0 : 0.0);

        return $ratio >= $threshold || ($w > 0 && $l > 0 && ($w / $l) <= (1 / $threshold));
    }

    /**
     * Legacy v1.3 entry — delegates to MRT waterfall (no core mixing).
     *
     * @param  list<string>  $sequenceNewestFirst
     * @return array{display: string, left: string, right: string, step: int}
     */
    public function resolveCategoryWaterfall(
        int $coreW,
        int $coreL,
        array $sequenceNewestFirst = [],
        int $windowW = 0,
        int $windowL = 0,
        int $streakW = 0,
        int $streakL = 0,
        ?string $streakDirection = null
    ): array {
        $panel = $this->resolveMrtWaterfall(
            $sequenceNewestFirst,
            $windowW,
            $windowL,
            $streakW,
            $streakL,
            $streakDirection
        );
        unset($panel['qualifies']);

        return $panel;
    }

    /**
     * v1.4 — split Core YTD label + MRT waterfall panel per category.
     *
     * @return array{
     *   core_display: string,
     *   display: string,
     *   left: string,
     *   right: string,
     *   step: int,
     *   qualifies: bool
     * }
     */
    public function buildCategoryPanel(
        int $coreW,
        int $coreL,
        ?MlbMrt $mrtRow,
        string $suffix = ''
    ): array {
        $sequence = $this->parseSequence($mrtRow);
        $windowW = (int) ($mrtRow?->wins ?? 0);
        $windowL = (int) ($mrtRow?->losses ?? 0);
        $streakW = (int) ($mrtRow?->streak_w ?? 0);
        $streakL = (int) ($mrtRow?->streak_l ?? 0);
        $streakDirection = $mrtRow?->streak_direction;

        $mrtPanel = $this->resolveMrtWaterfall(
            $sequence,
            $windowW,
            $windowL,
            $streakW,
            $streakL,
            $streakDirection
        );

        return [
            'core_display' => $this->resolveCoreDisplay($coreW, $coreL, $suffix),
            'display'      => $mrtPanel['display'],
            'left'         => $mrtPanel['left'],
            'right'        => $mrtPanel['right'],
            'step'         => $mrtPanel['step'],
            'qualifies'    => $mrtPanel['qualifies'],
        ];
    }

    /**
     * @return list<string>
     */
    public function parseSequence(?MlbMrt $mrt): array
    {
        if (! $mrt) {
            return [];
        }
        $seq = $mrt->sequence;
        if (! is_array($seq)) {
            return [];
        }

        return array_values(array_filter($seq, fn ($c) => $c === 'W' || $c === 'L'));
    }

    /**
     * @param  list<string>  $sequenceNewestFirst
     */
    public function continuousStreakFromSequence(array $sequenceNewestFirst): string
    {
        if ($sequenceNewestFirst === []) {
            return '0-0';
        }
        $head = $sequenceNewestFirst[0];
        if ($head !== 'W' && $head !== 'L') {
            return '0-0';
        }
        $count = 0;
        foreach ($sequenceNewestFirst as $ch) {
            if ($ch !== $head) {
                break;
            }
            $count++;
        }

        return $head === 'W' ? $count . '-0' : '0-' . $count;
    }

    /**
     * Matrix v1.3 §5 — per-category MRT display string (board label in MRT view).
     */
    public function resolveCategoryDisplay(
        int $w,
        int $l,
        int $streakW = 0,
        int $streakL = 0,
        ?string $streakDirection = null,
        ?int $mrtW = null,
        ?int $mrtL = null,
        array $sequence = []
    ): string {
        return $this->resolveMrtWaterfall(
            $sequence,
            $mrtW ?? 0,
            $mrtL ?? 0,
            $streakW,
            $streakL,
            $streakDirection
        )['display'];
    }

    public function formatRecordLabel(
        int $w,
        int $l,
        string $suffix = '',
        int $streakW = 0,
        int $streakL = 0,
        ?string $streakDirection = null,
        ?int $mrtW = null,
        ?int $mrtL = null,
        array $sequence = []
    ): string {
        $display = $this->resolveCategoryDisplay($w, $l, $streakW, $streakL, $streakDirection, $mrtW, $mrtL, $sequence);
        if ($suffix === '') {
            return $display;
        }

        return str_contains($display, $suffix) ? $display : $display . ' ' . $suffix;
    }

    /**
     * MRT Goal Room qualifies on peak window W-L (step 2 only).
     */
    public function mrtPanelQualifies(array $panel): bool
    {
        if (($panel['step'] ?? 0) !== self::STEP_GOAL_ROOM) {
            return false;
        }
        $parts = explode('-', preg_replace('/\s+.*/', '', (string) ($panel['display'] ?? '0-0')));
        $w = (int) ($parts[0] ?? 0);
        $l = (int) ($parts[1] ?? 0);

        return $this->windowQualifiesRatio($w, $l, (float) config('mlb_matrix.ratio_threshold', 2.5));
    }

    /**
     * @return array{positive: bool, negative: bool}
     */
    public function mrtPanelPolarity(array $panel): array
    {
        $parts = explode('-', preg_replace('/\s+.*/', '', (string) ($panel['display'] ?? '0-0')));
        $w = (int) ($parts[0] ?? 0);
        $l = (int) ($parts[1] ?? 0);
        $threshold = (float) config('mlb_matrix.ratio_threshold', 2.5);
        $ratio = $l > 0 ? $w / $l : ($w > 0 ? 99.0 : 1.0);

        return [
            'positive' => $ratio >= $threshold,
            'negative' => $l > 0 && $ratio <= (1 / $threshold),
        ];
    }

    public function mrtStreakQualifiesPositive(string $wl): bool
    {
        $parts = explode('-', preg_replace('/\s+.*/', '', $wl));
        $w = (int) ($parts[0] ?? 0);
        $l = (int) ($parts[1] ?? 0);
        if ($w >= 5 && $l === 0) {
            return true;
        }

        return $w >= 5 && $l >= 1 && ($w - $l) >= 4;
    }

    public function mrtStreakQualifiesNegative(string $wl): bool
    {
        $parts = explode('-', preg_replace('/\s+.*/', '', $wl));
        $w = (int) ($parts[0] ?? 0);
        $l = (int) ($parts[1] ?? 0);
        if ($l >= 5 && $w === 0) {
            return true;
        }

        return $l >= 5 && $w >= 1 && ($l - $w) >= 4;
    }
}
