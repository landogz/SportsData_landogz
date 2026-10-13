{{-- Middle-left stack: Yesterday Tickets + Purchase Special --}}
@php
  $P = $P ?? [];
  $purchaseCfg = config('romper_marquee.purchase_special', []);
  $purchase = $P['purchase_special'] ?? [];
  if ($purchase === [] || $purchase === null) {
    $purchase = $purchaseCfg;
  }
  $purchaseTitle = (string) ($purchase['title'] ?? $purchaseCfg['title'] ?? 'Purchase Special');
  $purchaseProduct = (string) ($purchase['product'] ?? $purchaseCfg['product'] ?? 'Marquee');
  $purchasePrices = $purchase['prices'] ?? $purchaseCfg['prices'] ?? [];
  $purchaseSteps = $purchase['steps'] ?? $purchaseCfg['steps'] ?? [];
@endphp

<div class="rm-mid-left">
  <section class="rm-foot-card rm-foot-sdx" aria-label="SDXperts report card" data-rm-foot-stats>
    <div class="rm-sdx-tabs" role="tablist" aria-label="Results period">
      <button type="button" class="rm-sdx-tab is-active" data-rm-foot-period="yday" role="tab" aria-selected="true">Yesterday Tickets</button>
      <button type="button" class="rm-sdx-tab" data-rm-foot-period="last7" role="tab" aria-selected="false">Quick Look</button>
      <a
        class="rm-sdx-tab rm-sdx-see-all"
        href="https://www.playbooksports.com/sdexperts/"
        target="_blank"
        rel="noopener noreferrer"
      >See All</a>
    </div>
    <div class="rm-sdx-grid" data-rm-foot-grid aria-live="polite">
      <p class="rm-sdx-empty">Loading SDXperts…</p>
    </div>
  </section>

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
</div>
