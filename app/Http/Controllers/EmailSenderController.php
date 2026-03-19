<?php

namespace App\Http\Controllers;

use App\Mail\BulkEmail;
use App\Models\EmailList;
use App\Models\BlogPost;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Services\Weather\WeatherApiService;

class EmailSenderController extends Controller
{
    public function index()
    {
        $contacts = EmailList::orderBy('email')->get();
        return view('auth.admin.email-sender.index', compact('contacts'));
    }

    public function send(Request $request, WeatherApiService $weatherApiService)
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
            ->select(['id', 'email', 'name', 'ip_address'])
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
            // Toggle weather card: hide .weather-details and show .weather-login-cta.
            // The HTML block is already present in the Blade template; we only switch visibility per recipient.
            $html = str_replace(
                'class="weather-details" style="display:block;"',
                'class="weather-details" style="display:none;"',
                $html
            );
            $html = str_replace(
                'class="weather-login-cta" style="display:none;text-align:center;"',
                'class="weather-login-cta" style="display:block;text-align:center;"',
                $html
            );

            // Hide top radial decoration for NO IP
            $html = str_replace(
                'class="weather-blob-details" style="position:absolute;top:-18px;left:-18px;width:80px;height:80px;background:radial-gradient(circle at 30% 30%,rgba(255,255,255,0.95),rgba(255,255,255,0.1));border-radius:40px;display:block;"',
                'class="weather-blob-details" style="position:absolute;top:-18px;left:-18px;width:80px;height:80px;background:radial-gradient(circle at 30% 30%,rgba(255,255,255,0.95),rgba(255,255,255,0.1));border-radius:40px;display:none;"',
                $html
            );

            // Hide Marc Lawrence for NO IP
            $html = str_replace(
                'class="weather-name-details weather-name ec-weather-name" style="position:relative;z-index:1;font-family:\'Oswald\',Arial,sans-serif;font-size:13px;font-weight:700;color:#ffffff;text-align:left;margin-top:6px;letter-spacing:0.06em;display:block;"',
                'class="weather-name-details weather-name ec-weather-name" style="position:relative;z-index:1;font-family:\'Oswald\',Arial,sans-serif;font-size:13px;font-weight:700;color:#ffffff;text-align:left;margin-top:6px;letter-spacing:0.06em;display:none;"',
                $html
            );

            // Hide weather icon for NO IP (plain button only).
            $html = str_replace(
                '<div class="weather-icon-details" style="font-size:30px;filter:drop-shadow(0 2px 4px rgba(15,23,42,0.4));line-height:1;">⛅</div>',
                '<div class="weather-icon-details" style="display:none;font-size:30px;filter:drop-shadow(0 2px 4px rgba(15,23,42,0.4));line-height:1;">⛅</div>',
                $html
            );

            return $html;
        };

        $injectWeatherName = function (string $html, string $name): string {
            $name = trim($name);
            if ($name === '') {
                return $html;
            }

            $safeName = htmlspecialchars($name, ENT_QUOTES);

            // Replace the inner text of the weather card name.
            return preg_replace_callback(
                '/(<div class="weather-name-details[^"]*"[^>]*>)(.*?)(<\\/div>)/s',
                function ($m) use ($safeName) {
                    return $m[1] . $safeName . $m[3];
                },
                $html,
                1
            );
        };

        try {
            // For custom/blank emails, we can alter the weather card per-recipient.
            // Split recipients based on whether they have ip_address in `email_list`.
            if ($validated['template'] === 'blank') {
                $withIpRows = $recipientRows->filter(function ($r) {
                    return !empty($r->ip_address);
                })->pluck('email')->toArray();

                $withoutIpRows = $recipientRows->filter(function ($r) {
                    return empty($r->ip_address);
                });

                $withoutIpEmails = $withoutIpRows->pluck('email')->toArray();

                // Group with-IP recipients by ip_address so we can fetch realtime weather per location.
                $withIpGroups = $recipientRows
                    ->filter(function ($r) {
                        return !empty($r->ip_address);
                    })
                    ->groupBy('ip_address');

                $sentAny = false;

                foreach ($withIpGroups as $ipAddress => $rowsForIp) {
                    $withIpEmails = $rowsForIp->pluck('email')->toArray();
                    if (empty($withIpEmails)) {
                        continue;
                    }

                    $weatherPayload = $weatherApiService->getCurrentWeatherByIp((string) $ipAddress);

                    $tempC = $weatherPayload['tempC'] ?? null;
                    $desc = $weatherPayload['desc'] ?? '';
                    $iconUrl = $weatherPayload['iconUrl'] ?? null;
                    $localHour = $weatherPayload['localHour'] ?? null;
                    $localtimeStr = $weatherPayload['localtime'] ?? null;
                    $tzId = $weatherPayload['tzId'] ?? null;

                    // Normalize description (remove trailing spaces, capitalize first letter)
                    $desc = is_string($desc) ? trim($desc) : '';
                    if ($desc !== '') {
                        $desc = mb_strtolower($desc);
                        $desc = mb_convert_case($desc, MB_CASE_TITLE, 'UTF-8');
                        $desc = rtrim($desc, '.');
                    }

                    $hour = is_int($localHour) ? $localHour : now()->hour;
                    $baseGreeting = $hour < 12 ? 'Good Morning' : ($hour < 18 ? 'Good Afternoon' : 'Good Evening');
                    $weatherGreeting = $baseGreeting;

                    // Update email header greeting/date to match weatherapi local time.
                    $emailBodyWithWeather = $emailBody;
                    $headerDateLine = now()->format('l, F j, Y');
                    if (is_string($localtimeStr) && $localtimeStr !== '') {
                        try {
                            if (is_string($tzId) && $tzId !== '') {
                                $headerDateLine = \Carbon\Carbon::createFromFormat('Y-m-d H:i', $localtimeStr, $tzId)->format('l, F j, Y');
                            } else {
                                $headerDateLine = \Carbon\Carbon::createFromFormat('Y-m-d H:i', $localtimeStr)->format('l, F j, Y');
                            }
                        } catch (\Throwable $e) {
                            $headerDateLine = now()->format('l, F j, Y');
                        }
                    }

                    $safeHeaderGreeting = htmlspecialchars($weatherGreeting, ENT_QUOTES);
                    $safeHeaderDate = htmlspecialchars($headerDateLine, ENT_QUOTES);

                    $emailBodyWithWeather = preg_replace_callback(
                        '/(<strong class="ec-header-greeting"[^>]*>)(.*?)(<\\/strong>)/s',
                        function ($m) use ($safeHeaderGreeting) {
                            return $m[1] . $safeHeaderGreeting . $m[3];
                        },
                        $emailBodyWithWeather,
                        1
                    );

                    $emailBodyWithWeather = preg_replace_callback(
                        '/(<span class="ec-header-date"[^>]*>)(.*?)(<\\/span>)/s',
                        function ($m) use ($safeHeaderDate) {
                            return $m[1] . $safeHeaderDate . $m[3];
                        },
                        $emailBodyWithWeather,
                        1
                    );

                    if ($tempC !== null && $tempC !== '') {
                        $safeTempC = htmlspecialchars((string) $tempC, ENT_QUOTES);
                        $emailBodyWithWeather = preg_replace_callback(
                            '/(<div class="weather-temp ec-weather-temp"[^>]*>)(.*?)(<\\/div>)/s',
                            function ($m) use ($safeTempC) {
                                return $m[1] . $safeTempC . '°' . $m[3];
                            },
                            $emailBodyWithWeather,
                            1
                        );
                    }

                    if ($desc !== '') {
                        $safeDesc = htmlspecialchars($desc, ENT_QUOTES);
                        $emailBodyWithWeather = preg_replace_callback(
                            '/(<div class="weather-desc ec-weather-desc"[^>]*>)(.*?)(<\\/div>)/s',
                            function ($m) use ($safeDesc) {
                                return $m[1] . $safeDesc . $m[3];
                            },
                            $emailBodyWithWeather,
                            1
                        );
                    }

                    // Update greeting pill
                    $safeGreeting = htmlspecialchars($weatherGreeting, ENT_QUOTES);
                    $emailBodyWithWeather = preg_replace_callback(
                        '/(<div class="weather-greeting"[^>]*>)(.*?)(<\\/div>)/s',
                        function ($m) use ($safeGreeting) {
                            return $m[1] . $safeGreeting . $m[3];
                        },
                        $emailBodyWithWeather,
                        1
                    );

                    // Update icon: show realtime icon for WITH IP, keep weather-icon-login hidden.
                    if (is_string($iconUrl) && $iconUrl !== '') {
                        // alt="" avoids showing stray text like "Weather" when the image is blocked by the email client.
                        $iconHtml = '<img src="' . $iconUrl . '" alt="" width="36" height="36" style="display:block;margin:0 auto;border:0;outline:none;text-decoration:none;"/>';
                        $emailBodyWithWeather = preg_replace_callback(
                            '/(<div class="weather-icon-details"[^>]*>)(.*?)(<\\/div>)/s',
                            function ($m) use ($iconHtml) {
                                return $m[1] . $iconHtml . $m[3];
                            },
                            $emailBodyWithWeather,
                            1
                        );
                    }

                    // Replace the weather card name ("Marc Lawrence") with email_list.name.
                    $uniqueNames = $rowsForIp
                        ->pluck('name')
                        ->map(fn ($n) => trim((string) $n))
                        ->filter(fn ($n) => $n !== '')
                        ->unique()
                        ->values()
                        ->all();

                    if (count($uniqueNames) <= 1) {
                        $nameToUse = $uniqueNames[0] ?? '';
                        $emailBodyWithWeather = $injectWeatherName($emailBodyWithWeather, (string) $nameToUse);

                        Mail::send(new BulkEmail(
                            $withIpEmails,
                            array_values($ccEmails),
                            $validated['subject'],
                            $emailBodyWithWeather,
                            $tempFiles,
                            $templateView,
                            $viewData
                        ));
                        $sentAny = true;
                    } else {
                        // BulkEmail can't personalize one body for multiple recipients,
                        // so we send one email per recipient when names differ.
                        foreach ($rowsForIp as $row) {
                            $emailBodyPersonalized = $injectWeatherName(
                                $emailBodyWithWeather,
                                (string) ($row->name ?? '')
                            );

                            Mail::send(new BulkEmail(
                                [(string) $row->email],
                                array_values($ccEmails),
                                $validated['subject'],
                                $emailBodyPersonalized,
                                $tempFiles,
                                $templateView,
                                $viewData
                            ));
                            $sentAny = true;
                        }
                    }
                }

                if (!empty($withoutIpEmails)) {
                    $emailBodyNoWeather = $injectWeatherLogin((string) $emailBody);
                    Mail::send(new BulkEmail(
                        $withoutIpEmails,
                        array_values($ccEmails),
                        $validated['subject'],
                        $emailBodyNoWeather,
                        $tempFiles,
                        $templateView,
                        $viewData
                    ));
                    $sentAny = true;
                }

                if (!$sentAny) {
                    $message = 'No recipients found with valid IP data.';
                    if ($request->expectsJson()) {
                        return response()->json(['success' => false, 'message' => $message], 422);
                    }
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
