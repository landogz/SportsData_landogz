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
    @include('partials.vip-5pack-box', [
      'offer' => [
        'title' => $purchaseTitle,
        'subtitle' => $purchaseSubtitle,
        'vip_line' => $purchaseVip,
        'button' => $purchaseButton,
        'save' => $purchaseSave,
        'pack' => $purchasePack,
        'retail' => $purchaseRetail,
        'prepaid' => $purchasePrepaid,
        'prepaid_note' => (string) ($purchase['prepaid_note'] ?? $purchaseCfg['prepaid_note'] ?? ''),
        'token_bonus' => (string) ($purchase['token_bonus'] ?? $purchaseCfg['token_bonus'] ?? ''),
      ],
      'joinUrl' => route('picks.purchase'),
      'variant' => 'marquee',
    ])
  </section>
</div>
