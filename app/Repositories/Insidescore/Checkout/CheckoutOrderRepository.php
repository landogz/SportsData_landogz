<?php

namespace App\Repositories\Insidescore\Checkout;

use App\Models\InmateAccount;
use App\Models\InsidescoreCheckoutOrder;
use App\Models\InmateFacility;
use App\Models\MemberOrder;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class CheckoutOrderRepository
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): InsidescoreCheckoutOrder
    {
        if (empty($data['uuid'])) {
            $data['uuid'] = (string) Str::uuid();
        }

        return InsidescoreCheckoutOrder::query()->create($data);
    }

    public function findByUuidForUser(string $uuid, int $userId): ?InsidescoreCheckoutOrder
    {
        return InsidescoreCheckoutOrder::query()
            ->where('uuid', $uuid)
            ->where('user_id', $userId)
            ->first();
    }

    public function findByUuid(string $uuid): ?InsidescoreCheckoutOrder
    {
        return InsidescoreCheckoutOrder::query()->where('uuid', $uuid)->first();
    }

    public function findByPaypalOrderId(string $paypalOrderId): ?InsidescoreCheckoutOrder
    {
        return InsidescoreCheckoutOrder::query()
            ->where('paypal_order_id', $paypalOrderId)
            ->first();
    }

    public function findByPaypalCaptureId(string $captureId): ?InsidescoreCheckoutOrder
    {
        return InsidescoreCheckoutOrder::query()
            ->where('paypal_capture_id', $captureId)
            ->first();
    }

    public function lockById(int $id): ?InsidescoreCheckoutOrder
    {
        return InsidescoreCheckoutOrder::query()
            ->where('id', $id)
            ->lockForUpdate()
            ->first();
    }

    public function findInmateByNumber(string $inmateNumber): ?InmateAccount
    {
        $normalized = $this->normalizeInmateNumber($inmateNumber);
        if ($normalized === '') {
            return null;
        }

        return InmateAccount::query()
            ->whereRaw("REPLACE(REPLACE(LOWER(inmate_id), ' ', ''), '-', '') = ?", [$normalized])
            ->first();
    }

    public function normalizeInmateNumber(string $inmateNumber): string
    {
        return strtolower(preg_replace('/[\s\-]+/', '', trim($inmateNumber)) ?? '');
    }

    public function activeMembershipCodeForUser(int $userId): ?string
    {
        $order = InsidescoreCheckoutOrder::query()
            ->where('user_id', $userId)
            ->whereNotNull('membership_code')
            ->whereIn('status', ['paid', 'activated', 'needs_review', 'donation'])
            ->where('membership_expires_at', '>', now())
            ->orderByDesc('membership_expires_at')
            ->first();

        return $order ? (string) $order->membership_code : null;
    }

    /**
     * @return Collection<int, InsidescoreCheckoutOrder>
     */
    public function activeForUser(int $userId): Collection
    {
        return InsidescoreCheckoutOrder::query()
            ->with(['inmateAccount:id,sub_exp_date'])
            ->where('user_id', $userId)
            ->whereIn('status', ['paid', 'activated', 'needs_review', 'donation'])
            ->orderByDesc('id')
            ->limit(20)
            ->get();
    }

    public function lastPackageCodeForInmate(string $inmateNumber): ?string
    {
        $order = InsidescoreCheckoutOrder::query()
            ->where('inmate_number', $inmateNumber)
            ->whereNotNull('package_code')
            ->whereIn('status', ['activated', 'paid', 'needs_review'])
            ->orderByDesc('id')
            ->first();

        return $order ? (string) $order->package_code : null;
    }

    public function memberOrderForCheckoutUuid(string $checkoutUuid): ?MemberOrder
    {
        return MemberOrder::query()
            ->where('kind', 'insidescore')
            ->where('meta->checkout_uuid', $checkoutUuid)
            ->first();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createMemberOrder(array $data): MemberOrder
    {
        if (empty($data['uuid'])) {
            $data['uuid'] = (string) Str::uuid();
        }

        return MemberOrder::query()->create($data);
    }

    /**
     * @return Collection<int, InmateFacility>
     */
    public function facilities(): Collection
    {
        return InmateFacility::query()->orderBy('name')->get(['id', 'name']);
    }

    /**
     * @return LengthAwarePaginator<InsidescoreCheckoutOrder>
     */
    public function adminPaginate(string $status, string $search, int $perPage = 25): LengthAwarePaginator
    {
        $q = InsidescoreCheckoutOrder::query()->with(['user:id,name,email'])->orderByDesc('id');

        if ($status !== '' && $status !== 'all') {
            $q->where('status', $status);
        }

        if ($search !== '') {
            $like = '%'.$search.'%';
            $q->where(function ($inner) use ($like) {
                $inner->where('uuid', 'like', $like)
                    ->orWhere('inmate_number', 'like', $like)
                    ->orWhere('inmate_name', 'like', $like)
                    ->orWhere('paypal_order_id', 'like', $like);
            });
        }

        return $q->paginate($perPage);
    }

    /**
     * @return array<string, int>
     */
    public function statusCounts(): array
    {
        $counts = InsidescoreCheckoutOrder::query()
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status')
            ->map(fn ($n) => (int) $n)
            ->all();

        $counts['all'] = array_sum($counts);

        return $counts;
    }
}
