<?php

namespace App\Services\Insidescore\Checkout;

use App\Models\InsidescoreCheckoutOrder;
use App\Models\InmateFacility;
use App\Models\User;
use App\Repositories\Insidescore\Checkout\CheckoutOrderRepository;
use App\Services\InmateAccounts\InmateAccountRenewalService;
use App\Services\Payments\PayPalClient;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use RuntimeException;

class CheckoutService
{
    public function __construct(
        protected CheckoutPricingService $pricing,
        protected CheckoutOrderRepository $orders,
        protected PayPalClient $paypal,
        protected InmateAccountRenewalService $renewals
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function options(?User $user): array
    {
        $memberships = array_values(config('insidescore_checkout.memberships', []));
        $packages = array_values(array_map(function (array $p) {
            return [
                'code' => $p['code'],
                'label' => $p['label'],
                'price' => (float) $p['price'],
                'member_price' => isset($p['member_price']) ? (float) $p['member_price'] : null,
                'vip_price' => isset($p['vip_price']) ? (float) $p['vip_price'] : null,
                'days' => (int) $p['days'],
            ];
        }, config('insidescore_checkout.packages', [])));

        $facilities = $this->orders->facilities()->map(fn (InmateFacility $f) => [
            'id' => $f->id,
            'name' => $f->name,
        ])->values()->all();

        return [
            'memberships' => $memberships,
            'packages' => $packages,
            'currency' => config('insidescore_checkout.currency', 'USD'),
            'facilities' => $facilities,
            'active_membership' => $user ? $this->orders->activeMembershipCodeForUser((int) $user->id) : null,
            'paypal_client_id' => (string) config('services.paypal.client_id'),
            'paypal_mode' => (string) config('services.paypal.mode', 'sandbox'),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function quote(?string $membership, ?string $package, ?User $user): array
    {
        return $this->pricing->quote($membership, $package, $user);
    }

    /**
     * @param  array{membership_code?:?string,package_code?:?string,inmate_number:string,inmate_name:string,inmate_facility_id?:?int}  $input
     * @return array<string, mixed>
     */
    public function createOrder(User $user, array $input): array
    {
        $quote = $this->pricing->quote(
            $input['membership_code'] ?? null,
            $input['package_code'] ?? null,
            $user
        );

        $uuid = (string) \Illuminate\Support\Str::uuid();
        $membershipExpires = null;
        if ($quote['membership_code'] && $quote['membership_days'] > 0) {
            // InsideScore Member/VIP clock only (inmate package rates) — not users.subscription_*.
            $base = Carbon::now();
            $activeTier = $this->orders->activeMembershipCodeForUser((int) $user->id);
            if ($activeTier) {
                $latest = \App\Models\InsidescoreCheckoutOrder::query()
                    ->where('user_id', $user->id)
                    ->whereNotNull('membership_code')
                    ->where('membership_expires_at', '>', now())
                    ->orderByDesc('membership_expires_at')
                    ->value('membership_expires_at');
                if ($latest) {
                    $base = Carbon::parse($latest);
                }
            }
            $membershipExpires = $base->copy()->addDays((int) $quote['membership_days']);
        }

        $inmateNumber = trim((string) ($input['inmate_number'] ?? ''));
        $inmateName = trim((string) ($input['inmate_name'] ?? ''));
        if ($inmateNumber === '' && $inmateName === '') {
            $inmateName = 'General donation pool';
        }

        $order = $this->orders->create([
            'uuid' => $uuid,
            'user_id' => $user->id,
            'inmate_number' => $inmateNumber,
            'inmate_name' => $inmateName,
            'inmate_facility_id' => $input['inmate_facility_id'] ?? null,
            'membership_code' => $quote['membership_code'],
            'package_code' => $quote['package_code'],
            'amount' => $quote['total'],
            'currency' => $quote['currency'],
            'status' => 'created',
            'membership_expires_at' => $membershipExpires,
        ]);

        $description = collect($quote['line_items'])->pluck('label')->implode(' + ');
        $paypal = $this->paypal->createOrder(
            (string) $quote['total'],
            $quote['currency'],
            $uuid,
            'InsideScore: '.$description,
            'isc-'.$uuid
        );

        $paypalOrderId = (string) ($paypal['id'] ?? '');
        if ($paypalOrderId === '') {
            $order->status = 'failed';
            $order->save();
            throw new RuntimeException('PayPal did not return an order id.');
        }

        $order->paypal_order_id = $paypalOrderId;
        $order->save();

        return $this->orderPayload($order->fresh(), $quote);
    }

    /**
     * @return array<string, mixed>
     */
    public function capture(User $user, string $uuid): array
    {
        return DB::transaction(function () use ($user, $uuid) {
            $found = $this->orders->findByUuidForUser($uuid, (int) $user->id);
            if (! $found) {
                throw new InvalidArgumentException('Order not found.');
            }

            $order = $this->orders->lockById((int) $found->id);
            if (! $order) {
                throw new InvalidArgumentException('Order not found.');
            }

            if (in_array($order->status, ['paid', 'activated', 'needs_review', 'donation'], true)) {
                return $this->orderPayload($order);
            }

            if ($order->status === 'failed' || $order->status === 'refunded') {
                throw new RuntimeException('This order cannot be captured.');
            }

            if (! $order->paypal_order_id) {
                throw new RuntimeException('Missing PayPal order id.');
            }

            $capture = $this->paypal->captureOrRecover((string) $order->paypal_order_id);
            $this->applyCaptureResult($order, $capture);

            return $this->orderPayload($order->fresh());
        });
    }

    /**
     * @param  array<string, mixed>  $event
     */
    public function handleWebhook(array $event): void
    {
        $eventType = (string) ($event['event_type'] ?? '');
        $resource = is_array($event['resource'] ?? null) ? $event['resource'] : [];

        if ($eventType === 'PAYMENT.CAPTURE.COMPLETED') {
            $captureId = (string) ($resource['id'] ?? '');
            $paypalOrderId = (string) data_get($resource, 'supplementary_data.related_ids.order_id', '');
            $order = null;
            if ($captureId !== '') {
                $order = $this->orders->findByPaypalCaptureId($captureId);
            }
            if (! $order && $paypalOrderId !== '') {
                $order = $this->orders->findByPaypalOrderId($paypalOrderId);
            }
            if (! $order) {
                return;
            }

            DB::transaction(function () use ($order, $resource) {
                $locked = $this->orders->lockById((int) $order->id);
                if (! $locked || in_array($locked->status, ['paid', 'activated', 'needs_review', 'donation'], true)) {
                    return;
                }
                $this->applyCaptureResult($locked, [
                    'status' => 'COMPLETED',
                    'purchase_units' => [[
                        'payments' => [
                            'captures' => [[
                                'id' => $resource['id'] ?? null,
                                'status' => $resource['status'] ?? 'COMPLETED',
                                'amount' => $resource['amount'] ?? null,
                            ]],
                        ],
                    ]],
                ]);
            });

            return;
        }

        if ($eventType === 'PAYMENT.CAPTURE.REFUNDED' || $eventType === 'PAYMENT.CAPTURE.REVERSED') {
            // A refund resource is the refund itself; its capture is the "up" link.
            $order = null;
            foreach ($this->paypal->captureIds($resource) as $captureId) {
                $order = $order ?: $this->orders->findByPaypalCaptureId($captureId);
            }
            $paypalOrderId = (string) data_get($resource, 'supplementary_data.related_ids.order_id', '');
            if (! $order && $paypalOrderId !== '') {
                $order = $this->orders->findByPaypalOrderId($paypalOrderId);
            }
            if (! $order) {
                return;
            }
            $order->status = 'refunded';
            $order->save();
            $member = $this->orders->memberOrderForCheckoutUuid((string) $order->uuid);
            if ($member) {
                $member->status = 'cancelled';
                $member->save();
            }

            return;
        }

        if ($eventType === 'PAYMENT.CAPTURE.DENIED') {
            $paypalOrderId = (string) data_get($resource, 'supplementary_data.related_ids.order_id', '');
            $order = $paypalOrderId !== '' ? $this->orders->findByPaypalOrderId($paypalOrderId) : null;
            if ($order && $order->status === 'created') {
                $order->status = 'failed';
                $order->save();
            }
        }
    }

    public function linkToInmate(string $uuid, int $inmateAccountId): array
    {
        return DB::transaction(function () use ($uuid, $inmateAccountId) {
            $order = $this->orders->findByUuid($uuid);
            if (! $order) {
                throw new InvalidArgumentException('Order not found.');
            }
            $locked = $this->orders->lockById((int) $order->id);
            if (! $locked) {
                throw new InvalidArgumentException('Order not found.');
            }
            if (! in_array($locked->status, ['needs_review', 'paid', 'activated'], true)) {
                throw new RuntimeException('Order is not ready to link.');
            }

            $account = \App\Models\InmateAccount::query()->find($inmateAccountId);
            if (! $account) {
                throw new InvalidArgumentException('Inmate not found.');
            }

            $locked->inmate_account_id = $account->id;
            $locked->inmate_number = (string) $account->inmate_id;
            $locked->inmate_name = (string) $account->name;
            $locked->save();

            $this->activate($locked->fresh());

            return $this->orderPayload($locked->fresh());
        });
    }

    /**
     * @param  array<string, mixed>  $capture
     */
    private function applyCaptureResult(InsidescoreCheckoutOrder $order, array $capture): void
    {
        $status = strtoupper((string) ($capture['status'] ?? ''));
        $captureRow = data_get($capture, 'purchase_units.0.payments.captures.0', []);
        if (! is_array($captureRow)) {
            $captureRow = [];
        }
        $captureStatus = strtoupper((string) ($captureRow['status'] ?? $status));
        $amountValue = (string) ($captureRow['amount']['value'] ?? data_get($capture, 'amount.value', ''));
        $currency = strtoupper((string) ($captureRow['amount']['currency_code'] ?? data_get($capture, 'amount.currency_code', $order->currency)));

        $expected = number_format((float) $order->amount, 2, '.', '');
        $got = $amountValue !== '' ? number_format((float) $amountValue, 2, '.', '') : '';

        if ($captureStatus !== 'COMPLETED' || $got === '' || $got !== $expected || $currency !== strtoupper((string) $order->currency)) {
            $order->status = 'failed';
            $order->save();
            throw new RuntimeException('PayPal capture did not match the order amount.');
        }

        $order->paypal_capture_id = (string) ($captureRow['id'] ?? $order->paypal_capture_id);
        $order->paid_at = now();
        $order->status = 'paid';
        $order->save();

        $this->activate($order->fresh());
        $this->ensureMemberOrder($order->fresh());
    }

    private function activate(InsidescoreCheckoutOrder $order): void
    {
        if (in_array($order->status, ['activated', 'donation'], true)) {
            return;
        }

        $inmateNumber = trim((string) $order->inmate_number);
        $inmateName = trim((string) $order->inmate_name);
        $isDonation = $inmateNumber === '' && (
            $inmateName === '' || strcasecmp($inmateName, 'General donation pool') === 0
        );

        if ($isDonation) {
            if ($inmateName === '') {
                $order->inmate_name = 'General donation pool';
            }
            $order->status = 'donation';
            $order->activated_at = now();
            $order->save();

            return;
        }

        $account = $order->inmate_account_id
            ? \App\Models\InmateAccount::query()->find($order->inmate_account_id)
            : ($inmateNumber !== '' ? $this->orders->findInmateByNumber($inmateNumber) : null);

        $user = User::query()->find($order->user_id);

        if (! $account) {
            $order->status = 'needs_review';
            $order->save();

            return;
        }

        $packageDays = 0;
        if ($order->package_code) {
            $packageDays = (int) (config('insidescore_checkout.packages.'.$order->package_code.'.days') ?? 30);
        }

        if ($packageDays > 0) {
            $this->renewals->renew($account, $packageDays, [
                'payment_date' => now()->toDateString(),
                'payment_method' => 'paypal',
                'payment_amount' => $order->amount,
                'remarks' => 'PayPal '.$order->uuid,
            ]);
        }

        // Contact base: fill empty payee fields from buyer.
        $account->refresh();
        $payee = [];
        if (empty($account->payee_name) && $user) {
            $payee['payee_name'] = $user->name;
        }
        if (empty($account->payee_email) && $user && $user->email) {
            $payee['payee_email'] = $user->email;
        }
        if ($payee !== []) {
            $account->fill($payee);
            $account->save();
        }

        $order->inmate_account_id = $account->id;
        $order->status = 'activated';
        $order->activated_at = now();
        $order->save();
    }

    private function ensureMemberOrder(InsidescoreCheckoutOrder $order): void
    {
        if ($this->orders->memberOrderForCheckoutUuid((string) $order->uuid)) {
            return;
        }

        $parts = [];
        if ($order->membership_code) {
            $parts[] = config('insidescore_checkout.memberships.'.$order->membership_code.'.label', $order->membership_code);
        }
        if ($order->package_code) {
            $label = config('insidescore_checkout.packages.'.$order->package_code.'.label', $order->package_code);
            $days = (int) (config('insidescore_checkout.packages.'.$order->package_code.'.days') ?? 30);
            $parts[] = $label.' ('.$days.' days)';
        }

        $masked = $this->maskInmate((string) $order->inmate_number);
        $packageEnds = null;
        if ($order->package_code) {
            $days = (int) (config('insidescore_checkout.packages.'.$order->package_code.'.days') ?? 30);
            $packageEnds = Carbon::now()->addDays($days)->toDateString();
            if ($order->inmate_account_id) {
                $acct = \App\Models\InmateAccount::query()->find($order->inmate_account_id);
                if ($acct && $acct->sub_exp_date) {
                    $packageEnds = $acct->sub_exp_date->format('Y-m-d');
                }
            }
        }

        $this->orders->createMemberOrder([
            'user_id' => $order->user_id,
            'kind' => 'insidescore',
            'plan_code' => $order->membership_code ?: $order->package_code,
            'label' => 'InsideScore '.implode(' + ', $parts),
            'amount' => $order->amount,
            'status' => 'paid',
            'meta' => [
                'checkout_uuid' => $order->uuid,
                'inmate_masked' => $masked,
                'package_code' => $order->package_code,
                'membership_code' => $order->membership_code,
                'package_ends_at' => $packageEnds,
                'membership_expires_at' => optional($order->membership_expires_at)->toDateString(),
            ],
        ]);
    }

    /**
     * @param  array<string, mixed>|null  $quote
     * @return array<string, mixed>
     */
    public function orderPayload(InsidescoreCheckoutOrder $order, ?array $quote = null): array
    {
        $packageEnds = null;
        if ($order->inmate_account_id) {
            $acct = $order->relationLoaded('inmateAccount')
                ? $order->inmateAccount
                : \App\Models\InmateAccount::query()->find($order->inmate_account_id);
            if ($acct && $acct->sub_exp_date) {
                $packageEnds = $acct->sub_exp_date->format('Y-m-d');
            }
        }

        return [
            'uuid' => $order->uuid,
            'status' => $order->status,
            'amount' => (float) $order->amount,
            'currency' => $order->currency,
            'membership_code' => $order->membership_code,
            'package_code' => $order->package_code,
            'inmate_number_masked' => $this->maskInmate((string) $order->inmate_number),
            'inmate_name' => $order->inmate_name,
            'paypal_order_id' => $order->paypal_order_id,
            'membership_expires_at' => optional($order->membership_expires_at)->toDateString(),
            'package_ends_at' => $packageEnds,
            'line_items' => $quote['line_items'] ?? null,
            'pending_activation' => $order->status === 'needs_review',
            'is_donation' => $order->status === 'donation',
        ];
    }

    public function maskInmate(string $number): string
    {
        $number = trim($number);
        if (strlen($number) <= 3) {
            return str_repeat('*', max(0, strlen($number) - 1)).substr($number, -1);
        }

        return str_repeat('*', strlen($number) - 3).substr($number, -3);
    }
}
