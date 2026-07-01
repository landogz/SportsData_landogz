@php $rr = config('email_romper_room'); @endphp
<td width="20%" style="width:20%;vertical-align:top;padding:4px;box-sizing:border-box;">
  <div class="ec-rr-sidebar">
  <p class="ec-rr-nav-label ec-rr-sidebar-label" style="font-family:'Oswald',Arial,sans-serif;font-size:10px;font-weight:700;color:#FF9800;letter-spacing:0.1em;text-transform:uppercase;margin:0 0 8px;">Navigation</p>
  <a href="{{ url('/lobby') }}" class="ec-rr-nav-btn ec-rr-tile-orange" style="display:block;background:#FF9800;border:1px solid #e68900;color:#111;font-family:Arial,sans-serif;font-size:10px;font-weight:700;text-decoration:none;text-align:center;padding:8px 6px;border-radius:4px;margin-bottom:6px;">Live Logs</a>
  <a href="{{ url('/odds') }}" class="ec-rr-nav-btn ec-rr-tile-white" style="display:block;background:#f5f5f5;border:1px solid #ccc;color:#111;font-family:Arial,sans-serif;font-size:10px;font-weight:600;text-decoration:none;text-align:center;padding:8px 6px;border-radius:4px;margin-bottom:6px;">Live Odds</a>
  <a href="{{ url('/picks') }}" class="ec-rr-nav-btn ec-rr-tile-white" style="display:block;background:#f5f5f5;border:1px solid #ccc;color:#111;font-family:Arial,sans-serif;font-size:10px;font-weight:600;text-decoration:none;text-align:center;padding:8px 6px;border-radius:4px;margin-bottom:6px;">Live Picks</a>
  <a href="{{ url('/live-chat') }}" class="ec-rr-nav-btn ec-rr-tile-white" style="display:block;background:#f5f5f5;border:1px solid #ccc;color:#111;font-family:Arial,sans-serif;font-size:10px;font-weight:600;text-decoration:none;text-align:center;padding:8px 6px;border-radius:4px;margin-bottom:0;">Live Chat</a>
  </div>
</td>
