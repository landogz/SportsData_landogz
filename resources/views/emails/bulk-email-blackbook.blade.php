<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SportsData Black Book Club</title>
    <!-- Preheader: shows in inbox preview -->
    <style type="text/css">#preheader{display:none;font-size:1px;line-height:1px;max-height:0;max-width:0;opacity:0;overflow:hidden;}</style>
</head>
<body style="margin:0; padding:0; background-color:#f3f4f6; font-family: Arial, Helvetica, sans-serif; color:#111827; font-size:16px;">
  <div id="preheader">NBA Finals Edge + Fresh 4-Core Plays – Don't Miss Out. Join 1000s winning with Marc's proven edges.</div>

  <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f3f4f6; padding:20px 12px;">
    <tr>
      <td align="center">
        <table width="900" cellpadding="0" cellspacing="0" style="max-width:900px; width:100%; background-color:#ffffff; border-radius:12px; overflow:hidden; box-shadow:0 4px 24px rgba(0,0,0,0.08); border:1px solid #e5e7eb;">

          <!-- Hero: Logo + Tagline (full width) -->
          <tr>
            <td colspan="2" style="padding:32px 24px 28px 24px; text-align:center; background:linear-gradient(180deg, #1f2937 0%, #111827 100%);">
              <a href="https://sportsdata.com/" target="_blank" style="text-decoration:none;">
                <img src="https://sportsdata.com/img/newsletter-img.png" alt="SportsData Odds" width="72" height="auto" style="display:block; margin:0 auto 12px auto; max-width:72px; height:auto;" />
              </a>
              <p style="margin:0; font-size:20px; font-weight:700; letter-spacing:0.5px; color:#f9fafb;">SportsData ODDS</p>
              <p style="margin:8px 0 0 0; font-size:14px; color:#d1d5db; letter-spacing:0.3px;">Game Day Odds ○ Game Day Insights</p>
              <p style="margin:8px 0 0 0; font-size:15px; color:#f59e0b; font-weight:600;">Every Edge Imaginable</p>
            </td>
          </tr>

          <!-- Two columns: Left = Blog + Publications | Right = Core Performance -->
          <tr>
            <!-- Left column: What's Trending + Publications -->
            <td valign="top" width="55%" style="width:55%; padding:24px 20px 24px 24px; border-right:1px solid #e5e7eb;">
              <h2 style="margin:0 0 20px 0; font-size:22px; font-weight:700; color:#111827; text-transform:uppercase; letter-spacing:0.5px;">What's Trending</h2>
              @php $latestPosts = $latestPosts ?? collect(); @endphp
              @if($latestPosts->isNotEmpty())
                @foreach($latestPosts as $post)
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:{{ $loop->last ? 24 : 28 }}px;">
                  <tr>
                    <td style="padding:0;">
                      <h3 style="margin:0 0 8px 0; font-size:18px; font-weight:700; color:#111827; line-height:1.3;">{{ $post->title }}</h3>
                      <p style="margin:0 0 12px 0; font-size:14px; color:#6b7280;">
                        {{ optional($post->published_at)->format('M d, Y') }}
                        @if(!empty($post->author)) · {{ $post->author }} @endif
                      </p>
                      @php
                        $plainBody = trim(strip_tags($post->body ?? ''));
                        $excerpt = mb_substr($plainBody, 0, 220);
                        if (mb_strlen($plainBody) > 220) { $excerpt .= '…'; }
                      @endphp
                      <p style="margin:0 0 16px 0; font-size:16px; line-height:1.6; color:#374151;">{{ $excerpt }}</p>
                      <a href="https://sportsdata.com/blog/{{ $post->id }}" target="_blank" style="display:inline-block; padding:10px 20px; font-size:14px; font-weight:600; color:#111827; background-color:transparent; border:2px solid #111827; text-decoration:none; border-radius:6px;">Read Full Blog →</a>
                    </td>
                  </tr>
                </table>
                @endforeach
              @else
                <p style="margin:0 0 24px 0; font-size:16px; color:#6b7280;">Latest blog posts will appear here when available.</p>
              @endif

              <table width="100%" cellpadding="0" cellspacing="0" style="padding-top:20px; border-top:1px solid #e5e7eb;">
                <tr>
                  <td style="padding:0;">
                    <h2 style="margin:0 0 8px 0; font-size:14px; font-weight:400; text-transform:uppercase; color:#f59e0b;">Marc Lawrence's Playbook</h2>
                    <h3 style="margin:0 0 16px 0; font-size:22px; font-weight:700; text-transform:uppercase; color:#111827;">PLAYBOOKSPORTS PUBLICATIONS</h3>
                    <p style="margin:0 0 20px 0; font-size:16px; line-height:1.6; color:#4b5563;">PlaybookSports Is Your Source For Fresh Winning Information — Get Into The Game, Get Into The Know.</p>
                    <table width="100%" cellpadding="0" cellspacing="0" style="font-size:16px; line-height:1.6;">
                      <tr><td style="padding:6px 0; border-bottom:1px solid #e5e7eb;"><span style="color:#f59e0b; font-weight:700;">•</span> <strong>Online</strong> — As low as <strong>$12.00</strong></td></tr>
                      <tr><td style="padding:6px 0; border-bottom:1px solid #e5e7eb;"><span style="color:#f59e0b; font-weight:700;">•</span> <strong>Print</strong> — As low as <strong>$25.00</strong></td></tr>
                      <tr><td style="padding:6px 0; border-bottom:1px solid #e5e7eb;"><span style="color:#f59e0b; font-weight:700;">•</span> <strong>Pick Services</strong> — As low as <strong>$79.00</strong></td></tr>
                      <tr><td style="padding:6px 0;"><span style="color:#f59e0b; font-weight:700;">•</span> <strong>Playbucks Tokens</strong> — As low as <strong>$1.00</strong></td></tr>
                    </table>
                    <p style="margin:20px 0 0 0;">
                      <a href="https://www.playbooksports.com/index_store.php" target="_blank" style="display:inline-block; padding:12px 24px; font-size:15px; font-weight:700; color:#ffffff; background-color:#ea580c; text-decoration:none; border-radius:8px;">Shop Publications Now</a>
                    </p>
                  </td>
                </tr>
              </table>
            </td>

            <!-- Right column: 2026 YTD — Core Performance -->
            <td valign="top" width="45%" style="width:45%; padding:24px 24px 24px 20px; background-color:#fafafa;">
              <h2 style="margin:0 0 20px 0; font-size:20px; font-weight:700; color:#111827; text-transform:uppercase;">{{ date('Y') }} YTD — CORE PERFORMANCE</h2>

              @php $nba = $nba4core ?? null; @endphp
              <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:16px; border-radius:10px; overflow:hidden; border:2px solid #ea580c; background-color:#fff7ed;">
                <tr>
                  <td style="background-image:url('{{ asset('img/helmets/matchup.png') }}'); background-position:center; background-size:contain; background-repeat:no-repeat; color:#ffffff; padding:14px 16px; font-size:16px; font-weight:700; text-align:center;">NBA 4 Core</td>
                </tr>
                <tr>
                  <td style="padding:16px; font-size:16px; color:#111827;">
                    @if($nba)
                      @php
                        $nbaDateRaw = $nba['date'] ?? '';
                        $nbaDateDisplay = $nbaDateRaw;
                        try {
                            if (!empty($nbaDateRaw)) { $nbaDateDisplay = \Carbon\Carbon::createFromFormat('m/d', $nbaDateRaw)->format('F j'); }
                        } catch (\Exception $e) { $nbaDateDisplay = $nbaDateRaw; }
                      @endphp
                      <p style="margin:0 0 8px 0; font-size:14px; color:#6b7280; text-align:center;"><strong>Date:</strong> {{ $nbaDateDisplay }}</p>
                      @if(!empty($nba['middle']))
                        <p style="margin:0 0 12px 0; font-size:15px; line-height:1.5; color:#111827; padding:10px 12px; background-color:#ffffff; border-radius:6px; border:1px dashed #e5e7eb; text-align:center; font-weight:600;">{!! $nba['middle'] !!}</p>
                      @endif
                      <p style="margin:0 0 8px 0; font-size:13px; color:#6b7280; text-align:center; text-transform:uppercase;">{{ date('Y') }} YTD · Wins / Loss</p>
                      <table width="100%" cellpadding="0" cellspacing="0"><tr><td align="center">
                        <span style="display:inline-block; min-width:44px; padding:8px 14px; border-radius:8px; background-color:#dcfce7; border:2px solid #16a34a; text-align:center; font-size:18px; font-weight:700; color:#166534; margin-right:10px;">{{ $nba['wins'] }}</span>
                        <span style="display:inline-block; min-width:44px; padding:8px 14px; border-radius:8px; background-color:#fee2e2; border:2px solid #dc2626; text-align:center; font-size:18px; font-weight:700; color:#b91c1c;">{{ $nba['loss'] }}</span>
                      </td></tr></table>
                    @else
                      <p style="margin:0; font-size:14px; color:#6b7280; text-align:center;">NBA 4 Core settings will appear here when available.</p>
                    @endif
                  </td>
                </tr>
              </table>

              @php $cfb = $cfb4core ?? null; @endphp
              <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:16px; border-radius:10px; overflow:hidden; border:2px solid #059669; background-color:#ecfdf5;">
                <tr>
                  <td style="background-image:url('{{ asset('img/helmets/nfl4coretop.png') }}'); background-position:center; background-size:contain; background-repeat:no-repeat; color:#ffffff; padding:14px 16px; font-size:16px; font-weight:700; text-align:center;">CFB 4 Core</td>
                </tr>
                <tr>
                  <td style="padding:16px; font-size:16px; color:#111827;">
                    @if($cfb)
                      <p style="margin:0 0 8px 0; font-size:14px; color:#6b7280; text-align:center;"><strong>Date:</strong> {{ $cfb['date'] }}</p>
                      @if(!empty($cfb['middle']))
                        <p style="margin:0 0 12px 0; font-size:15px; line-height:1.5; color:#111827; padding:10px 12px; background-color:#ffffff; border-radius:6px; border:1px dashed #e5e7eb; text-align:center; font-weight:600;">{!! $cfb['middle'] !!}</p>
                      @endif
                      <p style="margin:0 0 8px 0; font-size:13px; color:#6b7280; text-align:center; text-transform:uppercase;">{{ date('Y') }} YTD · Wins / Loss</p>
                      <table width="100%" cellpadding="0" cellspacing="0"><tr><td align="center">
                        <span style="display:inline-block; min-width:44px; padding:8px 14px; border-radius:8px; background-color:#dcfce7; border:2px solid #16a34a; text-align:center; font-size:18px; font-weight:700; color:#166534; margin-right:10px;">{{ $cfb['wins'] }}</span>
                        <span style="display:inline-block; min-width:44px; padding:8px 14px; border-radius:8px; background-color:#fee2e2; border:2px solid #dc2626; text-align:center; font-size:18px; font-weight:700; color:#b91c1c;">{{ $cfb['loss'] }}</span>
                      </td></tr></table>
                    @else
                      <p style="margin:0; font-size:14px; color:#6b7280; text-align:center;">CFB 4 Core settings will appear here when available.</p>
                    @endif
                  </td>
                </tr>
              </table>

              @php $nfl = $nfl4core ?? null; @endphp
              <table width="100%" cellpadding="0" cellspacing="0" style="border-radius:10px; overflow:hidden; border:2px solid #1e3a5f; background-color:#f0f4f8;">
                <tr>
                  <td style="background-image:url('{{ asset('img/helmets/nfl4coretop.png') }}'); background-position:center; background-size:contain; background-repeat:no-repeat; color:#ffffff; padding:14px 16px; font-size:16px; font-weight:700; text-align:center;">NFL 4 Core</td>
                </tr>
                <tr>
                  <td style="padding:16px; font-size:16px; color:#111827;">
                    @if($nfl)
                      <p style="margin:0 0 8px 0; font-size:14px; color:#6b7280; text-align:center;"><strong>Date:</strong> {{ $nfl['date'] }}</p>
                      @if(!empty($nfl['middle']))
                        <p style="margin:0 0 12px 0; font-size:15px; line-height:1.5; color:#111827; padding:10px 12px; background-color:#ffffff; border-radius:6px; border:1px dashed #e5e7eb; text-align:center; font-weight:600;">{!! $nfl['middle'] !!}</p>
                      @endif
                      <p style="margin:0 0 8px 0; font-size:13px; color:#6b7280; text-align:center; text-transform:uppercase;">{{ date('Y') }} YTD · Wins / Loss</p>
                      <table width="100%" cellpadding="0" cellspacing="0"><tr><td align="center">
                        <span style="display:inline-block; min-width:44px; padding:8px 14px; border-radius:8px; background-color:#dcfce7; border:2px solid #16a34a; text-align:center; font-size:18px; font-weight:700; color:#166534; margin-right:10px;">{{ $nfl['wins'] }}</span>
                        <span style="display:inline-block; min-width:44px; padding:8px 14px; border-radius:8px; background-color:#fee2e2; border:2px solid #dc2626; text-align:center; font-size:18px; font-weight:700; color:#b91c1c;">{{ $nfl['loss'] }}</span>
                      </td></tr></table>
                    @else
                      <p style="margin:0; font-size:14px; color:#6b7280; text-align:center;">NFL 4 Core settings will appear here when available.</p>
                    @endif
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- Footer (full width) -->
          <tr>
            <td colspan="2" style="padding:20px 24px; font-size:13px; color:#6b7280; text-align:center; background-color:#f9fafb; border-top:1px solid #e5e7eb; line-height:1.6;">
              <p style="margin:0 0 8px 0;">This notification was sent by SportsData Odds. Questions? Contact the administrator.</p>
              <p style="margin:0 0 8px 0;">© {{ date('Y') }} SportsData Odds. All rights reserved.</p>
              <p style="margin:0; font-size:12px; color:#9ca3af;">Automated email — please do not reply. <a href="https://sportsdata.com/" style="color:#6b7280;">Unsubscribe or update preferences</a></p>
            </td>
          </tr>

        </table>
      </td>
    </tr>
  </table>
</body>
</html>
