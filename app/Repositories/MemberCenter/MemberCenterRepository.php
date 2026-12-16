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
