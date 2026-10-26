@extends('layouts.default')

@section('content')
@php
  $P = $page ?? [];
  $weather = $P['weather'] ?? [];
  $experts = $P['experts'] ?? [];
  $buzz = $P['buzz'] ?? [];
  $featured = $P['featured'] ?? [];
  $footer = $P['footer'] ?? [];
  $photo = trim((string) ($featured['photo'] ?? ''));
  $photoPublic = $photo !== '' ? public_path(ltrim(parse_url($photo, PHP_URL_PATH) ?: $photo, '/')) : '';
  $photoExists = $photo !== '' && (
    str_starts_with($photo, 'http://') ||
    str_starts_with($photo, 'https://') ||
    ($photoPublic !== '' && file_exists($photoPublic))
  );
  $resultShow = ! empty($featured['result_show']);
  $resultEmoji = (string) ($featured['result_display'] ?? ($resultShow ? ($featured['result_emoji'] ?? '—') : '—'));
  $wagerLabel = trim((string) ($featured['wager_type'] ?? ''));
  if ($wagerLabel === '') {
    $wagerLabel = '—';
  }
  $lineValue = trim((string) ($featured['line'] ?? ''));
  if ($lineValue === '') {
    $lineValue = '—';
  }
  $featuredPeriod = (string) ($featured['period'] ?? 'yday');
  $footerPeriod = (string) ($footer['period'] ?? 'yday');
  $featuredUrl = (string) ($featured['url'] ?? '#');
  $mood = in_array(($P['mood'] ?? ''), ['morning', 'afternoon', 'evening'], true) ? $P['mood'] : 'morning';
  $registerUrl = route('register');
  $loginUrl = route('login');
  $heroGreeting = (string) ($weather['greeting'] ?? 'Good Morning');
  $heroName = trim((string) ($weather['name'] ?? ''));
  if ($heroName !== '') {
    $heroName = explode(' ', $heroName)[0] ?? $heroName;
  }
@endphp

@include('pages.romper-marquee.partials.styles')

<div class="rm-shell is-{{ $mood }}">
  <div class="rm-page">
    <header class="rm-hero">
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
        <div class="rm-weather-hello">
          <div class="rm-weather-hello-line">{{ $heroGreeting }}</div>
          @if($heroName !== '')
            <div class="rm-weather-hello-name">{{ $heroName }}</div>
          @endif
        </div>
      </div>

      <div class="rm-hero-welcome">
        <div class="rm-hero-hello">{{ $heroGreeting }}</div>
        @if($heroName !== '')
          <div class="rm-hero-name">{{ $heroName }}</div>
        @endif
      </div>

      <div class="rm-hero-brand-block">
        <div class="rm-hero-copy-main">
          <svg class="rm-hero-mlogo" width="84" height="96" viewBox="0 0 84 96" aria-hidden="true" focusable="false">
            <defs>
              <linearGradient id="rmShieldGrad" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="#EF9F27"/>
                <stop offset="55%" stop-color="#D85A30"/>
                <stop offset="100%" stop-color="#712B13"/>
              </linearGradient>
            </defs>
            <path d="M42 4 L78 16 L78 46 C78 70 62 86 42 92 C22 86 6 70 6 46 L6 16 Z" fill="url(#rmShieldGrad)" stroke="#FAEEDA" stroke-width="1.5"/>
            <path d="M42 14 L70 23 L70 46 C70 64 58 76 42 81 C26 76 14 64 14 46 L14 23 Z" fill="none" stroke="#FAEEDA" stroke-width="0.75" opacity="0.5"/>
            <text x="42" y="50" text-anchor="middle" font-size="22" font-weight="500" fill="#FAEEDA" font-family="sans-serif">M</text>
            <path d="M30 60 L36 56 L42 62 L48 54 L54 60" fill="none" stroke="#FAEEDA" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <div class="rm-hero-copy-text">
            <div class="rm-hero-brand">{{ $P['brand'] ?? 'SportsData Odds' }}</div>
            <div class="rm-hero-title">{{ $P['hero_title'] ?? 'SDXperts Marquee' }}</div>
          </div>
        </div>
        <div class="rm-hero-schedule">{{ $P['schedule_note'] ?? 'Mon–Sat after 4:20 • Sun after 11am' }}</div>
      </div>
    </header>

    <div class="rm-grid">
      @include('pages.romper-marquee.partials.badge-cards')

      <section class="rm-buzz" aria-label="What's Buzzing">
        <div class="rm-buzz-head">
          <span class="rm-label">What's Buzzing</span>
          <span class="rm-buzz-head-right">
            <span class="rm-date">{{ $P['buzz_date'] ?? now()->format('D · M j') }}</span>
            <span class="rm-bee" aria-hidden="true">🐝</span>
          </span>
        </div>
        <div class="rm-buzz-body">
          <div class="rm-buzz-main">
            @if(!empty($buzz['greeting']))
              <p class="rm-buzz-greeting">{{ $buzz['greeting'] }}</p>
            @endif
            <div class="rm-buzz-copy" id="rm-buzz-copy" data-rm-buzz-copy>
              @foreach(preg_split("/\n{2,}/", (string) ($buzz['body'] ?? '')) ?: [] as $para)
                @if(trim($para) !== '')
                  <p>{!! nl2br(e(trim($para))) !!}</p>
                @endif
              @endforeach
            </div>
          </div>
          @php
            $buzzImage = trim((string) ($buzz['image_url'] ?? ''));
            $buzzLink = trim((string) ($buzz['link_url'] ?? ''));
            $buzzLinkLabel = trim((string) ($buzz['link_label'] ?? ''));
            $buzzHasLink = $buzzLink !== '' && $buzzLinkLabel !== '';
          @endphp
          @if($buzzImage !== '')
            <img class="rm-buzz-photo" src="{{ $buzzImage }}" alt="{{ $buzz['greeting'] ?? "What's Buzzing" }}">
          @endif
        </div>
        @if($buzzHasLink)
          <div class="rm-buzz-foot">
            <a class="rm-buzz-link" href="{{ $buzzLink }}" @if(str_starts_with($buzzLink, 'http')) target="_blank" rel="noopener noreferrer" @endif>{{ $buzzLinkLabel }}</a>
          </div>
        @endif
      </section>

      <section class="rm-marquee" aria-label="SportsData Marquee" data-period="{{ $featuredPeriod === 'last7' ? 'last7' : 'yday' }}">
        <div class="rm-marquee-nav">
          <span class="rm-center">SportsData Marquee</span>
          <button type="button" class="rm-side {{ $featuredPeriod !== 'last7' ? 'is-active' : '' }}" data-rm-period="yday">Y'Day</button>
          <button type="button" class="rm-side {{ $featuredPeriod === 'last7' ? 'is-active' : '' }}" data-rm-period="last7">Last 7</button>
        </div>

        <a class="rm-marquee-profile" href="{{ $featuredUrl }}" @if($featuredUrl !== '#' && $featuredUrl !== '') target="_blank" rel="noopener" @endif>
          <span class="rm-profile-expert" data-rm-view="expert" @if($featuredPeriod === 'last7') hidden @endif>
            @if($photoExists)
              <img class="rm-photo" src="{{ str_starts_with($photo, 'http') ? $photo : asset(ltrim($photo, '/')) }}" alt="{{ $featured['name'] ?? 'Featured' }}">
            @else
              <span class="rm-photo-fallback" aria-hidden="true">
                {{ strtoupper(substr((string) ($featured['name'] ?? 'M'), 0, 1)) }}
              </span>
            @endif
          </span>
          <span class="rm-profile-mlogo" data-rm-view="last7" @if($featuredPeriod !== 'last7') hidden @endif>
            <img class="rm-m-static" src="{{ asset('img/romper-marquee/mlogo.png') }}" alt="SportsData Marquee">
          </span>
        </a>

        <div class="rm-featured-name">{{ $featured['name'] ?? 'Featured' }}</div>

        <div class="rm-stats">
          <div class="rm-stat">
            <span class="rm-k">Odds</span>
            <span class="rm-v">{{ $featured['odds'] ?? '—' }}</span>
          </div>
          <div class="rm-stat">
            <span class="rm-k">{{ $wagerLabel }}</span>
            <span class="rm-v">{{ $lineValue }}</span>
          </div>
          <div class="rm-stat">
            <span class="rm-k">Result</span>
            <span class="rm-v">
              @if($resultShow)
                <span class="rm-emoji" title="{{ strtoupper((string) ($featured['result'] ?? '')) }}">{{ $resultEmoji }}</span>
              @else
                <span class="rm-v-pending" aria-label="Result unknown">{{ $resultEmoji }}</span>
              @endif
            </span>
          </div>
        </div>

        @php
          $awayTeam = is_array($featured['away'] ?? null) ? $featured['away'] : [];
          $homeTeam = is_array($featured['home'] ?? null) ? $featured['home'] : [];
          $awayLogo = trim((string) ($awayTeam['logo'] ?? ''));
          $homeLogo = trim((string) ($homeTeam['logo'] ?? ''));
          $awayName = (string) ($awayTeam['name'] ?? 'Away');
          $homeName = (string) ($homeTeam['name'] ?? 'Home');
        @endphp
        <div class="rm-matchup">
          <div class="rm-team-card">
            <img
              class="rm-team-logo"
              src="{{ $awayLogo !== '' ? (str_starts_with($awayLogo, 'http') ? $awayLogo : asset(ltrim($awayLogo, '/'))) : asset('img/nbalogo/noimage.png') }}"
              alt="{{ $awayName }}"
              onerror="this.src='{{ asset('img/nbalogo/noimage.png') }}'"
            >
            <span class="rm-team-name">{{ $awayName }}</span>
          </div>
          <div class="rm-matchup-cta">
            <a class="rm-buy-ticket" href="{{ $featuredUrl }}" @if($featuredUrl !== '#' && $featuredUrl !== '') target="_blank" rel="noopener" @endif>BUY TICKET</a>
          </div>
          <div class="rm-team-card">
            <img
              class="rm-team-logo"
              src="{{ $homeLogo !== '' ? (str_starts_with($homeLogo, 'http') ? $homeLogo : asset(ltrim($homeLogo, '/'))) : asset('img/nbalogo/noimage.png') }}"
              alt="{{ $homeName }}"
              onerror="this.src='{{ asset('img/nbalogo/noimage.png') }}'"
            >
            <span class="rm-team-name">{{ $homeName }}</span>
          </div>
          @if(trim((string) ($featured['event_when'] ?? '')) !== '')
            <div class="rm-event-when">{{ $featured['event_when'] }}</div>
          @endif
        </div>
      </section>
    </div>

    <div class="rm-board">
      @include('pages.romper-marquee.partials.risk-return-panel')

      <section class="rm-experts" aria-label="SDXperts" data-rm-experts-period="yday">
        <div class="rm-experts-box">
          <div class="rm-experts-head">
            <div class="rm-experts-switch">
              <div class="rm-experts-tabs" role="tablist" aria-label="SDXperts period">
                <button type="button" class="rm-experts-tab is-active" role="tab" id="rm-experts-tab-yday" aria-selected="true" aria-controls="rm-experts-panel-yday" data-rm-experts-period="yday">Y'day</button>
                <button type="button" class="rm-experts-tab" role="tab" id="rm-experts-tab-today" aria-selected="false" aria-controls="rm-experts-panel-today" data-rm-experts-period="today">Today</button>
              </div>
              <div class="rm-experts-brand">SDXPERTS</div>
            </div>
          </div>
          @php
            $expertPanels = [
              'yday' => [
                'rows' => array_slice(array_values($experts), 0, 4),
                'tag' => "Y'day",
                'record' => 'yday',
                'summary' => "Combined Y'day",
                'sub' => "Yesterday's results",
              ],
              'today' => [
                'rows' => array_slice(array_values($P['experts_today'] ?? []), 0, 4),
                'tag' => 'Today',
                'record' => 'record',
                'summary' => 'Combined Today',
                'sub' => "Today's results",
              ],
            ];
          @endphp
          @foreach($expertPanels as $panelKey => $panel)
            @php
              $panelWins = 0;
              $panelLosses = 0;
              foreach ($panel['rows'] as $panelRow) {
                if (preg_match('/^(\d+)\s*-\s*(\d+)/', (string) ($panelRow[$panel['record']] ?? ''), $panelMatch)) {
                  $panelWins += (int) $panelMatch[1];
                  $panelLosses += (int) $panelMatch[2];
                }
              }
              $panelTotal = $panelWins + $panelLosses;
              $panelRate = $panelTotal > 0 ? (int) round(($panelWins / $panelTotal) * 100) : 0;
            @endphp
            <div
              class="rm-experts-panel"
              id="rm-experts-panel-{{ $panelKey }}"
              role="tabpanel"
              aria-labelledby="rm-experts-tab-{{ $panelKey }}"
              data-rm-experts-panel="{{ $panelKey }}"
              @if($panelKey !== 'yday') hidden @endif
            >
              <p class="rm-experts-sub">{{ $panel['sub'] }}</p>
              @foreach($panel['rows'] as $rank => $expert)
                @php
                  $expPhoto = trim((string) ($expert['photo'] ?? ''));
                  $expPhotoPublic = $expPhoto !== '' ? public_path(ltrim(parse_url($expPhoto, PHP_URL_PATH) ?: $expPhoto, '/')) : '';
                  $expPhotoOk = $expPhoto !== '' && (
                    str_starts_with($expPhoto, 'http://') ||
                    str_starts_with($expPhoto, 'https://') ||
                    ($expPhotoPublic !== '' && file_exists($expPhotoPublic))
                  );
                  $expUrl = (string) ($expert['url'] ?? '#');
                  $panelRecord = (string) ($expert[$panel['record']] ?? '0-0');
                  $l10 = (string) ($expert['l10'] ?? '0-0');
                  $isTrophy = $panelKey === 'yday' && !empty($expert['is_trophy']);
                  $l10Tone = 'push';
                  if (preg_match('/^(\d+)\s*-\s*(\d+)/', $l10, $l10Match)) {
                    $l10Wins = (int) $l10Match[1];
                    $l10Losses = (int) $l10Match[2];
                    $l10Tone = $l10Wins > $l10Losses ? 'win' : ($l10Wins === $l10Losses ? 'push' : 'loss');
                  }
                @endphp
                <a class="rm-expert" href="{{ $expUrl }}" @if($expUrl !== '#' && $expUrl !== '') target="_blank" rel="noopener" @endif>
                  <span class="rm-expert-rank">{{ $rank + 1 }}</span>
                  @if($expPhotoOk)
                    <img class="rm-avatar rm-avatar-img" src="{{ str_starts_with($expPhoto, 'http') ? $expPhoto : asset(ltrim($expPhoto, '/')) }}" alt="{{ $expert['name'] ?? '' }}">
                  @else
                    <span class="rm-avatar">{{ $expert['initials'] ?? $panelRecord }}</span>
                  @endif
                  <div class="rm-expert-meta">
                    <div class="rm-expert-name">{{ $expert['name'] ?? '' }}</div>
                    <div class="rm-expert-yday">
                      <span class="rm-expert-tag">{{ $panel['tag'] }}</span> {{ $panelRecord }}
                    </div>
                  </div>
                  <span class="rm-expert-trophy-col">
                    @if($isTrophy)
                      <span class="rm-expert-trophy" title="Undefeated" aria-label="Undefeated">🏆</span>
                    @endif
                  </span>
                  <span class="rm-l10 rm-l10--{{ $l10Tone }}">
                    <span class="rm-l10-k">L10</span>
                    <span class="rm-l10-num">{{ $l10 }}</span>
                  </span>
                </a>
              @endforeach
              <div class="rm-experts-summary">
                <div class="rm-experts-summary-k">{{ $panel['summary'] }}</div>
                <div class="rm-experts-summary-v">{{ $panelWins }}-{{ $panelLosses }}</div>
                <div class="rm-experts-summary-rate">{{ $panelTotal > 0 ? $panelRate . '% win rate' : 'No results yet' }}</div>
                @if($panelTotal > 0)
                  <div class="rm-experts-bar" role="img" aria-label="{{ $panelWins }} wins, {{ $panelLosses }} losses">
                    <span class="rm-experts-bar-win" style="width: {{ $panelRate }}%"></span>
                    <span class="rm-experts-bar-loss" style="width: {{ 100 - $panelRate }}%"></span>
                  </div>
                  <div class="rm-experts-bar-key">
                    <span>{{ $panelWins }} wins</span>
                    <span>{{ $panelLosses }} losses</span>
                  </div>
                @endif
              </div>
            </div>
          @endforeach
          <a class="rm-experts-all" href="https://www.playbooksports.com/sdexperts/" target="_blank" rel="noopener noreferrer">See all <span aria-hidden="true">→</span></a>
        </div>
      </section>
    </div>

    {{-- Hidden for now — Today's Picks + KPI strip
    @include('pages.romper-marquee.partials.kpi-picks', [
        'kpi' => $kpi ?? [],
        'picks' => $picks ?? [],
    ])
    --}}

    <footer class="rm-authbar">
      <div class="rm-auth-left">
        <form class="rm-auth-form" action="{{ $registerUrl }}" method="get">
          <a class="rm-btn rm-btn-register" href="{{ $registerUrl }}">Register</a>
          <input type="email" name="email" placeholder="Type your email..." aria-label="Email">
          <a class="rm-btn rm-btn-signin" href="{{ $loginUrl }}">Sign in</a>
        </form>
      </div>
      <div class="rm-auth-right">
        <img class="rm-auth-flag" src="{{ asset('img/romper-marquee/us.svg') }}" alt="United States" width="28" height="21">
        <div class="rm-tagline">{{ $P['tagline'] ?? 'May The Ball Bounce Our Way' }}</div>
      </div>
    </footer>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js" defer></script>
<script src="{{ asset('js/modules/romper-marquee/marquee-period.js') }}?v=1" defer></script>
<script src="{{ asset('js/modules/romper-marquee/experts-period.js') }}?v=1" defer></script>
<script src="{{ asset('js/modules/romper-marquee/foot-period-stats.js') }}?v=8" defer></script>
<script src="{{ asset('js/modules/romper-marquee/qualifications-modal.js') }}?v=9" defer></script>
@endsection
