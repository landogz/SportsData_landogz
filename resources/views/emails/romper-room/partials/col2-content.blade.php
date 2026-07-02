@php $rr = config('email_romper_room'); @endphp
<td width="35%" style="width:35%;vertical-align:top;padding:4px;box-sizing:border-box;">
  @include('emails.romper-room.partials.column-top-accent')
  @include('emails.romper-room.partials.buzzing-recap')

  <div class="ec-rr-content-card" style="background:#f8f9fa;border-radius:6px;border:1px dashed #ccc;padding:10px;margin-bottom:8px;text-align:center;">
    <p style="font-family:'Oswald',Arial,sans-serif;font-size:10px;font-weight:700;color:#888;letter-spacing:0.06em;text-transform:uppercase;margin:0 0 4px;">Real-time Overview</p>
    <p style="font-family:Arial,sans-serif;font-size:9px;color:#999;margin:0;">Live scores &amp; odds feed — coming soon</p>
  </div>

  @include('emails.romper-room.partials.kpi-indicators', ['resultsCenter' => $resultsCenter ?? null])
</td>
