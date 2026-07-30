@extends('layouts.default')

@section('content')
@include('pages.twominutes-complex.partials.styles')

<div
  class="tmc-page"
  id="tmc-root"
  data-api-url="{{ url('/api/v1/twominutes-complex') }}"
>
  <div class="tmc-container">
    <div class="tmc-preview-badge">Inside Scores · 2 Mins Complex</div>

    <div class="tmc-master-header">
      <div class="tmc-header-inner">
        <div class="tmc-brand-left">
          <svg class="tmc-shield" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path d="M28 2L4 13V30C4 42 15 51 28 53C41 51 52 42 52 30V13L28 2Z" fill="#0d3b7a" stroke="#e85d24" stroke-width="1.5"/>
            <path d="M28 8L8 18V30C8 40 17 47 28 49C39 47 48 40 48 30V18L28 8Z" fill="#0a2d60"/>
            <text x="28" y="33" text-anchor="middle" font-size="15" font-weight="800" fill="#ffffff" font-family="sans-serif">2M</text>
            <text x="28" y="42" text-anchor="middle" font-size="5.5" fill="#e85d24" font-family="sans-serif" letter-spacing="1.2">REPORTS</text>
          </svg>
          <div class="tmc-brand-text">
            <h1>2 Mins Reports</h1>
            <div class="tmc-sub">Inside Scores · SportsData Odds</div>
          </div>
        </div>
        <div class="tmc-stopwatch">
          <svg width="30" height="30" viewBox="0 0 30 30" fill="none" aria-hidden="true">
            <circle cx="15" cy="18" r="11" stroke="rgba(255,255,255,0.65)" stroke-width="1.5"/>
            <path d="M15 9V6M12 6h6" stroke="rgba(255,255,255,0.65)" stroke-width="1.5" stroke-linecap="round"/>
            <path d="M15 18L20 13" stroke="#fff" stroke-width="2" stroke-linecap="round"/>
            <circle cx="15" cy="18" r="1.5" fill="#fff"/>
          </svg>
          <div>
            <div class="tmc-num">2</div>
            <div class="tmc-mins-label">Minutes</div>
          </div>
        </div>
      </div>
      <div class="tmc-header-stats" data-tmc-header>
        <div class="tmc-hstat">
          <div class="tmc-hl">Season W-L</div>
          <div class="tmc-hv" data-tmc-h="season_wl">—</div>
        </div>
        <div class="tmc-hstat">
          <div class="tmc-hl">Last 30 Days</div>
          <div class="tmc-hv" data-tmc-h="last_30_profit">—</div>
        </div>
        <div class="tmc-hstat">
          <div class="tmc-hl">30-Day W-L</div>
          <div class="tmc-hv" data-tmc-h="last_30_wl">—</div>
        </div>
        <div class="tmc-hstat">
          <div class="tmc-hl">Status</div>
          <div class="tmc-hv tmc-pos" data-tmc-h="status">Loading…</div>
        </div>
      </div>
    </div>

    <p class="tmc-sec-lbl">Sport P&amp;L Navigator</p>
    <div class="tmc-sport-nav" data-tmc-sports role="tablist" aria-label="Sport navigator"></div>

    <div class="tmc-scoreboard">
      <div class="tmc-sb-header">
        <div class="tmc-sb-title">
          <span class="tmc-live-dot" aria-hidden="true"></span>
          <span data-tmc-title>2 Mins Reports</span>
        </div>
        <div class="tmc-sb-date" data-tmc-date>—</div>
      </div>

      <div class="tmc-sb-row">
        <div class="tmc-sb-row-label">Yesterday</div>
        <div class="tmc-sb-cell">
          <div class="tmc-cell-lbl">Wins</div>
          <div class="tmc-cell-val tmc-v-win" data-tmc="yd.wins">—</div>
        </div>
        <div class="tmc-sb-cell">
          <div class="tmc-cell-lbl">Loss</div>
          <div class="tmc-cell-val tmc-v-loss" data-tmc="yd.losses">—</div>
        </div>
        <div class="tmc-sb-cell">
          <div class="tmc-cell-lbl">Profit</div>
          <div class="tmc-cell-val" data-tmc="yd.profit">—</div>
        </div>
      </div>

      <div class="tmc-sb-row">
        <div class="tmc-sb-row-label">Last 7 Days</div>
        <div class="tmc-sb-cell">
          <div class="tmc-cell-lbl">Wins</div>
          <div class="tmc-cell-val tmc-v-win" data-tmc="w7.wins">—</div>
        </div>
        <div class="tmc-sb-cell">
          <div class="tmc-cell-lbl">Loss</div>
          <div class="tmc-cell-val tmc-v-loss" data-tmc="w7.losses">—</div>
        </div>
        <div class="tmc-sb-cell">
          <div class="tmc-cell-lbl">Profit</div>
          <div class="tmc-cell-val" data-tmc="w7.profit">—</div>
        </div>
      </div>

      <div class="tmc-sb-row">
        <div class="tmc-sb-row-label">Last 30 Days</div>
        <div class="tmc-sb-cell">
          <div class="tmc-cell-lbl">Wins</div>
          <div class="tmc-cell-val tmc-v-win" data-tmc="s30.wins">—</div>
        </div>
        <div class="tmc-sb-cell">
          <div class="tmc-cell-lbl">Loss</div>
          <div class="tmc-cell-val tmc-v-loss" data-tmc="s30.losses">—</div>
        </div>
        <div class="tmc-sb-cell">
          <div class="tmc-cell-lbl">Profit</div>
          <div class="tmc-cell-val" data-tmc="s30.profit">—</div>
        </div>
      </div>
    </div>

    <p class="tmc-sec-lbl">Architecture Layer</p>
    <div class="tmc-wheel-note">
      <div class="tmc-wheel-icon" aria-hidden="true">⚙️</div>
      <div class="tmc-wheel-text">
        <h3>Core 4 Wheel — Strategy &amp; Architecture</h3>
        <p>Stays as a separate element. Powers the NFL · NBA · MLB · CBB multi-sport structure layer. Not a navigation tab — a foundation piece for platform marketing and storytelling.</p>
      </div>
    </div>

    <div class="tmc-footer">
      <p>Inside Scores · 2 Mins Complex · Live from twominutes overall</p>
      <p class="tmc-brand">SportsData Odds .com</p>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="{{ asset('js/modules/twominutes-complex/board.js') }}?v=1" defer></script>
@endsection
