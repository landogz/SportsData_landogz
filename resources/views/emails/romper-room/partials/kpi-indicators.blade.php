@php
  $kpi = ($resultsCenter ?? [])['kpis'] ?? config('email_romper_room.kpis', []);
  $wins = $kpi['wins'] ?? 114;
  $losses = $kpi['losses'] ?? 96;
  $profit = $kpi['profit'] ?? '+925';
  $hitRate = $kpi['hit_rate'] ?? '54%';
@endphp
<table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" class="ec-rr-feed-card ec-rr-feed-card--neutral ec-rr-kpi-card" style="border-collapse:collapse;background:#fff;border-radius:6px;border:1px solid #d4d4d4;margin-bottom:0;">
  <tr>
    <td class="ec-rr-feed-card-head" style="padding:6px 8px;border-bottom:1px solid #eee;">
      <span class="ec-rr-feed-label" style="font-family:Georgia,'Times New Roman',serif;font-size:9px;font-weight:700;font-style:italic;color:#FF9800;">Key Performance Indicators</span>
    </td>
  </tr>
  <tr>
    <td class="ec-rr-feed-card-body ec-rr-kpi-grid" style="padding:6px;">
      <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;table-layout:fixed;">
        <tr>
          <td width="50%" style="width:50%;padding:3px;vertical-align:top;">
            <div class="ec-rr-kpi" style="background:#f8f8f8;border:1px solid #ececec;border-radius:6px;padding:8px 4px;text-align:center;min-height:52px;">
              <div class="ec-rr-kpi-n" style="font-family:'Oswald',Arial,sans-serif;font-size:14px;font-weight:700;color:#111;line-height:1.1;">{{ $wins }}</div>
              <div class="ec-rr-kpi-l" style="font-family:Arial,sans-serif;font-size:7px;color:#777;line-height:1.3;margin-top:4px;">Wins · 30D</div>
            </div>
          </td>
          <td width="50%" style="width:50%;padding:3px;vertical-align:top;">
            <div class="ec-rr-kpi" style="background:#f8f8f8;border:1px solid #ececec;border-radius:6px;padding:8px 4px;text-align:center;min-height:52px;">
              <div class="ec-rr-kpi-n" style="font-family:'Oswald',Arial,sans-serif;font-size:14px;font-weight:700;color:#111;line-height:1.1;">{{ $losses }}</div>
              <div class="ec-rr-kpi-l" style="font-family:Arial,sans-serif;font-size:7px;color:#777;line-height:1.3;margin-top:4px;">Loss · 30D</div>
            </div>
          </td>
        </tr>
        <tr>
          <td width="50%" style="width:50%;padding:3px;vertical-align:top;">
            <div class="ec-rr-kpi" style="background:#f8f8f8;border:1px solid #ececec;border-radius:6px;padding:8px 4px;text-align:center;min-height:52px;">
              <div class="ec-rr-kpi-n ec-rr-kpi-profit" style="font-family:'Oswald',Arial,sans-serif;font-size:14px;font-weight:700;color:#111;line-height:1.1;">{{ $profit }}</div>
              <div class="ec-rr-kpi-l" style="font-family:Arial,sans-serif;font-size:7px;color:#777;line-height:1.3;margin-top:4px;">Profit · 30D</div>
            </div>
          </td>
          <td width="50%" style="width:50%;padding:3px;vertical-align:top;">
            <div class="ec-rr-kpi" style="background:#f8f8f8;border:1px solid #ececec;border-radius:6px;padding:8px 4px;text-align:center;min-height:52px;">
              <div class="ec-rr-kpi-n ec-rr-kpi-hit-rate" style="font-family:'Oswald',Arial,sans-serif;font-size:14px;font-weight:700;color:#111;line-height:1.1;">{{ $hitRate }}</div>
              <div class="ec-rr-kpi-l" style="font-family:Arial,sans-serif;font-size:7px;color:#777;line-height:1.3;margin-top:4px;">Hit Rate</div>
            </div>
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>
