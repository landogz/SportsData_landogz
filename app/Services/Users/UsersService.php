<?php

namespace App\Services\Users;

use App\Models\User;
use App\Repositories\Users\UsersRepository;
use App\Services\IpGeo\IpGeoService;
use App\Services\MemberCenter\MemberCenterService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use InvalidArgumentException;

class UsersService
{
    public const PRIVILEGE_USER = 'User';

    public const PRIVILEGE_ADMIN = 'Admin';

    public function __construct(
        protected UsersRepository $repository,
        protected IpGeoService $ipGeo,
        protected MemberCenterService $memberCenter
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function pageMeta(): array
    {
        return array_merge($this->repository->counts(), [
            'plans' => array_values(config('member_center.plans', [])),
            'sports' => collect(config('member_access.sports', []))
                ->map(fn ($meta, $code) => [
                    'code' => (string) $code,
                    'label' => is_array($meta) ? (string) ($meta['label'] ?? strtoupper($code)) : strtoupper($code),
                ])
                ->values()
                ->all(),
        ]);
    }

    /**
     * @param  array<string, mixed>  $params
     * @return array{draw:int,recordsTotal:int,recordsFiltered:int,data:array<int,array<string,mixed>>}
     */
    public function datatable(array $params): array
    {
        $payload = $this->repository->datatable($params);
        $payload['data'] = $this->ipGeo->attachToRows($payload['data'] ?? []);

        return $payload;
    }

    /**
     * @param  array{name:string,email:string,password:string,privilege:string}  $input
     * @return array<string, mixed>
     */
    public function create(array $input): array
    {
        $user = $this->repository->create([
            'name' => $input['name'],
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
            'privilege' => $this->normalizePrivilege($input['privilege'] ?? self::PRIVILEGE_USER),
            'ip_address' => $input['ip_address'] ?? null,
        ]);

        return $this->transform($user);
    }

    /**
     * @param  array{name?:string,email?:string,password?:string|null,privilege?:string}  $input
     * @return array<string, mixed>
     */
    public function update(int $id, array $input, ?int $actorId = null): array
    {
        $user = $this->repository->find($id);
        if (!$user) {
            throw new InvalidArgumentException('User not found.');
        }

        $privilege = array_key_exists('privilege', $input)
            ? $this->normalizePrivilege($input['privilege'])
            : null;

        if (
            $actorId !== null
            && (int) $user->id === (int) $actorId
            && $privilege === self::PRIVILEGE_USER
        ) {
            throw new InvalidArgumentException('You cannot demote your own admin account.');
        }

        $payload = [];
        if (array_key_exists('name', $input)) {
            $payload['name'] = $input['name'];
        }
        if (array_key_exists('email', $input)) {
            $payload['email'] = $input['email'];
        }
        if ($privilege !== null) {
            $payload['privilege'] = $privilege;
        }
        if (!empty($input['password'])) {
            $payload['password'] = Hash::make($input['password']);
        }

        $updated = $this->repository->update($user, $payload);

        return $this->transform($updated);
    }

    public function delete(int $id, ?int $actorId = null): void
    {
        $user = $this->repository->find($id);
        if (!$user) {
            throw new InvalidArgumentException('User not found.');
        }

        if ($actorId !== null && (int) $user->id === (int) $actorId) {
            throw new InvalidArgumentException('You cannot delete your own account.');
        }

        $this->repository->delete($user);
    }

    /**
     * @param  array<int, int|string>  $ids
     * @return array{affected:int,skipped:int}
     */
    public function bulkDelete(array $ids, ?int $actorId = null): array
    {
        $ids = $this->normalizeIds($ids);
        $skipped = 0;

        if ($actorId !== null) {
            $before = count($ids);
            $ids = array_values(array_filter($ids, static fn (int $id) => $id !== (int) $actorId));
            $skipped = $before - count($ids);
        }

        if ($ids === []) {
            throw new InvalidArgumentException(
                $skipped > 0
                    ? 'You cannot delete your own account.'
                    : 'Select at least one account.'
            );
        }

        $affected = $this->repository->deleteByIds($ids);

        return [
            'affected' => $affected,
            'skipped' => $skipped,
        ];
    }

    /**
     * @param  array<int, int|string>  $ids
     * @return array{affected:int,skipped:int,privilege:string}
     */
    public function bulkSetPrivilege(array $ids, string $privilege, ?int $actorId = null): array
    {
        $ids = $this->normalizeIds($ids);
        $next = $this->normalizePrivilege($privilege);
        $skipped = 0;

        if ($actorId !== null && $next === self::PRIVILEGE_USER) {
            $before = count($ids);
            $ids = array_values(array_filter($ids, static fn (int $id) => $id !== (int) $actorId));
            $skipped = $before - count($ids);
        }

        if ($ids === []) {
            throw new InvalidArgumentException(
                $skipped > 0
                    ? 'You cannot demote your own admin account.'
                    : 'Select at least one account.'
            );
        }

        $affected = $this->repository->updatePrivilegeByIds($ids, $next);

        return [
            'affected' => $affected,
            'skipped' => $skipped,
            'privilege' => $next,
        ];
    }

    /**
     * @param  array<int, int|string>  $ids
     * @return array<int, int>
     */
    private function normalizeIds(array $ids): array
    {
        $clean = [];
        foreach ($ids as $id) {
            $n = (int) $id;
            if ($n > 0) {
                $clean[$n] = $n;
            }
        }

        return array_values($clean);
    }

    /**
     * @return array<string, mixed>
     */
    public function show(int $id): array
    {
        $user = $this->repository->find($id);
        if (!$user) {
            throw new InvalidArgumentException('User not found.');
        }

        $row = $this->transform($user);
        $rows = $this->ipGeo->attachToRows([$row]);

        return $rows[0] ?? $row;
    }

    /**
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    public function updateSubscription(int $id, array $input, int $actorId): array
    {
        $user = $this->repository->find($id);
        if (! $user) {
            throw new InvalidArgumentException('User not found.');
        }
        if ($user->privilege !== self::PRIVILEGE_USER) {
            throw new InvalidArgumentException('Subscription controls apply to member accounts only.');
        }

        $before = $this->subscriptionSnapshot($user);
        $action = strtolower(trim((string) ($input['action'] ?? 'grant')));

        if ($action === 'revoke') {
            $this->memberCenter->revokeSubscription($user);
        } elseif ($action === 'extend') {
            $days = max(1, (int) ($input['extend_days'] ?? 7));
            $plan = (string) ($user->subscription_plan ?: 'weekly');
            $base = $user->subscription_expires_at && $user->subscription_expires_at->isFuture()
                ? $user->subscription_expires_at->copy()
                : now();
            $this->memberCenter->grantSubscription($user, $plan, $base->copy()->addDays($days), $user->entitledSportsList() ?: null);
        } else {
            $planCode = trim((string) ($input['plan_code'] ?? ''));
            if ($planCode === '') {
                $this->memberCenter->revokeSubscription($user);
            } else {
                $expires = ! empty($input['subscription_expires_at'])
                    ? Carbon::parse($input['subscription_expires_at'])
                    : now()->addDays((int) (config('member_center.plans.' . $planCode . '.days') ?? 7));
                $sport = isset($input['entitled_sport']) && $input['entitled_sport'] !== ''
                    ? [strtolower((string) $input['entitled_sport'])]
                    : $user->entitledSportsList();
                $this->memberCenter->grantSubscription($user, $planCode, $expires, $sport ?: null);
            }
        }

        $fresh = $this->applyPermissionLevelFromInput($user->fresh(), $input);
        $after = $this->subscriptionSnapshot($fresh);
        DB::table('users_subscription_audit')->insert([
            'actor_id' => $actorId,
            'user_id' => $fresh->id,
            'action' => $action,
            'before' => json_encode($before),
            'after' => json_encode($after),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $this->transform($fresh);
    }

    /**
     * Admin may override permission_level independently of grant/revoke defaults.
     *
     * @param  array<string, mixed>  $input
     */
    private function applyPermissionLevelFromInput(User $user, array $input): User
    {
        if (! array_key_exists('permission_level', $input) || $input['permission_level'] === null || $input['permission_level'] === '') {
            return $user;
        }

        $level = (int) $input['permission_level'];
        if ((int) $user->permission_level === $level) {
            return $user;
        }

        $user->permission_level = $level;
        $user->save();

        return $user->fresh();
    }

    /**
     * @return array<string, mixed>
     */
    private function subscriptionSnapshot(User $user): array
    {
        return [
            'subscription_plan' => $user->subscription_plan,
            'subscription_expires_at' => optional($user->subscription_expires_at)->toIso8601String(),
            'permission_level' => (int) $user->permission_level,
            'entitled_sports' => $user->entitledSportsList(),
        ];
    }

    public function normalizePrivilege(?string $privilege): string
    {
        $value = trim((string) $privilege);
        $lower = strtolower($value);

        // Form/API always send Admin|User. Blank or unknown → member (safe default).
        if ($lower === '' || $lower === 'user') {
            return self::PRIVILEGE_USER;
        }

        return self::PRIVILEGE_ADMIN;
    }

    /**
     * @return array<string, mixed>
     */
    private function transform(User $user): array
    {
        return $this->repository->transformRow($user);
    }
}
