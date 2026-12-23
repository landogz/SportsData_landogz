<?php

namespace Tests\Feature\Tokens;

use App\Models\Picks\PicksOrder;
use App\Services\Tokens\OrderFundingService;
use App\Services\Tokens\TokenSpendPlanner;
use App\Support\Tokens\TokenColour;
use Illuminate\Support\Facades\Artisan;
use RuntimeException;
use Tests\Feature\Picks\PicksDatabaseTestCase;

/**
 * Recording what each order was paid with, and what that leaves for the capper.
 *
 * The rule under test throughout: cash and green earn the capper a cut,
 * yellow and blue do not.
 */
class OrderFundingServiceTest extends PicksDatabaseTestCase
{
    private OrderFundingService $funding;

    private TokenSpendPlanner $planner;

    protected function setUp(): void
    {
        parent::setUp();
        $this->funding = new OrderFundingService();
        $this->planner = new TokenSpendPlanner();
    }

    private function order(string $pickId, int $dollars, ?string $capper = 'biglou'): PicksOrder
    {
        return PicksOrder::create([
            'order_ref' => 'O-'.$pickId,
            'cart_ref' => 'CART-1',
            'member_ref' => 'M-1',
            'pick_id' => $pickId,
            'ecapper_id' => $capper,
            'purchase_type' => 'PREPAID',
            'amount_cents' => $dollars * 100,
            'currency' => 'USD',
            'status' => PicksOrder::STATUS_CAPTURED,
            'gateway' => 'authorizenet',
        ]);
    }

    private function lines(array $pickIdToDollars): array
    {
        $out = [];
        foreach ($pickIdToDollars as $pickId => $dollars) {
            $out[] = ['ref' => (string) $pickId, 'amount_cents' => $dollars * 100, 'blue_eligible' => true];
        }

        return $out;
    }

    public function test_a_cash_sale_records_every_cent_as_money(): void
    {
        $order = $this->order('P1', 25);

        $this->funding->recordCashOnly([$order]);

        $this->assertSame(2500, (int) $order->fresh()->cash_cents);
        $this->assertSame(0, $order->fresh()->playbucks());
        $this->assertSame(2500, $order->fresh()->capperBasisCents(), 'the capper earns on all of it');
    }

    public function test_a_plan_is_written_onto_the_orders_it_paid_for(): void
    {
        $orders = [$this->order('P1', 25), $this->order('P2', 50)];
        $plan = $this->planner->plan(
            [TokenColour::GREEN => 30, TokenColour::YELLOW => 0, TokenColour::BLUE => 0],
            $this->lines(['P1' => 25, 'P2' => 50])
        );

        $this->funding->recordPlan($orders, $plan);

        // Green covers P1 entirely, then 5 of P2; the rest falls to the card.
        $this->assertSame(25, (int) $orders[0]->fresh()->tokens_green);
        $this->assertSame(0, (int) $orders[0]->fresh()->cash_cents);
        $this->assertSame(5, (int) $orders[1]->fresh()->tokens_green);
        $this->assertSame(4500, (int) $orders[1]->fresh()->cash_cents);
    }

    public function test_green_and_cash_both_earn_the_capper_a_cut(): void
    {
        $order = $this->order('P1', 50);
        $plan = $this->planner->plan(
            [TokenColour::GREEN => 20, TokenColour::YELLOW => 0, TokenColour::BLUE => 0],
            $this->lines(['P1' => 50])
        );

        $this->funding->recordPlan([$order], $plan);

        $fresh = $order->fresh();
        $this->assertSame(20, (int) $fresh->tokens_green);
        $this->assertSame(3000, (int) $fresh->cash_cents);
        $this->assertSame(5000, $fresh->capperBasisCents(), '$20 green + $30 cash');
    }

    public function test_yellow_earns_the_capper_nothing(): void
    {
        $order = $this->order('P1', 50);
        $plan = $this->planner->plan(
            [TokenColour::GREEN => 0, TokenColour::YELLOW => 50, TokenColour::BLUE => 0],
            $this->lines(['P1' => 50])
        );

        $this->funding->recordPlan([$order], $plan);

        $fresh = $order->fresh();
        $this->assertSame(50, (int) $fresh->tokens_yellow);
        $this->assertSame(0, $fresh->capperBasisCents(), 'playbucks brought no money in');
    }

    public function test_blue_earns_the_capper_nothing(): void
    {
        $order = $this->order('P1', 50);
        $plan = $this->planner->plan(
            [TokenColour::GREEN => 0, TokenColour::YELLOW => 0, TokenColour::BLUE => 50],
            $this->lines(['P1' => 50])
        );

        $this->funding->recordPlan([$order], $plan);

        $this->assertSame(0, $order->fresh()->capperBasisCents());
    }

    public function test_a_mixed_line_earns_only_on_its_cash_and_green(): void
    {
        $order = $this->order('P1', 100);
        $plan = $this->planner->plan(
            [TokenColour::GREEN => 10, TokenColour::YELLOW => 20, TokenColour::BLUE => 30],
            $this->lines(['P1' => 100])
        );

        $this->funding->recordPlan([$order], $plan);

        $fresh = $order->fresh();
        $this->assertSame(10, (int) $fresh->tokens_green);
        $this->assertSame(50, $fresh->playbucks(), 'yellow 20 + blue 30');
        $this->assertSame(4000, (int) $fresh->cash_cents);
        $this->assertSame(5000, $fresh->capperBasisCents(), '$40 cash + $10 green, not the $100 charged');
        $this->assertSame(10000, $fresh->fundingTotalCents(), 'but the whole $100 is accounted for');
    }

    public function test_funding_that_does_not_add_up_is_refused(): void
    {
        $order = $this->order('P1', 25);
        // A plan for a different price than the order was charged.
        $plan = $this->planner->plan(
            [TokenColour::GREEN => 99, TokenColour::YELLOW => 0, TokenColour::BLUE => 0],
            $this->lines(['P1' => 50])
        );

        $this->expectException(RuntimeException::class);
        $this->funding->recordPlan([$order], $plan);
    }

    public function test_a_refused_recording_writes_nothing(): void
    {
        $order = $this->order('P1', 25);
        $plan = $this->planner->plan(
            [TokenColour::GREEN => 99, TokenColour::YELLOW => 0, TokenColour::BLUE => 0],
            $this->lines(['P1' => 50])
        );

        try {
            $this->funding->recordPlan([$order], $plan);
        } catch (RuntimeException $e) {
            // expected
        }

        $this->assertSame(0, (int) $order->fresh()->cash_cents);
        $this->assertSame(0, (int) $order->fresh()->tokens_green);
    }

    public function test_an_order_with_no_line_in_the_plan_is_an_error(): void
    {
        $orders = [$this->order('P1', 25), $this->order('P2', 50)];
        $plan = $this->planner->plan(
            [TokenColour::GREEN => 100, TokenColour::YELLOW => 0, TokenColour::BLUE => 0],
            $this->lines(['P1' => 25])
        );

        $this->expectException(RuntimeException::class);
        $this->funding->recordPlan($orders, $plan);
    }

    public function test_a_plan_line_with_no_order_is_an_error(): void
    {
        $plan = $this->planner->plan(
            [TokenColour::GREEN => 100, TokenColour::YELLOW => 0, TokenColour::BLUE => 0],
            $this->lines(['P1' => 25, 'P2' => 50])
        );

        $this->expectException(RuntimeException::class);
        $this->funding->recordPlan([$this->order('P1', 25)], $plan);
    }

    public function test_the_basis_is_summed_per_capper(): void
    {
        $this->funding->recordCashOnly([
            $this->order('P1', 25, 'biglou'),
            $this->order('P2', 50, 'biglou'),
            $this->order('P3', 40, 'cdsports'),
        ]);

        $basis = $this->funding->basisByCapper();

        $this->assertSame(7500, $basis['biglou']);
        $this->assertSame(4000, $basis['cdsports']);
    }

    public function test_the_basis_leaves_out_what_tokens_paid_for(): void
    {
        $cash = $this->order('P1', 50, 'biglou');
        $this->funding->recordCashOnly([$cash]);

        $tokens = $this->order('P2', 50, 'biglou');
        $plan = $this->planner->plan(
            [TokenColour::GREEN => 0, TokenColour::YELLOW => 50, TokenColour::BLUE => 0],
            $this->lines(['P2' => 50])
        );
        $this->funding->recordPlan([$tokens], $plan);

        $this->assertSame(5000, $this->funding->basisByCapper()['biglou'], 'only the cash sale counts');
    }

    public function test_an_order_with_no_capper_is_shown_not_dropped(): void
    {
        $this->funding->recordCashOnly([$this->order('P1', 25, null)]);

        $basis = $this->funding->basisByCapper();

        $this->assertArrayHasKey('', $basis, 'money nobody can be paid for stays visible');
        $this->assertSame(2500, $basis['']);
    }

    public function test_the_basis_can_be_filtered_by_status(): void
    {
        $paid = $this->order('P1', 25, 'biglou');
        $failed = $this->order('P2', 50, 'biglou');
        $failed->update(['status' => PicksOrder::STATUS_FAILED]);
        $this->funding->recordCashOnly([$paid, $failed]);

        $basis = $this->funding->basisByCapper(['status' => [PicksOrder::STATUS_CAPTURED]]);

        $this->assertSame(2500, $basis['biglou'], 'a failed sale earns nobody anything');
    }

    public function test_mismatched_finds_a_row_whose_split_stopped_adding_up(): void
    {
        $order = $this->order('P1', 25);
        $this->funding->recordCashOnly([$order]);

        // The price moved after the split was recorded.
        $order->forceFill(['amount_cents' => 9900])->save();

        $this->assertCount(1, $this->funding->mismatched());
    }

    public function test_mismatched_ignores_a_row_that_never_recorded_a_split(): void
    {
        $this->order('P1', 25);

        $this->assertSame([], $this->funding->mismatched(), 'a blank row is not a wrong one');
    }
}
