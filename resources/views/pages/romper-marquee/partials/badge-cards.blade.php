{{-- Middle-left stack: Yesterday Tickets + Purchase Special --}}
@php
  $P = $P ?? [];
  $purchaseCfg = config('romper_marquee.purchase_special', []);
  $purchase = $P['purchase_special'] ?? [];
  if ($purchase === [] || $purchase === null) {
    $purchase = $purchaseCfg;
  }
  $purchaseTitle = (string) ($purchase['title'] ?? $purchaseCfg['title'] ?? '5-Pack');
  $purchaseSubtitle = (string) ($purchase['subtitle'] ?? $purchaseCfg['subtitle'] ?? '');
  $purchasePack = $purchase['pack'] ?? $purchaseCfg['pack'] ?? [];
  $purchaseRetail = (string) ($purchase['retail'] ?? $purchaseCfg['retail'] ?? '');
  $purchasePrepaid = (string) ($purchase['prepaid'] ?? $purchaseCfg['prepaid'] ?? '');
  $purchasePrepaidNote = (string) ($purchase['prepaid_note'] ?? $purchaseCfg['prepaid_note'] ?? '');
  $purchaseVip = (string) ($purchase['vip_line'] ?? $purchaseCfg['vip_line'] ?? 'Marquee included');
  $purchaseButton = (string) ($purchase['button'] ?? $purchaseCfg['button'] ?? 'Join VIP');
  $purchaseSave = (string) ($purchase['save'] ?? $purchaseCfg['save'] ?? '');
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

  <section class="rm-foot-card rm-foot-flex rm-foot-purchase" aria-label="5-Pack">
    <div class="rm-purchase">
      @if($purchaseSave !== '')
        <span class="rm-purchase-save">{{ $purchaseSave }}</span>
      @endif
      <div class="rm-purchase-head">
        <div class="rm-purchase-title">{{ $purchaseTitle }}</div>
        @if($purchaseSubtitle !== '')
          <p class="rm-purchase-sub">{{ $purchaseSubtitle }}</p>
        @endif
      </div>
      <ul class="rm-purchase-pack">
        @foreach($purchasePack as $row)
          <li>
            <span class="rm-purchase-pack-name">{{ $row['name'] ?? '' }}</span>
            <span class="rm-purchase-pack-price">{{ $row['price'] ?? '' }}</span>
          </li>
        @endforeach
      </ul>
      <div class="rm-purchase-offer">
        @if($purchasePrepaid !== '')
          <div class="rm-purchase-hero">
            <span class="rm-purchase-hero-price">{{ $purchasePrepaid }}</span>
            @if($purchasePrepaidNote !== '')
              <span class="rm-purchase-badge">{{ $purchasePrepaidNote }}</span>
            @endif
          </div>
        @endif
        @if($purchaseRetail !== '')
          <div class="rm-purchase-retail"><s>{{ $purchaseRetail }}</s></div>
        @endif
      </div>
      @if($purchaseVip !== '')
        <p class="rm-purchase-vip"><span aria-hidden="true">✓</span> {{ $purchaseVip }}</p>
      @endif
      <a class="rm-purchase-join" href="{{ route('register') }}">{{ $purchaseButton }} <span aria-hidden="true">→</span></a>
    </div>
  </section>
</div>
