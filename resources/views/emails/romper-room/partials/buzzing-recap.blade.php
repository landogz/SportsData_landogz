{{-- RECAP + What's Buzzing — same markup as SportsData (blackbook) column 1 / 2 buzz blocks --}}
@php
  $buzzSaved = app(\App\Services\RomperLobby\RomperBuzzContentService::class)->get();
  $buzzGreeting = $buzzSaved['greeting'] ?? config('email_romper_room.buzz_greeting_default', '🌅 Good Morning Everyone');
  $buzzBodyRaw = (string) ($buzzSaved['body'] ?? '');
  $buzzBodyHtml = '';
  if ($buzzBodyRaw !== '') {
      $parts = preg_split("/\n{2,}/", $buzzBodyRaw) ?: [];
      foreach ($parts as $part) {
          $buzzBodyHtml .= '<p style="margin:0 0 8px;">' . nl2br(e(trim($part))) . '</p>';
      }
  } else {
      $buzzBodyHtml = '<p style="margin:0 0 8px;">Welcome to SportsData — your real-time sports intelligence hub.</p>';
  }
@endphp
<div class="recap-card" style="border-radius:10px;overflow:hidden;text-align:center;min-height:90px;">
  <img src="{{ asset('img/recap header.jpeg') }}" alt="Recap" width="60%" style="display:block;width:60%;height:auto;border:0;outline:none;text-decoration:none;margin:0 auto;">
</div>
<div style="height:6px;"></div>

<div class="whats-buzzing" style="background:linear-gradient(90deg,#ffb74d 0%,#ff9800 45%,#e65100 100%);border-radius:6px;padding:7px 12px;border:5px solid #e65100;">
  <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;">
    <tr>
      <td align="left" valign="middle">
        <span class="buzzing-label" style="font-family:'Oswald',Arial,sans-serif;font-size:14px;font-weight:700;color:#111;letter-spacing:0.04em;">Whats Buzzing</span>
      </td>
      <td align="right" valign="middle" width="36" style="width:36px;">
        <span class="buzzing-bee" style="display:inline-block;width:28px;height:28px;border-radius:50%;background:#ffffff;border:4px solid #ff9800;box-shadow:0 0 0 2px #ffffff, 0 0 0 4px #e65100;line-height:0;text-align:center;padding:2px 0 0;">
          <img src="{{ asset('img/bee.png') }}" alt="" width="16" height="16" style="display:block;width:16px;height:16px;margin:0 auto;border:0;outline:none;text-decoration:none;">
        </span>
      </td>
    </tr>
  </table>
</div>
<div style="height:6px;"></div>
<div class="buzz-article" style="background:#fff;border-radius:6px;padding:10px;border:4px solid #E65100;margin-bottom:8px;">
  <div class="buzz-greeting ec-buzz-greeting" style="font-size:13px;color:#333;margin-bottom:6px;font-weight:600;">
    {{ $buzzGreeting }}
  </div>
  <div class="buzz-body ec-buzz-body" style="font-size:12.5px;color:#444;line-height:1.55;font-family:'Source Serif 4',Georgia,serif;">
    {!! $buzzBodyHtml !!}
  </div>
  <div class="cont-reading" style="text-align:right;margin-top:6px;">
    <a href="{{ url('/romper-lobby') }}" style="color:#E65100;font-size:9.5px;font-weight:600;text-decoration:none;font-family:'Oswald',Arial,sans-serif;letter-spacing:0.04em;">Cont Reading →</a>
  </div>
</div>
