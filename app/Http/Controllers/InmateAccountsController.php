<?php

namespace App\Http\Controllers;

use App\Models\InmateAccount;
use App\Models\InmateFacility;
use App\Models\CorrlinksAccount;
use App\Services\InmateAccounts\InmateAccountPaymentHistoryService;
use Illuminate\Http\Request;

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

    public function index()
    {
        $items = InmateAccount::with(['inmateFacility', 'corrlinksAccount', 'secondCorrlinksAccount'])->orderBy('name')->get();
        $paymentMethodChoices = static::paymentMethodChoices();

        return view('auth.admin.insidescore.inmate-accounts.index', compact('items', 'paymentMethodChoices'));
    }

    public function create()
    {
        $inmateFacilities = InmateFacility::orderBy('name')->get();
        $corrlinksAccounts = CorrlinksAccount::orderBy('username')->get();
        $subOptionChoices = static::subOptionChoices();
        $paymentMethodChoices = static::paymentMethodChoices();

        return view('auth.admin.insidescore.inmate-accounts.create', compact('inmateFacilities', 'corrlinksAccounts', 'subOptionChoices', 'paymentMethodChoices'));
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

        return redirect()->route('inmate-accounts.index')->with('success', 'Inmate account created successfully.');
    }

    public function edit(InmateAccount $inmateAccount)
    {
        $inmateFacilities = InmateFacility::orderBy('name')->get();
        $corrlinksAccounts = CorrlinksAccount::orderBy('username')->get();
        $subOptionChoices = static::subOptionChoices();
        $paymentMethodChoices = static::paymentMethodChoices();

        $inmateAccount->load(['paymentHistories.user']);
        $paymentHistories = $inmateAccount->paymentHistories;

        return view('auth.admin.insidescore.inmate-accounts.edit', compact(
            'inmateAccount',
            'inmateFacilities',
            'corrlinksAccounts',
            'subOptionChoices',
            'paymentMethodChoices',
            'paymentHistories'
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

        return redirect()->route('inmate-accounts.edit', $inmateAccount)->with('success', 'Inmate account updated successfully.');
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

    public function destroy(InmateAccount $inmateAccount)
    {
        $inmateAccount->delete();
        return redirect()->route('inmate-accounts.index')->with('success', 'Inmate account deleted successfully.');
    }
}
