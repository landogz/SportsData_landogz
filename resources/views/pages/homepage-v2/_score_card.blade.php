{{-- Homepage V2 LIVE bar score card — full name, HT/FNL, footer markets --}}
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
    $isLive = $status === 'live';

    $awayHt = (string) ($tile['away_ht'] ?? '');
    $homeHt = (string) ($tile['home_ht'] ?? '');
    $awayFn = (string) ($tile['away_score'] ?? '');
    $homeFn = (string) ($tile['home_score'] ?? '');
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

    $gridCols = $showScoreCols
        ? ('minmax(0, 1fr)'
            .($showHt ? ' 36px' : '')
            .($showFn ? ' 44px' : ''))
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
                <span title="Halftime">HT</span>
            @endif
            @if ($showFn)
                <span title="Final">FNL</span>
            @endif
        </div>
    @endif

    <div class="hv2-sc__teams">
        @foreach (['away', 'home'] as $side)
            @php
                $name = (string) ($tile[$side] ?? 'TBD');
                $abbr = strtoupper(trim((string) ($tile[$side.'_abbr'] ?? '')));
                if ($abbr === '') {
                    $abbr = strtoupper(\Illuminate\Support\Str::substr(preg_replace('/[^A-Za-z]/', '', $name) ?: 'TBD', 0, 4));
                }
                // Match /cfbplayoffs2026 density: short school label when it fits,
                // otherwise the board abbr so names stay one clean line.
                $displayName = $name;
                if (mb_strlen($name) > 12 && $abbr !== '') {
                    $displayName = $abbr;
                }
                $logo = (string) ($tile[$side.'_logo'] ?? '');
                $ht = $side === 'away' ? $awayHt : $homeHt;
                $fn = $side === 'away' ? $awayFn : $homeFn;
                $fnWin = $showFn && $fn !== '' && (int) $fn === $fnHigh && $fnHigh > 0 && $awayFn !== $homeFn;
                $fnTrail = $showFn && $fn !== '' && $awayFn !== '' && $homeFn !== '' && $awayFn !== $homeFn && ! $fnWin;
                $isSuWinner = $suSide === $side;
                $rowWin = $fnWin || ($isSuWinner && $status === 'final');
                $htCell = $showHt ? ($ht !== '' ? $ht : '–') : null;
                $fnCell = $showFn ? ($fn !== '' ? $fn : '–') : null;
                $ouArrowClass = match ($tile['ou_result'] ?? null) {
                    'over' => 'is-over',
                    'under' => 'is-under',
                    default => '',
                };
            @endphp
            <div class="hv2-sc__row{{ $rowWin ? ' is-winner' : ($fnTrail ? ' is-loser' : '') }}">
                <div class="hv2-sc__team">
                    <span class="hv2-sc__live-slot" aria-hidden="true">
                        @if ($isLive)
                            <span class="hv2-sc__live-dot"></span>
                        @endif
                    </span>
                    <img
                        src="{{ $logo !== '' ? asset(ltrim($logo, '/')) : asset('img/noimage.png') }}"
                        alt="{{ $name }}"
                        class="hv2-sc__logo"
                        width="32"
                        height="32"
                        loading="lazy"
                        onerror="this.src='{{ asset('img/noimage.png') }}'"
                    >
                    <span class="hv2-sc__name" title="{{ $name }}">{{ $displayName }}</span>
                    @if ($isSuWinner)
                        <span
                            class="hv2-sc__su {{ $ouArrowClass }}"
                            title="SU{{ ($tile['ou_result'] ?? null) ? ' · '.strtoupper((string) $tile['ou_result']) : '' }}"
                            aria-label="Straight-up winner"
                        ></span>
                    @else
                        <span class="hv2-sc__su-slot" aria-hidden="true"></span>
                    @endif
                </div>

                @if ($showHt)
                    <div class="hv2-sc__stat hv2-sc__stat--ht">{{ $htCell }}</div>
                @endif
                @if ($showFn)
                    <div class="hv2-sc__stat hv2-sc__stat--fnl {{ $fnWin ? 'is-lead' : ($fnTrail ? 'is-trail' : '') }}">{{ $fnCell }}</div>
                @endif
            </div>
        @endforeach
    </div>

    <footer class="hv2-sc__foot">
        <div class="hv2-sc__markets{{ $isGuest ? ' is-locked-group' : '' }}" aria-label="Markets">
            @if ($line !== '')
                <span class="hv2-sc__pill">
                    <span class="hv2-sc__pill-label">Spread</span>
                    <span class="hv2-sc__pill-val">{{ $isGuest ? '−−−' : $line }}</span>
                </span>
            @endif
            @if ($ouLabel !== '')
                <span class="hv2-sc__pill">
                    <span class="hv2-sc__pill-label">Total</span>
                    <span class="hv2-sc__pill-val">{{ $isGuest ? '−−−' : $ouLabel }}</span>
                </span>
            @endif
            @if ($line === '' && $ouLabel === '')
                <span class="hv2-sc__markets-empty">Lines posting soon</span>
            @endif
        </div>
        @if ($isGuest)
            <a href="{{ $loginUrl }}" class="hv2-sc__unlock" data-hv2-sc-unlock aria-label="Unlock picks">
                <span class="hv2-sc__unlock-ico" aria-hidden="true">🔒</span>
                Unlock
            </a>
        @endif
    </footer>
</article>
