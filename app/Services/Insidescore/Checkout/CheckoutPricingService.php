<?php

namespace App\Services\Insidescore\Checkout;

use App\Models\User;
use App\Repositories\Insidescore\Checkout\CheckoutOrderRepository;
use InvalidArgumentException;

class CheckoutPricingService
{
    public function __construct(
        protected CheckoutOrderRepository $orders
    ) {
    }

    /**
     * @return array{line_items: array<int, array<string, mixed>>, total: float, currency: string, membership_code: ?string, package_code: ?string, package_days: int, membership_days: int}
     */
    public function quote(?string $membershipCode, ?string $packageCode, ?User $user = null): array
    {
        $membershipCode = $this->normalizeCode($membershipCode);
        $packageCode = $this->normalizeCode($packageCode);

        if ($membershipCode === null && $packageCode === null) {
            throw new InvalidArgumentException('Select a membership and/or a package.');
        }

        $memberships = config('insidescore_checkout.memberships', []);
        $packages = config('insidescore_checkout.packages', []);
        $currency = (string) config('insidescore_checkout.currency', 'USD');

        $lineItems = [];
        $total = 0.0;
        $membershipDays = 0;
        $packageDays = 0;

        if ($membershipCode !== null) {
            if (! isset($memberships[$membershipCode])) {
                throw new InvalidArgumentException('Invalid membership.');
            }
            $m = $memberships[$membershipCode];
            $price = (float) $m['price'];
            $membershipDays = (int) $m['days'];
            $lineItems[] = [
                'code' => $membershipCode,
                'kind' => 'membership',
                'label' => (string) $m['label'],
                'price' => $price,
                'days' => $membershipDays,
            ];
            $total += $price;
        }

        if ($packageCode !== null) {
            if (! isset($packages[$packageCode])) {
                throw new InvalidArgumentException('Invalid package.');
            }
            $p = $packages[$packageCode];
            $packageDays = (int) $p['days'];
            $price = $this->packagePrice($packageCode, $p, $membershipCode, $user);
            $lineItems[] = [
                'code' => $packageCode,
                'kind' => 'package',
                'label' => (string) $p['label'],
                'price' => $price,
                'days' => $packageDays,
            ];
            $total += $price;
        }

        return [
            'line_items' => $lineItems,
            'total' => round($total, 2),
            'currency' => $currency,
            'membership_code' => $membershipCode,
            'package_code' => $packageCode,
            'package_days' => $packageDays,
            'membership_days' => $membershipDays,
        ];
    }

    /**
     * @param  array<string, mixed>  $package
     */
    private function packagePrice(string $code, array $package, ?string $cartMembership, ?User $user): float
    {
        $base = (float) $package['price'];
        if ($code !== 'basic') {
            return $base;
        }

        $tier = $cartMembership;
        if ($tier === null && $user) {
            $active = $this->orders->activeMembershipCodeForUser((int) $user->id);
            $tier = $active;
        }

        if ($tier === 'vip' && isset($package['vip_price'])) {
            return (float) $package['vip_price'];
        }
        if ($tier === 'member' && isset($package['member_price'])) {
            return (float) $package['member_price'];
        }

        return $base;
    }

    private function normalizeCode(?string $code): ?string
    {
        $code = strtolower(trim((string) $code));

        return $code === '' || $code === 'none' ? null : $code;
    }
}
