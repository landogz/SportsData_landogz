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

        $recipientRows = EmailList::whereIn('id', $validated['to_ids'])
            ->select(['id', 'email', 'ip_address'])
            ->get();

        $toEmails = $recipientRows->pluck('email')->toArray();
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

        // Ensure email HTML uses absolute asset URLs (many email clients don't load relative /img/... paths).
        // Also fix local dev base URL so images work when sent to real inboxes.
        $targetBase = 'https://sportsdata.com';
        if (is_string($emailBody) && $emailBody !== '') {
            $emailBody = str_replace(
                ['http://127.0.0.1:8000', 'http://localhost:8000'],
                $targetBase,
                $emailBody
            );

            // Convert common relative image URLs to absolute.
            $emailBody = str_replace('src="/img/', 'src="' . $targetBase . '/img/', $emailBody);
            $emailBody = str_replace("src='/img/", "src='" . $targetBase . "/img/", $emailBody);
            $emailBody = str_replace('href="/img/', 'href="' . $targetBase . '/img/', $emailBody);
            $emailBody = str_replace("href='/img/", "href='" . $targetBase . "/img/", $emailBody);
            $emailBody = str_replace("url('/img/", "url('" . $targetBase . "/img/", $emailBody);
            $emailBody = str_replace('url("/img/', 'url("' . $targetBase . '/img/', $emailBody);
            $emailBody = str_replace('url(/img/', 'url(' . $targetBase . '/img/', $emailBody);

            // Email clients are sensitive to spaces in image URLs; percent-encode spaces inside /img/... tokens only.
            // Important: stop at quote/apostrophe/closing parenthesis so we don't encode unrelated style text.
            $emailBody = preg_replace_callback(
                '/(https?:\/\/sportsdata\.com\/img\/)([^"\'\)]+)/',
                function ($m) {
                    return $m[1] . str_replace(' ', '%20', $m[2]);
                },
                $emailBody
            );
        }

        $loginUrl = 'https://sportsdata.com/login';
        $injectWeatherLogin = function (string $html) use ($loginUrl): string {
            // Replace weather card content with a login call-to-action.
            $newGreeting = '<div class="weather-greeting" style="background:rgba(15,23,42,0.25);color:#fff;font-family:\'Oswald\',Arial,sans-serif;font-size:10px;font-weight:600;padding:2px 8px;border-radius:999px;letter-spacing:0.08em;text-transform:uppercase;">'
                . '<a href="' . $loginUrl . '" style="color:#fff;text-decoration:none;">Login for Weather Checkup</a>'
                . '</div>';
            $newTemp = '<div class="weather-temp ec-weather-temp" style="font-family:\'Oswald\',Arial,sans-serif;font-size:24px;font-weight:700;color:#ffffff;margin-top:4px;line-height:1;">--°</div>';
            $newDesc = '<div class="weather-desc ec-weather-desc" style="font-size:10px;color:#e0f2fe;font-weight:600;letter-spacing:0.04em;line-height:1.2;max-width:100%;word-break:break-word;">'
                . 'Sign in to view local weather.<br>'
                . '<a href="' . $loginUrl . '" style="color:#e0f2fe;text-decoration:underline;">Weather Checkup</a>'
                . '</div>';

            $html = preg_replace('/<div class="weather-greeting"[^>]*>.*?<\\/div>/s', $newGreeting, $html, 1) ?? $html;
            $html = preg_replace('/<div class="weather-temp ec-weather-temp"[^>]*>.*?<\\/div>/s', $newTemp, $html, 1) ?? $html;
            $html = preg_replace('/<div class="weather-desc ec-weather-desc"[^>]*>.*?<\\/div>/s', $newDesc, $html, 1) ?? $html;

            return $html;
        };

        try {
            // For custom/blank emails, we can alter the weather card per-recipient.
            // Split recipients based on whether they have ip_address in `email_list`.
            if ($validated['template'] === 'blank') {
                $withIp = $recipientRows->filter(function ($r) {
                    return !empty($r->ip_address);
                })->pluck('email')->toArray();

                $withoutIp = $recipientRows->filter(function ($r) {
                    return empty($r->ip_address);
                })->pluck('email')->toArray();

                if (!empty($withIp)) {
                    Mail::send(new BulkEmail(
                        $withIp,
                        array_values($ccEmails),
                        $validated['subject'],
                        $emailBody,
                        $tempFiles,
                        $templateView,
                        $viewData
                    ));
                }

                if (!empty($withoutIp)) {
                    $emailBodyNoWeather = $injectWeatherLogin((string) $emailBody);
                    Mail::send(new BulkEmail(
                        $withoutIp,
                        array_values($ccEmails),
                        $validated['subject'],
                        $emailBodyNoWeather,
                        $tempFiles,
                        $templateView,
                        $viewData
                    ));
                }
            } else {
                Mail::send(new BulkEmail(
                    $toEmails,
                    array_values($ccEmails),
                    $validated['subject'],
                    $emailBody,
                    $tempFiles,
                    $templateView,
                    $viewData
                ));
            }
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
