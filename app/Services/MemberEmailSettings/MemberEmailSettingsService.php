<?php

namespace App\Services\MemberEmailSettings;

use App\Models\User;
use App\Repositories\MemberEmailSettings\MemberEmailSettingsRepository;

class MemberEmailSettingsService
{
    public function __construct(
        private MemberEmailSettingsRepository $repository
    ) {}

    /**
     * @return array{receive_marquee_email: bool}
     */
    public function status(User $user): array
    {
        return [
            'receive_marquee_email' => $this->repository->findByEmail((string) $user->email) !== null,
        ];
    }

    /**
     * @return array{receive_marquee_email: bool}
     */
    public function set(User $user, bool $receive, ?string $ipAddress = null): array
    {
        $email = (string) $user->email;
        if ($receive) {
            $this->repository->upsertByEmail($email, [
                'email' => $email,
                'name' => trim((string) $user->name),
                'ip_address' => $ipAddress,
            ]);
        } else {
            $this->repository->deleteByEmail($email);
        }

        return $this->status($user);
    }

    public function syncEmailChange(string $oldEmail, User $user): void
    {
        $oldEmail = strtolower(trim($oldEmail));
        $newEmail = strtolower(trim((string) $user->email));
        if ($oldEmail === '' || $oldEmail === $newEmail) {
            $row = $this->repository->findByEmail($newEmail);
            if ($row) {
                $this->repository->upsertByEmail($newEmail, [
                    'name' => trim((string) $user->name),
                ]);
            }

            return;
        }

        $row = $this->repository->findByEmail($oldEmail);
        if ($row === null) {
            return;
        }

        $existingNew = $this->repository->findByEmail($newEmail);
        if ($existingNew && (int) $existingNew->id !== (int) $row->id) {
            $this->repository->deleteByEmail($oldEmail);
            $this->repository->upsertByEmail($newEmail, [
                'name' => trim((string) $user->name),
            ]);

            return;
        }

        $this->repository->upsertByEmail($oldEmail, [
            'email' => $newEmail,
            'name' => trim((string) $user->name),
        ]);
    }
}
