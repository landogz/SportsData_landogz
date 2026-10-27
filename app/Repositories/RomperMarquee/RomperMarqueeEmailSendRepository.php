<?php

namespace App\Repositories\RomperMarquee;

use App\Models\EmailList;
use Illuminate\Support\Collection;

class RomperMarqueeEmailSendRepository
{
    public function contacts(): Collection
    {
        return EmailList::query()
            ->select(['id', 'email', 'name'])
            ->orderBy('id')
            ->get();
    }

    /**
     * @param  array<int, int|string>  $ids
     */
    public function recipientsByIds(array $ids): Collection
    {
        return EmailList::query()
            ->whereIn('id', $ids)
            ->select(['id', 'email', 'name'])
            ->get()
            ->filter(fn ($row) => trim((string) $row->email) !== '')
            ->values();
    }
}
