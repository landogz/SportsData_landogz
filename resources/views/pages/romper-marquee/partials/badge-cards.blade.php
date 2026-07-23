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
  $daypartKey = (string) ($daypartCurrent['key'] ?? ($P['mood'] ?? 'morning'));
  $isAfternoon = $daypartKey === 'afternoon';
  $wins = (string) ($footer['wins'] ?? '4');
  $losses = (string) ($footer['losses'] ?? '1');
  $profit = (string) ($footer['profit'] ?? ($footer['units'] ?? '+375'));
  $purchase = $P['purchase_special'] ?? [];
  $purchaseTitle = (string) ($purchase['title'] ?? 'Purchase Special');
  $purchaseProduct = (string) ($purchase['product'] ?? 'Marquee');
  $purchasePrices = $purchase['prices'] ?? ['$99 Daily', '$299 Weekly', '$599 Monthly'];
  $purchaseSteps = $purchase['steps'] ?? [1, 2, 3, 4];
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

  @if($isAfternoon)
    <section class="rm-foot-card rm-foot-flex rm-foot-purchase" aria-label="Purchase Special">
      <div class="rm-purchase">
        <div class="rm-purchase-steps" aria-hidden="true">
          @foreach($purchaseSteps as $step)
            <span>{{ $step }}</span>
          @endforeach
        </div>
        <div class="rm-purchase-copy">
          <div class="rm-purchase-title">{{ $purchaseTitle }}</div>
          <div class="rm-purchase-product">{{ $purchaseProduct }}</div>
          <div class="rm-purchase-prices">
            @foreach($purchasePrices as $price)
              <div>{{ $price }}</div>
            @endforeach
          </div>
        </div>
      </div>
    </section>
  @else
    <section class="rm-foot-card rm-foot-flex" aria-label="Product flex note">
      <p class="rm-foot-note">{{ $flexNote }}</p>
    </section>
  @endif

  @if($isAfternoon)
    <section class="rm-foot-card rm-foot-mix rm-foot-records" aria-label="Records win loss">
      <div class="rm-records">
        <div class="rm-records-brand">
          Sports <span class="rm-records-data">Data</span> <em class="rm-records-marquee">Marquee</em>
          <span class="rm-records-dot">·</span> SDXperts
        </div>
        <div class="rm-records-body">
          <div class="rm-records-side">
            <span class="{{ $footerPeriod === 'yday' ? 'is-active' : '' }}">Y'Day</span>
            <span class="{{ $footerPeriod === 'last7' ? 'is-active' : '' }}">Last 7</span>
          </div>
          <div class="rm-records-board">
            <div class="rm-records-wl">
              <div class="rm-records-cell">
                <div class="rm-records-h">Wins</div>
                <div class="rm-records-v">{{ $wins }}</div>
              </div>
              <div class="rm-records-cell">
                <div class="rm-records-h">Loss</div>
                <div class="rm-records-v">{{ $losses }}</div>
              </div>
            </div>
            <div class="rm-records-profit">
              <span class="rm-records-profit-k">Profit</span>
              <span class="rm-records-profit-v">{{ $profit }}</span>
            </div>
          </div>
          <div class="rm-records-side">
            <span class="{{ $footerPeriod === 'last30' ? 'is-active' : '' }}">Last 30</span>
            <span class="{{ $footerPeriod === 'months' ? 'is-active' : '' }}">Months</span>
          </div>
        </div>
      </div>
    </section>
  @else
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
  @endif
</div>
