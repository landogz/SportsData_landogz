@php
  $indicationTabs = $indicationTabs ?? [];
  if ($indicationTabs === []) {
    $indicationTabs = [[
      'id' => 'marquee',
      'label' => 'Marquee',
      'ready' => false,
      'wheel' => 'MQ',
      'footnote' => 'Ledger coming soon · same Energy / Pleasure model',
      'groups' => [
        [
          'label' => 'Energy',
          'variant' => 'energy',
          'metrics' => [
            ['label' => 'Risk', 'value' => '—', 'tone' => null],
            ['label' => 'Potential', 'value' => '—', 'tone' => null],
          ],
        ],
        [
          'label' => 'Pleasure',
          'variant' => 'pleasure',
          'metrics' => [
            ['label' => 'Actual', 'value' => '—', 'tone' => null],
            ['label' => 'ROI', 'value' => '—', 'tone' => null],
          ],
        ],
      ],
    ]];
  }

  $wheelAssets = [
    '2mins' => 'img/homepage-v2/2-mins-wheel.jpg',
    '2M' => 'img/homepage-v2/2-mins-wheel.jpg',
    '4core' => 'img/homepage-v2/4-core-wheel.png',
    '4C' => 'img/homepage-v2/4-core-wheel.png',
  ];
  $defaultWheelAsset = 'img/homepage-v2/4-core-wheel.png';
@endphp

<div class="hv2-hero-kpi" data-hv2-kpi-tabs>
  <div class="hv2-hero-kpi-head">
    <span class="hv2-hero-kpi-label">Key Performance Indicators</span>
    <span class="hv2-hero-kpi-hint">Energy · Pleasure</span>
  </div>

  <div class="hv2-hero-kpi-tablist" role="tablist" aria-label="KPI products">
    @foreach($indicationTabs as $ti => $tab)
      <button
        type="button"
        class="hv2-hero-kpi-tab {{ $ti === 0 ? 'is-active' : '' }}"
        role="tab"
        id="hv2-kpi-tab-{{ $tab['id'] }}"
        aria-selected="{{ $ti === 0 ? 'true' : 'false' }}"
        aria-controls="hv2-kpi-panel-{{ $tab['id'] }}"
        data-hv2-kpi-tab="{{ $tab['id'] }}"
      >{{ $tab['label'] }}</button>
    @endforeach
  </div>

  @foreach($indicationTabs as $ti => $tab)
    @php
      $ready = !empty($tab['ready']);
      $groups = $tab['groups'] ?? [];
      $footnote = $tab['footnote'] ?? null;
      $tabId = (string) ($tab['id'] ?? '');
      $wheelKey = (string) ($tab['wheel'] ?? '');
      $wheelSrc = $wheelAssets[$tabId] ?? $wheelAssets[$wheelKey] ?? $defaultWheelAsset;
      $isTwoMinsWheel = in_array($tabId, ['2mins'], true) || $wheelKey === '2M';
    @endphp
    <div
      class="hv2-hero-kpi-panel {{ $ti === 0 ? 'is-active' : '' }}"
      role="tabpanel"
      id="hv2-kpi-panel-{{ $tab['id'] }}"
      aria-labelledby="hv2-kpi-tab-{{ $tab['id'] }}"
      data-hv2-kpi-panel="{{ $tab['id'] }}"
      @if($ti !== 0) hidden @endif
    >
      <div class="hv2-hero-kpi-body">
        <div class="hv2-hero-kpi-wheel {{ $isTwoMinsWheel ? 'hv2-hero-kpi-wheel--2mins' : '' }}" aria-hidden="true">
          <img
            src="{{ asset($wheelSrc) }}?v=2"
            alt=""
            class="hv2-hero-kpi-wheel-img"
            width="112"
            height="112"
            loading="lazy"
          >
        </div>
        <div class="hv2-hero-kpi-models">
          @foreach($groups as $group)
            <div class="hv2-hero-kpi-model hv2-hero-kpi-model--{{ $group['variant'] ?? 'energy' }}">
              <div class="hv2-hero-kpi-model-label">{{ $group['label'] ?? '' }}</div>
              <div class="hv2-hero-kpi-grid">
                @foreach($group['metrics'] ?? [] as $metric)
                  <div class="hv2-hero-kpi-metric">
                    <div class="hv2-hero-kpi-n {{ ($metric['tone'] ?? null) === 'win' ? 'is-win' : (($metric['tone'] ?? null) === 'loss' ? 'is-loss' : '') }}">{{ $metric['value'] ?? '' }}</div>
                    <div class="hv2-hero-kpi-l">{{ $metric['label'] ?? '' }}</div>
                  </div>
                @endforeach
              </div>
            </div>
          @endforeach
        </div>
      </div>
      @if($ready && $footnote)
        <div class="hv2-hero-kpi-week">{{ $footnote }}</div>
      @elseif(!$ready)
        <div class="hv2-hero-kpi-week hv2-hero-kpi-week--soon">{{ $footnote ?: 'Ledger coming soon · same Energy / Pleasure model' }}</div>
      @endif
    </div>
  @endforeach
</div>
