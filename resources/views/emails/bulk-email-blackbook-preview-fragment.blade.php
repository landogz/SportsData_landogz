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
                  Sports<span style="color:#FF9800;">Data</span> Daily Digest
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
          <div class="whats-buzzing" style="background:#fff;border-radius:6px;padding:8px 10px;display:flex;align-items:center;justify-content:space-between;border:2px solid #E65100;">
            <span class="buzzing-label" style="font-family:'Oswald',Arial,sans-serif;font-size:13px;font-weight:600;color:#333;letter-spacing:0.04em;">Whats Buzzing</span>
            <span class="buzzing-bee" style="font-size:18px;">🐝</span>
          </div>
          <div style="height:6px;"></div>
          <div class="buzz-article" style="background:#fff;border-radius:6px;padding:10px;border:1.5px solid #E65100;">
            <div class="buzz-greeting ec-buzz-greeting" style="font-size:10px;color:#333;margin-bottom:6px;font-weight:600;">
              🌅 Good Morning Everyone 🌿 Taco Tue, March 17th 🍀
            </div>
            <div class="buzz-body ec-buzz-body" style="font-size:9.5px;color:#444;line-height:1.55;font-family:'Source Serif 4',Georgia,serif;">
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
          <div class="marquee-card" style="background:#2c1810 url('{{ asset('img/backgroundmarquee.jpeg') }}') center/cover no-repeat;border-radius:8px;overflow:hidden;box-shadow:0 3px 10px rgba(0,0,0,0.35);">
            <div class="marquee-title-bar" style="padding:8px 8px 4px;text-align:center;">
              <div class="marquee-title" style="font-family:'Oswald',Arial,sans-serif;font-size:12px;font-weight:600;color:#fff;letter-spacing:0.03em;white-space:nowrap;">SportsData Marquee</div>
            </div>
          <div class="marquee-img" style="width:100%;display:block;text-align:center;padding:10px 0;">
              <img src="/img/headshots/jf_sm.png" alt="Capper" class="ec-marquee-photo" style="width:70px;height:70px;border-radius:4px;object-fit:cover;display:block;margin:0 auto;">
            </div>
            <div class="marquee-stats" style="border: 1px solid white;display:flex;justify-content:space-around;background:rgba(0,0,0,0.4);padding:6px 4px;">
              <div class="marquee-stat" style="text-align:center;border-right:1px solid rgba(255,255,255,0.35);padding-right:4px;margin-right:4px;">
                <div class="marquee-stat-label" style="color:#aaa;font-size:7px;letter-spacing:0.06em;text-transform:uppercase;">PAW</div>
                <div class="marquee-stat-val ec-marquee-par" style="color:#fff;font-family:'Oswald',Arial,sans-serif;font-size:13px;font-weight:600;display:flex;align-items:center;justify-content:center;gap:2px;">
                  <img src="/img/adds/money.png" alt="" class="ec-marquee-money" style="width:10px;height:10px;display:inline-block;vertical-align:middle;">
                  <span>$35</span>
                </div>
              </div>
              <div class="marquee-stat" style="text-align:center;border-right:1px solid rgba(255,255,255,0.35);padding-right:4px;margin-right:4px;">
                <div class="marquee-stat-label" style="color:#aaa;font-size:7px;letter-spacing:0.06em;text-transform:uppercase;">Pre-Paid</div>
                <div class="marquee-stat-val ec-marquee-prepost" style="color:#fff;font-family:'Oswald',Arial,sans-serif;font-size:13px;font-weight:600;display:flex;align-items:center;justify-content:center;gap:2px;">
                  <img src="/img/adds/money.png" alt="" class="ec-marquee-money" style="width:10px;height:10px;display:inline-block;vertical-align:middle;">
                  <span>$25</span>
                </div>
              </div>
              <div class="marquee-stat" style="text-align:center;display:flex;flex-direction:column;align-items:center;justify-content:center;min-height:40px;border-right:1px solid rgba(255,255,255,0.35);padding-right:4px;margin-right:4px;">
                <div class="marquee-stat-label" style="font-size:7px;visibility:hidden;height:0;overflow:hidden;">&nbsp;</div>
                <div class="marquee-stat-val" style="color:#FF9800;font-family:'Oswald',Arial,sans-serif;font-size:13px;font-weight:600;display:flex;align-items:center;justify-content:center;">
                  <img src="/img/adds/money.png" alt="" class="ec-marquee-result-icon" style="width:26px;height:26px;display:block;">
                </div>
              </div>
              <div class="marquee-stat" style="text-align:center;">
                <div class="marquee-stat-label" style="color:#aaa;font-size:7px;letter-spacing:0.06em;text-transform:uppercase;">Streak</div>
                <div class="marquee-stat-val ec-marquee-record" style="color:#fff;font-family:'Oswald',Arial,sans-serif;font-size:13px;font-weight:600;">7-3</div>
              </div>
            </div>
            <div class="marquee-name ec-marquee-name" style="background:rgba(0,0,0,0.5);padding:6px 10px;text-align:center;color:#fff;font-family:'Oswald',Arial,sans-serif;font-size:12px;letter-spacing:0.06em;">James Patrick</div>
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
          <div class="clock-card" style="background:#fff;border-radius:6px;padding:12px 8px;text-align:center;border:1.5px solid #6a0dad;">
            <div style="position:relative;width:60px;height:60px;margin:0 auto 4px;">
              <!-- Use provided clock image (replace /public/img/2-minutes.webp to update the card) -->
              <img
                src="/img/2-minutes.webp"
                alt=""
                width="60"
                height="60"
                style="display:block;margin:0 auto;border:0;outline:none;text-decoration:none;width:60px;height:60px;"
              >
            </div>
          </div>
          <div style="height:6px;"></div>
          @php
            $nbaMini = $miniScores['nba'] ?? ['date' => '3/16', 'status' => '✓'];
            $nflMini = $miniScores['nfl'] ?? ['date' => '3/16', 'status' => '✓'];
            $cbbMini = $miniScores['cbb'] ?? ['date' => '3/16', 'status' => '✓'];
            $cfbMini = $miniScores['cfb'] ?? ['date' => '3/16', 'status' => '✓'];
          @endphp
          <div class="scores-mini" style="background:#fff;border-radius:6px;padding:6px 8px;text-align:center;">
            <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;">
              <tr>
                <td align="center" style="padding:3px 0;border-bottom:0.5px solid #eee;">
                  <span class="score-league-tag nba" style="display:inline-block; font-size:8px;font-weight:700;padding:2px 5px;border-radius:2px;color:#fff;background:#1d428a; margin-right:6px;">NBA</span>
                  <span style="display:inline-block; min-width:44px; padding:4px 8px; border-radius:8px; background-color:#f3f4f6; border:1px solid #e5e7eb; text-align:center; font-size:8px; font-weight:700; color:#111827; margin-right:6px;">
                    {{ $nbaMini['date'] }}
                  </span>
                  @if(($nbaMini['status'] ?? '') === '✓')
                    <span style="display:inline-block; min-width:44px; padding:4px 8px; border-radius:8px; background-color:#dcfce7; border:2px solid #16a34a; text-align:center; font-size:8px; font-weight:700; color:#166534;">
                      {{ $nbaMini['status'] }} {{ $nbaMini['date'] }}
                    </span>
                  @else
                    <span style="display:inline-block; min-width:44px; padding:4px 8px; border-radius:8px; background-color:#fee2e2; border:2px solid #dc2626; text-align:center; font-size:8px; font-weight:700; color:#b91c1c;">
                      {{ $nbaMini['status'] }} {{ $nbaMini['date'] }}
                    </span>
                  @endif
                </td>
              </tr>
              <tr>
                <td align="center" style="padding:3px 0;">
                  <span class="score-league-tag nfl" style="display:inline-block; font-size:8px;font-weight:700;padding:2px 5px;border-radius:2px;color:#fff;background:#013369; margin-right:6px;">NFL</span>
                  <span style="display:inline-block; min-width:44px; padding:4px 8px; border-radius:8px; background-color:#f3f4f6; border:1px solid #e5e7eb; text-align:center; font-size:8px; font-weight:700; color:#111827; margin-right:6px;">
                    {{ $nflMini['date'] }}
                  </span>
                  @if(($nflMini['status'] ?? '') === '✓')
                    <span style="display:inline-block; min-width:44px; padding:4px 8px; border-radius:8px; background-color:#dcfce7; border:2px solid #16a34a; text-align:center; font-size:8px; font-weight:700; color:#166534;">
                      {{ $nflMini['status'] }} {{ $nflMini['date'] }}
                    </span>
                  @else
                    <span style="display:inline-block; min-width:44px; padding:4px 8px; border-radius:8px; background-color:#fee2e2; border:2px solid #dc2626; text-align:center; font-size:8px; font-weight:700; color:#b91c1c;">
                      {{ $nflMini['status'] }} {{ $nflMini['date'] }}
                    </span>
                  @endif
                </td>
              </tr>
              <tr>
                <td align="center" style="padding:3px 0;">
                  <span class="score-league-tag cbb" style="display:inline-block; font-size:8px;font-weight:700;padding:2px 5px;border-radius:2px;color:#fff;background:#ff6900; margin-right:6px;">CBB</span>
                  <span style="display:inline-block; min-width:44px; padding:4px 8px; border-radius:8px; background-color:#f3f4f6; border:1px solid #e5e7eb; text-align:center; font-size:8px; font-weight:700; color:#111827; margin-right:6px;">
                    {{ $cbbMini['date'] }}
                  </span>
                  @if(($cbbMini['status'] ?? '') === '✓')
                    <span style="display:inline-block; min-width:44px; padding:4px 8px; border-radius:8px; background-color:#dcfce7; border:2px solid #16a34a; text-align:center; font-size:8px; font-weight:700; color:#166534;">
                      {{ $cbbMini['status'] }} {{ $cbbMini['date'] }}
                    </span>
                  @else
                    <span style="display:inline-block; min-width:44px; padding:4px 8px; border-radius:8px; background-color:#fee2e2; border:2px solid #dc2626; text-align:center; font-size:8px; font-weight:700; color:#b91c1c;">
                      {{ $cbbMini['status'] }} {{ $cbbMini['date'] }}
                    </span>
                  @endif
                </td>
              </tr>
              <tr>
                <td align="center" style="padding:3px 0;">
                  <span class="score-league-tag cfb" style="display:inline-block; font-size:8px;font-weight:700;padding:2px 5px;border-radius:2px;color:#fff;background:#059669; margin-right:6px;">CFB</span>
                  <span style="display:inline-block; min-width:44px; padding:4px 8px; border-radius:8px; background-color:#f3f4f6; border:1px solid #e5e7eb; text-align:center; font-size:8px; font-weight:700; color:#111827; margin-right:6px;">
                    {{ $cfbMini['date'] }}
                  </span>
                  @if(($cfbMini['status'] ?? '') === '✓')
                    <span style="display:inline-block; min-width:44px; padding:4px 8px; border-radius:8px; background-color:#dcfce7; border:2px solid #16a34a; text-align:center; font-size:8px; font-weight:700; color:#166534;">
                      {{ $cfbMini['status'] }} {{ $cfbMini['date'] }}
                    </span>
                  @else
                    <span style="display:inline-block; min-width:44px; padding:4px 8px; border-radius:8px; background-color:#fee2e2; border:2px solid #dc2626; text-align:center; font-size:8px; font-weight:700; color:#b91c1c;">
                      {{ $cfbMini['status'] }} {{ $cfbMini['date'] }}
                    </span>
                  @endif
                </td>
              </tr>
            </table>
          </div>
          <div style="height:6px;"></div>
          <div class="fourcore-card" style="background:#383838;border-radius:10px;overflow:hidden;text-align:center;min-height:80px;border:2px solid #d4d4d4;box-shadow:0 2px 6px rgba(0,0,0,0.06);padding:4px;">
            <img src="{{ asset('img/4core.png') }}" alt="" style="width:100%;height:auto;display:block;border-radius:6px;">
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

