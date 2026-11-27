{{-- Score Buzz — graphical "Slate Pulse" from the score_buzz_series feed --}}
@php
    $sb     = $scoreBuzz ?? ['pulses' => [], 'games' => []];
    $pulses = array_filter($sb['pulses'] ?? [], static fn ($p) => (int) ($p['games'] ?? 0) > 0);
    $games  = $sb['games'] ?? [];

    // Records arrive as "19-21" / "19-20-1". Grey the separators so the
    // numbers stay the thing you read.
    $rec = static fn ($r) => str_replace(
        '-', '<span class="sbz-sep">-</span>', (string) $r
    );
    $signed = static fn ($n) => abs((float) $n) < 0.05
        ? 'even'
        : ((float) $n > 0 ? '+' : '') . number_format((float) $n, 1);

    $fmtLine = static function ($n) {
        if ($n === null || (float) $n === 0.0) { return ''; }
        $s = rtrim(rtrim(number_format((float) $n, 1), '0'), '.');
        return ((float) $n > 0 ? '+' : '') . $s;
    };
@endphp

<section class="hv2-buzz" id="score-buzz" aria-labelledby="hv2-buzz-title">
<style>
  body.homepage-v2 .hv2-buzz{position:relative;overflow:hidden;padding:clamp(2.5rem,5vw,4.5rem) 0;
    background:linear-gradient(180deg,#f4f6fb 0%,#ffffff 45%,#f7f8fc 100%);
    --sbz-ink:#0e1528;--sbz-accent:#e83a2c;--sbz-warm:#ff7a3d;--sbz-win:#1f9d63;--sbz-loss:#d64545;--sbz-muted:rgba(14,21,40,.55);}
  body.homepage-v2 .hv2-buzz .global-shape{pointer-events:none;opacity:.35;z-index:0;}
  body.homepage-v2 .hv2-buzz .container{position:relative;z-index:1;}
  body.homepage-v2 .hv2-buzz-head{text-align:center;margin-bottom:2rem;}
  body.homepage-v2 .hv2-buzz-head .sub-title{color:var(--sbz-accent)!important;}
  /* "The <sports> Pulse" — the sport balls stand in for the word "Slate". */
  body.homepage-v2 .hv2-buzz-head .title{display:inline-flex;align-items:center;justify-content:center;
    flex-wrap:wrap;gap:.12em;line-height:1.1;}
  body.homepage-v2 .sbz-balls{display:inline-flex;align-items:center;gap:.02em;margin:0 .22em;
    line-height:1;vertical-align:middle;}
  body.homepage-v2 .sbz-balls span{width:1.05em;height:1.05em;line-height:1;display:inline-block;
    filter:drop-shadow(0 4px 6px rgba(14,21,40,.22));}
  body.homepage-v2 .sbz-balls svg{display:block;width:100%;height:100%;}
  body.homepage-v2 .sbz-balls span:nth-child(1){transform:rotate(-14deg) translateY(.03em);}
  body.homepage-v2 .sbz-balls span:nth-child(2){transform:translateY(-.08em) scale(1.12);z-index:1;}
  body.homepage-v2 .sbz-balls span:nth-child(3){transform:rotate(12deg) translateY(.03em);}
  @media (prefers-reduced-motion:no-preference){
    body.homepage-v2 .sbz-balls span{transition:transform .25s ease;}
    body.homepage-v2 .hv2-buzz-head:hover .sbz-balls span:nth-child(1){transform:rotate(-20deg) translateY(0);}
    body.homepage-v2 .hv2-buzz-head:hover .sbz-balls span:nth-child(2){transform:translateY(-.14em) scale(1.16);}
    body.homepage-v2 .hv2-buzz-head:hover .sbz-balls span:nth-child(3){transform:rotate(18deg) translateY(0);}
  }
  body.homepage-v2 .hv2-buzz-lead{margin:.75rem auto 0;max-width:36rem;color:var(--sbz-muted);font-size:.95rem;line-height:1.5;}

  /* Pulse panel */
  .sbz-pulse{display:grid;grid-template-columns:auto 1fr;gap:clamp(1rem,3vw,2.5rem);align-items:center;
    background:#fff;border:1px solid rgba(14,21,40,.08);border-radius:20px;
    box-shadow:0 16px 40px rgba(14,21,40,.08);padding:clamp(1.25rem,3vw,2rem);}
  /* Two arcs, not one: the outer is this slate, the inner the season behind
     it. A single arc repeated the Favorites ATS tile exactly; the pair is
     the one picture that answers whether this week is normal. */
  .sbz-ringwrap{display:flex;flex-direction:column;align-items:center;}
  .sbz-ring{position:relative;width:158px;height:158px;flex:0 0 auto;margin:0 auto;}
  .sbz-ring svg{width:100%;height:100%;transform:rotate(-90deg);}
  .sbz-ring-c{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;}
  .sbz-ring-pct{font-size:2.05rem;font-weight:800;line-height:1;color:var(--sbz-ink);letter-spacing:-.02em;font-variant-numeric:tabular-nums;}
  .sbz-ring-lab{font-size:.68rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:var(--sbz-accent);margin-top:.35rem;}
  .sbz-ring-sub{font-size:.68rem;color:var(--sbz-muted);margin-top:.1rem;}
  .sbz-ring-legend{width:100%;max-width:196px;margin-top:.8rem;display:flex;flex-direction:column;gap:.3rem;}
  .sbz-ring-leg{display:flex;align-items:center;gap:.45rem;font-size:.6rem;line-height:1.2;
    font-weight:800;letter-spacing:.05em;text-transform:uppercase;color:var(--sbz-muted);}
  .sbz-ring-leg i{width:9px;height:9px;border-radius:50%;flex:0 0 9px;}
  .sbz-ring-leg i.now{background:var(--sbz-accent);}
  .sbz-ring-leg i.season{background:#95a2bb;}
  .sbz-ring-leg b{margin-left:auto;font-size:.76rem;letter-spacing:-.01em;text-transform:none;
    color:var(--sbz-ink);font-variant-numeric:tabular-nums;}
  .sbz-ring-leg .pc{font-size:.66rem;color:#8d95a6;letter-spacing:0;text-transform:none;margin-left:.35rem;}

  .sbz-tiles{display:grid;grid-template-columns:repeat(3,1fr);gap:.9rem;}
  /* Two tones per tile: this slate on the lighter upper half, the season on
     a tinted band beneath it. The band is the whole point of the pairing -
     a hairline rule left both figures looking like one list. overflow:hidden
     so the band's corners follow the tile's. */
  .sbz-tile{background:#fbfcfe;border:1px solid #e8ecf3;border-radius:14px;
    padding:.85rem .9rem;overflow:hidden;
    display:grid;grid-template-columns:minmax(0,1fr) auto;align-items:baseline;column-gap:.6rem;}
  .sbz-tile.dark{background:var(--sbz-ink);color:#fff;}
  /* The dark tile spans all three columns, so right-aligning its value
     would strand the percentage at the far edge of the block. Keep the
     label and value together, centred. */
  .sbz-tile.dark{grid-template-columns:auto auto;justify-content:center;}
  .sbz-tile-k{grid-column:1;font-size:.65rem;font-weight:800;letter-spacing:.06em;
    text-transform:uppercase;color:var(--sbz-muted);line-height:1.2;}
  .sbz-tile.dark .sbz-tile-k{color:rgba(255,255,255,.65);}
  .sbz-tile-v{grid-column:2;justify-self:end;text-align:right;white-space:nowrap;
    font-size:1.45rem;font-weight:800;line-height:1.05;color:var(--sbz-ink);
    font-variant-numeric:tabular-nums;}
  .sbz-tile-s{grid-column:1/-1;display:block;font-size:.66rem;line-height:1.25;
    color:var(--sbz-muted);margin-top:.25rem;}
  .sbz-tile.dark .sbz-tile-s{color:rgba(255,255,255,.6);}
  /* The season, under this slate's number. Ruled off and quieter, so the tile
     still reads as one figure with a reference beside it rather than two
     figures competing. */
  .sbz-tile-ytd{grid-column:1/-1;display:flex;align-items:baseline;gap:.4rem;flex-wrap:wrap;
    background:#eef1f7;border-top:1px solid #e3e8f1;
    margin:.7rem -.9rem -.85rem;padding:.45rem .9rem;
    font-size:.64rem;line-height:1.2;color:#7f889a;}
  /* A record is one word. Left to wrap, the two-up phone layout broke
     "32-39-7" across lines as if it were three numbers. */
  .sbz-tile-ytd b{font-weight:800;color:#4a5365;font-size:.72rem;letter-spacing:-.01em;
    white-space:nowrap;}
  .sbz-tile-ytd span:last-child{min-width:0;}
  .sbz-tile-ytd .sbz-ytd-k{font-weight:800;letter-spacing:.06em;text-transform:uppercase;
    color:#aab1be;font-size:.58rem;}
  .sbz-tile.dark .sbz-tile-ytd{background:rgba(255,255,255,.07);
    border-top-color:rgba(255,255,255,.14);color:rgba(255,255,255,.62);justify-content:center;}
  .sbz-tile.dark .sbz-tile-ytd b{color:#fff;}
  .sbz-tile.dark .sbz-tile-ytd .sbz-ytd-k{color:rgba(255,255,255,.45);}
  .sbz-sep{color:rgba(14,21,40,.3);font-weight:700;}
  .sbz-switch{display:flex;justify-content:center;gap:.3rem;margin:0 0 1.25rem;}
  .sbz-switch .sbz-swbtn{appearance:none;border:0;cursor:pointer;background:#eef0f5;color:var(--sbz-muted);
    font:inherit;font-size:.7rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase;
    padding:.45rem 1.15rem;border-radius:999px;transition:background .15s,color .15s;}
  .sbz-switch .sbz-swbtn:hover{color:var(--sbz-ink);background:#e6e9f0;}
  /* The active tab takes the block's own accent — the same warm-to-red the
     donut and the HIGHEST card use, and the orange the SCORE BUZZ heading
     is set in. Flat ink read as a third colour against the navy score cards
     above and the orange everywhere below. */
  .sbz-switch .sbz-swbtn.on{
    background:linear-gradient(135deg,var(--sbz-warm),var(--sbz-accent));
    color:#fff;box-shadow:0 2px 8px rgba(232,58,44,.28);
  }
  .sbz-switch .sbz-swbtn.on:hover{background:linear-gradient(135deg,var(--sbz-warm),var(--sbz-accent));color:#fff;}
  .sbz-pulse[hidden]{display:none;}
  .sbz-extremes{display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin:.25rem 0 0;}
  .sbz-ext{display:flex;align-items:center;gap:.85rem;padding:1.05rem 1.15rem;border-radius:16px;
    border:2px solid transparent;min-width:0;}
  .sbz-ext--hot{background:linear-gradient(135deg,#fff1e8,#ffe3d2);border-color:#ffc4a8;}
  .sbz-ext--cold{background:linear-gradient(135deg,#eaf3fb,#dceaf6);border-color:#b8d6ee;}
  .sbz-ext-ico{flex:0 0 auto;width:38px;height:38px;display:grid;place-items:center;
    background:#fff;border-radius:11px;box-shadow:0 2px 5px rgba(14,21,40,.14);}
  .sbz-ext-ico svg{width:24px;height:24px;display:block;}
  /* .sbz-pulse centres its text on narrow screens; these read as a label
     and a scoreline, so they stay left-aligned at every width. */
  .sbz-ext-body{min-width:0;flex:1 1 auto;text-align:left;}
  .sbz-ext-k{display:block;font-size:.68rem;font-weight:900;letter-spacing:.12em;text-transform:uppercase;}
  .sbz-ext--hot .sbz-ext-k{color:#c2410c;}
  .sbz-ext--cold .sbz-ext-k{color:#1e5f96;}
  .sbz-ext-game{display:block;font-size:1rem;font-weight:800;color:var(--sbz-ink);
    line-height:1.22;margin-top:.15rem;overflow-wrap:break-word;}
  .sbz-ext-v{flex:0 0 auto;font-size:2.9rem;font-weight:900;line-height:.95;letter-spacing:-.04em;
    font-variant-numeric:tabular-nums;}
  .sbz-ext--hot .sbz-ext-v{color:#e8590c;}
  .sbz-ext--cold .sbz-ext-v{color:#1e5f96;}
  .sbz-tile.dark .sbz-sep{color:rgba(255,255,255,.35);}
  .sbz-tile.dark .sbz-tile-v{color:#fff;}
  .sbz-bar{grid-column:1/-1;height:7px;border-radius:999px;background:rgba(14,21,40,.1);overflow:hidden;margin-top:.55rem;}
  .sbz-bar>span{display:block;height:100%;border-radius:999px;background:linear-gradient(90deg,var(--sbz-warm),var(--sbz-accent));}
  .sbz-bar.green>span{background:linear-gradient(90deg,#48c98a,var(--sbz-win));}

  /* Ticker */
  .sbz-ticker{display:grid;grid-template-columns:repeat(3,1fr);gap:.75rem;margin-top:1.25rem;}
  .sbz-chip{background:#fff;border:1px solid rgba(14,21,40,.08);border-radius:12px;padding:.6rem .75rem;
    box-shadow:0 6px 16px rgba(14,21,40,.05);}
  .sbz-chip-top{display:flex;align-items:center;gap:.4rem;margin-bottom:.4rem;}
  .sbz-final{font-size:.58rem;font-weight:900;letter-spacing:.04em;text-transform:uppercase;color:#fff;
    background:var(--sbz-ink);border-radius:5px;padding:.14rem .45rem;line-height:1.3;}
  .sbz-chip-conf{font-size:.58rem;font-weight:800;letter-spacing:.04em;text-transform:uppercase;color:var(--sbz-accent);
    background:rgba(232,58,44,.1);border-radius:5px;padding:.12rem .4rem;}
  .sbz-helm{width:26px;height:26px;object-fit:contain;flex:0 0 auto;filter:drop-shadow(0 1px 2px rgba(0,0,0,.14));}
  .sbz-chip-date{margin-left:auto;font-size:.68rem;font-weight:700;color:var(--sbz-muted);font-variant-numeric:tabular-nums;}
  .sbz-line{display:flex;align-items:center;justify-content:space-between;gap:.5rem;padding:.12rem 0;}
  .sbz-tn{display:flex;align-items:center;gap:.3rem;min-width:0;}
  .sbz-arrow{color:var(--sbz-accent);font-weight:900;font-size:.9rem;line-height:1;}
  .sbz-name{font-size:.92rem;font-weight:800;color:var(--sbz-muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
  .sbz-line.win .sbz-name{color:var(--sbz-ink);}
  .sbz-pts{font-size:1.05rem;font-weight:800;color:var(--sbz-muted);font-variant-numeric:tabular-nums;}
  .sbz-line.win .sbz-pts{color:var(--sbz-ink);}

  .sbz-actions{display:flex;justify-content:center;margin-top:2rem;}
  .sbz-actions .prd-btn-1{min-height:48px;}

  @media (max-width:991.98px){
    .sbz-pulse{grid-template-columns:1fr;text-align:center;}
    .sbz-tiles{max-width:460px;margin:0 auto;}
    .sbz-ticker{grid-template-columns:repeat(2,1fr);}
  }
  @media (max-width:575.98px){
    .sbz-tiles{grid-template-columns:1fr 1fr;}
    .sbz-extremes{grid-template-columns:1fr;}
    .sbz-tiles .sbz-tile.dark{grid-column:1/-1;}
    .sbz-ticker{grid-template-columns:1fr;}
  }

  /* Today's Games — one featured game per sport (Today-tab order).
     We borrow the .hv2-live-bar class for the score-card styling, but drop its
     dark band + ember-smoke fade + negative margin so the cards sit cleanly on
     the light Score Buzz section like the other rows. */
  body.homepage-v2 .sbz-today.hv2-live-bar{margin-top:0;padding:0;min-height:0;background:transparent;border-bottom:0;
    /* White scoreboard cards (Marc): flip the live-bar's dark tokens to light. */
    --hv2-card:#ffffff;--hv2-band:#ffffff;--hv2-text:#0e1528;--hv2-muted:#5a6675;--hv2-border:rgba(14,21,40,.10);}
  body.homepage-v2 .sbz-today.hv2-live-bar::before,
  body.homepage-v2 .sbz-today.hv2-live-bar::after{content:none;display:none;}
  body.homepage-v2 .sbz-today.hv2-live-bar .hv2-sc{box-shadow:0 8px 22px rgba(14,21,40,.08);}
  .sbz-today{margin-bottom:clamp(1.75rem,4vw,2.75rem);}
  .sbz-today-grid{display:grid;grid-template-columns:repeat(var(--sbz-today-n),minmax(0,1fr));gap:14px;
    max-width:1040px;margin:0 auto;align-items:start;}
  .sbz-today-cell{position:relative;}
  @media (max-width:720px){ .sbz-today-grid{grid-template-columns:1fr;max-width:420px;} }
</style>

  <div class="global-shape style-2" aria-hidden="true">
    <img src="{{ asset('peredion/assets/img/shapes/shape-1.png') }}" alt="">
  </div>
  <div class="container">
    <div class="section-title hv2-buzz-head">
      <h3 class="sub-title">Score Buzz</h3>
      <h2 class="title" id="hv2-buzz-title">The <span class="sbz-balls" role="img" aria-label="sports">
        <span aria-hidden="true"><svg viewBox="0 0 44 30"><ellipse cx="22" cy="15" rx="20" ry="12.5" fill="#7c4327"/><ellipse cx="22" cy="15" rx="20" ry="12.5" fill="none" stroke="#5c3017" stroke-width="2"/><path d="M8 15H36" stroke="#f5ecdb" stroke-width="2.4" stroke-linecap="round"/><g stroke="#f5ecdb" stroke-width="2" stroke-linecap="round"><path d="M15 11.5v7"/><path d="M19 10.5v9"/><path d="M23 10.5v9"/><path d="M27 11.5v7"/></g><path d="M6.5 10.5Q4.5 15 6.5 19.5" stroke="#f5ecdb" stroke-width="2" fill="none" stroke-linecap="round"/><path d="M37.5 10.5Q39.5 15 37.5 19.5" stroke="#f5ecdb" stroke-width="2" fill="none" stroke-linecap="round"/></svg></span>
        <span aria-hidden="true"><svg viewBox="0 0 34 34"><circle cx="17" cy="17" r="16" fill="#e3772b"/><g stroke="#1c1c1c" stroke-width="1.6" fill="none"><circle cx="17" cy="17" r="16"/><path d="M1 17h32"/><path d="M17 1v32"/><path d="M5 5Q17 17 5 29"/><path d="M29 5Q17 17 29 29"/></g></svg></span>
        <span aria-hidden="true"><svg viewBox="0 0 34 34"><circle cx="17" cy="17" r="16" fill="#fbfaf4" stroke="#d9d4c5" stroke-width="1.2"/><path d="M8 4.5Q14 17 8 29.5" stroke="#d93a3a" stroke-width="1.8" fill="none"/><path d="M26 4.5Q20 17 26 29.5" stroke="#d93a3a" stroke-width="1.8" fill="none"/><g stroke="#d93a3a" stroke-width="1.1" stroke-linecap="round"><path d="M9.5 8l2 .6M9 12l2.2.4M9 16l2.2 0M9 20l2.2-.4M9.5 24l2-.6"/><path d="M24.5 8l-2 .6M25 12l-2.2.4M25 16l-2.2 0M25 20l-2.2-.4M24.5 24l-2-.6"/></g></svg></span>
      </span> Pulse</h2>
      <p class="hv2-buzz-lead">How the board is running — favorites against the spread and the over/under lean, live from the Score Buzz feed.</p>
    </div>

    @php
      // Marc's "scorebuzz row": the first game from each sport's Today tab —
      // one per sport, in Today-tab order, only the sports that have games.
      $sbToday = [];
      if (! empty($scoreboardCfb ?? [])) { $sbToday[] = ['sport' => 'CFB', 'url' => url('cfbplayoffs2026'), 'tile' => $scoreboardCfb[0]]; }
      if (! empty($scoreboardNfl ?? [])) { $sbToday[] = ['sport' => 'NFL', 'url' => url('nfltouchdown2026'), 'tile' => $scoreboardNfl[0]]; }
      $sbToday = array_slice($sbToday, 0, 4);   // up to 4 across
    @endphp
    @if (count($sbToday))
      <div class="sbz-today hv2-live-bar" aria-label="Today's games, one per sport">
        <div class="sbz-today-grid" style="--sbz-today-n: {{ count($sbToday) }};">
          @foreach ($sbToday as $i => $g)
            <div class="sbz-today-cell">
              @include('pages.homepage-v2._score_card', ['tile' => $g['tile'], 'index' => $i])
            </div>
          @endforeach
        </div>
      </div>
    @endif

    @if(empty($pulses))
      <p class="hv2-buzz-lead" style="text-align:center">No finals on the board yet — check back after the next slate.</p>
    @else
      @if(count($pulses) > 1)
        <div class="sbz-switch" role="tablist" aria-label="Sport">
          @foreach($pulses as $sport => $p)
            <button type="button" class="sbz-swbtn{{ $loop->first ? ' on' : '' }}" role="tab"
                    aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                    data-sbz-sport="{{ $sport }}">{{ $sport }}</button>
          @endforeach
        </div>
      @endif

      @foreach($pulses as $sport => $pulse)
      @php
        $mAts   = $pulse['ats']      ?? ['record' => '0-0', 'pct' => 0];
        $mSu    = $pulse['su']       ?? ['record' => '0-0', 'pct' => 0, 'upsets' => 0];
        $mOu    = $pulse['ou']       ?? ['record' => '0-0', 'pct' => 0];
        $mScore = $pulse['scoring']  ?? ['avgPoints' => 0, 'avgTotal' => 0, 'edge' => 0];
        $mSprd  = $pulse['spread']   ?? ['avgMargin' => 0, 'avgLine' => 0, 'edge' => 0];
        $mHome  = $pulse['home']     ?? ['record' => '0-0', 'pct' => 0, 'known' => 0];
        // 'within' is the one-score ceiling for this sport - 8 for football,
        // 3 for an NBA possession - so the tile's wording follows the sport
        // rather than being written into the template as "8".
        $mOne   = $pulse['oneScore'] ?? ['n' => 0, 'of' => 0, 'pct' => 0, 'within' => 8];
        $oneMax = (int) ($mOne['within'] ?? 8);
        $mHigh  = $pulse['high']   ?? null;
        $mLow   = $pulse['low']    ?? null;
        $mStrk  = $pulse['streak'] ?? null;

        // The season beside the slate. Every tile carries the same figure for
        // the year so "38% covered" can be read against what is normal; a
        // pulse cached before this shipped has no 'ytd' and simply omits it.
        $y = $pulse['ytd'] ?? null;
        $ytd = function ($value, $sub = null) {
            if (($value === null || $value === '') && ($sub === null || $sub === '')) { return ''; }

            // A band with no figure, only a note: the longest streak is
            // already a season-long number, so it has nothing to compare
            // against - but the tile still needs the second tone or it is
            // the one square in the grid missing its footer.
            return new \Illuminate\Support\HtmlString(
                '<span class="sbz-tile-ytd"><span class="sbz-ytd-k">YTD</span>'
                . ($value !== null && $value !== '' ? '<b>' . e($value) . '</b>' : '')
                . ($sub !== null && $sub !== '' ? '<span>' . e($sub) . '</span>' : '')
                . '</span>'
            );
        };

        $coverPct = (int) ($mAts['pct'] ?? 0);
        $overPct  = (int) ($mOu['pct'] ?? 0);
        $gCount   = (int) ($pulse['games'] ?? 0);
        // Outer arc = this slate, inner = the season. Each gets its own
        // circumference because the radii differ.
        $seasonPct = $y ? (int) ($y['ats']['pct'] ?? 0) : null;
        $rOut = 60; $circOut = 2 * M_PI * $rOut; $arcOut = $circOut * $coverPct / 100;
        $rIn  = 46; $circIn  = 2 * M_PI * $rIn;  $arcIn  = $circIn * ($seasonPct ?? 0) / 100;
      @endphp
      <div class="sbz-pulse" data-sbz-panel="{{ $sport }}" @if(! $loop->first) hidden @endif>
        <div class="sbz-ringwrap">
        <div class="sbz-ring" role="img"
             aria-label="Favorites covered {{ $coverPct }} percent on this slate@if($seasonPct !== null), {{ $seasonPct }} percent on the season@endif">
          <svg viewBox="0 0 140 140" aria-hidden="true">
            <defs>
              <linearGradient id="sbzGrad-{{ $sport }}" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0" stop-color="#ff7a3d"/><stop offset="1" stop-color="#e83a2c"/>
              </linearGradient>
            </defs>
            {{-- outer: this slate --}}
            <circle cx="70" cy="70" r="{{ $rOut }}" fill="none" stroke="#eef0f5" stroke-width="11"/>
            <circle cx="70" cy="70" r="{{ $rOut }}" fill="none" stroke="url(#sbzGrad-{{ $sport }})" stroke-width="11"
                    stroke-linecap="round" stroke-dasharray="{{ round($arcOut,1) }} {{ round($circOut,1) }}"/>
            @if ($seasonPct !== null)
              {{-- inner: the season, quieter, so the gap between the two rings
                   is the reading rather than either number on its own --}}
              <circle cx="70" cy="70" r="{{ $rIn }}" fill="none" stroke="#eceff5" stroke-width="8"/>
              <circle cx="70" cy="70" r="{{ $rIn }}" fill="none" stroke="#95a2bb" stroke-width="8"
                      stroke-linecap="round" stroke-dasharray="{{ round($arcIn,1) }} {{ round($circIn,1) }}"/>
            @endif
          </svg>
          <div class="sbz-ring-c">
            <span class="sbz-ring-pct">{{ $coverPct }}%</span>
            <span class="sbz-ring-lab">Favorites</span>
            <span class="sbz-ring-sub">covered ATS</span>
          </div>
        </div>
        @if ($seasonPct !== null)
          <div class="sbz-ring-legend">
            <span class="sbz-ring-leg"><i class="now"></i>This slate<b>{{ $mAts['record'] }}</b><span class="pc">{{ $coverPct }}%</span></span>
            <span class="sbz-ring-leg"><i class="season"></i>Season<b>{{ $y['ats']['record'] }}</b><span class="pc">{{ $seasonPct }}%</span></span>
          </div>
        @endif
        </div>

        <div class="sbz-tiles">
          <div class="sbz-tile">
            <span class="sbz-tile-k">Games graded</span>
            <span class="sbz-tile-v">{{ $gCount }}</span>
            <span class="sbz-tile-s">most recent finals</span>
            @if($y){!! $ytd($y['games'], 'games this season') !!}@endif
          </div>
          <div class="sbz-tile">
            <span class="sbz-tile-k">Favorites ATS</span>
            <span class="sbz-tile-v">{!! $rec($mAts['record']) !!}</span>
            <span class="sbz-tile-s">{{ $mAts['pct'] }}% covered</span>
            @if($y){!! $ytd($y['ats']['record'], $y['ats']['pct'].'% covered') !!}@endif
          </div>
          <div class="sbz-tile">
            <span class="sbz-tile-k">Favorites SU</span>
            <span class="sbz-tile-v">{!! $rec($mSu['record']) !!}</span>
            <span class="sbz-tile-s">{{ $mSu['upsets'] }} dog{{ $mSu['upsets'] == 1 ? '' : 's' }} won outright</span>
            @if($y){!! $ytd($y['su']['record'], $y['su']['upsets'].' dogs outright') !!}@endif
          </div>
          <div class="sbz-tile">
            <span class="sbz-tile-k">Home teams ATS</span>
            <span class="sbz-tile-v">{!! $rec($mHome['record']) !!}</span>
            <span class="sbz-tile-s">{{ $mHome['pct'] }}% covered at home</span>
            @if($y){!! $ytd($y['home']['record'], $y['home']['pct'].'% at home') !!}@endif
          </div>
          <div class="sbz-tile">
            <span class="sbz-tile-k">Over / Under</span>
            <span class="sbz-tile-v">{!! $rec($mOu['record']) !!}</span>
            <span class="sbz-tile-s">{{ $mOu['pct'] }}% over</span>
            @if($y){!! $ytd($y['ou']['record'], $y['ou']['pct'].'% over') !!}@endif
          </div>
          <div class="sbz-tile">
            <span class="sbz-tile-k">Points / game</span>
            <span class="sbz-tile-v">{{ number_format((float) $mScore['avgPoints'], 1) }}</span>
            <span class="sbz-tile-s">{{ $signed($mScore['edge']) }} {{ $signed($mScore['edge']) === 'even' ? 'with' : 'vs' }} the {{ number_format((float) $mScore['avgTotal'], 1) }} total</span>
            @if($y){!! $ytd(number_format((float) $y['scoring']['avgPoints'], 1), 'vs the '.number_format((float) $y['scoring']['avgTotal'], 1).' total') !!}@endif
          </div>
          <div class="sbz-tile">
            <span class="sbz-tile-k">Cover margin</span>
            <span class="sbz-tile-v">{{ $signed($mSprd['edge']) }}</span>
            <span class="sbz-tile-s">won by {{ number_format((float) $mSprd['avgMargin'], 1) }}, laid {{ number_format((float) $mSprd['avgLine'], 1) }}</span>
            @if($y){!! $ytd($signed($y['spread']['edge']), 'won by '.number_format((float) $y['spread']['avgMargin'], 1)) !!}@endif
          </div>
          <div class="sbz-tile">
            <span class="sbz-tile-k">One-score games</span>
            <span class="sbz-tile-v">{{ $mOne['n'] }}</span>
            <span class="sbz-tile-s">{{ $mOne['pct'] }}% decided by {{ $oneMax }} or less</span>
            @if($y){!! $ytd($y['oneScore']['n'], $y['oneScore']['pct'].'% by '.$oneMax.' or less') !!}@endif
          </div>
          @if ($mStrk)
          <div class="sbz-tile">
            <span class="sbz-tile-k">Longest win streak</span>
            <span class="sbz-tile-v">{{ $mStrk['n'] }}</span>
            <span class="sbz-tile-s">{{ $mStrk['team'] }}, still alive</span>
            @if($y){!! $ytd(null, 'still the longest this season') !!}@endif
          </div>
          @endif
          <div class="sbz-tile dark" style="grid-column:1/-1">
            <span class="sbz-tile-k">Over the total</span>
            <span class="sbz-tile-v">{{ $overPct }}%</span>
            <div class="sbz-bar green"><span style="width:{{ $overPct }}%"></span></div>
            @if($y){!! $ytd($y['ou']['pct'].'%', 'over the total this season') !!}@endif
          </div>
          @if ($mHigh && $mLow)
          {{-- Pulled out of the stats grid and sized to survive being shrunk
               to a thumbnail: the combined score is the hero, the matchup
               reads underneath. Flame and snowflake are inline SVG rather
               than emoji, which render as flat blobs in some browsers. --}}
          <div class="sbz-extremes" style="grid-column:1/-1">
            <div class="sbz-ext sbz-ext--hot">
              <span class="sbz-ext-ico" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M12 2.5c.6 3.2-1.3 4.6-2.7 6.1-1.5 1.6-2.6 3-2.6 5.4A5.9 5.9 0 0 0 12 20.5a5.9 5.9 0 0 0 5.3-6.5c-.2-2.3-1.5-3.6-2.6-5.2-.5 1-1.2 1.6-2 1.9.7-2.9-.1-5.9-.7-8.2z" fill="#ff7a3d"/><path d="M12 11c.4 1.8-.8 2.4-1.3 3.4-.5 1 .1 2.6 1.3 2.6s1.8-1.4 1.4-2.5c-.3-.9-1.1-1.5-1.4-3.5z" fill="#ffd9a8"/></svg>
              </span>
              <div class="sbz-ext-body">
                <span class="sbz-ext-k">Highest</span>
                <span class="sbz-ext-game">{{ $mHigh['label'] }}</span>
              </div>
              <span class="sbz-ext-v">{{ $mHigh['points'] }}</span>
            </div>

            <div class="sbz-ext sbz-ext--cold">
              <span class="sbz-ext-ico" aria-hidden="true">
                <svg viewBox="0 0 24 24"><g stroke="#3f8fd0" stroke-width="1.7" stroke-linecap="round"><path d="M12 2.6v18.8M4 7.2l16 9.6M20 7.2 4 16.8"/><path d="M9.3 4.8 12 6.6l2.7-1.8M9.3 19.2 12 17.4l2.7 1.8"/><path d="m4.4 10.6.3 3.2 2.8 1.4M19.6 10.6l-.3 3.2-2.8 1.4"/><path d="m4.4 13.4-.3-3.2 2.8-1.4M19.6 13.4l.3-3.2-2.8-1.4"/></g></svg>
              </span>
              <div class="sbz-ext-body">
                <span class="sbz-ext-k">Lowest</span>
                <span class="sbz-ext-game">{{ $mLow['label'] }}</span>
              </div>
              <span class="sbz-ext-v">{{ $mLow['points'] }}</span>
            </div>
          </div>
          @endif
        </div>
      </div>
      @endforeach
    @endif

    @if(count($pulses) > 1)
    <script>
    (function () {
      // Both sports are rendered server-side; the switch only shows one.
      var root = document.getElementById('score-buzz');
      if (!root) { return; }
      root.querySelectorAll('[data-sbz-sport]').forEach(function (btn) {
        btn.addEventListener('click', function () {
          var want = btn.getAttribute('data-sbz-sport');
          root.querySelectorAll('[data-sbz-sport]').forEach(function (b) {
            var on = b === btn;
            b.classList.toggle('on', on);
            b.setAttribute('aria-selected', on ? 'true' : 'false');
          });
          root.querySelectorAll('[data-sbz-panel]').forEach(function (panel) {
            panel.hidden = panel.getAttribute('data-sbz-panel') !== want;
          });
        });
      });
    })();
    </script>
    @endif
    <div class="sbz-actions">
      <a class="prd-btn-1" href="{{ url('score-buzz') }}">
        CFB Score Buzz <i class="fa-duotone fa-arrow-right"></i>
      </a>
      <a class="prd-btn-1" href="{{ url('nfl-score-buzz') }}">
        NFL Score Buzz <i class="fa-duotone fa-arrow-right"></i>
      </a>
      {{-- Tied to the pulse rather than always on, so the button arrives and
           leaves with the NBA season exactly as its tab above does. Football
           is on the board all year and stays unconditional. --}}
      @if(! empty($pulses['NBA']))
        <a class="prd-btn-1" href="{{ url('nba-score-buzz') }}">
          NBA Score Buzz <i class="fa-duotone fa-arrow-right"></i>
        </a>
      @endif
    </div>
  </div>
</section>
