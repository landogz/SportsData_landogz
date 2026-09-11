@extends('layouts.default')

@section('seo_title', '2 Mins Matrix — SportsData Odds')
@section('seo_desc', '2 Mins Matrix — Main Board, Matchup, and Smart Moves from 2MINS FROM 4D.')

@section('content')
@php
  $P = $page ?? [];
  $sport = $P['sport'] ?? 'cfb';
  $header = $P['header'] ?? [];
  $sports = $P['sports'] ?? [];
  $premium = $P['premium'] ?? [];
  $file = $P['file'] ?? ['rows' => [], 'total' => 0, 'locked' => false];
  $access = $P['access'] ?? ['is_member' => false, 'login_url' => url('/login')];
  $smoves = $P['smoves'] ?? ['good' => [], 'bad' => [], 'ugly' => [], 'free_hook' => [], 'locked' => true];
  $accent = $P['accent'] ?? '#7B4A2D';
  $seasonParts = preg_split('/\s*[·•]\s*/', (string) ($header['season_wl'] ?? '0 · 0')) ?: ['0', '0'];
  $seasonW = trim((string) ($seasonParts[0] ?? '0'));
  $seasonL = trim((string) ($seasonParts[1] ?? '0'));
  $activeSportMeta = collect($sports)->firstWhere('key', $sport) ?? [];
  $sportStatus = (string) ($activeSportMeta['rec'] ?? '');
@endphp

@include('pages.twominutes-matrix.partials.styles', ['accent' => $accent])

<div
  class="tmm-page"
  id="tmm-root"
  style="--tmm-accent: {{ $accent }};"
  data-sport="{{ $sport }}"
  data-login-url="{{ $access['login_url'] ?? url('/login') }}"
  data-member="{{ !empty($access['is_member']) ? '1' : '0' }}"
>
  <div class="tmm-wrap">
    <header class="tmm-header">
      <div class="tmm-header-row">
        <div class="tmm-h-left">
          <div class="tmm-h-date" data-tmm-date-label>{{ $P['game_date_label'] ?? '' }}</div>
          <div class="tmm-h-live" data-tmm-status>{{ $header['status'] ?? '● Live' }}</div>
          <div class="tmm-h-tags">
            <span class="tmm-h-tag" data-tmm-sport-tag>{{ strtoupper($sport) }}</span>
            <span class="tmm-h-tag is-muted" data-tmm-date-tag>{{ $P['game_date'] ?? ($P['game_date_label'] ?? '') }}</span>
            <span class="tmm-h-tag is-muted" data-tmm-sport-status>{{ $sportStatus }}</span>
          </div>
        </div>
        <div class="tmm-h-center">
          <img class="tmm-h-logo" src="{{ asset('img/helmets/sportsdata.png') }}" alt="SportsData Odds">
          <div class="tmm-h-brand">Sports<span>Data</span> Odds</div>
          <div class="tmm-h-sub" data-tmm-subtitle>{{ strtoupper($sport) }} · {{ $P['subtitle'] ?? '2 MINS MATRIX' }}</div>
        </div>
        <div class="tmm-h-right">
          <div class="tmm-wl-label">Wins · Loss</div>
          <div class="tmm-wl-sq">
            <span class="w" data-tmm-win>{{ $seasonW }}</span>
            <span class="l" data-tmm-loss>{{ $seasonL }}</span>
          </div>
          <div class="tmm-wl-ytd">Season · 4D</div>
        </div>
      </div>
      <nav class="tmm-flank" aria-label="Page sections">
        <div class="tmm-tabs" role="tablist">
          <button type="button" class="tmm-tab is-active" data-tmm-tab="mainboard" role="tab" aria-selected="true">
            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="3.5" width="7" height="7" rx="1.25"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.25"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.25"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.25"/></svg>
            <span class="tmm-tab-label">Main Board</span>
            <span class="tmm-tab-short">Main</span>
          </button>
          <button type="button" class="tmm-tab" data-tmm-tab="matchup" role="tab" aria-selected="false">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7.5 6.5L4.5 12l3 5.5M16.5 6.5l3 5.5-3 5.5M10 12h4"/></svg>
            <span class="tmm-tab-label">Matchup</span>
            <span class="tmm-tab-short">Match</span>
          </button>
          <button type="button" class="tmm-tab" data-tmm-tab="smoves" role="tab" aria-selected="false">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3.5c1.2 3.6 1.7 5 4.2 7.2-2.6 1-3.8 2.8-4.2 7.3-1.2-3.6-1.7-5-4.2-7.3C10.4 8.5 10.8 7.1 12 3.5z"/><path d="M18.2 5.2c.5 1.4.7 1.9 1.7 2.8-1 .35-1.5 1.05-1.7 2.8-.5-1.4-.7-1.9-1.7-2.8.95-.35 1.45-1.05 1.7-2.8z"/></svg>
            <span class="tmm-tab-label">Smart Moves</span>
            <span class="tmm-tab-short">Moves</span>
          </button>
        </div>
        <div class="tmm-tools">
          <div class="tmm-slate" role="group" aria-label="Sport and date">
            <label class="tmm-slate-cell">
              <span class="tmm-sr-only">Sport</span>
              <select class="tmm-sport-sel" data-tmm-sport aria-label="Sport">
                @foreach($sports as $tab)
                  @continue(($tab['key'] ?? '') === 'all')
                  <option
                    value="{{ $tab['key'] ?? '' }}"
                    data-rec="{{ $tab['rec'] ?? '' }}"
                    @selected(($tab['key'] ?? '') === $sport)
                  >{{ $tab['label'] ?? '' }}</option>
                @endforeach
              </select>
            </label>
            <span class="tmm-slate-rule" aria-hidden="true"></span>
            <label class="tmm-slate-cell tmm-slate-cell--date">
              <span class="tmm-sr-only">Game date</span>
              <select class="tmm-date-sel" data-tmm-game-date aria-label="Game date">
                @foreach(($P['dates'] ?? []) as $d)
                  @php
                    $dateLabel = preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $d)
                      ? \Carbon\Carbon::parse($d)->format('m/d/Y')
                      : (string) $d;
                  @endphp
                  <option value="{{ $d }}" @selected($d === ($P['game_date'] ?? ''))>{{ $dateLabel }}</option>
                @endforeach
              </select>
            </label>
          </div>
          <div class="tmm-prefs" role="group" aria-label="Display preferences">
            <button type="button" class="tmm-pref-btn" data-tmm-theme title="Toggle dark / light" aria-pressed="false">
              <span data-tmm-theme-label>Dark</span>
            </button>
            <button type="button" class="tmm-pref-btn" data-tmm-density title="Toggle compact / comfortable" aria-pressed="false">
              <span data-tmm-density-label>Compact</span>
            </button>
          </div>
        </div>
      </nav>
    </header>

    <div class="tmm-content-rail">
      @php
        $mainBoard = $P['main_board'] ?? ['columns' => ['mid_right' => 'Series MRT', 'far_right' => 'Game'], 'groups' => [], 'team_count' => 0];
      @endphp
      <section class="tmm-panel is-active" data-tmm-panel="mainboard">
        <div class="tmm-sec tmm-sec--board">
          <div class="tmm-board-toolbar">
            <div>
              <h2 class="tmm-sec-title">Main Board</h2>
              <p class="tmm-sec-note" data-tmm-main-meta>
                {{ (int) ($mainBoard['team_count'] ?? 0) }} teams · {{ strtoupper($sport) }}
                @if(!empty($P['game_date_label'])) · {{ $P['game_date_label'] }} @endif
                @if(empty($access['is_member'])) · Free slice @endif
              </p>
            </div>
            <div class="tmm-live-search">
              <label class="tmm-sr-only" for="tmm-main-q">Search Main Board</label>
              <input id="tmm-main-q" type="search" data-tmm-main-q placeholder="Search team, streak, criteria…" autocomplete="off">
              <div class="tmm-chip-row" data-tmm-main-chips></div>
              <div class="tmm-suggest" data-tmm-main-suggest hidden></div>
            </div>
          </div>
          <div class="tmm-pill-row" data-tmm-main-pills role="toolbar" aria-label="Quick filters">
            <button type="button" class="tmm-pill is-active" data-tmm-pill="all">All</button>
            <button type="button" class="tmm-pill" data-tmm-pill="top">Top Picks</button>
            <button type="button" class="tmm-pill" data-tmm-pill="home">Home Favorites</button>
            <button type="button" class="tmm-pill" data-tmm-pill="dogs">Dogs</button>
            <button type="button" class="tmm-pill" data-tmm-pill="high">High Edge (≥3)</button>
            <button type="button" class="tmm-pill" data-tmm-pill="pos">Positive EV</button>
            @php
              $rawType = $P['board_type'] ?? ($mainBoard['board_type'] ?? ($P['side'] ?? 'ats'));
              $boardType = in_array($rawType, ['ou', 'su'], true) ? $rawType : 'ats';
            @endphp
            <div class="tmm-side-seg" role="group" aria-label="Type: ATS, OU, or SU">
              <button type="button" class="tmm-side-btn{{ $boardType === 'ats' ? ' is-active' : '' }}" data-tmm-type="ats" aria-pressed="{{ $boardType === 'ats' ? 'true' : 'false' }}">ATS</button>
              <button type="button" class="tmm-side-btn{{ $boardType === 'ou' ? ' is-active' : '' }}" data-tmm-type="ou" aria-pressed="{{ $boardType === 'ou' ? 'true' : 'false' }}">OU</button>
              <button type="button" class="tmm-side-btn{{ $boardType === 'su' ? ' is-active' : '' }}" data-tmm-type="su" aria-pressed="{{ $boardType === 'su' ? 'true' : 'false' }}">SU</button>
            </div>
            <button type="button" class="tmm-pill" data-tmm-type-clear title="Reset filters and return to ATS">Clear</button>
          </div>
          <div class="tmm-board-shell" data-tmm-board-shell>
            <div class="tmm-board-scroll" data-tmm-main-board>
              <div class="tmm-empty">Loading Main Board…</div>
            </div>
            @if(empty($access['is_member']))
              <div class="tmm-glass-lock" data-tmm-glass-lock>
                <div class="tmm-glass-card">
                  <p>{{ $access['cta'] ?? 'Login to unlock the full Main Board.' }}</p>
                  <a href="{{ $access['login_url'] ?? url('/login') }}">Login for full board</a>
                </div>
              </div>
            @endif
          </div>
        </div>
      </section>

      <section class="tmm-panel" data-tmm-panel="matchup">
        <div class="tmm-sec">
          <h2 class="tmm-sec-title">Matchup · Edge · Rhythm · Collision</h2>
          <p class="tmm-sec-note">Each team owns their stats · edge or equality · rhythm efficacy · collision vs foe</p>
          <div class="tmm-matchup-rail" data-tmm-matchups>
            <div class="tmm-empty">Loading matchups…</div>
          </div>
        </div>
        <div class="tmm-sec tmm-sec--file">
          <div class="tmm-file-head">
            <div>
              <h2 class="tmm-sec-title">File search</h2>
              <p class="tmm-sec-note">Live filter · tap team / TC · sort columns · Overall DB is premium</p>
            </div>
            <div class="tmm-scope-seg" data-tmm-scope-pills role="tablist" aria-label="Search scope">
              <button type="button" class="is-active" data-tmm-scope="day" role="tab" aria-selected="true">This day</button>
              <button type="button" data-tmm-scope="overall" role="tab" aria-selected="false">Overall DB</button>
            </div>
          </div>

          <div class="tmm-file-smart">
            <label class="tmm-sr-only" for="tmm-q">Search file</label>
            <div class="tmm-file-smart-field">
              <svg class="tmm-file-smart-ico" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6.5" fill="none" stroke="currentColor" stroke-width="2"/><path d="M16.5 16.5L21 21" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
              <input id="tmm-q" type="search" data-tmm-file-q placeholder="Search team, streak, criteria…" autocomplete="off">
              <button type="button" class="tmm-file-refresh" data-tmm-file-apply title="Refresh results" aria-label="Refresh results">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4.5 12a7.5 7.5 0 0 1 12.7-5.4M19.5 12a7.5 7.5 0 0 1-12.7 5.4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M17 3.5v4.2h-4.2M7 20.5v-4.2h4.2" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </button>
            </div>
            <div class="tmm-chip-row" data-tmm-file-chips></div>
            <input type="hidden" data-tmm-file-team value="">
            <select id="tmm-tc" class="tmm-sr-only" data-tmm-file-tc tabindex="-1" aria-hidden="true">
              <option value="">All</option>
              <option>Overall</option>
              <option>Site</option>
              <option>Series</option>
              <option>Situational</option>
              <option>Game</option>
            </select>
          </div>

          <div class="tmm-file-deck" aria-label="File filters">
            <div class="tmm-file-deck-row">
              <span class="tmm-file-deck-lab">Type</span>
              <div class="tmm-chip-cluster" data-tmm-file-pills role="toolbar" aria-label="TC filters">
                <button type="button" class="tmm-fchip is-active" data-tmm-file-pill="">All TC</button>
                <button type="button" class="tmm-fchip" data-tmm-file-pill="Overall">Overall</button>
                <button type="button" class="tmm-fchip" data-tmm-file-pill="Site">Site</button>
                <button type="button" class="tmm-fchip" data-tmm-file-pill="Series">Series</button>
                <button type="button" class="tmm-fchip" data-tmm-file-pill="Game">Game</button>
              </div>
            </div>
            <div class="tmm-file-deck-row">
              <span class="tmm-file-deck-lab">Preset</span>
              <div class="tmm-chip-cluster" data-tmm-file-quick-pills role="toolbar" aria-label="Quick filters">
                <button type="button" class="tmm-fchip is-active" data-tmm-file-quick="all">All rows</button>
                <button type="button" class="tmm-fchip" data-tmm-file-quick="hot">Hot streaks</button>
                <button type="button" class="tmm-fchip" data-tmm-file-quick="edge">High PCT (≥55)</button>
                <button type="button" class="tmm-fchip" data-tmm-file-quick="posgap">+ Gap</button>
              </div>
            </div>
            <div class="tmm-file-deck-row" data-tmm-file-teams-row hidden>
              <span class="tmm-file-deck-lab">Teams</span>
              <div class="tmm-chip-cluster" data-tmm-file-teams></div>
            </div>
          </div>

          <div class="tmm-file-status">
            <div class="tmm-file-meta" data-tmm-file-meta>
              Showing {{ count($file['rows'] ?? []) }} of {{ (int) ($file['total'] ?? 0) }} rows
            </div>
            <div class="tmm-file-badges">
              <span class="tmm-file-badge" data-tmm-file-sport>{{ strtoupper($sport) }}</span>
              <span class="tmm-file-badge is-muted" data-tmm-file-date>{{ $P['game_date_label'] ?? ($P['game_date'] ?? '—') }}</span>
              <button type="button" class="tmm-file-refresh tmm-file-refresh--ghost" data-tmm-file-apply title="Refresh results" aria-label="Refresh results">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4.5 12a7.5 7.5 0 0 1 12.7-5.4M19.5 12a7.5 7.5 0 0 1-12.7 5.4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M17 3.5v4.2h-4.2M7 20.5v-4.2h4.2" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </button>
            </div>
          </div>

          <div class="tmm-board-shell{{ !empty($file['locked']) ? ' is-locked' : '' }}" data-tmm-file-shell>
            <div class="tmm-file-wrap{{ !empty($file['locked']) ? ' is-locked' : '' }}" data-tmm-file-wrap>
              <table class="tmm-file-table" data-tmm-file-table>
                <thead>
                  <tr>
                    <th class="tmm-file-col-rot"><button type="button" class="tmm-th-sort" data-tmm-file-sort="rot">Rot</button></th>
                    <th class="tmm-file-col-team"><button type="button" class="tmm-th-sort" data-tmm-file-sort="team">Team</button></th>
                    <th class="tmm-file-col-tc"><button type="button" class="tmm-th-sort" data-tmm-file-sort="tc">TC</button></th>
                    <th class="tmm-file-col-role"><button type="button" class="tmm-th-sort" data-tmm-file-sort="role">Role</button></th>
                    <th class="tmm-r"><button type="button" class="tmm-th-sort" data-tmm-file-sort="streak">Streak</button></th>
                    <th class="tmm-r"><button type="button" class="tmm-th-sort" data-tmm-file-sort="current_line">Line</button></th>
                    <th class="tmm-r"><button type="button" class="tmm-th-sort" data-tmm-file-sort="avg_line">AVG</button></th>
                    <th class="tmm-r"><button type="button" class="tmm-th-sort" data-tmm-file-sort="avg_ld">LD</button></th>
                    <th class="tmm-r"><button type="button" class="tmm-th-sort" data-tmm-file-sort="gap_vs_line">Gap</button></th>
                    <th class="tmm-r"><button type="button" class="tmm-th-sort" data-tmm-file-sort="pct">PCT</button></th>
                  </tr>
                </thead>
                <tbody data-tmm-file-body>
                  @forelse(($file['rows'] ?? []) as $row)
                    <tr class="tmm-file-row">
                      <td class="tmm-file-col-rot"><span class="tmm-file-rot">{{ $row['rot'] ?? '—' }}</span></td>
                      <td class="tmm-file-col-team">{{ $row['team'] ?? '' }}</td>
                      <td class="tmm-file-col-tc">{{ $row['tc'] ?? '' }}</td>
                      <td class="tmm-file-col-role" title="{{ $row['role'] ?? '' }}">{{ $row['role'] ?? '' }}</td>
                      <td class="tmm-r">{{ $row['streak'] ?? '' }}</td>
                      <td class="tmm-r">{{ $row['current_line'] ?? '' }}</td>
                      <td class="tmm-r">{{ $row['avg_line'] ?? '' }}</td>
                      <td class="tmm-r">{{ $row['avg_ld'] ?? '' }}</td>
                      <td class="tmm-r">{{ $row['gap_vs_line'] ?? '' }}</td>
                      <td class="tmm-r">{{ $row['pct'] ?? '' }}</td>
                    </tr>
                  @empty
                    <tr><td colspan="10" class="tmm-empty">No file rows for this slate.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
            @if(empty($access['is_member']))
              <div class="tmm-glass-lock" data-tmm-file-glass{{ empty($file['locked']) ? ' hidden' : '' }}>
                <div class="tmm-glass-card">
                  <p>{{ $access['cta'] ?? 'Login to unlock the full file table.' }}</p>
                  <a href="{{ $access['login_url'] ?? url('/login') }}">Login for full file</a>
                </div>
              </div>
            @endif
          </div>
          <div data-tmm-file-foot></div>
          <div class="tmm-premium-gate" data-tmm-overall-gate hidden>
            <div class="tmm-glass-card tmm-premium-card">
              <p class="tmm-premium-kicker">Overall DB · Premium</p>
              <p>Cross-date file search is member-only (Ed-style). Login to unlock Overall DB.</p>
              <a href="{{ $access['login_url'] ?? url('/login') }}">Login for Overall DB</a>
            </div>
          </div>
        </div>
      </section>

      <section class="tmm-panel" data-tmm-panel="smoves">
        <div class="tmm-sec">
          @php
            $smovesGoodN = count($smoves['good'] ?? []);
            $smovesBadN = count($smoves['bad'] ?? []);
            $smovesUglyN = count($smoves['ugly'] ?? []);
            $smovesMiscN = count($smoves['misc'] ?? []);
            $smovesConflictN = count($smoves['conflict'] ?? []);
          @endphp
          <div class="tmm-smoves-head">
            <h2 class="tmm-sec-title">Smart Moves</h2>
            <p class="tmm-sec-note">Good · Bad · Ugly · Misc · Conflict</p>
            <div class="tmm-smoves-counts" aria-label="Jump to Smart Moves section">
              <button type="button" class="tmm-smoves-count is-good" data-tmm-smoves-jump="good">
                Good <strong data-tmm-smoves-count="good">{{ $smovesGoodN }}</strong>
              </button>
              <button type="button" class="tmm-smoves-count is-bad" data-tmm-smoves-jump="bad">
                Bad <strong data-tmm-smoves-count="bad">{{ $smovesBadN }}</strong>
              </button>
              <button type="button" class="tmm-smoves-count is-ugly" data-tmm-smoves-jump="ugly">
                Ugly <strong data-tmm-smoves-count="ugly">{{ $smovesUglyN }}</strong>
              </button>
              <button type="button" class="tmm-smoves-count is-misc" data-tmm-smoves-jump="misc">
                Misc <strong data-tmm-smoves-count="misc">{{ $smovesMiscN }}</strong>
              </button>
              <button type="button" class="tmm-smoves-count is-conflict" data-tmm-smoves-jump="conflict">
                Conflict <strong data-tmm-smoves-count="conflict">{{ $smovesConflictN }}</strong>
              </button>
            </div>
          </div>

          <div class="tmm-smoves-hook" data-tmm-smoves-hook {{ empty($smoves['locked']) || empty($smoves['free_hook']) ? 'hidden' : '' }}>
            <div class="tmm-smoves-hook-head">
              <span class="tmm-badge is-free">Free Misc hook</span>
              <h3 class="tmm-sec-title">Catch new subs</h3>
            </div>
            <div class="tmm-smoves-hook-grid" data-tmm-free-hook>
              @foreach($smoves['free_hook'] ?? [] as $row)
                <article class="tmm-card is-lean">
                  <div class="tmm-card-team">{{ $row['team'] ?? '' }}</div>
                  <div class="tmm-card-meta">
                    {{ $row['grade_label'] ?? 'Lean' }}
                    @if(!empty($row['tc'])) · {{ $row['tc'] }} @endif
                    @if(!empty($row['streak']) && $row['streak'] !== '—') · {{ $row['streak'] }} @endif
                  </div>
                </article>
              @endforeach
            </div>
            <div class="tmm-lock">
              <p>Login to unlock full Smart Moves (Good / Bad / Ugly / Misc).</p>
              <a href="{{ $access['login_url'] ?? url('/login') }}">Login for Smart Moves</a>
            </div>
          </div>

          <div class="tmm-qual-board" data-tmm-smoves aria-live="polite">
            <div class="tmm-empty">Loading Smart Moves…</div>
          </div>
        </div>
      </section>
    </div>

    <div class="tmm-foot">
      <span>Inside Scores · 2 Mins Matrix · From 2MINS FROM 4D</span>
      <span>
        <a href="{{ asset('sketches/2mins-matrix-mlb-views.html') }}?v=2" target="_blank" rel="noopener">MLB-view sketches</a>
        · <a href="{{ url('/2mins-complex') }}">Legacy Complex</a>
      </span>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  window.TwominutesMatrixConfig = {
    boardUrl: @json(url('/api/v1/twominutes-matrix/board')),
    fileUrl: @json(url('/api/v1/twominutes-matrix/file')),
    sport: @json($sport),
    complexUrl: @json(url('/2mins-complex')),
    loginUrl: @json($access['login_url'] ?? url('/login')),
    csrf: @json(csrf_token()),
    initialBoard: @json($P),
  };
</script>
<script src="{{ asset('js/modules/twominutes-matrix/public-board.js') }}?v=34"></script>
@endsection
