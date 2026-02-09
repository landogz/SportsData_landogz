<?php

namespace App\Http\Controllers;

use App\Mail\BulkEmail;
use App\Models\EmailList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class EmailSenderController extends Controller
{
    public function index()
    {
        $contacts = EmailList::orderBy('email')->get();
        return view('auth.admin.email-sender.index', compact('contacts'));
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'to_ids'   => 'required|array',
            'to_ids.*' => 'integer|exists:email_list,id',
            'cc'       => 'nullable|string|max:2000',
            'subject'  => 'required|string|max:255',
            'body'     => 'required|string',
            'attachments.*' => 'nullable|file|max:10240', // 10MB per file
        ]);

        $toEmails = EmailList::whereIn('id', $validated['to_ids'])->pluck('email')->toArray();
        if (empty($toEmails)) {
            $msg = 'Select at least one recipient.';
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return back()->withInput()->with('error', $msg);
        }

        $ccEmails = [];
        if (!empty(trim($validated['cc'] ?? ''))) {
            $ccEmails = array_map('trim', explode(',', $validated['cc']));
            $ccEmails = array_filter($ccEmails, function ($e) {
                return filter_var($e, FILTER_VALIDATE_EMAIL);
            });
        }

        $tempFiles = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                if ($file->isValid()) {
                    $path = $file->store('temp-email-attachments');
                    $tempFiles[] = [
                        'path' => storage_path('app/' . $path),
                        'name' => $file->getClientOriginalName(),
                    ];
                }
            }
        }

        try {
            Mail::send(new BulkEmail(
                $toEmails,
                array_values($ccEmails),
                $validated['subject'],
                $validated['body'],
                $tempFiles
            ));
        } catch (\Throwable $e) {
            foreach ($tempFiles as $f) {
                if (is_file($f['path'])) @unlink($f['path']);
            }
            throw $e;
        } finally {
            foreach ($tempFiles as $f) {
                if (is_file($f['path'])) @unlink($f['path']);
            }
        }

        $message = 'Email sent successfully to ' . count($toEmails) . ' recipient(s).';
        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => $message]);
        }
        return redirect()->route('email-sender.index')->with('success', $message);
    }
}
