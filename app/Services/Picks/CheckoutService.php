<?php

namespace App\Services\Picks;

use App\Models\Picks\PicksOrder;
use App\Models\User;
use App\Services\Payments\AuthorizeNetGateway;
use App\Services\Tokens\OrderFundingService;
use App\Services\Tokens\TokenLedgerService;
use App\Services\Tokens\TokenSpendPlan;
use App\Services\Tokens\TokenSpendPlanner;
use App\Support\Tokens\TokenColour;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Takes a cart and a card token, and turns them into paid picks.
 *
 * Order of operations matters, and this is the order:
 *
 *   1. Price every line on the SERVER. Reject the cart if any line cannot be
 *      priced — a locked play, a missing one, or a catalogue that is not live.
 *   2. Write pending rows, so a charge that succeeds while the response is
 *      lost still has a record on our side. Stamp charge_attempted_at just
 *      before the gateway call, so that record says whether money was ever
 *      asked for — picks:reconcile-orders is what reads it.
 *   3. Charge ONCE for the cart total. Gateway fees are per transaction, so
 *      three picks in one cart is one charge, not three.
 *   4. Record the outcome against every row, in one transaction. Half a cart
 *      recorded is a buyer who paid for picks they cannot see.
 *
 * The browser's claimed amount is never used. It is passed to PriceAuthority
 * only so a mismatch can be logged.
 */
class CheckoutService
{
    /**
     * Gateway statuses that mean "we do not know", not "it failed".
     *
     * AuthorizeNetGateway returns these when the call timed out or the reply
     * could not be read. The charge may have gone through. An order in this
     * state is left pending so picks:reconcile-orders can surface it.
     */
    private const UNKNOWN_OUTCOME = ['unreachable', 'bad_response'];

    /**
     * Gateway statuses that are not settled yet, and are not failures.
     *
     * UNKNOWN_OUTCOME is "we never heard". 'held_for_review' is the opposite:
     * Authorize.Net heard us perfectly and a person is now looking at the
     * transaction (responseCode 4, with a real transaction id). It may be
     * approved minutes later.
     *
     * Marking those failed was always wrong - the gateway's own customer
     * message says "This payment is being reviewed" - but it became expensive
     * once `failed` was made terminal for webhooks: the later approval could
     * not be applied, so the buyer was charged and got nothing. Raised by
     * Eric, 2026-12-19.
     */
    private const NOT_SETTLED = ['unreachable', 'bad_response', 'held_for_review'];

    protected TokenSpendPlanner $planner;

    protected TokenLedgerService $ledger;

    protected OrderFundingService $funding;

    public function __construct(
        protected PriceAuthority $prices,
        protected AuthorizeNetGateway $gateway,
        protected StorefrontCatalogueService $catalogue,
        ?TokenSpendPlanner $planner = null,
        ?TokenLedgerService $ledger = null,
        ?OrderFundingService $funding = null
    ) {
        // Optional so the three-argument construction this class has always
        // had keeps working. A cart that pays no tokens never touches them.
        $this->planner = $planner ?? new TokenSpendPlanner();
        $this->ledger = $ledger ?? new TokenLedgerService();
        $this->funding = $funding ?? new OrderFundingService();
    }

    /**
     * @param  list<array<string, mixed>>  $items
     * @return array{ok: bool, code: string, message: string, data: array<string, mixed>}
     */
    public function checkout(
        array $items,
        string $memberRef,
        ?int $userId,
        string $dataDescriptor,
        string $dataValue,
        string $channel = 'card',
        bool $useTokens = false,
        array $tokenCaps = [],
        ?string $idempotencyKey = null
    ): array {
        if ($items === []) {
            return $this->fail('empty_cart', 'Your cart is empty.');
        }

        // One Accept.js token can authorise exactly one transaction, and a
        // hold and a capture cannot be the same transaction. So a cart mixing
        // PREPAID with PAW needs two tokens and two checkouts; the page sends
        // them one group at a time rather than guessing here.
        $types = array_unique(array_map(
            static fn (array $i): string => strtoupper((string) ($i['purchase_type'] ?? 'PREPAID')),
            $items
        ));

        if (count($types) > 1) {
            return $this->fail(
                'mixed_cart',
                'Pre-Paid and Pay After Win are charged separately. Please check out one at a time.'
            );
        }

        $purchaseType = (string) reset($types);

        // A PAW hold nobody captures is a free pick. Refuse the card path for
        // it until the collector exists — see config/picks.php.
        //
        // Tokens are the exception, and not a loophole: Marc's rule is that
        // any sale containing at least one token is captured outright, so
        // such a sale leaves no hold for the collector to come back for. The
        // guard exists for uncollected holds, and this is not one.
        if ($purchaseType === 'PAW' && ! $useTokens && ! $this->pawOnCardAllowed()) {
            return $this->fail(
                'paw_card_unavailable',
                'Pay After Win cannot be paid by card yet. Please use Pre-Paid for now.'
            );
        }

        // ------------------------------------------------------------------
        // The same attempt, sent twice.
        //
        // Eric, 2026-12-19: the page mints a key per checkout attempt, reuses
        // it on a retry, and mints a fresh one after a definite decline. A
        // repeat must return the ORIGINAL result, not an error - the buyer
        // double-clicked or the connection dropped, and they should see what
        // actually happened, not a second opinion.
        //
        // The guard stands here, before pricing and before the gateway, so a
        // repeat costs one indexed lookup and never a second charge. The
        // duplicate-pick guard below cannot do this job: a retry of a cart
        // that SUCCEEDED looks exactly like buying an owned pick again, and
        // would be refused rather than answered.
        // ------------------------------------------------------------------
        if ($idempotencyKey !== null && $idempotencyKey !== '') {
            $previous = PicksOrder::query()
                ->where('idempotency_key', 'like', $this->idempotencyPrefix($idempotencyKey).'%')
                ->orderBy('id')
                ->get();

            if ($previous->isNotEmpty()) {
                Log::info('picks.checkout_replayed', [
                    'member_ref' => $memberRef,
                    'cart_ref' => (string) $previous->first()->cart_ref,
                    'orders' => $previous->count(),
                ]);

                return $this->replay($previous);
            }
        }

        // ------------------------------------------------------------------
        // Nothing may be bought twice.
        //
        // Raised by Eric, 2026-12-18. Neither half of this was checked: the
        // same pick could sit in one cart twice, and a pick already owned
        // could be bought again. Both charge the member a second time for
        // something they already have, and the second charge is as real as
        // the first.
        //
        // Refused outright rather than quietly de-duplicated. Dropping a line
        // silently would charge a total the page never showed, which is its
        // own kind of wrong - the member should see what happened and decide.
        // ------------------------------------------------------------------
        $keyOf = static function (array $i): string {
            $pickId = isset($i['pick_id']) && $i['pick_id'] !== null ? (string) $i['pick_id'] : '';
            $groupKey = isset($i['group_key']) && $i['group_key'] !== null ? (string) $i['group_key'] : '';

            return $groupKey !== '' ? 'g:'.$groupKey : 'p:'.$pickId;
        };

        $keys = array_map($keyOf, $items);

        if (count($keys) !== count(array_unique($keys))) {
            return $this->fail(
                'duplicate_in_cart',
                'The same pick is in your cart more than once. Please remove the duplicate and try again.'
            );
        }

        // Already owned. Only statuses that mean they HAVE it, or are in the
        // middle of paying for it:
        //
        //   captured   paid for outright
        //   authorized a PAW hold - they have the pick, the money comes later
        //   pending    a charge in flight, including one being reconciled
        //
        // refunded, voided and failed are deliberately absent. Those members
        // do not have the pick and must be able to buy it again.
        $owned = PicksOrder::query()
            ->where('member_ref', $memberRef)
            ->whereIn('status', [
                PicksOrder::STATUS_CAPTURED,
                PicksOrder::STATUS_AUTHORIZED,
                PicksOrder::STATUS_PENDING,
            ])
            ->where(function ($q) use ($items) {
                foreach ($items as $i) {
                    $groupKey = isset($i['group_key']) && $i['group_key'] !== null ? (string) $i['group_key'] : '';
                    $pickId = isset($i['pick_id']) && $i['pick_id'] !== null ? (string) $i['pick_id'] : '';

                    if ($groupKey !== '') {
                        $q->orWhere('group_key', $groupKey);
                    } elseif ($pickId !== '') {
                        $q->orWhere('pick_id', $pickId);
                    }
                }
            })
            ->get();

        if ($owned->isNotEmpty()) {
            // Said plainly, because the two cases need different actions from
            // the member: one is already theirs to read, the other is money
            // already in flight that they must not send again.
            $inFlight = $owned->where('status', PicksOrder::STATUS_PENDING)->isNotEmpty();

            Log::info('picks.duplicate_purchase_refused', [
                'member_ref' => $memberRef,
                'orders' => $owned->pluck('order_ref')->all(),
                'in_flight' => $inFlight,
            ]);

            return $this->fail(
                'already_owned',
                $inFlight
                    ? 'A payment for one of these picks is still going through. '
                      .'Please wait for it to finish rather than paying again.'
                    : 'You already own one of these picks. It is on your picks page.',
                ['orders' => $owned->pluck('order_ref')->all()]
            );
        }

        // 1. Price on the server.
        $priced = [];
        $rejected = [];

        foreach ($items as $index => $item) {
            $quote = $this->prices->resolve(
                isset($item['pick_id']) && $item['pick_id'] !== null ? (string) $item['pick_id'] : null,
                isset($item['group_key']) ? (string) $item['group_key'] : null,
                $purchaseType
            );

            if (! $quote['ok']) {
                $rejected[] = [
                    'index' => $index,
                    'pick_id' => $item['pick_id'] ?? null,
                    'group_key' => $item['group_key'] ?? null,
                    'reason' => $quote['reason'],
                ];

                continue;
            }

            $this->prices->reconcile(
                $quote['amount_cents'],
                isset($item['amount_cents']) ? (int) $item['amount_cents'] : null,
                ['member_ref' => $memberRef, 'pick_id' => $item['pick_id'] ?? null]
            );

            $priced[] = [
                'pick_id' => $item['pick_id'] ?? null,
                'group_key' => $item['group_key'] ?? null,
                'amount_cents' => $quote['amount_cents'],
                'pick' => $quote['pick'],
            ];
        }

        if ($rejected !== []) {
            $outage = false;
            foreach ($rejected as $row) {
                if ($row['reason'] === PriceAuthority::REASON_NOT_LIVE) {
                    $outage = true;
                }
            }

            return $this->fail(
                $outage ? 'unavailable' : 'cart_changed',
                $outage
                    ? 'Checkout is briefly unavailable. Please try again in a moment.'
                    : 'Some plays in your cart are no longer available. Please review your cart.',
                ['rejected' => $rejected]
            );
        }

        $total = array_sum(array_column($priced, 'amount_cents'));

        if ($total <= 0) {
            return $this->fail('no_total', 'That cart has nothing to charge.');
        }

        // Refused before a single token is planned, let alone spent.
        if ($useTokens && ! $this->tokenCheckoutAllowed()) {
            // No cart_ref to log: this fires before one is minted, which is
            // the point - nothing is written and nothing is reserved.
            Log::warning('picks.token_checkout_disabled', [
                'member_ref' => $memberRef,
                'items' => count($items),
            ]);

            return $this->fail(
                'token_checkout_disabled',
                'Paying with tokens is not available yet. Please use a card.'
            );
        }

        // 2. Work out what the wallet pays for, if the member is paying with it.
        //
        // Planning only. Nothing is spent here, so a cart that is abandoned
        // or rejected further down costs the member nothing.
        $member = null;
        $plan = null;

        if ($useTokens) {
            $member = $userId !== null ? User::find($userId) : null;

            if ($member === null) {
                return $this->fail('tokens_need_an_account', 'Please sign in to pay with tokens.');
            }

            $lines = [];
            foreach ($priced as $index => $line) {
                $lines[] = [
                    // The cart's own position, because pick_id can be null on
                    // a group buy and two lines can share one pick.
                    'ref' => (string) $index,
                    'amount_cents' => $line['amount_cents'],
                    // Blue buys any pick — the restriction is a store one.
                    'blue_eligible' => true,
                ];
            }

            $plan = $this->planner->plan($this->ledger->balances($member), $lines, $tokenCaps);

            if ($plan->totalTokens() === 0) {
                // They asked to pay with tokens and have none to spend.
                // Charging the whole cart to their card instead would be a
                // payment they did not choose.
                return $this->fail('no_tokens', 'There are no tokens on your account to spend.');
            }
        }

        $cardCents = $plan !== null ? $plan->cardCents() : $total;

        // Any sale containing at least one token is captured, never held —
        // Tokens_rules1a, "All acquisitions involving a minimum of 1 token
        // ARE Captured", and that includes the card used to make up a short
        // balance. So the hold only survives a PAW paid entirely by card.
        $hold = $purchaseType === 'PAW' && $plan === null;

        if ($cardCents > 0 && ($dataValue === '' || $dataDescriptor === '')) {
            return $this->fail(
                'card_needed',
                'Your tokens do not cover this cart. Please add a card to pay the rest.',
                ['card_cents' => $cardCents]
            );
        }

        // 3. Pending rows first, so a lost response still leaves a trail.
        $cartRef = $this->reference('C');
        $funded = $this->fundingByIndex($plan, $priced);
        $rows = DB::transaction(function () use ($priced, $cartRef, $memberRef, $userId, $purchaseType, $channel, $funded, $idempotencyKey) {
            $created = [];
            foreach ($priced as $index => $line) {
                $split = $funded[$index];
                $created[] = PicksOrder::create([
                    'order_ref' => $this->reference('O'),
                    'cart_ref' => $cartRef,
                    'user_id' => $userId,
                    'member_ref' => $memberRef,
                    'pick_id' => $line['pick_id'],
                    'group_key' => $line['group_key'],
                    // Who sold it. Denormalised on purpose: the catalogue is a
                    // live feed and the pick leaves it once the game ends, so
                    // an order settling days later cannot join back to find
                    // who to pay. The id, never the name — a display name is
                    // not something you can pay, and the fallback to one is
                    // how the Romper side reached 38 spellings for ~15 people.
                    'ecapper_id' => $this->capperId($line['pick']),
                    'purchase_type' => $purchaseType,
                    'channel' => $channel,
                    'amount_cents' => $line['amount_cents'],
                    // What actually paid for this line. Cash and green earn
                    // the capper a cut; yellow and blue do not, because no
                    // money came in for them. Left unrecorded it would read
                    // as "nothing came in", and the capper would be paid
                    // nothing for a sale that paid in full.
                    // One row per pick, one unique key per row, all sharing
                    // the attempt's prefix so a repeat can find them. The
                    // index makes that a prefix lookup, not a scan.
                    'idempotency_key' => $idempotencyKey !== null && $idempotencyKey !== ''
                        ? $this->idempotencyPrefix($idempotencyKey).$index
                        : null,
                    'cash_cents' => $split['cash_cents'],
                    'tokens_green' => $split['tokens_green'],
                    'tokens_yellow' => $split['tokens_yellow'],
                    'tokens_blue' => $split['tokens_blue'],
                    'currency' => (string) config('authorizenet.currency', 'USD'),
                    'status' => PicksOrder::STATUS_PENDING,
                    'gateway' => 'authorizenet',
                    'play' => (string) ($line['pick']['line'] ?? $line['pick']['selection'] ?? ''),
                    'rating_number' => (int) ($line['pick']['rating_number'] ?? 0),
                    'rating_type' => (string) ($line['pick']['rating_type'] ?? ''),
                    'bought_at' => now('America/New_York')->toDateTimeString(),
                    // A snapshot of what was bought, taken at purchase.
                    //
                    // The catalogue is a live feed: a pick drops out of it once
                    // the game is over. Serving delivery from the feed alone
                    // would quietly take the write-up away from someone who
                    // paid for it, so the order keeps its own copy. It is also
                    // the honest record for a grading dispute — the analysis as
                    // it read at the moment of sale, not as it reads now.
                    'meta' => [
                        'expert' => $line['pick']['expert_name'] ?? null,
                        'sport' => $line['pick']['sport'] ?? null,
                        'delivery' => $this->snapshot($line['pick']),
                    ],
                ]);
            }

            return $created;
        });

        // Record that the gateway is about to be called, BEFORE calling it.
        //
        // A pending row is ambiguous on its own: it can mean the request died
        // before any money was asked for, or that the charge went through and
        // the answer was lost. The first is litter; the second means a card was
        // charged for picks that were never handed over. Telling them apart
        // afterwards would need a query this gateway wrapper cannot make.
        //
        // One timestamp settles it. Written before the call, so if it is
        // present on a stranded row the gateway was definitely reached, and if
        // it is absent the charge definitely never happened.
        //
        // cart_ref is also the invoiceNumber sent to Authorize.Net, and it is
        // 17 characters, so it survives their 20-character truncation intact
        // and is the key to find the transaction in the portal.
        // 4. Spend the tokens before asking the card for anything.
        //
        // Tokens are the half of the payment we control. Spent first, a card
        // that then declines costs nothing to unwind — they go straight back,
        // with nothing to ask of the gateway. The other order means a real
        // charge standing against a sale that cannot complete, and a refund
        // for someone to argue about.
        if ($plan !== null) {
            try {
                $this->ledger->apply($member, $plan, $cartRef, [
                    'purchase_type' => $purchaseType,
                    'card_cents' => $cardCents,
                ]);
            } catch (\Throwable $e) {
                // The balance moved between planning and paying — another
                // tab, or a replenishment landing. Nothing was spent.
                DB::transaction(function () use ($cartRef, $e) {
                    PicksOrder::where('cart_ref', $cartRef)->update([
                        'status' => PicksOrder::STATUS_FAILED,
                        'gateway_message' => 'token spend refused: '.$e->getMessage(),
                    ]);
                });

                Log::warning('picks.token_spend_refused', [
                    'cart_ref' => $cartRef,
                    'member_ref' => $memberRef,
                    'message' => $e->getMessage(),
                ]);

                return $this->fail(
                    'tokens_unavailable',
                    'Your token balance changed before this went through. Please check your cart and try again.'
                );
            }
        }

        // 5. Charge the card for whatever the wallet did not cover.
        if ($cardCents > 0) {
            // Record that the gateway is about to be called, BEFORE calling it.
            PicksOrder::where('cart_ref', $cartRef)->update([
                'charge_attempted_at' => now(),
            ]);

            $result = $this->gateway->charge(
                $dataDescriptor,
                $dataValue,
                // What is left after tokens, not the cart total. Charging the
                // total would bill the member twice for the same picks.
                $cardCents,
                $cartRef,
                // How the money is to be treated, which is not always the
                // purchase type: a PAW part-paid with tokens is captured.
                $hold ? 'PAW' : 'PREPAID',
                $memberRef,
                $this->describe($priced)
            );
        } else {
            // The wallet covered everything, so there is no card to charge
            // and no gateway call to make.
            $result = $this->paidByTokens();
        }

        // ------------------------------------------------------------------
        // Not every failure is a decline. Two of them mean we do not KNOW.
        //
        // 'unreachable' is a timeout or a dead connection; 'bad_response' is
        // a reply we could not parse. In both, the request may well have
        // reached Authorize.Net and the card may well have been charged - we
        // simply never heard. Writing those rows off as failed lost the money
        // outright: failed rows carry no transaction id, picks:reconcile-orders
        // only scans pending, and the webhook matches on transaction id, so
        // nothing downstream could ever find them again. The buyer had paid
        // and had nothing, and the only trace was a log line.
        //
        // So an unknown outcome stays PENDING. charge_attempted_at was
        // stamped before the call, which puts the row straight into
        // reconcile's "reached the gateway and was never recorded" list,
        // where it is looked up in the portal by cart_ref - the same string
        // we send as the invoice number.
        // ------------------------------------------------------------------
        $status_ = (string) ($result['status'] ?? '');
        $outcomeUnknown = ! $result['ok'] && in_array($status_, self::UNKNOWN_OUTCOME, true);
        $heldForReview = ! $result['ok'] && $status_ === 'held_for_review';

        // Both leave the row pending; they differ only in what resolves them.
        // An unknown outcome needs a person in the portal. A held one will
        // resolve itself when the reviewer decides, and the fraud.* webhook
        // carries that decision - it can match, because held transactions do
        // have a transaction id.
        $notSettled = $outcomeUnknown || $heldForReview;

        // A declined card leaves the tokens spent against a sale that never
        // happened. Hand them back before anything else.
        //
        // Only on a definite decline. When the outcome is unknown the order
        // is still live, so the tokens stay spent against it: handing them
        // back on a charge that did go through would give the member their
        // tokens AND their card debited. Whoever resolves the row in the
        // portal resolves the tokens with it.
        if (! $result['ok'] && ! $notSettled && $plan !== null) {
            $this->ledger->reverse($member, $plan, $cartRef, [
                'why' => 'card declined',
                'response_code' => $result['response_code'] ?? null,
            ]);
        }

        // 6. Record what happened against every row.
        $status = match (true) {
            $result['ok'] => $hold ? PicksOrder::STATUS_AUTHORIZED : PicksOrder::STATUS_CAPTURED,
            $notSettled => PicksOrder::STATUS_PENDING,
            default => PicksOrder::STATUS_FAILED,
        };

        // All rows or none. A cart charged once must not end up half recorded:
        // the paid-for rows that did not get written would stay pending, which
        // does not entitle anyone to anything, and the buyer would have paid
        // for picks they cannot see.
        DB::transaction(function () use ($rows, $status, $result, $hold) {
            foreach ($rows as $row) {
                $row->update([
                    'status' => $status,
                    'gateway_transaction_id' => $result['transaction_id'],
                    'gateway_auth_code' => $result['auth_code'],
                    'gateway_response_code' => $result['response_code'],
                    'gateway_message' => $result['message'],
                    'card_last4' => $result['card_last4'],
                    'card_brand' => $result['card_brand'],
                    'captured_at' => ($result['ok'] && ! $hold) ? now() : null,
                ]);
            }
        });

        if (! $result['ok']) {
            Log::warning('picks.checkout_failed', [
                'cart_ref' => $cartRef,
                'member_ref' => $memberRef,
                'status' => $result['status'],
                'total_cents' => $total,
            ]);

            if ($heldForReview) {
                // Said as the gateway says it. This one really may complete,
                // and usually within minutes.
                return $this->fail(
                    'payment_in_review',
                    'This payment is being reviewed by the card network. '
                    .'We will confirm as soon as it clears - please do not pay again. '
                    .'Reference '.$cartRef.'.',
                    ['cart_ref' => $cartRef, 'gateway_status' => $result['status']]
                );
            }

            if ($outcomeUnknown) {
                // Deliberately not "payment failed". We do not know that, and
                // telling someone their payment failed when their card may be
                // debited is the one answer guaranteed to be wrong half the
                // time. They are told it is unresolved and that nobody will
                // be charged twice, because the row is pending and reconcile
                // has it.
                return $this->fail(
                    'payment_unconfirmed',
                    'We could not confirm this payment with the card network. '
                    .'Do not try again yet - your order is being checked, and '
                    .'you will not be charged twice. Reference '.$cartRef.'.',
                    ['cart_ref' => $cartRef, 'gateway_status' => $result['status']]
                );
            }

            return $this->fail('payment_failed', $result['message'], [
                'cart_ref' => $cartRef,
                'gateway_status' => $result['status'],
            ]);
        }

        // Tell the experts side a sale happened, so capper commission counts
        // card orders. Card checkout bypassed this entirely at first, which
        // meant every card sale was invisible to the capper report — an
        // omission, not a decision.
        //
        // It runs after the charge, never before: a sale is only reported once
        // the money is actually authorised or taken. A failure here must not
        // undo a good payment, so it is caught and logged rather than thrown —
        // the buyer has paid and must get their picks either way.
        //
        // The ANSWER has to be kept, though, and for a while it was not. This
        // call does not throw on an upstream failure: it returns status false,
        // and the return value used to be discarded entirely. So an outage
        // left no log, no flag and nothing to retry — the sale was simply
        // missing from the capper report, with no way to find which ones. The
        // same hole was fixed one step later for settlements; this is the
        // sale's half of it.
        $reported = ['status' => false, 'message' => 'not attempted'];

        try {
            $reported = $this->catalogue->recordPurchases(array_map(static fn (PicksOrder $o): array => [
                'order_ref' => $o->order_ref,
                'pick_id' => $o->pick_id,
                'group_key' => $o->group_key,
                'purchase_type' => $o->purchase_type,
                'amount_cents' => $o->amount_cents,
                'capper_basis_cents' => $o->knownCapperBasisCents(),
                'currency' => $o->currency,
                'payment_ref' => (string) $o->gateway_transaction_id,
                'channel' => $o->channel,
                'play' => (string) $o->play,
                'rating_number' => (int) $o->rating_number,
                'rating_type' => (string) $o->rating_type,
                'bought_at' => (string) $o->bought_at,
            ], $rows), $memberRef);
        } catch (\Throwable $e) {
            $reported = ['status' => false, 'message' => $e->getMessage()];
        }

        if (! $reported['status']) {
            Log::error('picks.sale_reporting_failed', [
                'cart_ref' => $cartRef,
                'transaction_id' => $result['transaction_id'],
                'orders' => array_map(static fn (PicksOrder $o): string => (string) $o->order_ref, $rows),
                'message' => (string) $reported['message'],
            ]);
        }

        // Recorded on every row either way, so an unreported sale is findable
        // afterwards instead of being missing from a report nobody reconciles.
        //
        // meta is merged, never replaced: it already holds the delivery
        // snapshot, which is what the buyer is served and the record for a
        // grading dispute.
        //
        // Retrying is safe — record_purchase upstream is idempotent by
        // order_ref and answers duplicate:true — but it is not safe forever:
        // it returns 409 once the pick's lock time passes, so an unreported
        // sale has only until kickoff to be re-sent.
        // "Reported" is not the same as "the capper report knows".
        //
        // With PICKS_PURCHASE_API_ACTIVE off, recordPurchase stores the sale
        // locally and answers SUCCESS, because with upstream reporting off
        // nothing is owed. True as far as it goes — but a bare reported:true
        // would then claim the Experts app had been told, for every sale, in
        // exactly the configuration production runs in today. The ledger page
        // would show a screen full of green ticks for sales nobody upstream
        // has ever seen.
        //
        // So the mode is recorded alongside it. Keyed off the same config the
        // service itself branches on, so the two cannot drift.
        $saleNote = [
            'reported' => (bool) $reported['status'],
            'report_message' => (string) $reported['message'],
            'reported_at' => now('America/New_York')->toDateTimeString(),
            'mode' => config('picks.purchase_api_active') ? 'upstream' : 'local',
        ];

        foreach ($rows as $row) {
            $row->update([
                'meta' => array_merge((array) $row->meta, ['sale' => $saleNote]),
            ]);
        }

        return [
            'ok' => true,
            'code' => $hold ? 'authorized' : 'captured',
            'message' => $hold
                ? 'Card authorised. You are charged only if the play wins.'
                : 'Payment approved. Your plays are unlocked.',
            'data' => [
                'cart_ref' => $cartRef,
                'transaction_id' => $result['transaction_id'],
                'total_cents' => $total,
                'purchase_type' => $purchaseType,
                'card_last4' => $result['card_last4'],
                'card_brand' => $result['card_brand'],
                'orders' => array_map(static fn (PicksOrder $o): array => [
                    'order_ref' => $o->order_ref,
                    'pick_id' => $o->pick_id,
                    'group_key' => $o->group_key,
                    'amount_cents' => $o->amount_cents,
                    'status' => $o->status,
                ], $rows),
            ],
        ];
    }

    /**
     * May Pay After Win be charged to a card?
     *
     * Null means decide from the gateway: while cards are live and nothing
     * captures or voids the holds, the answer is no. Null, not '', because
     * env() turns "false" into boolean false, which casts to an empty string.
     */
    /**
     * The stored form of an attempt key.
     *
     * Normalised and trimmed so a stray space or case difference cannot make a
     * retry look like a new attempt. The dash separates the attempt from the
     * line number, and idempotency_key is 64 characters, so the key itself is
     * capped well inside that - a UUID is 36.
     */
    private function idempotencyPrefix(string $key): string
    {
        return substr(strtolower(trim($key)), 0, 48).'-';
    }

    /**
     * Answer a repeated attempt with what happened the first time.
     *
     * Rebuilt from the rows rather than cached: the rows ARE the record, and
     * they stay correct if the outcome moved on afterwards - a held payment
     * since approved, a charge since reconciled. A cached reply would answer
     * with a state that is no longer true.
     *
     * @param  \Illuminate\Support\Collection<int, PicksOrder>  $rows
     * @return array<string, mixed>
     */
    private function replay($rows): array
    {
        $first = $rows->first();
        $statuses = $rows->pluck('status')->unique();

        $paid = $statuses->every(fn (string $s): bool => in_array($s, [
            PicksOrder::STATUS_CAPTURED,
            PicksOrder::STATUS_AUTHORIZED,
        ], true));

        $pending = $statuses->contains(PicksOrder::STATUS_PENDING);

        $data = [
            'cart_ref' => (string) $first->cart_ref,
            'transaction_id' => $first->gateway_transaction_id,
            'total_cents' => (int) $rows->sum('amount_cents'),
            'purchase_type' => (string) $first->purchase_type,
            'card_last4' => $first->card_last4,
            'card_brand' => $first->card_brand,
            'replayed' => true,
            'orders' => $rows->map(static fn (PicksOrder $o): array => [
                'order_ref' => $o->order_ref,
                'pick_id' => $o->pick_id,
                'group_key' => $o->group_key,
                'amount_cents' => $o->amount_cents,
                'status' => $o->status,
            ])->all(),
        ];

        if ($paid) {
            $hold = $first->status === PicksOrder::STATUS_AUTHORIZED;

            return [
                'ok' => true,
                'code' => $hold ? 'authorized' : 'captured',
                'message' => $hold
                    ? 'Card authorised. You are charged only if the play wins.'
                    : 'Payment approved. Your plays are unlocked.',
                'data' => $data,
            ];
        }

        if ($pending) {
            return $this->fail(
                'payment_unconfirmed',
                'We are still confirming this payment. Please do not pay again. '
                .'Reference '.$first->cart_ref.'.',
                $data
            );
        }

        // Everything else - failed, voided, refunded - did not leave the buyer
        // with the picks, and the honest answer is the original one.
        return $this->fail(
            'payment_failed',
            (string) ($first->gateway_message ?: 'That payment did not go through.'),
            $data
        );
    }

    /**
     * May picks be paid for with tokens at all?
     *
     * Off by default and checked here rather than only at the edge, because
     * token checkout never touches the card gateway: with the gateway off it
     * would otherwise still take real money off members' wallets. Eric,
     * 2026-12-19.
     */
    private function tokenCheckoutAllowed(): bool
    {
        return (bool) config('picks.token_checkout_active', false);
    }

    protected function pawOnCardAllowed(): bool
    {
        $setting = config('picks.allow_paw_on_card');

        if ($setting !== null && $setting !== '') {
            return filter_var($setting, FILTER_VALIDATE_BOOLEAN);
        }

        return ! (bool) config('authorizenet.enabled');
    }

    /**
     * The delivery card as it stood when the buyer paid.
     *
     * @param  array<string, mixed>  $pick
     * @return array<string, mixed>
     */
    protected function snapshot(array $pick): array
    {
        return [
            'title' => (string) ($pick['title'] ?? ''),
            'line' => (string) ($pick['line'] ?? $pick['selection'] ?? ''),
            'sport' => (string) ($pick['sport'] ?? ''),
            'expert' => (string) ($pick['expert_name'] ?? ''),
            'expert_photo' => (string) ($pick['expert_photo'] ?? ''),
            'video_url' => (string) ($pick['video_url'] ?? ''),
            'stars' => (int) ($pick['rating_number'] ?? 0),
            'rating_type' => (string) ($pick['rating_type'] ?? ''),
            'analysis' => (string) ($pick['analysis'] ?? ''),
            'event_datetime' => (string) ($pick['event_datetime'] ?? ''),
        ];
    }

    /**
     * Server-owned, unguessable, and short enough for Authorize.Net's 20
     * character invoiceNumber limit.
     */
    /**
     * What the wallet would pay for this cart, without spending anything.
     *
     * The page needs this before it can ask for a card: a cart the wallet
     * covers outright should not show a card form at all, and one it covers
     * in part must say how much is still owed. Working that out in the
     * browser would mean a second implementation of the spend order, which
     * would disagree with this one the first time either changed.
     *
     * Prices through the same PriceAuthority as checkout, so a quote and the
     * charge that follows cannot name different numbers. A test asserts the
     * two agree for the same cart.
     *
     * @param  list<array<string, mixed>>  $items
     * @return array{ok: bool, code: string, message: string, data: array<string, mixed>}
     */
    public function quoteTokens(array $items, ?int $userId, array $tokenCaps = []): array
    {
        if (! $this->tokenCheckoutAllowed()) {
            return $this->fail(
                'token_checkout_disabled',
                'Paying with tokens is not available yet. Please use a card.'
            );
        }

        if ($items === []) {
            return $this->fail('empty_cart', 'Your cart is empty.');
        }

        $member = $userId !== null ? User::find($userId) : null;

        if ($member === null) {
            return $this->fail('tokens_need_an_account', 'Please sign in to pay with tokens.');
        }

        $lines = [];
        $total = 0;

        foreach ($items as $index => $item) {
            $quote = $this->prices->resolve(
                isset($item['pick_id']) && $item['pick_id'] !== null ? (string) $item['pick_id'] : null,
                isset($item['group_key']) ? (string) $item['group_key'] : null,
                strtoupper((string) ($item['purchase_type'] ?? 'PREPAID'))
            );

            if (! $quote['ok']) {
                // A quote does not reconcile the browser's claimed amount —
                // there is no charge to disagree with yet.
                return $this->fail(
                    'cart_changed',
                    'Some plays in your cart are no longer available. Please review your cart.'
                );
            }

            $total += $quote['amount_cents'];
            $lines[] = [
                'ref' => (string) $index,
                'amount_cents' => $quote['amount_cents'],
                'blue_eligible' => true,
            ];
        }

        $balances = $this->ledger->balances($member);
        $plan = $this->planner->plan($balances, $lines, $tokenCaps);

        return [
            'ok' => true,
            'code' => 'quote',
            'message' => 'Quote ready.',
            'data' => [
                'balances' => $balances,
                'tokens' => $plan->allTokens(),
                'tokens_total' => $plan->totalTokens(),
                'total_cents' => $total,
                'card_cents' => $plan->cardCents(),
                'needs_card' => $plan->needsCard(),
                // What the capper would earn on, so the page can be honest
                // about which tokens carry real value.
                'real_money_cents' => $plan->realMoneyCents(),
                'playbucks' => $plan->playbucks(),
            ],
        ];
    }

    /**
     * The funding split for every line of the cart, keyed by its position.
     *
     * Looked up by the ref the line was planned under rather than by
     * position in the plan, because the planner is free to reorder its lines
     * — it pays the ones blue cannot buy first. Zipping the two lists
     * positionally would quietly pay for the wrong pick with the wrong
     * tokens, and every total would still add up.
     *
     * @param  list<array<string, mixed>>  $priced
     * @return array<int,array<string,int>>
     */
    protected function fundingByIndex(?TokenSpendPlan $plan, array $priced): array
    {
        $out = [];

        if ($plan === null) {
            // No wallet in play: every cent of it is money.
            foreach ($priced as $index => $line) {
                $out[$index] = [
                    'cash_cents' => (int) $line['amount_cents'],
                    'tokens_green' => 0,
                    'tokens_yellow' => 0,
                    'tokens_blue' => 0,
                ];
            }

            return $out;
        }

        $byRef = [];
        foreach ($plan->lines() as $line) {
            $byRef[(string) $line['ref']] = $line;
        }

        foreach ($priced as $index => $line) {
            $planned = $byRef[(string) $index] ?? null;

            if ($planned === null) {
                // Cannot happen — the plan was built from this same cart —
                // but a missing split would silently record a free pick.
                throw new \RuntimeException("Cart line {$index} has no line in the spend plan.");
            }

            $tokens = $planned['tokens'] ?? [];
            $out[$index] = [
                'cash_cents' => (int) ($planned['card_cents'] ?? 0),
                'tokens_green' => (int) ($tokens[TokenColour::GREEN] ?? 0),
                'tokens_yellow' => (int) ($tokens[TokenColour::YELLOW] ?? 0),
                'tokens_blue' => (int) ($tokens[TokenColour::BLUE] ?? 0),
            ];
        }

        return $out;
    }

    /**
     * The stand-in for a gateway answer when the wallet paid for everything.
     *
     * Same shape as a real charge so the recording below does not have to
     * know which happened. There is no transaction id because there is no
     * transaction — nothing was sent to Authorize.Net, and inventing a
     * reference would put a row in the ledger that their portal cannot find.
     *
     * @return array<string,mixed>
     */
    protected function paidByTokens(): array
    {
        return [
            'ok' => true,
            'transaction_id' => null,
            'auth_code' => null,
            'response_code' => 'TOKENS',
            'message' => 'Paid with tokens.',
            'card_last4' => null,
            'card_brand' => null,
        ];
    }

    /**
     * The capper's id from a catalogue pick, or null.
     *
     * Deliberately does NOT fall back to a display name the way
     * PicksPageService does for its filter list. That fallback is fine for
     * deciding what to show; it is not fine here, because this value is what
     * a payout is keyed on. A name that stands in for an id is how one person
     * becomes several — the Romper table carries 38 spellings for about 15
     * people. Better a null that reports as unattributed than a string that
     * quietly splits someone's earnings in two.
     */
    protected function capperId(array $pick): ?string
    {
        $id = trim((string) ($pick['ecapper_id'] ?? ''));

        return $id === '' ? null : $id;
    }

    protected function reference(string $prefix): string
    {
        return $prefix.now('America/New_York')->format('ymdHis').strtoupper(Str::random(4));
    }

    /**
     * @param  list<array<string, mixed>>  $priced
     */
    protected function describe(array $priced): string
    {
        $count = count($priced);
        $first = (string) ($priced[0]['pick']['line'] ?? $priced[0]['pick']['selection'] ?? 'Play');

        return $count === 1 ? $first : $first.' +'.($count - 1).' more';
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array{ok: bool, code: string, message: string, data: array<string, mixed>}
     */
    protected function fail(string $code, string $message, array $data = []): array
    {
        return ['ok' => false, 'code' => $code, 'message' => $message, 'data' => $data];
    }
}
