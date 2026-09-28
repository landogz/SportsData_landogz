@php
    $tile = $tile ?? [];
    $index = (int) ($index ?? 0);
    $isGuest = $isGuest ?? (! auth()->check());
    $loginUrl = $loginUrl ?? (route('login') . '?redirect=' . urlencode(request()->url()));

    $status = (string) ($tile['status'] ?? 'upcoming');
    $badge = strtoupper(trim((string) ($tile['badge'] ?? '')));
    $awayHt = (string) ($tile['away_ht'] ?? '');
    $homeHt = (string) ($tile['home_ht'] ?? '');
    $awayFn = (string) ($tile['away_score'] ?? '');
    $homeFn = (string) ($tile['home_score'] ?? '');
    $htHigh = max((int) $awayHt, (int) $homeHt);
    $fnHigh = max((int) $awayFn, (int) $homeFn);
    $showHt = $awayHt !== '' || $homeHt !== '';
    $showFn = $awayFn !== '' || $homeFn !== '' || in_array($status, ['live', 'final'], true);
    $dayLabel = trim(($tile['day'] ?? '').' '.($tile['date'] ?? ''));
    $kickoff = trim((string) ($tile['kickoff'] ?? ''));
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
@endphp
<article class="cfb-score-card has-stats is-{{ $status }}" data-cfb-score-slide="{{ $index }}">
    <header class="cfb-score-card__head">
        <div class="cfb-score-card__when">
            @if ($badge !== '')
                <span class="cfb-score-card__badge is-{{ strtolower($badge) }}">{{ $badge }}</span>
            @elseif ($kickoff !== '')
                <span class="cfb-score-card__time">{{ $kickoff }}</span>
            @endif
            @if ($dayLabel !== '')
                <span class="cfb-score-card__date">{{ $dayLabel }}</span>
            @endif
        </div>
        <div class="cfb-score-card__cols" aria-hidden="true">
            <span>HT</span>
            <span>FNL</span>
            <span>ATS</span>
        </div>
    </header>

    @foreach (['away', 'home'] as $side)
        @php
            $name = (string) ($tile[$side] ?? 'TBD');
            $abbr = (string) ($tile[$side.'_abbr'] ?? '');
            $logo = (string) ($tile[$side.'_logo'] ?? '');
            $rot = trim((string) ($tile[$side.'_rot'] ?? ''));
            $ht = $side === 'away' ? $awayHt : $homeHt;
            $fn = $side === 'away' ? $awayFn : $homeFn;
            $htWin = $showHt && $ht !== '' && (int) $ht === $htHigh && $htHigh > 0 && $awayHt !== $homeHt;
            $htTrail = $showHt && $ht !== '' && $awayHt !== '' && $homeHt !== '' && $awayHt !== $homeHt && ! $htWin;
            $fnWin = $showFn && $fn !== '' && (int) $fn === $fnHigh && $fnHigh > 0 && $awayFn !== $homeFn;
            $fnTrail = $showFn && $fn !== '' && $awayFn !== '' && $homeFn !== '' && $awayFn !== $homeFn && ! $fnWin;
            $htCell = $showHt ? ($ht !== '' ? $ht : '') : '';
            $fnCell = $showFn ? ($fn !== '' ? $fn : '') : '';
            $isSuWinner = $suSide === $side;
            $isAtsWinner = $atsSide === $side;
            $sideAbbr = $abbr !== '' ? $abbr : strtoupper(substr($name, 0, 3));
        @endphp
        <div class="cfb-score-card__row">
            <div class="cfb-score-card__team">
                <span class="cfb-score-card__rot">{{ $rot !== '' ? $rot : '' }}</span>
                <img
                    src="{{ $logo !== '' ? asset(ltrim($logo, '/')) : asset('img/noimage.png') }}"
                    alt="{{ $abbr !== '' ? $abbr : $name }}"
                    class="cfb-score-card__logo"
                    width="28"
                    height="28"
                    loading="lazy"
                    onerror="this.src='{{ asset('img/noimage.png') }}'"
                >
                <span class="cfb-score-card__name">{{ $name }}</span>
                @if ($isSuWinner)
                    <span
                        class="cfb-score-card__su-arrow {{ $ouArrowClass }}"
                        title="SU{{ $ouResult ? ' · '.strtoupper($ouResult) : '' }}"
                        aria-label="Straight-up winner{{ $ouResult ? ', '. $ouResult : '' }}"
                    ></span>
                @else
                    <span class="cfb-score-card__su-slot" aria-hidden="true"></span>
                @endif
            </div>
            <div class="cfb-score-card__stat {{ $htWin ? 'is-lead' : ($htTrail ? 'is-trail' : '') }}">{{ $htCell }}</div>
            <div class="cfb-score-card__stat {{ $fnWin ? 'is-lead' : ($fnTrail ? 'is-trail' : '') }}">{{ $fnCell }}</div>
            <div class="cfb-score-card__ats">
                @if ($isGuest)
                    <a href="{{ $loginUrl }}" class="cfb-score-card__lock" aria-label="Login to view ATS">🔒</a>
                @elseif ($isAtsWinner)
                    <img
                        src="{{ asset('img/adds/money_odds.png') }}"
                        alt="ATS winner"
                        class="cfb-score-card__money"
                        width="23"
                        height="23"
                        loading="lazy"
                    >
                @elseif ($atsSide === 'push' && $side === 'away')
                    <span class="cfb-score-card__abbr" title="ATS push">PUSH</span>
                @else
                    <span class="cfb-score-card__abbr">{{ $sideAbbr }}</span>
                    @if ($side === 'away' && $line !== '' && $atsSide === null)
                        <span class="cfb-score-card__line">{{ $line }}</span>
                    @elseif ($side === 'home' && $ouLabel !== '' && $ouResult === null && $atsSide === null)
                        <span class="cfb-score-card__ou" title="OU">{{ $ouLabel }}</span>
                    @endif
                @endif
            </div>
        </div>
    @endforeach
</article>
