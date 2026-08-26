@extends('auth.layouts')

@section('content')
@php
  $hints = ($page['hints'] ?? []);
@endphp
@include('auth.members.partials.styles')
@include('auth.members.partials.header', [
  'mcTitle' => 'Promo',
  'mcSubtitle' => 'Redeem Member Center promo codes for day passes, weekly trials, or bonus tokens.',
])

<div class="container-fluid px-3 px-md-4 mc-page mc-wrap">
  <div class="mc-grid mc-grid-2">
    <div class="mc-card">
      <p class="mc-card-title">Redeem code</p>
      <form id="mcPromoForm" autocomplete="off">
        <div class="mc-field mb-3">
          <label for="mcPromoCode">Promo code</label>
          <input type="text" name="code" id="mcPromoCode" placeholder="e.g. EARLY3" maxlength="40" required>
        </div>
        <button type="submit" class="mc-btn mc-btn-primary mc-btn-block">
          <i class="bi bi-ticket-perforated"></i> Apply promo
        </button>
      </form>
    </div>
    <div class="mc-card">
      <p class="mc-card-title">How promos work</p>
      <ul style="margin:0;padding-left:1.1rem;color:#334155;display:grid;gap:.55rem;">
        @foreach($hints as $hint)
          <li>{{ $hint }}</li>
        @endforeach
      </ul>
      <p style="margin:1rem 0 0;font-size:.85rem;color:#64748b;">
        Codes activate instantly and create an order record under Orders.
      </p>
    </div>
  </div>
</div>
@endsection

@push('scripts')
@include('auth.members.partials.scripts')
@endpush
