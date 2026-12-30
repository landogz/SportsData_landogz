@php
  $cardKey = $cardKey ?? 'tile';
  $titleId = $titleId ?? null;
  $winId = $winId ?? 'ec-rr-' . $cardKey . '-win';
  $lossId = $lossId ?? 'ec-rr-' . $cardKey . '-loss';
  $profitId = $profitId ?? 'ec-rr-' . $cardKey . '-profit';
  $selectedSport = $selectedSport ?? '';
  // Opt-in readable sizing for full-width emails; defaults keep the compact Romper Room tile.
  $large = ! empty($large);
  $profitLabel = $profitLabel ?? "Y'Day Profit";
  $titleFont = $large ? "Arial,Helvetica,sans-serif;font-size:16px" : "'Times New Roman',Times,serif;font-size:8px";
  $labelFont = $large ? "Arial,Helvetica,sans-serif;font-size:12px" : "Verdana,Geneva,sans-serif;font-size:7px";
  $profitLabelFont = $large ? $labelFont : "Verdana,Geneva,sans-serif;font-size:6px";
  $valueFont = $large ? "Arial,Helvetica,sans-serif;font-weight:700;font-size:18px" : "Poppins,'Segoe UI',Arial,sans-serif;font-weight:700;font-size:11px";
  $profitFont = $large ? $valueFont : "'Times New Roman',Times,serif;font-weight:700;font-size:10px";
  $valuePad = $large ? '8px 3px' : '4px 1px';
  $colWidth = $large ? '27%' : '30%';
  $profitWidth = $large ? '46%' : '40%';
  $colAlign = $large ? 'bottom' : 'top';
  $labelGap = $large ? '4px' : '2px';
@endphp
<table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" class="ec-rr-score-card ec-rr-score-card--{{ $cardKey }}" style="border-collapse:collapse;background:#001E5F;border-radius:8px;border:2px solid #FF4500;box-shadow:0 0 2px rgba(0,0,0,0.35);">
  <tr>
    <td style="padding:{{ $large ? '12px 8px' : '6px 4px 4px' }};">
      <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;margin-bottom:{{ $large ? '10px' : '4px' }};">
        <tr>
          <td valign="middle" align="left" style="width:{{ $large ? '100%' : '55%' }};padding-right:2px;">
            @if($titleId)
              <div id="{{ $titleId }}" class="ec-rr-card-title" style="font-family:{!! $titleFont !!};font-weight:700;color:#fff;text-align:center;line-height:1.2;">{{ $title }}</div>
            @else
              <div class="ec-rr-card-title" style="font-family:{!! $titleFont !!};font-weight:700;color:#fff;text-align:center;line-height:1.2;">{{ $title }}</div>
            @endif
          </td>
          @unless($large)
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
          @endunless
        </tr>
      </table>

      <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;table-layout:{{ $large ? 'auto' : 'fixed' }};">
        <tr>
          <td width="{{ $colWidth }}" valign="{{ $colAlign }}" align="center" style="width:{{ $colWidth }};padding:0 2px 0 0;">
            <div style="font-family:{{ $labelFont }};font-weight:700;color:#fff;text-align:center;margin-bottom:{{ $labelGap }};line-height:1.1;">Wins</div>
            <div id="{{ $winId }}" class="ec-rr-card-win" style="background:#fff;border-radius:4px;border:2px solid #FF6600;font-family:{!! $valueFont !!};line-height:1.1;text-align:center;color:#000;padding:{{ $valuePad }};min-height:22px;">{{ $win }}</div>
          </td>
          <td width="{{ $colWidth }}" valign="{{ $colAlign }}" align="center" style="width:{{ $colWidth }};padding:0 2px;">
            <div style="font-family:{{ $labelFont }};font-weight:700;color:#fff;text-align:center;margin-bottom:{{ $labelGap }};line-height:1.1;">Loss</div>
            <div id="{{ $lossId }}" class="ec-rr-card-loss" style="background:#fff;border-radius:4px;border:2px solid #FF6600;font-family:{!! $valueFont !!};line-height:1.1;text-align:center;color:#000;padding:{{ $valuePad }};min-height:22px;">{{ $loss }}</div>
          </td>
          <td width="{{ $profitWidth }}" valign="{{ $colAlign }}" align="center" style="width:{{ $profitWidth }};padding:0 0 0 2px;">
            <div style="font-family:{{ $profitLabelFont }};font-weight:700;color:#fff;text-align:center;margin-bottom:{{ $labelGap }};line-height:1.1;">{!! $profitLabel !!}</div>
            <div id="{{ $profitId }}" class="ec-rr-card-profit" style="background:#fff;border-radius:4px;border:2px solid #FF6600;font-family:{!! $profitFont !!};line-height:1.1;text-align:center;color:#000;padding:{{ $valuePad }};min-height:22px;">{{ $profit }}</div>
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>
