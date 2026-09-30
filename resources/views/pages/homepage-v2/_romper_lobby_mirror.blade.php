{{-- Romper Lobby 2-col mirror: weather + feeds/odds/picks | marquee + buzz --}}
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
  $buzz = $L['buzz'] ?? ($buzz ?? []);
  $weather = $L['weather'] ?? [];
  $weatherMood = in_array(($L['weather_mood'] ?? ''), ['morning', 'afternoon', 'evening'], true)
    ? $L['weather_mood']
    : 'morning';
  $marquee = $L['marquee_ui'] ?? [];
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
    $url = preg_match('#^https?://#i', $src) ? $src : asset(ltrim($src, '/'));
    $caption = is_array($slide) ? \App\Support\RomperLobby\LobbyText::plain($slide['caption'] ?? '') : '';
    if ($caption === '') {
      $caption = $fallbackBody;
    }

    return [
      'url' => $url,
      'caption' => $caption,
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
  $daypart = $L['daypart'] ?? [];
  $daypartKey = (string) ($daypart['key'] ?? 'morning');
  $daypartHue = (int) ($daypart['hue'] ?? 213);
  $daypartNextHue = (int) ($daypart['next_hue'] ?? $daypartHue);
@endphp

@include('pages.romper-lobby.partials.styles')

<section
  class="hv2-lobby"
  id="hv2-romper-lobby"
  data-hv2-lobby
  aria-label="Romper Lobby"
>
  <div class="container">
    <div
      class="rr-lobby-page hv2-lobby__page"
      data-rr-daypart="{{ $daypartKey }}"
      style="--rr-hue-h:{{ $daypartHue }};--rr-hue-next-h:{{ $daypartNextHue }};"
    >
      <div class="rr-lobby hv2-lobby__grid">
        {{-- Left rail: weather + nav feeds + odds + picks --}}
        <div class="rr-col rr-col--skinny">
          <div class="rr-stack">
            <div class="rr-card rr-mood-recap rr-hue-exempt hv2-lobby-weather-card">
              <div class="rr-card-body rr-weather-body-wrap">
                <div class="rr-weather-banner is-{{ $weatherMood }} hv2-lobby-weather-banner">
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

            <div class="rr-col-label">Nav · Live Feeds</div>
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
                <span class="rr-tag"><span class="rr-pulse"></span>Live</span>
              </div>
              <div class="rr-card-body rr-icon-row">
                @forelse($liveOdds as $odd)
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
                @empty
                  <div class="rr-icon-pill">
                    <span class="rr-dot"></span>
                    <span class="rr-pill-text">Odds posting soon</span>
                  </div>
                @endforelse
              </div>
            </div>

            <div class="rr-card rr-mood-neutral">
              <div class="rr-card-head">
                <span class="rr-label">Live Picks</span>
                <span class="rr-experts-brand">{{ $livePicksBrand }}</span>
              </div>
              <div class="rr-card-body rr-icon-row">
                @forelse($livePicks as $pick)
                  <a class="rr-icon-pill" href="{{ url($pick['url'] ?? '/picks') }}">
                    <span class="rr-dot"></span>
                    <span class="rr-pill-text">{{ $pick['label'] ?? '' }}</span>
                    @if(!empty($pick['time']))
                      <span class="rr-pick-time">{{ $pick['time'] }}</span>
                    @endif
                  </a>
                @empty
                  <div class="rr-icon-pill">
                    <span class="rr-dot"></span>
                    <span class="rr-pill-text">Picks posting soon</span>
                  </div>
                @endforelse
              </div>
            </div>
          </div>
        </div>

        {{-- Right: Sports Marquee + What's Buzzing --}}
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
                        <p class="rr-marquee-body" data-hv2-marquee-body>{{ $activeMarqueeBody }}</p>
                      @else
                        <p class="rr-marquee-body" data-hv2-marquee-body hidden></p>
                      @endif
                    </div>
                  </div>
                  <div class="rr-marquee-photo" @if(count($heroSlides) > 1) data-hv2-marquee-carousel @endif>
                    <div class="rr-marquee-media">
                      @if(count($heroSlides) > 1)
                        <div class="rr-marquee-slides">
                          @foreach($heroSlides as $idx => $slide)
                          <img
                            class="rr-marquee-slide{{ $idx === 0 ? ' is-active' : '' }}"
                            src="{{ $slide['url'] }}"
                            alt="{{ $marqueeHeadline }}"
                            data-hv2-marquee-caption="{{ e($slide['caption'] ?? '') }}"
                            style="object-fit:{{ $slide['fit'] ?? 'contain' }};object-position:{{ $slide['focal'] ?? 'center' }};"
                            loading="{{ $idx === 0 ? 'eager' : 'lazy' }}"
                          >
                          @endforeach
                        </div>
                        <div class="rr-marquee-dots" aria-hidden="true">
                          @foreach($heroSlides as $idx => $slide)
                          <button type="button" class="rr-marquee-dot{{ $idx === 0 ? ' is-active' : '' }}" data-hv2-marquee-dot="{{ $idx }}" aria-label="Slide {{ $idx + 1 }}"></button>
                          @endforeach
                        </div>
                      @else
                        <img
                          src="{{ $heroSlides[0]['url'] }}"
                          alt="{{ $marqueeHeadline }}"
                          data-hv2-marquee-caption="{{ e($heroSlides[0]['caption'] ?? '') }}"
                          style="object-fit:{{ $heroSlides[0]['fit'] ?? 'contain' }};object-position:{{ $heroSlides[0]['focal'] ?? 'center' }};"
                          loading="lazy"
                        >
                      @endif
                    </div>
                    <div class="rr-marquee-caption" data-hv2-marquee-caption-label>{{ $marqueeCaption }}</div>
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
      </div>
    </div>
  </div>
</section>
