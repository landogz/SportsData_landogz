<?php

namespace App\Services\Tokens;

use App\Models\Tokens\TokenLedgerEntry;
use App\Models\MemberOrder;
use App\Models\User;
use App\Repositories\MemberCenter\MemberCenterRepository;
use App\Services\Payments\AuthorizeNetGateway;
use App\Services\Payments\PayPalClient;
use App\Support\Tokens\TokenColour;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;

/**
 * Buying tokens with a card or with PayPal.
 *
 * The rule this class exists to enforce: no charge, no tokens. The balance is
 * money - one token is one dollar, Green counts toward what a capper is paid -
 * so granting it without taking payment is not a placeholder, it is a way to
 * mint money. Tokens are credited only after the gateway says it captured, and
 * in the same transaction as the order row that proves it.
 *
 * The price always comes from config here, never from the browser. A posted
 * amount would let the member name their own.
 */
class TokenPurchaseService
{
    public function __construct(
        protected AuthorizeNetGateway $gateway,
        protected TokenLedgerService $ledger,
        protected MemberCenterRepository $repository,
        protected PayPalClient $paypal
    ) {
    }

    /**
     * @return array<string, mixed>|null
     */
    public function pack(string $code): ?array
    {
        foreach ((array) config('member_center.token_packs', []) as $pack) {
            if (($pack['code'] ?? '') === $code) {
                return $pack;
            }
        }

        return null;
    }

    public function isReady(): bool
    {
        return $this->gateway->isReady();
    }

    public function payPalReady(): bool
    {
        return filled(config('services.paypal.client_id'))
            && filled(config('services.paypal.secret'));
    }

    /**
     * Price and contents of a pack, settled server-side.
     *
     * @return array{pack: array<string, mixed>, green: int, yellow: int, amount_cents: int}
     *
     * @throws InvalidArgumentException
     */
    private function terms(string $packCode): array
    {
        $pack = $this->pack($packCode);

        if ($pack === null) {
            throw new InvalidArgumentException('Unknown token pack.');
        }

        $green = (int) ($pack['tokens'] ?? 0);
        $yellow = (int) ($pack['bonus'] ?? 0);
        $amountCents = (int) round(((float) ($pack['price'] ?? 0)) * 100);

        if ($amountCents <= 0 || $green <= 0) {
            throw new InvalidArgumentException('That pack is not for sale.');
        }

        return ['pack' => $pack, 'green' => $green, 'yellow' => $yellow, 'amount_cents' => $amountCents];
    }

    /**
     * Charge for a pack, then credit the tokens it buys.
     *
     * @return array<string, mixed>
     *
     * @throws InvalidArgumentException  unknown pack
     * @throws RuntimeException          gateway off, or the card was refused
     */
    public function purchase(
        User $user,
        string $packCode,
        string $dataDescriptor,
        string $dataValue
    ): array {
        ['pack' => $pack, 'green' => $green, 'yellow' => $yellow, 'amount_cents' => $amountCents]
            = $this->terms($packCode);

        if (! $this->gateway->isReady()) {
            // Refusing beats falling back to a free grant: the old placeholder
            // path is exactly the hole this class closes.
            throw new RuntimeException('Card payments are not available right now.');
        }

        $orderRef = 'TOK-' . strtoupper(Str::random(10));

        // ------------------------------------------------------------------
        // The order is written BEFORE the card is touched.
        //
        // Raised by Eric, 2026-12-19: the charge used to run first and the
        // order was created only on success, inside creditPack(). If anything
        // failed in between - a database error, a dropped connection, the
        // process dying - the card had been charged and there was no row
        // anywhere naming the member, the pack or the reference. Nothing to
        // trace, nothing to refund against.
        //
        // Same rule the picks checkout already follows: a record that the
        // gateway is about to be called, written before calling it. A pending
        // row with no charge behind it is litter; a charge with no row is
        // somebody's money.
        // ------------------------------------------------------------------
        $pendingOrder = $this->repository->createOrder([
            'user_id' => $user->id,
            'kind' => 'token',
            'plan_code' => $packCode,
            'label' => ($pack['name'] ?? 'Token pack') . ' (' . $green
                . ($yellow ? '+' . $yellow . ' bonus' : '') . ' tokens)',
            'amount' => $amountCents / 100,
            'status' => 'pending',
            'meta' => [
                'tokens' => $green,
                'bonus' => $yellow,
                'order_ref' => $orderRef,
                'gateway' => 'authorizenet',
                'charge_attempted_at' => now()->toIso8601String(),
            ],
        ]);

        $result = $this->gateway->charge(
            $dataDescriptor,
            $dataValue,
            $amountCents,
            $orderRef,
            'PREPAID',
            (string) $user->id,
            ($pack['name'] ?? 'Token pack') . ' - ' . $green . ' green'
                . ($yellow ? ' + ' . $yellow . ' yellow' : '')
        );

        if (! ($result['ok'] ?? false)) {
            $status = (string) ($result['status'] ?? '');

            // A decline is final, so the row is closed. An unresolved or held
            // outcome is NOT: the card may have been charged, or may be about
            // to be, so the row stays pending with the reason on it for
            // somebody to settle against the portal. Same distinction the
            // picks checkout makes.
            $settled = ! in_array($status, ['unreachable', 'bad_response', 'held_for_review'], true);

            $pendingOrder->update([
                'status' => $settled ? 'failed' : 'pending',
                'meta' => array_merge((array) $pendingOrder->meta, [
                    'gateway_status' => $status,
                    'response_code' => $result['response_code'] ?? null,
                    'transaction_id' => $result['transaction_id'] ?? null,
                    'failed_at' => $settled ? now()->toIso8601String() : null,
                ]),
            ]);

            Log::warning('Token pack charge refused', [
                'user_id' => $user->id,
                'pack' => $packCode,
                'order_ref' => $orderRef,
                'order_uuid' => $pendingOrder->uuid,
                'gateway_status' => $status,
                'response_code' => $result['response_code'] ?? null,
                'left_pending' => ! $settled,
            ]);

            throw new RuntimeException($result['message'] ?: 'The card was declined.');
        }

        return $this->creditPack($user, $packCode, $pack, $green, $yellow, $amountCents, $orderRef, $pendingOrder, [
            'gateway' => 'authorizenet',
            'transaction_id' => $result['transaction_id'] ?? null,
            'auth_code' => $result['auth_code'] ?? null,
            'card_brand' => $result['card_brand'] ?? null,
            'card_last4' => $result['card_last4'] ?? null,
        ]);
    }

    /**
     * Record the order and credit the tokens, in one transaction.
     *
     * Shared by every payment method: whatever took the money, the tokens are
     * written the same way, through the ledger rather than a bare column
     * update. An acquisition that skips the ledger makes reconcile() report a
     * mismatch forever after.
     *
     * @param  array<string, mixed>  $pack
     * @param  array<string, mixed>  $gatewayMeta
     * @return array<string, mixed>
     */
    private function creditPack(
        User $user,
        string $packCode,
        array $pack,
        int $green,
        int $yellow,
        int $amountCents,
        string $orderRef,
        ?MemberOrder $existing,
        array $gatewayMeta
    ): array {
        return DB::transaction(function () use (
            $user, $packCode, $pack, $green, $yellow, $amountCents, $orderRef, $existing, $gatewayMeta
        ) {
            $attributes = [
                'user_id' => $user->id,
                'kind' => 'token',
                'plan_code' => $packCode,
                'label' => ($pack['name'] ?? 'Token pack') . ' (' . $green
                    . ($yellow ? '+' . $yellow . ' bonus' : '') . ' tokens)',
                'amount' => $amountCents / 100,
                'status' => 'paid',
                'meta' => array_merge([
                    'tokens' => $green,
                    'bonus' => $yellow,
                    'order_ref' => $orderRef,
                ], $gatewayMeta),
            ];

            // The card path writes its order before charging, so there is one
            // to settle. PayPal has already captured by the time it gets here
            // and passes null, so one is created. Either way exactly one row
            // ends up paid - never two for the same purchase.
            if ($existing !== null) {
                $existing->update([
                    'status' => 'paid',
                    'meta' => array_merge((array) $existing->meta, $attributes['meta']),
                ]);
                // No fresh() - update() has already filled the attributes,
                // and the only thing read from here is the id.
                $order = $existing;
            } else {
                $order = $this->repository->createOrder($attributes);
            }

            $meta = [
                'pack' => $packCode,
                'order_ref' => $orderRef,
                'amount_cents' => $amountCents,
                'gateway' => $gatewayMeta['gateway'] ?? null,
                'transaction_id' => $gatewayMeta['transaction_id'] ?? null,
            ];

            $this->ledger->credit(
                $user,
                TokenColour::GREEN,
                $green,
                TokenLedgerService::REASON_ACQUIRE,
                $orderRef,
                $user->id,
                $meta
            );

            if ($yellow > 0) {
                $this->ledger->credit(
                    $user,
                    TokenColour::YELLOW,
                    $yellow,
                    TokenLedgerService::REASON_ACQUIRE,
                    $orderRef,
                    $user->id,
                    $meta
                );
            }

            $balances = $this->ledger->balances($user->fresh());

            return [
                'order_id' => $order->id ?? null,
                'order_ref' => $orderRef,
                'transaction_id' => $gatewayMeta['transaction_id'] ?? null,
                'card_brand' => $gatewayMeta['card_brand'] ?? null,
                'card_last4' => $gatewayMeta['card_last4'] ?? null,
                'amount_cents' => $amountCents,
                'credited' => ['green' => $green, 'yellow' => $yellow],
                'tokens' => [
                    'purchased' => $balances[TokenColour::GREEN] ?? 0,
                    'bonus' => $balances[TokenColour::YELLOW] ?? 0,
                    'makeup' => $balances[TokenColour::BLUE] ?? 0,
                    'total' => array_sum($balances),
                ],
                'message' => 'Added ' . $green . ' green'
                    . ($yellow ? ' and ' . $yellow . ' yellow bonus' : '') . ' tokens.',
            ];
        });
    }

    /**
     * Start a PayPal order for a pack. No tokens are credited here.
     *
     * The amount is read from config and sent to PayPal by us, so the browser
     * never names a price. What comes back is only an intent to pay - the
     * member has not approved anything yet.
     *
     * @return array{paypal_order_id: string, order_ref: string, amount_cents: int}
     *
     * @throws InvalidArgumentException  unknown pack
     * @throws RuntimeException          PayPal not configured, or it refused
     */
    public function beginPayPal(User $user, string $packCode): array
    {
        ['pack' => $pack, 'green' => $green, 'yellow' => $yellow, 'amount_cents' => $amountCents]
            = $this->terms($packCode);

        if (! $this->payPalReady()) {
            throw new RuntimeException('PayPal is not available right now.');
        }

        $orderRef = 'TOK-' . strtoupper(Str::random(10));

        $order = $this->paypal->createOrder(
            number_format($amountCents / 100, 2, '.', ''),
            'USD',
            $orderRef,
            ($pack['name'] ?? 'Token pack') . ' - ' . $green . ' green'
                . ($yellow ? ' + ' . $yellow . ' yellow' : ''),
            // Idempotency key for PayPal's side: a retried create returns the
            // same order instead of opening a second one.
            $orderRef
        );

        $paypalOrderId = (string) ($order['id'] ?? '');

        if ($paypalOrderId === '') {
            throw new RuntimeException('PayPal did not return an order.');
        }

        return [
            'paypal_order_id' => $paypalOrderId,
            'order_ref' => $orderRef,
            'amount_cents' => $amountCents,
        ];
    }

    /**
     * Capture an approved PayPal order and credit the pack it paid for.
     *
     * Three things are checked before a single token is written, because the
     * browser supplies the order id and could supply someone else's, an old
     * one, or the same one twice:
     *
     *   1. PayPal says the capture COMPLETED;
     *   2. the captured amount equals this pack's price to the cent - an
     *      approval for a cheaper pack must not buy a dearer one;
     *   3. no ledger entry already exists for this PayPal order.
     *
     * The user row is locked for the duration, so two captures arriving at
     * once cannot both pass check 3 and credit twice.
     *
     * @return array<string, mixed>
     *
     * @throws InvalidArgumentException  unknown pack
     * @throws RuntimeException          not configured, not completed, wrong amount
     */
    public function completePayPal(User $user, string $packCode, string $paypalOrderId): array
    {
        ['pack' => $pack, 'green' => $green, 'yellow' => $yellow, 'amount_cents' => $amountCents]
            = $this->terms($packCode);

        if (! $this->payPalReady()) {
            throw new RuntimeException('PayPal is not available right now.');
        }

        $paypalOrderId = trim($paypalOrderId);

        if ($paypalOrderId === '') {
            throw new InvalidArgumentException('Missing PayPal order.');
        }

        $ref = 'PP-' . $paypalOrderId;

        if ($this->alreadyCredited($ref)) {
            throw new RuntimeException('That PayPal payment has already been credited.');
        }

        $capture = $this->paypal->captureOrder($paypalOrderId);

        $status = strtoupper((string) ($capture['status'] ?? ''));

        if ($status !== 'COMPLETED') {
            Log::warning('Token pack PayPal capture not completed', [
                'user_id' => $user->id,
                'pack' => $packCode,
                'paypal_order_id' => $paypalOrderId,
                'status' => $status,
            ]);

            throw new RuntimeException('PayPal did not complete the payment.');
        }

        $paid = data_get($capture, 'purchase_units.0.payments.captures.0.amount');
        $paidCents = (int) round(((float) ($paid['value'] ?? 0)) * 100);
        $currency = strtoupper((string) ($paid['currency_code'] ?? ''));

        if ($paidCents !== $amountCents || $currency !== 'USD') {
            // Approving $10 must never credit the $100 pack. This is the check
            // that stops a swapped pack_code on the capture call.
            Log::error('Token pack PayPal amount mismatch', [
                'user_id' => $user->id,
                'pack' => $packCode,
                'paypal_order_id' => $paypalOrderId,
                'expected_cents' => $amountCents,
                'paid_cents' => $paidCents,
                'currency' => $currency,
            ]);

            throw new RuntimeException('The PayPal payment did not match this pack.');
        }

        $transactionId = (string) data_get($capture, 'purchase_units.0.payments.captures.0.id', '');

        return DB::transaction(function () use (
            $user, $packCode, $pack, $green, $yellow, $amountCents, $ref, $paypalOrderId, $transactionId
        ) {
            // Serialises concurrent captures for this member, so the
            // already-credited check below cannot be passed by two at once.
            User::whereKey($user->id)->lockForUpdate()->first();

            if ($this->alreadyCredited($ref)) {
                throw new RuntimeException('That PayPal payment has already been credited.');
            }

            return $this->creditPack($user, $packCode, $pack, $green, $yellow, $amountCents, $ref, null, [
                'gateway' => 'paypal',
                'transaction_id' => $transactionId !== '' ? $transactionId : null,
                'paypal_order_id' => $paypalOrderId,
            ]);
        });
    }

    /**
     * Has this payment already bought tokens?
     *
     * Keyed on the ledger rather than the order row: the ledger is what the
     * balance is built from, so it is the thing that must not gain a second
     * entry for one payment.
     */
    private function alreadyCredited(string $ref): bool
    {
        return TokenLedgerEntry::where('ref', $ref)->exists();
    }
}