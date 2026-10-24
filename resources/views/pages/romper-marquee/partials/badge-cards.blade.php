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
    <div class="rm-sdx-grid" data-rm-foot-grid aria-live="polite" @if(!empty($ticketCards)) data-rm-capper-count="{{ count($ticketCards) }}" @endif>
      @if(!empty($ticketCards))
        @foreach($ticketCards as $card)
          <a class="rm-sdx-card" href="{{ $card['url'] ?? '#' }}" target="_blank" rel="noopener">
            <span class="rm-sdx-pic">
              @if(!empty($card['photo']))
                <img src="{{ $card['photo'] }}" alt="{{ $card['name'] ?? '' }}" width="48" height="48">
              @else
                <span class="rm-sdx-fallback">{{ strtoupper(substr((string) ($card['name'] ?? '?'), 0, 1)) }}</span>
              @endif
            </span>
            <span class="rm-sdx-info">
              <span class="rm-sdx-name">{{ $card['name'] ?? '' }}</span>
              <span class="rm-sdx-record">{{ $card['yday'] ?? '' }}@if(!empty($card['l10']))<br>{{ $card['l10'] }}@endif</span>
            </span>
          </a>
        @endforeach
      @else
        <p class="rm-sdx-empty">Loading SDXperts…</p>
      @endif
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
          @php
            $packPhoto = trim((string) ($row['photo'] ?? ''));
            $packPhotoUrl = $packPhoto !== ''
              ? (str_starts_with($packPhoto, 'http') ? $packPhoto : asset(ltrim($packPhoto, '/')))
              : '';
          @endphp
          <li
            @if(!empty($row['title'])) title="{{ $row['title'] }}" @endif
            aria-label="{{ trim(($row['title'] ?? $row['name'] ?? '').', '.($row['price'] ?? '')) }}"
          >
            @if($packPhotoUrl !== '')
              <span class="rm-purchase-pack-photo">
                <img src="{{ $packPhotoUrl }}" alt="" width="96" height="48" loading="lazy">
              </span>
            @endif
            <span class="rm-purchase-pack-label">
              <span class="rm-purchase-pack-name">{{ $row['name'] ?? '' }}</span>
              <span class="rm-purchase-pack-price">{{ $row['price'] ?? '' }}</span>
            </span>
          </li>
        @endforeach
      </ul>
      <details class="rm-purchase-included">
        <summary>
          <svg class="rm-purchase-info" viewBox="0 0 16 16" aria-hidden="true" focusable="false">
            <circle cx="8" cy="8" r="6.25" fill="none" stroke="currentColor" stroke-width="1.4"/>
            <path d="M8 7.2v4.2M8 5.1v.6" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
          </svg>
          5 tipsters included
        </summary>
        <ul>
          @foreach($purchasePack as $row)
            <li>{{ $row['title'] ?? ($row['name'] ?? '') }}</li>
          @endforeach
        </ul>
      </details>
      <div class="rm-purchase-offer">
        <div class="rm-purchase-hero">
          @if($purchaseRetail !== '')
            <span class="rm-purchase-retail">Total <s>{{ $purchaseRetail }}</s></span>
          @endif
          @if($purchasePrepaid !== '')
            <span class="rm-purchase-hero-price">{{ $purchasePrepaid }}</span>
          @endif
        </div>
      </div>
      @if($purchaseVip !== '')
        <p class="rm-purchase-vip">
          <svg class="rm-purchase-check" viewBox="0 0 16 16" aria-hidden="true" focusable="false">
            <circle cx="8" cy="8" r="6.25" fill="none" stroke="currentColor" stroke-width="1.4"/>
            <path d="M5 8.1l2 2 4-4.2" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          {{ $purchaseVip }}
        </p>
      @endif
      <a class="rm-purchase-join" href="{{ route('register') }}">{{ $purchaseButton }} <span aria-hidden="true">→</span></a>
    </div>
  </section>
</div>
