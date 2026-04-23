@php
  $sectionIndex = (int) ($sectionIndex ?? -1);
  $sec = $sec ?? [];
  $phoneGreeting = (string) ($sec['phone_greeting'] ?? $sec['headline'] ?? '');
  $phoneBody = (string) ($sec['phone_body'] ?? $sec['body'] ?? '');
  $backgroundStyle = "url('{$imgUrl}') center top / 300px auto no-repeat";
  $backgroundHeight = '300px';
  $backgroundPadding = '44px 45px 0 0';
  $linkOffsetStyle = '';
  $section2Format = (string) ($sec['format'] ?? 'NBA4core');
  $section2Label = match ($section2Format) {
      'CFB4core' => 'CFB 4 CORE',
      'NFL4core' => 'NFL 4 CORE',
      'CBB4core' => 'CBB 4 CORE',
      default => 'NBA 4 CORE',
  };
  $s2DurKey = (string) ($sec['duration_pill'] ?? '2mins');
  $s2DurDisplay = match ($s2DurKey) {
      '5mins' => '5 Minutes',
      'off' => '',
      default => '2 Minutes',
  };
  $s2ShowCoreOnPhone = (($sec['show_core_pill'] ?? '1') === '1' || ($sec['show_core_pill'] ?? '') === true);
  $s2ShowStats = (($sec['show_phone_stats'] ?? '1') === '1');
  $s2StatYday = (string) ($sec['phone_stat_yday'] ?? 'Y');
  $s2StatYtd = (string) ($sec['phone_stat_ytd'] ?? 'Y');
  $ytdYear = (string) date('Y');
  $manualYdayLeft = (string) ($sec['manual_yday_left'] ?? '0');
  $manualYdayRight = (string) ($sec['manual_yday_right'] ?? '0');
  $manualYtdLeft = (string) ($sec['manual_ytd_left'] ?? '0');
  $manualYtdRight = (string) ($sec['manual_ytd_right'] ?? '0');
  $s2PhoneBand = match ($section2Format) {
      'CFB4core' => 'Teams Ranked 1-4',
      'NFL4core' => 'NFC East',
      'CBB4core' => 'Top Seeds',
      default => 'Atlantic',
  };
  $s2Row1Team = match ($section2Format) {
      'CFB4core' => 'TEX',
      'NFL4core' => 'DAL',
      'CBB4core' => 'DUK',
      default => 'BOS',
  };
  $s2Row1Foe = match ($section2Format) {
      'CFB4core' => 'SFL',
      'NFL4core' => 'MIA',
      'CBB4core' => 'UNC',
      default => 'ORL',
  };
  $s2Row2Team = match ($section2Format) {
      'CFB4core' => 'PSU',
      'NFL4core' => 'NYG',
      'CBB4core' => 'UK',
      default => 'BRK',
  };
  $s2Row2Foe = match ($section2Format) {
      'CFB4core' => 'PEN',
      'NFL4core' => 'CAR',
      'CBB4core' => 'UCLA',
      default => 'BOS',
  };
  $s2PhoneBand = (string) ($sec['s2_phone_band'] ?? $s2PhoneBand);
  $s2Row1Team = (string) ($sec['s2_phone_row1_team'] ?? $s2Row1Team);
  $s2Row1Foe = (string) ($sec['s2_phone_row1_foe'] ?? $s2Row1Foe);
  $s2Row2Team = (string) ($sec['s2_phone_row2_team'] ?? $s2Row2Team);
  $s2Row2Foe = (string) ($sec['s2_phone_row2_foe'] ?? $s2Row2Foe);
  $s2BandBg = match ($section2Format) {
      'NFL4core' => '#0b0f18',
      default => '#f59e0b',
  };
  $s2BandColor = '#ffffff';
  $s2Row3Team = match ($section2Format) {
      'NFL4core' => 'PHI',
      'CFB4core' => 'GEO',
      'CBB4core' => 'KU',
      default => 'NYK',
  };
  $s2Row3Foe = match ($section2Format) {
      'NFL4core' => 'GB',
      'CFB4core' => 'GTE',
      'CBB4core' => 'BAY',
      default => 'TOR',
  };
  $s2Row4Team = match ($section2Format) {
      'NFL4core' => 'WAS',
      'CFB4core' => 'MIA',
      'CBB4core' => 'UCONN',
      default => 'CHI',
  };
  $s2Row4Foe = match ($section2Format) {
      'NFL4core' => 'NYG',
      'CFB4core' => 'NDU',
      'CBB4core' => 'HOU',
      default => 'MIL',
  };
  $s2PhoneR1Line = (string) ($sec['s2_phone_r1_line'] ?? '-');
  $s2PhoneR1Play = (string) ($sec['s2_phone_r1_play'] ?? 'BRK');
  $s2PhoneR1St = (string) ($sec['s2_phone_r1_st'] ?? '🗑');
  $s2PhoneR1Home = (string) ($sec['s2_phone_r1_home'] ?? $manualYdayLeft);
  $s2PhoneR1Favs = (string) ($sec['s2_phone_r1_favs'] ?? $manualYdayLeft);
  $s2PhoneR1Away = (string) ($sec['s2_phone_r1_away'] ?? $manualYdayRight);
  $s2PhoneR1Dogs = (string) ($sec['s2_phone_r1_dogs'] ?? $manualYdayRight);
  $s2PhoneR2Line = (string) ($sec['s2_phone_r2_line'] ?? '-');
  $s2PhoneR2Play = (string) ($sec['s2_phone_r2_play'] ?? 'BOS');
  $s2PhoneR2St = (string) ($sec['s2_phone_r2_st'] ?? '💰');
  $s2PhoneR2Home = (string) ($sec['s2_phone_r2_home'] ?? $manualYtdLeft);
  $s2PhoneR2Favs = (string) ($sec['s2_phone_r2_favs'] ?? $manualYtdLeft);
  $s2PhoneR2Away = (string) ($sec['s2_phone_r2_away'] ?? $manualYtdRight);
  $s2PhoneR2Dogs = (string) ($sec['s2_phone_r2_dogs'] ?? $manualYtdRight);
  $s2PhoneRow3Team = (string) ($sec['s2_phone_row3_team'] ?? $s2Row3Team);
  $s2PhoneRow3Foe = (string) ($sec['s2_phone_row3_foe'] ?? $s2Row3Foe);
  $s2PhoneR3Line = (string) ($sec['s2_phone_r3_line'] ?? 'NP');
  $s2PhoneR3Home = (string) ($sec['s2_phone_r3_home'] ?? '-');
  $s2PhoneR3Favs = (string) ($sec['s2_phone_r3_favs'] ?? '-');
  $s2PhoneR3Away = (string) ($sec['s2_phone_r3_away'] ?? '-');
  $s2PhoneR3Dogs = (string) ($sec['s2_phone_r3_dogs'] ?? '-');
  $s2PhoneR3Play = (string) ($sec['s2_phone_r3_play'] ?? 'CHI');
  $s2PhoneR3St = (string) ($sec['s2_phone_r3_st'] ?? '🗑');
  $s2PhoneRow4Team = (string) ($sec['s2_phone_row4_team'] ?? $s2Row4Team);
  $s2PhoneRow4Foe = (string) ($sec['s2_phone_row4_foe'] ?? $s2Row4Foe);
  $s2PhoneR4Line = (string) ($sec['s2_phone_r4_line'] ?? '+13');
  $s2PhoneR4Home = (string) ($sec['s2_phone_r4_home'] ?? '-');
  $s2PhoneR4Favs = (string) ($sec['s2_phone_r4_favs'] ?? '-');
  $s2PhoneR4Away = (string) ($sec['s2_phone_r4_away'] ?? '-');
  $s2PhoneR4Dogs = (string) ($sec['s2_phone_r4_dogs'] ?? '-');
  $s2PhoneR4Play = (string) ($sec['s2_phone_r4_play'] ?? 'NYK');
  $s2PhoneR4St = (string) ($sec['s2_phone_r4_st'] ?? '🗑');
  $phoneTeamImgHtml = function (string $abbr, string $logoKey) use ($sec): string {
      $logo = trim((string) ($sec[$logoKey] ?? ''));
      if ($logo !== '') {
          $src = $logo;
          if (! preg_match('#^https?://#i', $src)) {
              $src = asset(ltrim($src, '/'));
          }

          return '<img src="'.e($src).'" alt="" width="28" height="14" style="max-height:14px;max-width:40px;object-fit:contain;vertical-align:middle;display:inline-block;" />';
      }

      return e($abbr);
  };
  $phoneStHtml = function (string $raw): string {
      $v = trim($raw);
      $map = ['🗑' => 'trash.png', '🗑️' => 'trash.png', '💰' => 'money.png'];
      if (isset($map[$v])) {
          $v = $map[$v];
      }
      if (preg_match('/^[a-z0-9_.-]+\.png$/i', $v)) {
          $src = asset('img/adds/'.$v);

          return '<img src="'.e($src).'" alt="" width="14" height="14" style="max-height:14px;max-width:14px;object-fit:contain;vertical-align:middle;display:inline-block;" />';
      }

      return e($v);
  };
  $phoneRowImg = function (string $abbr, string $logoVal): string {
      $logo = trim($logoVal);
      if ($logo !== '') {
          $src = $logo;
          if (! preg_match('#^https?://#i', $src)) {
              $src = asset(ltrim($src, '/'));
          }

          return '<img src="'.e($src).'" alt="" width="28" height="14" style="max-height:14px;max-width:40px;object-fit:contain;vertical-align:middle;display:inline-block;" />';
      }

      return e($abbr);
  };
  $s2PhoneExtraList = $sec['s2_phone_extra'] ?? [];
  if (! is_array($s2PhoneExtraList)) {
      $s2PhoneExtraList = [];
  }
@endphp
@if($sectionIndex === 0)
<table role="presentation" cellpadding="0" cellspacing="0" width="350" style="max-width:100%;margin-top: -224px !important;" >
  <tbody>
  <tr>
    <td align="center" valign="bottom" style="padding-top:8px;">
      <table role="presentation" cellpadding="0" cellspacing="0"  style="margin-top: -224px !important;">
        <tbody>
        <tr>
          <td aria-hidden="true"><img src="{{ $gSpacer }}" width="1" height="24" alt="" style="display:block;border:0;"></td>
        </tr>
        <tr>
          <td align="center" valign="bottom">
            <table role="presentation" cellpadding="0" cellspacing="0" border="0">
              <tbody>
              <tr>
                <td align="center" valign="top">
                    <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="300" align="center" style="margin:0 auto;">
                      <tbody>
                      <tr>
                        <td width="300" height="250" align="right" valign="top" background="{{ $imgUrl }}" style="background:{{ $backgroundStyle }};width:300px;height:{{ $backgroundHeight }};padding:{{ $backgroundPadding }};">
                          <a href="{{ $ctaUrl }}" target="_blank" rel="noopener noreferrer" style="text-decoration:none;display:block;{{ $linkOffsetStyle }}">
                              <div class="ec-gsec-phone-canvas" style="display:block;width:132px;min-height:156px;padding:5px 5px 6px;background:rgba(255,255,255,0.97);border:1px solid rgba(229,231,235,0.95);border-radius:10px;text-align:left;box-sizing:border-box;box-shadow:0 1px 3px rgba(15,23,42,0.18);">
                                <div class="whats-buzzing" style="background:linear-gradient(90deg,#ffb74d 0%,#ff9800 45%,#e65100 100%);border-radius:7px;padding:3px 4px;display:flex;align-items:center;justify-content:space-between;border:1px solid #e65100;">
                                  <span class="buzzing-label" style="font-family:'Oswald',Arial,sans-serif;font-size:8px;font-weight:700;color:#111;letter-spacing:0.01em;line-height:1;">Whats Buzzing</span>
                                  <span class="buzzing-bee" style="width:12px;height:12px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:#ffffff;border:1px solid #ff9800;line-height:0;">
                                    <img src="https://sportsdata.com/img/bee.png" alt="" width="7" height="7" style="display:block;width:7px;height:7px;border:0;outline:none;text-decoration:none;">
                                  </span>
                                </div>
                                <div class="ec-gsec-phone-greeting" style="margin-top:3px;font-family:Google Sans,Roboto,Helvetica Neue,Helvetica,Arial,sans-serif;font-size:8px;line-height:10px;color:#111827;font-weight:700;max-height:22px;overflow:hidden;word-break:break-word;">{{ $phoneGreeting }}</div>
                                <div class="ec-gsec-phone-body" style="margin-top:3px;padding:3px 4px;border:1px solid #ff9800;border-radius:6px;font-family:Google Sans Text,Google Sans,Roboto,Helvetica Neue,Helvetica,Arial,sans-serif;font-size:7px;line-height:9px;color:#4b5563;min-height:118px;max-height:162px;overflow:hidden;word-break:break-word;">{{ $phoneBody }}</div>
                              </div>
                          </a>
                        </td>
                      </tr>
                      </tbody>
                    </table>
                </td>
              </tr>
              </tbody>
            </table>
          </td>
        </tr>
        </tbody>
      </table>
    </td>
  </tr>
  </tbody>
</table>
@elseif($sectionIndex === 1)
{{-- Two columns (Y'Day / YTD stats | board) — no phone mockup background; matches /nba4core /nfl4core style --}}
<table role="presentation" cellpadding="0" cellspacing="0" width="350" style="max-width:100%;margin:0 auto;">
  <tbody>
  <tr>
    <td align="center" valign="top" style="padding:12px 8px 16px;text-align:center;">
      <a href="{{ $ctaUrl }}" target="_blank" rel="noopener noreferrer" style="text-decoration:none;display:inline-block;">
                              <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="284" align="center" style="margin:0 auto;border-collapse:separate;">
                                <tbody>
                                <tr>
                                  <td valign="top" align="center" style="padding:0;">
                              <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="114" class="ec-gsec-manual-stats" align="center" style="border-collapse:separate;margin:0 auto;background:#6d28d9;border-radius:6px;padding:10px 7px 12px;box-shadow:0 1px 3px rgba(15,23,42,0.25);">
                                <tbody>
                                <tr>
                                  <td colspan="2" align="center" style="font-family:'Oswald',Arial,sans-serif;font-size:12px;line-height:14px;color:#d1d5db;font-weight:700;padding-bottom:4px;">Y'Day</td>
                                </tr>
                                <tr>
                                  <td class="ec-gsec-manual-yday-left" align="center" valign="middle" style="width:24px;height:24px;min-width:24px;padding:0;background:#ffffff;border:1px solid #d1d5db;border-radius:4px;font-family:'Oswald',Arial,sans-serif;font-size:10px;line-height:12px;color:#111827;font-weight:700;">{{ e($manualYdayLeft) }}</td>
                                  <td class="ec-gsec-manual-yday-right" align="center" valign="middle" style="width:24px;height:24px;min-width:24px;padding:0;background:#ffffff;border:1px solid #d1d5db;border-radius:4px;font-family:'Oswald',Arial,sans-serif;font-size:10px;line-height:12px;color:#111827;font-weight:700;">{{ e($manualYdayRight) }}</td>
                                </tr>
                                <tr>
                                  <td colspan="2" align="center" style="font-family:'Oswald',Arial,sans-serif;font-size:12px;line-height:14px;color:#d1d5db;font-weight:700;padding:8px 0 4px;">YTD • {{ $ytdYear }}</td>
                                </tr>
                                <tr>
                                  <td class="ec-gsec-manual-ytd-left" align="center" valign="middle" style="width:24px;height:24px;min-width:24px;padding:0;background:#ffffff;border:1px solid #d1d5db;border-radius:4px;font-family:'Oswald',Arial,sans-serif;font-size:10px;line-height:12px;color:#111827;font-weight:700;">{{ e($manualYtdLeft) }}</td>
                                  <td class="ec-gsec-manual-ytd-right" align="center" valign="middle" style="width:24px;height:24px;min-width:24px;padding:0;background:#ffffff;border:1px solid #d1d5db;border-radius:4px;font-family:'Oswald',Arial,sans-serif;font-size:10px;line-height:12px;color:#111827;font-weight:700;">{{ e($manualYtdRight) }}</td>
                                </tr>
                                </tbody>
                              </table>
                                  </td>
                                  <td valign="top" align="center" style="padding:0 0 0 4px;">
                              <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="166" class="ec-gsec-s2-phone-board" align="center" style="border-collapse:separate;margin:0 auto;background:#ffffff;border:1px solid #d1d5db;border-radius:4px;box-shadow:0 1px 3px rgba(15,23,42,0.20);">
                                <tbody>
                                <tr>
                                  <td class="ec-gsec-s2-phone-band ec-gsec-s2-phone-hdr" align="center" style="padding:2px 3px;background:{{ $s2BandBg }};border-radius:4px 0 0 0;font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:{{ $s2BandColor }};font-weight:700;letter-spacing:0.01em;border-right:1px solid #9ca3af;">{{ $s2PhoneBand }}</td>
                                  <td class="ec-gsec-s2-phone-hdr" align="center" style="padding:2px 2px;background:{{ $s2BandBg }};font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#ffffff;font-weight:700;border-right:1px solid #9ca3af;">Line</td>
                                  <td class="ec-gsec-s2-phone-hdr" align="center" style="padding:2px 2px;background:{{ $s2BandBg }};font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#ffffff;font-weight:700;border-right:1px solid #9ca3af;">Foe</td>
                                  <td class="ec-gsec-s2-phone-hdr" align="center" style="padding:2px 2px;background:{{ $s2BandBg }};font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#ffffff;font-weight:700;border-right:1px solid #9ca3af;">Home</td>
                                  <td class="ec-gsec-s2-phone-hdr" align="center" style="padding:2px 2px;background:{{ $s2BandBg }};font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#ffffff;font-weight:700;border-right:1px solid #9ca3af;">Favs</td>
                                  <td class="ec-gsec-s2-phone-hdr" align="center" style="padding:2px 2px;background:{{ $s2BandBg }};font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#ffffff;font-weight:700;border-right:1px solid #9ca3af;">Away</td>
                                  <td class="ec-gsec-s2-phone-hdr" align="center" style="padding:2px 2px;background:{{ $s2BandBg }};font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#ffffff;font-weight:700;border-right:1px solid #9ca3af;">Dogs</td>
                                  <td class="ec-gsec-s2-phone-hdr" align="center" style="padding:2px 2px;background:{{ $s2BandBg }};font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#ffffff;font-weight:700;border-right:1px solid #9ca3af;">Play</td>
                                  <td class="ec-gsec-s2-phone-hdr" align="center" style="padding:2px 2px;background:{{ $s2BandBg }};border-radius:0 4px 0 0;font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#ffffff;font-weight:700;">St</td>
                                </tr>
                                <tr>
                                  <td class="ec-gsec-s2-phone-r1-team" align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:#f3f4f6;font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{!! $phoneTeamImgHtml($s2Row1Team, 's2_phone_row1_team_logo') !!}</td>
                                  <td class="ec-gsec-s2-phone-r1-line" align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:#f3f4f6;font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{{ e($s2PhoneR1Line) }}</td>
                                  <td class="ec-gsec-s2-phone-r1-foe" align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:#f3f4f6;font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{!! $phoneTeamImgHtml($s2Row1Foe, 's2_phone_row1_foe_logo') !!}</td>
                                  <td class="ec-gsec-s2-phone-r1-home" align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:#f3f4f6;font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{{ e($s2PhoneR1Home) }}</td>
                                  <td class="ec-gsec-s2-phone-r1-favs" align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:#f3f4f6;font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{{ e($s2PhoneR1Favs) }}</td>
                                  <td class="ec-gsec-s2-phone-r1-away" align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:#f3f4f6;font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{{ e($s2PhoneR1Away) }}</td>
                                  <td class="ec-gsec-s2-phone-r1-dogs" align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:#f3f4f6;font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{{ e($s2PhoneR1Dogs) }}</td>
                                  <td class="ec-gsec-s2-phone-r1-play" align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:#f3f4f6;font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{!! $phoneTeamImgHtml($s2PhoneR1Play, 's2_phone_r1_play_logo') !!}</td>
                                  <td class="ec-gsec-s2-phone-r1-st" align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;background:#f3f4f6;font-family:'Oswald',Arial,sans-serif;font-size:8px;line-height:9px;color:#6b7280;font-weight:700;">{!! $phoneStHtml($s2PhoneR1St) !!}</td>
                                </tr>
                                <tr>
                                  <td class="ec-gsec-s2-phone-r2-team2" align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:#ffffff;font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{!! $phoneTeamImgHtml($s2Row2Team, 's2_phone_row2_team_logo') !!}</td>
                                  <td class="ec-gsec-s2-phone-r2-line" align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:#ffffff;font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{{ e($s2PhoneR2Line) }}</td>
                                  <td class="ec-gsec-s2-phone-r2-foe" align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:#ffffff;font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{!! $phoneTeamImgHtml($s2Row2Foe, 's2_phone_row2_foe_logo') !!}</td>
                                  <td class="ec-gsec-s2-phone-r2-home" align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:#ffffff;font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{{ e($s2PhoneR2Home) }}</td>
                                  <td class="ec-gsec-s2-phone-r2-favs" align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:#ffffff;font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{{ e($s2PhoneR2Favs) }}</td>
                                  <td class="ec-gsec-s2-phone-r2-away" align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:#ffffff;font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{{ e($s2PhoneR2Away) }}</td>
                                  <td class="ec-gsec-s2-phone-r2-dogs" align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:#ffffff;font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{{ e($s2PhoneR2Dogs) }}</td>
                                  <td class="ec-gsec-s2-phone-r2-play" align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:#ffffff;font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{!! $phoneTeamImgHtml($s2PhoneR2Play, 's2_phone_r2_play_logo') !!}</td>
                                  <td class="ec-gsec-s2-phone-r2-st" align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;background:#ffffff;font-family:'Oswald',Arial,sans-serif;font-size:8px;line-height:9px;color:#a16207;font-weight:700;">{!! $phoneStHtml($s2PhoneR2St) !!}</td>
                                </tr>
                                <tr>
                                  <td class="ec-gsec-s2-phone-r3-team" align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:#f3f4f6;font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{!! $phoneTeamImgHtml($s2PhoneRow3Team, 's2_phone_row3_team_logo') !!}</td>
                                  <td class="ec-gsec-s2-phone-r3-line" align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:#f3f4f6;font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{{ e($s2PhoneR3Line) }}</td>
                                  <td class="ec-gsec-s2-phone-r3-foe" align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:#f3f4f6;font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{!! $phoneTeamImgHtml($s2PhoneRow3Foe, 's2_phone_row3_foe_logo') !!}</td>
                                  <td class="ec-gsec-s2-phone-r3-home" align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:#f3f4f6;font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{{ e($s2PhoneR3Home) }}</td>
                                  <td class="ec-gsec-s2-phone-r3-favs" align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:#f3f4f6;font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{{ e($s2PhoneR3Favs) }}</td>
                                  <td class="ec-gsec-s2-phone-r3-away" align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:#f3f4f6;font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{{ e($s2PhoneR3Away) }}</td>
                                  <td class="ec-gsec-s2-phone-r3-dogs" align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:#f3f4f6;font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{{ e($s2PhoneR3Dogs) }}</td>
                                  <td class="ec-gsec-s2-phone-r3-play" align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:#f3f4f6;font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{!! $phoneTeamImgHtml($s2PhoneR3Play, 's2_phone_r3_play_logo') !!}</td>
                                  <td class="ec-gsec-s2-phone-r3-st" align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;background:#f3f4f6;font-family:'Oswald',Arial,sans-serif;font-size:8px;line-height:9px;color:#6b7280;font-weight:700;">{!! $phoneStHtml($s2PhoneR3St) !!}</td>
                                </tr>
                                <tr>
                                  <td class="ec-gsec-s2-phone-r4-team2" align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:#ffffff;font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{!! $phoneTeamImgHtml($s2PhoneRow4Team, 's2_phone_row4_team_logo') !!}</td>
                                  <td class="ec-gsec-s2-phone-r4-line" align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:#ffffff;font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{{ e($s2PhoneR4Line) }}</td>
                                  <td class="ec-gsec-s2-phone-r4-foe" align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:#ffffff;font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{!! $phoneTeamImgHtml($s2PhoneRow4Foe, 's2_phone_row4_foe_logo') !!}</td>
                                  <td class="ec-gsec-s2-phone-r4-home" align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:#ffffff;font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{{ e($s2PhoneR4Home) }}</td>
                                  <td class="ec-gsec-s2-phone-r4-favs" align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:#ffffff;font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{{ e($s2PhoneR4Favs) }}</td>
                                  <td class="ec-gsec-s2-phone-r4-away" align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:#ffffff;font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{{ e($s2PhoneR4Away) }}</td>
                                  <td class="ec-gsec-s2-phone-r4-dogs" align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:#ffffff;font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{{ e($s2PhoneR4Dogs) }}</td>
                                  <td class="ec-gsec-s2-phone-r4-play" align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:#ffffff;font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{!! $phoneTeamImgHtml($s2PhoneR4Play, 's2_phone_r4_play_logo') !!}</td>
                                  <td class="ec-gsec-s2-phone-r4-st" align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;background:#ffffff;font-family:'Oswald',Arial,sans-serif;font-size:8px;line-height:9px;color:#6b7280;font-weight:700;">{!! $phoneStHtml($s2PhoneR4St) !!}</td>
                                </tr>
                                @foreach($s2PhoneExtraList as $xi => $xr)
                                  @php
                                    $xr = (array) $xr;
                                    $xBg = ($xi % 2 === 0) ? '#f3f4f6' : '#ffffff';
                                  @endphp
                                <tr class="ec-gsec-s2-phone-extra">
                                  <td align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:{{ $xBg }};font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{!! $phoneRowImg($xr['team'] ?? '', $xr['team_logo'] ?? '') !!}</td>
                                  <td align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:{{ $xBg }};font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{{ e($xr['line'] ?? '') }}</td>
                                  <td align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:{{ $xBg }};font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{!! $phoneRowImg($xr['foe'] ?? '', $xr['foe_logo'] ?? '') !!}</td>
                                  <td align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:{{ $xBg }};font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{{ e($xr['home'] ?? '') }}</td>
                                  <td align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:{{ $xBg }};font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{{ e($xr['favs'] ?? '') }}</td>
                                  <td align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:{{ $xBg }};font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{{ e($xr['away'] ?? '') }}</td>
                                  <td align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:{{ $xBg }};font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{{ e($xr['dogs'] ?? '') }}</td>
                                  <td align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:{{ $xBg }};font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;">{!! $phoneRowImg($xr['play'] ?? '', $xr['play_logo'] ?? '') !!}</td>
                                  <td align="center" style="padding:2px 2px;border-top:1px solid #d1d5db;background:{{ $xBg }};font-family:'Oswald',Arial,sans-serif;font-size:8px;line-height:9px;color:#6b7280;font-weight:700;">{!! $phoneStHtml((string) ($xr['st'] ?? '')) !!}</td>
                                </tr>
                                @endforeach
                                </tbody>
                              </table>
                                  </td>
                                </tr>
                                </tbody>
                              </table>
      </a>
    </td>
  </tr>
  </tbody>
</table>
@elseif($sectionIndex === 2)
@php
  $s3Win = (string) ($sec['s3_win'] ?? '3');
  $s3Loss = (string) ($sec['s3_loss'] ?? '2');
@endphp
<table role="presentation" cellpadding="0" cellspacing="0" width="480" style="max-width:100%;margin:0 auto;">
  <tbody>
  <tr>
    <td align="center" valign="top" style="padding:12px 8px 16px;">
      <a href="{{ $ctaUrl }}" target="_blank" rel="noopener noreferrer" style="text-decoration:none;display:inline-block;">
        <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="440" align="center" style="border-collapse:separate;margin:0 auto;">
          <tbody>
          <tr>
            <td width="130" valign="middle" align="left" style="padding:0 6px 0 0;vertical-align:middle;">
              <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="124" style="border-collapse:separate;background:#102a63;border:4px solid #f97316;border-radius:4px;box-shadow:0 2px 6px rgba(0,0,0,0.25);">
                <tbody>
                <tr>
                  <td align="center" valign="middle" style="height:32px;padding:0;border-right:1px solid #f97316;font-family:'Oswald',Arial,sans-serif;font-size:13px;line-height:14px;color:#ffffff;font-weight:700;vertical-align:middle;">Wins</td>
                  <td align="center" valign="middle" style="height:32px;padding:0;font-family:'Oswald',Arial,sans-serif;font-size:13px;line-height:14px;color:#ffffff;font-weight:700;vertical-align:middle;">Loss</td>
                </tr>
                <tr>
                  <td align="center" valign="middle" style="height:44px;padding:0;border-right:1px solid #f97316;vertical-align:middle;">
                    <span class="ec-gsec-s3-win" style="display:inline-block;min-width:28px;padding:5px 8px;background:#ffffff;border-radius:3px;border:1px solid #d1d5db;font-family:'Oswald',Arial,sans-serif;font-size:18px;line-height:18px;color:#111827;font-weight:700;">{{ e($s3Win) }}</span>
                  </td>
                  <td align="center" valign="middle" style="height:44px;padding:0;vertical-align:middle;">
                    <span class="ec-gsec-s3-loss" style="display:inline-block;min-width:28px;padding:5px 8px;background:#ffffff;border-radius:3px;border:1px solid #d1d5db;font-family:'Oswald',Arial,sans-serif;font-size:18px;line-height:18px;color:#111827;font-weight:700;">{{ e($s3Loss) }}</span>
                  </td>
                </tr>
                </tbody>
              </table>
            </td>
            <td width="300" valign="top" align="center" style="padding:0 0 0 4px;">
              <div class="marquee-card" style="background:#2c1810 url('{{ asset('img/backgroundmarquee.jpeg') }}') center/cover no-repeat;border-radius:8px;overflow:hidden;box-shadow:0 3px 10px rgba(0,0,0,0.35);min-height:320px;">
                <div class="marquee-title-bar" style="padding:38px 10px 12px;text-align:center;">
                  <div class="marquee-title" style="font-family:'Oswald',Arial,sans-serif;font-size:14px;font-weight:600;color:#fff;letter-spacing:0.03em;white-space:nowrap;text-shadow:0 1px 2px rgba(0,0,0,0.95),0 0 1px rgba(0,0,0,0.9);">SportsData Marquee</div>
                  <table width="78%" align="center" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;margin:10px auto 0;">
                    <tbody>
                    <tr>
                      <td style="background-color:#ffffff;border-top:4px solid #141414;border-left:1px solid #2a2a2a;border-right:1px solid #2a2a2a;border-bottom:1px solid #9a9a9a;box-shadow:0 6px 12px rgba(0,0,0,0.5);">
                        <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;">
                          <tbody>
                          <tr><td style="height:6px;font-size:0;line-height:0;background:#ffffff;">&nbsp;</td></tr>
                          <tr><td style="height:1px;background:#000000;font-size:0;line-height:0;">&nbsp;</td></tr>
                          <tr><td style="height:2px;font-size:0;line-height:0;background:#ffffff;">&nbsp;</td></tr>
                          </tbody>
                        </table>
                      </td>
                    </tr>
                    </tbody>
                  </table>
                </div>
                <div class="marquee-img" style="width:100%;display:block;text-align:center;padding:26px 0 16px;">
                  <div style="display:inline-block;padding:41px 10px 0 10px;border-radius:6px 6px 4px 4px;">
                    <img src="{{ asset('img/headshots/MLC_sm.png') }}" alt="Capper" class="ec-marquee-photo" style="width:90px;height:90px;border-radius:4px;object-fit:cover;display:block;margin:0 auto;">
                    <table width="78%" align="center" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;margin:10px auto 0;">
                      <tbody>
                      <tr>
                        <td style="background-color:#ffffff;border-top:4px solid #141414;border-left:1px solid #2a2a2a;border-right:1px solid #2a2a2a;border-bottom:1px solid #9a9a9a;box-shadow:0 6px 12px rgba(0,0,0,0.5);">
                          <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;">
                            <tbody>
                            <tr><td style="height:4px;font-size:0;line-height:0;background:#ffffff;">&nbsp;</td></tr>
                            <tr><td style="height:1px;background:#000000;font-size:0;line-height:0;">&nbsp;</td></tr>
                            <tr><td style="height:0;font-size:0;line-height:0;background:#ffffff;">&nbsp;</td></tr>
                            </tbody>
                          </table>
                        </td>
                      </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
                <div class="marquee-stats" style="border:2px solid #ffffff;box-shadow:0 0 0 1px #000000, 0 0 0 2px #ffffff;background:#383838;padding:0;margin:20px 10px;">
                  <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;">
                    <tbody>
                    <tr>
                      <td width="25%" align="center" style="padding:8px 0;border-right:1px solid rgba(255,255,255,0.35);">
                        <span class="title" style="display:block;color:#aaa;font-size:7px;letter-spacing:0.06em;text-transform:uppercase;font-weight:700;">PAW</span>
                        <span class="number ec-marquee-par" style="display:block;color:#fff;font-family:'Oswald',Arial,sans-serif;font-size:13px;font-weight:600;">$25</span>
                      </td>
                      <td width="25%" align="center" style="padding:8px 0;border-right:1px solid rgba(255,255,255,0.35);">
                        <span class="title" style="display:block;color:#aaa;font-size:7px;letter-spacing:0.06em;text-transform:uppercase;font-weight:700;">Pre-Paid</span>
                        <span class="number ec-marquee-prepost" style="display:block;color:#fff;font-family:'Oswald',Arial,sans-serif;font-size:13px;font-weight:600;">$18</span>
                      </td>
                      <td width="25%" align="center" style="padding:8px 0;border-right:1px solid rgba(255,255,255,0.35);">
                        <img src="{{ asset('img/adds/trash.png') }}" width="34" height="34" alt="" class="ec-marquee-result-icon" style="display:block;margin:0 auto;border:0;outline:none;text-decoration:none;">
                      </td>
                      <td width="25%" align="center" style="padding:8px 0;">
                        <span class="title" style="display:block;color:#aaa;font-size:7px;letter-spacing:0.06em;text-transform:uppercase;font-weight:700;">Streak</span>
                        <span class="number ec-marquee-record" style="display:block;color:#fff;font-family:'Oswald',Arial,sans-serif;font-size:13px;font-weight:600;">7-3</span>
                      </td>
                    </tr>
                    </tbody>
                  </table>
                </div>
                <div class="marquee-name ec-marquee-name" style="background:rgba(0,0,0,0.5);padding:8px 10px 10px;text-align:center;color:#fff;font-family:'Oswald',Arial,sans-serif;font-size:13px;letter-spacing:0.06em;margin-top:8px;text-decoration-line:underline;text-decoration-color:#ffffff;text-decoration-thickness:2px;text-underline-offset:4px;">Marc Lawrence</div>
              </div>
            </td>
          </tr>
          </tbody>
        </table>
      </a>
    </td>
  </tr>
  </tbody>
</table>
@else
<table role="presentation" cellpadding="0" cellspacing="0" width="350" style="max-width:100%;margin:0;">
  <tbody>
  <tr>
    <td align="center" valign="top" style="padding:12px 8px;">
      <a href="{{ $ctaUrl }}" target="_blank" rel="noopener noreferrer" style="text-decoration:none;display:block;">
        <img class="ec-gsec-photo" src="{{ $imgUrl }}" width="300" alt="" style="display:block;border:0;max-width:100%;height:auto;margin:0 auto;">
      </a>
    </td>
  </tr>
  </tbody>
</table>
@endif
