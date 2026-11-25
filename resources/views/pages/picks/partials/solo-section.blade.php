@php use App\Services\Picks\PicksPageService; @endphp
<div class="section-head">
    <h2 class="section-title-solo">Solo Picks</h2>
    <div class="section-line"></div>
    <span class="section-badge badge-solo">SOLO</span>
</div>

<div class="cards-grid">
@foreach($solos as $pick)
@php
    $isTop = !empty($pick['tplay_designation']) || !empty($pick['same_spot']);
    $cardClass = 'pick-card' . ($isTop ? ' is-top-play' : '');
    $pickKey = $pick['pick_id'] ?? $pick['group_key'] ?? uniqid('pick');
@endphp
<article class="{{ $cardClass }}"
         data-pick-id="{{ $pick['pick_id'] ?? '' }}"
         data-group-key="{{ $pick['group_key'] ?? '' }}"
         data-title="{{ e($pick['title'] ?? '') }}"
         data-line="{{ e($pick['line'] ?? '') }}"
         data-expert="{{ e($pick['expert_name'] ?? '') }}"
         data-sport="{{ e($pick['sport'] ?? '') }}"
         data-price="{{ $pick['price'] ?? 0 }}"
         data-price-prepaid="{{ $pick['price_prepaid'] ?? 0 }}"
         data-stars="{{ $pick['rating_number'] ?? 0 }}"
         data-rating-type="{{ e($pick['rating_type'] ?? '') }}"
         data-same-spot="{{ !empty($pick['same_spot']) ? '1' : '0' }}">
    <div class="card-stripe"></div>
    <div class="card-head">
        <div class="expert-info">
            @php
                $avatarInitials = PicksPageService::expertInitials($pick['expert_name'] ?? '', $pick['ecapper_id'] ?? null);
            @endphp
            @if(!empty($pick['expert_photo']))
            <img src="{{ $pick['expert_photo'] }}"
                 alt="{{ $pick['expert_name'] ?: $avatarInitials }}"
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
                <div class="expert-name">{{ $pick['expert_name'] ?: $pick['ecapper_id'] }}</div>
                <div class="expert-sport">{{ strtoupper($pick['sport'] ?? '') }}</div>
            </div>
        </div>
        <div class="card-badges">
            <span class="ticket-badge badge-t-solo">SOLO</span>
            @if(!empty($pick['same_spot']))
            <span class="same-spot-chip">Same spot</span>
            @elseif(!empty($pick['tplay_designation']))
            <span class="tplay-badge">{{ $pick['tplay_designation'] }}</span>
            @endif
        </div>
    </div>

    @php
        $playLine = $pick['line'] ?? $pick['selection'] ?? $pick['title'] ?? '';
        $titleSoft = $pick['title'] ?? '';
        $showTitleSoft = $titleSoft !== '' && strcasecmp(trim($titleSoft), trim((string) $playLine)) !== 0;
        $ratingN = (int) ($pick['rating_number'] ?? 0);
        $ratingType = strtoupper(trim((string) ($pick['rating_type'] ?? '')));
    @endphp
    <div class="card-body">
        <div class="pick-field pick-field-play">
            <div class="pick-field-label">Play</div>
            <div class="pick-line" aria-label="Play">{{ $playLine !== '' ? $playLine : ('Pick #' . ($pick['pick_id'] ?? '')) }}</div>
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

        @if(!empty($pick['teaser']))
        <p class="pick-teaser">{!! nl2br(e(strip_tags($pick['teaser']))) !!}</p>
        @endif

        @if(!empty($pick['expiration_date']) || !empty($pick['event_datetime']))
        <div class="pick-field pick-field-locks">
            <div class="pick-field-head">
                <span class="pick-field-label">{{ !empty($pick['expiration_date']) ? 'Locks' : 'Game' }}</span>
                {!! PicksPageService::timeRemaining($pick['expiration_date'] ?? null) !!}
            </div>
            <div class="locks-value">
                @if(!empty($pick['expiration_date']))
                {{ date('D M j, g:ia', strtotime($pick['expiration_date'])) }}
                @else
                {{ date('D M j, g:ia', strtotime($pick['event_datetime'])) }}
                @endif
            </div>
            @if(!empty($pick['expiration_date']) && !empty($pick['event_datetime']) && $pick['event_datetime'] !== $pick['expiration_date'])
            <div class="locks-sub">Game · {{ date('D M j, g:ia', strtotime($pick['event_datetime'])) }}</div>
            @endif
        </div>
        @endif
    </div>

    <div class="card-buy">
        <button type="button" class="btn-buy btn-paw js-add-cart" data-pricing="paw" data-pick-key="{{ $pickKey }}" aria-label="Add Pay After Win to cart">
            <span class="buy-label">PAY AFTER WIN</span>
            <span class="buy-price">{{ PicksPageService::pawPrice($pick['price']) }}</span>
            <span class="buy-sub"><i class="fas fa-cart-plus buy-icon" aria-hidden="true"></i> Add to cart</span>
        </button>
        <button type="button" class="btn-buy btn-prepaid js-add-cart" data-pricing="prepaid" data-pick-key="{{ $pickKey }}" aria-label="Add Pre-Paid to cart">
            <span class="buy-label">PRE-PAID</span>
            <span class="buy-price">{{ PicksPageService::prepaidPrice($pick['price'], $pick['price_prepaid'] ?? null) }}</span>
            <span class="buy-sub"><i class="fas fa-cart-plus buy-icon" aria-hidden="true"></i> Add to cart</span>
        </button>
    </div>
    <div class="card-help-row">
        <button type="button" class="btn-ask-help js-ask-help" data-pick-id="{{ $pick['pick_id'] ?? '' }}" aria-label="Need help with this pick">Need help?</button>
        <button type="button" class="btn-cart-link js-card-cart-link js-open-slip" hidden>
            <i class="fas fa-shopping-cart" aria-hidden="true"></i> Cart <span class="js-cart-count" aria-hidden="true"></span>
        </button>
    </div>
</article>
@endforeach
</div>
