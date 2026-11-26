@php use App\Services\Picks\PicksPageService; @endphp
<div class="section-head">
    <h2 class="section-title-multi">Multi-Game Packages</h2>
    <div class="section-line"></div>
    <span class="section-badge badge-multi">MULTI</span>
</div>

<div class="cards-grid">
@foreach($multis as $groupKey => $events)
@php
    $lead = $events[0];
    $isTop = !empty($lead['tplay_designation']) || !empty($lead['same_spot']);
    $cardClass = 'pick-card is-multi' . ($isTop ? ' is-top-play' : '');
    $earliestExp = $lead['expiration_date'] ?? null;
    foreach ($events as $ev) {
        if (!empty($ev['expiration_date']) && (!$earliestExp || $ev['expiration_date'] < $earliestExp)) {
            $earliestExp = $ev['expiration_date'];
        }
    }
    $pickKey = $lead['group_key'] ?? $lead['pick_id'] ?? $groupKey;
@endphp
<article class="{{ $cardClass }}"
         data-pick-id="{{ $lead['pick_id'] ?? '' }}"
         data-group-key="{{ $lead['group_key'] ?? $groupKey }}"
         data-title="{{ e($lead['title'] ?? 'Multi-Game Package') }}"
         data-line="{{ e($lead['line'] ?? $lead['selection'] ?? '') }}"
         data-expert="{{ e($lead['expert_name'] ?? '') }}"
         data-sport="{{ e($lead['sport'] ?? '') }}"
         data-price="{{ $lead['price'] ?? 0 }}"
         data-price-prepaid="{{ $lead['price_prepaid'] ?? 0 }}"
         data-stars="{{ $lead['rating_number'] ?? 0 }}"
         data-rating-type="{{ e($lead['rating_type'] ?? '') }}"
         data-same-spot="{{ !empty($lead['same_spot']) ? '1' : '0' }}">
    <div class="card-stripe"></div>
    <div class="card-head">
        <div class="expert-info">
            @php
                $avatarInitials = PicksPageService::expertInitials($lead['expert_name'] ?? '', $lead['ecapper_id'] ?? null);
            @endphp
            @if(!empty($lead['expert_photo']))
            <img src="{{ $lead['expert_photo'] }}"
                 alt="{{ $lead['expert_name'] ?: $avatarInitials }}"
                 class="expert-avatar"
                 width="44"
                 height="44"
                 loading="lazy"
                 decoding="async"
                 onerror="this.hidden=true;this.nextElementSibling&&(this.nextElementSibling.hidden=false);">
            <div class="expert-avatar-placeholder" hidden aria-hidden="true">{{ $avatarInitials }}</div>
            @else
            <div class="expert-avatar-placeholder" aria-hidden="true">{{ $avatarInitials }}</div>
            @endif
            <div class="expert-meta">
                <div class="expert-name">{{ $lead['expert_name'] ?: $lead['ecapper_id'] }}</div>
                <div class="expert-sport">{{ strtoupper($lead['sport'] ?? '') }} · {{ max(count($events), 1) }}-Game Package</div>
            </div>
        </div>
        <div class="card-badges">
            <span class="ticket-badge badge-t-multi">MULTI</span>
            @if(!empty($lead['same_spot']))
            <span class="same-spot-chip">Same spot</span>
            @elseif(!empty($lead['tplay_designation']))
            <span class="tplay-badge">{{ $lead['tplay_designation'] }}</span>
            @endif
        </div>
    </div>

    @php
        $playLine = $lead['line'] ?? $lead['selection'] ?? $lead['title'] ?? 'Multi-Game Package';
        $titleSoft = $lead['title'] ?? '';
        $showTitleSoft = $titleSoft !== '' && strcasecmp(trim($titleSoft), trim((string) $playLine)) !== 0;
        $ratingN = (int) ($lead['rating_number'] ?? 0);
        $ratingType = strtoupper(trim((string) ($lead['rating_type'] ?? '')));
    @endphp
    <div class="card-body">
        <div class="pick-field pick-field-play">
            <div class="pick-field-label">Play</div>
            <div class="pick-line" aria-label="Play">{{ $playLine }}</div>
            @if($showTitleSoft)
            <div class="pick-title pick-title-soft">{{ $titleSoft }}</div>
            @endif
        </div>

        <div class="pick-field pick-field-rating" aria-label="Rating — grade at time of buy">
            <div class="pick-field-head">
                <span class="pick-field-label">Rating</span>
                <span class="grade-at-buy-chip">Grade at time of buy</span>
            </div>
            <div class="rating-strip">
                @if($ratingN > 0)
                <span class="stars">{{ PicksPageService::stars($ratingN) }}</span>
                @else
                <span class="rating-pending">—</span>
                @endif
                @if($ratingType !== '')
                <span class="rating-type">{{ $ratingType }}</span>
                @endif
            </div>
        </div>

        @if(!empty($lead['teaser']))
        <p class="pick-teaser">{!! nl2br(e(strip_tags($lead['teaser']))) !!}</p>
        @endif
        @if(count($events) > 1)
        <div class="multi-events">
            @foreach($events as $ev)
            <div class="multi-event-row">
                <span class="ev-sport">{{ strtoupper($ev['sport'] ?? '') }}</span>
                <span class="ev-team">{{ $ev['team_name'] ?? ($ev['title'] ?? '') }}</span>
                <span class="ev-pick">{{ $ev['line'] ?? trim(($ev['selected_element'] ?? '') . ' ' . ($ev['element_value'] ?? '')) }}</span>
            </div>
            @endforeach
        </div>
        @endif

        @if($earliestExp)
        <div class="pick-field pick-field-locks">
            <div class="pick-field-head">
                <span class="pick-field-label">Locks</span>
                {!! PicksPageService::timeRemaining($earliestExp) !!}
            </div>
            <div class="locks-value">{{ date('D M j, g:ia', strtotime($earliestExp)) }}</div>
        </div>
        @endif
    </div>

    <div class="card-buy">
        <button type="button" class="btn-buy btn-paw js-add-cart" data-pricing="paw" data-pick-key="{{ $pickKey }}" aria-label="Add Pay After Win to cart">
            <span class="buy-label">PAY AFTER WIN</span>
            <span class="buy-price">{{ PicksPageService::pawPrice($lead['price']) }}</span>
            <span class="buy-sub"><i class="fas fa-cart-plus buy-icon" aria-hidden="true"></i> Add to cart</span>
        </button>
        <button type="button" class="btn-buy btn-prepaid js-add-cart" data-pricing="prepaid" data-pick-key="{{ $pickKey }}" aria-label="Add Pre-Paid to cart">
            <span class="buy-label">PRE-PAID</span>
            <span class="buy-price">{{ PicksPageService::prepaidPrice($lead['price'], $lead['price_prepaid'] ?? null) }}</span>
            <span class="buy-sub"><i class="fas fa-cart-plus buy-icon" aria-hidden="true"></i> Add to cart</span>
        </button>
    </div>
    <div class="card-help-row">
        <button type="button" class="btn-ask-help js-ask-help" data-pick-id="{{ $lead['pick_id'] ?? $groupKey }}" aria-label="Need help with this pick">Need help?</button>
        <button type="button" class="btn-cart-link js-card-cart-link js-open-slip" hidden>
            <i class="fas fa-shopping-cart" aria-hidden="true"></i> Cart <span class="js-cart-count" aria-hidden="true"></span>
        </button>
    </div>
</article>
@endforeach
</div>
