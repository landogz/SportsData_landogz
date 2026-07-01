<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<title>{{ ($view ?? 'active') === 'grading' ? 'Grading Results' : "Today's Picks" }} — SportsData</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;900&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">
@if(($view ?? 'active') === 'grading')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
@endif
@include('pages.picks.partials.styles')
</head>
<body>

<header class="site-header">
    <a class="site-logo" href="{{ url('/') }}">SPORTSDATA <span>picks</span></a>
    <nav class="header-nav">
        <a href="{{ url('/login') }}" class="btn-login">Login</a>
        <a href="{{ url('/register') }}" class="btn-login btn-login--primary">Register</a>
    </nav>
</header>

@if($connectionError ?? false)
<main class="main">
    <p class="err">{{ $connectionMessage ?: 'Database connection failed. Please try again shortly.' }}</p>
</main>
@else

@include('pages.picks.partials.page-tabs')

@if(($view ?? 'active') === 'active')
<div class="filters-bar">
    <form method="GET" action="{{ route('picks.index') }}">
        <input type="hidden" name="view" value="active">
        <span class="filter-label">Filter:</span>

        <select name="expert" class="filter-select" aria-label="Expert">
            <option value="ALL">All Experts</option>
            @foreach($experts as $exp)
            <option value="{{ $exp['ecapper_id'] }}" @selected((string) ($filters['expert'] ?? 'ALL') === (string) $exp['ecapper_id'])>
                {{ $exp['name_text'] ?: $exp['ecapper_id'] }}
            </option>
            @endforeach
        </select>

        <select name="sport" class="filter-select" aria-label="Sport">
            <option value="ALL">All Sports</option>
            @foreach($sports as $sport)
            <option value="{{ $sport }}" @selected(($filters['sport'] ?? 'ALL') === $sport)>
                {{ \App\Services\Picks\PicksPageService::sportIcon($sport) }} {{ $sport }}
            </option>
            @endforeach
        </select>

        <select name="type" class="filter-select" aria-label="Ticket type">
            <option value="ALL">Solo + Multi</option>
            <option value="SOLO" @selected(($filters['type'] ?? 'ALL') === 'SOLO')>Solo Only</option>
            <option value="MULTI" @selected(($filters['type'] ?? 'ALL') === 'MULTI')>Multi-Game Only</option>
        </select>

        <button type="submit" class="btn-filter">Go</button>

        <span class="results-count">{{ $soloCount }} solo · {{ $multiCount }} multi-game packages</span>
    </form>
</div>
@endif

<main class="main">

@if(($view ?? 'active') === 'grading')
    @include('pages.picks.partials.grading-section', ['grading' => $grading ?? [], 'experts' => $experts ?? []])
@else
    @if(empty($solos) && empty($multis))
        <div class="empty-state">
            <div class="empty-icon">🎯</div>
            <p>No active picks right now. Check back soon.</p>
        </div>
    @endif

    @if(!empty($multis) && ($filters['type'] ?? 'ALL') !== 'SOLO')
        @include('pages.picks.partials.multi-section', ['multis' => $multis])
    @endif

    @if(!empty($solos) && ($filters['type'] ?? 'ALL') !== 'MULTI')
        @include('pages.picks.partials.solo-section', ['solos' => $solos])
    @endif
@endif

</main>

@if(($view ?? 'active') === 'active')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const expiryTimes = @json($expiryPayload);
    expiryTimes.forEach(function(item) {
        if (!item.exp) return;
        const msLeft = (item.exp * 1000) - Date.now();
        if (msLeft > 0 && msLeft < 3600000) {
            setTimeout(function() { location.reload(); }, msLeft + 2000);
        }
    });
});
</script>
@endif

@if(($view ?? 'active') === 'grading')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="/js/modules/picks-grading.js?v=3"></script>
@endif

@endif

</body>
</html>
