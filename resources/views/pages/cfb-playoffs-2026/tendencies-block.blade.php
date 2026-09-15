{{--
  CFB Playoffs 2026 — G1/G2 tendency lines from team_situational_records.
  Expects: $situational (array), $tendIdPrefix (e.g. alabama, ohio-state)
  Three slots per group: lines 1+2, 3+4, 5+6 joined with <br> (same idea as /nfl4 edit-tendencies).
--}}
@php
    $prefix = $tendIdPrefix ?? 'cfb';
    $sit = is_array($situational ?? null) ? $situational : [];
@endphp
@foreach (['g1' => false, 'g2' => true] as $gKey => $hidden)
    <div id="{{ $prefix }}-tendencies-{{ $gKey }}-data"@if ($hidden) style="display: none;"@endif>
        @foreach ([1 => 2, 3 => 4, 5 => 6] as $lineA => $lineB)
            @php
                $a = trim((string) ($sit['tend_' . $gKey . '_line' . $lineA] ?? ''));
                $b = trim((string) ($sit['tend_' . $gKey . '_line' . $lineB] ?? ''));
                $parts = array_values(array_filter([$a, $b], fn ($p) => $p !== ''));
                $html = e(implode("\n", $parts));
                $html = str_replace("\n", '<br>', $html);
            @endphp
            <div class="tendecies-score-data-flex" style="justify-content: center;">
                <h6 style="min-height:20px;line-height:1.25;">{!! $html !!}</h6>
            </div>
        @endforeach
    </div>
@endforeach
