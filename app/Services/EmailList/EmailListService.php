<?php

namespace App\Services\EmailList;

use App\Repositories\EmailList\EmailListRepository;
use InvalidArgumentException;

class EmailListService
{
    public function __construct(
        private EmailListRepository $repository
    ) {}

    /**
     * @param  array<int, int|string>  $ids
     * @return array{affected: int}
     */
    public function bulkDelete(array $ids): array
    {
        $ids = array_values(array_unique(array_map('intval', $ids)));
        if ($ids === []) {
            throw new InvalidArgumentException('Select at least one recipient.');
        }

        $found = $this->repository->findIds($ids);
        if ($found->isEmpty()) {
            throw new InvalidArgumentException('Select at least one recipient.');
        }

        $affected = $this->repository->deleteByIds($found->pluck('id')->all());

        return [
            'affected' => $affected,
        ];
    }
}
