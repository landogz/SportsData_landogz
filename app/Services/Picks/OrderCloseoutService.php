<?php

namespace App\Services\Picks;

use App\Models\Picks\PicksOrder;
use App\Models\Tokens\TokenLedgerEntry;
use App\Models\User;
use App\Services\Tokens\TokenLedgerService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Closing out an order that will never complete, and giving back what it took.
 *
 * Raised by Eric, 2026-12-19: `picks:reconcile-orders --abandon` marked rows
 * failed without returning the tokens spent on them, and so did failing one by
 * hand. The member lost the tokens and got no pick. The same hole sat behind a
 * review declined after the fact.
 *
 * Every way an order is written off now comes through here, so there is one
 * answer to "what happens to the tokens" instead of three.
 *
 * ## Why this works from the ledger, not from a spend plan
 *
 * TokenLedgerService::reverse() needs the TokenSpendPlan that was used at
 * checkout. A close-out has no plan - it has a row, found minutes or days
 * later by a scheduled command or a webhook. So what was spent is read back
 * out of the ledger itself, which is the record of it.
 *
 * ## Why it is safe to run twice
 *
 * The amount returned is the spend for a cart NET of anything already
 * returned for it. Run again, the reversal written the first time cancels the
 * spend and nothing further moves. That matters: --abandon runs on a
 * schedule, and a webhook can be delivered more than once.
 *
 * ## Why it closes a whole cart
 *
 * Tokens are spent per cart, and a cart is one charge however many picks it
 * covered. Closing a single row and returning the cart's tokens would hand
 * back more than that row took; closing the row and returning nothing is the
 * bug being fixed. So the unit is the cart.
 */
class OrderCloseoutService
{
    public function __construct(private TokenLedgerService $ledger)
    {
    }

    /**
     * Write off every row of a cart and return any tokens still spent on it.
     *
     * @return array{orders: int, returned: array<string, int>, tokens: int}
     */
    public function closeOut(PicksOrder $order, string $why, ?int $actorId = null): array
    {
        $cartRef = (string) $order->cart_ref;

        // No cart_ref means nothing can be matched in the ledger - an older
        // row, or one written before carts were stamped. Close it, say so.
        if ($cartRef === '') {
            $this->markFailed(collect([$order]), $why);

            Log::warning('picks.closeout_without_cart_ref', [
                'order_ref' => $order->order_ref,
                'why' => $why,
            ]);

            return ['orders' => 1, 'returned' => [], 'tokens' => 0];
        }

        $rows = PicksOrder::where('cart_ref', $cartRef)->get();
        $owed = $this->tokensStillSpent($cartRef);

        $returned = [];

        if ($owed !== []) {
            $user = $this->buyer($order);

            if ($user === null) {
                // The tokens are owed to somebody we cannot resolve. Do NOT
                // close the order: a failed row with unreturned tokens is the
                // exact state this class exists to prevent, and leaving it
                // pending keeps it in reconcile's report where it is visible.
                Log::error('picks.closeout_buyer_not_found', [
                    'cart_ref' => $cartRef,
                    'member_ref' => $order->member_ref,
                    'owed' => $owed,
                ]);

                return ['orders' => 0, 'returned' => [], 'tokens' => 0];
            }

            foreach ($owed as $colour => $tokens) {
                $this->ledger->credit(
                    $user,
                    $colour,
                    $tokens,
                    TokenLedgerService::REASON_REVERSAL,
                    $cartRef,
                    $actorId,
                    ['why' => $why, 'closed_out' => true]
                );
                $returned[$colour] = $tokens;
            }
        }

        $this->markFailed($rows, $why);

        Log::info('picks.order_closed_out', [
            'cart_ref' => $cartRef,
            'orders' => $rows->count(),
            'why' => $why,
            'returned' => $returned,
        ]);

        return [
            'orders' => $rows->count(),
            'returned' => $returned,
            'tokens' => array_sum($returned),
        ];
    }

    /**
     * What a cart still owes back, by colour.
     *
     * Spends are negative and reversals positive, so summing the deltas for a
     * ref gives what is outstanding without needing to pair them up.
     *
     * @return array<string, int>
     */
    public function tokensStillSpent(string $cartRef): array
    {
        $net = TokenLedgerEntry::query()
            ->where('ref', $cartRef)
            ->whereIn('reason', [TokenLedgerService::REASON_SPEND, TokenLedgerService::REASON_REVERSAL])
            ->groupBy('colour')
            ->selectRaw('colour, SUM(delta) AS net')
            ->pluck('net', 'colour');

        $owed = [];
        foreach ($net as $colour => $sum) {
            // A negative net means that much is still spent and owed back.
            if ((int) $sum < 0) {
                $owed[(string) $colour] = -(int) $sum;
            }
        }

        return $owed;
    }

    /** @param  \Illuminate\Support\Collection<int, PicksOrder>  $rows */
    private function markFailed($rows, string $why): void
    {
        DB::transaction(function () use ($rows, $why) {
            foreach ($rows as $row) {
                // Never drag a settled order backwards. A cart can hold a row
                // that was captured on its own - that money is real.
                if (in_array($row->status, [
                    PicksOrder::STATUS_CAPTURED,
                    PicksOrder::STATUS_AUTHORIZED,
                    PicksOrder::STATUS_REFUNDED,
                    PicksOrder::STATUS_VOIDED,
                ], true)) {
                    continue;
                }

                $row->update([
                    'status' => PicksOrder::STATUS_FAILED,
                    'gateway_message' => $why,
                ]);
            }
        });
    }

    /**
     * Who gets the tokens back.
     *
     * user_id only, and that is sufficient rather than lazy: CheckoutService
     * resolves the wallet with User::find($userId) and spends nothing when
     * that is null, so a cart with tokens on it always has a user_id. There is
     * no member_ref fallback because `users` has no such column - the ref is
     * the user's own id or email, written on the order for the Experts app.
     */
    private function buyer(PicksOrder $order): ?User
    {
        return $order->user_id !== null ? User::find($order->user_id) : null;
    }
}
