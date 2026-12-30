{{-- $stats: list of [label, value, ?color, ?note, ?bg]. --}}
@php
  $perRow = max(1, $perRow ?? count($stats));
  $cellWidth = floor(100 / $perRow).'%';
@endphp
<table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="width:100%;border-collapse:separate;border-spacing:4px;table-layout:fixed;">
  @foreach(array_chunk($stats, $perRow) as $row)
    <tr>
      @foreach($row as $stat)
        @php $bg = $stat[4] ?? ($cellBg ?? '#eef1f7'); @endphp
        <td width="{{ $cellWidth }}" align="center" valign="middle" bgcolor="{{ $bg }}" style="width:{{ $cellWidth }};background-color:{{ $bg }};border-radius:6px;padding:8px 3px;text-align:center;font-family:Arial,Helvetica,sans-serif;word-break:break-word;">
          <div style="font-size:11px;font-weight:700;line-height:14px;text-transform:uppercase;color:{{ $labelColor ?? '#4b5568' }};">{{ $stat[0] }}</div>
          <div style="font-size:{{ $valueSize ?? '18px' }};font-weight:700;line-height:1.35;color:{{ $stat[2] ?? ($valueColor ?? '#0e1528') }};">{{ $stat[1] }}</div>
          @if(! empty($stat[3]))
            <div style="font-size:12px;line-height:16px;color:{{ $labelColor ?? '#4b5568' }};">{{ $stat[3] }}</div>
          @endif
        </td>
      @endforeach
    </tr>
  @endforeach
</table>
