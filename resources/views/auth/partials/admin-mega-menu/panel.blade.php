@if(!empty($adminMenu['groups']))
<div class="amm-backdrop" id="ammBackdrop" hidden></div>
<div class="amm-panel" id="ammPanel" role="dialog" aria-modal="true" aria-label="Admin menu search" hidden>
  <div class="amm-panel-inner">
    <div class="amm-search-wrap">
      <i class="bi bi-search amm-search-ico" aria-hidden="true"></i>
      <input type="search"
        class="amm-search"
        id="ammSearch"
        placeholder="Search menus… Inmate, 4D, NFL…"
        autocomplete="off"
        spellcheck="false"
        aria-label="Search admin menus"
        aria-controls="ammResults">
      <button type="button" class="amm-close" id="ammClose" aria-label="Close menu search">
        <i class="bi bi-x-lg" aria-hidden="true"></i>
      </button>
    </div>
    <p class="amm-hint" id="ammHint">Type to filter · Esc to close · Enter to open</p>
    <div class="amm-body" id="ammResults">
      @foreach($adminMenu['groups'] as $group)
        <section class="amm-group" data-amm-group="{{ $group['key'] }}">
          <h3 class="amm-group-title">
            <i class="bi {{ $group['icon'] ?? 'bi-folder' }}" aria-hidden="true"></i>
            {{ $group['label'] }}
          </h3>
          <div class="amm-grid">
            @foreach($group['items'] as $item)
              <a class="amm-item"
                href="{{ $item['href'] }}"
                data-amm-id="{{ $item['id'] }}"
                data-amm-label="{{ strtolower($item['label']) }}"
                data-amm-group="{{ strtolower($item['group']) }}"
                data-amm-keywords="{{ $item['keywords'] }}">
                <i class="bi {{ $item['icon'] }}" aria-hidden="true"></i>
                <span class="amm-item-label">{{ $item['label'] }}</span>
              </a>
            @endforeach
          </div>
        </section>
      @endforeach
      <div class="amm-empty" id="ammEmpty" hidden>No matching menus</div>
    </div>
  </div>
</div>
@endif
