@extends('layouts.default')

@section('content')
@php
  $L = $lobby ?? [];
  $feeds = $L['feeds'] ?? [];
  $liveOdds = $L['live_odds'] ?? [];
  $liveOddsLeague = (string) ($L['live_odds_league'] ?? 'Odds');
  $liveOddsLogo = (string) ($L['live_odds_logo'] ?? 'img/logos/default.png');
  if ($liveOddsLogo !== '' && ! preg_match('#^https?://#i', $liveOddsLogo)) {
    $liveOddsLogoUrl = asset(ltrim($liveOddsLogo, '/'));
  } else {
    $liveOddsLogoUrl = $liveOddsLogo !== '' ? $liveOddsLogo : asset('img/logos/default.png');
  }
  $livePicks = $L['live_picks'] ?? [];
  $livePicksBrand = (string) ($L['live_picks_brand'] ?? 'SPORTSDATA EXPERTS');
  $chat = $L['chat'] ?? [];
  $matchups = $L['matchups'] ?? [];
  $analyzer = $L['analyzer'] ?? [];
  $buzz = $L['buzz'] ?? [];
  $kpis = $L['kpis'] ?? [];
  $marqueeIndications = $L['marquee_indications'] ?? [];
  $indicationTabs = $L['indication_tabs'] ?? [];
  if ($indicationTabs === []) {
    $indicationTabs = [[
      'id' => 'marquee',
      'label' => 'Marquee',
      'ready' => true,
      'wheel' => 'MQ',
      'groups' => [
        [
          'label' => 'Energy',
          'variant' => 'energy',
          'metrics' => [
            ['label' => 'Risk', 'value' => $marqueeIndications['risk_display'] ?? '$0', 'tone' => null],
            ['label' => 'Potential', 'value' => $marqueeIndications['potential_display'] ?? '$0', 'tone' => null],
          ],
        ],
        [
          'label' => 'Pleasure',
          'variant' => 'pleasure',
          'metrics' => [
            ['label' => 'Actual', 'value' => $marqueeIndications['actual_display'] ?? '$0', 'tone' => null],
            ['label' => 'ROI', 'value' => $marqueeIndications['roi_display'] ?? '0.0%', 'tone' => null],
          ],
        ],
      ],
      'footnote' => $marqueeIndications['week_label'] ?? null,
    ]];
  }
  $fourCore = $L['four_core'] ?? [];
  $recap = $L['recap'] ?? [];
  $weather = $L['weather'] ?? [];
  $weatherMood = in_array(($L['weather_mood'] ?? ''), ['morning', 'afternoon', 'evening'], true)
    ? $L['weather_mood']
    : 'morning';
  $weatherGreeting = (string) ($weather['greeting'] ?? 'Good Morning');
  $weatherName = trim((string) ($weather['name'] ?? ''));
  if ($weatherName !== '') {
    $weatherName = explode(' ', $weatherName)[0] ?? $weatherName;
  }
  $marquee = $L['marquee_ui'] ?? [];
  $deepDive = $L['deep_dive'] ?? [];
  $results = $L['results'] ?? [];
  // Last-mile decode: copy can also arrive from auto-copy or config defaults,
  // which never pass through the content service.
  $fallbackBody = \App\Support\RomperLobby\LobbyText::plain($marquee['body'] ?? '');
  $heroSlidesRaw = $marquee['hero_slides'] ?? [];
  if (! is_array($heroSlidesRaw) || $heroSlidesRaw === []) {
    $heroImagesRaw = $marquee['hero_images'] ?? [];
    if (! is_array($heroImagesRaw) || $heroImagesRaw === []) {
      $heroImagesRaw = [($marquee['hero_image'] ?? 'img/romper-lobby/marquee-hero.jpg')];
    }
    $heroSlidesRaw = collect($heroImagesRaw)->map(function ($src) {
      return ['url' => $src, 'caption' => ''];
    })->all();
  }
  $marqueeContent = app(\App\Services\RomperLobby\RomperMarqueeContentService::class);
  $heroSlides = collect($heroSlidesRaw)->map(function ($slide) use ($fallbackBody, $marqueeContent) {
    $src = is_array($slide) ? trim((string) ($slide['url'] ?? '')) : trim((string) $slide);
    if ($src === '') {
      return null;
    }
    if (preg_match('#^https?://#i', $src)) {
      $url = $src;
    } else {
      $url = asset(ltrim($src, '/'));
    }
    $caption = is_array($slide) ? \App\Support\RomperLobby\LobbyText::plain($slide['caption'] ?? '') : '';
    if ($caption === '') {
      $caption = $fallbackBody;
    }

    return [
      'url' => $url,
      'caption' => $caption,
      // Re-whitelisted here because the values land in an inline style.
      'focal' => $marqueeContent->sanitizeFocal(is_array($slide) ? ($slide['focal'] ?? null) : null),
      'fit' => $marqueeContent->sanitizeFit(is_array($slide) ? ($slide['fit'] ?? null) : null),
    ];
  })->filter()->values()->all();
  if ($heroSlides === []) {
    $heroSlides = [[
      'url' => asset('img/romper-lobby/marquee-hero.jpg'),
      'caption' => $fallbackBody,
      'focal' => \App\Services\RomperLobby\RomperMarqueeContentService::FOCAL_DEFAULT,
      'fit' => \App\Services\RomperLobby\RomperMarqueeContentService::FIT_DEFAULT,
    ]];
  }
  $activeMarqueeBody = $heroSlides[0]['caption'] ?? $fallbackBody;
  $chrome = $L['chrome'] ?? [];
  $daypart = $L['daypart'] ?? [];
  $daypartKey = (string) ($daypart['key'] ?? 'morning');
  $daypartHue = (int) ($daypart['hue'] ?? 213);
  $daypartNextHue = (int) ($daypart['next_hue'] ?? $daypartHue);
@endphp

@include('pages.romper-lobby.partials.styles')

<div
  class="rr-lobby-page"
  data-rr-daypart="{{ $daypartKey }}"
  style="--rr-hue-h:{{ $daypartHue }};--rr-hue-next-h:{{ $daypartNextHue }};"
>
  <div class="rr-lobby-head">
    <div class="rr-eyebrow">{{ $chrome['eyebrow'] ?? 'SportsData Odds' }}</div>
    <h1>{{ $chrome['title'] ?? "Today's Lobby" }}</h1>
  </div>

  <div class="rr-lobby">
    {{-- COLUMN 1 — Skinny · Nav · Live Feeds --}}
    <div class="rr-col rr-col--skinny">
      <div class="rr-col-label">Nav · Live Feeds</div>
      <div class="rr-stack">
        <div class="rr-card">
          <div class="rr-card-body rr-updates-body">
            <div class="rr-updates-top">
              <div class="rr-menu-btn" aria-hidden="true">☰</div>
              <span class="rr-updates-label">Updates</span>
              <span class="rr-bell" aria-hidden="true">🔔</span>
            </div>
            <div class="rr-icon-row">
              @foreach($feeds as $feed)
                <a class="rr-icon-pill" href="{{ url($feed['url'] ?? '#') }}">
                  <span class="rr-dot"></span>
                  <span class="rr-pill-text">{{ $feed['label'] ?? '' }}</span>
                  @if(!empty($feed['icon']))
                    <span class="rr-pill-icon" aria-hidden="true">{{ $feed['icon'] }}</span>
                  @endif
                </a>
              @endforeach
            </div>
          </div>
        </div>

        <div class="rr-card rr-mood-live">
          <div class="rr-card-head rr-card-head--live-odds">
            <span class="rr-label">Live Odds</span>
            <span class="rr-head-logo" title="{{ $liveOddsLeague }}">
              <img
                class="rr-league-logo"
                src="{{ $liveOddsLogoUrl }}"
                alt="{{ $liveOddsLeague }}"
                width="34"
                height="34"
                loading="lazy"
                onerror="this.onerror=null;this.src='{{ asset('img/logos/default.png') }}';"
              >
            </span>
            <span class="rr-tag">Live</span>
          </div>
          <div class="rr-card-body rr-icon-row">
            @foreach($liveOdds as $odd)
              @php
                $lineRaw = strtolower(trim((string) ($odd['line'] ?? '')));
                if ($lineRaw === '' && preg_match('/\s([+\-]?\d+(?:\.\d+)?|pk)\s*$/i', (string) ($odd['label'] ?? ''), $m)) {
                  $lineRaw = strtolower($m[1]);
                }
                if ($lineRaw === 'pk' || $lineRaw === '0' || $lineRaw === '+0' || $lineRaw === '-0') {
                  $markIcon = 'push.png';
                } elseif (str_starts_with($lineRaw, '-')) {
                  $markIcon = 'money.png';
                } else {
                  $markIcon = 'trash.png';
                }
                $markUrl = asset('img/adds/' . $markIcon);
              @endphp
              <a class="rr-icon-pill rr-odds-pill" href="{{ url($odd['url'] ?? '/odds') }}">
                <span class="rr-odds-mark" aria-hidden="true">
                  <img src="{{ $markUrl }}" alt="" width="18" height="18" loading="lazy"
                    onerror="this.onerror=null;this.src='{{ asset('img/logos/' . $markIcon) }}';">
                </span>
                <span class="rr-dot"></span>
                <span class="rr-pill-text">{{ $odd['label'] ?? '' }}</span>
              </a>
            @endforeach
          </div>
        </div>

        <div class="rr-card rr-mood-neutral">
          <div class="rr-card-head">
            <span class="rr-label">Live Picks</span>
            <span class="rr-experts-brand">{{ $livePicksBrand }}</span>
          </div>
          <div class="rr-card-body rr-icon-row">
            @foreach($livePicks as $pick)
              <a class="rr-icon-pill" href="{{ url($pick['url'] ?? '/picks') }}">
                <span class="rr-dot"></span>
                <span class="rr-pill-text">{{ $pick['label'] ?? '' }}</span>
                @if(!empty($pick['time']))
                  <span class="rr-pick-time">{{ $pick['time'] }}</span>
                @endif
              </a>
            @endforeach
          </div>
        </div>

        <div class="rr-card rr-mood-neutral">
          <div class="rr-card-head"><span class="rr-label">Live Chat</span></div>
          <div class="rr-card-body rr-chat-body">
            <a href="{{ url($chat['url'] ?? '/live-chat') }}">{{ $chat['status'] ?? 'VIP room active' }}</a>
          </div>
        </div>

        <a class="rr-card rr-mood-neutral rr-card-link" href="{{ url($matchups['url'] ?? '/matchup') }}">
          <div class="rr-card-head"><span class="rr-label">Interactive Matchups</span></div>
          <div class="rr-card-body">
            <div class="rr-upd-item">
              <div class="rr-t">{{ $matchups['title'] ?? "Today's Board" }}</div>
              <div class="rr-s">{{ $matchups['subtitle'] ?? 'Tap to expand' }}</div>
            </div>
          </div>
        </a>

        <a class="rr-card rr-mood-neutral rr-card-link" href="{{ url($analyzer['url'] ?? '/lobby') }}">
          <div class="rr-card-head">
            <span class="rr-label">Sd4D Analyzer</span>
            <span class="rr-tag">{{ $analyzer['badge'] ?? 'BlackBook' }}</span>
          </div>
          <div class="rr-card-body">
            <div class="rr-upd-item">
              <div class="rr-t">{{ $analyzer['title'] ?? 'Club Access' }}</div>
              <div class="rr-s">{{ $analyzer['subtitle'] ?? 'Member only' }}</div>
            </div>
          </div>
        </a>
      </div>
    </div>

    {{-- COLUMN 2 — Fat · Overview · Recap (Marquee + Buzz) --}}
    <div class="rr-col rr-col--fat">
      <div class="rr-col-label">Overview · Recap</div>
      <div class="rr-stack">
        <div class="rr-card rr-mood-live rr-card--overview">
          <div class="rr-card-head">
            <span class="rr-label">Sports Marquee</span>
            <span class="rr-tag"><span class="rr-pulse"></span>Live</span>
          </div>
          <div class="rr-card-body">
            @php
              $marqueeHeadline = \App\Support\RomperLobby\LobbyText::plain($marquee['score'] ?? '') ?: 'LIVE MARQUEE';
              // Photo caption stays the short score/headline — never the long body blurb.
              $marqueeCaption = $marqueeHeadline;
            @endphp
            <div class="rr-marquee">
              <div class="rr-marquee-text">
                @if(!empty($marquee['badge']))
                  <div class="rr-marquee-band">{{ \App\Support\RomperLobby\LobbyText::plain($marquee['badge']) }}</div>
                @endif
                <h3 class="rr-marquee-headline">{{ $marqueeHeadline }}</h3>
                <div class="rr-marquee-mid">
                  @if($activeMarqueeBody !== '')
                    <p class="rr-marquee-body" data-rr-marquee-body>{{ $activeMarqueeBody }}</p>
                  @else
                    <p class="rr-marquee-body" data-rr-marquee-body hidden></p>
                  @endif
                </div>
              </div>
              <div class="rr-marquee-photo" @if(count($heroSlides) > 1) data-rr-carousel @endif>
                <div class="rr-marquee-media">
                  @if(count($heroSlides) > 1)
                    <div class="rr-marquee-slides">
                      @foreach($heroSlides as $idx => $slide)
                      <img
                        class="rr-marquee-slide{{ $idx === 0 ? ' is-active' : '' }}"
                        src="{{ $slide['url'] }}"
                        alt="{{ $marqueeHeadline }}"
                        data-rr-caption="{{ e($slide['caption'] ?? '') }}"
                        style="object-fit:{{ $slide['fit'] ?? 'contain' }};object-position:{{ $slide['focal'] ?? 'center' }};"
                        loading="{{ $idx === 0 ? 'eager' : 'lazy' }}"
                      >
                      @endforeach
                    </div>
                    <div class="rr-marquee-dots" aria-hidden="true">
                      @foreach($heroSlides as $idx => $slide)
                      <button type="button" class="rr-marquee-dot{{ $idx === 0 ? ' is-active' : '' }}" data-rr-dot="{{ $idx }}" aria-label="Slide {{ $idx + 1 }}"></button>
                      @endforeach
                    </div>
                  @else
                    <img
                      src="{{ $heroSlides[0]['url'] }}"
                      alt="{{ $marqueeHeadline }}"
                      data-rr-caption="{{ e($heroSlides[0]['caption'] ?? '') }}"
                      style="object-fit:{{ $heroSlides[0]['fit'] ?? 'contain' }};object-position:{{ $heroSlides[0]['focal'] ?? 'center' }};"
                      loading="lazy"
                    >
                  @endif
                </div>
                <div class="rr-marquee-caption" data-rr-marquee-caption>{{ $marqueeCaption }}</div>
              </div>
            </div>
          </div>
        </div>

        <div class="rr-card rr-mood-neutral rr-card--overview">
          <div class="rr-card-head"><span class="rr-label">What's Buzzing</span></div>
          <div class="rr-card-body">
            @php
              $buzzTabsRaw = (string) ($buzz['ticker_right'] ?? 'Today · Tomorrow');
              $buzzTabs = preg_split('/\s*[·•|\/]\s*/u', $buzzTabsRaw, -1, PREG_SPLIT_NO_EMPTY) ?: ['Today', 'Tomorrow'];
            @endphp
            <div class="rr-buzz">
              <div class="rr-buzz-item">
                <span class="rr-dot" aria-hidden="true"></span>
                <div class="rr-buzz-copy">
                  @if(!empty($buzz['greeting']))
                    <p class="rr-buzz-greeting">
                      {{ \App\Support\RomperLobby\LobbyText::plain($buzz['greeting']) }}
                    </p>
                  @endif
                  <div class="rr-buzz-body">
                    {!! nl2br(e(\App\Support\RomperLobby\LobbyText::plain($buzz['body'] ?? ''))) !!}
                  </div>
                </div>
                @if(!empty($buzz['icon']))
                  <span class="rr-buzz-mark" aria-hidden="true">{{ $buzz['icon'] }}</span>
                @endif
              </div>
              <div class="rr-buzz-foot">
                <span class="rr-buzz-meta">{{ $buzz['ticker_left'] ?? 'Real-Time Overview' }}</span>
                <div class="rr-buzz-tabs" role="tablist" aria-label="Buzz window">
                  @foreach($buzzTabs as $tabIdx => $tabLabel)
                    <span
                      class="rr-buzz-tab{{ $tabIdx === 0 ? ' is-active' : '' }}"
                      role="tab"
                      aria-selected="{{ $tabIdx === 0 ? 'true' : 'false' }}"
                    >{{ $tabLabel }}</span>
                  @endforeach
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- COLUMN 3 — Plump · Game Day · Deep Dive (Weather + KPI + Deep Dive + Reports) --}}
    <div class="rr-col rr-col--plump">
      <div class="rr-col-label">Game Day Odds · Deep Dive</div>
      <div class="rr-stack">
        {{-- Weather stays a neutral billboard: it opts out of the daypart hue. --}}
        <div class="rr-card rr-mood-recap rr-hue-exempt">
          <div class="rr-card-head">
            <span class="rr-label">Local Weather</span>
            <span class="rr-tag">{{ ucfirst($weatherMood) }}</span>
          </div>
          <div class="rr-card-body rr-weather-body-wrap">
            <div class="rr-weather-banner is-{{ $weatherMood }}">
              <div class="rr-weather-welcome">
                @if($weatherName !== '')
                  <div class="rr-weather-name">{{ $weatherName }}</div>
                @endif
                @php
                  $helloParts = preg_split('/\s+/', trim($weatherGreeting), 2) ?: [];
                  $helloLead = $helloParts[0] ?? $weatherGreeting;
                  $helloTail = $helloParts[1] ?? '';
                @endphp
                <div class="rr-weather-hello">{{ $helloLead }}</div>
                @if($helloTail !== '')
                  <div class="rr-weather-hello-tail">{{ $helloTail }}</div>
                @endif
              </div>

              <div class="rm-weather-card">
                <div class="rm-weather-icon" aria-hidden="true">
                  <span class="rm-weather-emoji">{{ $weather['icon_emoji'] ?? '⛅' }}</span>
                </div>
                <div class="rm-weather-temp">{{ $weather['temp_display'] ?? (($weather['temp'] ?? '25') . '°') }}</div>
                <div class="rm-weather-body">
                  <div class="rm-weather-desc">{{ $weather['condition'] ?? 'Partly Cloudy' }}</div>
                  @if(!empty($weather['location']))
                    <div class="rm-weather-forecast">{{ $weather['location'] }}</div>
                  @endif
                  @if(!empty($weather['datetime']))
                    <div class="rm-weather-when">{{ $weather['datetime'] }}</div>
                  @endif
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="rr-card rr-mood-neutral rr-kpi-card" data-rr-kpi-tabs>
          <div class="rr-card-head rr-kpi-head">
            <span class="rr-label">Key Performance Indicators</span>
            <span class="rr-kpi-models-hint">Energy · Pleasure</span>
          </div>
          <div class="rr-kpi-tablist" role="tablist" aria-label="KPI products">
            @foreach($indicationTabs as $ti => $tab)
              <button
                type="button"
                class="rr-kpi-tab {{ $ti === 0 ? 'is-active' : '' }}"
                role="tab"
                id="rr-kpi-tab-{{ $tab['id'] }}"
                aria-selected="{{ $ti === 0 ? 'true' : 'false' }}"
                aria-controls="rr-kpi-panel-{{ $tab['id'] }}"
                data-rr-kpi-tab="{{ $tab['id'] }}"
              >{{ $tab['label'] }}</button>
            @endforeach
          </div>
          @foreach($indicationTabs as $ti => $tab)
            @php
              $ready = !empty($tab['ready']);
              $groups = $tab['groups'] ?? [];
              $footnote = $tab['footnote'] ?? null;
            @endphp
            <div
              class="rr-kpi-panel {{ $ti === 0 ? 'is-active' : '' }}"
              role="tabpanel"
              id="rr-kpi-panel-{{ $tab['id'] }}"
              aria-labelledby="rr-kpi-tab-{{ $tab['id'] }}"
              data-rr-kpi-panel="{{ $tab['id'] }}"
              @if($ti !== 0) hidden @endif
            >
              <div class="rr-card-body rr-kpi-row-layout">
                <div class="rr-mini-wheel" aria-hidden="true"><span>{{ $tab['wheel'] ?? '4C' }}</span></div>
                <div class="rr-kpi-models">
                  @foreach($groups as $group)
                    <div class="rr-kpi-model rr-kpi-model--{{ $group['variant'] ?? 'energy' }}">
                      <div class="rr-kpi-model-label">{{ $group['label'] ?? '' }}</div>
                      <div class="rr-kpi-grid">
                        @foreach($group['metrics'] ?? [] as $metric)
                          <div class="rr-kpi">
                            <div class="rr-n {{ ($metric['tone'] ?? null) === 'win' ? 'is-win' : (($metric['tone'] ?? null) === 'loss' ? 'is-loss' : '') }}">{{ $metric['value'] ?? '' }}</div>
                            <div class="rr-l">{{ $metric['label'] ?? '' }}</div>
                          </div>
                        @endforeach
                      </div>
                    </div>
                  @endforeach
                </div>
              </div>
              @if($ready && $footnote)
                <div class="rr-kpi-week">{{ $footnote }}</div>
              @elseif(!$ready)
                <div class="rr-kpi-week rr-kpi-week--soon">{{ $footnote ?: 'Ledger coming soon · same Energy / Pleasure model' }}</div>
              @endif
            </div>
          @endforeach
        </div>

        <div class="rr-card rr-mood-neutral">
          <div class="rr-card-head">
            <span class="rr-label">Detailed Reports</span>
            <span class="rr-tag">Results Center</span>
          </div>
          <div class="rr-card-body">
            <div class="rr-results-grid">
              @foreach($results as $box)
                @include('pages.romper-lobby.partials.results-box', [
                  'title' => $box['title'] ?? '',
                  'wins' => $box['wins'] ?? 0,
                  'loss' => $box['loss'] ?? 0,
                  'profit' => $box['profit'] ?? '0',
                  'leagues' => $box['leagues'] ?? [],
                ])
              @endforeach
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="rr-footnote">{{ $chrome['footnote'] ?? 'SPORTSDATA ODDS · COMMAND CENTER' }}</div>
</div>

<script>
(function () {
  var root = document.querySelector('[data-rr-carousel]');
  if (!root) return;
  var slides = Array.prototype.slice.call(root.querySelectorAll('.rr-marquee-slide'));
  var dots = Array.prototype.slice.call(root.querySelectorAll('[data-rr-dot]'));
  var bodyEl = document.querySelector('[data-rr-marquee-body]');
  if (slides.length < 2) return;
  var i = 0;
  var timer = null;

  function setBody(idx) {
    if (!bodyEl) return;
    var slide = slides[idx];
    var caption = slide ? String(slide.getAttribute('data-rr-caption') || '') : '';
    bodyEl.textContent = caption;
    if (caption) {
      bodyEl.removeAttribute('hidden');
    } else {
      bodyEl.setAttribute('hidden', 'hidden');
    }
  }

  function go(n) {
    i = (n + slides.length) % slides.length;
    slides.forEach(function (el, idx) {
      el.classList.toggle('is-active', idx === i);
    });
    dots.forEach(function (el, idx) {
      el.classList.toggle('is-active', idx === i);
    });
    setBody(i);
  }

  function next() { go(i + 1); }

  function start() {
    stop();
    timer = setInterval(next, 4500);
  }

  function stop() {
    if (timer) clearInterval(timer);
    timer = null;
  }

  dots.forEach(function (dot) {
    dot.addEventListener('click', function () {
      var n = parseInt(dot.getAttribute('data-rr-dot'), 10);
      if (isNaN(n)) return;
      go(n);
      start();
    });
  });

  root.addEventListener('mouseenter', stop);
  root.addEventListener('mouseleave', start);
  setBody(0);
  start();
})();
</script>
<script src="{{ asset('js/modules/romper-lobby/kpi-tabs.js') }}?v=1"></script>
@endsection
