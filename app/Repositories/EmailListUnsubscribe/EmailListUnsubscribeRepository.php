<?php

namespace App\Repositories\EmailListUnsubscribe;

use App\Models\EmailList;

class EmailListUnsubscribeRepository
{
    public function findByEmail(string $email): ?EmailList
    {
        $email = strtolower(trim($email));

        return EmailList::query()
            ->whereRaw('LOWER(email) = ?', [$email])
            ->first();
    }

    public function deleteByEmail(string $email): bool
    {
        $email = strtolower(trim($email));
        $deleted = EmailList::query()
            ->whereRaw('LOWER(email) = ?', [$email])
            ->delete();

        return $deleted > 0;
    }
}
