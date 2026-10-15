{{-- Romper Lobby 2-col mirror: weather + feeds/odds/picks | marquee + buzz --}}
@php
  $L = $lobby ?? [];
  $feeds = $L['feeds'] ?? [];
  $gameOdds = $L['game_odds'] ?? [];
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
        {{-- First section: weather + nav feeds | Sports Marquee --}}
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
                @include('pages.romper-lobby.partials.marquee-carousel-stack', ['marquee' => $marquee, 'buzz' => $buzz])
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- Second section: odds + picks | featured pick --}}
      <div class="rr-lobby hv2-lobby__grid hv2-lobby__grid--capped">
        <div class="rr-col rr-col--skinny">
          <div class="rr-stack">
            @include('pages.romper-lobby.partials.game-odds-card', ['gameOdds' => $gameOdds])

            <div class="rr-card rr-mood-neutral rr-card--live-picks">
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

        <div class="rr-col rr-col--fat">
          <div class="rr-stack">
            @include('pages.homepage-v2._featured_marquee_section')
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
