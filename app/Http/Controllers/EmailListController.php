<?php

namespace App\Http\Controllers;

use App\Models\EmailList;
use Illuminate\Http\Request;

class EmailListController extends Controller
{
    /**
     * Display a listing of the email list entries.
     */
    public function index()
    {
        $entries = EmailList::orderBy('created_at', 'desc')->get();
        return view('auth.admin.email-list.index', compact('entries'));
    }

    /**
     * Show the form for creating a new entry.
     */
    public function create()
    {
        return view('auth.admin.email-list.create');
    }

    /**
     * Store a newly created entry.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:email_list,email',
            'name'  => 'nullable|string|max:255',
        ], [
            'email.unique' => 'This email is already in the list.',
        ]);

        // Save admin-added entry IP for audit trail
        EmailList::create($validated + ['ip_address' => $request->ip()]);

        return redirect()->route('email-list.index')
            ->with('success', 'Entry added successfully.');
    }

    /**
     * Show the form for editing the specified entry.
     */
    public function edit(EmailList $emailList)
    {
        return view('auth.admin.email-list.edit', compact('emailList'));
    }

    /**
     * Update the specified entry.
     */
    public function update(Request $request, EmailList $emailList)
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:email_list,email,' . $emailList->id,
            'name'  => 'nullable|string|max:255',
        ], [
            'email.unique' => 'This email is already in the list.',
        ]);

        $emailList->update($validated);

        return redirect()->route('email-list.index')
            ->with('success', 'Entry updated successfully.');
    }

    /**
     * Remove the specified entry.
     */
    public function destroy($id)
    {
        EmailList::findOrFail($id)->delete();

        return redirect()->route('email-list.index')
            ->with('success', 'Entry removed successfully.');
    }
}
