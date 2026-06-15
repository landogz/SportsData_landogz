@extends('layouts.default')
@section('content')

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Barlow+Condensed:wght@600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/pages/mlb2026-matrix/overview.css') }}?v=8">

<div class="mlb2026-matrix-overview">
  <div class="page">

    <div class="hero">
      <div class="hero-texture"></div>
      <div class="hero-content">

        <div class="hero-header-row">
          <div class="hero-brand-col">
            <div class="hero-eyebrow">SportsData.com · MLB 2026</div>
            <div class="hero-title-stack">
              <div class="hero-title-line">The MLB 2026</div>
              <div class="hero-title-matrix-row">
                <span class="hero-title-matrix">Matrix</span>
                <img class="hero-mlb-logo" src="{{ asset('img/logos/mlb_logo.png') }}" alt="MLB">
              </div>
            </div>
          </div>

          <div class="hero-center-col">
            <div class="hero-media-frame" aria-hidden="true">
              <div class="hero-media-inner">
                <div class="hero-media-brand">
                  <img class="hero-media-logo" src="{{ asset('img/helmets/sportsdata.png') }}" alt="">
                  <div class="hero-media-copy">
                    <div class="hero-media-brand-name">Sports<span>Data</span> Odds</div>
                    <div class="hero-media-brand-sub">MLB 2026 MATRIX</div>
                  </div>
                </div>
                <div class="hero-media-stadium">
                  <img src="{{ asset('img/mlb2026-matrix/hero-stadium.svg') }}" alt="MLB stadium view">
                </div>
              </div>
            </div>
          </div>

          <div class="hero-wl-col">
            <div class="hero-wl-frame">
              <div class="hero-wl-panel">
                <div class="hero-wl-label">Wins · Loss</div>
                <div class="hero-wl-squares">
                  <span class="hero-wl-sq hero-wl-sq--win" id="globalWin">{{ $matrixYtdWin }}</span>
                  <span class="hero-wl-sq hero-wl-sq--loss" id="globalLoss">{{ $matrixYtdLoss }}</span>
                </div>
                <div class="hero-wl-ytd">YTD 2026</div>
              </div>
              <div class="hero-wl-foot">
                <span class="hero-wl-ball" aria-hidden="true">⚾</span>
                <a href="{{ $matrixLiveUrl }}" class="hero-live-btn" id="matrixHeroLiveBtn">Today Live ${{ number_format($matrixPnlDollars) }}</a>
              </div>
            </div>
          </div>
        </div>

        <div class="hero-mid-row">
          <p class="hero-sub">A proprietary qualification engine that identifies value plays across every MLB game — built on four core statistical categories, two sides of every matchup, and a Conviction score no spreadsheet can replicate.</p>
          <div class="hero-preview-card" aria-hidden="true">
            <span class="hero-preview-pill hero-preview-pill--core">Core</span>
            <span class="hero-preview-dove">🕊️</span>
            <span class="hero-preview-title">White Doves — The Good</span>
            <span class="hero-preview-pill hero-preview-pill--mrt">MRT Streaks</span>
          </div>
        </div>

        <div class="hero-tags" id="matrixHeroTags">
          <a href="#main-board" class="hero-tag active" data-matrix-tag>White Doves Framework</a>
          <a href="#qualifiers" class="hero-tag" data-matrix-tag>$Moves</a>
          <a href="#matchup" class="hero-tag" data-matrix-tag>Core + MRT Streaks</a>
          <a href="#conviction" class="hero-tag" data-matrix-tag>Conviction Scoring</a>
          <button type="button" class="hero-tag hero-tag--gallery" data-matrix-gallery-open>30 Teams · 4 Categories</button>
        </div>
      </div>
    </div>

    <div class="stats-strip" id="stats-strip">
      <div class="stat-item">
        <div class="stat-kicker">Unique Proprietary</div>
        <div class="stat-val gold">4</div>
        <div class="stat-lbl">Core Logic</div>
      </div>
      <div class="stat-div"></div>
      <div class="stat-item">
        <div class="stat-kicker">Core + Mrt</div>
        <div class="stat-val">30</div>
        <div class="stat-lbl">Team Views</div>
      </div>
      <div class="stat-div"></div>
      <div class="stat-item">
        <div class="stat-kicker">Standings Conviction</div>
        <div class="stat-val">24 | 7</div>
        <div class="stat-lbl">Live Update</div>
      </div>
      <div class="stat-div"></div>
      <div class="stat-item">
        <div class="stat-kicker">Dual Lens</div>
        <div class="stat-val">2</div>
        <div class="stat-lbl">Value Views</div>
      </div>
      <div class="stat-div"></div>
      <div class="stat-item">
        <div class="stat-kicker">Price Guard</div>
        <div class="stat-val">−225</div>
        <div class="stat-lbl">Auto Disqualify</div>
      </div>
    </div>

    <div class="matrix-gallery hidden" id="matrix-gallery" aria-hidden="true">
      <div class="matrix-gallery-head">
        <div>
          <div class="matrix-gallery-eyebrow">View Gallery</div>
          <h2 class="matrix-gallery-title">Matrix screens — larger detail</h2>
        </div>
        <button type="button" class="matrix-gallery-close" data-matrix-gallery-close aria-label="Close gallery">Close</button>
      </div>
      <div class="matrix-gallery-grid">
        <figure class="matrix-gallery-item">
          <button type="button" class="matrix-gallery-thumb" data-matrix-lightbox="{{ asset('img/mlb2026-matrix/cards-reference.png') }}" data-matrix-caption="Overview — hero, stats, and navigation">
            <img src="{{ asset('img/mlb2026-matrix/cards-reference.png') }}" alt="Matrix overview preview">
          </button>
          <figcaption>Overview</figcaption>
        </figure>
        <figure class="matrix-gallery-item">
          <button type="button" class="matrix-gallery-thumb" data-matrix-lightbox="{{ asset('img/mlb2026-matrix/main.png') }}" data-matrix-caption="Main Board — 30 teams by division">
            <img src="{{ asset('img/mlb2026-matrix/main.png') }}" alt="Main Board preview">
          </button>
          <figcaption>Main Board</figcaption>
        </figure>
        <figure class="matrix-gallery-item">
          <button type="button" class="matrix-gallery-thumb" data-matrix-lightbox="{{ asset('img/mlb2026-matrix/matchup.png') }}" data-matrix-caption="Matchup — head-to-head qualifier cards">
            <img src="{{ asset('img/mlb2026-matrix/matchup.png') }}" alt="Matchup preview">
          </button>
          <figcaption>Matchup</figcaption>
        </figure>
        <figure class="matrix-gallery-item">
          <button type="button" class="matrix-gallery-thumb" data-matrix-lightbox="{{ asset('img/mlb2026-matrix/moves.png') }}" data-matrix-caption="$Moves — White Doves, Black Doves, Dirty White Balls">
            <img src="{{ asset('img/mlb2026-matrix/moves.png') }}" alt="$Moves preview">
          </button>
          <figcaption>$Moves</figcaption>
        </figure>
      </div>
    </div>

    <div class="matrix-lightbox hidden" id="matrix-lightbox" role="dialog" aria-modal="true" aria-hidden="true">
      <button type="button" class="matrix-lightbox-backdrop" data-matrix-lightbox-close aria-label="Close"></button>
      <div class="matrix-lightbox-panel">
        <button type="button" class="matrix-lightbox-close" data-matrix-lightbox-close aria-label="Close">×</button>
        <img class="matrix-lightbox-img" id="matrix-lightbox-img" src="" alt="">
        <p class="matrix-lightbox-caption" id="matrix-lightbox-caption"></p>
      </div>
    </div>

    <div class="cards">
      <div class="card card-1" id="main-board">
        <div class="card-top">
          <div class="card-accent"></div>
          <div class="card-tab-label">Main</div>
        </div>
        <div class="card-num">01 · What it is</div>
        <div class="card-title">A living baseball intelligence system</div>
        <div class="card-body">
          <p class="card-copy">The Matrix evaluates every MLB team daily across four categories — <strong>Day/Week, Site Day, Game Number,</strong> and <strong>Series Site</strong> — using a strict Win-Loss qualification ladder.</p>
          <div class="card-preview">
            <img src="{{ asset('img/mlb2026-matrix/main.png') }}" alt="Main Board preview">
          </div>
        </div>
        <div class="pill-row">
          <span class="pill pill-green">White Doves</span>
          <span class="pill pill-red">Black Doves</span>
          <span class="pill pill-amber">Dirty White Balls</span>
          <span class="pill pill-gray" id="conviction">Conviction</span>
        </div>
      </div>

      <div class="card card-2" id="matchup">
        <div class="card-top">
          <div class="card-accent"></div>
          <div class="card-tab-label">Matchup</div>
        </div>
        <div class="card-num">02 · Where to find it</div>
        <div class="card-title">Three pages. One unified view.</div>
        <div class="card-body">
          <p class="card-copy">Live daily at <strong>sportsdata.com/mlb2026</strong> — no login maze, no noise. <strong>Main Board</strong> — all 30 teams by division. Every category, color-coded at a glance.</p>
          <div class="card-preview">
            <img src="{{ asset('img/mlb2026-matrix/matchup.png') }}" alt="Matchup preview">
          </div>
        </div>
        <div class="pill-row">
          <span class="pill pill-gray">Main Board</span>
          <span class="pill pill-gray">Matchup</span>
          <span class="pill pill-gray">$Moves</span>
        </div>
      </div>

      <div class="card card-3" id="qualifiers">
        <div class="card-top">
          <div class="card-accent"></div>
          <div class="card-tab-label">$Moves</div>
        </div>
        <div class="card-num">03 · What it does for you</div>
        <div class="card-title">Cuts the noise. Surfaces the edge.</div>
        <div class="card-body">
          <p class="card-copy">The Matrix runs the daily audit so you don't have to. No guessing which way a team is trending — the qualifying logic surfaces only teams with a <strong>statistically meaningful edge</strong> right now.</p>
          <div class="card-preview">
            <img src="{{ asset('img/mlb2026-matrix/moves.png') }}" alt="$Moves preview">
          </div>
        </div>
        <div class="pill-row">
          <span class="pill pill-green">Core · YTD edge</span>
          <span class="pill pill-amber">MRT · Recent streak</span>
          <span class="pill pill-gray">Auto-DQ at −225</span>
        </div>
      </div>
    </div>

    <div class="bottom-bar">
      <div class="bottom-logo">
        Marc Lawrence Jr.
        <span>Creator · SportsData.com</span>
        <span>aka The Cincinnati Kid</span>
      </div>
      <div class="bottom-div"></div>
      <div class="bottom-tagline">
        <strong>The same analytical mind behind decades of sports intelligence at SportsData.com, and creator of Pay After You Win Tech.</strong>
        The Matrix is the next evolution — a system built on ratio, streak, and conviction — not hunches.
      </div>
      <a href="{{ $matrixLiveUrl }}" class="cta">View Live ↗</a>
    </div>

    <p class="footer-note">MLB 2026 Matrix · SportsData.com · Built by Marc Lawrence Jr. · Proprietary System</p>

  </div>
</div>

<script>
window.__MATRIX_OVERVIEW__ = @json(['snapshotUrl' => $matrixSnapshotUrl, 'isViewingToday' => $matrixIsViewingToday]);
</script>
<script src="{{ asset('js/pages/mlb2026-matrix/overview.js') }}?v=4"></script>

@endsection
