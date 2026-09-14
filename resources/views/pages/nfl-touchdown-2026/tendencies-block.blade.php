{{--
  NFL Touchdown 2026 — dynamic G1/G2/G3 tendency lines from team_situational_records.
  Expects: $situational (array), $tendIdPrefix (e.g. packers, bears)
--}}
@php
    $prefix = $tendIdPrefix ?? 'nfl';
    $sit = is_array($situational ?? null) ? $situational : [];
@endphp
@foreach (['g1' => false, 'g2' => true, 'g3' => true] as $gKey => $hidden)
    <div id="{{ $prefix }}-tendencies-{{ $gKey }}-data"@if ($hidden) style="display: none;"@endif>
        @foreach (range(1, 4) as $slot)
            @php $line = trim((string) ($sit['tend_' . $gKey . '_line' . $slot] ?? '')); @endphp
            <div class="tendecies-score-data-flex" style="justify-content: center;">
                <h6 style="height:20px;">{{ $line }}</h6>
            </div>
        @endforeach
    </div>
@endforeach
