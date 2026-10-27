<?php

namespace App\Repositories\RegisterEmailVerification;

use App\Models\RegisterEmailVerification\RegisterEmailVerification;

class RegisterEmailVerificationRepository
{
    public function findOpenByEmail(string $email): ?RegisterEmailVerification
    {
        return RegisterEmailVerification::query()
            ->where('email', $email)
            ->whereNull('consumed_at')
            ->orderByDesc('id')
            ->first();
    }

    public function findVerifiedByEmailAndToken(string $email, string $token): ?RegisterEmailVerification
    {
        return RegisterEmailVerification::query()
            ->where('email', $email)
            ->where('token', $token)
            ->whereNotNull('verified_at')
            ->whereNull('consumed_at')
            ->orderByDesc('id')
            ->first();
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function replaceOpenForEmail(string $email, array $attributes): RegisterEmailVerification
    {
        $row = $this->findOpenByEmail($email);
        if ($row) {
            $row->fill($attributes);
            $row->save();

            return $row;
        }

        return RegisterEmailVerification::query()->create($attributes);
    }

    public function incrementAttempts(RegisterEmailVerification $row): void
    {
        $row->attempts = (int) $row->attempts + 1;
        $row->save();
    }

    public function markVerified(RegisterEmailVerification $row, string $token): void
    {
        $row->token = $token;
        $row->code_hash = null;
        $row->verified_at = now();
        $row->attempts = 0;
        $row->save();
    }

    public function markConsumed(RegisterEmailVerification $row): void
    {
        $row->consumed_at = now();
        $row->save();
    }
}
