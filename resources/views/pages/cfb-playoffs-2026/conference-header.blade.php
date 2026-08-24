@php
    $loginUrl = route('login') . '?redirect=' . urlencode(request()->url());
    $wingsKey = $wingsKey ?? 'one';
    $bindLiveWings = !empty($bindLiveWings);
    if (!$bindLiveWings) {
        $stats = $stats ?? ($cfbHeaderWingsData[$wingsKey] ?? null);
    } else {
        $stats = $stats ?: null;
    }
    $bannerId = $bannerId ?? ('cfb-banner-' . $wingsKey);
    $isGuest = !auth()->check();

    if (!isset($bannerCode) || !isset($bannerName) || !isset($bannerLogo) || !isset($isPlayoff)) {
        $bannerConf = app(\App\Services\CfbPlayoffs2026\CfbConferenceService::class)
            ->bannerConference(request('conference'));
        $bannerCode = $bannerCode ?? ($bannerConf['short'] ?? $bannerConf['code'] ?? 'TOP 24');
        $bannerName = $bannerName ?? ($bannerConf['label'] ?? $bannerCode);
        $bannerLogo = $bannerLogo ?? ($bannerConf['banner_logo'] ?? $bannerConf['logo'] ?? '/img/cfb-playoffs-2026/sportsdata-orange.png');
        $isPlayoff = $isPlayoff ?? !empty($bannerConf['is_playoff']);
    }

    $isCodeOnly = strcasecmp((string) $bannerCode, (string) $bannerName) === 0;
    $homeTabId = $bannerId . '-tab-home';
    $awayTabId = $bannerId . '-tab-away';
    $homePanelId = $bannerId . '-panel-home';
    $awayPanelId = $bannerId . '-panel-away';
@endphp

<div class="every-division-wrapper cfb-conf-banner items-stretch" id="{{ $bannerId }}">
    <div class="every-division-column-left cfb-conf-banner__logo-col">
        <img
            src="{{ asset(ltrim($bannerLogo, '/')) }}"
            alt="{{ $bannerName }}"
            class="cfb-conf-banner__logo"
            data-cfb-conf-banner-logo
            width="132"
            height="164"
        >
    </div>

    <div class="every-division-column-middle cfb-conf-banner__mid">
        <div class="cfb-conf-banner__su" aria-label="Straight up, against the spread, and over under">
            <div class="cfb-conf-banner__stat">
                <span>SU</span>
                <strong data-cfb-stat-su>{{ optional($stats)->su ?? '—' }}</strong>
            </div>
            <div class="cfb-conf-banner__stat">
                <span>ATS</span>
                @if ($isGuest)
                    <a href="{{ $loginUrl }}" class="cfb-conf-banner__lock" data-cfb-lock-stat="ATS" aria-label="Login to view ATS">🔒</a>
                @else
                    <strong data-cfb-stat-ats>{{ optional($stats)->ats ?? '—' }}</strong>
                @endif
            </div>
            <div class="cfb-conf-banner__stat">
                <span>OU</span>
                @if ($isGuest)
                    <a href="{{ $loginUrl }}" class="cfb-conf-banner__lock" data-cfb-lock-stat="OU" aria-label="Login to view OU">🔒</a>
                @else
                    <strong data-cfb-stat-ou>{{ optional($stats)->ou ?? '—' }}</strong>
                @endif
            </div>
        </div>

        <div class="cfb-conf-badge {{ $isPlayoff ? 'is-prestige' : '' }} {{ $isCodeOnly ? 'is-code-only' : '' }}" data-cfb-conf-banner-badge>
            <span class="cfb-conf-badge__mark" data-cfb-conf-banner-code>{{ $bannerCode }}</span>
            <span class="cfb-conf-badge__name" data-cfb-conf-banner-name>{{ $bannerName }}</span>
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
                @include('pages.cfb-playoffs-2026.conference-header-stat', ['label' => 'HF', 'value' => optional($stats)->h_favs, 'isGuest' => $isGuest, 'loginUrl' => $loginUrl, 'statAttr' => 'h_favs'])
                @include('pages.cfb-playoffs-2026.conference-header-stat', ['label' => 'DD HF', 'value' => optional($stats)->dd_hf, 'isGuest' => $isGuest, 'loginUrl' => $loginUrl, 'statAttr' => 'dd_hf'])
                @include('pages.cfb-playoffs-2026.conference-header-stat', ['label' => 'H Dogs', 'value' => optional($stats)->h_dogs, 'isGuest' => $isGuest, 'loginUrl' => $loginUrl, 'statAttr' => 'h_dogs'])
            </div>

            <div
                class="cfb-conf-banner__panel is-hidden"
                id="{{ $awayPanelId }}"
                role="tabpanel"
                data-cfb-banner-panel="away"
                aria-labelledby="{{ $awayTabId }}"
                hidden
            >
                @include('pages.cfb-playoffs-2026.conference-header-stat', ['label' => 'R Favs', 'value' => optional($stats)->r_favs, 'isGuest' => $isGuest, 'loginUrl' => $loginUrl, 'statAttr' => 'r_favs'])
                @include('pages.cfb-playoffs-2026.conference-header-stat', ['label' => 'DD RF', 'value' => optional($stats)->dd_rf, 'isGuest' => $isGuest, 'loginUrl' => $loginUrl, 'statAttr' => 'dd_rf'])
                @include('pages.cfb-playoffs-2026.conference-header-stat', ['label' => 'R Dogs', 'value' => optional($stats)->r_dog, 'isGuest' => $isGuest, 'loginUrl' => $loginUrl, 'statAttr' => 'r_dog'])
            </div>
        </div>

        <p class="cfb-conf-banner__hint">Tap HOME or AWAY — or tap the records to step through</p>
    </div>
</div>
