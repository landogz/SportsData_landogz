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
  $resultKey = strtolower(trim((string) ($featured['result'] ?? '')));
  $resultEmoji = match ($resultKey) {
    'win' => '💰',
    'loss' => '❌',
    'rain', 'rain1' => '🌧️',
    'push' => '🤝',
    default => '🏆',
  };
  $featuredPeriod = (string) ($featured['period'] ?? 'yday');
  $footerPeriod = (string) ($footer['period'] ?? 'yday');
  $featuredUrl = (string) ($featured['url'] ?? '#');
  $mood = in_array(($P['mood'] ?? ''), ['morning', 'evening'], true) ? $P['mood'] : 'morning';
  $registerUrl = route('register');
  $loginUrl = route('login');
@endphp

@include('pages.romper-marquee.partials.styles')

<div class="rm-shell is-{{ $mood }}">
  {{-- Top chrome — preview strip --}}
  <div class="rm-chrome">
    <div class="rm-chrome-bar">
      <div class="rm-chrome-center">
        <img class="rm-chrome-logo" src="{{ asset('img/romper-marquee/logocenter.jpeg') }}" alt="SportsData">
        <span class="rm-chrome-strip">{{ $P['strip_label'] ?? 'SPORTSDATA ODDS · 2 MINS REPORTS' }}</span>
      </div>
    </div>
  </div>

  <div class="rm-page">
    <header class="rm-hero">
      <div>
        <div class="rm-hero-brand">{{ $P['brand'] ?? 'SportsData Odds' }}</div>
        <div class="rm-hero-title">{{ $P['title'] ?? 'Marquee · Morning' }}</div>
      </div>
      {{-- Same weather card pattern as /email-custom (WeatherApiService) --}}
      <div class="rm-weather-card">
        <div class="rm-weather-top">
          <div class="rm-weather-details">
            <div class="rm-weather-greeting">{{ $weather['greeting'] ?? 'Good Morning' }}</div>
            <div class="rm-weather-temp">{{ $weather['temp_display'] ?? (($weather['temp'] ?? '25') . '°') }}</div>
            <div class="rm-weather-desc">{{ $weather['condition'] ?? 'Partly Cloudy' }}</div>
          </div>
          <div class="rm-weather-icon">
            @if(!empty($weather['icon_url']))
              <img src="{{ $weather['icon_url'] }}" alt="" width="36" height="36">
            @else
              <span>{{ $weather['icon_emoji'] ?? '⛅' }}</span>
            @endif
          </div>
        </div>
        <div class="rm-weather-name">{{ $weather['name'] ?? 'Marc Lawrence' }}</div>
      </div>
    </header>

    <div class="rm-grid">
      <section class="rm-experts" aria-label="SDXperts">
        <div class="rm-experts-head">SDXPERTS · Y'DAY · L10</div>
        @foreach($experts as $i => $expert)
          @php
            $expPhoto = trim((string) ($expert['photo'] ?? ''));
            $expPhotoPublic = $expPhoto !== '' ? public_path(ltrim(parse_url($expPhoto, PHP_URL_PATH) ?: $expPhoto, '/')) : '';
            $expPhotoOk = $expPhoto !== '' && (
              str_starts_with($expPhoto, 'http://') ||
              str_starts_with($expPhoto, 'https://') ||
              ($expPhotoPublic !== '' && file_exists($expPhotoPublic))
            );
            $expUrl = (string) ($expert['url'] ?? '#');
            $tone = ['hot','warm','mid','cool','soft'][$i % 5];
          @endphp
          <a class="rm-expert" href="{{ $expUrl }}" @if($expUrl !== '#' && $expUrl !== '') target="_blank" rel="noopener" @endif>
            @if($expPhotoOk)
              <img class="rm-avatar rm-avatar-img" src="{{ str_starts_with($expPhoto, 'http') ? $expPhoto : asset(ltrim($expPhoto, '/')) }}" alt="{{ $expert['name'] ?? '' }}">
            @else
              <span class="rm-avatar">{{ $expert['initials'] ?? '' }}</span>
            @endif
            <div class="rm-expert-meta">
              <div class="rm-expert-name">{{ $expert['name'] ?? '' }}</div>
              <div class="rm-expert-yday">{{ ($expert['yday'] ?? '0-0') }} Y'D</div>
            </div>
            <span class="rm-l10 is-{{ $tone }}"><span class="rm-l10-num">{{ $expert['l10'] ?? '0-0' }}</span></span>
          </a>
        @endforeach
      </section>

      <section class="rm-buzz" aria-label="What's Buzzing">
        <div class="rm-buzz-head">
          <span class="rm-label">Whats Buzzing</span>
          <span class="rm-buzz-head-right">
            <span class="rm-date">{{ $P['buzz_date'] ?? now()->format('D · M j') }}</span>
            <span class="rm-bee" aria-hidden="true">🐝</span>
          </span>
        </div>
        <div class="rm-buzz-body">
          @if(!empty($buzz['greeting']))
            <p class="rm-buzz-greeting">{{ $buzz['greeting'] }}</p>
          @endif
          <div class="rm-buzz-copy">
            @foreach(preg_split("/\n{2,}/", (string) ($buzz['body'] ?? '')) ?: [] as $para)
              @if(trim($para) !== '')
                <p>{!! nl2br(e(trim($para))) !!}</p>
              @endif
            @endforeach
          </div>
        </div>
        <div class="rm-buzz-foot">
          <a class="rm-buzz-more" href="{{ url('/romper-lobby') }}">Cont Reading →</a>
        </div>
      </section>

      <section class="rm-marquee" aria-label="SportsData Marquee" data-period="{{ $featuredPeriod === 'last7' ? 'last7' : 'yday' }}">
        <div class="rm-marquee-nav">
          <button type="button" class="rm-side {{ $featuredPeriod !== 'last7' ? 'is-active' : '' }}" data-rm-period="yday">Y'Day</button>
          <span class="rm-center">SportsData Marquee</span>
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

        <div class="rm-stats">
          <div class="rm-stat">
            <span class="rm-k">Odds</span>
            <span class="rm-v">{{ $featured['odds'] ?? '+0' }}</span>
          </div>
          <div class="rm-stat">
            <span class="rm-k">Risk</span>
            <span class="rm-v">{{ $featured['risk'] ?? '100' }}</span>
          </div>
          <div class="rm-stat">
            <span class="rm-k">Result</span>
            <span class="rm-v">
              @if(!empty($featured['result']) || $resultKey !== '')
                <span class="rm-emoji" title="{{ strtoupper($featured['result'] ?? 'WIN') }}">{{ $resultEmoji }}</span>
              @else
                <span class="rm-emoji">🏆</span>
              @endif
            </span>
          </div>
        </div>

        <div class="rm-featured-name">{{ $featured['name'] ?? 'Featured' }}</div>
      </section>
    </div>

    @include('pages.romper-marquee.partials.badge-cards')

    <footer class="rm-authbar">
      <form class="rm-auth-form" action="{{ $registerUrl }}" method="get">
        <input type="email" name="email" placeholder="Type your email..." aria-label="Email">
        <a class="rm-btn rm-btn-register" href="{{ $registerUrl }}">Register</a>
        <a class="rm-btn rm-btn-signin" href="{{ $loginUrl }}">Sign in</a>
      </form>
      <div class="rm-tagline">{{ $P['tagline'] ?? 'May the ball bounce our way' }}</div>
      <a class="rm-choices" href="{{ route('picks.index') }}">{{ $P['choices_note'] ?? 'Visit to Picks Page' }}</a>
    </footer>
  </div>
</div>
<script src="{{ asset('js/modules/romper-marquee/marquee-period.js') }}?v=1" defer></script>
@endsection
