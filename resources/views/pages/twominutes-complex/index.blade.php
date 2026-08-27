@extends('layouts.default')

@section('seo_title', '2 Mins Reports — SportsData Odds')
@section('seo_desc', 'Inside Scores 2 Mins Complex — premium graded board from SportsData Odds.')

@section('content')
@php
  $P = $page ?? [];
  $sport = $P['sport'] ?? 'cfb';
  $header = $P['header'] ?? [];
  $scoreboard = $P['scoreboard'] ?? [];
  $sports = $P['sports'] ?? [];
  $premium = $P['premium'] ?? [];
  $access = $P['access'] ?? ['tier' => 'free', 'is_member' => false, 'login_url' => url('/login')];
  $classic = $P['classic_routes'] ?? [];
  $yd = $scoreboard['yesterday'] ?? ['w'=>'—','l'=>'—','p'=>'—'];
  $w7 = $scoreboard['week7'] ?? ['w'=>'—','l'=>'—','p'=>'—'];
  $s30 = $scoreboard['day30'] ?? ['w'=>0,'l'=>0,'p'=>'0'];
  $profitClass = static function ($v) {
    $v = (string) $v;
    if (str_starts_with($v, '+')) return 'tmc-v-pos';
    if (str_starts_with($v, '-')) return 'tmc-v-neg';
    return '';
  };
@endphp

@include('pages.twominutes-complex.partials.styles')

<div
  class="tmc-page"
  id="tmc-root"
  data-board-url="{{ url('/api/v1/twominutes-complex/board') }}"
  data-file-url="{{ url('/api/v1/twominutes-complex/file') }}"
  data-sport="{{ $sport }}"
  data-login-url="{{ $access['login_url'] ?? url('/login') }}"
  data-is-member="{{ !empty($access['is_member']) ? '1' : '0' }}"
>
  <div class="tmc-container">
    <div class="tmc-preview-badge">Inside Scores · 2 Mins Complex</div>

    <div class="tmc-master-header">
      <div class="tmc-header-inner">
        <div class="tmc-brand-left">
          <svg class="tmc-shield-svg" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path d="M28 2L4 13V30C4 42 15 51 28 53C41 51 52 42 52 30V13L28 2Z" fill="#0d3b7a" stroke="#e85d24" stroke-width="1.5"/>
            <path d="M28 8L8 18V30C8 40 17 47 28 49C39 47 48 40 48 30V18L28 8Z" fill="#0a2d60"/>
            <text x="28" y="33" text-anchor="middle" font-size="15" font-weight="800" fill="#ffffff" font-family="sans-serif">2M</text>
            <text x="28" y="42" text-anchor="middle" font-size="5.5" fill="#e85d24" font-family="sans-serif" letter-spacing="1.2">REPORTS</text>
          </svg>
          <div class="tmc-brand-text">
            <h1>{{ $P['title'] ?? '2 Mins Reports' }}</h1>
            <div class="tmc-sub">{{ $P['subtitle'] ?? 'Inside Scores · SportsData Odds' }}</div>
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
            <div class="tmc-mins">Minutes</div>
          </div>
        </div>
      </div>
      <div class="tmc-header-stats" data-tmc-header>
        <div class="tmc-hstat">
          <div class="tmc-hl">Season W-L</div>
          <div class="tmc-hv" data-tmc-season>{{ $header['season_wl'] ?? '0 · 0' }}</div>
        </div>
        <div class="tmc-hstat">
          <div class="tmc-hl">Last 30 Days</div>
          <div class="tmc-hv {{ !empty($header['profit_pos']) ? 'pos' : '' }}" data-tmc-last30>{{ $header['last_30'] ?? '0' }}</div>
        </div>
        <div class="tmc-hstat">
          <div class="tmc-hl">30-Day W-L</div>
          <div class="tmc-hv" data-tmc-day30wl>{{ $header['day30_wl'] ?? '0 · 0' }}</div>
        </div>
        <div class="tmc-hstat">
          <div class="tmc-hl">Status</div>
          <div class="tmc-hv pos" data-tmc-status>{{ $header['status'] ?? '● Live' }}</div>
        </div>
      </div>
    </div>

    @if(!empty($classic))
      <p class="tmc-sec-lbl">Classic boards · Sub-routes</p>
      <div class="tmc-classic-nav" data-tmc-classic>
        @foreach($classic as $link)
          <a class="tmc-classic-link {{ ($link['key'] ?? '') === $sport ? 'is-active' : '' }}" href="{{ url($link['url'] ?? '#') }}">
            {{ $link['label'] ?? '' }}
          </a>
        @endforeach
      </div>
    @endif

    <p class="tmc-sec-lbl">Sport P&amp;L Navigator</p>
    <div class="tmc-sport-nav" id="tmcSportNav" data-tmc-sports>
      @foreach($sports as $tab)
        <button
          type="button"
          class="tmc-sport-tab {{ !empty($tab['active']) ? 'active' : '' }}"
          data-tmc-sport="{{ $tab['key'] }}"
        >
          <div class="tmc-s-icon" style="background:{{ $tab['icon_bg'] }};">{{ $tab['icon'] }}</div>
          <div class="tmc-s-name">{{ $tab['label'] }}</div>
          <div class="tmc-s-rec">{{ $tab['rec'] }}</div>
        </button>
      @endforeach
    </div>

    <div class="tmc-scoreboard">
      <div class="tmc-sb-header">
        <div class="tmc-sb-title">
          <div class="tmc-live-dot"></div>
          <span data-tmc-sb-title>2 Mins Reports — {{ strtoupper($sport === 'all' ? 'All Time' : $sport) }}</span>
        </div>
        <div class="tmc-sb-date-wrap">
          <label class="tmc-sr-only" for="tmc-game-date">Game date</label>
          <select id="tmc-game-date" class="tmc-date-select" data-tmc-game-date>
            @forelse(($P['dates'] ?? []) as $d)
              <option value="{{ $d }}" @selected(($P['game_date'] ?? '') === $d)>{{ \Carbon\Carbon::parse($d)->format('m/d/Y') }}</option>
            @empty
              <option value="">{{ $P['game_date_label'] ?? '—' }}</option>
            @endforelse
          </select>
        </div>
      </div>

      <div class="tmc-sb-row">
        <div class="tmc-sb-row-label">Yesterday</div>
        <div class="tmc-sb-cell"><div class="tmc-cell-lbl">Wins</div><div class="tmc-cell-val tmc-v-win" data-tmc-yd-w>{{ $yd['w'] }}</div></div>
        <div class="tmc-sb-cell"><div class="tmc-cell-lbl">Loss</div><div class="tmc-cell-val tmc-v-loss" data-tmc-yd-l>{{ $yd['l'] }}</div></div>
        <div class="tmc-sb-cell"><div class="tmc-cell-lbl">Profit</div><div class="tmc-cell-val" data-tmc-yd-p><span class="{{ $profitClass($yd['p']) }}">{{ $yd['p'] }}</span></div></div>
      </div>
      <div class="tmc-sb-row">
        <div class="tmc-sb-row-label">Last 7 Days</div>
        <div class="tmc-sb-cell"><div class="tmc-cell-lbl">Wins</div><div class="tmc-cell-val tmc-v-win" data-tmc-w7-w>{{ $w7['w'] }}</div></div>
        <div class="tmc-sb-cell"><div class="tmc-cell-lbl">Loss</div><div class="tmc-cell-val tmc-v-loss" data-tmc-w7-l>{{ $w7['l'] }}</div></div>
        <div class="tmc-sb-cell"><div class="tmc-cell-lbl">Profit</div><div class="tmc-cell-val" data-tmc-w7-p><span class="{{ $profitClass($w7['p']) }}">{{ $w7['p'] }}</span></div></div>
      </div>
      <div class="tmc-sb-row">
        <div class="tmc-sb-row-label">Last 30 Days</div>
        <div class="tmc-sb-cell"><div class="tmc-cell-lbl">Wins</div><div class="tmc-cell-val tmc-v-win" data-tmc-s30-w>{{ $s30['w'] }}</div></div>
        <div class="tmc-sb-cell"><div class="tmc-cell-lbl">Loss</div><div class="tmc-cell-val tmc-v-loss" data-tmc-s30-l>{{ $s30['l'] }}</div></div>
        <div class="tmc-sb-cell"><div class="tmc-cell-lbl">Profit</div><div class="tmc-cell-val" data-tmc-s30-p><span class="{{ $profitClass($s30['p']) }}">{{ $s30['p'] }}</span></div></div>
      </div>
    </div>

    <p class="tmc-sec-lbl">Premium Graded Board · From 4D Import</p>
    <div class="tmc-premium" data-tmc-premium>
      <div class="tmc-premium-head">
        <h2>SportsData Grades</h2>
        @php
          $boardType = in_array(($P['board_type'] ?? 'ats'), ['ou', 'su'], true) ? $P['board_type'] : 'ats';
        @endphp
        <div class="tmc-type-seg" role="group" aria-label="Type: ATS, OU, or SU">
          <button type="button" class="tmc-type-btn{{ $boardType === 'ats' ? ' is-active' : '' }}" data-tmc-type="ats" aria-pressed="{{ $boardType === 'ats' ? 'true' : 'false' }}">ATS</button>
          <button type="button" class="tmc-type-btn{{ $boardType === 'ou' ? ' is-active' : '' }}" data-tmc-type="ou" aria-pressed="{{ $boardType === 'ou' ? 'true' : 'false' }}">OU</button>
          <button type="button" class="tmc-type-btn{{ $boardType === 'su' ? ' is-active' : '' }}" data-tmc-type="su" aria-pressed="{{ $boardType === 'su' ? 'true' : 'false' }}">SU</button>
        </div>
        <div class="tmc-meta" data-tmc-premium-meta>
          {{ count($premium) }} plays · {{ strtoupper($sport) }} · {{ strtoupper($boardType) }}
          @if(!empty($P['game_date_label'])) · {{ $P['game_date_label'] }} @endif
          @if(empty($access['is_member'])) · Free slice @endif
        </div>
      </div>
      <div class="tmc-grade-grid" data-tmc-grade-grid>
        @forelse($premium as $row)
          <div class="tmc-grade-card">
            <div class="tmc-grade-badge {{ $row['grade_tone'] ?? 'watch' }}">
              <span class="tmc-letter">{{ $row['grade'] ?? 'D' }}</span>
              <span class="tmc-glabel">{{ $row['grade_label'] ?? 'Watch' }}</span>
            </div>
            <div class="tmc-grade-main">
              <div class="tmc-grade-team">{{ $row['team'] ?? '' }}</div>
              <div class="tmc-grade-meta">
                Rot {{ $row['rot'] ?? '—' }} · {{ $row['tc'] ?? '—' }}
                @if(!empty($row['streak']) && $row['streak'] !== '—') · Streak {{ $row['streak'] }} @endif
                @if(!empty($row['role'])) · {{ $row['role'] }} @endif
              </div>
              <div class="tmc-line-seq">
                <span><em>Line</em>{{ $row['current_line'] ?? $row['line'] ?? '—' }}</span>
                <span><em>Avg</em>{{ $row['avg_line'] ?? '—' }}</span>
                <span><em>LD</em>{{ $row['avg_ld'] ?? '—' }}</span>
                <span><em>Gap</em>{{ $row['gap_vs_line'] ?? '—' }}</span>
              </div>
            </div>
            <div class="tmc-grade-side">
              <div class="tmc-grade-line">{{ $row['current_line'] ?? $row['line'] ?? '—' }}</div>
              <div class="tmc-grade-pct">{{ $row['pct'] ?? '—' }}</div>
            </div>
          </div>
        @empty
          <div class="tmc-empty" data-tmc-empty>
            No premium grades yet for this sport. Import a daily 2Mins TXT in Admin → 2MINS FROM 4D.
          </div>
        @endforelse
      </div>
    </div>

    <p class="tmc-sec-lbl">Architecture Layer</p>
    <div class="tmc-wheel">
      <div class="tmc-wheel-icon">⚙️</div>
      <div class="tmc-wheel-text">
        <h3>Customer layer vs deep search</h3>
        <p>
          This page grades the <strong>premium</strong> 4D board for display — clean A/B/C signals that attract and convert.
          The dizzying quantum layer (full criteria strings, multi-TC hunting) stays in admin for SportsData grading &amp; discovery.
          Full-file Line Sequence lives on <a href="{{ url('/2mins-matrix') }}">/2mins-matrix</a>.
        </p>
      </div>
    </div>

    <div class="tmc-footer">
      <p>Inside Scores · 2 Mins Complex · Connected to 2MINS FROM 4D</p>
      <p class="tmc-brand">SportsData Odds .com</p>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
  window.TwominutesComplexConfig = {
    boardUrl: @json(url('/api/v1/twominutes-complex/board')),
    fileUrl: @json(url('/api/v1/twominutes-complex/file')),
    sport: @json($sport),
    boardType: @json($P['board_type'] ?? 'ats'),
    isMember: @json(!empty($access['is_member'])),
    loginUrl: @json($access['login_url'] ?? url('/login')),
    devtoolsBlock: @json((bool) config('twominutes_complex.devtools_block', true)),
  };
</script>
<script src="{{ asset('js/modules/twominutes-complex/public-board.js') }}?v=12"></script>
@if(config('twominutes_complex.devtools_block', true))
<script src="{{ asset('js/modules/twominutes-complex/copy-guard.js') }}?v=2"></script>
@endif
@endsection
