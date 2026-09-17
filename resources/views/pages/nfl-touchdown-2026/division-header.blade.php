@php
    $loginUrl = route('login') . '?redirect=' . urlencode(request()->url());
    $stats = $stats ?? null;
    $anchorId = $anchorId ?? 'division_1';
    $bannerId = $bannerId ?? $anchorId;
    $divisionName = $divisionName ?? (optional($stats)->division_name ?? 'Division');
    $conference = strtoupper((string) (optional($stats)->conference ?? (stripos($divisionName, 'AFC') === 0 ? 'AFC' : 'NFC')));
    $bannerCode = $conference;
    $bannerName = $divisionName;
    $bannerLogo = $conference === 'AFC' ? '/img/nfllogo/AFC.png' : '/img/nfllogo/NFC.png';
    $isGuest = !auth()->check();
    $homeTabId = $bannerId . '-tab-home';
    $awayTabId = $bannerId . '-tab-away';
    $homePanelId = $bannerId . '-panel-home';
    $awayPanelId = $bannerId . '-panel-away';

    // Plasma Phase D — odds carousel in the left logo column (same as CFB).
    $scoreConfId = isset($scoreConfId) ? strtolower((string) $scoreConfId) : '';
    $scoreChunk = (int) ($scoreChunk ?? 0);
    $hasScoreboard = $scoreConfId !== '';
@endphp

@if($stats)
<div class="every-division-wrapper cfb-conf-banner items-stretch" id="{{ $anchorId }}" data-nfl-division="{{ $divisionName }}" data-nfl-conference="{{ $conference }}">
    <div class="every-division-column-left cfb-conf-banner__logo-col{{ $hasScoreboard ? ' cfb-conf-banner__logo-col--scores' : '' }}">
        @if ($hasScoreboard)
            @include('pages.cfb-playoffs-2026.conference-scoreboard-strip', [
                'confId' => $scoreConfId,
                'chunk' => $scoreChunk,
            ])
        @else
            <img
                src="{{ asset(ltrim($bannerLogo, '/')) }}"
                alt="{{ $conference }}"
                class="cfb-conf-banner__logo"
                width="132"
                height="164"
            >
        @endif
    </div>

    <div class="every-division-column-middle cfb-conf-banner__mid">
        <div class="cfb-conf-banner__su" aria-label="Straight up, against the spread, and over under">
            <div class="cfb-conf-banner__stat">
                <span>SU</span>
                <strong>{{ optional($stats)->su ?? '—' }}</strong>
            </div>
            <div class="cfb-conf-banner__stat">
                <span>ATS</span>
                @if ($isGuest)
                    <a href="{{ $loginUrl }}" class="cfb-conf-banner__lock" data-cfb-lock-stat="ATS" aria-label="Login to view ATS">🔒</a>
                @else
                    <strong>{{ optional($stats)->ats ?? '—' }}</strong>
                @endif
            </div>
            <div class="cfb-conf-banner__stat">
                <span>OU</span>
                @if ($isGuest)
                    <a href="{{ $loginUrl }}" class="cfb-conf-banner__lock" data-cfb-lock-stat="OU" aria-label="Login to view OU">🔒</a>
                @else
                    <strong>{{ optional($stats)->ou ?? '—' }}</strong>
                @endif
            </div>
        </div>

        <div class="cfb-conf-badge {{ $conference === 'NFC' ? 'is-prestige' : '' }}">
            <span class="cfb-conf-badge__mark">{{ $bannerCode }}</span>
            <span class="cfb-conf-badge__name">{{ $bannerName }}</span>
        </div>
    </div>

    <div
        class="every-division-column-right cfb-conf-banner__wings"
        data-cfb-banner-stats
        data-cfb-banner-interval="11000"
    >
        <div class="cfb-conf-banner__tabs" role="tablist" aria-label="Home or away stats">
            <button
                type="button"
                class="cfb-conf-banner__tab is-active"
                role="tab"
                id="{{ $homeTabId }}"
                data-cfb-banner-tab="home"
                aria-selected="true"
                aria-controls="{{ $homePanelId }}"
            >HOME</button>
            <button
                type="button"
                class="cfb-conf-banner__tab"
                role="tab"
                id="{{ $awayTabId }}"
                data-cfb-banner-tab="away"
                aria-selected="false"
                aria-controls="{{ $awayPanelId }}"
            >AWAY</button>
        </div>

        <div class="cfb-conf-banner__panels" aria-live="polite">
            <div
                class="cfb-conf-banner__panel"
                id="{{ $homePanelId }}"
                role="tabpanel"
                data-cfb-banner-panel="home"
                aria-labelledby="{{ $homeTabId }}"
            >
                @include('pages.cfb-playoffs-2026.conference-header-stat', ['label' => 'HF', 'value' => optional($stats)->h_favs, 'isGuest' => $isGuest, 'loginUrl' => $loginUrl])
                @include('pages.cfb-playoffs-2026.conference-header-stat', ['label' => 'DD HF', 'value' => optional($stats)->dd_hf, 'isGuest' => $isGuest, 'loginUrl' => $loginUrl])
                @include('pages.cfb-playoffs-2026.conference-header-stat', ['label' => 'H Dogs', 'value' => optional($stats)->h_dogs, 'isGuest' => $isGuest, 'loginUrl' => $loginUrl])
            </div>

            <div
                class="cfb-conf-banner__panel is-hidden"
                id="{{ $awayPanelId }}"
                role="tabpanel"
                data-cfb-banner-panel="away"
                aria-labelledby="{{ $awayTabId }}"
                hidden
            >
                @include('pages.cfb-playoffs-2026.conference-header-stat', ['label' => 'R Favs', 'value' => optional($stats)->r_favs, 'isGuest' => $isGuest, 'loginUrl' => $loginUrl])
                @include('pages.cfb-playoffs-2026.conference-header-stat', ['label' => 'DD RF', 'value' => optional($stats)->dd_rf, 'isGuest' => $isGuest, 'loginUrl' => $loginUrl])
                @include('pages.cfb-playoffs-2026.conference-header-stat', ['label' => 'R Dogs', 'value' => optional($stats)->r_dog, 'isGuest' => $isGuest, 'loginUrl' => $loginUrl])
            </div>
        </div>

        <p class="cfb-conf-banner__hint">Tap HOME or AWAY — or tap the records to step through</p>
    </div>
</div>
@endif
