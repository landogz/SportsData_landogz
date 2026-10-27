<?php

namespace App\Repositories\EmailList;

use App\Models\EmailList;
use Illuminate\Support\Collection;

class EmailListRepository
{
    /**
     * @param  array<int, int|string>  $ids
     */
    public function findIds(array $ids): Collection
    {
        return EmailList::query()
            ->whereIn('id', $ids)
            ->get(['id', 'email', 'name']);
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
