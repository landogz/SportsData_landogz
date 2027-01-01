<?php

namespace App\Http\Controllers;

use App\Mail\BulkEmail;
use App\Models\EmailList;
use App\Models\BlogPost;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use App\Services\EmailListUnsubscribe\EmailListUnsubscribeService;
use App\Services\RomperMarquee\RomperMarqueeEmailNameService;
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
        $inlineImageMap = [];
        $rules = [
            'to_ids'   => 'required|array',
            'to_ids.*' => 'integer|exists:email_list,id',
            'cc'       => 'nullable|string|max:2000',
            'subject'  => 'required|string|max:255',
            'template' => 'required|string|in:dark,blank,blackbook,google,romper_room,romper_marquee,morning_scoreboard',
            'buzz_greeting' => 'nullable|string|max:4000',
            'buzz_body' => 'nullable|string|max:50000',
            'attachments.*' => 'nullable|file|max:10240', // 10MB per file
            'body' => [
                'nullable',
                'string',
                Rule::requiredIf(function () use ($request) {
                    return ! in_array($request->input('template'), ['blackbook', 'google', 'romper_marquee'], true);
                }),
            ],
        ];
        for ($gi = 1; $gi <= 3; $gi++) {
            $rules["google_{$gi}_label"] = 'nullable|string|max:10000';
            $rules["google_{$gi}_sublabel"] = 'nullable|string|max:2000';
            $rules["google_{$gi}_label_right"] = 'nullable|string|max:2000';
            $rules["google_{$gi}_headline"] = 'nullable|string|max:4000';
            $rules["google_{$gi}_body"] = 'nullable|string|max:50000';
            $rules["google_{$gi}_format"] = 'nullable|string|max:100';
            $rules["google_{$gi}_cta_text"] = 'nullable|string|max:500';
            $rules["google_{$gi}_cta_url"] = 'nullable|string|max:2000';
            $rules["google_{$gi}_image"] = 'nullable|image|max:10240';
        }
        $rules['google_3_win'] = 'nullable|string|max:20';
        $rules['google_3_loss'] = 'nullable|string|max:20';
        $rules['google_2_duration_pill'] = 'nullable|string|in:2mins,5mins,off';
        $rules['google_2_show_core_pill'] = 'nullable|string|in:0,1';
        $rules['google_2_show_phone_stats'] = 'nullable|string|in:0,1';
        $rules['google_2_phone_stat_yday'] = 'nullable|string|max:40';
        $rules['google_2_phone_stat_ytd'] = 'nullable|string|max:40';
        $rules['google_2_manual_yday_left'] = 'nullable|string|max:20';
        $rules['google_2_manual_yday_right'] = 'nullable|string|max:20';
        $rules['google_2_manual_ytd_left'] = 'nullable|string|max:20';
        $rules['google_2_manual_ytd_right'] = 'nullable|string|max:20';
        $rules['google_2_phone_band'] = 'nullable|string|max:80';
        $rules['google_2_phone_row1_team'] = 'nullable|string|max:20';
        $rules['google_2_phone_row1_foe'] = 'nullable|string|max:20';
        $rules['google_2_phone_row2_team'] = 'nullable|string|max:20';
        $rules['google_2_phone_row2_foe'] = 'nullable|string|max:20';
        foreach ([
            'google_2_phone_r1_line', 'google_2_phone_r1_home', 'google_2_phone_r1_favs', 'google_2_phone_r1_away', 'google_2_phone_r1_dogs',
            'google_2_phone_r1_play', 'google_2_phone_r1_st',
            'google_2_phone_r2_line', 'google_2_phone_r2_home', 'google_2_phone_r2_favs', 'google_2_phone_r2_away', 'google_2_phone_r2_dogs',
            'google_2_phone_r2_play', 'google_2_phone_r2_st',
            'google_2_phone_row3_team', 'google_2_phone_row3_foe', 'google_2_phone_r3_line',
            'google_2_phone_r3_home', 'google_2_phone_r3_favs', 'google_2_phone_r3_away', 'google_2_phone_r3_dogs',
            'google_2_phone_r3_play', 'google_2_phone_r3_st',
            'google_2_phone_row4_team', 'google_2_phone_row4_foe', 'google_2_phone_r4_line',
            'google_2_phone_r4_home', 'google_2_phone_r4_favs', 'google_2_phone_r4_away', 'google_2_phone_r4_dogs',
            'google_2_phone_r4_play', 'google_2_phone_r4_st',
        ] as $k) {
            $rules[$k] = 'nullable|string|max:40';
        }
        foreach ([
            'google_2_phone_row1_team_logo', 'google_2_phone_row1_foe_logo',
            'google_2_phone_row2_team_logo', 'google_2_phone_row2_foe_logo',
            'google_2_phone_row3_team_logo', 'google_2_phone_row3_foe_logo',
            'google_2_phone_row4_team_logo', 'google_2_phone_row4_foe_logo',
            'google_2_phone_r1_play_logo', 'google_2_phone_r2_play_logo',
            'google_2_phone_r3_play_logo', 'google_2_phone_r4_play_logo',
        ] as $lk) {
            $rules[$lk] = 'nullable|string|max:500';
        }
        $rules['google_2_phone_extra'] = 'nullable|array';
        foreach ([
            'team', 'foe', 'line', 'home', 'favs', 'away', 'dogs', 'play', 'st',
        ] as $ek) {
            $rules['google_2_phone_extra.*.'.$ek] = 'nullable|string|max:80';
        }
        foreach (['team_logo', 'foe_logo', 'play_logo'] as $lk) {
            $rules['google_2_phone_extra.*.'.$lk] = 'nullable|string|max:500';
        }
        $validated = $request->validate($rules);

        // Keep Romper Lobby / email preview buzz in sync whenever admin sends from custom templates.
        if ($validated['template'] !== 'romper_marquee' && ($request->filled('buzz_greeting') || $request->filled('buzz_body'))) {
            app(\App\Services\RomperLobby\RomperBuzzContentService::class)->save(
                $request->input('buzz_greeting'),
                $request->input('buzz_body')
            );
        }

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

        if ($validated['template'] === 'romper_marquee') {
            $templateView = 'emails.raw-html';
        } elseif (in_array($validated['template'], ['blank', 'romper_room', 'morning_scoreboard'], true)) {
            $templateView = 'emails.bulk-email-blank';
        } elseif ($validated['template'] === 'google') {
            $templateView = 'emails.bulk-email-google';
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

        if ($validated['template'] === 'romper_marquee') {
            $emailBody = app(RomperMarqueeController::class)->emailHtml();
        } elseif ($validated['template'] === 'google') {
            [$emailBody, $inlineImageMap] = $this->buildGoogleStyleEmailBody($request);
        } elseif ($validated['template'] === 'blackbook') {
            $emailBody = (string) ($validated['body'] ?? '');
        } else {
            $emailBody = $validated['body'];
        }

        // Ensure email HTML uses absolute asset URLs (many email clients don't load relative /img/... paths).
        // Also fix local dev base URL so images work when sent to real inboxes.
        $targetBase = 'https://sportsdata.com';
        if (is_string($emailBody) && $emailBody !== '') {
            $appUrl = rtrim((string) config('app.url'), '/');
            if ($appUrl !== '' && str_starts_with($appUrl, 'http')) {
                $emailBody = str_replace($appUrl, $targetBase, $emailBody);
            }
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
            // For custom blank / Google-style emails, we alter the weather card per-recipient.
            // Split recipients based on whether they have ip_address in `email_list`.
            $isCustomWeatherTemplate = in_array($validated['template'], ['blank', 'google', 'morning_scoreboard'], true);
            if ($isCustomWeatherTemplate) {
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

                    // Don't mail the sample weather when the lookup came back empty.
                    if ($validated['template'] === 'morning_scoreboard' && ($tempC === null || $tempC === '')) {
                        $emailBodyWithWeather = $injectWeatherLogin((string) $emailBodyWithWeather);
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

                        $bodyToSend = in_array($validated['template'], ['blank', 'romper_room', 'morning_scoreboard'], true)
                            ? $this->stripBlackbookPreviewOuterColumns($emailBodyWithWeather)
                            : $emailBodyWithWeather;

                        $this->sendCustomBodies(
                            $validated['template'],
                            $withIpEmails,
                            array_values($ccEmails),
                            $validated['subject'],
                            $bodyToSend,
                            $tempFiles,
                            $templateView,
                            $viewData,
                            $inlineImageMap
                        );
                        $sentAny = true;
                    } else {
                        // BulkEmail can't personalize one body for multiple recipients,
                        // so we send one email per recipient when names differ.
                        foreach ($rowsForIp as $row) {
                            $emailBodyPersonalized = $injectWeatherName(
                                $emailBodyWithWeather,
                                (string) ($row->name ?? '')
                            );

                            $bodyToSend = in_array($validated['template'], ['blank', 'romper_room', 'morning_scoreboard'], true)
                                ? $this->stripBlackbookPreviewOuterColumns($emailBodyPersonalized)
                                : $emailBodyPersonalized;

                            $this->sendCustomBodies(
                                $validated['template'],
                                [(string) $row->email],
                                array_values($ccEmails),
                                $validated['subject'],
                                $bodyToSend,
                                $tempFiles,
                                $templateView,
                                $viewData,
                                $inlineImageMap
                            );
                            $sentAny = true;
                        }
                    }
                }

                if (!empty($withoutIpEmails)) {
                    $emailBodyNoWeather = $injectWeatherLogin((string) $emailBody);
                    if (in_array($validated['template'], ['blank', 'romper_room', 'morning_scoreboard'], true)) {
                        $emailBodyNoWeather = $this->stripBlackbookPreviewOuterColumns($emailBodyNoWeather);
                    }
                    $this->sendCustomBodies(
                        $validated['template'],
                        $withoutIpEmails,
                        array_values($ccEmails),
                        $validated['subject'],
                        $emailBodyNoWeather,
                        $tempFiles,
                        $templateView,
                        $viewData,
                        $inlineImageMap
                    );
                    $sentAny = true;
                }

                if (!$sentAny) {
                    $message = 'No recipients found with valid IP data.';
                    if ($request->expectsJson()) {
                        return response()->json(['success' => false, 'message' => $message], 422);
                    }
                }
            } elseif ($validated['template'] === 'romper_marquee') {
                $names = app(RomperMarqueeEmailNameService::class);
                $unsub = app(EmailListUnsubscribeService::class);
                $recipientRows->each(function ($row) use ($emailBody, $names, $unsub, $ccEmails, $validated, $tempFiles, $templateView, $viewData, $inlineImageMap) {
                    $email = trim((string) $row->email);
                    if ($email === '') {
                        return;
                    }

                    $url = $unsub->inboxUrl($email);
                    $body = $unsub->inject(
                        $names->inject((string) $emailBody, $names->firstName($row->name ?? '', $email)),
                        $url
                    );

                    Mail::send(new BulkEmail(
                        [$email],
                        array_values($ccEmails),
                        $validated['subject'],
                        $body,
                        $tempFiles,
                        $templateView,
                        $viewData,
                        $inlineImageMap,
                        $unsub->mailHeaders($url)
                    ));
                });
            } else {
                Mail::send(new BulkEmail(
                    $toEmails,
                    array_values($ccEmails),
                    $validated['subject'],
                    $emailBody,
                    $tempFiles,
                    $templateView,
                    $viewData,
                    $inlineImageMap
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

    /**
     * Google-style template: three marketing sections with optional image upload per section.
     */
    private function buildGoogleStyleEmailBody(Request $request): array
    {
        $defaults = config('email_google_style.sections');
        $buzzGreeting = (string) $request->input('buzz_greeting', '');
        $buzzBody = (string) $request->input('buzz_body', '');
        $sections = [];
        $inlineImageMap = [];
        for ($i = 0; $i < 3; $i++) {
            $n = $i + 1;
            $base = $defaults[$i] ?? [];
            $imageUrl = $base['image_url'] ?? '';
            $imageLocalPath = null;
            if ($request->hasFile("google_{$n}_image")) {
                $f = $request->file("google_{$n}_image");
                if ($f && $f->isValid()) {
                    $path = $f->store('email-google-sections', 'public');
                    $imageLocalPath = storage_path('app/public/' . $path);
                    $imageUrl = asset('storage/' . $path);
                }
            }
            if ($imageLocalPath === null) {
                $resolved = $this->resolveGoogleEmailImageUrl((string) $imageUrl);
                $imageUrl = $resolved['url'];
                $imageLocalPath = $resolved['localPath'];
            }
            if (is_string($imageLocalPath) && is_file($imageLocalPath)) {
                $placeholder = '__EC_INLINE_IMG_' . $n . '__';
                $inlineImageMap[$placeholder] = $imageLocalPath;
                $imageUrl = $placeholder;
            }

            $row = array_merge($base, [
                'label' => $request->input("google_{$n}_label", $base['label'] ?? ''),
                'sublabel' => $request->input("google_{$n}_sublabel", $base['sublabel'] ?? ''),
                'label_right' => $request->input("google_{$n}_label_right", $base['label_right'] ?? ''),
                'headline' => $request->input("google_{$n}_headline", $base['headline'] ?? ''),
                'body' => $request->input("google_{$n}_body", $base['body'] ?? ''),
                'phone_greeting' => $n === 1 ? $buzzGreeting : $request->input("google_{$n}_headline", $base['headline'] ?? ''),
                'phone_body' => $n === 1 ? $buzzBody : $request->input("google_{$n}_body", $base['body'] ?? ''),
                'format' => $request->input("google_{$n}_format", $base['format'] ?? 'NBA4core'),
                'cta_text' => $request->input("google_{$n}_cta_text", $base['cta_text'] ?? ''),
                'cta_url' => $request->input("google_{$n}_cta_url", $base['cta_url'] ?? 'https://sportsdata.com/lobby'),
                'image_url' => $imageUrl,
            ]);
            if ($n === 3) {
                $row['s3_win'] = $request->input('google_3_win', $base['s3_win'] ?? '0');
                $row['s3_loss'] = $request->input('google_3_loss', $base['s3_loss'] ?? '0');
            }
            if ($n === 2) {
                $row['duration_pill'] = $request->input('google_2_duration_pill', $base['duration_pill'] ?? '2mins');
                $row['show_core_pill'] = $request->input('google_2_show_core_pill', $base['show_core_pill'] ?? '1');
                $row['show_phone_stats'] = $request->input('google_2_show_phone_stats', $base['show_phone_stats'] ?? '1');
                $row['phone_stat_yday'] = $request->input('google_2_phone_stat_yday', $base['phone_stat_yday'] ?? 'Y');
                $row['phone_stat_ytd'] = $request->input('google_2_phone_stat_ytd', $base['phone_stat_ytd'] ?? 'Y');
                $row['manual_yday_left'] = $request->input('google_2_manual_yday_left', $base['manual_yday_left'] ?? '');
                $row['manual_yday_right'] = $request->input('google_2_manual_yday_right', $base['manual_yday_right'] ?? '');
                $row['manual_ytd_left'] = $request->input('google_2_manual_ytd_left', $base['manual_ytd_left'] ?? '');
                $row['manual_ytd_right'] = $request->input('google_2_manual_ytd_right', $base['manual_ytd_right'] ?? '');
                $row['s2_phone_band'] = $request->input('google_2_phone_band', $base['s2_phone_band'] ?? '');
                $row['s2_phone_row1_team'] = $request->input('google_2_phone_row1_team', $base['s2_phone_row1_team'] ?? '');
                $row['s2_phone_row1_team_logo'] = $request->input('google_2_phone_row1_team_logo', $base['s2_phone_row1_team_logo'] ?? '');
                $row['s2_phone_row1_foe'] = $request->input('google_2_phone_row1_foe', $base['s2_phone_row1_foe'] ?? '');
                $row['s2_phone_row1_foe_logo'] = $request->input('google_2_phone_row1_foe_logo', $base['s2_phone_row1_foe_logo'] ?? '');
                $row['s2_phone_row2_team'] = $request->input('google_2_phone_row2_team', $base['s2_phone_row2_team'] ?? '');
                $row['s2_phone_row2_team_logo'] = $request->input('google_2_phone_row2_team_logo', $base['s2_phone_row2_team_logo'] ?? '');
                $row['s2_phone_row2_foe'] = $request->input('google_2_phone_row2_foe', $base['s2_phone_row2_foe'] ?? '');
                $row['s2_phone_row2_foe_logo'] = $request->input('google_2_phone_row2_foe_logo', $base['s2_phone_row2_foe_logo'] ?? '');
                $row['s2_phone_r1_line'] = $request->input('google_2_phone_r1_line', $base['s2_phone_r1_line'] ?? '');
                $row['s2_phone_r1_home'] = $request->input('google_2_phone_r1_home', $base['s2_phone_r1_home'] ?? '');
                $row['s2_phone_r1_favs'] = $request->input('google_2_phone_r1_favs', $base['s2_phone_r1_favs'] ?? '');
                $row['s2_phone_r1_away'] = $request->input('google_2_phone_r1_away', $base['s2_phone_r1_away'] ?? '');
                $row['s2_phone_r1_dogs'] = $request->input('google_2_phone_r1_dogs', $base['s2_phone_r1_dogs'] ?? '');
                $row['s2_phone_r1_play'] = $request->input('google_2_phone_r1_play', $base['s2_phone_r1_play'] ?? '');
                $row['s2_phone_r1_play_logo'] = $request->input('google_2_phone_r1_play_logo', $base['s2_phone_r1_play_logo'] ?? '');
                $row['s2_phone_r1_st'] = $request->input('google_2_phone_r1_st', $base['s2_phone_r1_st'] ?? '');
                $row['s2_phone_r2_line'] = $request->input('google_2_phone_r2_line', $base['s2_phone_r2_line'] ?? '');
                $row['s2_phone_r2_home'] = $request->input('google_2_phone_r2_home', $base['s2_phone_r2_home'] ?? '');
                $row['s2_phone_r2_favs'] = $request->input('google_2_phone_r2_favs', $base['s2_phone_r2_favs'] ?? '');
                $row['s2_phone_r2_away'] = $request->input('google_2_phone_r2_away', $base['s2_phone_r2_away'] ?? '');
                $row['s2_phone_r2_dogs'] = $request->input('google_2_phone_r2_dogs', $base['s2_phone_r2_dogs'] ?? '');
                $row['s2_phone_r2_play'] = $request->input('google_2_phone_r2_play', $base['s2_phone_r2_play'] ?? '');
                $row['s2_phone_r2_play_logo'] = $request->input('google_2_phone_r2_play_logo', $base['s2_phone_r2_play_logo'] ?? '');
                $row['s2_phone_r2_st'] = $request->input('google_2_phone_r2_st', $base['s2_phone_r2_st'] ?? '');
                $row['s2_phone_row3_team'] = $request->input('google_2_phone_row3_team', $base['s2_phone_row3_team'] ?? '');
                $row['s2_phone_row3_team_logo'] = $request->input('google_2_phone_row3_team_logo', $base['s2_phone_row3_team_logo'] ?? '');
                $row['s2_phone_row3_foe'] = $request->input('google_2_phone_row3_foe', $base['s2_phone_row3_foe'] ?? '');
                $row['s2_phone_row3_foe_logo'] = $request->input('google_2_phone_row3_foe_logo', $base['s2_phone_row3_foe_logo'] ?? '');
                $row['s2_phone_r3_line'] = $request->input('google_2_phone_r3_line', $base['s2_phone_r3_line'] ?? '');
                $row['s2_phone_r3_home'] = $request->input('google_2_phone_r3_home', $base['s2_phone_r3_home'] ?? '');
                $row['s2_phone_r3_favs'] = $request->input('google_2_phone_r3_favs', $base['s2_phone_r3_favs'] ?? '');
                $row['s2_phone_r3_away'] = $request->input('google_2_phone_r3_away', $base['s2_phone_r3_away'] ?? '');
                $row['s2_phone_r3_dogs'] = $request->input('google_2_phone_r3_dogs', $base['s2_phone_r3_dogs'] ?? '');
                $row['s2_phone_r3_play'] = $request->input('google_2_phone_r3_play', $base['s2_phone_r3_play'] ?? '');
                $row['s2_phone_r3_play_logo'] = $request->input('google_2_phone_r3_play_logo', $base['s2_phone_r3_play_logo'] ?? '');
                $row['s2_phone_r3_st'] = $request->input('google_2_phone_r3_st', $base['s2_phone_r3_st'] ?? '');
                $row['s2_phone_row4_team'] = $request->input('google_2_phone_row4_team', $base['s2_phone_row4_team'] ?? '');
                $row['s2_phone_row4_team_logo'] = $request->input('google_2_phone_row4_team_logo', $base['s2_phone_row4_team_logo'] ?? '');
                $row['s2_phone_row4_foe'] = $request->input('google_2_phone_row4_foe', $base['s2_phone_row4_foe'] ?? '');
                $row['s2_phone_row4_foe_logo'] = $request->input('google_2_phone_row4_foe_logo', $base['s2_phone_row4_foe_logo'] ?? '');
                $row['s2_phone_r4_line'] = $request->input('google_2_phone_r4_line', $base['s2_phone_r4_line'] ?? '');
                $row['s2_phone_r4_home'] = $request->input('google_2_phone_r4_home', $base['s2_phone_r4_home'] ?? '');
                $row['s2_phone_r4_favs'] = $request->input('google_2_phone_r4_favs', $base['s2_phone_r4_favs'] ?? '');
                $row['s2_phone_r4_away'] = $request->input('google_2_phone_r4_away', $base['s2_phone_r4_away'] ?? '');
                $row['s2_phone_r4_dogs'] = $request->input('google_2_phone_r4_dogs', $base['s2_phone_r4_dogs'] ?? '');
                $row['s2_phone_r4_play'] = $request->input('google_2_phone_r4_play', $base['s2_phone_r4_play'] ?? '');
                $row['s2_phone_r4_play_logo'] = $request->input('google_2_phone_r4_play_logo', $base['s2_phone_r4_play_logo'] ?? '');
                $row['s2_phone_r4_st'] = $request->input('google_2_phone_r4_st', $base['s2_phone_r4_st'] ?? '');
                $extraIn = $request->input('google_2_phone_extra', $base['s2_phone_extra'] ?? []);
                $s2PhoneExtra = [];
                if (is_array($extraIn)) {
                    foreach ($extraIn as $er) {
                        if (! is_array($er)) {
                            continue;
                        }
                        $s2PhoneExtra[] = [
                            'team' => (string) ($er['team'] ?? ''),
                            'team_logo' => (string) ($er['team_logo'] ?? ''),
                            'foe' => (string) ($er['foe'] ?? ''),
                            'foe_logo' => (string) ($er['foe_logo'] ?? ''),
                            'line' => (string) ($er['line'] ?? ''),
                            'home' => (string) ($er['home'] ?? ''),
                            'favs' => (string) ($er['favs'] ?? ''),
                            'away' => (string) ($er['away'] ?? ''),
                            'dogs' => (string) ($er['dogs'] ?? ''),
                            'play' => (string) ($er['play'] ?? ''),
                            'play_logo' => (string) ($er['play_logo'] ?? ''),
                            'st' => (string) ($er['st'] ?? ''),
                        ];
                    }
                }
                $row['s2_phone_extra'] = $s2PhoneExtra;
                $snapshot = $this->buildGoogleSection2Snapshot((string) $row['format']);
                $row['s2_date'] = $snapshot['date'];
                $row['s2_middle'] = $snapshot['middle'];
                $row['s2_wins'] = $snapshot['wins'];
                $row['s2_loss'] = $snapshot['loss'];
                $row['s2_year'] = $snapshot['year'];
            }
            $sections[] = $row;
        }

        return [view('emails.google-style.sections', ['sections' => $sections])->render(), $inlineImageMap];
    }

    private function buildGoogleSection2Snapshot(string $format): array
    {
        $tableByFormat = [
            'NBA4core' => 'nba4s',
            'CFB4core' => 'cfb4s',
            'NFL4core' => 'nfl4s',
            'CBB4core' => 'cbb4s',
        ];
        $table = $tableByFormat[$format] ?? $tableByFormat['NBA4core'];

        $fallback = [
            'date' => '--',
            'middle' => 'Q1 • Games 1-10',
            'wins' => '--',
            'loss' => '--',
            'year' => date('Y'),
        ];

        try {
            $row = DB::table($table)
                ->where('team_id', 0)
                ->where('game', 'today')
                ->orderByDesc('id')
                ->first();
        } catch (\Throwable $e) {
            return $fallback;
        }

        if (!$row) {
            return $fallback;
        }

        $clean = function ($value): string {
            $text = trim((string) $value);
            if ($text === '') {
                return '';
            }
            $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $text = str_replace("\xc2\xa0", ' ', $text);
            return trim(strip_tags($text));
        };

        $date = $clean($row->home ?? '');
        $middle = $clean($row->line ?? '');
        $wins = $clean($row->away ?? '');
        $loss = $clean($row->day ?? '');

        return [
            'date' => $date !== '' ? $date : $fallback['date'],
            'middle' => $middle !== '' ? $middle : $fallback['middle'],
            'wins' => $wins !== '' ? $wins : $fallback['wins'],
            'loss' => $loss !== '' ? $loss : $fallback['loss'],
            'year' => date('Y'),
        ];
    }

    /**
     * Resolve Google-style section image URL to absolute URL.
     */
    private function resolveGoogleEmailImageUrl(string $url): array
    {
        $url = trim($url);
        if ($url === '') {
            return ['url' => $url, 'localPath' => null];
        }

        if (str_starts_with($url, '/img/')) {
            $localPath = public_path(ltrim($url, '/'));
            return [
                'url' => asset(ltrim($url, '/')),
                'localPath' => is_file($localPath) ? $localPath : null,
            ];
        }

        return ['url' => $url, 'localPath' => null];
    }

    /**
     * Sent mail: keep only the 2nd and 3rd columns of the main four-col grid.
     * Admin web preview still shows all four columns; stripping runs server-side after personalization.
     */
    private function stripBlackbookPreviewOuterColumns(string $html): string
    {
        if ($html === '' || stripos($html, 'four-col') === false) {
            return $html;
        }

        libxml_use_internal_errors(true);
        $dom = new \DOMDocument();
        $dom->encoding = 'UTF-8';
        $wrapped = '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body>' . $html . '</body></html>';
        $loaded = @$dom->loadHTML($wrapped);
        libxml_clear_errors();
        if (!$loaded) {
            return $html;
        }

        $xpath = new \DOMXPath($dom);
        $tables = $xpath->query("//table[contains(concat(' ', normalize-space(@class), ' '), ' four-col ')]");
        if (!$tables || $tables->length === 0) {
            return $html;
        }

        foreach ($tables as $table) {
            $tr = $xpath->query('tbody/tr[1]', $table)->item(0);
            if (!$tr) {
                $tr = $xpath->query('tr[1]', $table)->item(0);
            }
            if (!$tr) {
                continue;
            }
            $tds = $xpath->query('./td', $tr);
            if ($tds->length < 4) {
                continue;
            }
            $tr->removeChild($tds->item(3));
            $tds = $xpath->query('./td', $tr);
            if ($tds->length < 3) {
                continue;
            }
            $tr->removeChild($tds->item(0));

            $class = $table->getAttribute('class');
            if (stripos($class, 'email-send-middle-only') === false) {
                $table->setAttribute('class', trim($class . ' email-send-middle-only'));
            }
        }

        $body = $dom->getElementsByTagName('body')->item(0);
        if (!$body) {
            return $html;
        }
        $inner = '';
        foreach ($body->childNodes as $child) {
            $inner .= $dom->saveHTML($child);
        }

        return $inner;
    }

    /**
     * Morning Scoreboard sells passes, so each recipient gets their own unsubscribe link.
     * Other custom templates keep the existing batch send.
     *
     * @param  list<string>  $emails
     * @param  list<string>  $ccEmails
     * @param  list<array{path: string, name: string}>  $tempFiles
     * @param  array<string, mixed>  $viewData
     * @param  array<string, string>  $inlineImageMap
     */
    private function sendCustomBodies(
        string $template,
        array $emails,
        array $ccEmails,
        string $subject,
        string $body,
        array $tempFiles,
        string $templateView,
        array $viewData,
        array $inlineImageMap
    ): void {
        if ($template !== 'morning_scoreboard') {
            Mail::send(new BulkEmail(
                $emails,
                $ccEmails,
                $subject,
                $body,
                $tempFiles,
                $templateView,
                $viewData,
                $inlineImageMap
            ));

            return;
        }

        $unsub = app(EmailListUnsubscribeService::class);
        foreach ($emails as $email) {
            $email = trim((string) $email);
            if ($email === '') {
                continue;
            }
            $url = $unsub->inboxUrl($email);
            Mail::send(new BulkEmail(
                [$email],
                $ccEmails,
                $subject,
                $unsub->inject($body, $url),
                $tempFiles,
                $templateView,
                $viewData,
                $inlineImageMap,
                $unsub->mailHeaders($url)
            ));
        }
    }
}
