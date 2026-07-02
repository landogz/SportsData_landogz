@php
  $core = ($resultsCenter ?? [])['core'] ?? [];
  $dd = config('email_romper_room.deep_dive', []);
  $profit = $core['profit'] ?? ($dd['profit'] ?? '+1890');
  $philosophy = $dd['philosophy'] ?? 'Set';
  $cashFlow = $dd['cash_flow'] ?? 'On Track';
@endphp
<table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" class="ec-rr-feed-card ec-rr-feed-card--neutral ec-rr-deep-dive" style="border-collapse:collapse;background:#fff;border-radius:6px;border:1px solid #d4d4d4;margin-bottom:8px;">
  <tr>
    <td class="ec-rr-feed-card-head" style="padding:6px 8px;border-bottom:1px solid #eee;">
      <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;">
        <tr>
          <td align="left">
            <span class="ec-rr-feed-label" style="font-family:Georgia,'Times New Roman',serif;font-size:9px;font-weight:700;font-style:italic;color:#FF9800;">Deep Dive Analysis</span>
          </td>
          <td align="right">
            <span class="ec-rr-feed-tag" style="display:inline-block;background:#111;color:#FF9800;font-family:Arial,sans-serif;font-size:6px;font-weight:700;padding:2px 6px;border-radius:999px;letter-spacing:0.04em;text-transform:uppercase;">4 Core</span>
          </td>
        </tr>
      </table>
    </td>
  </tr>
  <tr>
    <td class="ec-rr-feed-card-body ec-rr-wheel-row" style="padding:8px;">
      <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;">
        <tr>
          <td width="72" valign="top" align="center" style="width:72px;padding-right:8px;vertical-align:top;">
            <div class="ec-rr-mini-wheel" style="width:64px;height:64px;border-radius:50%;background:#001E5F;background-image:conic-gradient(#001E5F 0 25%, #FF9800 25% 50%, #4ade80 50% 75%, #F9A825 75% 100%);text-align:center;">
              <span style="display:inline-block;font-family:'Oswald',Arial,sans-serif;font-size:13px;font-weight:700;color:#fff;line-height:64px;text-shadow:0 1px 2px rgba(0,0,0,0.45);">4C</span>
            </div>
          </td>
          <td valign="top">
            <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" class="ec-rr-report-list" style="border-collapse:collapse;">
              <tr>
                <td style="padding:3px 0;border-bottom:1px solid #f0f0f0;">
                  <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" class="ec-rr-report-row" style="border-collapse:collapse;">
                    <tr>
                      <td align="left" style="font-family:Arial,sans-serif;font-size:8px;color:#666;">Philosophy</td>
                      <td align="right" class="ec-rr-report-val" style="font-family:'Oswald',Arial,sans-serif;font-size:8px;font-weight:700;color:#111;">{{ $philosophy }}</td>
                    </tr>
                  </table>
                </td>
              </tr>
              <tr>
                <td style="padding:3px 0;border-bottom:1px solid #f0f0f0;">
                  <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" class="ec-rr-report-row" style="border-collapse:collapse;">
                    <tr>
                      <td align="left" style="font-family:Arial,sans-serif;font-size:8px;color:#666;">Profit</td>
                      <td align="right" class="ec-rr-report-val ec-rr-deep-dive-profit" style="font-family:'Oswald',Arial,sans-serif;font-size:8px;font-weight:700;color:#111;">{{ $profit }}</td>
                    </tr>
                  </table>
                </td>
              </tr>
              <tr>
                <td style="padding:3px 0;">
                  <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" class="ec-rr-report-row" style="border-collapse:collapse;">
                    <tr>
                      <td align="left" style="font-family:Arial,sans-serif;font-size:8px;color:#666;">Cash Flow</td>
                      <td align="right" class="ec-rr-report-val" style="font-family:'Oswald',Arial,sans-serif;font-size:8px;font-weight:700;color:#111;">{{ $cashFlow }}</td>
                    </tr>
                  </table>
                </td>
              </tr>
            </table>
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>
