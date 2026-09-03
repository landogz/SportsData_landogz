@php
    $memberAccess = app(\App\Services\MemberAccess\MemberAccessService::class);
    $cfbAccess = $memberAccess->columnAccessTier(auth()->user(), 'cfbplayoffs2026');
    $loginUrl = auth()->check()
        ? url('/subscriptions?product=cfbplayoffs2026&redirect=' . urlencode(request()->url()))
        : route('login') . '?redirect=' . urlencode(request()->url());
    $yearOptions = [
        ['href' => '/cfbplayoffs2026', 'label' => '2026', 'current' => true],
        ['href' => '/cfbplayoffs2025', 'label' => '2025', 'current' => false],
        ['href' => '/cfbplayoffs2024', 'label' => '2024', 'current' => false],
        ['href' => '/cfbplayoffs2023', 'label' => '2023', 'current' => false],
        ['href' => '/cfbplayoffs', 'label' => 'PLY 24', 'current' => false],
    ];
@endphp

<div class="cfb-conf-hero" data-cfb-conference-bar data-cfb-access="{{ $cfbAccess }}">
    <div class="cfb-conf-hero__nav">
        <a href="#table-contents-wrapper" class="hidden">Introduction</a>
        <span class="hidden" aria-hidden="true">•</span>
        <a href="#cfb-conf-rules">Rules</a>
        <span class="hidden" aria-hidden="true">•</span>
        <a href="#abbreviations-legend-wrapper" class="hidden">Legend</a>
    </div>

    <div class="cfb-conf-hero__row">
        <div class="cfb-conf-hero__logo-box">
            <img
                src="{{ asset('img/cfb-playoffs-2026/sportsdata-orange.png') }}"
                alt="SportsData Odds"
                class="cfb-conf-hero__logo"
                width="72"
                height="72"
            >
        </div>

        <div class="cfb-conf-hero__chips">
            <label class="cfb-conf-hero__chip-wrap">
                <span class="sr-only">Season year</span>
                <select class="cfb-conf-hero__year-select" data-cfb-year-select aria-label="Select season year">
                    @foreach ($yearOptions as $year)
                        <option value="{{ $year['href'] }}" @selected($year['current'])>{{ $year['label'] }}</option>
                    @endforeach
                </select>
            </label>
            <label class="cfb-conf-hero__chip-wrap">
                <span class="sr-only">Conference</span>
                <select
                    class="cfb-conf-hero__conf-select"
                    data-cfb-conference-select
                    aria-label="Filter teams by conference"
                >
                    <option value="playoff" selected>CFB Playoff · Top 24</option>
                </select>
            </label>
        </div>

        <div class="cfb-conf-badge is-prestige" data-cfb-conf-badge>
            <span class="cfb-conf-badge__mark" data-cfb-conf-badge-code>TOP 24</span>
            <span class="cfb-conf-badge__name" data-cfb-conf-name>CFB Playoff · Top 24</span>
        </div>
    </div>

    <nav class="cfb-conf-strip" data-cfb-conf-strip aria-label="Conference pages"></nav>
</div>

<p id="cfb-conf-rules" class="sr-only">Same card layout on every conference page. SU is free. ATS and OU require a member login.</p>

<script>
window.CFB_PLAYOFFS_2026 = {
    csrf: @json(csrf_token()),
    conferencesUrl: @json(url('/api/v1/cfb-playoffs-2026/conferences')),
    access: @json($cfbAccess),
    loginUrl: @json($loginUrl),
    defaultConference: 'playoff',
    wingsByConference: @json($cfbConferenceWingsData ?? []),
};
</script>
