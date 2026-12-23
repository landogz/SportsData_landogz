@extends('auth.layouts')

@section('content')
@php
  $page = $page ?? [];
  $tokens = $page['tokens'] ?? [];
  $packs = $page['packs'] ?? [];
  $paypalReady = filled($page['paypal_client_id'] ?? null);
  // Two tenders, two gates. Card goes through Accept.js and our own
  // dialog; PayPal draws its own button and runs the member-order flow.
  // Either can be off without taking the other down with it.
  $cardReady = (bool) config('authorizenet.enabled') && filled(config('authorizenet.public_client_key'));
@endphp
@include('auth.members.partials.styles')
@include('auth.members.partials.header', [
  'mcTitle' => 'Token Offer',
  'mcSubtitle' => 'Load Green tokens for board plays. Value packs add Yellow bonus tokens.',
])

<div class="container-fluid px-3 px-md-4 mc-page mc-wrap">
  {{--
    One tile per colour. Yellow and Blue used to share a "Bonus + makeup"
    tile, which hid the one difference that matters: Blue does not spend
    everywhere. The colour is the rule, so each gets its own tile and its own
    plain sentence. Wording follows Marc's matrix - Green real/redeemable,
    Yellow bonus, Blue reusable and picks-only.
  --}}
  <p class="mc-token-total">
    <strong>{{ (int) ($tokens['total'] ?? 0) }} tokens</strong>
    <span>&middot; one token is one dollar &middot; spent Green, then Yellow, then Blue</span>
  </p>

  <div class="mc-grid mc-grid-3 mb-3">
    <div class="mc-stat mc-token mc-token--green">
      <div class="mc-token-top">
        @include('partials.tokens.icon', ['colour' => 'green', 'size' => 20])
        <p class="mc-token-name">Green &middot; Real</p>
        <p class="mc-token-count">{{ (int) ($tokens['purchased'] ?? 0) }}</p>
      </div>
      <p class="mc-token-rule"><b>Redeemable.</b> Spends on picks and in the store.</p>
    </div>
    <div class="mc-stat mc-token mc-token--yellow">
      <div class="mc-token-top">
        @include('partials.tokens.icon', ['colour' => 'yellow', 'size' => 20])
        <p class="mc-token-name">Yellow &middot; Bonus</p>
        <p class="mc-token-count">{{ (int) ($tokens['bonus'] ?? 0) }}</p>
      </div>
      <p class="mc-token-rule"><b>Not redeemable.</b> Spends on picks and in the store.</p>
    </div>
    <div class="mc-stat mc-token mc-token--blue">
      <div class="mc-token-top">
        @include('partials.tokens.icon', ['colour' => 'blue', 'size' => 20])
        <p class="mc-token-name">Blue &middot; Reusable</p>
        <p class="mc-token-count">{{ (int) ($tokens['makeup'] ?? 0) }}</p>
      </div>
      <p class="mc-token-rule"><b>Not redeemable.</b> Picks only &mdash; in the store, category 3 and PKG.</p>
    </div>
  </div>

  <div class="mc-grid mc-grid-3">
    @foreach($packs as $pack)
      @php
        $packGrants = (int) $pack['tokens'] . ' green'
            . (!empty($pack['bonus']) ? ' + ' . (int) $pack['bonus'] . ' yellow' : '')
            . ' tokens';
      @endphp
      <article class="mc-pack {{ !empty($pack['featured']) ? 'is-featured' : '' }}" style="{{ !empty($pack['featured']) ? 'border-color:#ff6b2c;' : '' }}">
        @if(!empty($pack['featured']))
          <span class="mc-badge is-hot">Best value</span>
        @endif
        <h2 style="margin:0;font-size:1.15rem;font-weight:800;color:#0b2545;">{{ $pack['name'] }}</h2>
        <p class="mc-plan-price" style="font-size:1.6rem;">
          ${{ number_format((float) $pack['price'], 0) }}
        </p>
        <p style="margin:0;color:#64748b;">
          <strong style="color:#1f9d63;">{{ (int) $pack['tokens'] }}</strong> green tokens
          @if(!empty($pack['bonus']))
            + <strong style="color:#a37400;">{{ (int) $pack['bonus'] }}</strong> yellow bonus
          @endif
        </p>
        {{--
          Both tenders, side by side. The card runs through our own dialog
          (Accept.js tokenises in the browser); PayPal draws its own button
          and runs the member-order flow, which the webhook can finish if our
          capture call dies in flight. Either gateway can be off on its own.
        --}}
        <div class="mt-auto d-grid gap-2">
          @if($cardReady)
            <button type="button" class="mc-btn mc-btn-primary mc-btn-block"
              data-mc-token="{{ $pack['code'] }}"
              data-mc-name="{{ $pack['name'] }}"
              data-mc-price="{{ number_format((float) $pack['price'], 0) }}"
              data-mc-grants="{{ $packGrants }}">
              Buy with card
            </button>
          @endif
          @if($paypalReady)
            <div data-mc-paypal="{{ $pack['code'] }}" style="min-height:48px;" aria-live="polite"></div>
          @endif
          @unless($cardReady || $paypalReady)
            <a href="mailto:mjr@sportsdata.com" class="mc-btn mc-btn-primary mc-btn-block" style="opacity:.6;">Coming soon · Contact us</a>
          @endunless
        </div>
      </article>
    @endforeach
  </div>
</div>
@endsection

@push('scripts')
@include('auth.members.partials.scripts')
@endpush
