@php
  $rc = $resultsCenter ?? app(\App\Services\Email\ResultsCenterDataService::class)->get();
  $buzz = $romperBuzz ?? app(\App\Services\RomperLobby\RomperBuzzContentService::class)->get();
  $board = $scoreboard ?? app(\App\Services\MorningScoreboard\MorningScoreboardService::class)->get($rc);
  $min = $rc['minutes'] ?? [];
  $core = $rc['core'] ?? [];
  $kpis = $rc['kpis'] ?? [];
  $featured = $board['featured'] ?? [];

  $greeting = (string) ($buzz['greeting'] ?? 'Good Morning Everyone');
  $paragraphs = array_filter(array_map('trim', preg_split("/\n{2,}/", (string) ($buzz['body'] ?? '')) ?: []), 'strlen');

  $minSport = (string) ($min['sport'] ?? '');
  $tiles = [
      'ms-minutes' => [
          'title' => trim('2 Mins '.($minSport !== '2mins' ? $minSport.' ' : '').($min['date'] ?? '')),
          'data' => $min,
          'profitLabel' => "Y'Day Profit",
      ],
      'ms-core' => [
          'title' => (string) ($core['label'] ?? '4 Core'),
          'data' => $core,
          'profitLabel' => 'Profit',
      ],
  ];

  $symbol = config('member_center.currency_symbol', '$');
  $offers = [];
  foreach (['early' => 'one sport', 'daily' => 'all sports'] as $code => $scope) {
      $price = config("member_center.plans.{$code}.price");
      if ($price !== null) {
          $offers[] = $symbol.rtrim(rtrim(number_format((float) $price, 2), '0'), '.').' for '.$scope;
      }
  }

  // The controller only rewrites APP_URL and :8000, so map any local host here.
  $link = static fn (string $path): string => preg_replace('#^https?://(?:localhost|127\.0\.0\.1)(?::\d+)?#i', 'https://sportsdata.com', url($path));
  // Relative /img/ paths load in the preview; the controller makes them absolute on send.
  $img = static function (?string $path) use ($link): string {
      $path = trim((string) $path);
      if ($path === '' || preg_match('#^https?://#i', $path)) {
          return $path;
      }
      $path = '/'.ltrim($path, '/');

      return str_starts_with($path, '/img/') ? str_replace(' ', '%20', $path) : $link($path);
  };

  $font = 'font-family:Arial,Helvetica,sans-serif;';
  $display = "font-family:'Oswald',Arial,Helvetica,sans-serif;";
  $tbl = 'cellpadding="0" cellspacing="0" border="0" role="presentation"';
  $orange = 'background-color:#ff9800;background-image:linear-gradient(90deg,#ffb74d 0%,#ff9800 45%,#e65100 100%);';
  $dark = ['valueSize' => '15px', 'cellBg' => '#262a36', 'labelColor' => '#b8bfcc', 'valueColor' => '#ffffff'];
  $tone = static fn (?string $t): ?string => ['win' => '#4ade80', 'won' => '#4ade80', 'loss' => '#ff7b7b', 'lost' => '#ff7b7b'][$t] ?? null;
  $profitTone = static function ($profit) use ($tone): ?string {
      $n = (float) preg_replace('/[^0-9.\-]/', '', (string) $profit);

      return $tone($n > 0 ? 'win' : ($n < 0 ? 'loss' : null));
  };

  $ledgers = [
      ['SDXperts', $rc['sdx']['win'] ?? 0, $rc['sdx']['loss'] ?? 0, $rc['sdx']['profit'] ?? '0'],
      ['2 Mins Reports', $min['win'] ?? 0, $min['loss'] ?? 0, $min['profit'] ?? '0'],
      ['Marquee', $rc['marquee']['win'] ?? 0, $rc['marquee']['loss'] ?? 0, $rc['marquee']['profit'] ?? '0'],
      ['SDXperts 30 days', $kpis['wins'] ?? 0, $kpis['losses'] ?? 0, $kpis['profit'] ?? '0'],
      [$core['date'] ?? ($core['label'] ?? '4 Core'), $core['win'] ?? 0, $core['loss'] ?? 0, $core['profit'] ?? '0'],
  ];
  $coreLeagues = array_filter($core['leagues'] ?? [], static fn ($l) => (int) ($l['win'] ?? 0) + (int) ($l['loss'] ?? 0) > 0);
  $wheels = [
      'MQ' => ['/img/romper-marquee/mlogo.png', 40],
      '2M' => ['/img/homepage-v2/2-mins-wheel.jpg', 48],
      '4C' => ['/img/homepage-v2/4-core-wheel.png', 48],
  ];
  $balls = ['CFB' => '/img/football.png', 'NFL' => '/img/football.png', 'NBA' => '/img/balllogo.png'];
  ob_start();
@endphp
<style>
  @media only screen and (max-width: 640px) {
    .ms-col { width: 100% !important; }
  }
</style>
<table width="100%" {!! $tbl !!} bgcolor="#e8e4de" style="border-collapse:collapse;width:100%;background-color:#e8e4de;">
  <tr>
    <td align="center" style="padding:0;">
      <!--[if mso]><table width="900" cellpadding="0" cellspacing="0" border="0" role="presentation"><tr><td><![endif]-->
      <table width="100%" {!! $tbl !!} bgcolor="#ffffff" style="width:100%;max-width:900px;margin:0 auto;background-color:#ffffff;border-collapse:separate;table-layout:fixed;">

        {{-- 1. RECAP banner --}}
        <tr>
          <td bgcolor="#383838" style="background-color:#383838;padding:12px 16px;">
            <table width="100%" {!! $tbl !!} style="width:100%;border-collapse:collapse;">
              <tr>
                <td width="44" valign="middle" style="width:44px;"><img src="/img/newsletter-img.png" alt="" width="36" height="37" style="display:block;width:36px;height:auto;border:0;border-radius:50%;"></td>
                <td align="left" valign="middle" style="text-align:left;">
                  <div style="{!! $display !!}font-size:20px;font-weight:700;line-height:24px;color:#ffffff;">Sports<span style="color:#FF9800;">Data</span></div>
                  <div style="{{ $font }}font-size:11px;line-height:15px;letter-spacing:1px;text-transform:uppercase;color:#c8c8c8;">Morning Scoreboard</div>
                </td>
              </tr>
            </table>
          </td>
        </tr>
        <tr><td height="6" bgcolor="#ff9800" style="height:6px;font-size:0;line-height:0;{!! $orange !!}">&nbsp;</td></tr>

        <tr>
          <td align="center" style="padding:0 8px 20px;font-size:0;line-height:0;">
            <!--[if mso]><table width="884" cellpadding="0" cellspacing="0" border="0" role="presentation"><tr><![endif]-->
                  <!--[if mso]><td width="442" valign="top"><![endif]-->
                  <div class="ms-col" style="display:inline-block;width:50%;min-width:50%;max-width:100%;width:calc((540px - 100%) * 540);vertical-align:top;text-align:left;font-size:14px;line-height:1.4;">
                    <table width="100%" {!! $tbl !!} style="width:100%;border-collapse:collapse;table-layout:fixed;">
        {{-- 1. RECAP banner --}}
        <tr>
          <td style="padding:16px 8px 0;">
            <table width="100%" {!! $tbl !!} style="width:100%;border-collapse:separate;">
              <tr>
                <td align="center" bgcolor="#e8890c" style="background-color:#e8890c;border-radius:12px;font-size:0;line-height:0;">
                  <img src="/img/recap%20header.jpeg" alt="RECAP" width="420" style="display:block;width:100%;height:auto;border:0;border-radius:12px;{{ $font }}font-size:32px;line-height:60px;font-weight:700;color:#ffffff;">
                </td>
              </tr>
            </table>
          </td>
        </tr>

        <tr>
          <td style="padding:16px 8px 0;">
            <table width="100%" {!! $tbl !!} style="width:100%;border-collapse:separate;border:3px solid #e65100;border-radius:10px;">
              <tr>
                <td bgcolor="#ff9800" style="{!! $orange !!}border-radius:7px 7px 0 0;padding:8px 12px;text-align:left;{!! $display !!}font-size:18px;font-weight:700;line-height:24px;color:#111111;">
                  <img src="/img/bee.png" alt="" width="24" height="24" style="display:inline-block;width:24px;height:24px;vertical-align:middle;border:0;margin-right:6px;">What's Buzzing
                </td>
              </tr>
              <tr>
                <td style="padding:14px 14px 4px;text-align:left;">
                  <div class="ms-greeting" style="{{ $font }}font-size:20px;font-weight:700;color:#222222;line-height:1.3;margin:0 0 10px;word-break:break-word;">{{ $greeting }}</div>
                  <div class="ms-body" style="font-family:Georgia,'Times New Roman',serif;font-size:16px;color:#333333;line-height:1.6;word-break:break-word;">
                    @foreach($paragraphs as $paragraph)
                      <p style="margin:0 0 12px;">{!! nl2br(e($paragraph)) !!}</p>
                    @endforeach
                  </div>
                </td>
              </tr>
            </table>
          </td>
        </tr>

{{-- 3. Sports Recap --}}
        <tr>
          <td style="padding:24px 8px 0;">
            @include('emails.morning-scoreboard.partials.heading', ['heading' => 'Sports Recap'])
            <table width="100%" {!! $tbl !!} style="width:100%;border-collapse:separate;">
              <tr>
                <td align="center" bgcolor="#0f1c3f" style="background-color:#0f1c3f;border-radius:10px;padding:6px 2px;font-size:0;line-height:0;">
                  @foreach($tiles as $key => $tile)
                    <div style="font-size:14px;line-height:1.3;">
                      <table width="100%" {!! $tbl !!} style="width:100%;border-collapse:collapse;">
                        <tr>
                          <td style="padding:6px;">
                            @include('emails.romper-room.partials.results-score-card', [
                              'cardKey' => $key,
                              'large' => true,
                              'title' => $tile['title'],
                              'win' => $tile['data']['win'] ?? 0,
                              'loss' => $tile['data']['loss'] ?? 0,
                              'profit' => $tile['data']['profit'] ?? '0',
                              'profitLabel' => $tile['profitLabel'],
                            ])
                          </td>
                        </tr>
                      </table>
                    </div>
                  @endforeach
                </td>
              </tr>
            </table>
          </td>
        </tr>

{{-- 5. Marquee --}}
        <tr>
          <td style="padding:24px 8px 0;">
            @include('emails.morning-scoreboard.partials.heading', ['heading' => 'Marquee'])
            <table width="100%" {!! $tbl !!} style="width:100%;border-collapse:separate;">
              <tr>
                <td align="center" bgcolor="#2c1810" style="background-color:#2c1810;border:3px solid #e65100;border-radius:12px;padding:14px 10px;text-align:center;{{ $font }}color:#ffffff;">
                  <div style="{!! $display !!}font-size:13px;font-weight:700;line-height:18px;letter-spacing:1px;text-transform:uppercase;color:#ffb74d;margin:0 0 10px;">Spotlight pick</div>
                  @if($featured)
                    @php
                      $fName = trim((string) ($featured['name'] ?? 'Featured'));
                      $fPhoto = $img($featured['photo'] ?? '');
                      $fUrl = trim((string) ($featured['url'] ?? ''));
                      $fUrl = preg_match('#^(https?://|/)#i', $fUrl) ? $link($fUrl) : '';
                      $fRecord = ! empty($featured['l10']) ? $featured['l10'].' L10' : (! empty($featured['yday']) ? $featured['yday']." Y'D" : '');
                      $fResult = ! empty($featured['result_show']) ? trim(($featured['result_display'] ?? '').' '.($featured['result_label'] ?? '')) : 'Pending';
                    @endphp
                    @if($fPhoto !== '')
                      <img src="{{ $fPhoto }}" alt="{{ $fName }}" width="88" style="display:block;margin:0 auto 8px;width:88px;height:auto;border:0;border-radius:10px;">
                    @endif
                    <div style="{!! $display !!}font-size:22px;font-weight:700;line-height:28px;color:#ffffff;word-break:break-word;">{{ $fName }}</div>
                    <div style="font-size:13px;line-height:18px;color:#e7d5c8;margin:0 0 8px;">SportsData Expert{{ $fRecord !== '' ? ' · '.$fRecord : '' }}</div>
                    @include('emails.morning-scoreboard.partials.stats', [
                      'cellBg' => '#383838', 'labelColor' => '#d4d4d4', 'valueColor' => '#ffffff', 'valueSize' => '16px',
                      'stats' => [
                        ['Odds', ($featured['odds'] ?? '') ?: '—', '#ffb74d'],
                        [($featured['wager_type'] ?? '') ?: 'Wager', ($featured['line'] ?? '') ?: '—'],
                        ['Result', $fResult, $tone($featured['result_tone'] ?? null)],
                      ],
                    ])
                    <table width="100%" {!! $tbl !!} style="width:100%;border-collapse:collapse;table-layout:fixed;margin:10px 0 14px;">
                      <tr>
                        @foreach(['away', 'home'] as $side)
                          @php
                            $team = $featured[$side] ?? [];
                            $logo = $img($team['logo'] ?? '');
                            $isPick = ($featured['pick_side'] ?? '') === $side;
                          @endphp
                          @if($side === 'home')
                            <td width="14%" align="center" valign="middle" style="width:14%;text-align:center;font-size:14px;font-weight:700;color:#e7d5c8;">vs</td>
                          @endif
                          <td width="43%" align="center" valign="top" style="width:43%;text-align:center;">
                            @if($logo !== '')
                              <img src="{{ $logo }}" alt="" width="44" style="display:block;margin:0 auto 4px;width:44px;height:auto;border:0;">
                            @endif
                            <div style="{{ $font }}font-size:14px;font-weight:700;line-height:18px;color:{{ $isPick ? '#ffb74d' : '#ffffff' }};word-break:break-word;">{{ $team['name'] ?? ucfirst($side) }}</div>
                          </td>
                        @endforeach
                      </tr>
                    </table>
                    @include('emails.morning-scoreboard.partials.button', ['btnHref' => $fUrl ?: $link('/romper-marquee'), 'btnLabel' => $fUrl ? 'View Pick' : 'Open Marquee', 'btnBg' => '#ff9800', 'btnColor' => '#111111'])
                  @else
                    <img src="/img/romper-marquee/mlogo.png" alt="" width="56" style="display:block;margin:0 auto 10px;width:56px;height:auto;border:0;">
                    <div style="font-size:15px;line-height:22px;color:#ffffff;margin:0 0 14px;">Featured pick coming soon.</div>
                    @include('emails.morning-scoreboard.partials.button', ['btnHref' => $link('/romper-marquee'), 'btnLabel' => 'Open Marquee', 'btnBg' => '#ff9800', 'btnColor' => '#111111'])
                  @endif
                </td>
              </tr>
            </table>
          </td>
        </tr>

{{-- 7. Daily sales area --}}
        <tr>
          <td style="padding:24px 8px 0;">
            <table width="100%" {!! $tbl !!} style="width:100%;border-collapse:separate;">
              <tr>
                <td align="center" bgcolor="#fff4e5" style="background-color:#fff4e5;border:3px solid #e65100;border-radius:12px;padding:20px 14px;text-align:center;{{ $font }}">
                  <div style="{!! $display !!}font-size:22px;font-weight:700;color:#222222;line-height:1.3;margin:0 0 6px;">Unlock today's 2 Mins</div>
                  @if($offers)
                    <div style="font-size:16px;color:#333333;line-height:1.5;margin:0 0 14px;">Day pass: {{ implode(' or ', $offers) }}</div>
                  @endif
                  @include('emails.morning-scoreboard.partials.button', ['btnHref' => $link('/subscriptions'), 'btnLabel' => "Get today's pass", 'btnBg' => '#ff9800', 'btnColor' => '#111111'])
                  <div style="border-top:1px solid #f0c89a;margin:20px 0 0;padding:16px 0 12px;font-size:15px;color:#333333;line-height:1.5;">Talk over today's games with us.</div>
                  @include('emails.morning-scoreboard.partials.button', ['btnHref' => $link('/live-chat'), 'btnLabel' => 'Join live chat', 'btnBg' => '#001E5F'])
                </td>
              </tr>
            </table>
          </td>
        </tr>
                    </table>
                  </div>
                  <!--[if mso]></td><![endif]-->
                  <!--[if mso]><td width="442" valign="top"><![endif]-->
                  <div class="ms-col" style="display:inline-block;width:50%;min-width:50%;max-width:100%;width:calc((540px - 100%) * 540);vertical-align:top;text-align:left;font-size:14px;line-height:1.4;">
                    <table width="100%" {!! $tbl !!} style="width:100%;border-collapse:collapse;table-layout:fixed;">
        {{-- 2. Weather and greeting. Class names and the two toggle styles are matched by EmailSenderController. --}}
        <tr>
          <td style="padding:16px 8px 0;">
            <table width="100%" {!! $tbl !!} style="width:100%;border-collapse:separate;">
              <tr>
                <td bgcolor="#3b6fe0" style="background-color:#3b6fe0;background-image:linear-gradient(135deg,#3d8fe0 0%,#3b6fe0 40%,#4263eb 100%);border-radius:16px;padding:16px;text-align:left;">
                  <div class="weather-details" style="display:block;">
                    <table width="100%" {!! $tbl !!} style="width:100%;border-collapse:collapse;">
                      <tr>
                        <td valign="middle" style="text-align:left;">
                          <div class="weather-greeting" style="{!! $display !!}font-size:13px;font-weight:700;line-height:18px;letter-spacing:1px;text-transform:uppercase;color:#ffffff;">Good Morning</div>
                          <div class="weather-name-details" style="{!! $display !!}font-size:24px;font-weight:700;line-height:30px;color:#ffffff;word-break:break-word;"></div>
                          <div style="{{ $font }}font-size:13px;line-height:18px;color:#e8f1ff;margin-top:4px;"><span class="ec-header-date">{{ now('America/New_York')->format('l, F j, Y') }}</span></div>
                        </td>
                        <td width="110" valign="middle" align="center" style="width:110px;text-align:center;padding-left:8px;">
                          <div class="weather-icon-details" style="font-size:32px;line-height:36px;text-align:center;">⛅</div>
                          <div class="weather-temp ec-weather-temp" style="{!! $display !!}font-size:30px;font-weight:700;line-height:36px;color:#ffffff;">25°</div>
                          <div class="weather-desc ec-weather-desc" style="{{ $font }}font-size:13px;font-weight:700;line-height:17px;color:#ffffff;word-break:break-word;">Partly Cloudy</div>
                        </td>
                      </tr>
                    </table>
                  </div>
                  <div class="weather-login-cta" style="display:none;text-align:center;">
                    @include('emails.morning-scoreboard.partials.button', ['btnHref' => $link('/login'), 'btnLabel' => 'Login for Weather Checkup', 'btnBg' => '#1e3a8a'])
                  </div>
                </td>
              </tr>
            </table>
          </td>
        </tr>

{{-- 4. Key Performance Indicators --}}
        <tr>
          <td style="padding:24px 8px 0;">
            @include('emails.morning-scoreboard.partials.heading', ['heading' => 'Key Performance Indicators'])
            <table width="100%" {!! $tbl !!} style="width:100%;border-collapse:separate;">
              <tr>
                <td bgcolor="#111319" style="background-color:#111319;border-radius:12px;padding:14px 10px;text-align:left;{{ $font }}color:#ffffff;">
                  <div style="{!! $display !!}font-size:17px;font-weight:700;line-height:24px;color:#ffb74d;padding:0 4px 6px;">Results <span style="{{ $font }}font-size:12px;font-weight:400;color:#b8bfcc;">&middot; Energy &middot; Pleasure</span></div>
                  <table width="100%" {!! $tbl !!} style="width:100%;border-collapse:collapse;table-layout:fixed;{{ $font }}">
                    <tr style="font-size:11px;line-height:16px;text-transform:uppercase;color:#b8bfcc;">
                      <td width="46%" style="width:46%;padding:4px;color:#b8bfcc;font-weight:700;">Ledger</td>
                      <td width="26%" align="center" style="width:26%;padding:4px 2px;text-align:center;color:#b8bfcc;font-weight:700;">W-L</td>
                      <td width="28%" align="right" style="width:28%;padding:4px;text-align:right;color:#b8bfcc;font-weight:700;">Profit</td>
                    </tr>
                    @foreach($ledgers as [$ledger, $w, $l, $p])
                      <tr>
                        <td style="padding:7px 4px;border-top:1px solid #2c303c;font-size:14px;line-height:18px;font-weight:700;color:#ffffff;word-break:break-word;">{{ $ledger }}</td>
                        <td align="center" style="padding:7px 2px;border-top:1px solid #2c303c;text-align:center;white-space:nowrap;font-size:14px;line-height:18px;color:#ffffff;">{{ (int) $w }}-{{ (int) $l }}</td>
                        <td align="right" style="padding:7px 4px;border-top:1px solid #2c303c;text-align:right;font-size:14px;line-height:18px;font-weight:700;color:{{ $profitTone($p) ?? '#ffffff' }};">{{ $p }}</td>
                      </tr>
                    @endforeach
                    @foreach($coreLeagues as $lg)
                      @php $lp = (int) ($lg['profit'] ?? 0); @endphp
                      <tr>
                        <td style="padding:5px 4px 5px 14px;border-top:1px solid #2c303c;font-size:13px;line-height:17px;color:#c9d0de;">4 Core {{ $lg['label'] ?? ($lg['league'] ?? '') }}</td>
                        <td align="center" style="padding:5px 2px;border-top:1px solid #2c303c;text-align:center;white-space:nowrap;font-size:13px;line-height:17px;color:#c9d0de;">{{ (int) ($lg['win'] ?? 0) }}-{{ (int) ($lg['loss'] ?? 0) }}</td>
                        <td align="right" style="padding:5px 4px;border-top:1px solid #2c303c;text-align:right;font-size:13px;line-height:17px;color:{{ $profitTone($lp) ?? '#c9d0de' }};">{{ $lp > 0 ? '+'.$lp : $lp }}</td>
                      </tr>
                    @endforeach
                  </table>
                  <div style="padding:10px 4px 0;text-align:center;font-size:14px;line-height:20px;">
                    <a href="{{ $link('/romper-lobby') }}" target="_blank" rel="noopener" style="display:inline-block;padding:12px 10px;color:#ffb74d;font-weight:700;text-decoration:underline;">Open Lobby</a>
                    <a href="{{ $link('/alltime') }}" target="_blank" rel="noopener" style="display:inline-block;padding:12px 10px;color:#ffb74d;font-weight:700;text-decoration:underline;">All Time</a>
                  </div>

                  @foreach($board['tabs'] ?? [] as $tab)
                    @php
                      $ready = ! empty($tab['ready']);
                      [$wheelSrc, $wheelW] = $wheels[$tab['wheel'] ?? '4C'] ?? $wheels['4C'];
                    @endphp
                    <table width="100%" {!! $tbl !!} style="width:100%;border-collapse:separate;margin-top:12px;">
                      <tr>
                        <td bgcolor="#1a1d26" style="background-color:#1a1d26;border:1px solid #2f3442;border-radius:10px;padding:10px 6px;text-align:left;{{ $font }}">
                          <table width="100%" {!! $tbl !!} style="width:100%;border-collapse:collapse;">
                            <tr>
                              <td width="60" align="center" valign="middle" style="width:60px;text-align:center;"><img src="{{ $wheelSrc }}" alt="" width="{{ $wheelW }}" style="display:block;margin:0 auto;width:{{ $wheelW }}px;height:auto;border:0;border-radius:6px;"></td>
                              <td valign="middle" style="padding-left:6px;text-align:left;">
                                <div style="{!! $display !!}font-size:17px;font-weight:700;line-height:22px;color:#ffb74d;">{{ $tab['label'] ?? '' }}</div>
                                <div style="{{ $font }}font-size:12px;line-height:16px;color:#b8bfcc;">{{ ($tab['footnote'] ?? null) ?: ($ready ? '' : 'Ledger coming soon · same Energy / Pleasure model') }}</div>
                              </td>
                            </tr>
                          </table>
                          @if($ready)
                            <div style="font-size:0;line-height:0;text-align:center;">
                              <!--[if mso]><table width="380" cellpadding="0" cellspacing="0" border="0" role="presentation"><tr><![endif]-->
                              @foreach($tab['groups'] ?? [] as $group)
                                <!--[if mso]><td width="190" valign="top"><![endif]-->
                                <div class="ms-col" style="display:inline-block;width:50%;min-width:50%;max-width:100%;width:calc((370px - 100%) * 370);vertical-align:top;font-size:14px;line-height:1.3;">
                                  <div style="{{ $font }}font-size:12px;font-weight:700;line-height:16px;letter-spacing:1px;text-transform:uppercase;text-align:left;padding:10px 4px 2px;color:{{ ($group['variant'] ?? '') === 'pleasure' ? '#4ade80' : '#93c5fd' }};">{{ $group['label'] ?? '' }}</div>
                                  @include('emails.morning-scoreboard.partials.stats', $dark + ['stats' => array_map(static fn ($m) => [$m['label'] ?? '', $m['value'] ?? '', $tone($m['tone'] ?? null)], $group['metrics'] ?? [])])
                                </div>
                                <!--[if mso]></td><![endif]-->
                              @endforeach
                              <!--[if mso]></tr></table><![endif]-->
                            </div>
                            @if(! empty($tab['recap_url']))
                              <div style="text-align:center;{{ $font }}font-size:14px;line-height:20px;"><a href="{{ $link($tab['recap_url']) }}" target="_blank" rel="noopener" style="display:inline-block;padding:12px 10px;color:#ffb74d;font-weight:700;text-decoration:underline;">See yday Results &rarr;</a></div>
                            @endif
                          @endif
                        </td>
                      </tr>
                    </table>
                  @endforeach
                </td>
              </tr>
            </table>
          </td>
        </tr>

{{-- 6. The Pulse --}}
        <tr>
          <td style="padding:24px 8px 0;">
            @include('emails.morning-scoreboard.partials.heading', ['heading' => 'The Pulse'])
            <table width="100%" {!! $tbl !!} style="width:100%;border-collapse:separate;">
              <tr>
                <td bgcolor="#f4f6fb" style="background-color:#f4f6fb;border:1px solid #dde2ee;border-radius:12px;padding:12px 8px 14px;text-align:left;{{ $font }}">
                  <div style="text-align:center;font-size:12px;font-weight:700;line-height:16px;letter-spacing:1px;text-transform:uppercase;color:#c62828;">Score Buzz</div>
                  <div style="text-align:center;font-size:14px;line-height:20px;color:#4b5568;margin:4px 0 12px;">How the board is running: favorites against the spread and the over/under lean.</div>
                  @forelse($board['pulses'] ?? [] as $sport => $pulse)
                    @php
                      $upsets = (int) ($pulse['su']['upsets'] ?? 0);
                      $streak = $pulse['streak'] ?? null;
                    @endphp
                    <table width="100%" {!! $tbl !!} style="width:100%;border-collapse:separate;margin:0 0 12px;">
                      <tr>
                        <td bgcolor="#ffffff" style="background-color:#ffffff;border:1px solid #dde2ee;border-radius:10px;padding:10px 6px;">
                          <table width="100%" {!! $tbl !!} style="width:100%;border-collapse:collapse;margin:0 0 4px;">
                            <tr>
                              <td width="36" valign="middle" style="width:36px;padding-left:4px;"><img src="{{ $balls[$sport] ?? '/img/football.png' }}" alt="" width="28" height="28" style="display:block;width:28px;height:28px;border:0;"></td>
                              <td valign="middle" style="text-align:left;{!! $display !!}font-size:18px;font-weight:700;line-height:24px;color:#0e1528;">{{ $sport }}</td>
                              <td align="right" valign="middle" style="text-align:right;padding-right:4px;{{ $font }}font-size:13px;line-height:18px;color:#4b5568;">{{ (int) ($pulse['games'] ?? 0) }} games graded</td>
                            </tr>
                          </table>
                          @include('emails.morning-scoreboard.partials.stats', ['perRow' => 2, 'stats' => [
                            ['Favorites ATS', $pulse['ats']['record'] ?? '0-0', null, ($pulse['ats']['pct'] ?? 0).'% covered'],
                            ['Favorites SU', $pulse['su']['record'] ?? '0-0', null, $upsets.' '.($upsets === 1 ? 'dog' : 'dogs').' won outright'],
                            ['Over / Under', $pulse['ou']['record'] ?? '0-0', null, ($pulse['ou']['pct'] ?? 0).'% over'],
                            ['Points / game', number_format((float) ($pulse['scoring']['avgPoints'] ?? 0), 1), null, 'vs the '.number_format((float) ($pulse['scoring']['avgTotal'] ?? 0), 1).' total'],
                          ]])
                          @if($streak)
                            <table width="100%" {!! $tbl !!} style="width:100%;border-collapse:separate;border-spacing:4px;">
                              <tr>
                                <td align="center" bgcolor="#0e1528" style="background-color:#0e1528;border-radius:6px;padding:8px;text-align:center;{{ $font }}font-size:14px;line-height:20px;color:#ffffff;word-break:break-word;">
                                  <span style="color:#ffb74d;font-weight:700;">Longest win streak:</span> {{ $streak['team'] ?? '' }}, {{ (int) ($streak['n'] ?? 0) }} straight
                                </td>
                              </tr>
                            </table>
                          @endif
                        </td>
                      </tr>
                    </table>
                  @empty
                    <div style="text-align:center;font-size:14px;line-height:20px;color:#4b5568;margin:0 0 12px;">No finals on the board yet. Check back after the next slate.</div>
                  @endforelse
                  @include('emails.morning-scoreboard.partials.button', ['btnHref' => $link('/#score-buzz'), 'btnLabel' => 'See The Pulse', 'btnBg' => '#0e1528'])
                </td>
              </tr>
            </table>
          </td>
        </tr>
                    </table>
                  </div>
                  <!--[if mso]></td><![endif]-->
            <!--[if mso]></tr></table><![endif]-->
          </td>
        </tr>

        <tr>
          <td align="center" bgcolor="#383838" style="background-color:#383838;padding:14px 16px;text-align:center;{{ $font }}font-size:12px;color:#e5e5e5;line-height:1.5;">
            <a class="rme-unsub" href="{{ $unsubscribeUrl ?? '#' }}" style="display:inline-block;{{ $font }}font-size:14px;font-weight:700;color:#0b1c2e;background:#ffffff;text-decoration:none;border-radius:8px;padding:10px 16px;line-height:1.2;">Unsubscribe</a>
            <div style="padding-top:10px;">2643 Miller Court, Weston, FL 33326</div>
            <div style="padding-top:6px;">&copy; {{ date('Y') }} SportsData Odds. All rights reserved.</div>
          </td>
        </tr>
      </table>
      <!--[if mso]></td></tr></table><![endif]-->
    </td>
  </tr>
</table>
{{-- Drop indentation so a three-sport email stays under Gmail's 102 KB clip. --}}
@php echo preg_replace('/\n\s+/', "\n", ob_get_clean()); @endphp
