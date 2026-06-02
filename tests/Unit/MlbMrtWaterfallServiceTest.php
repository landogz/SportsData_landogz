<?php

namespace Tests\Unit;

use App\Services\Mlb2026\MlbMrtWaterfallService;
use Tests\TestCase;

class MlbMrtWaterfallServiceTest extends TestCase
{
    public function test_peak_ratio_prefers_higher_win_pct_before_threshold_breaks(): void
    {
        $svc = new MlbMrtWaterfallService();
        // Newest first: W W W W L → 4-1 (80%), then L → 5-2 (71%), then L → 5-3 fails
        $seq = ['W', 'W', 'W', 'W', 'L', 'L', 'L'];
        $peak = $svc->huntPeakRatioWindow($seq, 2.5, 5);
        $this->assertNotNull($peak);
        $this->assertSame(4, $peak['w']);
        $this->assertSame(1, $peak['l']);
    }

    public function test_core_first_step_returns_season_record(): void
    {
        $svc = new MlbMrtWaterfallService();
        $panel = $svc->resolveCategoryWaterfall(12, 3, [], 5, 2, 3, 0, 'W');
        $this->assertSame(1, $panel['step']);
        $this->assertSame('12-3', $panel['display']);
    }

    public function test_mrt_dual_right_uses_continuous_streak_not_window_mirror(): void
    {
        $svc = new MlbMrtWaterfallService();
        $mrt = new \App\Models\MlbMrt([
            'wins' => 0,
            'losses' => 10,
            'streak_w' => 0,
            'streak_l' => 10,
            'streak_direction' => 'L',
            'sequence' => ['L', 'L', 'L', 'L', 'W', 'L', 'L', 'L', 'L', 'L'],
        ]);
        $dual = $svc->formatMrtDualFromModel($mrt);
        $this->assertSame('0-10 | 0-4', $dual);
    }
}
