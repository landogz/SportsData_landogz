<?php

namespace Tests\Unit\Tokens;

use App\Services\Tokens\TokenSpendPlanner;
use App\Support\Tokens\TokenColour;
use Tests\TestCase;

/**
 * The spend planner, checked against Marc's own worked examples.
 *
 * Examples 1, 2, 3, 7 and 8 in docs/picks/tokens-rules.md each state the
 * balances, the card amount, the "real dollars" and the "playbucks". Those
 * four numbers are the whole contract of this class, so they are asserted
 * directly rather than restated in test-shaped language — if a future change
 * breaks one, the failure names the example it broke.
 */
class TokenSpendPlannerTest extends TestCase
{
    private TokenSpendPlanner $planner;

    protected function setUp(): void
    {
        parent::setUp();
        $this->planner = new TokenSpendPlanner();
    }

    /** @param array<int,int> $dollars */
    private function picks(array $dollars): array
    {
        $lines = [];
        foreach ($dollars as $i => $d) {
            // Every pick takes blue: "used only for GPICKS" includes all of them.
            $lines[] = ['ref' => 'P'.($i + 1), 'amount_cents' => $d * 100, 'blue_eligible' => true];
        }

        return $lines;
    }

    private function wallet(int $green, int $yellow, int $blue): array
    {
        return [
            TokenColour::GREEN => $green,
            TokenColour::YELLOW => $yellow,
            TokenColour::BLUE => $blue,
        ];
    }

    public function test_example_1_four_picks_against_28_green_10_yellow_4_blue(): void
    {
        $plan = $this->planner->plan($this->wallet(28, 10, 4), $this->picks([25, 50, 15, 20]));

        $this->assertSame(11000, $plan->totalCents(), 'grand total tallies $110');
        $this->assertSame(6800, $plan->cardCents(), 'the required credit card amount is $68');
        $this->assertSame(9600, $plan->realMoneyCents(), '$96 real dollars were used');
        $this->assertSame(14, $plan->playbucks(), '14 playbucks tokens were used');
        $this->assertSame(28, $plan->tokens(TokenColour::GREEN));
        $this->assertSame(10, $plan->tokens(TokenColour::YELLOW));
        $this->assertSame(4, $plan->tokens(TokenColour::BLUE));
    }

    public function test_example_3_nine_picks_against_59_green_18_yellow_25_blue(): void
    {
        $plan = $this->planner->plan(
            $this->wallet(59, 18, 25),
            $this->picks([15, 45, 25, 40, 35, 20, 60, 5, 25])
        );

        $this->assertSame(27000, $plan->totalCents(), 'grand total tallies $270');
        $this->assertSame(16800, $plan->cardCents(), 'the required credit card amount is $168');
        $this->assertSame(22700, $plan->realMoneyCents(), '$227 real dollars were used');
        $this->assertSame(43, $plan->playbucks(), '43 playbucks tokens were used');
    }

    public function test_example_7_a_wallet_deep_enough_that_no_card_is_needed(): void
    {
        $plan = $this->planner->plan(
            $this->wallet(11, 19, 260),
            $this->picks([15, 45, 25, 40, 35, 20, 60, 5, 25])
        );

        $this->assertFalse($plan->needsCard(), 'member will NOT be required to use his credit card');
        $this->assertSame(0, $plan->cardCents());
        $this->assertSame(1100, $plan->realMoneyCents(), '$11 real dollars were used');
        $this->assertSame(259, $plan->playbucks(), '259 playbucks tokens were used');

        // Blue covers the rest, but only the part that was needed.
        $this->assertSame(240, $plan->tokens(TokenColour::BLUE), 'of 260 blue, 240 spent');
    }

    public function test_example_8_a_one_dollar_shortfall_goes_to_the_card(): void
    {
        $plan = $this->planner->plan($this->wallet(52, 0, 7), $this->picks([15, 45]));

        $this->assertSame(6000, $plan->totalCents());
        $this->assertSame(100, $plan->cardCents(), 'the required credit card amount is $1');
        $this->assertSame(5300, $plan->realMoneyCents(), '$53 real dollars were used');
        $this->assertSame(7, $plan->playbucks(), '7 playbucks tokens were used');
    }

    public function test_the_spend_order_is_green_then_yellow_then_blue(): void
    {
        // $10 against a wallet with plenty of each: green alone should cover it.
        $plan = $this->planner->plan($this->wallet(50, 50, 50), $this->picks([10]));

        $this->assertSame(10, $plan->tokens(TokenColour::GREEN));
        $this->assertSame(0, $plan->tokens(TokenColour::YELLOW));
        $this->assertSame(0, $plan->tokens(TokenColour::BLUE));
    }

    public function test_yellow_is_reached_only_once_green_runs_out(): void
    {
        $plan = $this->planner->plan($this->wallet(3, 50, 50), $this->picks([10]));

        $this->assertSame(3, $plan->tokens(TokenColour::GREEN));
        $this->assertSame(7, $plan->tokens(TokenColour::YELLOW));
        $this->assertSame(0, $plan->tokens(TokenColour::BLUE));
    }

    public function test_blue_cannot_pay_for_a_line_it_is_not_allowed_to_buy(): void
    {
        // A store item outside category 3 / PKG.
        $lines = [['ref' => 'S1', 'amount_cents' => 2000, 'blue_eligible' => false]];

        $plan = $this->planner->plan($this->wallet(0, 0, 50), $lines);

        $this->assertSame(0, $plan->tokens(TokenColour::BLUE), 'blue may not buy this');
        $this->assertSame(2000, $plan->cardCents(), 'so the whole line falls to the card');
    }

    public function test_a_line_blue_cannot_buy_is_paid_before_one_it_can(): void
    {
        // Green is just enough for the restricted line. Paying the pick first
        // would strand the blue and push the store item onto the card.
        $lines = [
            ['ref' => 'PICK', 'amount_cents' => 2000, 'blue_eligible' => true],
            ['ref' => 'STORE', 'amount_cents' => 2000, 'blue_eligible' => false],
        ];

        $plan = $this->planner->plan($this->wallet(20, 0, 20), $lines);

        $this->assertSame(0, $plan->cardCents(), 'the wallet covers both');
        $this->assertSame(20, $plan->tokens(TokenColour::GREEN));
        $this->assertSame(20, $plan->tokens(TokenColour::BLUE));
    }

    public function test_tokens_are_whole_so_the_odd_cents_go_to_the_card(): void
    {
        $lines = [['ref' => 'P1', 'amount_cents' => 1250, 'blue_eligible' => true]];

        $plan = $this->planner->plan($this->wallet(50, 0, 0), $lines);

        $this->assertSame(12, $plan->tokens(TokenColour::GREEN), '12 whole tokens');
        $this->assertSame(50, $plan->cardCents(), 'the 50c remainder is not worth a token');
    }

    public function test_an_empty_wallet_plans_the_whole_cart_onto_the_card(): void
    {
        $plan = $this->planner->plan($this->wallet(0, 0, 0), $this->picks([25, 50]));

        $this->assertSame(0, $plan->totalTokens());
        $this->assertSame(7500, $plan->cardCents());
        $this->assertSame(7500, $plan->realMoneyCents(), 'all of it is real money');
    }

    public function test_planning_never_spends_more_than_the_member_has(): void
    {
        $plan = $this->planner->plan($this->wallet(5, 5, 5), $this->picks([1000]));

        $this->assertSame(5, $plan->tokens(TokenColour::GREEN));
        $this->assertSame(5, $plan->tokens(TokenColour::YELLOW));
        $this->assertSame(5, $plan->tokens(TokenColour::BLUE));
        $this->assertSame(100000 - 1500, $plan->cardCents());
    }

    public function test_a_negative_balance_is_treated_as_empty_not_as_credit(): void
    {
        $plan = $this->planner->plan($this->wallet(-10, 0, 0), $this->picks([25]));

        $this->assertSame(0, $plan->tokens(TokenColour::GREEN));
        $this->assertSame(2500, $plan->cardCents());
    }

    public function test_tokens_only_reports_a_shortfall_rather_than_reaching_for_a_card(): void
    {
        // Marc's example 6: short by $1, and what to do is still an open question.
        $plan = $this->planner->planTokensOnly($this->wallet(52, 0, 7), $this->picks([15, 45]));

        $this->assertFalse($plan->isSatisfiable());
        $this->assertNotEmpty($plan->shortfalls());
        $this->assertStringContainsString('$1.00', $plan->shortfalls()[0]);
    }

    public function test_tokens_only_is_satisfiable_when_the_wallet_covers_everything(): void
    {
        $plan = $this->planner->planTokensOnly($this->wallet(100, 0, 0), $this->picks([15, 45]));

        $this->assertTrue($plan->isSatisfiable());
        $this->assertSame([], $plan->shortfalls());
        $this->assertSame(60, $plan->tokens(TokenColour::GREEN));
    }

    public function test_the_plan_leaves_the_balances_it_was_given_untouched(): void
    {
        $wallet = $this->wallet(28, 10, 4);
        $this->planner->plan($wallet, $this->picks([25, 50, 15, 20]));

        $this->assertSame(28, $wallet[TokenColour::GREEN], 'planning is not spending');
        $this->assertSame(10, $wallet[TokenColour::YELLOW]);
        $this->assertSame(4, $wallet[TokenColour::BLUE]);
    }

    // ---- the member's chosen mix ----------------------------------------

    public function test_a_cap_holds_a_colour_back_and_the_card_covers_it(): void
    {
        $plan = (new TokenSpendPlanner())->plan(
            [TokenColour::GREEN => 100, TokenColour::YELLOW => 0, TokenColour::BLUE => 0],
            [['ref' => 'a', 'amount_cents' => 5000, 'blue_eligible' => true]],
            [TokenColour::GREEN => 20]
        );

        // Asked to spend at most 20 green on a $50 cart: 20 tokens, $30 card.
        $this->assertSame(20, $plan->tokens(TokenColour::GREEN));
        $this->assertSame(3000, $plan->cardCents());
    }

    public function test_capping_green_to_zero_spends_yellow_instead(): void
    {
        $plan = (new TokenSpendPlanner())->plan(
            [TokenColour::GREEN => 100, TokenColour::YELLOW => 40, TokenColour::BLUE => 0],
            [['ref' => 'a', 'amount_cents' => 3000, 'blue_eligible' => true]],
            [TokenColour::GREEN => 0]
        );

        // This is the case worth being deliberate about: no green spent means
        // no real money on the sale, which changes what the cappers earn.
        $this->assertSame(0, $plan->tokens(TokenColour::GREEN));
        $this->assertSame(30, $plan->tokens(TokenColour::YELLOW));
        $this->assertSame(0, $plan->cardCents());
        $this->assertSame(0, $plan->realMoneyCents());
    }

    public function test_a_cap_cannot_spend_tokens_the_member_does_not_have(): void
    {
        $plan = (new TokenSpendPlanner())->plan(
            [TokenColour::GREEN => 5, TokenColour::YELLOW => 0, TokenColour::BLUE => 0],
            [['ref' => 'a', 'amount_cents' => 5000, 'blue_eligible' => true]],
            [TokenColour::GREEN => 900]
        );

        $this->assertSame(5, $plan->tokens(TokenColour::GREEN));
        $this->assertSame(4500, $plan->cardCents());
    }

    public function test_a_negative_cap_is_read_as_none(): void
    {
        $plan = (new TokenSpendPlanner())->plan(
            [TokenColour::GREEN => 50, TokenColour::YELLOW => 0, TokenColour::BLUE => 0],
            [['ref' => 'a', 'amount_cents' => 2000, 'blue_eligible' => true]],
            [TokenColour::GREEN => -10]
        );

        $this->assertSame(0, $plan->tokens(TokenColour::GREEN));
        $this->assertSame(2000, $plan->cardCents());
    }

    public function test_an_uncapped_colour_is_not_treated_as_zero(): void
    {
        $plan = (new TokenSpendPlanner())->plan(
            [TokenColour::GREEN => 10, TokenColour::YELLOW => 40, TokenColour::BLUE => 0],
            [['ref' => 'a', 'amount_cents' => 3000, 'blue_eligible' => true]],
            // Only green is pinned; yellow said nothing, so it stays available.
            [TokenColour::GREEN => 10]
        );

        $this->assertSame(10, $plan->tokens(TokenColour::GREEN));
        $this->assertSame(20, $plan->tokens(TokenColour::YELLOW));
        $this->assertSame(0, $plan->cardCents());
    }

    public function test_no_caps_is_the_plain_green_yellow_blue_order(): void
    {
        $planner = new TokenSpendPlanner();
        $balances = [TokenColour::GREEN => 10, TokenColour::YELLOW => 10, TokenColour::BLUE => 10];
        $lines = [['ref' => 'a', 'amount_cents' => 2500, 'blue_eligible' => true]];

        $this->assertEquals(
            $planner->plan($balances, $lines)->toArray(),
            $planner->plan($balances, $lines, [])->toArray()
        );
    }

    public function test_a_cap_cannot_lift_the_blue_restriction(): void
    {
        $plan = (new TokenSpendPlanner())->plan(
            [TokenColour::GREEN => 0, TokenColour::YELLOW => 0, TokenColour::BLUE => 100],
            [['ref' => 'a', 'amount_cents' => 4000, 'blue_eligible' => false]],
            [TokenColour::BLUE => 100]
        );

        // Blue still may not buy a line it is not allowed to buy.
        $this->assertSame(0, $plan->tokens(TokenColour::BLUE));
        $this->assertSame(4000, $plan->cardCents());
    }
}
