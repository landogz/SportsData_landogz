{{-- Bottom row — matches Morning Card mockup --}}
@php
  $footer = $footer ?? [];
  $footerPeriod = $footerPeriod ?? 'yday';
  $flexNote = $P['flex_note'] ?? 'Think of this like a Flex Box what we are selling maybe this is the product - after auth';
  $mixNote = $P['mix_note'] ?? 'These are the 4 box companions mix N Match - choose - some text';
@endphp

<div class="rm-footer">
  <section class="rm-foot-card rm-foot-stats" aria-label="Period summary">
    <div class="rm-foot-inner">
      <div class="rm-periods">
        <span class="{{ $footerPeriod === 'yday' ? 'is-active' : '' }}">YDay</span>
        <span class="{{ $footerPeriod === 'last7' ? 'is-active' : '' }}">Last 7</span>
        <span class="{{ $footerPeriod === 'last30' ? 'is-active' : '' }}">Last 30</span>
      </div>
      <div class="rm-wl-box">
        <div class="rm-wl-row">
          <span class="rm-chip w">{{ $footer['wins'] ?? 'W' }}</span>
          <span class="rm-chip l">{{ $footer['losses'] ?? 'L' }}</span>
        </div>
        <span class="rm-chip u">{{ $footer['units'] ?? '+u' }}</span>
      </div>
      <div class="rm-metrics">
        <div>{{ $footer['risk_label'] ?? 'Risk xxxx' }}</div>
        <div>{{ $footer['roi_label'] ?? 'ROI %x.x' }}</div>
      </div>
    </div>
  </section>

  <section class="rm-foot-card rm-foot-flex" aria-label="Product flex note">
    <p class="rm-foot-note">{{ $flexNote }}</p>
  </section>

  <section class="rm-foot-card rm-foot-mix" aria-label="Companions note">
    <p class="rm-foot-note">{{ $mixNote }}</p>
  </section>
</div>
