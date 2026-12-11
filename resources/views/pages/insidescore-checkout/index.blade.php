@extends('layouts.default')

@section('seo_title', 'InsideScore Checkout · SportsData')

@section('content')
@php
  $pkgLabels = ['basic' => 'Basic', 'stats' => 'Stats', 'exotics' => 'Exotics'];
  $memLabels = ['member' => 'Member', 'vip' => 'VIP'];
  $prefillPkg = $pkgLabels[$prefill['package'] ?? ''] ?? null;
  $prefillMem = $memLabels[$prefill['membership'] ?? ''] ?? null;
  $paypalReady = filled($paypalClientId ?? null);
@endphp
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;600;700&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
@include('pages.insidescore-checkout.partials.styles')

<div class="isc-page"
     id="isc-checkout-root"
     data-options-url="{{ url('/api/v1/insidescore/checkout/options') }}"
     data-quote-url="{{ url('/api/v1/insidescore/checkout/quote') }}"
     data-orders-url="{{ url('/api/v1/insidescore/checkout/orders') }}"
     data-login-url="{{ route('login', ['redirect' => request()->getRequestUri()]) }}"
     data-member-url="{{ route('member') }}"
     data-paypal-client-id="{{ $paypalClientId }}"
     data-prefill-inmate="{{ $prefill['inmate'] }}"
     data-prefill-package="{{ $prefill['package'] }}"
     data-prefill-membership="{{ $prefill['membership'] }}">

  <div class="isc-hero">
    <a class="isc-back" href="{{ route('insidescore.pricing') }}">
      <span aria-hidden="true">←</span> Pricing
    </a>
    <h1>Checkout</h1>
    <p class="isc-sub">One-time payment for InsideScore. No auto-charge — renew anytime from your Member page.</p>
    @unless($paypalReady)
      <p class="isc-prefill" role="status">
        Online checkout is coming soon. Contact us at
        <a href="mailto:mjr@sportsdata.com">mjr@sportsdata.com</a>
        to subscribe.
      </p>
    @endunless
    @if($prefillPkg || $prefillMem)
      <p class="isc-prefill" role="status">
        Preselected:
        @if($prefillMem)<span class="isc-prefill-chip">{{ $prefillMem }}</span>@endif
        @if($prefillPkg)<span class="isc-prefill-chip">{{ $prefillPkg }} package</span>@endif
        — change below anytime.
      </p>
    @endif
    <div class="isc-trust" aria-label="Checkout assurances">
      <span>Secure PayPal checkout</span>
      <span>No auto-charge</span>
      <span>Cancel by not renewing</span>
    </div>
  </div>

  <nav class="isc-progress" aria-label="Checkout progress">
    <ol class="isc-progress-list">
      <li class="isc-progress-item is-current" data-isc-step="1">
        <span class="isc-progress-num" aria-hidden="true">1</span>
        <span class="isc-progress-label">Plans</span>
      </li>
      <li class="isc-progress-item" data-isc-step="2">
        <span class="isc-progress-num" aria-hidden="true">2</span>
        <span class="isc-progress-label">Recipient</span>
      </li>
      <li class="isc-progress-item" data-isc-step="3">
        <span class="isc-progress-num" aria-hidden="true">3</span>
        <span class="isc-progress-label">Pay</span>
      </li>
    </ol>
  </nav>

  <div
    class="isc-error-summary"
    id="isc-error-summary"
    role="alert"
    tabindex="-1"
    hidden
    aria-labelledby="isc-error-summary-title"
  >
    <p class="isc-error-summary-title" id="isc-error-summary-title">There is a problem</p>
    <ul id="isc-error-summary-list"></ul>
  </div>

  <div class="isc-form" id="isc-form">
    <div class="isc-layout">
      <div class="isc-main">
        <div class="isc-card" id="isc-step-plans">
          <span class="isc-step">Step 1 of 3</span>
          <h2>Membership add-on</h2>
          <p class="isc-hint isc-hint-tight">Annual perks for <strong>inmate package rates</strong> (Basic $7 Member / $5 VIP). Does not change your Member Center Subscription or extend the inmate data clock by itself.</p>
          <div class="isc-seg" id="isc-membership-seg" role="group" aria-label="Membership">
            <button type="button" data-value="" class="is-active" aria-pressed="true">None</button>
            <button type="button" data-value="member" aria-pressed="false">Member<span class="isc-seg-price">$14 / year</span></button>
            <button type="button" data-value="vip" aria-pressed="false">VIP<span class="isc-seg-price">$25 / year</span></button>
          </div>
        </div>

        <div class="isc-card">
          <span class="isc-step">Step 1 of 3 · Package</span>
          <h2>Package · 30 days</h2>
          <p class="isc-hint isc-hint-tight">Basic <strong>$9 / month</strong> · Member <strong>$7/mo</strong> · VIP <strong>$5/mo</strong> (when Member/VIP is in this cart or already active).</p>
          <div class="isc-seg" id="isc-package-seg" role="group" aria-label="Package">
            <button type="button" data-value="" class="is-active" aria-pressed="true">None</button>
            <button type="button" data-value="basic" aria-pressed="false">Basic<span class="isc-seg-price">$9 / mo</span></button>
            <button type="button" data-value="stats" aria-pressed="false">Stats<span class="isc-seg-price">$19 / mo</span></button>
            <button type="button" data-value="exotics" aria-pressed="false">Exotics<span class="isc-seg-price">$29 / mo</span></button>
          </div>
        </div>

        <div class="isc-card" id="isc-step-recipient">
          <span class="isc-step">Step 2 of 3</span>
          <h2>Who is this for?</h2>
          <p class="isc-hint isc-hint-tight">
            Prefer a <strong>name</strong> (Inmate ID is a bonus). Leave both blank to give to the
            <strong>general donation pool</strong> — we’ll place it where it’s needed.
          </p>
          <div class="isc-grid isc-grid-2">
            <div class="isc-field" id="isc-field-name">
              <label for="isc-inmate-name">Inmate name <span class="isc-label-soft">(recommended)</span></label>
              <input id="isc-inmate-name" name="inmate_name" autocomplete="name" maxlength="120" placeholder="e.g. Jose’s son">
            </div>
            <div class="isc-field" id="isc-field-number">
              <label for="isc-inmate-number">Inmate ID <span class="isc-label-soft">(optional)</span></label>
              <input id="isc-inmate-number" name="inmate_number" autocomplete="off" maxlength="32" inputmode="text" placeholder="If you have it">
            </div>
            <div class="isc-field isc-field-full" id="isc-field-facility">
              <label for="isc-facility-filter">Facility <span class="isc-label-soft">(optional)</span></label>
              <input
                type="search"
                id="isc-facility-filter"
                class="isc-facility-filter"
                placeholder="Search 100+ facilities…"
                autocomplete="off"
                aria-controls="isc-facility"
              >
              <label for="isc-facility" class="isc-sr-only">Facility list</label>
              <select id="isc-facility" name="inmate_facility_id" aria-describedby="isc-facility-hint" size="1">
                <option value="">Select facility</option>
                @foreach(($facilities ?? []) as $facility)
                  <option value="{{ $facility->id }}">{{ $facility->name }}</option>
                @endforeach
              </select>
              <p class="isc-hint" id="isc-facility-hint">Type to filter, then pick from the list — leave blank if unsure.</p>
            </div>
          </div>
        </div>
      </div>

      <aside class="isc-aside" id="isc-step-pay">
        <div class="isc-card isc-pay-card">
          <span class="isc-step">Step 3 of 3</span>
          <h2>Order summary</h2>
          <div id="isc-summary"><p class="isc-hint">Select a membership and/or package to see the total.</p></div>
          <span class="isc-badge">No auto-charge</span>
          <div id="isc-paypal-buttons" aria-live="polite"></div>
          <p class="isc-hint" id="isc-paypal-hint">PayPal buttons appear after you pick a plan.</p>
        </div>
      </aside>
    </div>
  </div>

  <div class="isc-mobile-pay" id="isc-mobile-pay" hidden>
    <div class="isc-mobile-pay-inner">
      <div class="isc-mobile-pay-copy">
        <span class="isc-mobile-pay-label">Total</span>
        <strong class="isc-mobile-pay-total" id="isc-mobile-total">—</strong>
      </div>
      <a class="isc-mobile-pay-cta" href="#isc-step-pay">Continue to PayPal</a>
    </div>
  </div>

  <div class="isc-receipt" id="isc-receipt" aria-live="polite" hidden>
    <div class="isc-receipt-card">
      <div class="isc-receipt-icon" aria-hidden="true">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle cx="12" cy="12" r="11" stroke="currentColor" stroke-width="1.75"/>
          <path d="M7 12.5l3.2 3.2L17 8.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </div>
      <p class="isc-receipt-kicker">Payment successful</p>
      <h2 class="isc-receipt-title" id="isc-receipt-title">Thank you</h2>
      <p class="isc-receipt-amount" id="isc-receipt-amount"></p>
      <p class="isc-receipt-lead" id="isc-receipt-lead"></p>
      <dl class="isc-receipt-meta" id="isc-receipt-meta"></dl>
      <div class="isc-receipt-actions">
        <a class="isc-cta-member" href="{{ route('member') }}">View on Member page</a>
        <a class="isc-cta-ghost" href="{{ route('insidescore.pricing') }}">Back to pricing</a>
      </div>
    </div>
  </div>
</div>
@endsection

@section('pagescript')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/modules/insidescore-checkout/checkout.js') }}?v=9"></script>
@endsection
