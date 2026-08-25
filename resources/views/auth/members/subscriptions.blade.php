@extends('auth.layouts')

@section('content')
@php
  $page = $page ?? [];
  $sub = $page['subscription'] ?? [];
  $plans = $page['plans'] ?? [];
  $active = !empty($sub['active']);
@endphp
@include('auth.members.partials.styles')
@include('auth.members.partials.header', [
  'mcTitle' => 'Subscriptions',
  'mcSubtitle' => 'Member Center gateway — $3 Early Access · $5 Daily Full · $15 Weekly.',
])

<div class="container-fluid px-3 px-md-4 mc-page mc-wrap">
  <div class="mc-card mb-3">
    <p class="mc-card-title">Current plan</p>
    <div class="d-flex flex-wrap align-items-center gap-2">
      <span class="mc-badge {{ $active ? 'is-active' : (!empty($sub['expires_at']) ? 'is-expired' : 'is-none') }}">
        {{ $sub['status_label'] ?? 'No plan' }}
      </span>
      <strong style="color:#0b2545;">{{ $sub['plan_name'] ?? 'Free teaser access' }}</strong>
      @if(!empty($sub['expires_label']))
        <span style="color:#64748b;">· Expires {{ $sub['expires_label'] }}</span>
      @endif
    </div>
    <p style="margin:.75rem 0 0;color:#64748b;font-size:.9rem;">
      Activating a plan extends from your current expiry if you are already active.
    </p>
  </div>

  <div class="mc-grid mc-grid-3">
    @foreach($plans as $plan)
      <article class="mc-plan {{ !empty($plan['featured']) ? 'is-featured' : '' }}">
        @if(!empty($plan['featured']))
          <span class="mc-badge is-hot">Recommended</span>
        @endif
        <div style="font-size:1.6rem;color:{{ $plan['accent'] ?? '#0b2545' }};"><i class="bi {{ $plan['icon'] ?? 'bi-star' }}"></i></div>
        <h2 style="margin:0;font-size:1.15rem;font-weight:800;color:#0b2545;">{{ $plan['name'] }}</h2>
        <p style="margin:0;color:#64748b;">{{ $plan['tagline'] ?? '' }}</p>
        <p class="mc-plan-price">
          ${{ number_format((float) $plan['price'], 0) }}
          <span>/ {{ $plan['interval'] ?? 'day' }}</span>
        </p>
        <ul>
          @foreach(($plan['features'] ?? []) as $feat)
            <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i><span>{{ $feat }}</span></li>
          @endforeach
        </ul>
        <button type="button" class="mc-btn mc-btn-primary mc-btn-block mt-auto"
          data-mc-subscribe="{{ $plan['code'] }}"
          data-mc-name="{{ $plan['name'] }}"
          data-mc-price="{{ number_format((float) $plan['price'], 2, '.', '') }}">
          {{ ($sub['plan_code'] ?? '') === ($plan['code'] ?? '') && $active ? 'Extend plan' : 'Activate plan' }}
        </button>
      </article>
    @endforeach
  </div>
</div>
@endsection

@push('scripts')
@include('auth.members.partials.scripts')
@endpush
