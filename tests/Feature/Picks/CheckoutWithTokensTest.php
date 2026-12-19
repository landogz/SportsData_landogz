<?php

namespace Tests\Feature\Picks;

use App\Models\Picks\PicksOrder;
use App\Models\Tokens\TokenLedgerEntry;
use App\Models\User;
use App\Services\Payments\AuthorizeNetGateway;
use App\Services\Picks\CheckoutService;
use App\Services\Picks\PriceAuthority;
use App\Services\Picks\StorefrontCatalogueService;
use App\Services\Tokens\TokenLedgerService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Mockery;

/**
 * Checking out with the wallet.
 *
 * The rules being enforced, all from Tokens_rules1a:
 *
 *  - any sale containing at least one token is CAPTURED, never held
 *  - the card covers only what the wallet did not
 *  - cash and green earn the capper a cut; yellow and blue do not
 *
 * And one this code adds: tokens are spent before the card is asked for
 * anything, so a decline can be unwound without involving the gateway.
 */
class CheckoutWithTokensTest extends PicksDatabaseTestCase
{
    /** @var array<int,int> amounts the gateway was asked to charge */
    private array $charged = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->charged = [];

        // users and token_ledger_entries now come from PicksDatabaseTestCase,
        // which needs both for the close-out path. They used to be built here.

        // Token checkout is OFF by default - it never calls the card gateway,
        // so it would otherwise take real money off wallets while payments are
        // switched off (Eric, 2026-12-19). Every test in this class is about
        // what happens once it is on, so it is turned on here, explicitly.
        config(['picks.token_checkout_active' => true]);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    private function member(int $green = 0, int $yellow = 0, int $blue = 0): User
    {
        return User::query()->create([
            'name' => 'Buyer',
            'email' => 'buyer'.uniqid().'@example.test',
            'tokens_purchased' => $green,
            'tokens_bonus' => $yellow,
            'tokens_makeup' => $blue,
        ]);
    }

    private function prices(int $cents = 2500): PriceAuthority
    {
        $prices = Mockery::mock(PriceAuthority::class);
        $prices->shouldReceive('resolve')->andReturn([
            'ok' => true,
            'amount_cents' => $cents,
            'reason' => null,
            'pick' => ['line' => 'Lakers -3.5', 'ecapper_id' => 'biglou', 'sport' => 'NBA'],
        ]);
        $prices->shouldReceive('reconcile')->andReturnNull();

        return $prices;
    }

    private function gateway(bool $ok = true): AuthorizeNetGateway
    {
        $gateway = Mockery::mock(AuthorizeNetGateway::class);
        $gateway->shouldReceive('isReady')->andReturn(true);
        $gateway->shouldReceive('charge')->andReturnUsing(
            function ($dd, $dv, $amountCents, $ref, $type) use ($ok) {
                $this->charged[] = ['amount' => $amountCents, 'type' => $type];

                return [
                    'ok' => $ok,
                    'status' => $ok ? 'approved' : 'declined',
                    'transaction_id' => $ok ? 'txn-1' : null,
                    'auth_code' => $ok ? 'ABC123' : null,
                    'response_code' => $ok ? '1' : '2',
                    'message' => $ok ? 'Approved' : 'Declined.',
                    'card_last4' => '1111',
                    'card_brand' => 'Visa',
                ];
            }
        );

        return $gateway;
    }

    private function catalogue(): StorefrontCatalogueService
    {
        $catalogue = Mockery::mock(StorefrontCatalogueService::class);
        $catalogue->shouldReceive('recordPurchases')
            ->andReturn(['status' => true, 'message' => 'Purchase recorded.', 'data' => []]);

        return $catalogue;
    }

    private function service(bool $approved = true, int $cents = 2500): CheckoutService
    {
        return new CheckoutService($this->prices($cents), $this->gateway($approved), $this->catalogue());
    }

    /** @param list<array<string,mixed>> $items */
    private function checkout(CheckoutService $service, User $member, array $items, bool $useTokens = true): array
    {
        return $service->checkout(
            $items,
            'm-'.$member->id,
            $member->id,
            'COMMON.ACCEPT.INAPP.PAYMENT',
            'tok_'.uniqid(),
            'card',
            $useTokens
        );
    }

    private function item(int $pickId, string $type = 'PREPAID'): array
    {
        return ['pick_id' => $pickId, 'purchase_type' => $type, 'amount_cents' => 2500];
    }

    // -----------------------------------------------------------------
    // The wallet pays for everything
    // -----------------------------------------------------------------

    public function test_a_wallet_that_covers_the_cart_never_touches_the_gateway(): void
    {
        $member = $this->member(50);

        $result = $this->checkout($this->service(), $member, [$this->item(1)]);

        $this->assertTrue($result['ok']);
        $this->assertSame([], $this->charged, 'there is no card to charge');
    }

    public function test_a_token_only_sale_is_captured(): void
    {
        $member = $this->member(50);

        $this->checkout($this->service(), $member, [$this->item(1)]);

        $this->assertSame(PicksOrder::STATUS_CAPTURED, PicksOrder::query()->value('status'));
        $this->assertNotNull(PicksOrder::query()->value('captured_at'));
    }

    public function test_a_token_only_sale_records_no_transaction_id(): void
    {
        $member = $this->member(50);

        $this->checkout($this->service(), $member, [$this->item(1)]);

        $this->assertNull(
            PicksOrder::query()->value('gateway_transaction_id'),
            'inventing one would put a reference in the ledger their portal cannot find'
        );
        $this->assertSame('TOKENS', PicksOrder::query()->value('gateway_response_code'));
    }

    public function test_the_tokens_actually_leave_the_wallet(): void
    {
        $member = $this->member(50);

        $this->checkout($this->service(), $member, [$this->item(1)]);

        $this->assertSame(25, (int) $member->fresh()->tokens_purchased, '$25 of $50 spent');
    }

    // -----------------------------------------------------------------
    // The card covers only the rest
    // -----------------------------------------------------------------

    public function test_the_card_is_charged_only_what_the_wallet_did_not_cover(): void
    {
        $member = $this->member(10);

        $this->checkout($this->service(), $member, [$this->item(1)]);

        $this->assertCount(1, $this->charged);
        $this->assertSame(1500, $this->charged[0]['amount'], '$25 cart less $10 of tokens');
    }

    public function test_the_cart_total_is_never_charged_when_tokens_paid_part_of_it(): void
    {
        $member = $this->member(10);

        $this->checkout($this->service(), $member, [$this->item(1)]);

        $this->assertNotSame(2500, $this->charged[0]['amount'], 'charging the total would bill twice');
    }

    public function test_a_part_paid_sale_records_both_halves_of_the_funding(): void
    {
        $member = $this->member(10);

        $this->checkout($this->service(), $member, [$this->item(1)]);

        $order = PicksOrder::query()->first();
        $this->assertSame(10, (int) $order->tokens_green);
        $this->assertSame(1500, (int) $order->cash_cents);
        $this->assertTrue($order->fundingReconciles());
        $this->assertSame(2500, $order->capperBasisCents(), 'green and cash both count');
    }

    public function test_playbucks_do_not_earn_the_capper_anything(): void
    {
        $member = $this->member(0, 25);

        $this->checkout($this->service(), $member, [$this->item(1)]);

        $order = PicksOrder::query()->first();
        $this->assertSame(25, (int) $order->tokens_yellow);
        $this->assertSame(0, $order->capperBasisCents(), 'no money came in for yellow');
        $this->assertTrue($order->fundingReconciles(), 'though the line is fully accounted for');
    }

    // -----------------------------------------------------------------
    // A token sale is captured, even when it is Pay After Win
    // -----------------------------------------------------------------

    public function test_paw_paid_with_tokens_is_captured_not_held(): void
    {
        $member = $this->member(50);

        $this->checkout($this->service(), $member, [$this->item(1, 'PAW')]);

        $this->assertSame(
            PicksOrder::STATUS_CAPTURED,
            PicksOrder::query()->value('status'),
            'any sale with a token in it is captured'
        );
    }

    public function test_paw_part_paid_with_tokens_asks_the_gateway_to_capture(): void
    {
        $member = $this->member(10);

        $this->checkout($this->service(), $member, [$this->item(1, 'PAW')]);

        $this->assertSame('PREPAID', $this->charged[0]['type'], 'a capture, not a hold');
        $this->assertSame(PicksOrder::STATUS_CAPTURED, PicksOrder::query()->value('status'));
    }

    public function test_the_order_keeps_its_real_purchase_type(): void
    {
        $member = $this->member(50);

        $this->checkout($this->service(), $member, [$this->item(1, 'PAW')]);

        $this->assertSame('PAW', PicksOrder::query()->value('purchase_type'), 'captured, but still a PAW sale');
    }

    // -----------------------------------------------------------------
    // A declined card gives the tokens back
    // -----------------------------------------------------------------

    public function test_a_declined_card_returns_every_token_spent(): void
    {
        $member = $this->member(10);

        $result = $this->checkout($this->service(false), $member, [$this->item(1)]);

        $this->assertFalse($result['ok']);
        $this->assertSame(10, (int) $member->fresh()->tokens_purchased, 'back where they started');
    }

    public function test_the_return_is_written_down_rather_than_erased(): void
    {
        $member = $this->member(10);

        $this->checkout($this->service(false), $member, [$this->item(1)]);

        $reasons = TokenLedgerEntry::query()->orderBy('id')->pluck('reason')->all();
        $this->assertSame(
            [TokenLedgerService::REASON_SPEND, TokenLedgerService::REASON_REVERSAL],
            $reasons,
            'a ledger that loses both halves cannot answer where the tokens went'
        );
    }

    public function test_a_declined_card_leaves_the_order_failed(): void
    {
        $member = $this->member(10);

        $this->checkout($this->service(false), $member, [$this->item(1)]);

        $this->assertSame(PicksOrder::STATUS_FAILED, PicksOrder::query()->value('status'));
    }

    // -----------------------------------------------------------------
    // Refusals
    // -----------------------------------------------------------------

    public function test_paying_with_tokens_requires_an_account(): void
    {
        $service = $this->service();

        $result = $service->checkout(
            [$this->item(1)],
            'm-guest',
            null,
            'COMMON.ACCEPT.INAPP.PAYMENT',
            'tok_x',
            'card',
            true
        );

        $this->assertFalse($result['ok']);
        $this->assertSame('tokens_need_an_account', $result['code']);
    }

    public function test_an_empty_wallet_does_not_quietly_fall_back_to_the_card(): void
    {
        $member = $this->member(0, 0, 0);

        $result = $this->checkout($this->service(), $member, [$this->item(1)]);

        $this->assertFalse($result['ok']);
        $this->assertSame('no_tokens', $result['code']);
        $this->assertSame([], $this->charged, 'that would be a payment they did not choose');
    }

    public function test_a_balance_that_moved_since_planning_fails_without_spending(): void
    {
        $member = $this->member(25);

        // Mockery cannot easily race this, so the balance is moved by the
        // gateway mock being built — instead, drain it just before checkout
        // through a second instance, which is the same situation: the plan
        // was made against a balance that is no longer there.
        $ledger = new TokenLedgerService();
        $service = $this->service();

        // Plan will see 25; by the time it applies, only 5 are left.
        $member->forceFill(['tokens_purchased' => 25])->save();
        $prices = $this->prices();
        $gateway = $this->gateway(true);

        $spy = new class($prices, $gateway, $this->catalogue(), $member) extends CheckoutService {
            public function __construct($p, $g, $c, private User $member)
            {
                parent::__construct($p, $g, $c);
            }

            protected function fundingByIndex(?\App\Services\Tokens\TokenSpendPlan $plan, array $priced): array
            {
                // Between planning and spending, the balance drops.
                $this->member->forceFill(['tokens_purchased' => 5])->save();

                return parent::fundingByIndex($plan, $priced);
            }
        };

        $result = $this->checkout($spy, $member, [$this->item(1)]);

        $this->assertFalse($result['ok']);
        $this->assertSame('tokens_unavailable', $result['code']);
        $this->assertSame(5, (int) $member->fresh()->tokens_purchased, 'nothing was taken');
        $this->assertSame([], $this->charged, 'and no card was charged');
    }

    public function test_not_asking_for_tokens_leaves_the_wallet_alone(): void
    {
        $member = $this->member(50);

        $this->checkout($this->service(), $member, [$this->item(1)], false);

        $this->assertSame(50, (int) $member->fresh()->tokens_purchased);
        $this->assertSame(2500, $this->charged[0]['amount'], 'the card pays for all of it');
        $this->assertSame(0, TokenLedgerEntry::query()->count());
    }

    // -----------------------------------------------------------------
    // A multi-line cart
    // -----------------------------------------------------------------

    public function test_a_cart_is_charged_once_for_what_the_wallet_left(): void
    {
        $member = $this->member(30);

        $this->checkout($this->service(), $member, [$this->item(1), $this->item(2)]);

        $this->assertCount(1, $this->charged, 'one charge for the cart, as before');
        $this->assertSame(2000, $this->charged[0]['amount'], '$50 of picks less $30 of tokens');
    }

    public function test_every_line_of_the_cart_records_its_own_split(): void
    {
        $member = $this->member(30);

        $this->checkout($this->service(), $member, [$this->item(1), $this->item(2)]);

        $orders = PicksOrder::query()->orderBy('id')->get();
        $this->assertSame(2500, $orders[0]->fundingTotalCents());
        $this->assertSame(2500, $orders[1]->fundingTotalCents());
        $this->assertSame(30, $orders->sum('tokens_green'), 'the whole wallet, spread over the cart');
        $this->assertSame(2000, $orders->sum('cash_cents'));
    }

    // -----------------------------------------------------------------
    // The quote the page shows, against the charge that follows
    // -----------------------------------------------------------------

    public function test_the_quote_says_what_the_wallet_would_cover(): void
    {
        $member = $this->member(10, 5, 0);

        $quote = $this->service()->quoteTokens([$this->item(1)], $member->id);

        $this->assertTrue($quote['ok']);
        $this->assertSame(2500, $quote['data']['total_cents']);
        $this->assertSame(15, $quote['data']['tokens_total'], '$10 green + $5 yellow');
        $this->assertSame(1000, $quote['data']['card_cents'], 'and $10 left for the card');
        $this->assertTrue($quote['data']['needs_card']);
    }

    public function test_the_quote_spends_nothing(): void
    {
        $member = $this->member(50);

        $this->service()->quoteTokens([$this->item(1)], $member->id);

        $this->assertSame(50, (int) $member->fresh()->tokens_purchased);
        $this->assertSame(0, TokenLedgerEntry::query()->count());
        $this->assertSame(0, PicksOrder::query()->count(), 'and writes no order');
    }

    public function test_the_quote_and_the_charge_never_name_different_numbers(): void
    {
        $member = $this->member(10);

        $quote = $this->service()->quoteTokens([$this->item(1), $this->item(2)], $member->id);
        $this->checkout($this->service(), $member, [$this->item(1), $this->item(2)]);

        $this->assertSame(
            $quote['data']['card_cents'],
            $this->charged[0]['amount'],
            'the page would otherwise promise one figure and the card take another'
        );
    }

    public function test_the_quote_reports_what_the_capper_would_earn_on(): void
    {
        $member = $this->member(10, 15, 0);

        $quote = $this->service()->quoteTokens([$this->item(1)], $member->id);

        // $10 green + $15 yellow against a $25 pick: no card needed, but only
        // the green half is real money.
        $this->assertFalse($quote['data']['needs_card']);
        $this->assertSame(1000, $quote['data']['real_money_cents']);
        $this->assertSame(15, $quote['data']['playbucks']);
    }

    public function test_a_wallet_that_covers_the_cart_quotes_no_card(): void
    {
        $member = $this->member(100);

        $quote = $this->service()->quoteTokens([$this->item(1)], $member->id);

        $this->assertFalse($quote['data']['needs_card']);
        $this->assertSame(0, $quote['data']['card_cents']);
    }

    public function test_quoting_without_an_account_is_refused(): void
    {
        $quote = $this->service()->quoteTokens([$this->item(1)], null);

        $this->assertFalse($quote['ok']);
        $this->assertSame('tokens_need_an_account', $quote['code']);
    }

    public function test_an_empty_cart_cannot_be_quoted(): void
    {
        $member = $this->member(50);

        $quote = $this->service()->quoteTokens([], $member->id);

        $this->assertFalse($quote['ok']);
        $this->assertSame('empty_cart', $quote['code']);
    }

    // -----------------------------------------------------------------
    // The off switch
    //
    // Raised by Eric, 2026-12-19: token checkout never calls the card
    // gateway, so with payments switched off it still worked. Turning on
    // PICKS_CATALOGUE_API_ACTIVE - which only means "read live prices" -
    // would have started real token sales before cards were approved.
    // -----------------------------------------------------------------

    public function test_token_checkout_is_off_unless_switched_on(): void
    {
        // Not config() in a test - the real default, read from the file the
        // way a deployment reads it. A switch that defaults ON is the bug.
        $fresh = require config_path('picks.php');

        $this->assertFalse(
            $fresh['token_checkout_active'],
            'PICKS_TOKEN_CHECKOUT_ACTIVE unset must mean off.'
        );
    }

    public function test_spending_tokens_is_refused_while_it_is_off(): void
    {
        config(['picks.token_checkout_active' => false]);

        $member = $this->member(100);
        $before = (int) $member->fresh()->tokens_purchased;

        $result = $this->checkout($this->service(), $member, [$this->item(1)]);

        $this->assertFalse($result['ok']);
        $this->assertSame('token_checkout_disabled', $result['code']);
        $this->assertSame(
            $before,
            (int) $member->fresh()->tokens_purchased,
            'Not one token may move while the switch is off.'
        );
        $this->assertSame(0, PicksOrder::query()->count());
    }

    public function test_quoting_tokens_is_refused_while_it_is_off(): void
    {
        config(['picks.token_checkout_active' => false]);

        $member = $this->member(100);
        $result = $this->service()->quoteTokens([$this->item(1)], $member->id);

        $this->assertFalse($result['ok']);
        $this->assertSame('token_checkout_disabled', $result['code']);
    }

    /** It must not inherit from the other picks flags - that is the coupling. */
    public function test_it_does_not_follow_the_other_picks_switches(): void
    {
        config([
            'picks.storefront_api_active' => true,
            'picks.catalogue_api_active' => true,
            'picks.purchase_api_active' => true,
            'picks.token_checkout_active' => false,
        ]);

        $member = $this->member(100);
        $result = $this->checkout($this->service(), $member, [$this->item(1)]);

        $this->assertSame(
            'token_checkout_disabled',
            $result['code'],
            'Turning the catalogue on must not start token sales.'
        );
    }
}
