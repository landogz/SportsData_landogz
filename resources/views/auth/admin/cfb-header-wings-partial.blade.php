@if(($categories ?? collect())->isNotEmpty())
    <h4 class="mb-3 mt-2">Top 24 groups</h4>
    @foreach($categories as $category)
        @include('auth.admin.cfb-header-wings-card', [
            'category' => $category,
            'badgeHint' => 'Top 24 card / public badge',
        ])
    @endforeach
@endif

@if(($conferenceCategories ?? collect())->isNotEmpty())
    <h4 class="mb-3 mt-4">Conferences</h4>
    <p class="text-muted mb-3">SU / ATS / OU and HOME / AWAY for each conference banner on /cfbplayoffs2026.</p>
    @foreach($conferenceCategories as $category)
        @include('auth.admin.cfb-header-wings-card', [
            'category' => $category,
            'badgeHint' => 'Conference public badge',
        ])
    @endforeach
@endif
