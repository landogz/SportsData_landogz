@php $rr = config('email_romper_room'); $mm = $rr['magic_marquee'] ?? []; @endphp
<td width="20%" style="width:20%;vertical-align:top;padding:4px;box-sizing:border-box;">
  <div class="ec-rr-sidebar">
    <p class="ec-rr-sidebar-label" style="font-family:'Oswald',Arial,sans-serif;font-size:10px;font-weight:700;color:#FF9800;letter-spacing:0.1em;text-transform:uppercase;margin:0 0 8px;">Updates</p>

    <div style="background:#1a1a1a;border:1px solid #555;border-radius:6px;padding:8px;margin-bottom:8px;">
      <p class="ec-magic-marquee-label" style="font-family:'Oswald',Arial,sans-serif;font-size:10px;font-weight:700;color:#FF9800;margin:0 0 4px;">{{ $mm['label'] ?? 'Magic Marquee' }}</p>
      <p class="ec-magic-marquee-time" style="font-family:Arial,sans-serif;font-size:9px;color:#aaa;margin:0;">{{ $mm['time'] ?? 'Update Aft 4:20pm' }}</p>
    </div>

    <a href="{{ url('/matchup') }}" class="ec-rr-nav-btn ec-rr-tile-white" style="display:block;background:#f5f5f5;border:1px solid #ccc;color:#111;font-family:Arial,sans-serif;font-size:10px;font-weight:600;text-decoration:none;text-align:center;padding:8px 6px;border-radius:4px;margin-bottom:6px;">Interactive Matchups</a>

    <a href="{{ url('/lobby') }}" class="ec-rr-nav-btn ec-rr-tile-orange" style="display:block;background:#FF9800;border:1px solid #e68900;color:#111;font-family:Arial,sans-serif;font-size:10px;font-weight:700;text-decoration:none;text-align:center;padding:8px 6px;border-radius:4px;margin-bottom:0;">BlackBook Club</a>
  </div>
</td>
