<?php

namespace App\Http\Controllers;

use App\Models\InmateFacility;
use Illuminate\Http\Request;

class InmateFacilitiesController extends Controller
{
    public function index()
    {
        $items = InmateFacility::orderBy('name')->get();
        return view('auth.admin.insidescore.inmate-facilities.index', compact('items'));
    }

    public function create()
    {
        return view('auth.admin.insidescore.inmate-facilities.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'address'  => 'nullable|string|max:500',
            'city'     => 'nullable|string|max:255',
            'state'    => 'nullable|string|max:100',
            'zip_code' => 'nullable|string|max:20',
        ]);
        InmateFacility::create($validated);
        return redirect()->route('inmate-facilities.index')->with('success', 'Inmate facility created successfully.');
    }

    public function edit(InmateFacility $inmateFacility)
    {
        return view('auth.admin.insidescore.inmate-facilities.edit', compact('inmateFacility'));
    }

    public function update(Request $request, InmateFacility $inmateFacility)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'address'  => 'nullable|string|max:500',
            'city'     => 'nullable|string|max:255',
            'state'    => 'nullable|string|max:100',
            'zip_code' => 'nullable|string|max:20',
        ]);
        $inmateFacility->update($validated);
        return redirect()->route('inmate-facilities.index')->with('success', 'Inmate facility updated successfully.');
    }

    public function destroy(InmateFacility $inmateFacility)
    {
        $inmateFacility->delete();
        return redirect()->route('inmate-facilities.index')->with('success', 'Inmate facility deleted successfully.');
    }
}
