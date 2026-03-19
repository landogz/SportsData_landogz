<div class="email-wrapper" style="margin:0;padding:20px 10px;background:#e8e4de;">
  <div class="email-container" style="max-width:680px;margin:0 auto;">

    <!-- HEADER -->
    <div class="email-header" style="background:#1a1a2e;padding:14px 20px;border-radius:6px 6px 0 0;display:flex;align-items:center;justify-content:space-between;">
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
      <div class="header-date" style="color:#aaa;font-size:11px;font-family:'Barlow',Arial,sans-serif;text-align:right;">
        @php
          $hour = now()->hour;
          $ecHeaderGreeting = $hour < 12 ? 'Good Morning' : ($hour < 18 ? 'Good Afternoon' : 'Good Evening');
        @endphp
        <strong class="ec-header-greeting" style="color:#FF9800;display:block;font-size:13px;">{{ $ecHeaderGreeting }}</strong>
        <span class="ec-header-date">{{ now()->format('l, F j, Y') }}</span>
      </div>
    </div>

    <!-- MAIN 4-COLUMN BODY -->
    <table class="four-col" style="width:100%;border-collapse:collapse;background:#d4cfc8;">
      <tr>
        <!-- COLUMN 1 -->
        <td style="width:25%;vertical-align:top;padding:4px;">
          <div class="odds-card" style="background:#1a1a2e;border-radius:6px;padding:14px 10px 12px;text-align:center;">
          <div class="odds-shield" style="width:38px;height:38px;border-radius:50%;margin:0 auto 8px;display:flex;align-items:center;justify-content:center;overflow:hidden;background:#111827;">
            <img src="{{ asset('img/newsletter-img.png') }}" alt="SportsData" style="width:100%;height:100%;object-fit:cover;display:block;">
          </div>
            <div class="odds-title" style="color:#fff;font-family:'Oswald',Arial,sans-serif;font-size:14px;font-weight:700;letter-spacing:0.05em;line-height:1.2;">SportsData ODDS</div>
            <div class="odds-subtitle" style="color:#aaa;font-size:9px;margin-top:4px;line-height:1.4;">Game Day Odds · Game Day Insights</div>
            <div class="odds-tagline" style="color:#FF9800;font-size:9px;font-weight:600;margin-top:5px;font-style:italic;">Every Edge Imaginable</div>
          </div>
          <div style="height:6px;"></div>
          <div class="blank-card" style="background:#f5f5f5;border-radius:6px;height:120px;"></div>
        </td>

        <!-- COLUMN 2 -->
        <td style="width:25%;vertical-align:top;padding:4px;">
          <div style="height:8px;border-radius:999px 999px 0 0;background:linear-gradient(90deg,#ffb74d,#ff9800,#e65100);margin-bottom:4px;"></div>
          <div class="recap-card" style="background:#000;border-radius:10px;overflow:hidden;text-align:center;min-height:90px;display:flex;align-items:center;justify-content:center;">
            <img src="{{ asset('img/recap header.jpeg') }}" alt="Recap" style="width:100%;height:auto;display:block;">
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
            <div style="position:absolute;top:-18px;left:-18px;width:80px;height:80px;background:radial-gradient(circle at 30% 30%,rgba(255,255,255,0.95),rgba(255,255,255,0.1));border-radius:40px;"></div>
            <div style="position:absolute;bottom:-10px;right:-20px;width:120px;height:120px;background:radial-gradient(circle at 50% 50%,rgba(255,255,255,0.12),transparent 60%);opacity:0.8;"></div>
            <div class="weather-top" style="position:relative;z-index:1;">
              <!-- Table layout is more reliable in email clients than flexbox -->
              <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;">
                <tr>
                  <td valign="top" style="width:72%;padding-right:10px;">
                    <div class="weather-greeting" style="background:rgba(15,23,42,0.25);color:#fff;font-family:'Oswald',Arial,sans-serif;font-size:10px;font-weight:600;padding:2px 8px;border-radius:999px;letter-spacing:0.08em;text-transform:uppercase;max-width:100%;word-break:break-word;">Good Morning</div>
                    <div class="weather-temp ec-weather-temp" style="font-family:'Oswald',Arial,sans-serif;font-size:26px;font-weight:700;color:#ffffff;margin-top:4px;line-height:1;">25°</div>
                    <div class="weather-desc ec-weather-desc" style="font-size:10px;color:#e0f2fe;font-weight:600;letter-spacing:0.04em;line-height:1.2;max-width:100%;word-break:break-word;">Partly Cloudy</div>
                  </td>
                  <td valign="top" align="right" style="width:28%;">
                    <div style="font-size:30px;filter:drop-shadow(0 2px 4px rgba(15,23,42,0.4));line-height:1;">⛅</div>
                  </td>
                </tr>
              </table>
            </div>
            <div class="weather-name ec-weather-name" style="position:relative;z-index:1;font-family:'Oswald',Arial,sans-serif;font-size:13px;font-weight:700;color:#ffffff;text-align:left;margin-top:6px;letter-spacing:0.06em;">Marc Lawrence</div>
          </div>
          <div style="height:6px;"></div>
          <div class="rundown-card" style="background:#ffffff;border-radius:10px;overflow:hidden;text-align:center;min-height:80px;border:2px solid #d4d4d4;box-shadow:0 2px 6px rgba(0,0,0,0.06);padding:4px;">
            <img src="{{ asset('img/rundown.jpeg') }}" alt="The Daily Rundown" style="width:100%;height:auto;display:block;border-radius:6px;">
          </div>
          <div style="height:6px;"></div>
          <div class="clock-card" style="background:#fff;border-radius:6px;padding:12px 8px;text-align:center;border:1.5px solid #6a0dad;">
            <div style="position:relative;width:60px;height:60px;margin:0 auto 4px;">
              <svg width="60" height="60" viewBox="0 0 60 60">
                <circle cx="30" cy="30" r="28" fill="none" stroke="#333" stroke-width="2"></circle>
                <line x1="30" y1="4" x2="30" y2="10" stroke="#333" stroke-width="2"></line>
                <line x1="30" y1="50" x2="30" y2="56" stroke="#333" stroke-width="2"></line>
                <line x1="4" y1="30" x2="10" y2="30" stroke="#333" stroke-width="2"></line>
                <line x1="50" y1="30" x2="56" y2="30" stroke="#333" stroke-width="2"></line>
              </svg>
            </div>
            <div style="font-family:'Oswald',Arial,sans-serif;font-size:20px;font-weight:700;color:#6a0dad;line-height:1;">2</div>
            <div class="clock-label" style="font-size:9px;color:#6a0dad;font-weight:600;letter-spacing:0.08em;text-transform:uppercase;">Minutes</div>
          </div>
          <div style="height:6px;"></div>
          <div class="leagues-card" style="background:#fff;border-radius:6px;padding:8px;">
            <div class="leagues-row" style="display:flex;justify-content:space-around;align-items:center;">
              <div class="league-item" style="text-align:center;">
                <div class="league-name" style="font-size:8px;font-weight:700;color:#333;letter-spacing:0.06em;text-transform:uppercase;margin-bottom:3px;">NBA</div>
                <div class="league-icon nba" style="width:24px;height:24px;border-radius:50%;margin:0 auto;display:flex;align-items:center;justify-content:center;background:#1d428a;color:#fff;font-size:8px;font-weight:700;font-family:'Oswald',Arial,sans-serif;">NBA</div>
              </div>
              <div class="league-item" style="text-align:center;">
                <div class="league-name" style="font-size:8px;font-weight:700;color:#333;letter-spacing:0.06em;text-transform:uppercase;margin-bottom:3px;">CBB</div>
                <div class="league-icon cbb" style="width:24px;height:24px;border-radius:50%;margin:0 auto;display:flex;align-items:center;justify-content:center;background:#ff6900;color:#fff;font-size:14px;">🏀</div>
              </div>
              <div class="league-item" style="text-align:center;">
                <div class="league-name" style="font-size:8px;font-weight:700;color:#333;letter-spacing:0.06em;text-transform:uppercase;margin-bottom:3px;">CBF</div>
                <div class="league-icon" style="width:24px;height:24px;border-radius:50%;margin:0 auto;display:flex;align-items:center;justify-content:center;background:#2e7d32;color:#fff;font-size:8px;font-weight:700;font-family:'Oswald',Arial,sans-serif;">CBF</div>
              </div>
              <div class="league-item" style="text-align:center;">
                <div class="league-name" style="font-size:8px;font-weight:700;color:#333;letter-spacing:0.06em;text-transform:uppercase;margin-bottom:3px;">NFL</div>
                <div class="league-icon nfl" style="width:24px;height:24px;border-radius:50%;margin:0 auto;display:flex;align-items:center;justify-content:center;background:#013369;color:#fff;font-size:8px;font-weight:700;font-family:'Oswald',Arial,sans-serif;">NFL</div>
              </div>
            </div>
          </div>
          <div style="height:6px;"></div>
          @php
            $nbaMini = $miniScores['nba'] ?? ['date' => '3/16', 'status' => '✓'];
            $nflMini = $miniScores['nfl'] ?? ['date' => '3/16', 'status' => '✓'];
          @endphp
          <div class="scores-mini" style="background:#fff;border-radius:6px;padding:6px 8px;">
            <div class="scores-mini-row" style="display:flex;align-items:center;justify-content:space-between;padding:3px 0;border-bottom:0.5px solid #eee;">
              <span class="score-league-tag nba" style="font-size:8px;font-weight:700;padding:2px 5px;border-radius:2px;color:#fff;background:#1d428a;">NBA</span>
              <span class="score-date" style="font-size:8px;color:#333;font-weight:600;">{{ $nbaMini['date'] }}</span>
              <span class="score-live" style="font-size:8px;color:#c0392b;font-weight:700;">{{ $nbaMini['status'] }} {{ $nbaMini['date'] }}</span>
            </div>
            <div class="scores-mini-row" style="display:flex;align-items:center;justify-content:space-between;padding:3px 0;">
              <span class="score-league-tag nfl" style="font-size:8px;font-weight:700;padding:2px 5px;border-radius:2px;color:#fff;background:#013369;">NFL</span>
              <span class="score-date" style="font-size:8px;color:#333;font-weight:600;">{{ $nflMini['date'] }}</span>
              <span class="score-live" style="font-size:8px;color:#c0392b;font-weight:700;">{{ $nflMini['status'] }} {{ $nflMini['date'] }}</span>
            </div>
          </div>
          <div style="height:6px;"></div>
          <div class="fourcore-card" style="background:#1a1a2e;border-radius:10px;overflow:hidden;text-align:center;min-height:80px;border:2px solid #d4d4d4;box-shadow:0 2px 6px rgba(0,0,0,0.06);padding:4px;">
            <img src="{{ asset('img/4core.png') }}" alt="4CORE Sports Network" style="width:100%;height:auto;display:block;border-radius:6px;">
          </div>
        </td>
      </tr>
    </table>

    <!-- FOOTER -->
    <div class="email-footer" style="background:#1a1a2e;padding:14px 20px;border-radius:0 0 6px 6px;text-align:center;">
      <div class="footer-links" style="margin-bottom:8px;">
        <a href="#" style="color:#FF9800;font-size:10px;text-decoration:none;margin:0 8px;font-family:'Oswald',Arial,sans-serif;letter-spacing:0.06em;">Unsubscribe</a>
        <a href="#" style="color:#FF9800;font-size:10px;text-decoration:none;margin:0 8px;font-family:'Oswald',Arial,sans-serif;letter-spacing:0.06em;">Privacy Policy</a>
        <a href="#" style="color:#FF9800;font-size:10px;text-decoration:none;margin:0 8px;font-family:'Oswald',Arial,sans-serif;letter-spacing:0.06em;">View in Browser</a>
        <a href="#" style="color:#FF9800;font-size:10px;text-decoration:none;margin:0 8px;font-family:'Oswald',Arial,sans-serif;letter-spacing:0.06em;">Contact Us</a>
      </div>
      <div class="footer-legal" style="color:#ffffff;font-size:9px;line-height:1.5;">
        © 2026 SportsData · All Rights Reserved<br>
        You are receiving this email because you subscribed to SportsData Daily Digest.<br>
        <a href="#" style="color:#ffffff;text-decoration:underline;">Manage Preferences</a> ·
        <a href="#" style="color:#ffffff;text-decoration:underline;">Unsubscribe</a>
      </div>
    </div>

  </div>
</div>

