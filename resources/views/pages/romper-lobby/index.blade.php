@extends('layouts.default')

@section('content')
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

        @include('pages.romper-lobby.partials.game-odds-card', ['gameOdds' => $gameOdds])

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
            @include('pages.romper-lobby.partials.marquee-carousel-stack', ['marquee' => $marquee, 'buzz' => $buzz])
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

<script src="{{ asset('js/modules/romper-lobby/marquee-carousel.js') }}?v=8"></script>
<script src="{{ asset('js/modules/romper-lobby/kpi-tabs.js') }}?v=1"></script>
<script src="{{ asset('js/modules/romper-lobby/game-odds-carousel.js') }}?v=2"></script>
@endsection
