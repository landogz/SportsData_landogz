{{-- Bottom row — matches Morning Card mockup --}}
@php
  $footer = $footer ?? [];
  $footerPeriod = $footerPeriod ?? 'yday';
  $flexNote = $P['flex_note'] ?? 'Think of this like a Flex Box what we are selling maybe this is the product - after auth';
  $daypart = $P['daypart'] ?? [];
  $daypartCurrent = $daypart['current'] ?? ['key' => 'morning', 'label' => 'Morning Review'];
  $daypartNext = $daypart['next'] ?? ['key' => 'afternoon', 'label' => 'Afternoon'];
  $startsAtMs = (int) ($daypart['starts_at_ms'] ?? 0);
  $daypartImage = (string) ($daypartCurrent['image'] ?? ($P['skyline'] ?? 'img/romper-marquee/skyline-morning.jpg'));
  $daypartBgUrl = asset(ltrim($daypartImage, '/'));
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
        <div class="rm-metric">
          <span class="rm-metric-k">Risk</span>
          <span class="rm-metric-v">{{ $footer['risk_value'] ?? 'xxxx' }}</span>
        </div>
        <div class="rm-metric">
          <span class="rm-metric-k">ROI</span>
          <span class="rm-metric-v">{{ $footer['roi_value'] ?? '%x.x' }}</span>
        </div>
      </div>
    </div>
  </section>

  <section class="rm-foot-card rm-foot-flex" aria-label="Product flex note">
    <p class="rm-foot-note">{{ $flexNote }}</p>
  </section>

  <section
    class="rm-foot-card rm-foot-mix"
    aria-label="Daypart countdown"
    data-rm-starts-at="{{ $startsAtMs }}"
    style="--rm-daypart-bg: url('{{ $daypartBgUrl }}');"
  >
    <div class="rm-daypart">
      <div class="rm-countdown" role="timer" aria-live="polite">
        <div class="rm-countdown-label">
          <span class="rm-countdown-kicker">Starting On</span>
          <span class="rm-countdown-next">{{ $daypartNext['label'] ?? 'Next' }}</span>
          <span class="rm-countdown-arrow" aria-hidden="true">➜</span>
        </div>
        <div class="rm-countdown-grid">
          <div class="rm-countdown-unit">
            <span class="rm-countdown-val" data-rm-unit="days">0</span>
            <span class="rm-countdown-lab">Days</span>
          </div>
          <div class="rm-countdown-unit">
            <span class="rm-countdown-val" data-rm-unit="hours">00</span>
            <span class="rm-countdown-lab">Hours</span>
          </div>
          <div class="rm-countdown-unit">
            <span class="rm-countdown-val" data-rm-unit="minutes">00</span>
            <span class="rm-countdown-lab">Minutes</span>
          </div>
          <div class="rm-countdown-unit">
            <span class="rm-countdown-val" data-rm-unit="seconds">00</span>
            <span class="rm-countdown-lab">Seconds</span>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
