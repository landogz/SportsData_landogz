<?php

namespace App\Http\Controllers;

use App\Models\CorrlinksAccount;
use Illuminate\Http\Request;

class CorrlinksAccountsController extends Controller
{
    public function index()
    {
        $items = CorrlinksAccount::orderBy('username')->get();
        return view('auth.admin.insidescore.corrlinks-accounts.index', compact('items'));
    }

    public function create()
    {
        return view('auth.admin.insidescore.corrlinks-accounts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:255',
            'password' => 'required|string|max:255',
            'google_password' => 'nullable|string|max:255',
        ]);
        CorrlinksAccount::create($validated);
        return redirect()->route('corrlinks-accounts.index')->with('success', 'Corrlinks account created successfully.');
    }

    public function edit(CorrlinksAccount $corrlinksAccount)
    {
        return view('auth.admin.insidescore.corrlinks-accounts.edit', compact('corrlinksAccount'));
    }

    public function update(Request $request, CorrlinksAccount $corrlinksAccount)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:255',
            'password' => 'required|string|max:255',
            'google_password' => 'nullable|string|max:255',
        ]);
        $corrlinksAccount->update($validated);
        return redirect()->route('corrlinks-accounts.index')->with('success', 'Corrlinks account updated successfully.');
    }

    public function destroy(CorrlinksAccount $corrlinksAccount)
    {
        $corrlinksAccount->delete();
        return redirect()->route('corrlinks-accounts.index')->with('success', 'Corrlinks account deleted successfully.');
    }
}
