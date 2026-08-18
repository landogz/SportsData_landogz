@php
    $loginUrl = route('login') . '?redirect=' . urlencode(request()->url());
    $stats = $cfbHeaderWingsData['one'] ?? null;
    $bannerConf = app(\App\Services\CfbPlayoffs2026\CfbConferenceService::class)
        ->bannerConference(request('conference'));
    $bannerCode = $bannerConf['short'] ?? $bannerConf['code'] ?? 'TOP 24';
    $bannerName = $bannerConf['label'] ?? $bannerCode;
    $bannerLogo = $bannerConf['banner_logo'] ?? $bannerConf['logo'] ?? '/img/SportsData_NFL.png';
    $isPlayoff = !empty($bannerConf['is_playoff']);
@endphp

<div class="every-division-wrapper cfb-conf-banner items-stretch" id="cfb-conf-banner">
    <div class="every-division-column-left cfb-conf-banner__logo-col">
        <img
            src="{{ asset(ltrim($bannerLogo, '/')) }}"
            alt="{{ $bannerName }}"
            class="cfb-conf-banner__logo"
            data-cfb-conf-banner-logo
            width="150"
            height="100"
        >
    </div>

    <div class="every-division-column-middle cfb-conf-banner__mid">
        <div class="cfb-conf-badge {{ $isPlayoff ? 'is-prestige' : '' }}" data-cfb-conf-banner-badge>
            <span class="cfb-conf-badge__mark" data-cfb-conf-banner-code>{{ $bannerCode }}</span>
            <span class="cfb-conf-badge__name" data-cfb-conf-banner-name>{{ $bannerName }}</span>
        </div>
    </div>

    <div class="every-division-column-right cfb-conf-banner__stats">
        <div class="cfb-conf-banner__su">
            <div class="cfb-conf-banner__stat">
                <span>SU</span>
                @auth
                    <strong>{{ $stats->su ?? '—' }}</strong>
                @else
                    <a href="{{ $loginUrl }}" class="cfb-conf-banner__lock" aria-label="Login to view SU">🔒</a>
                @endauth
            </div>
            <div class="cfb-conf-banner__stat">
                <span>ATS</span>
                @auth
                    <strong>{{ $stats->ats ?? '—' }}</strong>
                @else
                    <a href="{{ $loginUrl }}" class="cfb-conf-banner__lock" aria-label="Login to view ATS">🔒</a>
                @endauth
            </div>
            <div class="cfb-conf-banner__stat">
                <span>OU</span>
                @auth
                    <strong>{{ $stats->ou ?? '—' }}</strong>
                @else
                    <a href="{{ $loginUrl }}" class="cfb-conf-banner__lock" aria-label="Login to view OU">🔒</a>
                @endauth
            </div>
        </div>
    </div>
</div>
