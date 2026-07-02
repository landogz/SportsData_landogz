@php
  $rr = config('email_romper_room');
  $mm = $rr['magic_marquee'] ?? [];
@endphp
<td width="15%" style="width:15%;vertical-align:top;padding:4px;box-sizing:border-box;">
  @include('emails.romper-room.partials.column-top-accent')
  <div class="ec-rr-col4-updates" style="background:#383838;border-radius:6px;border-left:4px solid #FF9800;padding:8px 6px;box-sizing:border-box;">
    <div class="ec-rr-col-label" style="font-family:Georgia,'Times New Roman',serif;font-size:10px;font-weight:700;font-style:italic;color:#FF9800;margin:0 0 8px;line-height:1.2;">Updates</div>

    <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" class="ec-rr-update-stack" style="border-collapse:collapse;">
      {{-- Updates bell card --}}
      <tr>
        <td style="padding-bottom:6px;">
          <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" class="ec-rr-feed-card" style="border-collapse:collapse;background:#fff;border-radius:6px;border:1px solid #d4d4d4;">
            <tr>
              <td class="ec-rr-feed-card-body" style="padding:8px 6px;">
                <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;">
                  <tr>
                    <td align="left" valign="middle">
                      <span style="font-family:'Oswald',Arial,sans-serif;font-weight:600;font-size:9px;color:#111;letter-spacing:0.03em;">Updates</span>
                    </td>
                    <td align="right" valign="middle" width="24" style="width:24px;">
                      <span class="ec-rr-bell" style="display:inline-block;width:20px;height:20px;border-radius:50%;background:#fff3e0;border:1px solid #FF9800;font-size:10px;line-height:18px;text-align:center;">&#128276;</span>
                    </td>
                  </tr>
                </table>
              </td>
            </tr>
          </table>
        </td>
      </tr>

      {{-- Magic Marquee --}}
      <tr>
        <td style="padding-bottom:6px;">
          <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" class="ec-rr-feed-card ec-rr-feed-card--rundown" style="border-collapse:collapse;background:#1a1f35;border-radius:6px;border:1px solid #5c4d9e;overflow:hidden;">
            <tr>
              <td class="ec-rr-feed-card-head" style="padding:5px 6px;background:linear-gradient(90deg,#4527a0,#5e35b1);border-bottom:1px solid #311b92;">
                <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;">
                  <tr>
                    <td align="left">
                      <span class="ec-magic-marquee-label ec-rr-feed-label" style="font-family:Georgia,'Times New Roman',serif;font-size:8px;font-weight:700;font-style:italic;color:#fff;">{{ $mm['label'] ?? 'Magic Marquee' }}</span>
                    </td>
                    <td align="right" width="18" style="width:18px;">
                      <span class="ec-rr-feed-tag" style="display:inline-block;background:#111;color:#ce93d8;font-family:Arial,sans-serif;font-size:7px;font-weight:700;width:16px;height:16px;line-height:16px;text-align:center;border-radius:50%;">M</span>
                    </td>
                  </tr>
                </table>
              </td>
            </tr>
            <tr>
              <td class="ec-rr-feed-card-body" style="padding:6px;">
                <div class="ec-rr-upd-item" style="background:rgba(255,255,255,0.06);border-radius:4px;padding:6px 5px;border:1px solid rgba(255,255,255,0.1);">
                  <div class="ec-magic-marquee-time ec-rr-upd-title" style="font-family:'Oswald',Arial,sans-serif;font-size:8px;font-weight:600;color:#fff;line-height:1.25;margin:0 0 3px;">{{ $mm['time'] ?? 'Update aft 4:20pm' }}</div>
                  <div class="ec-rr-upd-sub" style="font-family:Arial,sans-serif;font-size:7px;color:#b0bec5;line-height:1.3;">{{ $mm['subtitle'] ?? 'Roster lock window' }}</div>
                </div>
              </td>
            </tr>
          </table>
        </td>
      </tr>

      {{-- Interactive Matchups --}}
      <tr>
        <td style="padding-bottom:6px;">
          <a href="{{ url('/matchup') }}" style="display:block;text-decoration:none;">
            <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" class="ec-rr-feed-card ec-rr-feed-card--neutral" style="border-collapse:collapse;background:#fff;border-radius:6px;border:1px solid #d4d4d4;">
              <tr>
                <td class="ec-rr-feed-card-head" style="padding:5px 6px;border-bottom:1px solid #eee;">
                  <span class="ec-rr-feed-label" style="font-family:Georgia,'Times New Roman',serif;font-size:8px;font-weight:700;font-style:italic;color:#FF9800;">Interactive Matchups</span>
                </td>
              </tr>
              <tr>
                <td class="ec-rr-feed-card-body" style="padding:6px;">
                  <div class="ec-rr-upd-item" style="background:#f8f8f8;border-radius:4px;padding:6px 5px;border:1px solid #ececec;">
                    <div class="ec-rr-upd-title" style="font-family:'Oswald',Arial,sans-serif;font-size:8px;font-weight:600;color:#111;line-height:1.25;margin:0 0 3px;">Today's Board</div>
                    <div class="ec-rr-upd-sub" style="font-family:Arial,sans-serif;font-size:7px;color:#777;line-height:1.3;">Tap to expand</div>
                  </div>
                </td>
              </tr>
            </table>
          </a>
        </td>
      </tr>

      {{-- Sd4D Analyzer / BlackBook --}}
      <tr>
        <td>
          <a href="{{ url('/lobby') }}" style="display:block;text-decoration:none;">
            <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" class="ec-rr-feed-card ec-rr-feed-card--neutral" style="border-collapse:collapse;background:#fff;border-radius:6px;border:1px solid #d4d4d4;">
              <tr>
                <td class="ec-rr-feed-card-head" style="padding:5px 6px;border-bottom:1px solid #eee;">
                  <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;">
                    <tr>
                      <td align="left">
                        <span class="ec-rr-feed-label" style="font-family:Georgia,'Times New Roman',serif;font-size:8px;font-weight:700;font-style:italic;color:#FF9800;">Sd4D Analyzer</span>
                      </td>
                      <td align="right">
                        <span class="ec-rr-feed-tag" style="display:inline-block;background:#111;color:#FF9800;font-family:Arial,sans-serif;font-size:6px;font-weight:700;padding:2px 5px;border-radius:999px;letter-spacing:0.04em;text-transform:uppercase;">BlackBook</span>
                      </td>
                    </tr>
                  </table>
                </td>
              </tr>
              <tr>
                <td class="ec-rr-feed-card-body" style="padding:6px;">
                  <div class="ec-rr-upd-item" style="background:#f8f8f8;border-radius:4px;padding:6px 5px;border:1px solid #ececec;">
                    <div class="ec-rr-upd-title" style="font-family:'Oswald',Arial,sans-serif;font-size:8px;font-weight:600;color:#111;line-height:1.25;margin:0 0 3px;">Club Access</div>
                    <div class="ec-rr-upd-sub" style="font-family:Arial,sans-serif;font-size:7px;color:#777;line-height:1.3;">Member only</div>
                  </div>
                </td>
              </tr>
            </table>
          </a>
        </td>
      </tr>
    </table>
  </div>
</td>
