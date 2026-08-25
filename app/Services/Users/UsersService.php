<?php

namespace App\Services\Users;

use App\Models\User;
use App\Repositories\Users\UsersRepository;
use Illuminate\Support\Facades\Hash;
use InvalidArgumentException;

class UsersService
{
    public const PRIVILEGE_USER = 'User';

    public const PRIVILEGE_ADMIN = 'Admin';

    public function __construct(
        protected UsersRepository $repository
    ) {
    }

    /**
     * @return array{total:int,admins:int,users:int}
     */
    public function pageMeta(): array
    {
        return $this->repository->counts();
    }

    /**
     * @param  array<string, mixed>  $params
     * @return array{draw:int,recordsTotal:int,recordsFiltered:int,data:array<int,array<string,mixed>>}
     */
    public function datatable(array $params): array
    {
        return $this->repository->datatable($params);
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

        return $this->transform($user);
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
        $isAdmin = $user->privilege !== self::PRIVILEGE_USER;

        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'privilege' => $isAdmin ? self::PRIVILEGE_ADMIN : self::PRIVILEGE_USER,
            'is_admin' => $isAdmin,
            'ip_address' => $user->ip_address,
            'last_login_at' => optional($user->last_login_at)->toIso8601String(),
            'created_at' => optional($user->created_at)->toIso8601String(),
        ];
    }
}
