@extends('layouts.default')

@section('seo_title')
@if(($view ?? 'active') === 'grading') Grading Results
@elseif(($view ?? '') === 'purchase') Your Picks
@else Today's Picks
@endif — SportsData
@endsection

@section('content')
@include('pages.picks.partials.styles')

@php $currentView = $view ?? 'active'; @endphp

<div class="picks-shell"
     data-initial-view="{{ $currentView }}"
     data-auth="{{ auth()->check() ? '1' : '0' }}"
     data-login-url="{{ route('login') }}">
@include('pages.picks.partials.page-tabs')

<div class="filters-bar" @if($currentView !== 'active') hidden @endif>
    <form method="GET" action="{{ route('picks.index') }}">
        <input type="hidden" name="view" value="active">
        <span class="filter-label">Filter:</span>

        <select name="expert" class="filter-select" aria-label="Expert">
            <option value="ALL" {{ (string) ($filters['expert'] ?? 'ALL') === 'ALL' ? 'selected' : '' }}>All Experts</option>
            @foreach($experts as $exp)
            <option value="{{ $exp['ecapper_id'] }}" {{ (string) ($filters['expert'] ?? 'ALL') === (string) $exp['ecapper_id'] ? 'selected' : '' }}>
                {{ $exp['name_text'] ?: $exp['ecapper_id'] }}
            </option>
            @endforeach
        </select>

        <select name="sport" class="filter-select" aria-label="Sport">
            <option value="ALL" {{ ($filters['sport'] ?? 'ALL') === 'ALL' ? 'selected' : '' }}>All Sports</option>
            @foreach($sports as $sport)
            <option value="{{ $sport }}" {{ ($filters['sport'] ?? 'ALL') === $sport ? 'selected' : '' }}>
                {{ \App\Services\Picks\PicksPageService::sportIcon($sport) }} {{ $sport }}
            </option>
            @endforeach
        </select>

        <select name="type" class="filter-select" aria-label="Ticket type">
            <option value="ALL" {{ ($filters['type'] ?? 'ALL') === 'ALL' ? 'selected' : '' }}>Solo + Multi</option>
            <option value="SOLO" {{ ($filters['type'] ?? 'ALL') === 'SOLO' ? 'selected' : '' }}>Solo Only</option>
            <option value="MULTI" {{ ($filters['type'] ?? 'ALL') === 'MULTI' ? 'selected' : '' }}>Multi-Game Only</option>
        </select>

        <button type="submit" class="btn-filter">Go</button>

        <span class="results-count">{{ $soloCount }} solo · {{ $multiCount }} multi · {{ $catalogueSource ?? 'sample' }}</span>
    </form>
</div>

{{--
    Sample picks carry real Buy buttons, so the board says plainly what they
    are. Someone could otherwise spend real money, or real tokens, on a play
    that was never made.
--}}
@if(($catalogueSource ?? '') === 'sample')
    <div class="sample-banner" role="status">
        <strong>Sample picks.</strong>
        These are test plays from a bundled fixture, not real ones &mdash; the board
        has nothing live on it right now. They disappear as soon as the feed returns
        a pick.
    </div>
@endif

<main class="main"
      data-member-ref="{{ e($buyer['member_ref'] ?? 'guest') }}"
      data-buyer-name="{{ e($buyer['name'] ?? 'Guest') }}"
      data-record-url="{{ url('/api/v1/picks/record-purchase') }}"
      data-help-url="{{ url('/api/v1/picks/ask-help') }}"
      data-csrf="{{ csrf_token() }}">

    <div class="picks-panel" data-view="active" role="tabpanel" @if($currentView !== 'active') hidden @endif>
        <p class="panel-lead">Play · Rating · Locks. Pre-Paid is charge now; Pay After Win is later.</p>
        @if(empty($solos) && empty($multis))
            <div class="empty-state empty-state-action">
                <p class="empty-title">No active picks</p>
                <p class="empty-copy">Nothing on the board right now. Check back soon.</p>
            </div>
        @endif

        @if(!empty($multis) && ($filters['type'] ?? 'ALL') !== 'SOLO')
            @include('pages.picks.partials.multi-section', ['multis' => $multis])
        @endif

        @if(!empty($solos) && ($filters['type'] ?? 'ALL') !== 'MULTI')
            @include('pages.picks.partials.solo-section', ['solos' => $solos])
        @endif
    </div>

    <div class="picks-panel" data-view="purchase" role="tabpanel" @if($currentView !== 'purchase') hidden @endif>
        @include('pages.picks.partials.purchase-section', [
            'buyer' => $buyer ?? [],
            'reportRows' => $reportRows ?? [],
            'packTotalPaw' => $packTotalPaw ?? 0,
            'packTotalPrepaid' => $packTotalPrepaid ?? 0,
            'catalogueSource' => $catalogueSource ?? 'sample',
            'apiActive' => $apiActive ?? false,
            'vipAssignmentUrl' => $vipAssignmentUrl ?? '',
            'marqueeUrl' => $marqueeUrl ?? url('/romper-marquee'),
            'vipOffer' => $vipOffer ?? [],
            'deliveryCatalogue' => $deliveryCatalogue ?? [],
        ])
    </div>

    <div class="picks-panel" data-view="grading" role="tabpanel" @if($currentView !== 'grading') hidden @endif>
        @include('pages.picks.partials.grading-section', ['grading' => $grading ?? [], 'experts' => $experts ?? []])
    </div>

</main>

@include('pages.picks.partials.bet-slip', ['slipHidden' => $currentView !== 'active'])
</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if(config('authorizenet.enabled') && config('authorizenet.public_client_key'))
{{--
    Accept.js tokenises the card in the browser. The card number goes straight
    to Authorize.Net and never reaches our server — only a single-use token
    comes back. The Public Client Key below is meant to be public; the API
    Login ID is an identifier, not a secret. The Transaction Key and Signature
    Key are NEVER rendered here.
--}}
<script src="{{ config('authorizenet.endpoints.'.config('authorizenet.env').'.accept_js') }}" charset="utf-8"></script>
<script>
    window.SD_PAY = {
        clientKey: @json(config('authorizenet.public_client_key')),
        apiLoginID: @json(config('authorizenet.login_id')),
        checkoutUrl: @json(url('/api/v1/picks/checkout')),
        env: @json(config('authorizenet.env')),
    };
</script>
@endif
{{--
    The wallet, which is not the card.

    Deliberately outside the gateway block above: a cart the member's tokens
    cover outright needs no Accept.js, no client key and no card at all, so
    paying with tokens must keep working on a site where the gateway is off.
    Balances are rendered for the first paint; the quote endpoint is the
    authority once a cart exists, because the split depends on what is in it.
--}}
@php
    // Built here rather than inline in @json: Blade finds a directive's
    // arguments by matching brackets, so a multi-line array literal inside
    // @json(...) is read as unbalanced and the view fails to compile.
    $tokenUser = auth()->user();
    $tokenBalances = [
        'green' => (int) ($tokenUser->tokens_purchased ?? 0),
        'yellow' => (int) ($tokenUser->tokens_bonus ?? 0),
        'blue' => (int) ($tokenUser->tokens_makeup ?? 0),
    ];
@endphp
<script>
    window.SD_TOKENS = {
        enabled: @json(auth()->check()),
        quoteUrl: @json(url('/api/v1/picks/token-quote')),
        checkoutUrl: @json(url('/api/v1/picks/checkout')),
        balances: @json($tokenBalances),
    };
</script>
<script src="{{ asset('js/modules/picks/storefront-cart.js') }}?v=46"></script>
<script src="{{ asset('js/modules/picks/storefront-tabs.js') }}?v=8"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const expiryTimes = @json($expiryPayload ?? []);
    expiryTimes.forEach(function(item) {
        if (!item.exp) return;
        const msLeft = (item.exp * 1000) - Date.now();
        if (msLeft > 0 && msLeft < 3600000) {
            setTimeout(function() { location.reload(); }, msLeft + 2000);
        }
    });
});
</script>
@endsection
