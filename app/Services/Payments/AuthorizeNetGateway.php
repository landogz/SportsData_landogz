<?php

namespace App\Services\Payments;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Authorize.Net, the only part of the app that talks to the gateway.
 *
 * Card data never reaches here. Accept.js tokenises the card in the customer's
 * browser against the Public Client Key and hands back an opaque token that is
 * single-use and worthless to anyone else. This class sends that token. If a
 * raw card number ever appears in a call to this class, something upstream is
 * wrong and the PCI scope of the whole application has just changed.
 *
 * Two ways to take money, matching Marc's two products:
 *
 *   PREPAID  authCaptureTransaction  — charged immediately
 *   PAW      authOnlyTransaction     — a hold, like a hotel or a fuel pump;
 *                                      captured after the pick grades a win,
 *                                      voided on a loss
 *
 * A void is not a refund. Voiding an uncaptured hold moves no money and does
 * not count toward the refund ratio an acquirer watches, which is why PAW is
 * the safer product of the two. It is not free, though — Authorize.Net bills
 * its per-transaction fee on charges, refunds, voids and declines alike, so a
 * released hold still costs a dime.
 */
class AuthorizeNetGateway
{
    /** Authorize.Net responseCode values. */
    public const APPROVED = '1';

    public const DECLINED = '2';

    public const ERROR = '3';

    public const HELD = '4';

    /**
     * Charge a tokenised card.
     *
     * @param  string  $dataDescriptor  from Accept.js
     * @param  string  $dataValue  from Accept.js — single use, expires in ~15 min
     * @param  int  $amountCents  from PriceAuthority, never from the browser
     * @param  string  $purchaseType  PREPAID (capture now) or PAW (hold only)
     * @return array{ok: bool, status: string, transaction_id: ?string, auth_code: ?string,
     *               response_code: ?string, message: string, card_last4: ?string,
     *               card_brand: ?string, raw: array<string, mixed>}
     */
    public function charge(
        string $dataDescriptor,
        string $dataValue,
        int $amountCents,
        string $orderRef,
        string $purchaseType = 'PREPAID',
        ?string $customerId = null,
        string $description = ''
    ): array {
        $hold = strtoupper($purchaseType) === 'PAW';

        $transaction = [
            'transactionType' => $hold ? 'authOnlyTransaction' : 'authCaptureTransaction',
            'amount' => $this->money($amountCents),
            'payment' => [
                'opaqueData' => [
                    'dataDescriptor' => $dataDescriptor,
                    'dataValue' => $dataValue,
                ],
            ],
            // Shows in the portal and on the customer's statement line.
            // Authorize.Net truncates invoiceNumber at 20 characters.
            'order' => array_filter([
                'invoiceNumber' => substr($orderRef, 0, 20),
                'description' => substr($description, 0, 255) ?: null,
            ]),
        ];

        if ($customerId !== null && $customerId !== '') {
            $transaction['customer'] = ['id' => substr($customerId, 0, 20)];
        }

        return $this->send('createTransactionRequest', [
            'refId' => substr($orderRef, 0, 20),
            'transactionRequest' => $transaction,
        ], ['order_ref' => $orderRef, 'amount_cents' => $amountCents]);
    }

    /**
     * Capture a hold placed earlier by a PAW charge — the pick won.
     *
     * Capturing less than the authorised amount is allowed; capturing more is
     * not, so the caller must not raise the price after the hold.
     *
     * Card networks let issuers release a hold after a few days, so a pick that
     * takes longer than that to grade may fail here and need a fresh charge.
     */
    public function capture(string $transactionId, ?int $amountCents = null): array
    {
        $transaction = [
            'transactionType' => 'priorAuthCaptureTransaction',
            'refTransId' => $transactionId,
        ];

        if ($amountCents !== null) {
            $transaction['amount'] = $this->money($amountCents);
        }

        return $this->send('createTransactionRequest', [
            'transactionRequest' => $transaction,
        ], ['transaction_id' => $transactionId]);
    }

    /**
     * Release a hold without taking anything — the pick lost, under Marc's
     * "pay only after you win" rule. The customer is never charged and no
     * refund appears anywhere.
     */
    public function void(string $transactionId): array
    {
        return $this->send('createTransactionRequest', [
            'transactionRequest' => [
                'transactionType' => 'voidTransaction',
                'refTransId' => $transactionId,
            ],
        ], ['transaction_id' => $transactionId]);
    }

    /**
     * True when the gateway is configured well enough to be used at all.
     * Checked before a charge so a misconfiguration fails loudly up front
     * rather than as a confusing decline.
     */
    public function isReady(): bool
    {
        return (bool) config('authorizenet.enabled')
            && config('authorizenet.login_id') !== ''
            && config('authorizenet.transaction_key') !== '';
    }

    /**
     * Integers in, decimal string out. Money is never a float: 0.1 + 0.2 is
     * not 0.3 in binary floating point, and a gateway will reject or mis-bill
     * the difference.
     */
    protected function money(int $cents): string
    {
        return number_format($cents / 100, 2, '.', '');
    }

    /**
     * @param  array<string, mixed>  $body
     * @param  array<string, mixed>  $context  logged on failure; never card data
     * @return array<string, mixed>
     */
    protected function send(string $operation, array $body, array $context = []): array
    {
        if (! $this->isReady()) {
            Log::error('anet.not_configured', $context);

            return $this->failure('not_configured', 'Card payment is not configured.');
        }

        $env = (string) config('authorizenet.env', 'sandbox');
        $url = config("authorizenet.endpoints.{$env}.api");

        $payload = [$operation => array_merge([
            'merchantAuthentication' => [
                'name' => config('authorizenet.login_id'),
                'transactionKey' => config('authorizenet.transaction_key'),
            ],
        ], $body)];

        try {
            $response = Http::timeout((int) config('authorizenet.timeout', 15))
                ->withHeaders(['Content-Type' => 'application/json'])
                ->send('POST', $url, ['body' => json_encode($payload, JSON_UNESCAPED_SLASHES)]);
        } catch (\Throwable $e) {
            // Network failure. We do NOT know whether the charge landed, so the
            // caller must treat this as unresolved rather than as a decline.
            Log::error('anet.transport_failed', $context + ['error' => $e->getMessage()]);

            return $this->failure('unreachable', 'We could not reach the card network. Please try again.');
        }

        // Authorize.Net prefixes its JSON with a UTF-8 BOM, which json_decode
        // rejects. Strip it before parsing — this bites every integration once.
        $json = json_decode(preg_replace('/^\xEF\xBB\xBF/', '', (string) $response->body()), true);

        if (! is_array($json)) {
            Log::error('anet.unparseable_response', $context + ['http' => $response->status()]);

            return $this->failure('bad_response', 'The card network returned something we could not read.');
        }

        return $this->interpret($json, $context);
    }

    /**
     * @param  array<string, mixed>  $json
     * @param  array<string, mixed>  $context
     * @return array<string, mixed>
     */
    protected function interpret(array $json, array $context): array
    {
        $tx = $json['transactionResponse'] ?? [];
        $code = isset($tx['responseCode']) ? (string) $tx['responseCode'] : null;

        // An account-level failure (bad credentials, malformed request) carries
        // no transactionResponse at all.
        if ($code === null) {
            $message = $json['messages']['message'][0] ?? [];
            Log::error('anet.request_rejected', $context + [
                'code' => $message['code'] ?? null,
                'text' => $message['text'] ?? null,
            ]);

            return $this->failure(
                'rejected',
                'We could not process that card. Please try again or use another card.',
                $json
            );
        }

        $approved = $code === self::APPROVED;
        $status = match ($code) {
            self::APPROVED => 'approved',
            self::DECLINED => 'declined',
            self::HELD => 'held_for_review',
            default => 'error',
        };

        if (! $approved) {
            // A decline is the customer's bank saying no. It is normal, not an
            // exception, so it logs at warning and never surfaces the gateway's
            // own wording — which can leak more than the cardholder should see.
            Log::warning('anet.not_approved', $context + [
                'response_code' => $code,
                'reason' => $tx['errors'][0]['errorCode'] ?? null,
            ]);
        }

        return [
            'ok' => $approved,
            'status' => $status,
            'transaction_id' => isset($tx['transId']) ? (string) $tx['transId'] : null,
            'auth_code' => isset($tx['authCode']) ? (string) $tx['authCode'] : null,
            'response_code' => $code,
            'message' => $approved
                ? 'Approved.'
                : $this->customerMessage($status),
            // Safe to keep: the last four and the brand. Nothing else.
            'card_last4' => isset($tx['accountNumber'])
                ? substr((string) $tx['accountNumber'], -4)
                : null,
            'card_brand' => isset($tx['accountType']) ? (string) $tx['accountType'] : null,
            'raw' => $json,
        ];
    }

    protected function customerMessage(string $status): string
    {
        return match ($status) {
            'declined' => 'Your card was declined. Please try another card.',
            'held_for_review' => 'This payment is being reviewed. We will confirm shortly.',
            default => 'We could not process that card. Please try again.',
        };
    }

    /**
     * @param  array<string, mixed>  $raw
     * @return array<string, mixed>
     */
    protected function failure(string $status, string $message, array $raw = []): array
    {
        return [
            'ok' => false,
            'status' => $status,
            'transaction_id' => null,
            'auth_code' => null,
            'response_code' => null,
            'message' => $message,
            'card_last4' => null,
            'card_brand' => null,
            'raw' => $raw,
        ];
    }
}
