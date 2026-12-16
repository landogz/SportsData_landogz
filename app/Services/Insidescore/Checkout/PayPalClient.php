<?php

namespace App\Services\Insidescore\Checkout;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class PayPalClient
{
    /** Every PayPal call gets a hard timeout so a slow PayPal never hangs a request. */
    private function http(): PendingRequest
    {
        return Http::timeout((int) config('services.paypal.timeout', 15))
            ->withOptions(['connect_timeout' => (int) config('services.paypal.connect_timeout', 5)]);
    }

    public function baseUrl(): string
    {
        $mode = strtolower((string) config('services.paypal.mode', 'sandbox'));

        return $mode === 'live'
            ? 'https://api-m.paypal.com'
            : 'https://api-m.sandbox.paypal.com';
    }

    public function accessToken(): string
    {
        $cacheKey = 'paypal_access_token_'.md5((string) config('services.paypal.client_id'));

        $cached = Cache::get($cacheKey);
        if (is_string($cached) && $cached !== '') {
            return $cached;
        }

        $clientId = (string) config('services.paypal.client_id');
        $secret = (string) config('services.paypal.secret');
        if ($clientId === '' || $secret === '') {
            throw new RuntimeException('PayPal credentials are not configured.');
        }

        $response = $this->http()->asForm()
            ->withBasicAuth($clientId, $secret)
            ->post($this->baseUrl().'/v1/oauth2/token', [
                'grant_type' => 'client_credentials',
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('PayPal token request failed.');
        }

        $token = (string) $response->json('access_token');
        $expiresIn = (int) $response->json('expires_in', 300);
        $ttl = max(60, $expiresIn - 60);
        Cache::put($cacheKey, $token, $ttl);

        return $token;
    }

    /**
     * @return array<string, mixed>
     */
    public function createOrder(string $amount, string $currency, string $reference, string $description, string $requestId): array
    {
        $payload = [
            'intent' => 'CAPTURE',
            'purchase_units' => [[
                'reference_id' => $reference,
                'description' => $description,
                'amount' => [
                    'currency_code' => strtoupper($currency),
                    'value' => number_format((float) $amount, 2, '.', ''),
                ],
            ]],
        ];

        $response = $this->http()->withToken($this->accessToken())
            ->withHeaders([
                'PayPal-Request-Id' => $requestId,
                'Content-Type' => 'application/json',
            ])
            ->post($this->baseUrl().'/v2/checkout/orders', $payload);

        if (! $response->successful()) {
            throw new RuntimeException('PayPal create order failed: '.$response->body());
        }

        return $response->json();
    }

    /**
     * @return array<string, mixed>
     */
    public function captureOrder(string $paypalOrderId): array
    {
        // Laravel 8 Http::post() requires array $data — use withBody for PayPal's {}.
        $response = $this->http()->withToken($this->accessToken())
            ->withBody('{}', 'application/json')
            ->post($this->baseUrl().'/v2/checkout/orders/'.rawurlencode($paypalOrderId).'/capture');

        if (! $response->successful()) {
            throw new RuntimeException('PayPal capture failed: '.$response->body());
        }

        $json = $response->json();
        if (! is_array($json)) {
            throw new RuntimeException('PayPal capture returned an empty body.');
        }

        return $json;
    }

    /**
     * Capture; if that fails (timeout, "already captured") ask PayPal for the order and return it
     * when the money was in fact taken. Otherwise rethrow the original error.
     *
     * @return array<string, mixed>
     */
    public function captureOrRecover(string $paypalOrderId): array
    {
        try {
            return $this->captureOrder($paypalOrderId);
        } catch (\Throwable $e) {
            try {
                $remote = $this->getOrder($paypalOrderId);
            } catch (\Throwable $ignored) {
                throw $e;
            }
            if (strtoupper((string) ($remote['status'] ?? '')) !== 'COMPLETED') {
                throw $e;
            }
            Log::warning('PayPal order recovered after capture error', [
                'paypal_order' => $paypalOrderId,
                'error' => $e->getMessage(),
            ]);

            return $remote;
        }
    }

    /**
     * Capture ids a webhook resource can point at: its own id (capture events) and the
     * capture in its "up" link (refund events, where the resource is the refund).
     *
     * @return list<string>
     */
    public function captureIds(array $resource): array
    {
        $ids = [(string) ($resource['id'] ?? '')];
        foreach ((array) ($resource['links'] ?? []) as $link) {
            if (($link['rel'] ?? '') === 'up' && preg_match('#/captures/([^/?]+)#', (string) ($link['href'] ?? ''), $m)) {
                $ids[] = $m[1];
            }
        }

        return array_values(array_unique(array_filter($ids, fn ($id) => $id !== '')));
    }

    /**
     * Fetch an order's current state (used to finish an order whose capture reply we never received).
     *
     * @return array<string, mixed>
     */
    public function getOrder(string $paypalOrderId): array
    {
        $response = $this->http()->withToken($this->accessToken())
            ->get($this->baseUrl().'/v2/checkout/orders/'.rawurlencode($paypalOrderId));

        $json = $response->json();
        if (! $response->successful() || ! is_array($json)) {
            throw new RuntimeException('PayPal order lookup failed: '.$response->body());
        }

        return $json;
    }

    /**
     * @param  array<string, string>  $headers
     */
    public function verifyWebhook(array $headers, string $rawBody): bool
    {
        $webhookId = (string) config('services.paypal.webhook_id');
        if ($webhookId === '') {
            return false;
        }

        $payload = [
            'auth_algo' => $headers['PAYPAL-AUTH-ALGO'] ?? $headers['Paypal-Auth-Algo'] ?? '',
            'cert_url' => $headers['PAYPAL-CERT-URL'] ?? $headers['Paypal-Cert-Url'] ?? '',
            'transmission_id' => $headers['PAYPAL-TRANSMISSION-ID'] ?? $headers['Paypal-Transmission-Id'] ?? '',
            'transmission_sig' => $headers['PAYPAL-TRANSMISSION-SIG'] ?? $headers['Paypal-Transmission-Sig'] ?? '',
            'transmission_time' => $headers['PAYPAL-TRANSMISSION-TIME'] ?? $headers['Paypal-Transmission-Time'] ?? '',
            'webhook_id' => $webhookId,
            'webhook_event' => json_decode($rawBody, true) ?: new \stdClass(),
        ];

        $response = $this->http()->withToken($this->accessToken())
            ->post($this->baseUrl().'/v1/notifications/verify-webhook-signature', $payload);

        if (! $response->successful()) {
            return false;
        }

        return strtoupper((string) $response->json('verification_status')) === 'SUCCESS';
    }
}
