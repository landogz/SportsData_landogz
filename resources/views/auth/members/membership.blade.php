@extends('auth.layouts')

@section('content')
@php
  $page = $page ?? [];
  $user = $page['user'] ?? [];
  $sub = $page['subscription'] ?? [];
  $tokens = $page['tokens'] ?? [];
  $active = !empty($sub['active']);
@endphp
@include('auth.members.partials.styles')
@include('auth.members.partials.header', [
  'mcTitle' => 'Membership Cards',
  'mcSubtitle' => 'Your digital Member Center card — plan status, expiry, and token balance.',
])

<div class="container-fluid px-3 px-md-4 mc-page mc-wrap">
  <div class="mc-grid mc-grid-2">
    <div class="mc-member-card">
      <div class="d-flex justify-content-between align-items-start gap-2 position-relative" style="z-index:1;">
        <div>
          <p style="margin:0;font-size:.72rem;letter-spacing:.08em;text-transform:uppercase;opacity:.8;">Sportsdata Member</p>
          <h2 style="margin:.35rem 0 0;font-size:1.4rem;font-weight:800;">{{ $user['name'] ?? 'Member' }}</h2>
          <p style="margin:.25rem 0 0;opacity:.85;font-size:.9rem;">{{ $user['email'] ?? '' }}</p>
        </div>
        @if(!empty($user['image']))
          <img src="{{ $user['image'] }}" alt="" class="mc-avatar" style="object-fit:cover;">
        @else
          <div class="mc-avatar">{{ $user['initials'] ?? '?' }}</div>
        @endif
      </div>
      <div class="mt-4 position-relative" style="z-index:1;">
        <p style="margin:0;font-size:.72rem;letter-spacing:.06em;text-transform:uppercase;opacity:.75;">Plan</p>
        <p style="margin:.2rem 0 0;font-size:1.15rem;font-weight:800;">{{ $sub['plan_name'] ?? 'Free access' }}</p>
        <p style="margin:.35rem 0 0;opacity:.9;">
          {{ $active ? 'Active through '.$sub['expires_label'] : ($sub['expires_label'] ? 'Expired '.$sub['expires_label'] : 'No expiry on file') }}
        </p>
      </div>
      <div class="d-flex flex-wrap justify-content-between align-items-end mt-4 position-relative" style="z-index:1;">
        <div>
          <p style="margin:0;font-size:.72rem;letter-spacing:.06em;text-transform:uppercase;opacity:.75;">Member since</p>
          <p style="margin:.15rem 0 0;font-weight:700;">{{ $page['member_since'] ?? '—' }}</p>
        </div>
        <div style="text-align:right;">
          <p style="margin:0;font-size:.72rem;letter-spacing:.06em;text-transform:uppercase;opacity:.75;">Tokens</p>
          <p style="margin:.15rem 0 0;font-weight:800;font-size:1.2rem;">{{ (int) ($tokens['total'] ?? 0) }}</p>
        </div>
      </div>
    </div>

    <div class="mc-card">
      <p class="mc-card-title">Card actions</p>
      <p style="color:#64748b;margin:0 0 1rem;">Keep your membership current with the gateway plans or add tokens for board plays.</p>
      <div class="d-grid gap-2">
        <a href="{{ route('subscriptions') }}" class="mc-btn mc-btn-primary">
          <i class="bi bi-journal-check"></i> {{ $active ? 'Extend subscription' : 'Choose a plan' }}
        </a>
        <a href="{{ route('token') }}" class="mc-btn mc-btn-dark"><i class="bi bi-gift"></i> Add tokens</a>
        <a href="{{ route('promo') }}" class="mc-btn mc-btn-ghost"><i class="bi bi-megaphone"></i> Redeem promo</a>
        <a href="{{ route('orders') }}" class="mc-btn mc-btn-ghost"><i class="bi bi-cart"></i> View orders</a>
      </div>
      <div class="mt-3">
        <span class="mc-badge {{ $active ? 'is-active' : 'is-expired' }}">{{ $sub['status_label'] ?? 'No plan' }}</span>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
@include('auth.members.partials.scripts')
@endpush
