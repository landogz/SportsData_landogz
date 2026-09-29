{{-- Score Buzz — graphical "Slate Pulse" from the score_buzz_series feed --}}
@php
    $sb    = $scoreBuzz ?? ['pulse' => [], 'games' => []];
    $pulse = $sb['pulse'] ?? [];
    $games = $sb['games'] ?? [];

    $coverPct = (int) ($pulse['coverPct'] ?? 0);
    $overPct  = (int) ($pulse['overPct'] ?? 0);
    $favW     = (int) ($pulse['favW'] ?? 0);
    $favL     = (int) ($pulse['favL'] ?? 0);
    $over     = (int) ($pulse['over'] ?? 0);
    $under    = (int) ($pulse['under'] ?? 0);
    $gCount   = (int) ($pulse['games'] ?? 0);

    // Donut geometry
    $r = 56; $circ = 2 * M_PI * $r; $arc = $circ * $coverPct / 100;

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
  body.homepage-v2 .hv2-buzz-lead{margin:.75rem auto 0;max-width:36rem;color:var(--sbz-muted);font-size:.95rem;line-height:1.5;}

  /* Pulse panel */
  .sbz-pulse{display:grid;grid-template-columns:auto 1fr;gap:clamp(1rem,3vw,2.5rem);align-items:center;
    background:#fff;border:1px solid rgba(14,21,40,.08);border-radius:20px;
    box-shadow:0 16px 40px rgba(14,21,40,.08);padding:clamp(1.25rem,3vw,2rem);}
  .sbz-ring{position:relative;width:150px;height:150px;flex:0 0 auto;margin:0 auto;}
  .sbz-ring svg{width:100%;height:100%;transform:rotate(-90deg);}
  .sbz-ring-c{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;}
  .sbz-ring-pct{font-size:2.5rem;font-weight:800;line-height:1;color:var(--sbz-ink);letter-spacing:-.02em;font-variant-numeric:tabular-nums;}
  .sbz-ring-lab{font-size:.68rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:var(--sbz-accent);margin-top:.35rem;}
  .sbz-ring-sub{font-size:.72rem;color:var(--sbz-muted);margin-top:.1rem;}

  .sbz-tiles{display:grid;grid-template-columns:repeat(3,1fr);gap:.9rem;}
  .sbz-tile{background:#f6f7fb;border-radius:14px;padding:.85rem .9rem;}
  .sbz-tile.dark{background:var(--sbz-ink);color:#fff;}
  .sbz-tile-k{font-size:.65rem;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:var(--sbz-muted);}
  .sbz-tile.dark .sbz-tile-k{color:rgba(255,255,255,.65);}
  .sbz-tile-v{font-size:1.65rem;font-weight:800;line-height:1.05;color:var(--sbz-ink);margin-top:.2rem;font-variant-numeric:tabular-nums;}
  .sbz-tile.dark .sbz-tile-v{color:#fff;}
  .sbz-bar{height:7px;border-radius:999px;background:rgba(14,21,40,.1);overflow:hidden;margin-top:.55rem;}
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
    .sbz-tiles .sbz-tile.dark{grid-column:1/-1;}
    .sbz-ticker{grid-template-columns:1fr;}
  }
</style>

  <div class="global-shape style-2" aria-hidden="true">
    <img src="{{ asset('peredion/assets/img/shapes/shape-1.png') }}" alt="">
  </div>
  <div class="container">
    <div class="section-title hv2-buzz-head">
      <h3 class="sub-title">Score Buzz</h3>
      <h2 class="title" id="hv2-buzz-title">The Slate Pulse</h2>
      <p class="hv2-buzz-lead">How the board is running — favorites against the spread and the over/under lean, live from the Score Buzz feed.</p>
    </div>

    @if($gCount === 0)
      <p class="hv2-buzz-lead" style="text-align:center">No finals on the board yet — check back after the next slate.</p>
    @else
      <div class="sbz-pulse">
        <div class="sbz-ring" role="img" aria-label="Favorites covered {{ $coverPct }} percent">
          <svg viewBox="0 0 140 140" aria-hidden="true">
            <defs>
              <linearGradient id="sbzGrad" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0" stop-color="#ff7a3d"/><stop offset="1" stop-color="#e83a2c"/>
              </linearGradient>
            </defs>
            <circle cx="70" cy="70" r="{{ $r }}" fill="none" stroke="#eef0f5" stroke-width="15"/>
            <circle cx="70" cy="70" r="{{ $r }}" fill="none" stroke="url(#sbzGrad)" stroke-width="15"
                    stroke-linecap="round" stroke-dasharray="{{ round($arc,1) }} {{ round($circ,1) }}"/>
          </svg>
          <div class="sbz-ring-c">
            <span class="sbz-ring-pct">{{ $coverPct }}%</span>
            <span class="sbz-ring-lab">Favorites</span>
            <span class="sbz-ring-sub">covered ATS</span>
          </div>
        </div>

        <div class="sbz-tiles">
          <div class="sbz-tile">
            <span class="sbz-tile-k">Games graded</span>
            <span class="sbz-tile-v">{{ $gCount }}</span>
          </div>
          <div class="sbz-tile">
            <span class="sbz-tile-k">Favorites ATS</span>
            <span class="sbz-tile-v">{{ $favW }}<span style="color:rgba(14,21,40,.3);font-weight:700">-</span>{{ $favL }}</span>
          </div>
          <div class="sbz-tile">
            <span class="sbz-tile-k">Over / Under</span>
            <span class="sbz-tile-v">{{ $over }}<span style="color:rgba(14,21,40,.3);font-weight:700">-</span>{{ $under }}</span>
          </div>
          <div class="sbz-tile dark" style="grid-column:1/-1">
            <span class="sbz-tile-k">Over the total</span>
            <span class="sbz-tile-v">{{ $overPct }}%</span>
            <div class="sbz-bar green"><span style="width:{{ $overPct }}%"></span></div>
          </div>
        </div>
      </div>

      <div class="sbz-ticker">
        @foreach($games as $g)
          @php
            $teamCoverArrow = $g['atsCover'];
            $foeWin = !$g['teamWin'] && $g['teamScore'] !== $g['foeScore'];
            $foeCoverArrow = !$g['atsCover'] && $g['ats'] !== '' && $g['ats'] !== 'Z';
          @endphp
          <div class="sbz-chip">
            <div class="sbz-chip-top">
              <span class="sbz-final">Final</span>
              <span class="sbz-chip-conf">{{ $g['teamConf'] }}</span>
              <span class="sbz-chip-date">{{ $g['date'] }}</span>
            </div>
            <div class="sbz-line {{ $g['teamWin'] ? 'win' : '' }}">
              <span class="sbz-tn">
                <img class="sbz-helm" src="{{ asset(ltrim($g['teamLogo'], '/')) }}" alt="{{ $g['team'] }}" width="26" height="26" loading="lazy" onerror="this.src='{{ asset('img/football.png') }}'">
                @if($teamCoverArrow)<span class="sbz-arrow" aria-hidden="true">&#8656;</span>@endif
                <span class="sbz-name">{{ $g['team'] }}</span>
              </span>
              <span class="sbz-pts">{{ $g['teamScore'] }}</span>
            </div>
            <div class="sbz-line {{ $foeWin ? 'win' : '' }}">
              <span class="sbz-tn">
                <img class="sbz-helm" src="{{ asset(ltrim($g['foeLogo'], '/')) }}" alt="{{ $g['foe'] }}" width="26" height="26" loading="lazy" onerror="this.src='{{ asset('img/football.png') }}'">
                @if($foeCoverArrow)<span class="sbz-arrow" aria-hidden="true">&#8656;</span>@endif
                <span class="sbz-name">{{ $g['foe'] }}</span>
              </span>
              <span class="sbz-pts">{{ $g['foeScore'] }}</span>
            </div>
          </div>
        @endforeach
      </div>
    @endif

    <div class="sbz-actions">
      <a class="prd-btn-1" href="{{ url('score-buzz') }}">
        Open Score Buzz <i class="fa-duotone fa-arrow-right"></i>
      </a>
    </div>
  </div>
</section>
