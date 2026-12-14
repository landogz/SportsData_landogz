<?php

namespace App\Services\Picks;

use App\Models\Picks\PicksOrder;
use App\Services\Payments\AuthorizeNetGateway;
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
    public function __construct(
        protected PriceAuthority $prices,
        protected AuthorizeNetGateway $gateway,
        protected StorefrontCatalogueService $catalogue
    ) {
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
        string $channel = 'card'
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
        if ($purchaseType === 'PAW' && ! $this->pawOnCardAllowed()) {
            return $this->fail(
                'paw_card_unavailable',
                'Pay After Win cannot be paid by card yet. Please use Pre-Paid for now.'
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

        // 2. Pending rows first, so a lost response still leaves a trail.
        $cartRef = $this->reference('C');
        $rows = DB::transaction(function () use ($priced, $cartRef, $memberRef, $userId, $purchaseType, $channel) {
            $created = [];
            foreach ($priced as $line) {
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
                    // This path takes cards only, so every cent of it is
                    // money. Left unrecorded it would read as "nothing came
                    // in", and the capper would be paid nothing for a sale
                    // that paid in full. The token columns stay at zero until
                    // a wallet checkout writes them.
                    'cash_cents' => $line['amount_cents'],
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
        PicksOrder::where('cart_ref', $cartRef)->update([
            'charge_attempted_at' => now(),
        ]);

        // 3. One charge for the cart.
        $result = $this->gateway->charge(
            $dataDescriptor,
            $dataValue,
            $total,
            $cartRef,
            $purchaseType,
            $memberRef,
            $this->describe($priced)
        );

        // 4. Record what happened against every row.
        $hold = $purchaseType === 'PAW';
        $status = $result['ok']
            ? ($hold ? PicksOrder::STATUS_AUTHORIZED : PicksOrder::STATUS_CAPTURED)
            : PicksOrder::STATUS_FAILED;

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
