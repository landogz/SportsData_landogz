{{-- Compact SDX featured match card (PB-SDX /fetch-data fills .ec-marquee-* fields) --}}
@php
  $sportKey = strtoupper($sport ?? 'NBA');
  $sportSlug = strtolower($sport ?? 'nba');
@endphp
<table class="ec-featured-match ec-featured-{{ $sportSlug }}" width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" data-sport="{{ $sportSlug }}" style="border-collapse:collapse;background:#1a1a1a;border-radius:8px;overflow:hidden;border:1px solid #444;">
  <tr>
    <td style="padding:8px;">
      <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;">
        <tr>
          <td width="56" valign="top" style="width:56px;padding-right:8px;">
            <img class="ec-marquee-photo" src="{{ asset('img/newsletter-img.png') }}" alt="Expert" width="48" height="48" style="display:block;width:48px;height:48px;border-radius:50%;border:2px solid #FF9800;object-fit:cover;">
          </td>
          <td valign="top">
            <div class="ec-marquee-name" style="font-family:'Oswald',Arial,sans-serif;font-size:12px;font-weight:700;color:#fff;line-height:1.2;">Expert Name</div>
            <div class="ec-marquee-record" style="font-family:Arial,sans-serif;font-size:10px;color:#FF9800;font-weight:700;margin-top:2px;">0-0</div>
            <div class="ec-marquee-par" style="font-family:Arial,sans-serif;font-size:9px;color:#aaa;margin-top:2px;">{{ $sportKey }} Pick</div>
            <div class="ec-marquee-prepost" style="font-family:Arial,sans-serif;font-size:9px;color:#ccc;margin-top:2px;">Pre/Post</div>
          </td>
          <td width="28" valign="top" align="right" style="width:28px;">
            <span class="ec-marquee-result-icon" style="font-size:18px;line-height:1;">⏳</span>
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>
