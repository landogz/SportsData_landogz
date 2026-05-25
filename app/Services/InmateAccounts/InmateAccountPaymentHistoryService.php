<?php

namespace App\Services\InmateAccounts;

use App\Models\InmateAccount;
use App\Models\InmateAccountPaymentHistory;
use Illuminate\Support\Facades\Auth;

class InmateAccountPaymentHistoryService
{
    public const TRACKED_FIELDS = [
        'payment_date',
        'payment_method',
        'payment_amount',
        'payee_name',
        'payee_email',
        'payee_mobile',
        'remarks',
    ];

    public function recordAfterCreate(InmateAccount $account): void
    {
        if (!$this->hasAnyTrackedData($this->snapshotFromAccount($account))) {
            return;
        }

        $this->createEntry($account);
    }

    /**
     * @param  array<string, mixed>  $previous  Values before update (model attributes or validated subset).
     */
    public function recordAfterUpdate(InmateAccount $account, array $previous): void
    {
        $before = $this->normalizeSnapshot($previous);
        $after = $this->normalizeSnapshot($account->only(self::TRACKED_FIELDS));

        if ($before === $after) {
            return;
        }

        $this->createEntry($account);
    }

    public function createEntry(InmateAccount $account): InmateAccountPaymentHistory
    {
        return InmateAccountPaymentHistory::create([
            'inmate_account_id' => $account->id,
            'user_id' => Auth::id(),
            'payment_date' => $account->payment_date,
            'payment_method' => $account->payment_method,
            'payment_amount' => $account->payment_amount,
            'payee_name' => $account->payee_name,
            'payee_email' => $account->payee_email,
            'payee_mobile' => $account->payee_mobile,
            'remarks' => $account->remarks,
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, string|null>
     */
    public function snapshotFromAccount(InmateAccount $account): array
    {
        return $this->normalizeSnapshot($account->only(self::TRACKED_FIELDS));
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, string|null>
     */
    public function normalizeSnapshot(array $data): array
    {
        $snapshot = [];

        foreach (self::TRACKED_FIELDS as $field) {
            $snapshot[$field] = $this->normalizeField($field, $data[$field] ?? null);
        }

        return $snapshot;
    }

    /**
     * @param  array<string, string|null>  $snapshot
     */
    public function hasAnyTrackedData(array $snapshot): bool
    {
        foreach ($snapshot as $value) {
            if ($value !== null && $value !== '') {
                return true;
            }
        }

        return false;
    }

    private function normalizeField(string $field, mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if ($field === 'payment_date') {
            if ($value instanceof \DateTimeInterface) {
                return $value->format('Y-m-d');
            }

            return (string) $value;
        }

        if ($field === 'payment_amount') {
            return number_format((float) $value, 2, '.', '');
        }

        if ($field === 'remarks') {
            return trim((string) $value) === '' ? null : trim((string) $value);
        }

        return trim((string) $value);
    }
}
