<?php

namespace App\Http\Controllers;

use App\Models\InmateAccount;
use App\Models\InmateFacility;
use App\Models\CorrlinksAccount;
use App\Services\InmateAccounts\InmateAccountPaymentHistoryService;
use App\Services\InmateAccounts\InmateAccountRenewalService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InmateAccountsController extends Controller
{
    /** Sub option choices for the multi-select (stored as comma-separated string). */
    /** Payment method keys stored in DB; labels for UI. */
    public static function paymentMethodChoices(): array
    {
        return [
            'visa' => 'Visa',
            'mcard' => 'Mastercard',
            'disc' => 'Discover',
            'amex' => 'Amex',
            'check' => 'Check',
            'cashapp' => 'Cash App',
            'zelle' => 'Zelle',
            'venmo' => 'Venmo',
            'applepay' => 'Apple Pay',
            'paypal' => 'PayPal',
        ];
    }

    public static function subOptionChoices(): array
    {
        return [
            'nfl' => 'NFL',
            'nba' => 'NBA',
            'wnba' => 'WNBA',
            'cfl' => 'CFL',
            'mlb' => 'MLB',
            'ufc' => 'UFC',
            'ncaafb' => 'NCAAFB',
            'nascar' => 'NASCAR',
            'ncaab' => 'NCAAB',
            'nhl' => 'NHL',
            'soccer' => 'Soccer',
            'picks_expert' => 'Picks Expert',
            'golf' => 'Golf',
        ];
    }

    /**
     * Only allow return paths back to the inmate-accounts list (keeps focus/mode).
     * Accepts absolute or relative URLs; blocks open redirects.
     */
    protected function safeListReturnUrl(?string $return): string
    {
        $fallback = route('inmate-accounts.index');
        if ($return === null || trim($return) === '') {
            return $fallback;
        }

        $return = trim($return);
        $path = parse_url($return, PHP_URL_PATH);
        $query = parse_url($return, PHP_URL_QUERY);

        if (!is_string($path) || $path === '') {
            return $fallback;
        }

        $allowedPath = parse_url(route('inmate-accounts.index'), PHP_URL_PATH);
        if ($path !== $allowedPath) {
            return $fallback;
        }

        // Reject host-switching absolute URLs
        $host = parse_url($return, PHP_URL_HOST);
        if (is_string($host) && $host !== '' && $host !== request()->getHost()) {
            return $fallback;
        }

        return $query ? ($path . '?' . $query) : $path;
    }

    protected function listReturnFromRequest(Request $request): string
    {
        return $this->safeListReturnUrl(
            $request->input('return', $request->query('return'))
        );
    }

    public function index(Request $request)
    {
        $focus = strtolower(trim((string) $request->query('focus', '')));
        $allowed = ['active', 'expired', 'soon', 'none'];
        if (!in_array($focus, $allowed, true)) {
            $focus = '';
        }

        $mode = strtolower(trim((string) $request->query('mode', '')));
        $isRenewalsMode = $mode === 'renewals';
        $isRenewalsDay = (int) now()->day === 24;

        $today = now()->toDateString();
        $soonEnd = now()->addDays(7)->toDateString();

        $stats = [
            'total' => (int) InmateAccount::query()->count(),
            'active' => (int) InmateAccount::query()
                ->whereNotNull('sub_exp_date')
                ->whereDate('sub_exp_date', '>', $today)
                ->count(),
            'expired' => (int) InmateAccount::query()
                ->whereNotNull('sub_exp_date')
                ->whereDate('sub_exp_date', '<=', $today)
                ->count(),
            'soon' => (int) InmateAccount::query()
                ->whereNotNull('sub_exp_date')
                ->whereDate('sub_exp_date', '>', $today)
                ->whereDate('sub_exp_date', '<=', $soonEnd)
                ->count(),
            'none' => (int) InmateAccount::query()->whereNull('sub_exp_date')->count(),
        ];

        $query = InmateAccount::with(['inmateFacility', 'corrlinksAccount', 'secondCorrlinksAccount'])
            ->orderBy('name');

        if ($focus === 'expired') {
            $query->whereNotNull('sub_exp_date')->whereDate('sub_exp_date', '<=', $today);
        } elseif ($focus === 'active') {
            $query->whereNotNull('sub_exp_date')->whereDate('sub_exp_date', '>', $today);
        } elseif ($focus === 'soon') {
            $query->whereNotNull('sub_exp_date')
                ->whereDate('sub_exp_date', '>', $today)
                ->whereDate('sub_exp_date', '<=', $soonEnd);
        } elseif ($focus === 'none') {
            $query->whereNull('sub_exp_date');
        }

        $items = $query->get();
        $paymentMethodChoices = static::paymentMethodChoices();
        $expiredFilterActive = $focus === 'expired';
        $expiredCount = $stats['expired'];
        $focusActive = $focus;
        $showExport = $isRenewalsMode || in_array($focus, ['expired', 'soon'], true);

        return view('auth.admin.insidescore.inmate-accounts.index', compact(
            'items',
            'paymentMethodChoices',
            'expiredFilterActive',
            'expiredCount',
            'stats',
            'focusActive',
            'isRenewalsMode',
            'isRenewalsDay',
            'showExport'
        ));
    }

    public function renew(Request $request, InmateAccount $inmateAccount, InmateAccountRenewalService $renewals)
    {
        $validated = $this->validateRenewPayload($request);
        $account = $renewals->renew(
            $inmateAccount,
            (int) ($validated['days'] ?? InmateAccountRenewalService::DEFAULT_DAYS),
            $this->paymentPayloadFromValidated($validated)
        );

        return response()->json([
            'status' => true,
            'message' => 'Subscription renewed through ' . ($account->sub_exp_date?->format('Y-m-d') ?? '—') . '.',
            'data' => [
                'id' => $account->id,
                'sub_exp_date' => $account->sub_exp_date?->format('Y-m-d'),
            ],
        ]);
    }

    public function renewBulk(Request $request, InmateAccountRenewalService $renewals)
    {
        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|exists:inmate_accounts,id',
            'days' => 'nullable|integer|min:1|max:365',
            'payment_date' => 'nullable|date',
            'payment_method' => 'nullable|string|in:' . implode(',', array_keys(static::paymentMethodChoices())),
            'payment_amount' => 'nullable|numeric|min:0|max:99999999.99',
            'remarks' => 'nullable|string|max:2000',
        ]);

        $result = $renewals->renewMany(
            $validated['ids'],
            (int) ($validated['days'] ?? InmateAccountRenewalService::DEFAULT_DAYS),
            $this->paymentPayloadFromValidated($validated)
        );

        return response()->json([
            'status' => true,
            'message' => $result['renewed'] . ' account' . ($result['renewed'] === 1 ? '' : 's') . ' renewed (+30 days).',
            'data' => $result,
        ]);
    }

    public function export(Request $request, InmateAccountRenewalService $renewals): StreamedResponse
    {
        $focus = strtolower(trim((string) $request->query('focus', 'expired')));
        $allowed = ['active', 'expired', 'soon', 'none', ''];
        if (!in_array($focus, $allowed, true)) {
            $focus = 'expired';
        }
        if ($focus === '') {
            $focus = 'expired';
        }

        $today = now()->toDateString();
        $soonEnd = now()->addDays(7)->toDateString();

        $query = InmateAccount::with(['inmateFacility', 'corrlinksAccount', 'secondCorrlinksAccount'])
            ->orderBy('name');

        if ($focus === 'expired') {
            $query->whereNotNull('sub_exp_date')->whereDate('sub_exp_date', '<=', $today);
        } elseif ($focus === 'active') {
            $query->whereNotNull('sub_exp_date')->whereDate('sub_exp_date', '>', $today);
        } elseif ($focus === 'soon') {
            $query->whereNotNull('sub_exp_date')
                ->whereDate('sub_exp_date', '>', $today)
                ->whereDate('sub_exp_date', '<=', $soonEnd);
        } elseif ($focus === 'none') {
            $query->whereNull('sub_exp_date');
        }

        $rows = $renewals->exportRows($query->get());
        $filename = 'inmate-accounts-' . ($focus ?: 'all') . '-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, [
                'name',
                'inmate_id',
                'sub_exp_date',
                'facility',
                'corrlinks',
                'second_corrlinks',
                'payment_date',
                'payment_method',
                'payment_amount',
            ]);
            foreach ($rows as $row) {
                fputcsv($out, [
                    $row['name'],
                    $row['inmate_id'],
                    $row['sub_exp_date'],
                    $row['facility'],
                    $row['corrlinks'],
                    $row['second_corrlinks'],
                    $row['payment_date'],
                    $row['payment_method'],
                    $row['payment_amount'],
                ]);
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateRenewPayload(Request $request): array
    {
        return $request->validate([
            'days' => 'nullable|integer|min:1|max:365',
            'payment_date' => 'nullable|date',
            'payment_method' => 'nullable|string|in:' . implode(',', array_keys(static::paymentMethodChoices())),
            'payment_amount' => 'nullable|numeric|min:0|max:99999999.99',
            'remarks' => 'nullable|string|max:2000',
        ]);
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array{payment_date?:string|null,payment_method?:string|null,payment_amount?:float|string|null,remarks?:string|null}
     */
    private function paymentPayloadFromValidated(array $validated): array
    {
        return [
            'payment_date' => $validated['payment_date'] ?? null,
            'payment_method' => ($validated['payment_method'] ?? null) ?: null,
            'payment_amount' => $validated['payment_amount'] ?? null,
            'remarks' => $validated['remarks'] ?? null,
        ];
    }

    public function create(Request $request)
    {
        $inmateFacilities = InmateFacility::orderBy('name')->get();
        $corrlinksAccounts = CorrlinksAccount::orderBy('username')->get();
        $subOptionChoices = static::subOptionChoices();
        $paymentMethodChoices = static::paymentMethodChoices();
        $returnUrl = $this->listReturnFromRequest($request);

        return view('auth.admin.insidescore.inmate-accounts.create', compact(
            'inmateFacilities',
            'corrlinksAccounts',
            'subOptionChoices',
            'paymentMethodChoices',
            'returnUrl'
        ));
    }

    public function store(Request $request)
    {
        $request->merge([
            'payment_date' => $request->filled('payment_date') ? $request->input('payment_date') : null,
            'payment_amount' => $request->input('payment_amount') === '' || $request->input('payment_amount') === null
                ? null
                : $request->input('payment_amount'),
        ]);

        $validated = $request->validate([
            'name'                  => 'required|string|max:255',
            'inmate_id'             => 'nullable|string|max:255',
            'sub_options'           => 'nullable|array',
            'sub_options.*'         => 'string|in:' . implode(',', array_keys(static::subOptionChoices())),
            'sub_exp_date'          => 'nullable|date',
            'sms_number'            => 'nullable|string|max:50',
            'sms_exp_date'          => 'nullable|date',
            'inmate_facility_id'    => 'nullable|exists:inmate_facilities,id',
            'corrlinks_account_id'         => 'nullable|exists:corrlinks_accounts,id',
            'second_corrlinks_account_id'  => 'nullable|exists:corrlinks_accounts,id|different:corrlinks_account_id',
            'remarks'               => 'nullable|string',
            'payment_date'          => 'nullable|date',
            'payment_method'        => 'nullable|string|in:' . implode(',', array_keys(static::paymentMethodChoices())),
            'payment_amount'        => 'nullable|numeric|min:0|max:99999999.99',
            'payee_name'            => 'nullable|string|max:255',
            'payee_email'           => 'nullable|email|max:255',
            'payee_mobile'          => 'nullable|string|max:50',
        ]);
        if (isset($validated['sub_options']) && is_array($validated['sub_options'])) {
            $validated['sub_options'] = implode(', ', $validated['sub_options']);
        } else {
            $validated['sub_options'] = null;
        }
        $validated['payment_method'] = $validated['payment_method'] ?? null;
        if ($validated['payment_method'] === '') {
            $validated['payment_method'] = null;
        }
        if (empty($validated['corrlinks_account_id'])) {
            $validated['corrlinks_account_id'] = null;
        }
        if (empty($validated['second_corrlinks_account_id'])) {
            $validated['second_corrlinks_account_id'] = null;
        }
        $account = InmateAccount::create($validated);
        app(InmateAccountPaymentHistoryService::class)->recordAfterCreate($account);

        return redirect($this->listReturnFromRequest($request))
            ->with('success', 'Inmate account created successfully.');
    }

    public function edit(Request $request, InmateAccount $inmateAccount)
    {
        $inmateFacilities = InmateFacility::orderBy('name')->get();
        $corrlinksAccounts = CorrlinksAccount::orderBy('username')->get();
        $subOptionChoices = static::subOptionChoices();
        $paymentMethodChoices = static::paymentMethodChoices();
        $returnUrl = $this->listReturnFromRequest($request);

        $inmateAccount->load(['paymentHistories.user']);
        $paymentHistories = $inmateAccount->paymentHistories;

        return view('auth.admin.insidescore.inmate-accounts.edit', compact(
            'inmateAccount',
            'inmateFacilities',
            'corrlinksAccounts',
            'subOptionChoices',
            'paymentMethodChoices',
            'paymentHistories',
            'returnUrl'
        ));
    }

    public function update(Request $request, InmateAccount $inmateAccount)
    {
        $request->merge([
            'payment_date' => $request->filled('payment_date') ? $request->input('payment_date') : null,
            'payment_amount' => $request->input('payment_amount') === '' || $request->input('payment_amount') === null
                ? null
                : $request->input('payment_amount'),
        ]);

        $validated = $request->validate([
            'name'                  => 'required|string|max:255',
            'inmate_id'             => 'nullable|string|max:255',
            'sub_options'           => 'nullable|array',
            'sub_options.*'         => 'string|in:' . implode(',', array_keys(static::subOptionChoices())),
            'sub_exp_date'          => 'nullable|date',
            'sms_number'            => 'nullable|string|max:50',
            'sms_exp_date'          => 'nullable|date',
            'inmate_facility_id'    => 'nullable|exists:inmate_facilities,id',
            'corrlinks_account_id'         => 'nullable|exists:corrlinks_accounts,id',
            'second_corrlinks_account_id'  => 'nullable|exists:corrlinks_accounts,id|different:corrlinks_account_id',
            'remarks'               => 'nullable|string',
            'payment_date'          => 'nullable|date',
            'payment_method'        => 'nullable|string|in:' . implode(',', array_keys(static::paymentMethodChoices())),
            'payment_amount'        => 'nullable|numeric|min:0|max:99999999.99',
            'payee_name'            => 'nullable|string|max:255',
            'payee_email'           => 'nullable|email|max:255',
            'payee_mobile'          => 'nullable|string|max:50',
        ]);
        if (isset($validated['sub_options']) && is_array($validated['sub_options'])) {
            $validated['sub_options'] = implode(', ', $validated['sub_options']);
        } else {
            $validated['sub_options'] = null;
        }
        $validated['payment_method'] = $validated['payment_method'] ?? null;
        if ($validated['payment_method'] === '') {
            $validated['payment_method'] = null;
        }
        if (empty($validated['corrlinks_account_id'])) {
            $validated['corrlinks_account_id'] = null;
        }
        if (empty($validated['second_corrlinks_account_id'])) {
            $validated['second_corrlinks_account_id'] = null;
        }
        $historyService = app(InmateAccountPaymentHistoryService::class);
        $previousPayment = $inmateAccount->only(InmateAccountPaymentHistoryService::TRACKED_FIELDS);

        $inmateAccount->update($validated);
        $inmateAccount->refresh();
        $historyService->recordAfterUpdate($inmateAccount, $previousPayment);

        return redirect($this->listReturnFromRequest($request))
            ->with('success', 'Inmate account updated successfully.');
    }

    public function paymentHistory(InmateAccount $inmateAccount)
    {
        $paymentHistories = $inmateAccount->paymentHistories()->with('user')->get();
        $paymentMethodChoices = static::paymentMethodChoices();

        return view('auth.admin.insidescore.inmate-accounts.partials.payment-history-table', compact(
            'paymentHistories',
            'paymentMethodChoices'
        ));
    }

    public function destroy(Request $request, InmateAccount $inmateAccount)
    {
        $inmateAccount->delete();
        return redirect($this->listReturnFromRequest($request))
            ->with('success', 'Inmate account deleted successfully.');
    }
}
