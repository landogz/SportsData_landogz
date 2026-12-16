@extends('auth.layouts')

@section('content')
@php
  $page = $page ?? [];
  $tokens = $page['tokens'] ?? [];
  $packs = $page['packs'] ?? [];
  $paypalReady = filled($page['paypal_client_id'] ?? null);
@endphp
@include('auth.members.partials.styles')
@include('auth.members.partials.header', [
  'mcTitle' => 'Token Offer',
  'mcSubtitle' => 'Load tokens for board plays. Bonus tokens are included on value packs.',
])

<div class="container-fluid px-3 px-md-4 mc-page mc-wrap">
  <div class="mc-grid mc-grid-3 mb-3">
    <div class="mc-stat">
      <div class="mc-stat-icon is-orange"><i class="bi bi-wallet2"></i></div>
      <div>
        <p class="mc-stat-label">Total tokens</p>
        <p class="mc-stat-value">{{ (int) ($tokens['total'] ?? 0) }}</p>
      </div>
    </div>
    <div class="mc-stat">
      <div class="mc-stat-icon is-green"><i class="bi bi-plus-circle"></i></div>
      <div>
        <p class="mc-stat-label">Purchased</p>
        <p class="mc-stat-value">{{ (int) ($tokens['purchased'] ?? 0) }}</p>
      </div>
    </div>
    <div class="mc-stat">
      <div class="mc-stat-icon is-blue"><i class="bi bi-stars"></i></div>
      <div>
        <p class="mc-stat-label">Bonus + makeup</p>
        <p class="mc-stat-value">{{ (int) ($tokens['bonus'] ?? 0) + (int) ($tokens['makeup'] ?? 0) }}</p>
      </div>
    </div>
  </div>

  <div class="mc-grid mc-grid-3">
    @foreach($packs as $pack)
      <article class="mc-pack {{ !empty($pack['featured']) ? 'is-featured' : '' }}" style="{{ !empty($pack['featured']) ? 'border-color:#ff6b2c;' : '' }}">
        @if(!empty($pack['featured']))
          <span class="mc-badge is-hot">Best value</span>
        @endif
        <h2 style="margin:0;font-size:1.15rem;font-weight:800;color:#0b2545;">{{ $pack['name'] }}</h2>
        <p class="mc-plan-price" style="font-size:1.6rem;">
          ${{ number_format((float) $pack['price'], 0) }}
        </p>
        <p style="margin:0;color:#64748b;">
          <strong style="color:#0b2545;">{{ (int) $pack['tokens'] }}</strong> tokens
          @if(!empty($pack['bonus']))
            + <strong style="color:#059669;">{{ (int) $pack['bonus'] }}</strong> bonus
          @endif
        </p>
        @if($paypalReady)
          <div class="mt-auto" data-mc-paypal="{{ $pack['code'] }}" style="min-height:48px;" aria-live="polite"></div>
        @else
          <a href="mailto:mjr@sportsdata.com" class="mc-btn mc-btn-primary mc-btn-block mt-auto" style="opacity:.6;">Coming soon · Contact us</a>
        @endif
      </article>
    @endforeach
  </div>
</div>
@endsection

@push('scripts')
@include('auth.members.partials.scripts')
@endpush
