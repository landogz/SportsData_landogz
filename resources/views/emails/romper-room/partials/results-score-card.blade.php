@php
  $cardKey = $cardKey ?? 'tile';
  $titleId = $titleId ?? null;
  $winId = $winId ?? 'ec-rr-' . $cardKey . '-win';
  $lossId = $lossId ?? 'ec-rr-' . $cardKey . '-loss';
  $profitId = $profitId ?? 'ec-rr-' . $cardKey . '-profit';
  $selectedSport = $selectedSport ?? '';
@endphp
<table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" class="ec-rr-score-card ec-rr-score-card--{{ $cardKey }}" style="border-collapse:collapse;background:#001E5F;border-radius:8px;border:2px solid #FF4500;box-shadow:0 0 2px rgba(0,0,0,0.35);">
  <tr>
    <td style="padding:6px 4px 4px;">
      <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;margin-bottom:4px;">
        <tr>
          <td valign="middle" align="left" style="width:55%;padding-right:2px;">
            @if($titleId)
              <div id="{{ $titleId }}" class="ec-rr-card-title" style="font-family:'Times New Roman',Times,serif;font-size:8px;font-weight:700;color:#fff;text-align:center;line-height:1.2;">{{ $title }}</div>
            @else
              <div class="ec-rr-card-title" style="font-family:'Times New Roman',Times,serif;font-size:8px;font-weight:700;color:#fff;text-align:center;line-height:1.2;">{{ $title }}</div>
            @endif
          </td>
          <td valign="middle" align="right" style="width:45%;">
            @if(!empty($selectId) && !empty($selectOptions))
              <select id="{{ $selectId }}" name="{{ $selectName ?? $selectId }}" style="font-size:6px;font-weight:600;max-width:100%;padding:2px 4px;border:1px solid #e5e5e5;border-radius:999px;background:#1a1f35;color:#FF9800;cursor:pointer;line-height:1.2;">
                @foreach($selectOptions as $val => $label)
                  <option value="{{ $val }}" {{ (string)$selectedSport === (string)$val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
              </select>
            @elseif(!empty($showViewAll))
              <a href="{{ url('/alltime') }}" style="font-family:'Times New Roman',Times,serif;font-size:7px;font-weight:700;color:#fff !important;text-decoration:none;white-space:nowrap;">View All</a>
            @endif
          </td>
        </tr>
      </table>

      <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;table-layout:fixed;">
        <tr>
          <td width="30%" valign="top" align="center" style="width:30%;padding:0 2px 0 0;">
            <div style="font-family:Verdana,Geneva,sans-serif;font-size:7px;font-weight:700;color:#fff;text-align:center;margin-bottom:2px;line-height:1.1;">Wins</div>
            <div id="{{ $winId }}" class="ec-rr-card-win" style="background:#fff;border-radius:4px;border:2px solid #FF6600;font-family:Poppins,'Segoe UI',Arial,sans-serif;font-weight:700;font-size:11px;line-height:1.1;text-align:center;color:#000;padding:4px 1px;min-height:22px;">{{ $win }}</div>
          </td>
          <td width="30%" valign="top" align="center" style="width:30%;padding:0 2px;">
            <div style="font-family:Verdana,Geneva,sans-serif;font-size:7px;font-weight:700;color:#fff;text-align:center;margin-bottom:2px;line-height:1.1;">Loss</div>
            <div id="{{ $lossId }}" class="ec-rr-card-loss" style="background:#fff;border-radius:4px;border:2px solid #FF6600;font-family:Poppins,'Segoe UI',Arial,sans-serif;font-weight:700;font-size:11px;line-height:1.1;text-align:center;color:#000;padding:4px 1px;min-height:22px;">{{ $loss }}</div>
          </td>
          <td width="40%" valign="top" align="center" style="width:40%;padding:0 0 0 2px;">
            <div style="font-family:Verdana,Geneva,sans-serif;font-size:6px;font-weight:700;color:#fff;text-align:center;margin-bottom:2px;line-height:1.1;">Y'Day Profit</div>
            <div id="{{ $profitId }}" class="ec-rr-card-profit" style="background:#fff;border-radius:4px;border:2px solid #FF6600;font-family:'Times New Roman',Times,serif;font-weight:700;font-size:10px;line-height:1.1;text-align:center;color:#000;padding:4px 1px;min-height:22px;">{{ $profit }}</div>
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>
