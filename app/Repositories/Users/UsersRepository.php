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

        $base = $this->query();
        $recordsTotal = (clone $base)->count();

        $filtered = clone $base;
        $this->applyTypeFilter($filtered, $type);

        if ($search !== '') {
            $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $search) . '%';
            $filtered->where(function (Builder $q) use ($like) {
                $q->where('name', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('privilege', 'like', $like)
                    ->orWhere('ip_address', 'like', $like);
            });
        }

        $recordsFiltered = (clone $filtered)->count();

        $orderCol = (int) data_get($params, 'order.0.column', 0);
        $orderDir = strtolower((string) data_get($params, 'order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $columns = ['id', 'id', 'name', 'email', 'privilege', 'ip_address', 'last_login_at', 'created_at', 'id'];
        $orderBy = $columns[$orderCol] ?? 'id';

        $rows = $filtered
            ->orderBy($orderBy, $orderDir)
            ->skip($start)
            ->take($length)
            ->get();

        $data = $rows->map(function (User $user) {
            $isAdmin = $user->privilege !== 'User';

            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'privilege' => $isAdmin ? 'Admin' : 'User',
                'privilege_raw' => (string) ($user->privilege ?? ''),
                'is_admin' => $isAdmin,
                'ip_address' => $user->ip_address ?: '—',
                'last_login_at' => $user->last_login_at
                    ? $user->last_login_at->timezone(config('app.timezone'))->format('M j, Y g:i A')
                    : 'Never',
                'last_login_at_raw' => optional($user->last_login_at)->toIso8601String(),
                'created_at' => optional($user->created_at)->format('M j, Y'),
                'created_at_raw' => optional($user->created_at)->toIso8601String(),
                'initials' => $this->initials($user->name),
            ];
        })->all();

        return [
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ];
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
