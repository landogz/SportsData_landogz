<?php

namespace Tests\Unit;

use App\Services\Mlb2026\MlbQualificationRules;
use Tests\TestCase;

class MlbQualificationRulesTest extends TestCase
{
    public function test_core_five_and_oh_auto_qualifies(): void
    {
        $r = MlbQualificationRules::coreCategory(5, 0);
        $this->assertTrue($r['qualifies']);
        $this->assertTrue($r['positive']);
    }

    public function test_core_requires_ratio_at_least_two_point_five(): void
    {
        $this->assertFalse(MlbQualificationRules::coreCategory(6, 3)['qualifies']);
        $this->assertTrue(MlbQualificationRules::coreCategory(8, 3)['qualifies']);
    }

    public function test_margin_conviction_sums_category_margins(): void
    {
        $sum = MlbQualificationRules::marginConviction([
            ['w' => 8, 'l' => 3],
            ['w' => 5, 'l' => 2],
            ['w' => 4, 'l' => 4],
            ['w' => 6, 'l' => 1],
        ]);
        $this->assertSame(13, $sum);
    }

    public function test_mrt_streak_positive_patterns(): void
    {
        $this->assertTrue(MlbQualificationRules::mrtStreakPositive('5-1'));
        $this->assertTrue(MlbQualificationRules::mrtStreakPositive('8-3'));
        $this->assertFalse(MlbQualificationRules::mrtStreakPositive('4-1'));
    }

    public function test_moneyline_disqualified_at_minus_225_or_worse(): void
    {
        $this->assertTrue(MlbQualificationRules::moneylineDisqualified(-225));
        $this->assertTrue(MlbQualificationRules::moneylineDisqualified(-300));
        $this->assertFalse(MlbQualificationRules::moneylineDisqualified(-200));
    }

    public function test_pnl_ratio_below_category(): void
    {
        $this->assertTrue(MlbQualificationRules::isPnlRatioBelowCategory(true, 'good', 3.0));
        $this->assertTrue(MlbQualificationRules::isPnlRatioBelowCategory(false, 'good', 2.0));
        $this->assertFalse(MlbQualificationRules::isPnlRatioBelowCategory(false, 'good', 3.0));
    }

    public function test_qualification_direction_misc_requires_one_good_and_one_bad(): void
    {
        $this->assertSame('good', MlbQualificationRules::qualificationDirection(2, 0));
        $this->assertSame('bad', MlbQualificationRules::qualificationDirection(0, 2));
        $this->assertSame('misc', MlbQualificationRules::qualificationDirection(1, 1));
        $this->assertSame('pure', MlbQualificationRules::qualificationDirection(2, 1));
        $this->assertSame('pure', MlbQualificationRules::qualificationDirection(1, 2));
    }
}
