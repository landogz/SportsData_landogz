@php
    $memberAccess = app(\App\Services\MemberAccess\MemberAccessService::class);
    $nflAccess = $memberAccess->columnAccessTier(auth()->user(), 'nfltouchdown2026');
    $loginUrl = auth()->check()
        ? url('/subscriptions?product=nfltouchdown2026&redirect=' . urlencode(request()->url()))
        : route('login') . '?redirect=' . urlencode(request()->url());
    $yearOptions = [
        ['href' => '/nfltouchdown2026', 'label' => '2026', 'current' => true],
        ['href' => '/nfltouchdown2025', 'label' => '2025', 'current' => false],
        ['href' => '/nfltouchdown2024', 'label' => '2024', 'current' => false],
        ['href' => '/nfltouchdown2023', 'label' => '2023', 'current' => false],
        ['href' => '/nfltouchdown', 'label' => 'PLY 24', 'current' => false],
    ];
    $divisions = [
        ['id' => 'division_1', 'name' => 'NFC East', 'short' => 'NFC E', 'conference' => 'NFC', 'logo' => '/img/nfllogo/NFC.png'],
        ['id' => 'division_2', 'name' => 'NFC North', 'short' => 'NFC N', 'conference' => 'NFC', 'logo' => '/img/nfllogo/NFC.png'],
        ['id' => 'division_3', 'name' => 'NFC South', 'short' => 'NFC S', 'conference' => 'NFC', 'logo' => '/img/nfllogo/NFC.png'],
        ['id' => 'division_4', 'name' => 'NFC West', 'short' => 'NFC W', 'conference' => 'NFC', 'logo' => '/img/nfllogo/NFC.png'],
        ['id' => 'division_5', 'name' => 'AFC East', 'short' => 'AFC E', 'conference' => 'AFC', 'logo' => '/img/nfllogo/AFC.png'],
        ['id' => 'division_6', 'name' => 'AFC North', 'short' => 'AFC N', 'conference' => 'AFC', 'logo' => '/img/nfllogo/AFC.png'],
        ['id' => 'division_7', 'name' => 'AFC South', 'short' => 'AFC S', 'conference' => 'AFC', 'logo' => '/img/nfllogo/AFC.png'],
        ['id' => 'division_8', 'name' => 'AFC West', 'short' => 'AFC W', 'conference' => 'AFC', 'logo' => '/img/nfllogo/AFC.png'],
    ];
@endphp

<div class="cfb-conf-hero" data-nfl-division-bar data-cfb-access="{{ $nflAccess }}">
    <div class="cfb-conf-hero__nav">
        <a href="#table-contents-wrapper" class="hidden">Introduction</a>
        <span class="hidden" aria-hidden="true">•</span>
        <a href="#nfl-div-rules">Rules</a>
    </div>

    <div class="cfb-conf-hero__row">
        <div class="cfb-conf-hero__logo-box">
            <img
                src="{{ asset('img/SportsData_NFL.png') }}"
                alt="SportsData Odds"
                class="cfb-conf-hero__logo"
                width="72"
                height="72"
                data-nfl-hero-logo
            >
        </div>

        <div class="cfb-conf-hero__chips">
            <label class="cfb-conf-hero__chip-wrap">
                <span class="sr-only">Season year</span>
                <select class="cfb-conf-hero__year-select" data-nfl-year-select aria-label="Select season year">
                    @foreach ($yearOptions as $year)
                        <option value="{{ $year['href'] }}" @selected($year['current'])>{{ $year['label'] }}</option>
                    @endforeach
                </select>
            </label>
            <label class="cfb-conf-hero__chip-wrap">
                <span class="sr-only">Division</span>
                <select
                    class="cfb-conf-hero__conf-select"
                    data-nfl-division-select
                    aria-label="Jump to division"
                >
                    <option value="">All divisions</option>
                    @foreach ($divisions as $division)
                        <option value="{{ $division['id'] }}">{{ $division['name'] }}</option>
                    @endforeach
                </select>
            </label>
        </div>

        <div class="cfb-conf-badge is-prestige" data-nfl-div-badge>
            <span class="cfb-conf-badge__mark" data-nfl-div-badge-code>NFL</span>
            <span class="cfb-conf-badge__name" data-nfl-div-badge-name>All divisions</span>
        </div>
    </div>

    <nav class="cfb-conf-strip" data-nfl-div-strip aria-label="NFL divisions">
        @foreach ($divisions as $division)
            <button
                type="button"
                class="cfb-conf-strip__btn has-logo {{ $division['conference'] === 'NFC' ? 'is-prestige' : '' }}"
                data-nfl-div-chip="{{ $division['id'] }}"
                data-nfl-div-name="{{ $division['name'] }}"
                data-nfl-div-short="{{ $division['short'] }}"
                data-nfl-div-conference="{{ $division['conference'] }}"
                data-nfl-div-logo="{{ asset(ltrim($division['logo'], '/')) }}"
                aria-pressed="false"
                aria-label="{{ $division['name'] }}"
            >
                <span class="cfb-conf-strip__label">{{ $division['short'] }}</span>
                <img
                    class="cfb-conf-strip__logo"
                    src="{{ asset(ltrim($division['logo'], '/')) }}"
                    alt=""
                    aria-hidden="true"
                    loading="lazy"
                >
            </button>
        @endforeach
    </nav>
</div>

<p id="nfl-div-rules" class="sr-only">Same card layout on every division. SU is free. ATS and OU require a member login. Choosing a division scrolls to that section.</p>

<script>
window.NFL_TOUCHDOWN_2026 = {
    csrf: @json(csrf_token()),
    access: @json($nflAccess),
    loginUrl: @json($loginUrl),
    divisions: @json($divisions),
};
</script>
