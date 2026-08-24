@php
    $top24Count = ($categories ?? collect())->count();
    $confCount = ($conferenceCategories ?? collect())->count();
@endphp

<ul class="nav nav-pills cfb-wings-section-tabs mb-3" id="cfbWingsSectionTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button
            type="button"
            class="nav-link active"
            id="wings-top24-tab"
            data-bs-toggle="tab"
            data-bs-target="#wings-top24"
            role="tab"
            aria-controls="wings-top24"
            aria-selected="true"
        >
            Top 24
            @if ($top24Count > 0)
                <span class="badge rounded-pill bg-light text-dark ms-1">{{ $top24Count }}</span>
            @endif
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button
            type="button"
            class="nav-link"
            id="wings-conferences-tab"
            data-bs-toggle="tab"
            data-bs-target="#wings-conferences"
            role="tab"
            aria-controls="wings-conferences"
            aria-selected="false"
        >
            Conferences
            @if ($confCount > 0)
                <span class="badge rounded-pill bg-light text-dark ms-1">{{ $confCount }}</span>
            @endif
        </button>
    </li>
</ul>

<div class="tab-content" id="cfbWingsSectionTabContent">
    <div class="tab-pane fade show active" id="wings-top24" role="tabpanel" aria-labelledby="wings-top24-tab">
        @if ($top24Count > 0)
            @foreach($categories as $category)
                @include('auth.admin.cfb-header-wings-card', [
                    'category' => $category,
                    'badgeHint' => 'Top 24 card / public badge',
                ])
            @endforeach
        @else
            <div class="alert alert-light border">No Top 24 group rows for this season/year yet.</div>
        @endif
    </div>

    <div class="tab-pane fade" id="wings-conferences" role="tabpanel" aria-labelledby="wings-conferences-tab">
        <p class="text-muted mb-3">SU / ATS / OU and HOME / AWAY for each conference banner on /cfbplayoffs2026.</p>
        @if ($confCount > 0)
            @foreach($conferenceCategories as $category)
                @include('auth.admin.cfb-header-wings-card', [
                    'category' => $category,
                    'badgeHint' => 'Conference public badge',
                ])
            @endforeach
        @else
            <div class="alert alert-light border">No conference rows for this season/year yet. Apply filter or create this year to seed them.</div>
        @endif
    </div>
</div>
