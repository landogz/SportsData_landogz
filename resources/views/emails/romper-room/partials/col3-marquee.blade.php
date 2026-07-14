@php
  $rr = config('email_romper_room');
  $lmCfg = $rr['live_marquee'] ?? [];
  $lmSaved = app(\App\Services\RomperLobby\RomperMarqueeContentService::class)->get();
  $lm = array_merge($lmCfg, [
    'badge' => $lmSaved['badge'] ?? ($lmCfg['badge'] ?? 'LIVE SPORTS MARQUEE'),
    'headline' => $lmSaved['score'] ?? ($lmCfg['headline'] ?? 'BREAKING: Check today\'s top play'),
    'odds' => $lmSaved['odds'] ?? ($lmCfg['odds'] ?? '+450'),
    'streak' => $lmSaved['streak'] ?? ($lmCfg['streak'] ?? '12-1'),
    'trend' => $lmSaved['trend'] ?? ($lmCfg['trend'] ?? '98% UP'),
  ]);
@endphp
<td width="35%" style="width:35%;vertical-align:top;padding:4px;box-sizing:border-box;">
  @include('emails.romper-room.partials.column-top-accent')
  <div class="ec-rr-brand-header" style="background:#383838;border-radius:6px;padding:10px 12px;margin-bottom:8px;">
    <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;">
      <tr>
        <td class="ec-header-brand-cell" valign="middle" style="vertical-align:middle;">
          <table cellpadding="0" cellspacing="0" border="0" role="presentation" class="header-brand ec-header-brand-inner" style="border-collapse:collapse;">
            <tr>
              <td valign="middle" style="padding-right:10px;line-height:0;">
                <div class="header-logo" style="width:36px;height:36px;border-radius:50%;overflow:hidden;background:#111827;">
                  <img src="{{ asset('img/newsletter-img.png') }}" alt="SportsData" width="36" height="36" style="display:block;width:36px;height:36px;object-fit:cover;border:0;outline:none;text-decoration:none;">
                </div>
              </td>
              <td valign="middle">
                <div class="header-title" style="color:#fff;font-family:'Oswald',Arial,sans-serif;font-size:18px;font-weight:700;letter-spacing:0.04em;line-height:1.2;">
                  Sports<span style="color:#FF9800;">Data</span>
                </div>
                <div style="color:#aaa;font-size:9px;letter-spacing:0.06em;font-family:Arial,sans-serif;line-height:1.3;">GAME DAY ODDS</div>
              </td>
            </tr>
          </table>
        </td>
      </tr>
    </table>
  </div>

  <div class="ec-live-marquee-card" style="background:#1a1a1a;border-radius:8px;overflow:hidden;border:2px solid #FF9800;margin-bottom:8px;">
    <div class="ec-live-marquee-badge" style="background:#FF9800;color:#111;font-family:'Oswald',Arial,sans-serif;font-size:10px;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;padding:6px 10px;text-align:center;">
      <span class="ec-live-marquee-badge-text">{{ $lm['badge'] ?? 'LIVE SPORTS MARQUEE' }}</span>
    </div>
    <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;">
      <tr>
        <td style="padding:0;line-height:0;">
          <img class="ec-live-marquee-hero" src="{{ asset($lm['hero_image'] ?? 'img/newsletter-img.png') }}" alt="Live Marquee" width="100%" style="display:block;width:100%;height:auto;max-height:140px;object-fit:cover;border:0;">
        </td>
      </tr>
      <tr>
        <td style="padding:10px;">
          <p class="ec-live-marquee-headline" style="font-family:'Oswald',Arial,sans-serif;font-size:13px;font-weight:700;color:#fff;line-height:1.25;margin:0 0 8px;">{{ $lm['headline'] ?? 'BREAKING: Check today\'s top play' }}</p>
          <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;">
            <tr>
              <td width="33%" align="center" style="padding:4px;">
                <div style="background:#222;border-radius:6px;padding:6px;">
                  <div style="font-family:Arial,sans-serif;font-size:8px;color:#888;text-transform:uppercase;">Odds</div>
                  <div class="ec-live-marquee-odds" style="font-family:'Oswald',Arial,sans-serif;font-size:14px;font-weight:700;color:#FF9800;">{{ $lm['odds'] ?? '+450' }}</div>
                </div>
              </td>
              <td width="33%" align="center" style="padding:4px;">
                <div style="background:#222;border-radius:6px;padding:6px;">
                  <div style="font-family:Arial,sans-serif;font-size:8px;color:#888;text-transform:uppercase;">Streak</div>
                  <div class="ec-live-marquee-streak" style="font-family:'Oswald',Arial,sans-serif;font-size:14px;font-weight:700;color:#4ade80;">{{ $lm['streak'] ?? '12-1' }}</div>
                </div>
              </td>
              <td width="33%" align="center" style="padding:4px;">
                <div style="background:#222;border-radius:6px;padding:6px;">
                  <div style="font-family:Arial,sans-serif;font-size:8px;color:#888;text-transform:uppercase;">Trend</div>
                  <div class="ec-live-marquee-trend" style="font-family:'Oswald',Arial,sans-serif;font-size:14px;font-weight:700;color:#60a5fa;">{{ $lm['trend'] ?? '98% UP' }}</div>
                </div>
              </td>
            </tr>
          </table>
          <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;margin-top:8px;">
            <tr>
              <td width="56" valign="middle" style="width:56px;padding-right:8px;">
                <img class="ec-marquee-photo ec-live-marquee-photo" src="{{ asset('img/newsletter-img.png') }}" alt="Expert" width="44" height="44" style="display:block;width:44px;height:44px;border-radius:50%;border:2px solid #FF9800;object-fit:cover;">
              </td>
              <td valign="middle">
                <div class="ec-marquee-name ec-live-marquee-name" style="font-family:'Oswald',Arial,sans-serif;font-size:11px;font-weight:700;color:#fff;">Expert Name</div>
                <div class="ec-marquee-record ec-live-marquee-record" style="font-family:Arial,sans-serif;font-size:10px;color:#FF9800;font-weight:700;">0-0</div>
                <div class="ec-marquee-par ec-live-marquee-par" style="font-family:Arial,sans-serif;font-size:9px;color:#aaa;">MLB Streak</div>
              </td>
              <td width="24" valign="middle" align="right">
                <span class="ec-marquee-result-icon ec-live-marquee-result-icon" style="font-size:16px;">⏳</span>
              </td>
            </tr>
          </table>
        </td>
      </tr>
    </table>
  </div>

  @include('emails.romper-room.partials.deep-dive-analysis', ['resultsCenter' => $resultsCenter ?? null])

  @include('emails.romper-room.partials.results-center', ['resultsCenter' => $resultsCenter ?? null])
</td>
