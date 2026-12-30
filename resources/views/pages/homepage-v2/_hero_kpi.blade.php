@php
  $indicationTabs = $indicationTabs ?? [];
  $results = $results ?? [];
  if ($indicationTabs === []) {
    $indicationTabs = [
      [
        'id' => 'marquee',
        'label' => 'Marquee',
        'ready' => false,
        'wheel' => 'MQ',
        'layout' => 'featured',
        'featured' => [],
        'footnote' => 'Ledger coming soon · same Energy / Pleasure model',
        'groups' => [],
      ],
      [
        'id' => 'money',
        'label' => 'Money',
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
      ],
    ];
  }

  $wheelAssets = [
    'marquee' => 'img/romper-marquee/mlogo.png',
    'money' => 'img/romper-marquee/mlogo.png',
    'MQ' => 'img/romper-marquee/mlogo.png',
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
      @php
        $tabLabel = (string) ($tab['label'] ?? '');
        if (($tab['id'] ?? '') === 'marquee') {
          $tabLabel = 'Results';
        }
      @endphp
      <button
        type="button"
        class="hv2-hero-kpi-tab {{ $ti === 0 ? 'is-active' : '' }}"
        role="tab"
        id="hv2-kpi-tab-{{ $tab['id'] }}"
        aria-selected="{{ $ti === 0 ? 'true' : 'false' }}"
        aria-controls="hv2-kpi-panel-{{ $tab['id'] }}"
        data-hv2-kpi-tab="{{ $tab['id'] }}"
      >{{ $tabLabel }}</button>
    @endforeach
  </div>

  @foreach($indicationTabs as $ti => $tab)
    @php
      $ready = ! empty($tab['ready']);
      $groups = $tab['groups'] ?? [];
      $footnote = $tab['footnote'] ?? null;
      $tabId = (string) ($tab['id'] ?? '');
      $wheelKey = (string) ($tab['wheel'] ?? '');
      $isResultsTab = $tabId === 'marquee' && ($tab['layout'] ?? '') === 'featured';
      $wheelSrc = $wheelAssets[$tabId] ?? $wheelAssets[$wheelKey] ?? $defaultWheelAsset;
      $isTwoMinsWheel = in_array($tabId, ['2mins'], true) || $wheelKey === '2M';
      $isMarqueeLogo = in_array($tabId, ['marquee', 'money'], true) || $wheelKey === 'MQ';
      $wheelMod = $isTwoMinsWheel ? 'hv2-hero-kpi-wheel--2mins' : ($isMarqueeLogo ? 'hv2-hero-kpi-wheel--marquee' : '');
      $resultsFootnote = $footnote ?: 'Live ledger · same as Lobby';
    @endphp
    <div
      class="hv2-hero-kpi-panel {{ $ti === 0 ? 'is-active' : '' }} {{ $isResultsTab ? 'hv2-hero-kpi-panel--results' : '' }}"
      role="tabpanel"
      id="hv2-kpi-panel-{{ $tab['id'] }}"
      aria-labelledby="hv2-kpi-tab-{{ $tab['id'] }}"
      data-hv2-kpi-panel="{{ $tab['id'] }}"
      @if($ti !== 0) hidden @endif
    >
      <div class="hv2-hero-kpi-body {{ $isResultsTab ? 'hv2-hero-kpi-body--results' : '' }}">
        @if($isResultsTab)
          <div class="hv2-hero-kpi-results-wrap">
            <div class="hv2-results hv2-results--kpi">
              <div class="hv2-results-kpi-head">
                <span class="hv2-results-kpi-kicker">Results Center</span>
                <span class="hv2-results-kpi-sub">Same ledger as Romper Lobby</span>
              </div>
              @include('pages.homepage-v2._results_cards', ['results' => $results])
              <div class="hv2-results-actions hv2-results-actions--kpi">
                <a class="prd-btn-1" href="{{ url('romper-lobby') }}">Open Lobby <i class="fa-duotone fa-arrow-right"></i></a>
                <a class="prd-btn-4 hv2-results-btn-ghost" href="{{ url('alltime') }}">All Time <i class="fa-duotone fa-arrow-right"></i></a>
              </div>
            </div>
          </div>
        @else
          <div class="hv2-hero-kpi-wheel {{ $wheelMod }}" aria-hidden="true">
            <img
              src="{{ asset($wheelSrc) }}?v=3"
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
        @endif
      </div>
      @if(! empty($tab['recap_url']))
        <a class="hv2-recap-link hv2-recap-link--tab" href="{{ url($tab['recap_url']) }}">See yday Results <span aria-hidden="true">&rarr;</span></a>
      @endif
      @if($isResultsTab)
        <div class="hv2-hero-kpi-week">{{ $resultsFootnote }}</div>
      @elseif($ready && $footnote)
        <div class="hv2-hero-kpi-week">{{ $footnote }}</div>
      @elseif(! $ready)
        <div class="hv2-hero-kpi-week hv2-hero-kpi-week--soon">{{ $footnote ?: 'Ledger coming soon · same Energy / Pleasure model' }}</div>
      @endif
    </div>
  @endforeach
</div>
