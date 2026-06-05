<?php

namespace Tests\Unit;

use App\Models\MlbMrt;
use App\Services\Mlb2026\MlbMrtWaterfallService;
use Tests\TestCase;

class MlbMrtWaterfallServiceTest extends TestCase
{
    public function test_peak_ratio_prefers_higher_win_pct_before_threshold_breaks(): void
    {
        $svc = new MlbMrtWaterfallService();
        $seq = ['W', 'W', 'W', 'W', 'L', 'L', 'L'];
        $peak = $svc->huntPeakRatioWindow($seq, 2.5, 5);
        $this->assertNotNull($peak);
        $this->assertSame(4, $peak['w']);
        $this->assertSame(1, $peak['l']);
    }

    public function test_resolve_core_display_returns_ytd_only(): void
    {
        $svc = new MlbMrtWaterfallService();
        $this->assertSame('6-3', $svc->resolveCoreDisplay(6, 3));
        $this->assertSame('6-3 Aw G3', $svc->resolveCoreDisplay(6, 3, 'Aw G3'));
    }

    public function test_knock_window_first_l_wwwww_is_four_one(): void
    {
        $svc = new MlbMrtWaterfallService();
        $seq = ['L', 'W', 'W', 'W', 'W'];
        $flat = $svc->lastFiveFlatRecord($seq);
        $this->assertSame(4, $flat['w']);
        $this->assertSame(1, $flat['l']);
        $this->assertSame('4-1', $svc->resolveKnockDisplay($seq));
        $panel = $svc->resolveMrtWaterfall($seq, 4, 1, 1, 0, 'W');
        $this->assertSame('4-1', $panel['display']);
        $this->assertNotSame('0-1', $panel['display'], 'Must use window-first 4-1, not solo 0-1 from oldest L');
    }

    public function test_mrt_goal_room_qualifies_knock_string_solo_do_not(): void
    {
        $svc = new MlbMrtWaterfallService();
        $goalSeq = ['W', 'W', 'W', 'W', 'W', 'L', 'L'];
        $goal = $svc->resolveMrtWaterfall($goalSeq, 5, 2, 1, 0, 'W');
        $this->assertSame(MlbMrtWaterfallService::STEP_GOAL_ROOM, $goal['step']);
        $this->assertTrue($goal['qualifies']);

        $knockOnly = $svc->resolveKnockDisplay(['W', 'W', 'W', 'W']);
        $this->assertSame('4-0', $knockOnly);
        $noGoal = $svc->resolveMrtWaterfall(['W', 'W', 'W', 'W'], 4, 0);
        $this->assertSame(MlbMrtWaterfallService::STEP_KNOCK, $noGoal['step']);
        $this->assertFalse($noGoal['qualifies']);

        $string = $svc->resolveMrtWaterfall([], 0, 0, 3, 0, 'W');
        $this->assertSame('3-0', $string['display']);
        $this->assertFalse($string['qualifies']);
    }

    public function test_cubs_series_site_core_vs_mrt_pipe(): void
    {
        $svc = new MlbMrtWaterfallService();
        $mrt = new MlbMrt([
            'wins' => 6,
            'losses' => 2,
            'streak_w' => 2,
            'streak_l' => 0,
            'streak_direction' => 'W',
            'sequence' => ['W', 'W', 'L', 'W', 'W', 'W', 'W', 'L'],
        ]);
        $dual = $svc->formatSeriesMrtDual(6, 3, $mrt);
        $this->assertStringStartsWith('6-3 | ', $dual);
        $parts = explode('|', $dual);
        $this->assertCount(2, $parts);
        $mrtSide = trim($parts[1]);
        $this->assertTrue($svc->mrtPanelQualifies([
            'step' => MlbMrtWaterfallService::STEP_GOAL_ROOM,
            'display' => $mrtSide,
        ]));
    }

    public function test_twins_series_site_qualifies_in_goal_room(): void
    {
        $svc = new MlbMrtWaterfallService();
        $this->assertSame('8-2', $svc->resolveCoreDisplay(8, 2));
        $this->assertTrue($svc->windowQualifiesRatio(8, 2, 2.5));
        $panel = [
            'step' => MlbMrtWaterfallService::STEP_GOAL_ROOM,
            'display' => '8-2',
        ];
        $this->assertTrue($svc->mrtPanelQualifies($panel));
        $polarity = $svc->mrtPanelPolarity($panel);
        $this->assertTrue($polarity['positive']);
    }

    public function test_mrt_dual_right_uses_continuous_streak_not_window_mirror(): void
    {
        $svc = new MlbMrtWaterfallService();
        $mrt = new MlbMrt([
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

    public function test_series_mrt_pipe_never_mirrors_zero_zero_streak(): void
    {
        $svc = new MlbMrtWaterfallService();
        $mrt = new MlbMrt([
            'wins' => 0,
            'losses' => 0,
            'streak_w' => 0,
            'streak_l' => 0,
            'streak_direction' => null,
            'sequence' => [],
        ]);
        $dual = $svc->formatSeriesMrtDual(6, 3, $mrt);
        $this->assertSame('6-3 | 0-0', $dual);
        $this->assertStringNotContainsString('6-3 | 6-3', $dual);
    }

    public function test_build_category_panel_splits_core_and_mrt(): void
    {
        $svc = new MlbMrtWaterfallService();
        $mrt = new MlbMrt([
            'wins' => 1,
            'losses' => 4,
            'streak_w' => 0,
            'streak_l' => 1,
            'streak_direction' => 'L',
            'sequence' => ['L', 'W', 'L', 'L', 'L'],
        ]);
        $panel = $svc->buildCategoryPanel(5, 8, $mrt, 'Game Three');
        $this->assertSame('5-8 Game Three', $panel['core_display']);
        $this->assertSame('1-4', $panel['display']);
        $this->assertSame(MlbMrtWaterfallService::STEP_GOAL_ROOM, $panel['step']);
        $this->assertTrue($panel['qualifies']);
    }
}
