<?php

namespace App\Repositories\EmailListPurge;

use App\Models\EmailList;
use App\Models\User;
use Illuminate\Support\Collection;

class EmailListPurgeRepository
{
    public function allEntries(): Collection
    {
        return EmailList::query()
            ->select(['id', 'email', 'name'])
            ->orderBy('id')
            ->get();
    }

    /**
     * @return array<int, string>
     */
    public function protectedEmails(): array
    {
        return User::query()
            ->pluck('email')
            ->map(fn ($email) => strtolower(trim((string) $email)))
            ->filter(fn ($email) => $email !== '')
            ->unique()
            ->values()
            ->all();
    }

    /**
     * @param  array<int, int|string>  $ids
     */
    public function deleteByIds(array $ids): int
    {
        return EmailList::query()
            ->whereIn('id', $ids)
            ->delete();
    }
}
