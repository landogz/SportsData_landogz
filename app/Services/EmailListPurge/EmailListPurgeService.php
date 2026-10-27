<?php

namespace App\Services\EmailListPurge;

use App\Repositories\EmailListPurge\EmailListPurgeRepository;
use InvalidArgumentException;

class EmailListPurgeService
{
    public function __construct(
        private EmailListPurgeRepository $repository
    ) {}

    /**
     * @return array<int, array{id: int, email: string, name: string, reason: string}>
     */
    public function preview(): array
    {
        $protected = array_flip($this->repository->protectedEmails());
        $junkHosts = array_map('strtolower', config('email_list.junk_hosts', []));
        $suspects = [];

        foreach ($this->repository->allEntries() as $row) {
            $email = strtolower(trim((string) $row->email));
            if ($email === '' || isset($protected[$email])) {
                continue;
            }

            $reason = $this->flagReason($email, $junkHosts);
            if ($reason === null) {
                continue;
            }

            $suspects[] = [
                'id' => (int) $row->id,
                'email' => (string) $row->email,
                'name' => trim((string) ($row->name ?? '')),
                'reason' => $reason,
            ];
        }

        return $suspects;
    }

    /**
     * @param  array<int, int|string>  $ids
     * @return array{affected: int}
     */
    public function purge(array $ids): array
    {
        $allowed = [];
        foreach ($this->preview() as $row) {
            $allowed[(int) $row['id']] = true;
        }

        $ids = array_values(array_unique(array_filter(array_map('intval', $ids), function ($id) use ($allowed) {
            return $id > 0 && isset($allowed[$id]);
        })));

        if ($ids === []) {
            throw new InvalidArgumentException('No bot emails selected.');
        }

        return [
            'affected' => $this->repository->deleteByIds($ids),
        ];
    }

    /**
     * @param  array<int, string>  $junkHosts
     */
    private function flagReason(string $email, array $junkHosts): ?string
    {
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return 'Invalid email';
        }

        $parts = explode('@', $email, 2);
        $local = $parts[0] ?? '';
        $host = strtolower($parts[1] ?? '');
        $localCore = strtolower((string) (explode('+', $local, 2)[0] ?? $local));

        if ($host !== '' && in_array($host, $junkHosts, true)) {
            return str_contains($local, '+') ? 'Junk host + tag farm' : 'Junk host';
        }

        $letters = preg_replace('/[^a-z]/', '', $localCore) ?? '';
        if ($letters === '') {
            return 'Invalid email';
        }

        if (! preg_match('/[aeiou]/', $letters)) {
            return 'No vowel in address';
        }

        if (preg_match('/[bcdfghjklmnpqrstvwxyz]{5,}/', $letters)) {
            return 'Consonant smash';
        }

        $len = strlen($letters);
        $vowels = preg_match_all('/[aeiou]/', $letters);
        if ($len >= 6 && $vowels / $len < 0.28) {
            return 'Dot-bot smash';
        }

        return null;
    }
}
