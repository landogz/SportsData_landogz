@extends('layouts.default')

@section('content')
@php
  $L = $lobby ?? [];
  $feeds = $L['feeds'] ?? [];
  $liveOdds = $L['live_odds'] ?? [];
  $livePicks = $L['live_picks'] ?? [];
  $chat = $L['chat'] ?? [];
  $buzz = $L['buzz'] ?? [];
  $kpis = $L['kpis'] ?? [];
  $recap = $L['recap'] ?? [];
  $marquee = $L['marquee_ui'] ?? [];
  $deepDive = $L['deep_dive'] ?? [];
  $results = $L['results'] ?? [];
  $magic = $L['magic_marquee'] ?? [];
  $matchups = $L['matchups'] ?? [];
  $analyzer = $L['analyzer'] ?? [];
  $heroImagesRaw = $marquee['hero_images'] ?? [];
  if (! is_array($heroImagesRaw) || $heroImagesRaw === []) {
    $heroImagesRaw = [($marquee['hero_image'] ?? 'img/romper-lobby/marquee-hero.jpg')];
  }
  $heroImages = collect($heroImagesRaw)->map(function ($src) {
    $src = trim((string) $src);
    if ($src === '') {
      return null;
    }
    if (preg_match('#^https?://#i', $src)) {
      return $src;
    }
    return asset(ltrim($src, '/'));
  })->filter()->values()->all();
  if ($heroImages === []) {
    $heroImages = [asset('img/romper-lobby/marquee-hero.jpg')];
  }
@endphp

@include('pages.romper-lobby.partials.styles')

<div class="rr-lobby-page">
  <div class="rr-lobby-head">
    <div class="rr-eyebrow">The Romper Room</div>
    <h1>Today's Lobby</h1>
  </div>

  <div class="rr-lobby">
    {{-- COLUMN 1 — Nav · Live Feeds --}}
    <div>
      <div class="rr-col-label">Nav · Live Feeds</div>
      <div class="rr-stack">
        <div class="rr-card">
          <div class="rr-card-body" style="display:flex;flex-direction:column;gap:10px;">
            <div class="rr-menu-btn" aria-hidden="true">☰</div>
            <div class="rr-icon-row">
              @foreach($feeds as $feed)
                <a class="rr-icon-pill" href="{{ url($feed['url'] ?? '#') }}">
                  <span class="rr-dot"></span>{{ $feed['label'] ?? '' }}
                </a>
              @endforeach
            </div>
          </div>
        </div>

        <div class="rr-card rr-mood-live">
          <div class="rr-card-head">
            <span class="rr-label">Live Odds</span>
            <span class="rr-tag">Live</span>
          </div>
          <div class="rr-card-body rr-icon-row">
            @foreach($liveOdds as $odd)
              <a class="rr-icon-pill" href="{{ url($odd['url'] ?? '/odds') }}">
                <span class="rr-dot"></span>{{ $odd['label'] ?? '' }}
              </a>
            @endforeach
          </div>
        </div>

        <div class="rr-card rr-mood-neutral">
          <div class="rr-card-head"><span class="rr-label">Live Picks</span></div>
          <div class="rr-card-body rr-icon-row">
            @foreach($livePicks as $pick)
              <a class="rr-icon-pill" href="{{ url($pick['url'] ?? '/picks') }}">
                <span class="rr-dot"></span>{{ $pick['label'] ?? '' }}
              </a>
            @endforeach
          </div>
        </div>

        <div class="rr-card rr-mood-neutral">
          <div class="rr-card-head"><span class="rr-label">Live Chat</span></div>
          <div class="rr-card-body" style="font-size:11px;color:var(--rr-text-soft);">
            <a href="{{ url($chat['url'] ?? '/live-chat') }}">{{ $chat['status'] ?? 'VIP room active' }}</a>
          </div>
        </div>
      </div>
    </div>

    {{-- COLUMN 2 — Overview · Recap --}}
    <div>
      <div class="rr-col-label">Overview · Recap</div>
      <div class="rr-stack">
        <div class="rr-card rr-mood-recap">
          <div class="rr-card-head">
            <span class="rr-label">Recap</span>
            <span class="rr-tag">Y'Day</span>
          </div>
          <div class="rr-card-body">
            <div class="rr-recap-hero">{{ $recap['line'] ?? 'RECAP · 0-0 · 0' }}</div>
          </div>
        </div>

        <div class="rr-card rr-mood-neutral">
          <div class="rr-card-head"><span class="rr-label">What's Buzzing</span></div>
          <div class="rr-card-body">
            @if(!empty($buzz['greeting']))
              <p class="rr-buzz-greeting" style="font-size:13px;font-weight:600;color:var(--rr-text);line-height:1.35;margin:0 0 8px;">
                {{ $buzz['greeting'] }}
              </p>
            @endif
            <div class="rr-buzz-body" style="font-size:12px;line-height:1.5;color:var(--rr-text-soft);">
              {!! nl2br(e($buzz['body'] ?? '')) !!}
            </div>
            <div class="rr-ticker-row">
              <span>{{ $buzz['ticker_left'] ?? 'Real-Time Overview' }}</span>
              <span>{{ $buzz['ticker_right'] ?? 'Today · Tomorrow' }}</span>
            </div>
          </div>
        </div>

        <div class="rr-card rr-mood-neutral">
          <div class="rr-card-head"><span class="rr-label">Key Performance Indicators</span></div>
          <div class="rr-card-body rr-kpi-grid">
            <div class="rr-kpi"><div class="rr-n">{{ $kpis['wins'] ?? 0 }}</div><div class="rr-l">Wins · 30D</div></div>
            <div class="rr-kpi"><div class="rr-n">{{ $kpis['losses'] ?? 0 }}</div><div class="rr-l">Loss · 30D</div></div>
            <div class="rr-kpi"><div class="rr-n">{{ $kpis['profit'] ?? '0' }}</div><div class="rr-l">Profit · 30D</div></div>
            <div class="rr-kpi"><div class="rr-n">{{ $kpis['hit_rate'] ?? '0%' }}</div><div class="rr-l">Hit Rate</div></div>
          </div>
        </div>
      </div>
    </div>

    {{-- COLUMN 3 — Game Day · Deep Dive --}}
    <div>
      <div class="rr-col-label">Game Day Odds · Deep Dive</div>
      <div class="rr-stack">
        <div class="rr-card rr-mood-live">
          <div class="rr-card-head">
            <span class="rr-label">Live Sports Marquee</span>
            <span class="rr-tag"><span class="rr-pulse"></span>Live</span>
          </div>
          <div class="rr-card-body">
            <div class="rr-marquee">
              <div class="rr-marquee-text">
                <div class="rr-marquee-top">
                  <span class="rr-marquee-badge">{{ $marquee['badge'] ?? 'LIVE MARQUEE' }}</span>
                </div>
                <div class="rr-marquee-stats">
                  <div>ODDS {{ $marquee['odds'] ?? '+0' }}</div>
                  <div>STREAK {{ $marquee['streak'] ?? '0-0' }}</div>
                  @if(!empty($marquee['trend']))
                    <div>TREND {{ $marquee['trend'] }}</div>
                  @endif
                </div>
                <div class="rr-marquee-score">{{ $marquee['score'] ?? 'LIVE MARQUEE' }}</div>
              </div>
              <div class="rr-marquee-photo" @if(count($heroImages) > 1) data-rr-carousel @endif>
                @if(count($heroImages) > 1)
                  <div class="rr-marquee-slides">
                    @foreach($heroImages as $idx => $heroSrc)
                      <img
                        class="rr-marquee-slide{{ $idx === 0 ? ' is-active' : '' }}"
                        src="{{ $heroSrc }}"
                        alt="{{ $marquee['score'] ?? 'Live Marquee' }}"
                        loading="{{ $idx === 0 ? 'eager' : 'lazy' }}"
                      >
                    @endforeach
                  </div>
                  <div class="rr-marquee-dots" aria-hidden="true">
                    @foreach($heroImages as $idx => $heroSrc)
                      <button type="button" class="rr-marquee-dot{{ $idx === 0 ? ' is-active' : '' }}" data-rr-dot="{{ $idx }}" aria-label="Slide {{ $idx + 1 }}"></button>
                    @endforeach
                  </div>
                @else
                  <img
                    src="{{ $heroImages[0] }}"
                    alt="{{ $marquee['score'] ?? 'Live Marquee' }}"
                    loading="lazy"
                  >
                @endif
              </div>
            </div>
          </div>
        </div>

        <div class="rr-card rr-mood-neutral">
          <div class="rr-card-head">
            <span class="rr-label">Deep Dive Analysis</span>
            <span class="rr-tag">4 Core</span>
          </div>
          <div class="rr-card-body rr-wheel-row">
            <div class="rr-mini-wheel"><span>4C</span></div>
            <div class="rr-report-list">
              <div class="rr-report-row"><span>Philosophy</span><span class="rr-w">{{ $deepDive['philosophy'] ?? 'Set' }}</span></div>
              <div class="rr-report-row"><span>Profit</span><span class="rr-w">{{ $deepDive['profit'] ?? '+0' }}</span></div>
              <div class="rr-report-row"><span>Cash Flow</span><span class="rr-w">{{ $deepDive['cash_flow'] ?? 'On Track' }}</span></div>
            </div>
          </div>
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
                ])
              @endforeach
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- COLUMN 4 — Updates --}}
    <div>
      <div class="rr-col-label">Updates</div>
      <div class="rr-stack">
        <div class="rr-card">
          <div class="rr-card-body" style="display:flex;justify-content:space-between;align-items:center;">
            <span style="font-family:Oswald,Arial,sans-serif;font-weight:600;font-size:12px;">Updates</span>
            <div class="rr-bell" aria-hidden="true">🔔</div>
          </div>
        </div>

        <div class="rr-card rr-mood-rundown">
          <div class="rr-card-head">
            <span class="rr-label">Magic Marquee</span>
            <span class="rr-tag">M</span>
          </div>
          <div class="rr-card-body">
            <div class="rr-upd-item">
              <div class="rr-t">{{ $magic['time'] ?? 'Update aft 4:20pm' }}</div>
              <div class="rr-s">{{ $magic['subtitle'] ?? 'Roster lock window' }}</div>
            </div>
          </div>
        </div>

        <a class="rr-card rr-mood-neutral" href="{{ url($matchups['url'] ?? '/matchup') }}" style="display:block;">
          <div class="rr-card-head"><span class="rr-label">Interactive Matchups</span></div>
          <div class="rr-card-body">
            <div class="rr-upd-item">
              <div class="rr-t">{{ $matchups['title'] ?? "Today's Board" }}</div>
              <div class="rr-s">{{ $matchups['subtitle'] ?? 'Tap to expand' }}</div>
            </div>
          </div>
        </a>

        <a class="rr-card rr-mood-neutral" href="{{ url($analyzer['url'] ?? '/lobby') }}" style="display:block;">
          <div class="rr-card-head">
            <span class="rr-label">Sd4D Analyzer</span>
            <span class="rr-tag">BlackBook</span>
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
  </div>

  <div class="rr-footnote">SPORTSDATA ODDS · ROMPER ROOM LOBBY · LIGHT BUILD</div>
</div>

<script>
(function () {
  var root = document.querySelector('[data-rr-carousel]');
  if (!root) return;
  var slides = Array.prototype.slice.call(root.querySelectorAll('.rr-marquee-slide'));
  var dots = Array.prototype.slice.call(root.querySelectorAll('[data-rr-dot]'));
  if (slides.length < 2) return;
  var i = 0;
  var timer = null;

  function go(n) {
    i = (n + slides.length) % slides.length;
    slides.forEach(function (el, idx) {
      el.classList.toggle('is-active', idx === i);
    });
    dots.forEach(function (el, idx) {
      el.classList.toggle('is-active', idx === i);
    });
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
  start();
})();
</script>
@endsection
