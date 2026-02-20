<?php

namespace App\Http\Controllers;

use App\Models\InmateAccount;
use App\Models\MailMessage;
use Illuminate\Http\Request;

class MailboxController extends Controller
{
    public function index()
    {
        return view('auth.admin.mailbox.inbox');
    }

    public function create()
    {
        $inmateAccounts = InmateAccount::orderBy('name')->get(['id', 'name', 'inmate_id']);
        return view('auth.admin.mailbox.create', compact('inmateAccounts'));
    }

    public function store(Request $request)
    {
        $send = $request->has('send');
        $rules = [
            'subject' => $send ? 'required|string|max:255' : 'nullable|string|max:255',
            'body' => $send ? 'required|string' : 'nullable|string',
            'recipients' => 'nullable|array',
            'recipients.*' => 'exists:inmate_accounts,id',
        ];
        if ($send) {
            $rules['recipients'] = 'required|array|min:1';
        }
        $messages = [
            'recipients.required' => 'Please select at least one recipient.',
            'recipients.min' => 'Please select at least one recipient.',
        ];
        $validated = $request->validate($rules, $messages);

        $message = MailMessage::create([
            'user_id' => $request->user()->id,
            'subject' => $validated['subject'] ?? '(No subject)',
            'body' => $validated['body'] ?? '',
            'is_draft' => !$send,
            'sent_at' => $send ? now() : null,
        ]);

        if (!empty($validated['recipients'])) {
            $message->recipients()->sync($validated['recipients']);
        }

        if ($send) {
            return redirect()->route('mailbox.sent')->with('success', 'Message sent successfully.');
        }
        return redirect()->route('mailbox.drafts')->with('success', 'Draft saved.');
    }

    public function drafts()
    {
        $drafts = MailMessage::with('recipients')
            ->where('user_id', auth()->id())
            ->where('is_draft', true)
            ->orderByDesc('updated_at')
            ->paginate(15);
        return view('auth.admin.mailbox.drafts', compact('drafts'));
    }

    public function sent()
    {
        $sent = MailMessage::with('recipients')
            ->where('user_id', auth()->id())
            ->where('is_draft', false)
            ->orderByDesc('sent_at')
            ->paginate(15);
        return view('auth.admin.mailbox.sent', compact('sent'));
    }
}
