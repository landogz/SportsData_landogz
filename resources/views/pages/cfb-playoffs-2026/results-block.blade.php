{{--
  CFB Playoffs 2026 — G1/G2 result icons from team_situational_records.
  Expects: $situational (array), $tendIdPrefix (e.g. alabama), $resultsTabsClass (e.g. cfb-alabama-g-tabs)
  Three slots (r1–r3) match paired lines 1+2 / 3+4 / 5+6.
--}}
@php
    $prefix = $tendIdPrefix ?? 'cfb';
    $tabsClass = $resultsTabsClass ?? ('cfb-' . $prefix . '-g-tabs');
    $sit = is_array($situational ?? null) ? $situational : [];
    $iconFor = static function (string $raw): string {
        $v = strtolower(trim($raw));
        return match ($v) {
            'win' => 'money.png',
            'loss' => 'trash.png',
            'push' => 'push.png',
            default => 'noimage.png',
        };
    };
@endphp
<div class="{{ $tabsClass }}">
    @foreach (['g1' => false, 'g2' => true] as $gKey => $hidden)
        <div id="{{ $prefix }}-{{ $gKey }}-column"@if ($hidden) class="is-hidden"@endif>
            @foreach (range(1, 3) as $slot)
                @php
                    $raw = (string) ($sit['tend_' . $gKey . '_r' . $slot] ?? '');
                    $img = $iconFor($raw);
                    $domId = $slot === 1
                        ? $prefix . '-' . $gKey . '-data'
                        : $prefix . '-' . $gKey . '-data-' . $slot;
                    $style = $hidden
                        ? 'justify-content: center; display: none;'
                        : 'justify-content: center;';
                    $alt = trim($raw) !== '' ? strtolower(trim($raw)) : 'result';
                @endphp
                <div id="{{ $domId }}" class="tendecies-score-data-flex" style="{{ $style }}">
                    <h6><img alt="{{ $alt }}" src="{{ asset('img/adds/' . $img) }}" class="nba-image1 image-right" style="width:20px"></h6>
                </div>
            @endforeach
        </div>
    @endforeach
</div>
