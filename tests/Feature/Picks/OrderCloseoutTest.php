<?php

namespace Tests\Feature\Picks;

use App\Models\Picks\PicksOrder;
use App\Models\Tokens\TokenLedgerEntry;
use App\Models\User;
use App\Services\Picks\OrderCloseoutService;
use App\Services\Tokens\TokenLedgerService;
use App\Support\Tokens\TokenColour;

/**
 * Writing off an order has to give back what it took.
 *
 * Raised by Eric, 2026-12-19: `--abandon` marked rows failed without returning
 * the tokens spent on them, and so did a review declined after the fact. The
 * member lost the tokens and got no pick, and nothing in the system said so.
 *
 * The close-out path is also the one place that can be run twice by design -
 * --abandon is scheduled, and a webhook can be delivered more than once - so
 * "exactly once" is as important here as "at least once".
 */
class OrderCloseoutTest extends PicksDatabaseTestCase
{
    private function buyer(int $green = 50, int $yellow = 0, int $blue = 0): User
    {
        $user = new User();
        $user->name = 'Buyer';
        $user->email = 'buyer@example.test';
        $user->tokens_purchased = $green;
        $user->tokens_bonus = $yellow;
        $user->tokens_makeup = $blue;
        $user->save();

        return $user->fresh();
    }

    /** An order whose cart spent tokens, recorded in the ledger as checkout would. */
    private function cartWithTokens(User $user, int $green, int $picks = 1): PicksOrder
    {
        $cartRef = 'CART-X1';
        $first = null;

        for ($i = 1; $i <= $picks; $i++) {
            $order = PicksOrder::create([
                'order_ref' => 'SD-'.$i,
                'cart_ref' => $cartRef,
                'user_id' => $user->id,
                'member_ref' => (string) $user->id,
                'pick_id' => $i,
                'purchase_type' => 'PREPAID',
                'status' => PicksOrder::STATUS_PENDING,
                'amount_cents' => 2500,
                'cash_cents' => 0,
                'tokens_green' => $green,
                'currency' => 'USD',
                'gateway' => 'authorizenet',
                'channel' => 'token',
                'bought_at' => now(),
                'charge_attempted_at' => null,
                'meta' => [],
            ]);
            $first ??= $order;
        }

        // The spend, as TokenLedgerService::apply would have written it.
        app(TokenLedgerService::class)->debit(
            $user,
            TokenColour::GREEN,
            $green,
            TokenLedgerService::REASON_SPEND,
            $cartRef
        );

        return $first;
    }

    private function closeout(): OrderCloseoutService
    {
        return app(OrderCloseoutService::class);
    }

    // -----------------------------------------------------------------
    // What it gives back
    // -----------------------------------------------------------------

    public function test_closing_out_returns_the_tokens_spent(): void
    {
        $user = $this->buyer(green: 50);
        $order = $this->cartWithTokens($user, green: 20);

        $this->assertSame(30, (int) $user->fresh()->tokens_purchased, 'Spent, before close-out.');

        $result = $this->closeout()->closeOut($order, 'Checkout abandoned before payment.');

        $this->assertSame(20, $result['tokens']);
        $this->assertSame(50, (int) $user->fresh()->tokens_purchased, 'Back where they started.');
        $this->assertSame(PicksOrder::STATUS_FAILED, $order->fresh()->status);
    }

    public function test_the_return_is_written_to_the_ledger_not_just_the_balance(): void
    {
        $user = $this->buyer(green: 50);
        $order = $this->cartWithTokens($user, green: 20);

        $this->closeout()->closeOut($order, 'Checkout abandoned before payment.');

        $reversal = TokenLedgerEntry::where('ref', 'CART-X1')
            ->where('reason', TokenLedgerService::REASON_REVERSAL)
            ->first();

        $this->assertNotNull($reversal, 'A balance that moves with no entry is the thing the ledger exists to prevent.');
        $this->assertSame(20, $reversal->delta);
        $this->assertSame(50, $reversal->balance_after);
    }

    /** --abandon is scheduled. Running it again must not pay the member twice. */
    public function test_closing_out_twice_returns_the_tokens_once(): void
    {
        $user = $this->buyer(green: 50);
        $order = $this->cartWithTokens($user, green: 20);

        $this->closeout()->closeOut($order, 'first');
        $second = $this->closeout()->closeOut($order->fresh(), 'second');

        $this->assertSame(0, $second['tokens'], 'Nothing is owed the second time.');
        $this->assertSame(50, (int) $user->fresh()->tokens_purchased);
        $this->assertSame(
            1,
            TokenLedgerEntry::where('ref', 'CART-X1')
                ->where('reason', TokenLedgerService::REASON_REVERSAL)
                ->count()
        );
    }

    /** One cart is one charge, so closing any row of it closes all of them. */
    public function test_closing_out_closes_the_whole_cart_and_returns_once(): void
    {
        $user = $this->buyer(green: 90);
        $order = $this->cartWithTokens($user, green: 20, picks: 3);

        $result = $this->closeout()->closeOut($order, 'Checkout abandoned before payment.');

        $this->assertSame(3, $result['orders']);
        $this->assertSame(
            3,
            PicksOrder::where('status', PicksOrder::STATUS_FAILED)->count()
        );
        // 20 was spent for the cart, not 20 per row.
        $this->assertSame(20, $result['tokens']);
        $this->assertSame(90, (int) $user->fresh()->tokens_purchased);
    }

    public function test_a_cart_with_no_tokens_closes_without_a_ledger_entry(): void
    {
        $user = $this->buyer(green: 50);

        $order = PicksOrder::create([
            'order_ref' => 'SD-CARD',
            'cart_ref' => 'CART-CARD',
            'user_id' => $user->id,
            'member_ref' => (string) $user->id,
            'pick_id' => 9,
            'purchase_type' => 'PREPAID',
            'status' => PicksOrder::STATUS_PENDING,
            'amount_cents' => 2500,
            'cash_cents' => 2500,
            'currency' => 'USD',
            'gateway' => 'authorizenet',
            'channel' => 'card',
            'bought_at' => now(),
            'meta' => [],
        ]);

        $result = $this->closeout()->closeOut($order, 'Checkout abandoned before payment.');

        $this->assertSame(0, $result['tokens']);
        $this->assertSame(0, TokenLedgerEntry::count());
        $this->assertSame(PicksOrder::STATUS_FAILED, $order->fresh()->status);
        $this->assertSame(50, (int) $user->fresh()->tokens_purchased);
    }

    // -----------------------------------------------------------------
    // What it refuses to touch
    // -----------------------------------------------------------------

    /**
     * @dataProvider settledStatuses
     */
    public function test_a_settled_row_is_never_dragged_back_to_failed(string $status): void
    {
        $user = $this->buyer(green: 50);
        $order = $this->cartWithTokens($user, green: 20);
        $order->update(['status' => $status]);

        $this->closeout()->closeOut($order->fresh(), 'Checkout abandoned before payment.');

        $this->assertSame(
            $status,
            $order->fresh()->status,
            'That money is real. A close-out must not overwrite it.'
        );
    }

    /**
     * The tokens are owed to somebody we cannot resolve, so the order stays
     * pending - where reconcile keeps reporting it - rather than being failed
     * with the tokens kept.
     */
    public function test_an_unresolvable_buyer_leaves_the_order_open(): void
    {
        $user = $this->buyer(green: 50);
        $order = $this->cartWithTokens($user, green: 20);
        $order->update(['user_id' => null]);

        $result = $this->closeout()->closeOut($order->fresh(), 'Checkout abandoned before payment.');

        $this->assertSame(0, $result['orders']);
        $this->assertSame(
            PicksOrder::STATUS_PENDING,
            $order->fresh()->status,
            'Failing it here would strand the tokens silently, which is the bug being fixed.'
        );
    }

    /** @return array<string, array{string}> */
    public static function settledStatuses(): array
    {
        return [
            'captured' => [PicksOrder::STATUS_CAPTURED],
            'authorized' => [PicksOrder::STATUS_AUTHORIZED],
            'refunded' => [PicksOrder::STATUS_REFUNDED],
            'voided' => [PicksOrder::STATUS_VOIDED],
        ];
    }
}
