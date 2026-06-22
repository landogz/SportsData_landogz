@php use App\Services\Picks\PicksPageService; @endphp
<div class="section-head">
    <h2 style="color:var(--multi-color)">🎟 Multi-Game Packages</h2>
    <div class="section-line"></div>
    <span class="section-badge badge-multi">MULTI</span>
</div>

<div class="cards-grid">
@foreach($multis as $groupKey => $events)
@php
    $lead = $events[0];
    $isTop = !empty($lead['tplay_designation']);
    $cardClass = 'pick-card is-multi' . ($isTop ? ' is-top-play' : '');
    $earliestExp = null;
    foreach ($events as $ev) {
        if (!empty($ev['expiration_date']) && (!$earliestExp || $ev['expiration_date'] < $earliestExp)) {
            $earliestExp = $ev['expiration_date'];
        }
    }
@endphp
<article class="{{ $cardClass }}">
    <div class="card-stripe"></div>
    <div class="card-head">
        <div class="expert-info">
            @if(!empty($lead['expert_photo']))
            <img src="{{ $lead['expert_photo'] }}" alt="{{ $lead['expert_name'] ?? '' }}" class="expert-avatar">
            @else
            <div class="expert-avatar-placeholder">{{ PicksPageService::sportIcon($lead['sport'] ?? '') }}</div>
            @endif
            <div class="expert-meta">
                <div class="expert-name">{{ $lead['expert_name'] ?: $lead['ecapper_id'] }}</div>
                <div class="expert-sport">{{ strtoupper($lead['sport'] ?? '') }} · {{ count($events) }}-Game Package</div>
            </div>
        </div>
        <div class="card-badges">
            <span class="ticket-badge badge-t-multi">MULTI</span>
            @if($isTop)
            <span class="tplay-badge">{{ $lead['tplay_designation'] }}</span>
            @endif
        </div>
    </div>

    @if(!empty($lead['rating_number']))
    <div class="star-row">
        <span class="stars">{{ PicksPageService::stars($lead['rating_number']) }}</span>
        <span class="rating-label">{{ $lead['rating_type'] ?? '' }}</span>
    </div>
    @endif

    <div class="card-body">
        <div class="pick-title">{{ $lead['title'] ?: 'Multi-Game Package' }}</div>
        @if(!empty($lead['teaser']))
        <p class="pick-teaser">{!! nl2br(e(strip_tags($lead['teaser']))) !!}</p>
        @endif
        <div class="multi-events">
            @foreach($events as $ev)
            <div class="multi-event-row">
                <span class="ev-sport">{{ strtoupper($ev['sport'] ?? '') }}</span>
                <span class="ev-team">{{ $ev['team_name'] ?? ($ev['event_id'] ?? '') }}</span>
                <span class="ev-pick">{{ trim(($ev['selected_element'] ?? '') . ' ' . ($ev['element_value'] ?? '')) }}</span>
            </div>
            @endforeach
        </div>
    </div>

    @if($earliestExp)
    <div class="timing-row">
        <span><span class="t-label">Locks:</span> {{ date('D M j, g:ia', strtotime($earliestExp)) }}</span>
        {!! PicksPageService::timeRemaining($earliestExp) !!}
    </div>
    @endif

    <div class="card-buy">
        <a href="{{ PicksPageService::buyUrl($lead['pick_id'], 'G') }}" class="btn-buy btn-paw">
            <span class="buy-label">PAY AFTER WIN</span>
            <span class="buy-price">{{ PicksPageService::pawPrice($lead['price']) }}</span>
            <span class="buy-sub">Pay only if it wins</span>
        </a>
        <a href="{{ PicksPageService::buyUrl($lead['pick_id'], 'P') }}" class="btn-buy btn-prepaid">
            <span class="buy-label">PRE-PAID</span>
            <span class="buy-price">{{ PicksPageService::prepaidPrice($lead['price']) }}</span>
            <span class="buy-sub">Save 20% upfront</span>
        </a>
    </div>
</article>
@endforeach
</div>
