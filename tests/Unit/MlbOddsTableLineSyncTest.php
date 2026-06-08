<?php

namespace Tests\Unit;

use App\Services\Mlb2026\MlbOddsTableLineSync;
use Tests\TestCase;

class MlbOddsTableLineSyncTest extends TestCase
{
    public function test_away_moneyline_row_uses_first_half_money_line(): void
    {
        $svc = new MlbOddsTableLineSync();
        $row = (object) [
            'to_win' => null,
            'game' => '-115',
            'first_half_money_line' => '-124',
            'money_line' => '+1.5',
            'money_line_head' => 'run',
        ];
        $this->assertSame(-124, $svc->pickMlbMoneylineInt($row));
    }

    public function test_home_total_row_uses_first_half_money_line_not_total(): void
    {
        $svc = new MlbOddsTableLineSync();
        $row = (object) [
            'to_win' => null,
            'game' => '7.5',
            'first_half_money_line' => '-184',
            'money_line' => '+1.5',
            'money_line_head' => 'run',
        ];
        $this->assertTrue($svc->isMlbTotalRow($row));
        $this->assertSame(-184, $svc->pickMlbMoneylineInt($row));
    }

    public function test_favorite_on_game_field_when_not_total(): void
    {
        $svc = new MlbOddsTableLineSync();
        $row = (object) [
            'to_win' => null,
            'game' => '-149',
            'first_half_money_line' => null,
            'money_line' => null,
            'money_line_head' => '',
        ];
        $this->assertSame(-149, $svc->pickMlbMoneylineInt($row));
    }

    public function test_total_field_heuristic(): void
    {
        $svc = new MlbOddsTableLineSync();
        $this->assertTrue($svc->looksLikeTotalField('8'));
        $this->assertTrue($svc->looksLikeTotalField('7.5'));
        $this->assertFalse($svc->looksLikeTotalField('-124'));
        $this->assertTrue($svc->looksLikeMoneylineField('-124'));
        $this->assertTrue($svc->looksLikeMoneylineField('+140'));
    }

    public function test_game_date_offsets_prefer_exact_day_first(): void
    {
        $svc = new MlbOddsTableLineSync();
        $this->assertSame([0, 1, -1, 2], $svc->gameDateOffsetDays());
    }
}
