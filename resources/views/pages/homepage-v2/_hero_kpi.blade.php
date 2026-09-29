@php
  $indicationTabs = $indicationTabs ?? [];
  if ($indicationTabs === []) {
    $indicationTabs = [
      [
        'id' => 'marquee',
        'label' => 'Marquee',
        'ready' => false,
        'wheel' => 'MQ',
        'layout' => 'featured',
        'featured' => [
          'name' => 'Featured',
          'photo' => '',
          'odds' => '+0',
          'risk' => '100',
          'result' => '',
          'result_emoji' => '🏆',
          'url' => '#',
          'period' => 'yday',
          'away' => ['name' => 'Away', 'logo' => ''],
          'home' => ['name' => 'Home', 'logo' => ''],
        ],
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

  $teamLogoSrc = static function (string $logo): string {
    $logo = trim($logo);
    if ($logo === '') {
      return asset('img/nbalogo/noimage.png');
    }
    if (str_starts_with($logo, 'http://') || str_starts_with($logo, 'https://')) {
      return $logo;
    }

    return asset(ltrim($logo, '/'));
  };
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
      $featured = is_array($tab['featured'] ?? null) ? $tab['featured'] : [];
      $isMarqueeFeatured = $tabId === 'marquee' && ($tab['layout'] ?? '') === 'featured' && $featured !== [];
      $featuredName = trim((string) ($featured['name'] ?? 'Featured'));
      $featuredPhoto = trim((string) ($featured['photo'] ?? ''));
      $featuredUrl = trim((string) ($featured['url'] ?? '#'));
      $featuredHasLink = $featuredUrl !== '' && $featuredUrl !== '#';
      $featuredPhotoSrc = '';
      if ($featuredPhoto !== '') {
        $featuredPhotoSrc = str_starts_with($featuredPhoto, 'http://') || str_starts_with($featuredPhoto, 'https://')
          ? $featuredPhoto
          : asset(ltrim($featuredPhoto, '/'));
      }
      $away = is_array($featured['away'] ?? null) ? $featured['away'] : [];
      $home = is_array($featured['home'] ?? null) ? $featured['home'] : [];
      $awayName = trim((string) ($away['name'] ?? 'Away'));
      $homeName = trim((string) ($home['name'] ?? 'Home'));
      $awayLogo = $teamLogoSrc((string) ($away['logo'] ?? ''));
      $homeLogo = $teamLogoSrc((string) ($home['logo'] ?? ''));
      $wheelSrc = $wheelAssets[$tabId] ?? $wheelAssets[$wheelKey] ?? $defaultWheelAsset;
      $isTwoMinsWheel = in_array($tabId, ['2mins'], true) || $wheelKey === '2M';
      $isMarqueeLogo = $isMarqueeFeatured || in_array($tabId, ['marquee', 'money'], true) || $wheelKey === 'MQ';
      $wheelMod = $isTwoMinsWheel ? 'hv2-hero-kpi-wheel--2mins' : ($isMarqueeLogo ? 'hv2-hero-kpi-wheel--marquee' : '');
    @endphp
    <div
      class="hv2-hero-kpi-panel {{ $ti === 0 ? 'is-active' : '' }} {{ $isMarqueeFeatured ? 'hv2-hero-kpi-panel--featured' : '' }}"
      role="tabpanel"
      id="hv2-kpi-panel-{{ $tab['id'] }}"
      aria-labelledby="hv2-kpi-tab-{{ $tab['id'] }}"
      data-hv2-kpi-panel="{{ $tab['id'] }}"
      @if($ti !== 0) hidden @endif
    >
      <div class="hv2-hero-kpi-body {{ $isMarqueeFeatured ? 'hv2-hero-kpi-body--featured' : '' }}">
        @if($isMarqueeFeatured)
          <div class="hv2-hero-kpi-wheel hv2-hero-kpi-wheel--marquee" aria-hidden="true">
            <img
              src="{{ asset('img/romper-marquee/mlogo.png') }}?v=3"
              alt=""
              class="hv2-hero-kpi-wheel-img"
              width="112"
              height="112"
              loading="lazy"
            >
          </div>

          <div class="hv2-hero-kpi-marquee-card" aria-label="SportsData Marquee">
            <div class="hv2-hero-kpi-marquee-card-head">
              <span class="hv2-hero-kpi-marquee-energy">Energy</span>
              <span class="hv2-hero-kpi-marquee-feature">feature</span>
            </div>

            @if($featuredHasLink)
              <a class="hv2-hero-kpi-marquee-profile" href="{{ $featuredUrl }}" target="_blank" rel="noopener" aria-label="{{ $featuredName }}">
                @if($featuredPhotoSrc !== '')
                  <img src="{{ $featuredPhotoSrc }}" alt="" class="hv2-hero-kpi-marquee-photo" width="86" height="86" loading="lazy">
                @else
                  <span class="hv2-hero-kpi-marquee-photo-fallback" aria-hidden="true">{{ strtoupper(substr($featuredName, 0, 1)) }}</span>
                @endif
              </a>
            @else
              <div class="hv2-hero-kpi-marquee-profile" aria-hidden="true">
                @if($featuredPhotoSrc !== '')
                  <img src="{{ $featuredPhotoSrc }}" alt="" class="hv2-hero-kpi-marquee-photo" width="86" height="86" loading="lazy">
                @else
                  <span class="hv2-hero-kpi-marquee-photo-fallback">{{ strtoupper(substr($featuredName, 0, 1)) }}</span>
                @endif
              </div>
            @endif

            @if($featuredHasLink)
              <a class="hv2-hero-kpi-marquee-name" href="{{ $featuredUrl }}" target="_blank" rel="noopener">{{ $featuredName }}</a>
            @else
              <div class="hv2-hero-kpi-marquee-name">{{ $featuredName }}</div>
            @endif

            <div class="hv2-hero-kpi-marquee-stats" role="list">
              <div class="hv2-hero-kpi-marquee-stat" role="listitem">
                <span class="hv2-hero-kpi-marquee-k">Odds</span>
                <span class="hv2-hero-kpi-marquee-v">{{ $featured['odds'] ?? '+0' }}</span>
              </div>
              <div class="hv2-hero-kpi-marquee-stat" role="listitem">
                <span class="hv2-hero-kpi-marquee-k">Risk</span>
                <span class="hv2-hero-kpi-marquee-v">{{ $featured['risk'] ?? '100' }}</span>
              </div>
              <div class="hv2-hero-kpi-marquee-stat" role="listitem">
                <span class="hv2-hero-kpi-marquee-k">Result</span>
                <span class="hv2-hero-kpi-marquee-v hv2-hero-kpi-marquee-v--emoji" title="{{ strtoupper((string) ($featured['result'] ?? 'WIN')) }}">{{ $featured['result_emoji'] ?? '🏆' }}</span>
              </div>
            </div>

            <div class="hv2-hero-kpi-marquee-matchup">
              <div class="hv2-hero-kpi-marquee-team">
                <img
                  class="hv2-hero-kpi-marquee-team-logo"
                  src="{{ $awayLogo }}"
                  alt="{{ $awayName }}"
                  width="36"
                  height="36"
                  loading="lazy"
                  onerror="this.src='{{ asset('img/nbalogo/noimage.png') }}'"
                >
                <span class="hv2-hero-kpi-marquee-team-name">{{ $awayName }}</span>
              </div>
              @if($featuredHasLink)
                <a class="hv2-hero-kpi-marquee-ticket" href="{{ $featuredUrl }}" target="_blank" rel="noopener">Buy Ticket</a>
              @else
                <span class="hv2-hero-kpi-marquee-ticket">Buy Ticket</span>
              @endif
              <div class="hv2-hero-kpi-marquee-team">
                <img
                  class="hv2-hero-kpi-marquee-team-logo"
                  src="{{ $homeLogo }}"
                  alt="{{ $homeName }}"
                  width="36"
                  height="36"
                  loading="lazy"
                  onerror="this.src='{{ asset('img/nbalogo/noimage.png') }}'"
                >
                <span class="hv2-hero-kpi-marquee-team-name">{{ $homeName }}</span>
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
      @if($ready && $footnote)
        <div class="hv2-hero-kpi-week">{{ $footnote }}</div>
      @elseif(!$ready)
        <div class="hv2-hero-kpi-week hv2-hero-kpi-week--soon">{{ $footnote ?: 'Ledger coming soon · same Energy / Pleasure model' }}</div>
      @endif
    </div>
  @endforeach
</div>
