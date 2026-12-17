<?php

namespace App\Repositories\MemberCenter;

use App\Models\MemberOrder;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class MemberCenterRepository
{
    public function findUser(int $id): ?User
    {
        return User::query()->find($id);
    }

    /**
     * @return Collection<int, MemberOrder>
     */
    public function ordersForUser(int $userId, int $limit = 50): Collection
    {
        return MemberOrder::query()
            ->where('user_id', $userId)
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createOrder(array $data): MemberOrder
    {
        if (empty($data['uuid'])) {
            $data['uuid'] = (string) Str::uuid();
        }

        return MemberOrder::query()->create($data);
    }

    public function findOrderForUser(string $uuid, int $userId): ?MemberOrder
    {
        return MemberOrder::query()->where('uuid', $uuid)->where('user_id', $userId)->first();
    }

    /**
     * Match a PayPal-paid member order by PayPal order id or any of the capture ids.
     *
     * @param  list<string>  $captureIds
     */
    public function findPaypalOrder(string $paypalOrderId, array $captureIds): ?MemberOrder
    {
        if ($paypalOrderId === '' && $captureIds === []) {
            return null;
        }

        return MemberOrder::query()
            ->whereIn('kind', ['token', 'subscription'])
            ->where(function ($q) use ($paypalOrderId, $captureIds) {
                if ($paypalOrderId !== '') {
                    $q->orWhere('meta->paypal_order_id', $paypalOrderId);
                }
                foreach ($captureIds as $captureId) {
                    $q->orWhere('meta->paypal_capture_id', $captureId);
                }
            })
            ->first();
    }

    public function lockOrder(int $id): ?MemberOrder
    {
        return MemberOrder::query()->whereKey($id)->lockForUpdate()->first();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateUser(User $user, array $data): User
    {
        $user->fill($data);
        $user->save();

        return $user->fresh();
    }
}
