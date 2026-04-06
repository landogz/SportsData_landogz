<div class="email-wrapper" style="margin:0;padding:20px 10px;background:#e8e4de;-webkit-text-size-adjust:100%;text-size-adjust:100%;">
  <style>
    /* Mobile/tablet responsive (email clients) */
    table.four-col{table-layout:fixed;width:100%;}
    /* Col 2 & 3 wider than 1 & 4 (20+30+30+20) */
    table.four-col > tbody > tr > td:nth-child(1){width:20%;min-width:0;}
    table.four-col > tbody > tr > td:nth-child(2){width:30%;min-width:0;}
    table.four-col > tbody > tr > td:nth-child(3){width:30%;min-width:0;}
    table.four-col > tbody > tr > td:nth-child(4){width:20%;min-width:0;}
    /* SDXperts cards: keep rows inside orange frame (no horizontal bleed) */
    .ec-sdxperts-section-wrap{box-sizing:border-box;max-width:100%;overflow:hidden;}
    .ec-upcoming-match-list{max-width:100%;overflow:hidden;}
    table.ec-featured-match{table-layout:fixed !important;width:100% !important;max-width:100% !important;box-sizing:border-box;}
    table.ec-featured-match > tbody > tr > td{box-sizing:border-box;overflow:hidden;vertical-align:middle;}
    table.ec-sdx-center-inner{table-layout:fixed !important;width:100% !important;max-width:100% !important;}
    table.ec-sdx-center-inner > tbody > tr > td{overflow:hidden;word-break:break-word;}
    .ec-sdx-title{word-wrap:break-word;overflow-wrap:break-word;word-break:break-word;max-width:100%;hyphens:auto;}
    /* Email header: brand + 4-link nav */
    .email-header .ec-header-brand-inner{box-sizing:border-box;}
    table.ec-email-header-nav{box-sizing:border-box;}
    table.ec-email-header-nav td{box-sizing:border-box;}
    @media only screen and (max-width: 640px) {
      .email-header{padding:12px 12px !important;}
      .email-header .ec-header-brand-inner{flex-wrap:wrap;justify-content:center;text-align:center;}
      .email-header .ec-header-brand-inner > div:last-child{text-align:center;}
      .ec-header-brand-cell,
      .ec-header-nav-cell{display:block !important;width:100% !important;max-width:100% !important;}
      .ec-header-nav-cell{padding-left:0 !important;padding-top:14px !important;text-align:center !important;}
      table.ec-email-header-nav{margin-left:auto !important;margin-right:auto !important;width:100% !important;max-width:100% !important;}
      table.ec-email-header-nav tr{text-align:center !important;}
      table.ec-email-header-nav td.ec-email-header-nav-item{
        display:inline-block !important;width:50% !important;max-width:50% !important;
        vertical-align:top !important;padding:8px 6px 12px !important;
        border-left:none !important;border-top:1px solid rgba(255,255,255,0.22) !important;
      }
      table.ec-email-header-nav tr td.ec-email-header-nav-item:nth-child(1),
      table.ec-email-header-nav tr td.ec-email-header-nav-item:nth-child(2){border-top:none !important;}
      table.ec-email-header-nav a{font-size:12px !important;}
      table.ec-email-header-nav .ec-email-header-nav-emoji{font-size:18px !important;margin-top:6px !important;}
      table.ec-email-header-nav .ec-email-header-nav-img img{width:22px !important;height:22px !important;max-width:22px !important;}
    }
    @media only screen and (max-width: 380px) {
      .email-header{padding:10px 8px !important;}
      table.ec-email-header-nav a{font-size:11px !important;}
    }
    @media only screen and (max-width: 1024px) {
      .email-container{width:100% !important;max-width:100% !important;}
      table.four-col{width:100% !important;display:block !important;table-layout:fixed !important;}
      /* Only the main 4 columns — NOT nested tables (lobby/weather) or inner td overlap */
      table.four-col > tbody > tr{display:block !important;width:100% !important;}
      table.four-col > tbody > tr > td{display:block !important;width:100% !important;max-width:100% !important;padding-left:0 !important;padding-right:0 !important;box-sizing:border-box !important;}
      img{max-width:100% !important;height:auto !important;}
    }
    @media only screen and (max-width: 680px) {
      table.four-col > tbody > tr > td{padding-left:0 !important;padding-right:0 !important;}
    }
    @media only screen and (max-width: 420px) {
      .email-wrapper{padding-left:8px !important;padding-right:8px !important;}
    }
    /* Lobby: avoid clipping pills in narrow column 4 — pills stack; overflow visible on card */
    .ec-lobby-card{box-sizing:border-box;max-width:100%;overflow:visible;border-radius:12px !important;}
    span.ec-lobby-title{line-height:1.2;word-break:normal;}
    @media only screen and (max-width: 640px) {
      span.ec-lobby-title{font-size:14px !important;}
      td.ec-lobby-court-inner{min-height:120px !important;padding:10px 6px !important;}
      table.ec-lobby-pills div{padding:5px 10px !important;font-size:9px !important;}
      table.ec-lobby-nav-inner td{padding-left:3px !important;padding-right:3px !important;}
    }
  </style>
  <div class="email-container" style="max-width:1200px;width:100%;margin:0 auto;">

    <!-- HEADER -->
    <div class="email-header" style="background:#383838;padding:14px 20px;border-radius:6px 6px 0 0;position:relative;overflow:hidden;">
      <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="border-collapse:collapse;">
        <tr valign="middle" style="vertical-align:middle;">
          <td class="ec-header-brand-cell" valign="middle" style="vertical-align:middle;">
            <div class="header-brand ec-header-brand-inner" style="display:flex;align-items:center;gap:10px;">
              <div class="header-logo" style="width:36px;height:36px;border-radius:50%;overflow:hidden;display:flex;align-items:center;justify-content:center;background:#111827;">
                <img src="{{ asset('img/newsletter-img.png') }}" alt="SportsData" style="width:100%;height:100%;object-fit:cover;display:block;">
              </div>
              <div>
                <div class="header-title" style="color:#fff;font-family:'Oswald',Arial,sans-serif;font-size:18px;font-weight:700;letter-spacing:0.04em;">
                  Sports<span style="color:#FF9800;">Data</span> Romper Room
                </div>
                <div style="color:#aaa;font-size:9px;letter-spacing:0.06em;">GAME DAY ODDS</div>
              </div>
            </div>
          </td>
          <td class="ec-header-nav-cell" valign="middle" align="right" style="padding-left:8px;">
            {{-- Same four links as homepage navbar (email-safe table layout) --}}
            <table class="ec-email-header-nav" cellpadding="0" cellspacing="0" border="0" role="presentation" align="right" style="border-collapse:collapse;margin-left:auto;">
              <tr>
                <td class="ec-email-header-nav-item" align="center" valign="top" style="padding:0 10px 0 0;">
                  <a href="{{ url('/cfbplayoffs2025') }}" style="display:block;color:#ffffff;font-family:Arial,sans-serif;font-size:14px;font-weight:600;text-transform:uppercase;text-decoration:none;line-height:1.2;margin-bottom:3px;">CFB</a>
                  <a href="{{ url('/cfbplayoffs2025') }}" style="display:block;color:#ffffff;font-family:Arial,sans-serif;font-size:14px;font-weight:600;text-transform:uppercase;text-decoration:none;line-height:1.2;margin-bottom:6px;">PLAYOFFS</a>
                  <div class="ec-email-header-nav-emoji" style="font-size:20px;line-height:1;margin-top:8px;">&#127944;</div>
                </td>
                <td class="ec-email-header-nav-item" align="center" valign="top" style="padding:0 10px;border-left:1px solid rgba(255,255,255,0.3);">
                  <a href="{{ url('/cbbmadness2025') }}" style="display:block;color:#ffffff;font-family:Arial,sans-serif;font-size:14px;font-weight:600;text-transform:uppercase;text-decoration:none;line-height:1.2;margin-bottom:3px;">CBB</a>
                  <a href="{{ url('/cbbmadness2025') }}" style="display:block;color:#ffffff;font-family:Arial,sans-serif;font-size:14px;font-weight:600;text-transform:uppercase;text-decoration:none;line-height:1.2;margin-bottom:6px;">MADNESS</a>
                  <div class="ec-email-header-nav-emoji" style="font-size:20px;line-height:1;margin-top:8px;">&#127936;</div>
                </td>
                <td class="ec-email-header-nav-item" align="center" valign="top" style="padding:0 10px;border-left:1px solid rgba(255,255,255,0.3);">
                  <a href="{{ url('/nbafastbreak2025') }}" style="display:block;color:#ffffff;font-family:Arial,sans-serif;font-size:14px;font-weight:600;text-transform:uppercase;text-decoration:none;line-height:1.2;margin-bottom:3px;">NBA</a>
                  <a href="{{ url('/nbafastbreak2025') }}" style="display:block;color:#ffffff;font-family:Arial,sans-serif;font-size:14px;font-weight:600;text-transform:uppercase;text-decoration:none;line-height:1.2;margin-bottom:5px;">FASTBREAK</a>
                  <div class="ec-email-header-nav-img" style="line-height:1;margin-top:4px;">
                    <img src="{{ asset('img/balllogo.png') }}" alt="" width="25" height="25" style="display:block;margin:0 auto;border:0;width:25px;height:25px;object-fit:contain;">
                  </div>
                </td>
                <td class="ec-email-header-nav-item" align="center" valign="top" style="padding:0 0 0 10px;border-left:1px solid rgba(255,255,255,0.3);">
                  <a href="{{ url('/nfltouchdown2025') }}" style="display:block;color:#ffffff;font-family:Arial,sans-serif;font-size:14px;font-weight:600;text-transform:uppercase;text-decoration:none;line-height:1.2;margin-bottom:3px;">NFL</a>
                  <a href="{{ url('/nfltouchdown2025') }}" style="display:block;color:#ffffff;font-family:Arial,sans-serif;font-size:14px;font-weight:600;text-transform:uppercase;text-decoration:none;line-height:1.2;margin-bottom:5px;">TOUCHDOWN</a>
                  <div class="ec-email-header-nav-img" style="line-height:1;margin-top:0;">
                    <img src="{{ asset('img/football.png') }}" alt="" width="29" height="29" style="display:block;margin:0 auto;border:0;width:29px;height:29px;object-fit:contain;">
                  </div>
                </td>
              </tr>
            </table>
          </td>
        </tr>
      </table>
    </div>

    <!-- MAIN 4-COLUMN BODY -->
    <table class="four-col" width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="width:100%;max-width:1200px;table-layout:fixed;border-collapse:collapse;background:#d4cfc8;">
      <tr>
        <!-- COLUMN 1 -->
        <td width="20%" style="width:20%;vertical-align:top;padding:4px;box-sizing:border-box;">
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
        <td width="30%" style="width:30%;vertical-align:top;padding:4px;box-sizing:border-box;">
          <div style="height:8px;border-radius:999px 999px 0 0;background:linear-gradient(90deg,#ffb74d,#ff9800,#e65100);margin-bottom:4px;"></div>
          <div class="recap-card" style="background:#000;border-radius:10px;overflow:hidden;text-align:center;min-height:90px;display:flex;align-items:center;justify-content:center;">
            <img src="{{ asset('img/recap header.jpeg') }}" alt="Recap" style="width:100%;height:auto;display:block;">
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

          {{-- SDXperts block: same frame as column 1 .buzz-article (orange border all sides) --}}
          <div class="buzz-article ec-sdxperts-section-wrap" style="background:#fff;border-radius:6px;padding:8px;border:4px solid #E65100;margin-top:10px;max-width:100%;overflow:hidden;box-sizing:border-box;">
                <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;border-radius:4px 4px 0 0;overflow:hidden;">
                  <tr>
                    <td align="center" style="background:#162a52;padding:10px 12px 12px;border-bottom:2px solid #ffffff;border-radius:4px 4px 0 0;">
                      <span style="font-family:Georgia,'Times New Roman',Times,serif;font-size:17px;font-weight:700;color:#ffffff;letter-spacing:0.03em;line-height:1.2;">
                        SDXperts <span class="ec-sdxperts-header-date">{{ now()->format('m/d') }}</span>
                      </span>
                    </td>
                  </tr>
                </table>

                {{-- Featured matchups: same /fetch-data payload as homepage (populated via JS on /email-custom) --}}
                <div class="ec-upcoming-match-list" style="margin-top:0;max-width:100%;overflow:hidden;">
            @php
              $ecPlaceholder = asset('img/newsletter-img.png');
            @endphp
            @foreach ([1,2,3,4] as $n)
            <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" id="ec-display{{ $n }}" class="ec-featured-match" style="margin-top:{{ $n > 1 ? '8' : '0' }}px;background:#ffffff;border:1px solid #d1d5db;border-radius:8px;overflow:hidden;box-shadow:0 1px 3px rgba(0,0,0,0.08);table-layout:fixed;max-width:100%;">
              <tr>
                <td width="22%" valign="middle" align="center" style="padding:6px 3px;background:#f9fafb;border-right:1px solid #e5e7eb;">
                  <span id="ec-away{{ $n }}location" style="font-family:Arial,sans-serif;font-size:8px;color:#374151;display:block;line-height:1.2;word-break:break-word;">&nbsp;</span>
                  <img id="ec-teamaway{{ $n + 1 }}" src="{{ $ecPlaceholder }}" width="30" height="30" alt="" style="display:block;max-width:100%;width:30px;height:auto;margin:4px auto;border-radius:4px;object-fit:contain;">
                  <span id="ec-away{{ $n }}nickname" style="font-family:Arial,sans-serif;font-size:8px;color:#374151;display:block;line-height:1.2;margin-top:2px;word-break:break-word;">&nbsp;</span>
                </td>
                <td width="56%" valign="middle" align="center" style="padding:6px 4px;">
                  <div id="ec-sdx{{ $n }}_position" class="ec-sdx-title" style="font-family:'Oswald',Arial,sans-serif;font-size:9px;font-weight:700;color:#111827;margin-bottom:6px;line-height:1.2;">&nbsp;</div>
                  <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" class="ec-sdx-center-inner" style="border-collapse:collapse;table-layout:fixed;width:100%;max-width:100%;">
                    <tr>
                      <td width="26%" align="center" valign="middle" style="padding:1px;">
                        <img id="ec-maincapper-image{{ $n + 1 }}" src="{{ $ecPlaceholder }}" alt="" width="36" height="36" style="display:block;max-width:100%;width:36px;height:36px;margin:0 auto;border-radius:50%;object-fit:cover;">
                      </td>
                      <td width="26%" align="center" valign="middle" style="padding:1px;">
                        <a id="ec-CapperUrl{{ $n }}" href="#" style="color:#c2410c;font-family:Arial,sans-serif;font-size:8px;font-weight:700;text-decoration:none;line-height:1.15;word-break:break-word;">
                          <span id="ec-sdx{{ $n }}FirstName"></span><br><span id="ec-sdx{{ $n }}LastName"></span>
                        </a>
                      </td>
                      <td width="24%" align="center" valign="middle" style="padding:1px;">
                        <img id="ec-result{{ $n }}" src="{{ asset('img/adds/money.png') }}" width="28" height="22" alt="" style="display:block;max-width:100%;margin:0 auto;">
                        <span id="ec-result{{ $n }}_text" style="display:none;font-family:Arial,sans-serif;font-size:8px;color:#111;font-weight:700;"><b>PAW</b><br><span id="ec-sdx{{ $n }}paw"></span></span>
                      </td>
                      <td width="24%" align="center" valign="middle" style="padding:1px;">
                        <span style="font-family:Arial,sans-serif;font-size:7px;color:#6b7280;font-weight:700;letter-spacing:0.04em;">STREAK</span><br>
                        <span id="ec-sdx{{ $n }}streak" style="font-family:'Oswald',Arial,sans-serif;font-size:9px;color:#111827;font-weight:600;word-break:break-word;"></span>
                      </td>
                    </tr>
                  </table>
                </td>
                <td width="22%" valign="middle" align="center" style="padding:6px 3px;background:#f9fafb;border-left:1px solid #e5e7eb;">
                  <span id="ec-home{{ $n }}location" style="font-family:Arial,sans-serif;font-size:8px;color:#374151;display:block;line-height:1.2;word-break:break-word;">&nbsp;</span>
                  <img id="ec-teamhome{{ $n + 1 }}" src="{{ $ecPlaceholder }}" width="30" height="30" alt="" style="display:block;max-width:100%;width:30px;height:auto;margin:4px auto;border-radius:4px;object-fit:contain;">
                  <span id="ec-home{{ $n }}nickname" style="font-family:Arial,sans-serif;font-size:8px;color:#374151;display:block;line-height:1.2;margin-top:2px;word-break:break-word;">&nbsp;</span>
                </td>
              </tr>
            </table>
            <div id="ec-ads{{ $n }}" style="display:none;margin-top:8px;text-align:center;">
              <img id="ec-ads{{ $n }}_image" src="" alt="" style="max-width:100%;height:auto;border-radius:6px;">
            </div>
            @endforeach
                </div>
          </div>
        </td>

        <!-- COLUMN 3: TODO image + 4 Core scoreboard (scores via /get_sport_data in email-sender custom.blade.php) -->
        <td width="30%" style="width:30%;vertical-align:top;padding:4px;box-sizing:border-box;">
          <div style="height:8px;border-radius:999px 999px 0 0;background:linear-gradient(90deg,#ffb74d,#ff9800,#e65100);margin-bottom:4px;"></div>
          <div class="todo-card" style="background:#ffffff;border-radius:10px;overflow:hidden;text-align:center;min-height:90px;display:flex;align-items:center;justify-content:center;border:2px solid #d4d4d4;box-shadow:0 2px 6px rgba(0,0,0,0.06);padding:21px 4px;">
            <img src="{{ asset('img/todo.png') }}" alt="TO DO LIST" style="width:100%;height:auto;display:block;border-radius:6px;border:2px solid #1d3b70;">
          </div>
          <div style="height:6px;"></div>
          {{-- 4 Square: orange CORE 4 banner + navy scoreboard (single frame); TODO unchanged above --}}
          <div class="ec-four-square-stack" style="max-width:100%;box-sizing:border-box;border-radius:12px;border:3px solid #FF4500;overflow:hidden;box-shadow:0 0 3px rgba(0,0,0,0.45);">
            <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;margin:0;padding:0;">
              <tr>
                <td class="ec-core4-banner" style="background:linear-gradient(145deg,#ffe082 0%,#ffb300 18%,#ff9800 45%,#f57c00 78%,#e65100 100%);padding:12px 8px 10px;text-align:center;border:0;vertical-align:top;">
              <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;">
                <tr>
                  <td align="center" style="padding:0 6px 8px;">
                    <div style="width:44px;height:44px;border-radius:50%;background:#ffffff;margin:0 auto;padding:6px;box-sizing:border-box;box-shadow:0 0 0 2px rgba(255,255,255,0.65),0 2px 8px rgba(0,0,0,0.2);">
                      <img src="{{ asset('img/newsletter-img.png') }}" alt="" width="32" height="32" style="display:block;width:100%;max-width:32px;height:auto;margin:0 auto;border-radius:4px;object-fit:contain;">
                    </div>
                  </td>
                </tr>
                <tr>
                  <td align="center" style="padding:0 6px;">
                    <div style="font-family:'Oswald',Arial,sans-serif;font-size:22px;font-weight:800;color:#ffffff;letter-spacing:0.06em;text-shadow:0 2px 4px rgba(0,0,0,0.35);line-height:1;">CORE 4</div>
                  </td>
                </tr>
              </table>
              <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;margin-top:10px;">
                <tr>
                  <td align="center" style="padding:0 6px;">
                    <table cellpadding="0" cellspacing="0" border="0" role="presentation" style="margin:0 auto;background:#ffffff;border:2px solid #4527a0;border-radius:6px;box-shadow:0 1px 3px rgba(0,0,0,0.15);">
                      <tr>
                        <td style="padding:6px 12px 6px 10px;">
                          <span style="font-family:Arial,sans-serif;font-size:13px;line-height:1;vertical-align:middle;color:#5e35b1;">&#9733;</span>
                          <span style="font-family:'Oswald',Arial,sans-serif;font-size:11px;font-weight:800;color:#4527a0;letter-spacing:0.12em;margin-left:6px;vertical-align:middle;">SPORTSDATA</span>
                        </td>
                      </tr>
                    </table>
                  </td>
                </tr>
              </table>
                </td>
              </tr>
          {{-- Matches homepage .container_score1 (home.css: navy #001E5F, Wins/Loss white labels, .col-display orange rim) --}}
              <tr>
                <td class="ec-container-score1 email-container-score1" style="background:#001E5F;border:0;border-radius:0;box-shadow:none;padding:12px 8px 14px;max-width:100%;box-sizing:border-box;vertical-align:top;">
            <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;margin-bottom:12px;">
              <tr>
                <td valign="middle" style="padding:0 6px 0 0;">
                  <h2 class="ec-core-date" id="ec-core-date" style="margin:0;font-size:13px;font-weight:700;text-align:center;font-family:'Times New Roman',Times,serif;line-height:1.2;color:#ffffff;">4 Square FB 2025</h2>
                </td>
                <td valign="middle" align="right" style="padding:0 0 0 4px;white-space:nowrap;">
                  <label for="ec-core-format" class="sr-only" style="position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);border:0;">Core format</label>
                  <select name="ec_core_format" id="ec-core-format" style="font-size:9px;font-weight:600;max-width:100%;padding:5px 10px;border:1px solid #e5e5e5;border-radius:999px;background:#1a1f35;color:#ffffff;cursor:pointer;">
                    <option value="4core" selected>4 Core Overall</option>
                    <option value="NFL_core">NFL</option>
                    <option value="CFB_core">CFB</option>
                    <option value="alltime">All Time</option>
                  </select>
                </td>
              </tr>
            </table>
            <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;table-layout:fixed;">
              <tr>
                <td width="30%" valign="top" align="center" style="padding:0 4px 0 0;box-sizing:border-box;">
                  <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;margin:0 0 6px 0;">
                    <tr><td valign="bottom" align="center" height="38" style="height:38px;padding:0;">
                      <h1 style="margin:0;padding:0;font-family:Verdana,Geneva,sans-serif;font-size:12px;font-weight:700;line-height:1.2;text-align:center;color:#ffffff;">Wins</h1>
                    </td></tr>
                  </table>
                  <div id="ec-core-win" class="ec-core-win" style="background:#ffffff;border-radius:5px;border:3px solid #FF6600;box-sizing:border-box;font-family:Poppins,'Segoe UI',Arial,sans-serif;font-style:normal;font-weight:700;font-size:22px;line-height:1.15;text-align:center;color:#000000;padding:14px 4px;margin:0;min-height:54px;">—</div>
                </td>
                <td width="30%" valign="top" align="center" style="padding:0 4px;box-sizing:border-box;">
                  <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;margin:0 0 6px 0;">
                    <tr><td valign="bottom" align="center" height="38" style="height:38px;padding:0;">
                      <h1 style="margin:0;padding:0;font-family:Verdana,Geneva,sans-serif;font-size:12px;font-weight:700;line-height:1.2;text-align:center;color:#ffffff;">Loss</h1>
                    </td></tr>
                  </table>
                  <div id="ec-core-loss" class="ec-core-loss" style="background:#ffffff;border-radius:5px;border:3px solid #FF6600;box-sizing:border-box;font-family:Poppins,'Segoe UI',Arial,sans-serif;font-style:normal;font-weight:700;font-size:22px;line-height:1.15;text-align:center;color:#000000;padding:14px 4px;margin:0;min-height:54px;">—</div>
                </td>
                <td width="40%" valign="top" align="center" style="padding:0 0 0 4px;box-sizing:border-box;">
                  <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;margin:0 0 6px 0;">
                    <tr><td valign="bottom" align="center" height="38" style="height:38px;padding:0;">
                      <h1 style="margin:0;padding:0;font-family:Verdana,Geneva,sans-serif;font-size:11px;font-weight:700;line-height:1.2;text-align:center;color:#ffffff;">Y'Day Profit</h1>
                    </td></tr>
                  </table>
                  <div id="ec-core-profit" class="ec-core-profit" style="background:#ffffff;border-radius:5px;border:3px solid #FF6600;box-sizing:border-box;font-family:'Times New Roman',Times,serif;font-weight:700;font-size:22px;line-height:1.15;text-align:center;color:#000000;padding:14px 4px;margin:0;min-height:54px;">—</div>
                </td>
              </tr>
            </table>
                </td>
              </tr>
            </table>
          </div>
          <div style="height:6px;"></div>
          {{-- 2 Minutes thumbnail: white panel, navy border, URL + logo footer (matches brand tile) --}}
          <div class="clock-card ec-2mins-feature" style="max-width:100%;box-sizing:border-box;">
            <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;background:#ffffff;border:5px solid #1a1a4b;box-sizing:border-box;">
              <tr>
                <td align="center" style="padding:18px 14px 12px;">
                  <img src="{{ asset('img/2minutes.png') }}" alt="2 Minutes" width="260" height="260" style="display:block;margin:0 auto;border:0;outline:none;text-decoration:none;width:260px;max-width:100%;height:auto;">
                </td>
              </tr>
              <tr>
                <td style="padding:0 14px 14px;vertical-align:bottom;">
                  <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;">
                    <tr>
                      <td align="left" valign="bottom" style="padding:0 10px 0 0;line-height:1.4;">
                        <a href="https://sportsdata.com/nba2mins" style="font-family:Georgia,'Times New Roman',serif;font-size:13px;font-weight:400;color:#64748b;text-decoration:underline;word-break:break-all;">https://sportsdata.com/nba2mins</a>
                      </td>
                      <td align="right" valign="bottom" width="56" style="width:56px;line-height:0;">
                        <img src="{{ asset('img/newsletter-img.png') }}" alt="SportsData" width="48" height="48" style="display:block;border:0;width:48px;height:48px;object-fit:contain;">
                      </td>
                    </tr>
                  </table>
                </td>
              </tr>
            </table>
          </div>
          <div style="height:6px;"></div>

          {{-- 2 Mins Reports: same shell as 4 Square + homepage get_sport_data (sport=2mins|NBA|…); filled in custom.blade.php --}}
          <div class="ec-container-2mins email-container-2mins" style="background:#001E5F;border-radius:12px;border:3px solid #FF4500;box-shadow:0 0 3px rgba(0,0,0,0.45);padding:12px 8px 14px;max-width:100%;box-sizing:border-box;">
            <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;margin-bottom:12px;">
              <tr>
                <td valign="middle" style="padding:0 6px 0 0;">
                  <h2 class="ec-minutes-date" id="ec-minutes-date" style="margin:0;font-size:12px;font-weight:700;text-align:center;font-family:'Times New Roman',Times,serif;line-height:1.25;color:#ffffff;">2 Mins Reports {{ now()->format('m/d') }}</h2>
                </td>
                <td valign="middle" align="right" style="padding:0 0 0 4px;white-space:nowrap;">
                  <label for="ec-2mins-format" class="sr-only" style="position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);border:0;">2 Mins sport</label>
                  <select name="ec_2mins_format" id="ec-2mins-format" style="font-size:8px;font-weight:600;max-width:100%;padding:5px 8px;border:1px solid #e5e5e5;border-radius:999px;background:#1a1f35;color:#ffffff;cursor:pointer;">
                    <option value="2mins">2 Minutes Overall</option>
                    <option value="NFL">NFL</option>
                    <option value="NBA" selected>NBA</option>
                    <option value="MLB">MLB</option>
                    <option value="NCAAF">NCAAF</option>
                    <option value="NCAAB">NCAAB</option>
                    <option value="alltime">All Time</option>
                  </select>
                </td>
              </tr>
            </table>
            <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;table-layout:fixed;">
              <tr>
                <td width="30%" valign="top" align="center" style="padding:0 4px 0 0;box-sizing:border-box;">
                  <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;margin:0 0 6px 0;">
                    <tr><td valign="bottom" align="center" height="38" style="height:38px;padding:0;">
                      <h1 style="margin:0;padding:0;font-family:Verdana,Geneva,sans-serif;font-size:12px;font-weight:700;line-height:1.2;text-align:center;color:#ffffff;">Wins</h1>
                    </td></tr>
                  </table>
                  <div id="ec-minutes-win" class="ec-minutes-win" style="background:#ffffff;border-radius:5px;border:3px solid #FF6600;box-sizing:border-box;font-family:Poppins,'Segoe UI',Arial,sans-serif;font-style:normal;font-weight:700;font-size:22px;line-height:1.15;text-align:center;color:#000000;padding:14px 4px;margin:0;min-height:54px;">—</div>
                </td>
                <td width="30%" valign="top" align="center" style="padding:0 4px;box-sizing:border-box;">
                  <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;margin:0 0 6px 0;">
                    <tr><td valign="bottom" align="center" height="38" style="height:38px;padding:0;">
                      <h1 style="margin:0;padding:0;font-family:Verdana,Geneva,sans-serif;font-size:12px;font-weight:700;line-height:1.2;text-align:center;color:#ffffff;">Loss</h1>
                    </td></tr>
                  </table>
                  <div id="ec-minutes-loss" class="ec-minutes-loss" style="background:#ffffff;border-radius:5px;border:3px solid #FF6600;box-sizing:border-box;font-family:Poppins,'Segoe UI',Arial,sans-serif;font-style:normal;font-weight:700;font-size:22px;line-height:1.15;text-align:center;color:#000000;padding:14px 4px;margin:0;min-height:54px;">—</div>
                </td>
                <td width="40%" valign="top" align="center" style="padding:0 0 0 4px;box-sizing:border-box;">
                  <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;margin:0 0 6px 0;">
                    <tr><td valign="bottom" align="center" height="38" style="height:38px;padding:0;">
                      <h1 style="margin:0;padding:0;font-family:Verdana,Geneva,sans-serif;font-size:11px;font-weight:700;line-height:1.2;text-align:center;color:#ffffff;">Y'Day Profit</h1>
                    </td></tr>
                  </table>
                  <div id="ec-minutes-profit" class="ec-minutes-profit" style="background:#ffffff;border-radius:5px;border:3px solid #FF6600;box-sizing:border-box;font-family:'Times New Roman',Times,serif;font-weight:700;font-size:22px;line-height:1.15;text-align:center;color:#000000;padding:14px 4px;margin:0;min-height:54px;">—</div>
                </td>
              </tr>
            </table>
          </div>
          <div style="height:6px;"></div>
        </td>

        <!-- COLUMN 4 -->
        <td width="20%" style="width:20%;vertical-align:top;padding:4px;box-sizing:border-box;">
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
            <img src="{{ asset('/img/helmets/sportsdata_img.png') }}" alt="The Daily Rundown" style="width:100%;height:auto;display:block;border-radius:6px;">
          </div>
          <div style="height:6px;"></div>
          {{-- Lobby preview: white title + dark nav + court (aligned with /lobby mobile) --}}
          <div class="ec-lobby-card" style="background:#ffffff;border-radius:12px;border:1px solid #e5e7eb;box-shadow:0 4px 16px rgba(15,23,42,0.1);max-width:100%;box-sizing:border-box;">
            <table class="ec-lobby-title-table" width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;background:#ffffff;">
              <tr>
                <td align="center" style="padding:10px 10px 8px;">
                  <a href="{{ url('/lobby') }}" style="text-decoration:none;color:inherit;">
                    <span class="ec-lobby-title" style="font-family:'Oswald',Arial,sans-serif;font-size:15px;font-weight:700;color:#0f172a;line-height:1.2;letter-spacing:0.03em;">Welcome Lobby</span>
                  </a>
                </td>
              </tr>
            </table>
            <table class="ec-lobby-nav-bar" width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;background:#1f1f1f;">
              <tr>
                <td align="center" style="padding:8px 6px;">
                  <table class="ec-lobby-nav-inner" cellpadding="0" cellspacing="0" border="0" role="presentation" align="center" style="border-collapse:collapse;margin:0 auto;">
                    <tr valign="middle" style="vertical-align:middle;">
                      <td style="padding:0 6px 0 0;vertical-align:middle;">
                        <table cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;background:#ffffff;border-radius:3px;">
                          <tr>
                            <td style="padding:4px;line-height:0;">
                              <img src="{{ asset('img/logos/nba_.png') }}" alt="NBA" width="26" height="32" style="display:block;border:0;width:26px;height:auto;max-height:34px;object-fit:contain;">
                            </td>
                          </tr>
                        </table>
                      </td>
                      <td style="padding:0 6px;vertical-align:middle;">
                        <span style="display:inline-block;padding:5px 10px;border-radius:6px;background:#ff6000;color:#ffffff;font-family:Arial,sans-serif;font-size:10px;font-weight:700;letter-spacing:0.04em;line-height:1.2;">Overview</span>
                      </td>
                      <td style="padding:0 0 0 6px;vertical-align:middle;">
                        <table cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;background:#ffffff;border-radius:3px;">
                          <tr>
                            <td style="padding:4px;line-height:0;">
                              <img src="{{ asset('img/logos/nfl_.jpg') }}" alt="NFL" width="26" height="26" style="display:block;border:0;width:26px;height:26px;object-fit:contain;">
                            </td>
                          </tr>
                        </table>
                      </td>
                    </tr>
                  </table>
                </td>
              </tr>
            </table>
            <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;">
              <tr>
                <td class="ec-lobby-court-inner" align="center" valign="middle" bgcolor="#2a2a2a" style="border:2px solid #ff6000;background-color:#2a2a2a;background-image:url('{{ asset("img/court.jpg") }}');background-position:center center;background-size:cover;background-repeat:no-repeat;padding:12px 8px;min-height:140px;">
                  {{-- Stacked vertically so YTD / SERIES / PLY stay fully visible in narrow column 4 --}}
                  <table class="ec-lobby-pills" cellpadding="0" cellspacing="0" border="0" role="presentation" align="center" style="border-collapse:collapse;margin:0 auto;width:100%;max-width:148px;">
                    <tr>
                      <td align="center" style="padding:0 0 5px;">
                        <div style="background:#ffffff;border:1.5px solid #111111;border-radius:999px;padding:5px 12px;font-family:Arial,sans-serif;font-size:10px;font-weight:800;color:#000000;letter-spacing:0.05em;text-align:center;white-space:nowrap;">YTD</div>
                      </td>
                    </tr>
                    <tr>
                      <td align="center" style="padding:0 0 5px;">
                        <div style="background:#ffffff;border:1.5px solid #111111;border-radius:999px;padding:5px 12px;font-family:Arial,sans-serif;font-size:10px;font-weight:800;color:#000000;letter-spacing:0.03em;text-align:center;white-space:nowrap;">SERIES</div>
                      </td>
                    </tr>
                    <tr>
                      <td align="center" style="padding:0;">
                        <div style="background:#ffffff;border:1.5px solid #111111;border-radius:999px;padding:5px 12px;font-family:Arial,sans-serif;font-size:10px;font-weight:800;color:#000000;letter-spacing:0.05em;text-align:center;white-space:nowrap;">PLY</div>
                      </td>
                    </tr>
                  </table>
                </td>
              </tr>
            </table>
            <div class="ec-lobby-date" style="text-align:center;background:#fafafa;padding:10px 10px 6px;margin:0;border-top:1px solid #f1f5f9;">
              <span style="display:block;font-family:Arial,sans-serif;font-size:11px;font-weight:600;color:#64748b;line-height:1.3;">{{ now()->format('g:i A') }}</span>
              <span style="display:block;margin-top:3px;font-family:'Oswald',Arial,sans-serif;font-size:12px;font-weight:700;color:#c2410c;line-height:1.3;">{{ now()->format('M jS, Y') }}</span>
            </div>
            <div style="text-align:center;padding:4px 10px 12px;background:#fafafa;">
              <a href="{{ url('/lobby') }}" style="display:inline-block;padding:6px 14px;border-radius:8px;border:1.5px solid #ff6000;background:#ffffff;color:#ff6000;font-family:Arial,sans-serif;font-size:10px;font-weight:800;text-decoration:none;letter-spacing:0.02em;">Open Lobby</a>
            </div>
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

