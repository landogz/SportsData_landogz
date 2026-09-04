<?php

namespace App\Services\MemberAccess;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MemberAccessService
{
    public function enforce(): bool
    {
        return (bool) config('member_access.enforce', false);
    }

    /**
     * @return 'guest'|'member'|'paid'|'admin'
     */
    public function accessLevel(?User $user = null): string
    {
        $user = $user ?? Auth::user();

        if (! $user) {
            return 'guest';
        }

        if ($this->isAdmin($user)) {
            return 'admin';
        }

        if ($this->hasPaidEntitlement($user)) {
            return 'paid';
        }

        return 'member';
    }

    public function isAdmin(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        // Match Users directory: anything that is not an explicit "User" is admin
        // (legacy rows often store Admin as blank privilege).
        return strcasecmp((string) ($user->privilege ?? ''), 'User') !== 0;
    }

    /**
     * Effective paid check — respects enforce flag for legacy compatibility.
     */
    public function hasPaidEntitlement(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        if ($this->isAdmin($user)) {
            return true;
        }

        if ($user->hasActiveSubscription() || (int) $user->permission_level >= 1) {
            return true;
        }

        if (! $this->enforce()) {
            return true;
        }

        return false;
    }

    /**
     * Legacy board "member" tier — when enforce is off, any login counts.
     */
    public function hasMemberTier(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        if ($this->isAdmin($user)) {
            return true;
        }

        if ($this->hasPaidEntitlement($user)) {
            return true;
        }

        if (! $this->enforce()) {
            return true;
        }

        return false;
    }

    public function canView(?User $user, string $product, string $view = 'full'): bool
    {
        $product = strtolower(trim($product));
        $view = strtolower(trim($view));
        $cfg = config('member_access.products.' . $product);

        if (! is_array($cfg)) {
            return $this->hasPaidEntitlement($user);
        }

        if ($this->isAdmin($user)) {
            return true;
        }

        $gate = (string) ($cfg['gate'] ?? 'paid');

        if ($gate === 'column') {
            $freeViews = array_map('strtolower', (array) ($cfg['free_views'] ?? ['su']));
            if (in_array($view, $freeViews, true)) {
                return true;
            }
            if (! $this->hasPaidEntitlement($user)) {
                return false;
            }

            return $this->canAccessProductSport($user, $product);
        }

        if ($gate === 'soft') {
            return true;
        }

        if ($view === 'preview' || $view === 'guest') {
            return true;
        }

        if (! $this->hasPaidEntitlement($user)) {
            return false;
        }

        return $this->canAccessProductSport($user, $product);
    }

    public function canViewSport(?User $user, string $sport): bool
    {
        $sport = strtolower(trim($sport));

        if ($this->isAdmin($user)) {
            return true;
        }

        if (! $this->hasPaidEntitlement($user)) {
            return false;
        }

        if (! $user) {
            return false;
        }

        $plan = strtolower((string) ($user->subscription_plan ?? ''));
        $allPlans = (array) config('member_access.all_sports_plans', ['daily', 'weekly']);

        if ($plan === '' || in_array($plan, $allPlans, true)) {
            return true;
        }

        $earlyCode = (string) config('member_access.early_plan_code', 'early');
        if ($plan === $earlyCode) {
            $entitled = $user->entitledSportsList();

            return $entitled === [] || in_array($sport, $entitled, true);
        }

        return true;
    }

    public function canAccessProductSport(?User $user, string $product): bool
    {
        $cfg = config('member_access.products.' . strtolower(trim($product)));
        $sport = is_array($cfg) ? ($cfg['sport'] ?? null) : null;

        if (! $sport) {
            return $this->hasPaidEntitlement($user);
        }

        return $this->canViewSport($user, (string) $sport);
    }

    /**
     * CFB/NFL blade access string: paid | free
     */
    public function columnAccessTier(?User $user, string $product): string
    {
        return $this->canView($user, $product, 'ats') ? 'paid' : 'free';
    }

    /**
     * @return array<string, mixed>
     */
    public function entitlementsPayload(?User $user): array
    {
        $level = $this->accessLevel($user);
        $products = [];

        foreach ((array) config('member_access.products', []) as $code => $meta) {
            if (! is_array($meta)) {
                continue;
            }
            $locked = ! $this->canView($user, (string) $code, 'full');
            $url = (string) ($meta['url'] ?? '/');
            $products[] = [
                'code' => $code,
                'label' => (string) ($meta['label'] ?? $code),
                'url' => url($url),
                'locked' => $locked,
                'cta' => $this->ctaForProduct($user, $locked, $url),
            ];
        }

        return [
            'enforce' => $this->enforce(),
            'access_level' => $level,
            'is_paid' => $this->hasPaidEntitlement($user),
            'is_logged_in' => $user !== null,
            'permission_level' => $user ? (int) $user->permission_level : 0,
            'subscription' => [
                'active' => $user ? $user->hasActiveSubscription() : false,
                'plan_code' => $user?->subscription_plan,
                'expires_at' => optional($user?->subscription_expires_at)->toIso8601String(),
                'entitled_sports' => $user?->entitledSportsList() ?? [],
            ],
            'products' => $products,
        ];
    }

    /**
     * @return array{url:string,label:string}
     */
    private function ctaForProduct(?User $user, bool $locked, string $path): array
    {
        if (! $locked) {
            return ['url' => url($path), 'label' => 'Open board'];
        }

        if (! $user) {
            return ['url' => url('/login?redirect=' . urlencode($path)), 'label' => 'Login'];
        }

        return [
            'url' => url('/subscriptions?product=' . urlencode(basename($path)) . '&redirect=' . urlencode($path)),
            'label' => 'Subscribe',
        ];
    }

    public function redirectIfDenied(Request $request, string $product): ?RedirectResponse
    {
        if (! $this->enforce()) {
            return null;
        }

        $user = $request->user();
        if ($this->canView($user, $product, 'full')) {
            return null;
        }

        $redirect = $request->fullUrl();
        if ($user) {
            return redirect()->to('/subscriptions?product=' . urlencode($product) . '&redirect=' . urlencode($redirect));
        }

        return redirect()->to('/login?redirect=' . urlencode($redirect));
    }

    /**
     * Sync permission_level from subscription state.
     *
     * @param  list<string>|null  $entitledSports
     */
    public function subscriptionFieldsForGrant(
        string $planCode,
        \DateTimeInterface $expiresAt,
        ?array $entitledSports = null
    ): array {
        $planCode = strtolower(trim($planCode));
        $allPlans = (array) config('member_access.all_sports_plans', ['daily', 'weekly']);
        $earlyCode = (string) config('member_access.early_plan_code', 'early');

        $sports = null;
        if ($planCode === $earlyCode && $entitledSports !== null) {
            $sports = array_values(array_unique(array_map('strtolower', $entitledSports)));
        } elseif (in_array($planCode, $allPlans, true)) {
            $sports = null;
        }

        return [
            'subscription_plan' => $planCode,
            'subscription_expires_at' => $expiresAt,
            'permission_level' => 1,
            'entitled_sports' => $sports,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function subscriptionFieldsForRevoke(): array
    {
        return [
            'subscription_plan' => null,
            'subscription_expires_at' => null,
            'permission_level' => 0,
            'entitled_sports' => null,
        ];
    }
}
