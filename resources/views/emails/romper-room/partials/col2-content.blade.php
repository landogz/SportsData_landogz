@php $rr = config('email_romper_room'); @endphp
<td width="30%" style="width:30%;vertical-align:top;padding:4px;box-sizing:border-box;">
  <div class="ec-rr-content-card" style="background:#ffffff;border-radius:6px;border:1px solid #d4d4d4;padding:10px;margin-bottom:8px;">
    <p style="font-family:'Oswald',Arial,sans-serif;font-size:11px;font-weight:700;color:#FF9800;letter-spacing:0.08em;text-transform:uppercase;margin:0 0 6px;">RECAP</p>
    <p class="ec-buzz-greeting" style="font-family:Arial,sans-serif;font-size:11px;font-weight:600;color:#333;margin:0 0 4px;">{{ $rr['buzz_greeting_default'] ?? '🌅 Good Morning Everyone' }}</p>
    <div class="ec-buzz-body" style="font-family:Arial,sans-serif;font-size:10px;color:#555;line-height:1.45;margin:0;">Welcome to SportsData — your real-time sports intelligence hub.</div>
  </div>

  <div class="ec-rr-content-card" style="background:#ffffff;border-radius:6px;border:1px solid #d4d4d4;padding:10px;margin-bottom:8px;">
    <p style="font-family:'Oswald',Arial,sans-serif;font-size:11px;font-weight:700;color:#FF9800;letter-spacing:0.08em;text-transform:uppercase;margin:0 0 6px;">What's Buzzing</p>
    <p style="font-family:Arial,sans-serif;font-size:10px;color:#555;line-height:1.45;margin:0;">Today's top storylines, injury updates, and line movement — refreshed throughout the day.</p>
  </div>

  <div class="ec-rr-content-card" style="background:#f8f9fa;border-radius:6px;border:1px dashed #ccc;padding:10px;margin-bottom:8px;text-align:center;">
    <p style="font-family:'Oswald',Arial,sans-serif;font-size:10px;font-weight:700;color:#888;letter-spacing:0.06em;text-transform:uppercase;margin:0 0 4px;">Real-time Overview</p>
    <p style="font-family:Arial,sans-serif;font-size:9px;color:#999;margin:0;">Live scores &amp; odds feed — coming soon</p>
  </div>

  <div class="ec-sdxperts-section-wrap" style="margin-bottom:8px;">
    <p style="font-family:'Oswald',Arial,sans-serif;font-size:11px;font-weight:700;color:#FF9800;letter-spacing:0.08em;text-transform:uppercase;margin:0 0 6px;">SDXperts Report</p>
    @include('emails.romper-room.partials.sdx-featured-match', ['sport' => 'NBA'])
  </div>

  <div class="ec-sdxperts-section-wrap">
    <p style="font-family:'Oswald',Arial,sans-serif;font-size:11px;font-weight:700;color:#FF9800;letter-spacing:0.08em;text-transform:uppercase;margin:0 0 6px;">SDXperts Promo</p>
    @include('emails.romper-room.partials.sdx-featured-match', ['sport' => 'MLB'])
  </div>
</td>
