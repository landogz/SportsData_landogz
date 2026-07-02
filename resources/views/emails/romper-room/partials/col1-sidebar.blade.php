@php $rr = config('email_romper_room'); @endphp
<td width="15%" style="width:15%;vertical-align:top;padding:4px;box-sizing:border-box;">
  @include('emails.romper-room.partials.column-top-accent')
  <div class="ec-rr-col1-feeds" style="background:#383838;border-radius:6px;border-left:4px solid #FF9800;padding:8px 6px;box-sizing:border-box;">
    <div class="ec-rr-col-label" style="font-family:Georgia,'Times New Roman',serif;font-size:10px;font-weight:700;font-style:italic;color:#FF9800;margin:0 0 8px;line-height:1.2;">Nav · Live Feeds</div>

    <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" class="ec-rr-feed-stack" style="border-collapse:collapse;">
      {{-- Live Logs — split CFB / NFL tiles (mockup style) --}}
      <tr>
        <td style="padding-bottom:6px;">
          <div class="ec-rr-feed-section-label" style="font-family:Georgia,'Times New Roman',serif;font-size:9px;font-weight:700;font-style:italic;color:#FF9800;margin:0 0 5px;line-height:1.2;">Live Logs</div>
          <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" class="ec-rr-live-logs-panel" style="border-collapse:collapse;border-radius:6px;border:1px solid rgba(255,255,255,0.22);overflow:hidden;background:#2a2a2a;">
            <tr>
              <td style="padding:0;">
                <a href="{{ url('/cfbplayoffs2025') }}" style="display:block;text-decoration:none;">
                  <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;background:#303030;">
                    <tr>
                      <td align="center" valign="middle" style="padding:12px 6px 10px;min-height:58px;">
                        <div style="font-family:Arial,Helvetica,sans-serif;font-size:8px;font-weight:700;color:#ffffff;text-transform:uppercase;letter-spacing:0.06em;line-height:1.25;text-align:center;">
                          CFB<br>PLAYOFFS
                        </div>
                        <img src="{{ asset('img/football.png') }}" alt="" width="20" height="20" style="display:block;margin:8px auto 0;border:0;width:20px;height:20px;object-fit:contain;">
                      </td>
                    </tr>
                  </table>
                </a>
              </td>
            </tr>
            <tr>
              <td style="height:1px;line-height:0;font-size:0;background:rgba(255,255,255,0.28);padding:0;">&nbsp;</td>
            </tr>
            <tr>
              <td style="padding:0;">
                <a href="{{ url('/nfltouchdown2025') }}" style="display:block;text-decoration:none;">
                  <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;background:#303030;">
                    <tr>
                      <td align="center" valign="middle" style="padding:12px 6px 10px;min-height:58px;">
                        <div style="font-family:Arial,Helvetica,sans-serif;font-size:8px;font-weight:700;color:#ffffff;text-transform:uppercase;letter-spacing:0.06em;line-height:1.25;text-align:center;">
                          NFL<br>TOUCHDOWN
                        </div>
                        <img src="{{ asset('img/football.png') }}" alt="" width="20" height="20" style="display:block;margin:8px auto 0;border:0;width:20px;height:20px;object-fit:contain;">
                      </td>
                    </tr>
                  </table>
                </a>
              </td>
            </tr>
          </table>
        </td>
      </tr>

      {{-- Live Odds --}}
      <tr>
        <td style="padding-bottom:6px;">
          <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" class="ec-rr-feed-card ec-rr-feed-card--live" style="border-collapse:collapse;background:#fff;border-radius:6px;border:1px solid #FF9800;overflow:hidden;">
            <tr>
              <td class="ec-rr-feed-card-head" style="padding:5px 6px;background:linear-gradient(90deg,#ffb74d,#ff9800);border-bottom:1px solid #e65100;">
                <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;">
                  <tr>
                    <td align="left" style="font-family:Georgia,'Times New Roman',serif;font-size:9px;font-weight:700;font-style:italic;color:#111;">Live Odds</td>
                    <td align="right"><span class="ec-rr-feed-tag" style="display:inline-block;background:#111;color:#FF9800;font-family:Arial,sans-serif;font-size:6px;font-weight:700;padding:2px 5px;border-radius:999px;letter-spacing:0.06em;text-transform:uppercase;">Live</span></td>
                  </tr>
                </table>
              </td>
            </tr>
            <tr>
              <td class="ec-rr-feed-card-body" style="padding:6px;">
                <a href="{{ url('/odds') }}" style="display:block;text-decoration:none;margin-bottom:4px;">
                  <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" class="ec-rr-icon-pill" style="border-collapse:collapse;background:#f5f5f5;border:1px solid #ddd;border-radius:999px;">
                    <tr>
                      <td style="padding:5px 6px;">
                        <span class="ec-rr-dot" style="display:inline-block;width:5px;height:5px;border-radius:50%;background:#4caf50;margin-right:4px;vertical-align:middle;"></span>
                        <span style="font-family:Arial,sans-serif;font-size:7px;font-weight:600;color:#333;vertical-align:middle;">Lakers -5.5</span>
                      </td>
                    </tr>
                  </table>
                </a>
                <a href="{{ url('/odds') }}" style="display:block;text-decoration:none;">
                  <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" class="ec-rr-icon-pill" style="border-collapse:collapse;background:#f5f5f5;border:1px solid #ddd;border-radius:999px;">
                    <tr>
                      <td style="padding:5px 6px;">
                        <span class="ec-rr-dot" style="display:inline-block;width:5px;height:5px;border-radius:50%;background:#4caf50;margin-right:4px;vertical-align:middle;"></span>
                        <span style="font-family:Arial,sans-serif;font-size:7px;font-weight:600;color:#333;vertical-align:middle;">Cowboys +3</span>
                      </td>
                    </tr>
                  </table>
                </a>
              </td>
            </tr>
          </table>
        </td>
      </tr>

      {{-- Live Picks --}}
      <tr>
        <td style="padding-bottom:6px;">
          <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" class="ec-rr-feed-card ec-rr-feed-card--neutral" style="border-collapse:collapse;background:#fff;border-radius:6px;border:1px solid #d4d4d4;">
            <tr>
              <td class="ec-rr-feed-card-head" style="padding:5px 6px;border-bottom:1px solid #eee;">
                <span class="ec-rr-feed-label" style="font-family:Georgia,'Times New Roman',serif;font-size:9px;font-weight:700;font-style:italic;color:#FF9800;">Live Picks</span>
              </td>
            </tr>
            <tr>
              <td class="ec-rr-feed-card-body" style="padding:6px;">
                <a href="{{ url('/picks') }}" style="display:block;text-decoration:none;">
                  <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;background:#f8f8f8;border:1px solid #e5e5e5;border-radius:6px;">
                    <tr>
                      <td align="center" style="padding:6px 4px;">
                        <img src="{{ asset('img/newsletter-img.png') }}" alt="Expert" width="28" height="28" style="display:block;margin:0 auto 4px;border-radius:50%;border:2px solid #FF9800;object-fit:cover;width:28px;height:28px;">
                        <span class="ec-rr-dot" style="display:inline-block;width:5px;height:5px;border-radius:50%;background:#4caf50;margin-right:3px;vertical-align:middle;"></span>
                        <span style="font-family:Arial,sans-serif;font-size:7px;font-weight:700;color:#333;vertical-align:middle;">Marquee Lock</span>
                      </td>
                    </tr>
                  </table>
                </a>
              </td>
            </tr>
          </table>
        </td>
      </tr>

      {{-- Live Chat --}}
      <tr>
        <td>
          <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" class="ec-rr-feed-card ec-rr-feed-card--neutral" style="border-collapse:collapse;background:#fff;border-radius:6px;border:1px solid #d4d4d4;overflow:hidden;">
            <tr>
              <td class="ec-rr-feed-card-head" style="padding:5px 6px;border-bottom:1px solid #eee;">
                <span class="ec-rr-feed-label" style="font-family:Georgia,'Times New Roman',serif;font-size:9px;font-weight:700;font-style:italic;color:#FF9800;">Live Chat</span>
              </td>
            </tr>
            <tr>
              <td class="ec-rr-feed-card-body" style="padding:0;">
                <div style="background:#e8f4fc;padding:5px 6px;border-bottom:1px solid #d0e8f8;">
                  <span style="display:inline-block;width:8px;height:8px;background:#1976d2;border-radius:2px;vertical-align:middle;margin-right:4px;"></span>
                  <span style="font-family:Arial,sans-serif;font-size:7px;font-weight:700;color:#1565c0;vertical-align:middle;">VIP Chat</span>
                </div>
                <div style="background:#1a1f35;padding:8px 6px;text-align:center;">
                  <p style="font-family:Arial,sans-serif;font-size:7px;color:#aaa;margin:0 0 6px;line-height:1.3;">VIP room active</p>
                  <a href="{{ url('/live-chat') }}" style="display:inline-block;background:#1976d2;color:#fff !important;font-family:Arial,sans-serif;font-size:7px;font-weight:700;text-decoration:none;padding:5px 10px;border-radius:4px;">Join Chat</a>
                </div>
              </td>
            </tr>
          </table>
        </td>
      </tr>
    </table>
  </div>
</td>
