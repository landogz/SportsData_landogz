<div class="email-wrapper" style="margin:0;padding:20px 10px;background:#e8e4de;">
  <style>
    /* Mobile/tablet responsive (email clients) */
    @media only screen and (max-width: 1024px) {
      .email-container{width:100% !important;max-width:100% !important;}
      table.four-col{width:100% !important;display:block !important;table-layout:fixed !important;}
      table.four-col tr{display:block !important;}
      table.four-col td{display:block !important;width:100% !important;padding-left:0 !important;padding-right:0 !important;}
      img{max-width:100% !important;height:auto !important;}
    }
    @media only screen and (max-width: 680px) {
      table.four-col td{padding-left:0 !important;padding-right:0 !important;}
    }
    @media only screen and (max-width: 420px) {
      .email-wrapper{padding-left:8px !important;padding-right:8px !important;}
    }
  </style>
  <div class="email-container" style="max-width:900px;width:100%;margin:0 auto;">

    <!-- HEADER -->
    <div class="email-header" style="background:#383838;padding:14px 20px;border-radius:6px 6px 0 0;position:relative;overflow:hidden;">
      <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="border-collapse:collapse;">
        <tr>
          <td valign="top">
            <div class="header-brand" style="display:flex;align-items:center;gap:10px;">
              <div class="header-logo" style="width:36px;height:36px;border-radius:50%;overflow:hidden;display:flex;align-items:center;justify-content:center;background:#111827;">
                <img src="{{ asset('img/newsletter-img.png') }}" alt="SportsData" style="width:100%;height:100%;object-fit:cover;display:block;">
              </div>
              <div>
                <div class="header-title" style="color:#fff;font-family:'Oswald',Arial,sans-serif;font-size:18px;font-weight:700;letter-spacing:0.04em;">
                  Sports<span style="color:#FF9800;">Data</span> Romper Room
                </div>
                <div style="color:#aaa;font-size:9px;letter-spacing:0.06em;">GAME DAY ODDS · GAME DAY INSIGHTS · EVERY EDGE IMAGINABLE</div>
              </div>
            </div>
          </td>
          <td valign="top" align="right" style="white-space:nowrap;">
            <div class="header-date" style="color:#aaa;font-size:11px;font-family:'Barlow',Arial,sans-serif;text-align:right;">
              @php
                $hour = now()->hour;
                $ecHeaderGreeting = $hour < 12 ? 'Good Morning' : ($hour < 18 ? 'Good Afternoon' : 'Good Evening');
              @endphp
              <strong class="ec-header-greeting" style="color:#FF9800;display:block;font-size:13px;">{{ $ecHeaderGreeting }}</strong>
              <span class="ec-header-date" style="display:block;">{{ now()->format('l, F j, Y') }}</span>
            </div>
          </td>
        </tr>
      </table>
    </div>

    <!-- MAIN 4-COLUMN BODY -->
    <table class="four-col" style="width:100%;border-collapse:collapse;background:#d4cfc8;">
      <tr>
        <!-- COLUMN 1 -->
        <td style="width:25%;vertical-align:top;padding:4px;">
          <div class="odds-card" style="background:#383838;border-radius:6px;padding:14px 10px 12px;text-align:center;">
          <div class="odds-shield" style="width:38px;height:38px;border-radius:50%;margin:0 auto 8px;display:flex;align-items:center;justify-content:center;overflow:hidden;background:#111827;">
            <img src="{{ asset('img/newsletter-img.png') }}" alt="SportsData" style="width:100%;height:100%;object-fit:cover;display:block;">
          </div>
            <div class="odds-title" style="color:#fff;font-family:'Oswald',Arial,sans-serif;font-size:14px;font-weight:700;letter-spacing:0.05em;line-height:1.2;">SportsData ODDS</div>
            <div class="odds-subtitle" style="color:#aaa;font-size:9px;margin-top:4px;line-height:1.4;">Game Day Odds · Game Day Insights</div>
            <div class="odds-tagline" style="color:#FF9800;font-size:9px;font-weight:600;margin-top:5px;font-style:italic;">Every Edge Imaginable</div>
          </div>
          <div style="height:6px;"></div>
          <div class="whats-buzzing" style="background:linear-gradient(90deg,#ffb74d 0%,#ff9800 45%,#e65100 100%);border-radius:6px;padding:7px 12px;display:flex;align-items:center;justify-content:space-between;border:5px solid #e65100;">
            <span class="buzzing-label" style="font-family:'Oswald',Arial,sans-serif;font-size:14px;font-weight:700;color:#111;letter-spacing:0.04em;">Whats Buzzing</span>
            <span class="buzzing-bee" style="width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:#ffffff;border:4px solid #ff9800;box-shadow:0 0 0 2px #ffffff, 0 0 0 4px #e65100;line-height:0;">
              <img src="{{ asset('img/bee.png') }}" alt="" width="16" height="16" style="display:block;width:16px;height:16px;border:0;outline:none;text-decoration:none;">
            </span>
          </div>
          <div style="height:6px;"></div>
          <div class="buzz-article" style="background:#fff;border-radius:6px;padding:10px;border:4px solid #E65100;">
            <div class="buzz-greeting ec-buzz-greeting" style="font-size:13px;color:#333;margin-bottom:6px;font-weight:600;">
              🌅 Good Morning Everyone 🌿 Taco Tue, March 17th 🍀
            </div>
            <div class="buzz-body ec-buzz-body" style="font-size:12.5px;color:#444;line-height:1.55;font-family:'Source Serif 4',Georgia,serif;">
              <p>An Absolute Double Mint Double Take on this Taco Tuesday… Happy St. Patrick's Day Everyone (( Irish &amp; All - Green Eggs &amp; Ham !! ))</p>
              <p>The 🐊 Gators are feeling the Heat — Vanderbilt train wreak beatdown last week. Florida HC:</p>
              <p>"If we have to run into that issue, there's worse problems in the world" Gators HC Todd Golden said earlier this week.</p>
              <p>"[But] I would enjoy somebody else in Houston [rather] than Houston."</p>
              <p>Houston… Do we have a problem? Florida finished the season 1-7 when trailing at the Half… guess who they came back to defeat 98-94 earlier in Tennessee 🌅</p>
              <p style="font-size:9px;color:#E65100;font-weight:600;">Potential Toxic: Runaway train derailment — Sweet 16 Kiner… Mark Your Calendar</p>
            </div>
            <div class="cont-reading" style="text-align:right;margin-top:6px;">
              <a href="#" style="color:#E65100;font-size:9.5px;font-weight:600;text-decoration:none;font-family:'Oswald',Arial,sans-serif;letter-spacing:0.04em;">Cont Reading →</a>
            </div>
          </div>
        </td>

        <!-- COLUMN 2 -->
        <td style="width:25%;vertical-align:top;padding:4px;">
          <div style="height:8px;border-radius:999px 999px 0 0;background:linear-gradient(90deg,#ffb74d,#ff9800,#e65100);margin-bottom:4px;"></div>
          <div class="recap-card" style="background:#000;border-radius:10px;overflow:hidden;text-align:center;min-height:90px;display:flex;align-items:center;justify-content:center;">
            <img src="{{ asset('img/recap header.jpeg') }}" alt="Recap" style="width:100%;height:auto;display:block;">
          </div>
          <div style="height:6px;"></div>
          
        </td>

        <!-- COLUMN 3 -->
        <td style="width:25%;vertical-align:top;padding:4px;">
          <div style="height:8px;border-radius:999px 999px 0 0;background:linear-gradient(90deg,#ffb74d,#ff9800,#e65100);margin-bottom:4px;"></div>
          <div class="todo-card" style="background:#ffffff;border-radius:10px;overflow:hidden;text-align:center;min-height:90px;display:flex;align-items:center;justify-content:center;border:2px solid #d4d4d4;box-shadow:0 2px 6px rgba(0,0,0,0.06);padding:21px 4px;">
            <img src="{{ asset('img/todo.png') }}" alt="TO DO LIST" style="width:100%;height:auto;display:block;border-radius:6px;border:2px solid #1d3b70;">
          </div>
          <div style="height:6px;"></div>
          <div class="marquee-card" style="background:#2c1810 url('{{ asset('img/backgroundmarquee.jpeg') }}') center/cover no-repeat;border-radius:8px;overflow:hidden;box-shadow:0 3px 10px rgba(0,0,0,0.35);min-height:320px;">
            <div class="marquee-title-bar" style="padding:38px 10px 12px;text-align:center;">
              <div class="marquee-title" style="font-family:'Oswald',Arial,sans-serif;font-size:14px;font-weight:600;color:#fff;letter-spacing:0.03em;white-space:nowrap;text-shadow:0 1px 2px rgba(0,0,0,0.95),0 0 1px rgba(0,0,0,0.9);">SportsData Marquee</div>
              <!-- White “light box” shelf: dark lip on top, black line low inside, shadow under (table = email-safe) -->
              <table width="78%" align="center" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;margin:10px auto 0;">
                <tr>
                  <td style="background-color:#ffffff;border-top:4px solid #141414;border-left:1px solid #2a2a2a;border-right:1px solid #2a2a2a;border-bottom:1px solid #9a9a9a;box-shadow:0 6px 12px rgba(0,0,0,0.5);">
                    <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;">
                      <tr>
                        <td style="height:6px;font-size:0;line-height:0;background:#ffffff;">&nbsp;</td>
                      </tr>
                      <tr>
                        <td style="height:1px;background:#000000;font-size:0;line-height:0;">&nbsp;</td>
                      </tr>
                      <tr>
                        <td style="height:2px;font-size:0;line-height:0;background:#ffffff;">&nbsp;</td>
                      </tr>
                    </table>
                  </td>
                </tr>
              </table>
            </div>
          <div class="marquee-img" style="width:100%;display:block;text-align:center;padding:26px 0 16px;">
              <div style="display:inline-block;padding:41px  10px 0px 10px;border-radius:6px 6px 4px 4px;">
                <img src="{{ asset('img/newsletter-img.png') }}" alt="Capper" class="ec-marquee-photo" style="width:90px;height:90px;border-radius:4px;object-fit:cover;display:block;margin:0 auto;">
                <table width="78%" align="center" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;margin:10px auto 0;">
                  <tr>
                    <td style="background-color:#ffffff;border-top:4px solid #141414;border-left:1px solid #2a2a2a;border-right:1px solid #2a2a2a;border-bottom:1px solid #9a9a9a;box-shadow:0 6px 12px rgba(0,0,0,0.5);">
                      <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;">
                        <tr>
                          <td style="height:4px;font-size:0;line-height:0;background:#ffffff;">&nbsp;</td>
                        </tr>
                        <tr>
                          <td style="height:1px;background:#000000;font-size:0;line-height:0;">&nbsp;</td>
                        </tr>
                        <tr>
                          <td style="height:0px;font-size:0;line-height:0;background:#ffffff;">&nbsp;</td>
                        </tr>
                      </table>
                    </td>
                  </tr>
                </table>
              </div>
            
            </div>
            <div class="marquee-stats" style="border:2px solid #ffffff;box-shadow:0 0 0 1px #000000, 0 0 0 2px #ffffff;background:#383838;padding:0;margin:20px 10px;">
              <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;">
                <tr>
                  <td width="25%" align="center" style="padding:8px 0;border-right:1px solid rgba(255,255,255,0.35);">
                    <span class="title" style="display:block;color:#aaa;font-size:7px;letter-spacing:0.06em;text-transform:uppercase;font-weight:700;">PAW</span>
                    <span class="number ec-marquee-par" style="display:block;color:#fff;font-family:'Oswald',Arial,sans-serif;font-size:13px;font-weight:600;"></span>
                  </td>
                  <td width="25%" align="center" style="padding:8px 0;border-right:1px solid rgba(255,255,255,0.35);">
                    <span class="title" style="display:block;color:#aaa;font-size:7px;letter-spacing:0.06em;text-transform:uppercase;font-weight:700;">Pre-Paid</span>
                    <span class="number ec-marquee-prepost" style="display:block;color:#fff;font-family:'Oswald',Arial,sans-serif;font-size:13px;font-weight:600;"></span>
                  </td>
                  <td width="25%" align="center" style="padding:8px 0;border-right:1px solid rgba(255,255,255,0.35);">
                    <img src="/img/adds/trash.png" width="34" height="34" alt="" class="ec-marquee-result-icon" style="display:block;margin:0 auto;border:0;outline:none;text-decoration:none;">
                  </td>
                  <td width="25%" align="center" style="padding:8px 0;">
                    <span class="title" style="display:block;color:#aaa;font-size:7px;letter-spacing:0.06em;text-transform:uppercase;font-weight:700;">Streak</span>
                    <span class="number ec-marquee-record" style="display:block;color:#fff;font-family:'Oswald',Arial,sans-serif;font-size:13px;font-weight:600;"></span>
                  </td>
                </tr>
              </table>
            </div>
            <div class="marquee-name ec-marquee-name" style="background:rgba(0,0,0,0.5);padding:8px 10px 10px;text-align:center;color:#fff;font-family:'Oswald',Arial,sans-serif;font-size:13px;letter-spacing:0.06em;margin-top:8px;text-decoration-line:underline;text-decoration-color:#ffffff;text-decoration-thickness:2px;text-underline-offset:4px;"></div>
          </div>
        </td>

        <!-- COLUMN 4 -->
        <td style="width:25%;vertical-align:top;padding:4px;">
          <div class="weather-card" style="background:linear-gradient(135deg,#74c0fc 0%,#4dabf7 40%,#4263eb 100%);border-radius:18px;padding:10px 12px;position:relative;overflow:hidden;box-shadow:0 4px 12px rgba(15,23,42,0.35);">
            <div class="weather-top" style="position:relative;z-index:1;">
              <!-- Table layout is more reliable in email clients than flexbox -->
              <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;">
                <tr>
                  <td valign="top" style="width:72%;padding-right:0px;">
                    <!-- Visible for recipients WITH IP -->
                    <div class="weather-details" style="display:block;">
                      <div class="weather-greeting" style="background:rgba(15,23,42,0.25);color:#fff;font-family:'Oswald',Arial,sans-serif;font-size:10px;font-weight:600;padding:2px 8px;border-radius:999px;letter-spacing:0.08em;text-transform:uppercase;max-width:100%;word-break:break-word;">Good Morning</div>
                      <div class="weather-temp ec-weather-temp" style="font-family:'Oswald',Arial,sans-serif;font-size:26px;font-weight:700;color:#ffffff;margin-top:4px;line-height:1;">25°</div>
                      <div class="weather-desc ec-weather-desc" style="font-size:10px;color:#e0f2fe;font-weight:600;letter-spacing:0.04em;line-height:1.2;max-width:100%;word-break:break-word;">Partly Cloudy</div>
                    </div>

                    <!-- Visible for recipients WITHOUT IP -->
                    <div class="weather-login-cta" style="display:none;text-align:center;">
                      <a href="https://sportsdata.com/login"
                        style="display:block;width:100%;background:rgba(15,23,42,0.25);color:#fff;text-decoration:none;padding:10px 12px;border-radius:999px;font-size:11px;font-weight:900;letter-spacing:0.06em;line-height:1.1;text-align:center;max-width:100%;box-sizing:border-box;">
                        Login for Weather Checkup
                      </a>
                    </div>
                  </td>
                  <td valign="top" align="center" style="width:28%;">
                    <!-- Visible for recipients WITH IP -->
                    <div class="weather-icon-details" style="font-size:30px;filter:drop-shadow(0 2px 4px rgba(15,23,42,0.4));line-height:1;text-align:center;">⛅</div>

                    <!-- Visible for recipients WITHOUT IP -->
                    <div class="weather-icon-login" style="display:none;font-size:30px;filter:drop-shadow(0 2px 4px rgba(15,23,42,0.4));line-height:1;">🔒</div>
                  </td>
                </tr>
              </table>
            </div>
            <div class="weather-name-details weather-name ec-weather-name" style="position:relative;z-index:1;font-family:'Oswald',Arial,sans-serif;font-size:13px;font-weight:700;color:#ffffff;text-align:left;margin-top:6px;letter-spacing:0.06em;display:block;">Marc Lawrence</div>
          </div>
          <div style="height:6px;"></div>
          <div class="rundown-card" style="background:#ffffff;border-radius:10px;overflow:hidden;text-align:center;min-height:80px;border:2px solid #d4d4d4;box-shadow:0 2px 6px rgba(0,0,0,0.06);padding:4px;">
            <img src="{{ asset('img/rundown.jpeg') }}" alt="The Daily Rundown" style="width:100%;height:auto;display:block;border-radius:6px;">
          </div>
          <div style="height:6px;"></div>
          <div class="clock-card" style="background:#fff;border-radius:6px;padding:12px 8px;text-align:center;border:7px solid #2C1376;">
            <div style="position:relative;width:160px;height:160px;margin:0 auto 4px;">
              <!-- Use provided clock image (replace /public/img/2-minutes.webp to update the card) -->
              <img
                src="/img/2minutes.png"
                alt=""
                width="160px"
                height="160px"
                style="display:block;margin:0 auto;border:0;outline:none;text-decoration:none;width:160px;height:160px;"
              >
            </div>
          </div>
          <div style="height:6px;"></div>

          <!-- NEW: Mini league icon grid card -->
          <div class="leagues-grid-card" style="background:#fff;border-radius:6px;padding:6px 8px; border:1px solid #d4d4d4;border: 7px solid #2C1376;">
            <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;">
              <tr>
                <td width="25%" align="center" style="padding:6px 0;">
                  <div style="width:34px;height:74px;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-family:'Oswald',Arial,sans-serif;font-weight:700;font-size:14px;line-height:1;margin:0 auto;">
                    <img src="/img/logos/nba_.png" alt="" width="22" height="22" style="display:block;border:0;outline:none;text-decoration:none;width:68px;height:74px;"/>
                  </div>
                  <div style="font-size:8px;font-weight:700;color:#111;text-transform:uppercase;letter-spacing:0.06em;margin-top:3px;">NBA</div>
                </td>
                <td width="25%" align="center" style="padding:6px 0;">
                  <div style="font-size:8px;font-weight:700;color:#111;text-transform:uppercase;letter-spacing:0.06em;margin-top:3px;">CBB</div>
                  <div style="width:34px;height:34px;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-family:'Oswald',Arial,sans-serif;font-weight:700;font-size:24px;line-height:1;margin:0 auto;">🏀</div>
                </td>
                <td width="25%" align="center" style="padding:6px 0;">
                  <div style="font-size:8px;font-weight:700;color:#111;text-transform:uppercase;letter-spacing:0.06em;margin-top:3px;">CBF</div>
                  <div style="width:34px;height:34px;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-family:'Oswald',Arial,sans-serif;font-weight:700;font-size:24px;line-height:1;margin:0 auto;">🏈</div>
                </td>
                <td width="25%" align="center" style="padding:6px 0;">
                  <div style="width:34px;height:74px;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-family:'Oswald',Arial,sans-serif;font-weight:700;font-size:14px;line-height:1;margin:0 auto;">
                    <img src="/img/logos/nfl_logo.png" alt="" width="22" height="22" style="display:block;border:0;outline:none;text-decoration:none;width:64px;height:74px;"/>
                  </div>
                  <div style="font-size:8px;font-weight:700;color:#111;text-transform:uppercase;letter-spacing:0.06em;margin-top:3px;">NFL</div>
                </td>
              </tr>
            </table>
          </div>

          <div style="height:6px;"></div>
          @php
            $nbaMini = $miniScores['nba'] ?? ['date' => '3/16', 'status' => '✓'];
            $nflMini = $miniScores['nfl'] ?? ['date' => '3/16', 'status' => '✓'];
            $cbbMini = $miniScores['cbb'] ?? ['date' => '3/16', 'status' => '✓'];
            $cfbMini = $miniScores['cfb'] ?? ['date' => '3/16', 'status' => '✓'];
          @endphp
          <div style="height:6px;"></div>
          <div class="fourcore-card" style="background:#383838;border-radius:10px;overflow:hidden;text-align:center;min-height:110px;border:2px solid #d4d4d4;box-shadow:0 2px 6px rgba(0,0,0,0.06);padding:6px;">
            <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;">
              <tr>
                <td align="center" width="50%" style="padding:2px 0;">
                  <div style="font-size:11px;font-weight:700;color:#ffffff;text-transform:uppercase;letter-spacing:0.06em;margin-bottom:3px;line-height:1.2;">NBA</div>
                  @if(($nbaMini['status'] ?? '') === '✓')
                    <span style="display:inline-block; min-width:52px; padding:4px 10px; border-radius:6px; background-color:#dcfce7; border:2px solid #16a34a; text-align:center; font-size:11px; font-weight:700; color:#166534; line-height:1.25;">
                      {{ $nbaMini['status'] }} {{ $nbaMini['date'] }}
                    </span>
                  @else
                    <span style="display:inline-block; min-width:52px; padding:4px 10px; border-radius:6px; background-color:#fee2e2; border:2px solid #dc2626; text-align:center; font-size:11px; font-weight:700; color:#b91c1c; line-height:1.25;">
                      {{ $nbaMini['status'] }} {{ $nbaMini['date'] }}
                    </span>
                  @endif
                </td>
                <td align="center" width="50%" style="padding:2px 0;">
                  <div style="font-size:11px;font-weight:700;color:#ffffff;text-transform:uppercase;letter-spacing:0.06em;margin-bottom:3px;line-height:1.2;">NFL</div>
                  @if(($nflMini['status'] ?? '') === '✓')
                    <span style="display:inline-block; min-width:52px; padding:4px 10px; border-radius:6px; background-color:#dcfce7; border:2px solid #16a34a; text-align:center; font-size:11px; font-weight:700; color:#166534; line-height:1.25;">
                      {{ $nflMini['status'] }} {{ $nflMini['date'] }}
                    </span>
                  @else
                    <span style="display:inline-block; min-width:52px; padding:4px 10px; border-radius:6px; background-color:#fee2e2; border:2px solid #dc2626; text-align:center; font-size:11px; font-weight:700; color:#b91c1c; line-height:1.25;">
                      {{ $nflMini['status'] }} {{ $nflMini['date'] }}
                    </span>
                  @endif
                </td>
              </tr>
              <tr>
                <td align="center" colspan="2" style="padding:4px 0 0;">
                  <img src="{{ asset('img/4core.jpeg') }}" alt="" style="width:110px; max-width:100%; height:auto; display:block; margin:0 auto; border-radius:6px;">
                </td>
              </tr>
              <tr>
                <td align="center" width="50%" style="padding:2px 0 0;">
                  <div style="font-size:11px;font-weight:700;color:#ffffff;text-transform:uppercase;letter-spacing:0.06em;margin-bottom:3px;line-height:1.2;">CBB</div>
                  @if(($cbbMini['status'] ?? '') === '✓')
                    <span style="display:inline-block; min-width:52px; padding:4px 10px; border-radius:6px; background-color:#dcfce7; border:2px solid #16a34a; text-align:center; font-size:11px; font-weight:700; color:#166534; line-height:1.25;">
                      {{ $cbbMini['status'] }} {{ $cbbMini['date'] }}
                    </span>
                  @else
                    <span style="display:inline-block; min-width:52px; padding:4px 10px; border-radius:6px; background-color:#fee2e2; border:2px solid #dc2626; text-align:center; font-size:11px; font-weight:700; color:#b91c1c; line-height:1.25;">
                      {{ $cbbMini['status'] }} {{ $cbbMini['date'] }}
                    </span>
                  @endif
                </td>
                <td align="center" width="50%" style="padding:2px 0 0;">
                  <div style="font-size:11px;font-weight:700;color:#ffffff;text-transform:uppercase;letter-spacing:0.06em;margin-bottom:3px;line-height:1.2;">CFB</div>
                  @if(($cfbMini['status'] ?? '') === '✓')
                    <span style="display:inline-block; min-width:52px; padding:4px 10px; border-radius:6px; background-color:#dcfce7; border:2px solid #16a34a; text-align:center; font-size:11px; font-weight:700; color:#166534; line-height:1.25;">
                      {{ $cfbMini['status'] }} {{ $cfbMini['date'] }}
                    </span>
                  @else
                    <span style="display:inline-block; min-width:52px; padding:4px 10px; border-radius:6px; background-color:#fee2e2; border:2px solid #dc2626; text-align:center; font-size:11px; font-weight:700; color:#b91c1c; line-height:1.25;">
                      {{ $cfbMini['status'] }} {{ $cfbMini['date'] }}
                    </span>
                  @endif
                </td>
              </tr>
            </table>
          </div>
        </td>
      </tr>
    </table>

    <!-- FOOTER -->
    <div class="email-footer" style="background:#383838;padding:14px 20px;border-radius:0 0 6px 6px;text-align:center;">
      <div class="footer-legal" style="color:#ffffff;font-size:9px;line-height:1.5;">
        This notification was sent by SportsData Odds. Questions? Contact the administrator.<br>
        <br>
        © 2026 SportsData Odds. All rights reserved.<br>
        <br>
        Automated email &mdash; please do not reply. Unsubscribe or update preferences
      </div>
    </div>

  </div>
</div>

