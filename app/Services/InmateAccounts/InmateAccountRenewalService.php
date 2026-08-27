<?php

namespace App\Services\InmateAccounts;

use App\Models\InmateAccount;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class InmateAccountRenewalService
{
    public const DEFAULT_DAYS = 30;

    public function __construct(
        protected InmateAccountPaymentHistoryService $paymentHistory
    ) {
    }

    /**
     * Extend Sub Exp by $days from max(today, current sub_exp).
     *
     * @param  array{payment_date?:string|null,payment_method?:string|null,payment_amount?:float|string|null,remarks?:string|null}  $payment
     */
    public function renew(InmateAccount $account, int $days = self::DEFAULT_DAYS, array $payment = []): InmateAccount
    {
        $days = max(1, min(365, $days));
        $today = Carbon::today();
        $base = $account->sub_exp_date && $account->sub_exp_date->gt($today)
            ? $account->sub_exp_date->copy()->startOfDay()
            : $today->copy();

        $previousPayment = $this->paymentHistory->snapshotFromAccount($account);

        $payload = [
            'sub_exp_date' => $base->copy()->addDays($days)->toDateString(),
        ];

        if (array_key_exists('payment_date', $payment) && $payment['payment_date']) {
            $payload['payment_date'] = $payment['payment_date'];
        }
        if (array_key_exists('payment_method', $payment) && $payment['payment_method'] !== null && $payment['payment_method'] !== '') {
            $payload['payment_method'] = $payment['payment_method'];
        }
        if (array_key_exists('payment_amount', $payment) && $payment['payment_amount'] !== null && $payment['payment_amount'] !== '') {
            $payload['payment_amount'] = $payment['payment_amount'];
        }
        if (array_key_exists('remarks', $payment) && is_string($payment['remarks']) && trim($payment['remarks']) !== '') {
            $payload['remarks'] = trim($payment['remarks']);
        }

        $account->fill($payload);
        $account->save();
        $account->refresh();

        $this->paymentHistory->recordAfterUpdate($account, $previousPayment);

        return $account;
    }

    /**
     * @param  array<int, int>  $ids
     * @param  array{payment_date?:string|null,payment_method?:string|null,payment_amount?:float|string|null,remarks?:string|null}  $payment
     * @return array{renewed:int,skipped:int}
     */
    public function renewMany(array $ids, int $days = self::DEFAULT_DAYS, array $payment = []): array
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids))));
        if ($ids === []) {
            return ['renewed' => 0, 'skipped' => 0];
        }

        $accounts = InmateAccount::query()->whereIn('id', $ids)->get();
        $renewed = 0;
        foreach ($accounts as $account) {
            $this->renew($account, $days, $payment);
            $renewed++;
        }

        return [
            'renewed' => $renewed,
            'skipped' => max(0, count($ids) - $renewed),
        ];
    }

    /**
     * @param  Collection<int, InmateAccount>  $items
     * @return list<array<string, string>>
     */
    public function exportRows(Collection $items): array
    {
        $rows = [];
        foreach ($items as $item) {
            $rows[] = [
                'name' => (string) ($item->name ?? ''),
                'inmate_id' => (string) ($item->inmate_id ?? ''),
                'sub_exp_date' => $item->sub_exp_date ? $item->sub_exp_date->format('Y-m-d') : '',
                'facility' => (string) ($item->inmateFacility?->name ?? ''),
                'corrlinks' => (string) ($item->corrlinksAccount?->username ?? ''),
                'second_corrlinks' => (string) ($item->secondCorrlinksAccount?->username ?? ''),
                'payment_date' => $item->payment_date ? $item->payment_date->format('Y-m-d') : '',
                'payment_method' => (string) ($item->payment_method ?? ''),
                'payment_amount' => $item->payment_amount !== null ? (string) $item->payment_amount : '',
            ];
        }

        return $rows;
    }
}
