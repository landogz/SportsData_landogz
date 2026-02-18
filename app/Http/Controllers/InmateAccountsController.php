<?php

namespace App\Http\Controllers;

use App\Models\InmateAccount;
use App\Models\InmateFacility;
use App\Models\CorrlinksAccount;
use Illuminate\Http\Request;

class InmateAccountsController extends Controller
{
    /** Sub option choices for the multi-select (stored as comma-separated string). */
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
        $items = InmateAccount::with(['inmateFacility', 'corrlinksAccount'])->orderBy('name')->get();
        return view('auth.admin.insidescore.inmate-accounts.index', compact('items'));
    }

    public function create()
    {
        $inmateFacilities = InmateFacility::orderBy('name')->get();
        $corrlinksAccounts = CorrlinksAccount::orderBy('username')->get();
        $subOptionChoices = static::subOptionChoices();
        return view('auth.admin.insidescore.inmate-accounts.create', compact('inmateFacilities', 'corrlinksAccounts', 'subOptionChoices'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'                  => 'required|string|max:255',
            'inmate_id'             => 'nullable|string|max:255',
            'sub_options'           => 'nullable|array',
            'sub_options.*'         => 'string|in:' . implode(',', array_keys(static::subOptionChoices())),
            'sub_exp_date'          => 'nullable|date',
            'sms_number'            => 'nullable|string|max:50',
            'sms_exp_date'          => 'nullable|date',
            'inmate_facility_id'    => 'nullable|exists:inmate_facilities,id',
            'corrlinks_account_id'  => 'nullable|exists:corrlinks_accounts,id',
            'remarks'               => 'nullable|string',
        ]);
        if (isset($validated['sub_options']) && is_array($validated['sub_options'])) {
            $validated['sub_options'] = implode(', ', $validated['sub_options']);
        } else {
            $validated['sub_options'] = null;
        }
        InmateAccount::create($validated);
        return redirect()->route('inmate-accounts.index')->with('success', 'Inmate account created successfully.');
    }

    public function edit(InmateAccount $inmateAccount)
    {
        $inmateFacilities = InmateFacility::orderBy('name')->get();
        $corrlinksAccounts = CorrlinksAccount::orderBy('username')->get();
        $subOptionChoices = static::subOptionChoices();
        return view('auth.admin.insidescore.inmate-accounts.edit', compact('inmateAccount', 'inmateFacilities', 'corrlinksAccounts', 'subOptionChoices'));
    }

    public function update(Request $request, InmateAccount $inmateAccount)
    {
        $validated = $request->validate([
            'name'                  => 'required|string|max:255',
            'inmate_id'             => 'nullable|string|max:255',
            'sub_options'           => 'nullable|array',
            'sub_options.*'         => 'string|in:' . implode(',', array_keys(static::subOptionChoices())),
            'sub_exp_date'          => 'nullable|date',
            'sms_number'            => 'nullable|string|max:50',
            'sms_exp_date'          => 'nullable|date',
            'inmate_facility_id'    => 'nullable|exists:inmate_facilities,id',
            'corrlinks_account_id'  => 'nullable|exists:corrlinks_accounts,id',
            'remarks'               => 'nullable|string',
        ]);
        if (isset($validated['sub_options']) && is_array($validated['sub_options'])) {
            $validated['sub_options'] = implode(', ', $validated['sub_options']);
        } else {
            $validated['sub_options'] = null;
        }
        $inmateAccount->update($validated);
        return redirect()->route('inmate-accounts.index')->with('success', 'Inmate account updated successfully.');
    }

    public function destroy(InmateAccount $inmateAccount)
    {
        $inmateAccount->delete();
        return redirect()->route('inmate-accounts.index')->with('success', 'Inmate account deleted successfully.');
    }
}
