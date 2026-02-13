<?php

namespace App\Http\Controllers;

use App\Mail\BulkEmail;
use App\Models\EmailList;
use App\Models\BlogPost;
use Illuminate\Support\Facades\DB;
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
            'body'     => $request->input('template') === 'blackbook' ? 'nullable|string' : 'required|string',
            'template' => 'required|string|in:dark,blank,blackbook',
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

        if ($validated['template'] === 'blank') {
            $templateView = 'emails.bulk-email-blank';
        } elseif ($validated['template'] === 'blackbook') {
            $templateView = 'emails.bulk-email-blackbook';
        } else {
            $templateView = 'emails.bulk-email';
        }

        $viewData = [];
        if ($validated['template'] === 'blackbook') {
            $viewData['latestPosts'] = BlogPost::orderBy('created_at', 'desc')->take(2)->get();

            // Get NBA 4 tab settings directly from nba4s (game = 'today', team_id = 0)
            $nbaRow = DB::table('nba4s')
                ->where('team_id', 0)
                ->where('game', 'today')
                ->orderByDesc('id')
                ->first();

            // Normalize middle content so &nbsp / &nbsp; render as space in email (use &#160;)
            $normalizeMiddle = function ($html) {
                if (!is_string($html) || $html === '') {
                    return $html;
                }
                return preg_replace('/&nbsp;?/i', '&#160;', $html);
            };

            if ($nbaRow) {
                $viewData['nba4core'] = [
                    'date'   => $nbaRow->home ?? '',
                    'middle' => $normalizeMiddle($nbaRow->line ?? ''),
                    'wins'   => $nbaRow->away ?? '0',
                    'loss'   => $nbaRow->day ?? '0',
                ];
            }

            // Get CFB 4 tab settings from cfb4s
            $cfbRow = DB::table('cfb4s')
                ->where('team_id', 0)
                ->where('game', 'today')
                ->orderByDesc('id')
                ->first();

            if ($cfbRow) {
                $viewData['cfb4core'] = [
                    'date'   => $cfbRow->home ?? '',
                    'middle' => $normalizeMiddle($cfbRow->line ?? ''),
                    'wins'   => $cfbRow->away ?? '0',
                    'loss'   => $cfbRow->day ?? '0',
                ];
            }

            // Get NFL 4 tab settings from nfl4s
            $nflRow = DB::table('nfl4s')
                ->where('team_id', 0)
                ->where('game', 'today')
                ->orderByDesc('id')
                ->first();

            if ($nflRow) {
                $viewData['nfl4core'] = [
                    'date'   => $nflRow->home ?? '',
                    'middle' => $normalizeMiddle($nflRow->line ?? ''),
                    'wins'   => $nflRow->away ?? '0',
                    'loss'   => $nflRow->day ?? '0',
                ];
            }
        }

        $emailBody = $validated['template'] === 'blackbook'
            ? (string) ($validated['body'] ?? '')
            : $validated['body'];

        try {
            Mail::send(new BulkEmail(
                $toEmails,
                array_values($ccEmails),
                $validated['subject'],
                $emailBody,
                $tempFiles,
                $templateView,
                $viewData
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
