@extends('auth.layouts')

@section('content')
@php
  $page = $page ?? [];
  $user = $page['user'] ?? [];
  $sub = $page['subscription'] ?? [];
  $tokens = $page['tokens'] ?? [];
  $plans = $page['plans'] ?? [];
  $links = $page['quick_links'] ?? [];
  $orders = $page['recent_orders'] ?? [];
  $products = $page['products'] ?? [];
  $insidescore = $page['insidescore'] ?? [];
  $active = !empty($sub['active']);
@endphp
@include('auth.members.partials.styles')
@include('auth.members.partials.header', [
  'mcTitle' => 'Dashboard',
  'mcSubtitle' => 'Welcome back, ' . ($user['name'] ?? 'Member') . '. Manage access, tokens, and your gateway plans.',
  'mcCrumbs' => [
    ['label' => 'Member Center', 'url' => route('member')],
    ['label' => 'Dashboard'],
  ],
])

<div class="container-fluid px-3 px-md-4 mc-page mc-wrap">
  <div class="mc-grid mc-grid-3 mb-3">
    <div class="mc-stat">
      <div class="mc-stat-icon is-orange"><i class="bi bi-shield-check"></i></div>
      <div>
        <p class="mc-stat-label">Subscription</p>
        <p class="mc-stat-value">{{ $sub['status_label'] ?? 'No plan' }}</p>
        <span class="mc-badge {{ $active ? 'is-active' : (!empty($sub['expires_at']) ? 'is-expired' : 'is-none') }}">
          {{ $sub['plan_name'] ?? 'Free access' }}
        </span>
      </div>
    </div>
    <div class="mc-stat">
      <div class="mc-stat-icon is-green"><i class="bi bi-coin"></i></div>
      <div>
        <p class="mc-stat-label">Token balance</p>
        <p class="mc-stat-value">{{ (int) ($tokens['total'] ?? 0) }}</p>
      </div>
    </div>
    <div class="mc-stat">
      <div class="mc-stat-icon is-blue"><i class="bi bi-clock-history"></i></div>
      <div>
        <p class="mc-stat-label">Last login</p>
        <p class="mc-stat-value" style="font-size:1.05rem;">{{ $user['last_login_at'] ?? 'Never' }}</p>
      </div>
    </div>
  </div>

  <div class="mc-grid mc-grid-2 mb-3">
    <div class="mc-card">
      <p class="mc-card-title">Access status</p>
      @if($active)
        <p style="margin:0 0 .35rem;font-weight:700;color:#0b2545;">{{ $sub['plan_name'] }} is live</p>
        <p style="margin:0;color:#64748b;">Expires {{ $sub['expires_label'] }}</p>
      @else
        <p style="margin:0 0 .75rem;color:#64748b;">No active gateway plan. Unlock Early ($3), Daily ($5), or Weekly ($15).</p>
      @endif
      <div class="mt-3 d-flex flex-wrap gap-2">
        <a href="{{ route('subscriptions') }}" class="mc-btn mc-btn-primary">View plans</a>
        <a href="{{ route('memberships') }}" class="mc-btn mc-btn-ghost">Membership card</a>
      </div>
    </div>
    <div class="mc-card">
      <p class="mc-card-title">Token breakdown</p>
      <div class="mc-grid mc-grid-3" style="gap:.65rem;">
        <div>
          <p class="mc-stat-label">Purchased</p>
          <p class="mc-stat-value" style="font-size:1.2rem;">{{ (int) ($tokens['purchased'] ?? 0) }}</p>
        </div>
        <div>
          <p class="mc-stat-label">Bonus</p>
          <p class="mc-stat-value" style="font-size:1.2rem;">{{ (int) ($tokens['bonus'] ?? 0) }}</p>
        </div>
        <div>
          <p class="mc-stat-label">Makeup</p>
          <p class="mc-stat-value" style="font-size:1.2rem;">{{ (int) ($tokens['makeup'] ?? 0) }}</p>
        </div>
      </div>
      <a href="{{ route('token') }}" class="mc-btn mc-btn-dark mt-3">Token offers</a>
    </div>
  </div>

  <div class="mc-card mb-3">
    <p class="mc-card-title">Your boards</p>
    <div class="mc-product-grid">
      @forelse($products as $product)
        @php
          $locked = !empty($product['locked']);
          $cta = $product['cta'] ?? ['url' => $product['url'] ?? '#', 'label' => 'Open board'];
        @endphp
        <div class="mc-product {{ $locked ? 'is-locked' : 'is-open' }}">
          <div class="mc-product-head">
            <h3>{{ $product['label'] ?? $product['code'] }}</h3>
            @if($locked)
              <span class="mc-badge is-expired">Locked</span>
            @else
              <span class="mc-badge is-active">Open</span>
            @endif
          </div>
          <a href="{{ $cta['url'] }}" class="mc-btn {{ $locked ? 'mc-btn-primary' : 'mc-btn-dark' }} mc-btn-block">
            {{ $cta['label'] ?? 'Open board' }}
          </a>
        </div>
      @empty
        <p style="margin:0;color:#64748b;">Product cards load from your entitlements.</p>
      @endforelse
    </div>
    <p class="mc-promo-hint mt-3 mb-0">Promo trials: try <strong>EARLY3</strong> or <strong>WEEK15</strong> on the <a href="{{ route('promo') }}">Promo</a> page.</p>
  </div>

  <div class="mc-card mb-3">
    <p class="mc-card-title">Quick links</p>
    <div class="mc-links">
      @foreach($links as $link)
        <a class="mc-link" href="{{ $link['url'] }}">
          <i class="bi {{ $link['icon'] }}" aria-hidden="true"></i>
          <span>{{ $link['label'] }}</span>
        </a>
      @endforeach
    </div>
  </div>

  <div class="mc-card mb-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
      <p class="mc-card-title mb-0">Gateway plans</p>
      <a href="{{ route('subscriptions') }}" class="mc-btn mc-btn-ghost" style="width:auto;min-height:40px;">See all</a>
    </div>
    <div class="mc-grid mc-grid-3">
      @foreach($plans as $plan)
        <div class="mc-plan {{ !empty($plan['featured']) ? 'is-featured' : '' }}">
          @if(!empty($plan['featured']))
            <span class="mc-badge is-hot">Most popular</span>
          @endif
          <div style="font-size:1.4rem;color:{{ $plan['accent'] ?? '#0b2545' }};"><i class="bi {{ $plan['icon'] ?? 'bi-star' }}"></i></div>
          <h3 style="margin:0;font-size:1.05rem;font-weight:800;color:#0b2545;">{{ $plan['name'] }}</h3>
          <p style="margin:0;color:#64748b;font-size:.85rem;">{{ $plan['tagline'] ?? '' }}</p>
          <p class="mc-plan-price">${{ number_format((float) $plan['price'], 0) }} <span>/ {{ $plan['interval'] ?? 'day' }}</span></p>
          <button type="button" class="mc-btn mc-btn-primary mc-btn-block"
            data-mc-subscribe="{{ $plan['code'] }}"
            data-mc-name="{{ $plan['name'] }}"
            data-mc-price="{{ number_format((float) $plan['price'], 2, '.', '') }}">
            Activate
          </button>
        </div>
      @endforeach
    </div>
  </div>

  @include('auth.members.partials.insidescore-cards', ['insidescore' => $insidescore])

  <div class="mc-card">
    <p class="mc-card-title">Recent orders</p>
    @if(count($orders))
      <div class="mc-table-wrap">
        <table class="mc-table">
          <thead>
            <tr>
              <th>Order</th>
              <th>Amount</th>
              <th>Status</th>
              <th>When</th>
            </tr>
          </thead>
          <tbody>
            @foreach($orders as $order)
              <tr>
                <td>{{ $order['label'] }}</td>
                <td>{{ $order['amount_label'] }}</td>
                <td><span class="mc-badge is-active">{{ $order['status'] }}</span></td>
                <td>{{ $order['created_at'] }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @else
      <div class="mc-empty">
        <i class="bi bi-receipt"></i>
        No orders yet. Activate a plan or grab tokens to get started.
      </div>
    @endif
  </div>
</div>
@endsection

@push('scripts')
@include('auth.members.partials.scripts')
@endpush
