{{-- Middle-left stack: Yesterday Tickets + Purchase Special --}}
@php
  $P = $P ?? [];
  $purchase = $P['purchase_special'] ?? [];
  $purchaseTitle = (string) ($purchase['title'] ?? 'Purchase Special');
  $purchaseProduct = (string) ($purchase['product'] ?? 'Marquee');
  $purchasePrices = $purchase['prices'] ?? ['$99 Daily', '$299 Weekly', '$599 Monthly'];
  $purchaseSteps = $purchase['steps'] ?? [1, 2, 3, 4];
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
