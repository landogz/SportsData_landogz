<?php

namespace App\Repositories\MemberEmailSettings;

use App\Models\EmailList;

class MemberEmailSettingsRepository
{
    public function findByEmail(string $email): ?EmailList
    {
        $email = $this->normalize($email);

        return EmailList::query()
            ->whereRaw('LOWER(email) = ?', [$email])
            ->first();
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function upsertByEmail(string $email, array $attributes): EmailList
    {
        $row = $this->findByEmail($email);
        if ($row) {
            $row->fill($attributes);
            if (isset($attributes['email'])) {
                $row->email = $this->normalize((string) $attributes['email']);
            }
            $row->save();

            return $row;
        }

        return EmailList::query()->create(array_merge($attributes, [
            'email' => $this->normalize($email),
        ]));
    }

    public function deleteByEmail(string $email): bool
    {
        $email = $this->normalize($email);
        $deleted = EmailList::query()
            ->whereRaw('LOWER(email) = ?', [$email])
            ->delete();

        return $deleted > 0;
    }

    private function normalize(string $email): string
    {
        return strtolower(trim($email));
    }
}
