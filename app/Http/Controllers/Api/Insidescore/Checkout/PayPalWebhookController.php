<?php

namespace App\Http\Controllers\Api\Insidescore\Checkout;

use App\Http\Controllers\Controller;
use App\Services\Insidescore\Checkout\CheckoutService;
use App\Services\Insidescore\Checkout\PayPalClient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class PayPalWebhookController extends Controller
{
    public function __construct(
        protected PayPalClient $paypal,
        protected CheckoutService $checkout
    ) {
    }

    public function handle(Request $request): JsonResponse
    {
        $raw = $request->getContent();
        $headers = [];
        foreach ($request->headers->all() as $key => $values) {
            $headers[strtoupper(str_replace('_', '-', $key))] = $values[0] ?? '';
        }
        // Normalize common PayPal header names
        foreach ([
            'PAYPAL-AUTH-ALGO',
            'PAYPAL-CERT-URL',
            'PAYPAL-TRANSMISSION-ID',
            'PAYPAL-TRANSMISSION-SIG',
            'PAYPAL-TRANSMISSION-TIME',
        ] as $name) {
            if (empty($headers[$name]) && $request->headers->has($name)) {
                $headers[$name] = (string) $request->headers->get($name);
            }
        }

        if (! $this->paypal->verifyWebhook($headers, $raw)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid webhook signature.',
            ], 400);
        }

        $event = json_decode($raw, true);
        if (! is_array($event)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid payload.',
            ], 400);
        }

        try {
            $this->checkout->handleWebhook($event);
        } catch (Throwable $e) {
            report($e);
        }

        return response()->json([
            'status' => true,
            'message' => 'Webhook received.',
        ]);
    }
}
