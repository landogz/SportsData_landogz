<?php

namespace App\Repositories\Users;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class UsersRepository
{
    public function query(): Builder
    {
        return User::query();
    }

    public function find(int $id): ?User
    {
        return User::query()->find($id);
    }

    public function create(array $data): User
    {
        return User::query()->create($data);
    }

    public function update(User $user, array $data): User
    {
        $user->fill($data);
        $user->save();

        return $user->fresh();
    }

    public function delete(User $user): bool
    {
        return (bool) $user->delete();
    }

    /**
     * @param  array<int, int>  $ids
     */
    public function deleteByIds(array $ids): int
    {
        if ($ids === []) {
            return 0;
        }

        return (int) User::query()->whereIn('id', $ids)->delete();
    }

    /**
     * @param  array<int, int>  $ids
     */
    public function updatePrivilegeByIds(array $ids, string $privilege): int
    {
        if ($ids === []) {
            return 0;
        }

        return (int) User::query()
            ->whereIn('id', $ids)
            ->update(['privilege' => $privilege]);
    }

    /**
     * @return array{total:int,admins:int,users:int}
     */
    public function counts(): array
    {
        $row = User::query()
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN privilege = 'User' THEN 1 ELSE 0 END) as users")
            ->selectRaw("SUM(CASE WHEN privilege IS NULL OR privilege = '' OR privilege <> 'User' THEN 1 ELSE 0 END) as admins")
            ->first();

        return [
            'total' => (int) ($row->total ?? 0),
            'admins' => (int) ($row->admins ?? 0),
            'users' => (int) ($row->users ?? 0),
        ];
    }

    /**
     * Server-side DataTables payload.
     *
     * @param  array<string, mixed>  $params
     * @return array{draw:int,recordsTotal:int,recordsFiltered:int,data:array<int,array<string,mixed>>}
     */
    public function datatable(array $params): array
    {
        $draw = (int) ($params['draw'] ?? 1);
        $start = max(0, (int) ($params['start'] ?? 0));
        $length = (int) ($params['length'] ?? 25);
        if ($length < 1) {
            $length = 25;
        }
        if ($length > 250) {
            $length = 250;
        }

        $search = trim((string) data_get($params, 'search.value', ''));
        $type = strtolower(trim((string) ($params['type'] ?? 'all')));
        $focus = $this->normalizeFocus((string) ($params['focus'] ?? ''));

        // Plan focuses are member-only; force User type to match Admin Home KPIs.
        if (in_array($focus, ['active', 'expired', 'none'], true)) {
            $type = 'user';
        }

        $base = $this->query();
        $recordsTotal = (clone $base)->count();

        $filtered = clone $base;
        $this->applyTypeFilter($filtered, $type);
        $this->applyFocusFilter($filtered, $focus);

        if ($search !== '') {
            $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $search) . '%';
            $filtered->where(function (Builder $q) use ($like) {
                $q->where('name', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('privilege', 'like', $like)
                    ->orWhere('ip_address', 'like', $like)
                    ->orWhere('subscription_plan', 'like', $like);
            });
        }

        $recordsFiltered = (clone $filtered)->count();

        $orderCol = (int) data_get($params, 'order.0.column', 0);
        $orderDir = strtolower((string) data_get($params, 'order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        // Checkbox, ID, Account, Privilege, Plan, Expires, IP, Last login, Joined, Actions
        $columns = [
            'id',
            'id',
            'name',
            'privilege',
            'subscription_plan',
            'subscription_expires_at',
            'ip_address',
            'last_login_at',
            'created_at',
            'id',
        ];
        $orderBy = $columns[$orderCol] ?? 'id';

        $rows = $filtered
            ->orderBy($orderBy, $orderDir)
            ->skip($start)
            ->take($length)
            ->get();

        $data = $rows->map(function (User $user) {
            return $this->transformRow($user);
        })->all();

        return [
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function transformRow(User $user): array
    {
        $isAdmin = $user->privilege !== 'User';
        $planStatus = $this->planStatus($user);

        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'privilege' => $isAdmin ? 'Admin' : 'User',
            'privilege_raw' => (string) ($user->privilege ?? ''),
            'is_admin' => $isAdmin,
            'ip_address' => $user->ip_address ?: '—',
            'ip_location' => '',
            'ip_location_full' => '',
            'subscription_plan' => $isAdmin
                ? '—'
                : (filled($user->subscription_plan) ? (string) $user->subscription_plan : '—'),
            'subscription_expires_at' => $user->subscription_expires_at
                ? $user->subscription_expires_at->timezone(config('app.timezone'))->format('M j, Y g:i A')
                : '—',
            'subscription_expires_at_raw' => optional($user->subscription_expires_at)->toIso8601String(),
            'permission_level' => (int) ($user->permission_level ?? 0),
            'entitled_sports' => $user->entitledSportsList(),
            'plan_status' => $planStatus,
            'last_login_at' => $user->last_login_at
                ? $user->last_login_at->timezone(config('app.timezone'))->format('M j, Y g:i A')
                : 'Never',
            'last_login_at_raw' => optional($user->last_login_at)->toIso8601String(),
            'created_at' => optional($user->created_at)->format('M j, Y'),
            'created_at_raw' => optional($user->created_at)->toIso8601String(),
            'initials' => $this->initials($user->name),
        ];
    }

    private function normalizeFocus(string $focus): string
    {
        $focus = strtolower(trim($focus));
        $allowed = ['active', 'expired', 'none', 'logged24h'];

        return in_array($focus, $allowed, true) ? $focus : '';
    }

    private function applyTypeFilter(Builder $query, string $type): void
    {
        if ($type === 'admin' || $type === 'admins') {
            $query->where(function (Builder $q) {
                $q->whereNull('privilege')
                    ->orWhere('privilege', '')
                    ->orWhere('privilege', '<>', 'User');
            });

            return;
        }

        if ($type === 'user' || $type === 'users') {
            $query->where('privilege', 'User');
        }
    }

    private function applyFocusFilter(Builder $query, string $focus): void
    {
        if ($focus === '') {
            return;
        }

        $now = now();

        if ($focus === 'logged24h') {
            $query->where('last_login_at', '>=', $now->copy()->subDay());

            return;
        }

        // active / expired / none — members only (type already forced to user)
        if ($focus === 'active') {
            $query->whereNotNull('subscription_plan')
                ->where('subscription_plan', '<>', '')
                ->where('subscription_expires_at', '>', $now);

            return;
        }

        if ($focus === 'expired') {
            $query->whereNotNull('subscription_expires_at')
                ->where('subscription_expires_at', '<=', $now);

            return;
        }

        if ($focus === 'none') {
            // Match Admin Home: members who are neither active nor expired.
            $query->where(function (Builder $q) use ($now) {
                $q->where(function (Builder $inner) {
                    $inner->whereNull('subscription_expires_at');
                })->orWhere(function (Builder $inner) use ($now) {
                    // Has future expiry but no plan → treat as none (rare)
                    $inner->where('subscription_expires_at', '>', $now)
                        ->where(function (Builder $p) {
                            $p->whereNull('subscription_plan')
                                ->orWhere('subscription_plan', '');
                        });
                });
            });
        }
    }

    private function planStatus(User $user): string
    {
        if ($user->privilege !== 'User') {
            return '—';
        }

        $expires = $user->subscription_expires_at;
        if ($expires && $expires->isFuture() && filled($user->subscription_plan)) {
            return 'active';
        }
        if ($expires && $expires->isPast()) {
            return 'expired';
        }

        return 'none';
    }

    private function initials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $letters = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $letters .= mb_strtoupper(mb_substr($part, 0, 1));
        }

        return $letters !== '' ? $letters : '?';
    }
}
