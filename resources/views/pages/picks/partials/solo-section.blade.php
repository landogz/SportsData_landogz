@php use App\Services\Picks\PicksPageService; @endphp
<div class="section-head">
    <h2 style="color:var(--solo-color)">⚡ Solo Picks</h2>
    <div class="section-line"></div>
    <span class="section-badge badge-solo">SOLO</span>
</div>

<div class="cards-grid">
@foreach($solos as $pick)
@php
    $isTop = !empty($pick['tplay_designation']);
    $cardClass = 'pick-card' . ($isTop ? ' is-top-play' : '');
@endphp
<article class="{{ $cardClass }}">
    <div class="card-stripe"></div>
    <div class="card-head">
        <div class="expert-info">
            @if(!empty($pick['expert_photo']))
            <img src="{{ $pick['expert_photo'] }}" alt="{{ $pick['expert_name'] ?? '' }}" class="expert-avatar">
            @else
            <div class="expert-avatar-placeholder">{{ PicksPageService::sportIcon($pick['sport'] ?? '') }}</div>
            @endif
            <div class="expert-meta">
                <div class="expert-name">{{ $pick['expert_name'] ?: $pick['ecapper_id'] }}</div>
                <div class="expert-sport">{{ PicksPageService::sportIcon($pick['sport'] ?? '') }} {{ strtoupper($pick['sport'] ?? '') }}</div>
            </div>
        </div>
        <div class="card-badges">
            <span class="ticket-badge badge-t-solo">SOLO</span>
            @if($isTop)
            <span class="tplay-badge">{{ $pick['tplay_designation'] }}</span>
            @endif
        </div>
    </div>

    @if(!empty($pick['rating_number']))
    <div class="star-row">
        <span class="stars">{{ PicksPageService::stars($pick['rating_number']) }}</span>
        <span class="rating-label">{{ $pick['rating_type'] ?? '' }}</span>
    </div>
    @endif

    <div class="card-body">
        <div class="pick-title">{{ $pick['title'] ?: 'Pick #' . $pick['pick_id'] }}</div>
        @if(!empty($pick['teaser']))
        <p class="pick-teaser">{!! nl2br(e(strip_tags($pick['teaser']))) !!}</p>
        @endif
    </div>

    @if(!empty($pick['expiration_date']))
    <div class="timing-row">
        <span><span class="t-label">Game:</span> {{ date('D M j, g:ia', strtotime($pick['event_datetime'] ?: $pick['expiration_date'])) }}</span>
        {!! PicksPageService::timeRemaining($pick['expiration_date']) !!}
    </div>
    @endif

    <div class="card-buy">
        <a href="{{ PicksPageService::buyUrl($pick['pick_id'], 'G') }}" class="btn-buy btn-paw">
            <span class="buy-label">PAY AFTER WIN</span>
            <span class="buy-price">{{ PicksPageService::pawPrice($pick['price']) }}</span>
            <span class="buy-sub">Pay only if it wins</span>
        </a>
        <a href="{{ PicksPageService::buyUrl($pick['pick_id'], 'P') }}" class="btn-buy btn-prepaid">
            <span class="buy-label">PRE-PAID</span>
            <span class="buy-price">{{ PicksPageService::prepaidPrice($pick['price']) }}</span>
            <span class="buy-sub">Save 20% upfront</span>
        </a>
    </div>
</article>
@endforeach
</div>
