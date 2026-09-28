{{-- Homepage V2 LIVE bar score card (dark chrome) --}}
@php
    $tile = $tile ?? [];
    $index = (int) ($index ?? 0);
    $isGuest = $isGuest ?? (! auth()->check());
    $loginUrl = $loginUrl ?? (route('login') . '?redirect=' . urlencode(request()->url()));
    $detailUrl = $detailUrl ?? ($isGuest ? $loginUrl : null);

    $status = (string) ($tile['status'] ?? 'upcoming');
    $statusLabel = match ($status) {
        'live' => 'Live',
        'final' => 'Final',
        'gameday' => 'Today',
        default => 'Upcoming',
    };

    $awayHt = (string) ($tile['away_ht'] ?? '');
    $homeHt = (string) ($tile['home_ht'] ?? '');
    $awayFn = (string) ($tile['away_score'] ?? '');
    $homeFn = (string) ($tile['home_score'] ?? '');
    $htHigh = max((int) $awayHt, (int) $homeHt);
    $fnHigh = max((int) $awayFn, (int) $homeFn);
    $showHt = $awayHt !== '' || $homeHt !== '';
    $showFn = $awayFn !== '' || $homeFn !== '' || in_array($status, ['live', 'final'], true);
    $showScoreCols = $showHt || $showFn;

    $day = trim((string) ($tile['day'] ?? ''));
    $date = trim((string) ($tile['date'] ?? ''));
    $kickoff = trim((string) ($tile['kickoff'] ?? ''));
    $kickoff = preg_replace('/\bE[DS]T\b/i', 'ET', $kickoff) ?? $kickoff;
    $whenDate = '';
    $gameDate = trim((string) ($tile['game_date'] ?? ''));
    if ($gameDate !== '') {
        try {
            $whenDate = \Carbon\Carbon::parse($gameDate, 'America/New_York')->format('D, M j');
        } catch (\Throwable $e) {
            $whenDate = '';
        }
    }
    if ($whenDate === '') {
        $dayShort = $day !== '' ? \Illuminate\Support\Str::substr($day, 0, 3) : '';
        $whenDate = trim($dayShort.($date !== '' ? ', '.$date : ''));
    }
    $whenParts = array_values(array_filter([
        $whenDate !== '' ? $whenDate : null,
        $kickoff !== '' ? $kickoff : null,
    ]));
    $whenLine = implode(' · ', $whenParts);

    $line = trim((string) ($tile['line'] ?? ''));
    $ouLabel = trim((string) ($tile['ou_number'] ?? ''));
    if ($ouLabel === '') {
        $ouLabel = trim((string) ($tile['ou'] ?? ''));
    }
    $suSide = $tile['su_side'] ?? null;
    $atsSide = $tile['ats_side'] ?? null;
    $ouResult = $tile['ou_result'] ?? null;
    $ouArrowClass = match ($ouResult) {
        'over' => 'is-over',
        'under' => 'is-under',
        default => '',
    };

    $gridCols = $showScoreCols
        ? ('minmax(0, 1fr)'
            .($showHt ? ' 40px' : '')
            .($showFn ? ' 40px' : '')
            .' 72px')
        : 'minmax(0, 1fr)';
@endphp
<article
    class="hv2-sc is-{{ $status }}{{ $showScoreCols ? ' has-scores' : ' is-pregame' }}{{ $isGuest ? ' is-locked' : '' }}"
    data-cfb-score-slide="{{ $index }}"
    style="--hv2-sc-cols: {{ $gridCols }}"
    @if ($detailUrl) data-hv2-sc-href="{{ $detailUrl }}" tabindex="0" role="link" @endif
>
    <header class="hv2-sc__head">
        <p class="hv2-sc__when">{{ $whenLine !== '' ? $whenLine : 'TBD' }}</p>
        <span class="hv2-sc__status is-{{ $status }}">{{ $statusLabel }}</span>
    </header>

    @if ($showScoreCols)
        <div class="hv2-sc__cols" aria-hidden="true">
            <span class="hv2-sc__cols-spacer"></span>
            @if ($showHt)
                <span title="Halftime score">HT</span>
            @endif
            @if ($showFn)
                <span title="Final score">FNL</span>
            @endif
            <span title="Against the spread">Spread</span>
        </div>
    @endif

    @foreach (['away', 'home'] as $side)
        @php
            $name = (string) ($tile[$side] ?? 'TBD');
            $abbr = strtoupper(trim((string) ($tile[$side.'_abbr'] ?? '')));
            if ($abbr === '') {
                $abbr = strtoupper(\Illuminate\Support\Str::substr(preg_replace('/[^A-Za-z]/', '', $name) ?: 'TBD', 0, 4));
            }
            $logo = (string) ($tile[$side.'_logo'] ?? '');
            $ht = $side === 'away' ? $awayHt : $homeHt;
            $fn = $side === 'away' ? $awayFn : $homeFn;
            $htWin = $showHt && $ht !== '' && (int) $ht === $htHigh && $htHigh > 0 && $awayHt !== $homeHt;
            $htTrail = $showHt && $ht !== '' && $awayHt !== '' && $homeHt !== '' && $awayHt !== $homeHt && ! $htWin;
            $fnWin = $showFn && $fn !== '' && (int) $fn === $fnHigh && $fnHigh > 0 && $awayFn !== $homeFn;
            $fnTrail = $showFn && $fn !== '' && $awayFn !== '' && $homeFn !== '' && $awayFn !== $homeFn && ! $fnWin;
            $htCell = $showHt ? ($ht !== '' ? $ht : '–') : null;
            $fnCell = $showFn ? ($fn !== '' ? $fn : '–') : null;
            $isSuWinner = $suSide === $side;
            $isAtsWinner = $atsSide === $side;
        @endphp
        <div class="hv2-sc__row">
            <div class="hv2-sc__team">
                <img
                    src="{{ $logo !== '' ? asset(ltrim($logo, '/')) : asset('img/noimage.png') }}"
                    alt="{{ $abbr }}"
                    class="hv2-sc__logo"
                    width="32"
                    height="32"
                    loading="lazy"
                    onerror="this.src='{{ asset('img/noimage.png') }}'"
                >
                <div class="hv2-sc__identity">
                    <span class="hv2-sc__abbr" title="{{ $name }}">{{ $abbr }}</span>
                    <span class="hv2-sc__fullname">{{ $name }}</span>
                </div>
                @if ($isSuWinner)
                    <span
                        class="hv2-sc__su {{ $ouArrowClass }}"
                        title="SU{{ $ouResult ? ' · '.strtoupper($ouResult) : '' }}"
                        aria-label="Straight-up winner{{ $ouResult ? ', '.$ouResult : '' }}"
                    ></span>
                @endif
            </div>

            @if ($showHt)
                <div class="hv2-sc__stat {{ $htWin ? 'is-lead' : ($htTrail ? 'is-trail' : '') }}">{{ $htCell }}</div>
            @endif
            @if ($showFn)
                <div class="hv2-sc__stat {{ $fnWin ? 'is-lead' : ($fnTrail ? 'is-trail' : '') }}">{{ $fnCell }}</div>
            @endif

            @if ($showScoreCols)
                <div class="hv2-sc__spread">
                    @if ($isAtsWinner)
                        <img
                            src="{{ asset('img/adds/money_odds.png') }}"
                            alt="ATS winner"
                            class="hv2-sc__money"
                            width="22"
                            height="22"
                            loading="lazy"
                        >
                    @elseif ($atsSide === 'push' && $side === 'away')
                        <span class="hv2-sc__push">PUSH</span>
                    @elseif ($side === 'away' && $line !== '')
                        <span class="hv2-sc__line{{ $isGuest ? ' is-blurred' : '' }}">{{ $line }}</span>
                    @elseif ($side === 'home' && $ouLabel !== '')
                        <span class="hv2-sc__ou{{ $isGuest ? ' is-blurred' : '' }}" title="Over / Under">O/U {{ $ouLabel }}</span>
                    @else
                        <span class="hv2-sc__dash">–</span>
                    @endif
                </div>
            @endif
        </div>
    @endforeach

    <footer class="hv2-sc__foot">
        <div class="hv2-sc__markets" aria-label="Markets">
            @if ($line !== '')
                <span class="hv2-sc__pill{{ $isGuest ? ' is-locked-pill' : '' }}">
                    <span class="hv2-sc__pill-label">Spread</span>
                    <span class="hv2-sc__pill-val{{ $isGuest ? ' is-blurred' : '' }}">{{ $line }}</span>
                </span>
            @endif
            @if ($ouLabel !== '')
                <span class="hv2-sc__pill{{ $isGuest ? ' is-locked-pill' : '' }}">
                    <span class="hv2-sc__pill-label">Total</span>
                    <span class="hv2-sc__pill-val{{ $isGuest ? ' is-blurred' : '' }}">{{ $ouLabel }}</span>
                </span>
            @endif
            @if ($line === '' && $ouLabel === '')
                <span class="hv2-sc__markets-empty">Lines posting soon</span>
            @endif
        </div>
        @if ($isGuest)
            <a href="{{ $loginUrl }}" class="hv2-sc__unlock" data-hv2-sc-unlock>Unlock picks</a>
        @endif
    </footer>
</article>
