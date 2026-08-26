@extends('auth.layouts')

@section('content')
@php
  $page = $page ?? [];
  $kpis = $page['kpis'] ?? [];
  $alerts = $page['alerts'] ?? [];
  $quickActions = $page['quick_actions'] ?? [];
  $activity = $page['activity'] ?? [];
  $membership = $page['membership'] ?? ['counts' => ['active' => 0, 'expired' => 0, 'none' => 0], 'bars' => ['active' => 0, 'expired' => 0, 'none' => 0]];
  $modules = $page['modules'] ?? [];
  $clock = $page['clock'] ?? now()->format('D, M j · g:i A');
  $memCounts = $membership['counts'] ?? ['active' => 0, 'expired' => 0, 'none' => 0];
  $memBars = $membership['bars'] ?? ['active' => 0, 'expired' => 0, 'none' => 0];
@endphp

<style>
  .ah-page{
    --ah-ink:#0b2545;--ah-muted:#64748b;--ah-line:#e2e8f0;--ah-soft:#f8fafc;--ah-accent:#ff6b2c;
    --ah-danger:#b91c1c;--ah-warn:#c2410c;--ah-ok:#047857;--ah-info:#0369a1;
  }
  .ah-wrap{padding-bottom:2.5rem}
  .ah-section{margin-bottom:1.35rem}
  .ah-section-label{
    display:flex;align-items:center;justify-content:space-between;gap:.75rem;flex-wrap:wrap;
    margin:0 0 .65rem;
  }
  .ah-section-label h2{
    margin:0;font-size:.72rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:var(--ah-muted);
  }
  .ah-clock{
    font-size:.78rem;font-weight:600;color:var(--ah-muted);white-space:nowrap;
  }

  /* KPI strip */
  .ah-kpis{
    display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:.75rem;
  }
  .ah-kpi{
    position:relative;display:flex;align-items:flex-start;gap:.7rem;min-width:0;padding:.85rem .95rem;
    background:#fff;border:1px solid var(--ah-line);border-radius:14px;
    box-shadow:0 2px 10px rgba(11,37,69,.04);text-decoration:none;color:inherit;
    transition:transform .2s ease, box-shadow .2s ease, border-color .15s ease;
  }
  .ah-kpi:hover{transform:translateY(-1px);box-shadow:0 8px 20px rgba(11,37,69,.08);color:inherit;text-decoration:none;border-color:#fdba74}
  .ah-kpi.is-alert{border-color:#fdba74;background:linear-gradient(180deg,#fff7f2 0%,#fff 55%)}
  .ah-kpi-badge{
    position:absolute;top:.45rem;right:.5rem;min-width:1.1rem;height:1.1rem;padding:0 .3rem;
    border-radius:999px;background:var(--ah-accent);color:#fff;font-size:.62rem;font-weight:800;
    display:grid;place-items:center;line-height:1;
  }
  .ah-kpi-icon{
    width:40px;height:40px;border-radius:11px;display:grid;place-items:center;flex:0 0 auto;font-size:1.05rem;
  }
  .ah-kpi-icon.is-navy{background:#eef2ff;color:#3730a3}
  .ah-kpi-icon.is-green{background:#ecfdf5;color:#047857}
  .ah-kpi-icon.is-orange{background:#fff7f2;color:#c2410c}
  .ah-kpi-icon.is-blue{background:#e0f2fe;color:#0369a1}
  .ah-kpi-body{min-width:0;flex:1}
  .ah-kpi-label{font-size:.65rem;font-weight:700;letter-spacing:.05em;text-transform:uppercase;color:var(--ah-muted);margin:0}
  .ah-kpi-value{font-size:1.35rem;font-weight:800;color:var(--ah-ink);margin:.05rem 0 0;line-height:1.1}
  .ah-kpi-meta{font-size:.74rem;color:var(--ah-muted);margin:.15rem 0 0;line-height:1.25;overflow-wrap:anywhere}
  .ah-mix-bar{
    display:flex;height:5px;border-radius:999px;overflow:hidden;margin-top:.45rem;background:#e2e8f0;
  }
  .ah-mix-bar span{display:block;height:100%}
  .ah-mix-bar .is-admin{background:#3730a3}
  .ah-mix-bar .is-member{background:var(--ah-accent)}

  /* Ops row */
  .ah-ops{
    display:grid;grid-template-columns:minmax(0,1.2fr) minmax(0,.8fr);gap:.85rem;
  }
  .ah-card{
    background:#fff;border:1px solid var(--ah-line);border-radius:14px;padding:1rem 1.1rem;
    box-shadow:0 2px 10px rgba(11,37,69,.04);min-width:0;
  }
  .ah-card-title{
    margin:0 0 .75rem;font-size:.95rem;font-weight:800;color:var(--ah-ink);
    display:flex;align-items:center;gap:.45rem;
  }
  .ah-card-title .bi{color:var(--ah-accent);font-size:1rem}

  .ah-alert{
    display:flex;flex-direction:column;gap:.35rem;padding:.75rem .85rem;border-radius:12px;
    border:1px solid var(--ah-line);background:var(--ah-soft);margin-bottom:.55rem;
  }
  .ah-alert:last-child{margin-bottom:0}
  .ah-alert.is-danger{border-color:#fecaca;background:#fef2f2}
  .ah-alert.is-warn{border-color:#fed7aa;background:#fff7f2}
  .ah-alert.is-info{border-color:#bae6fd;background:#f0f9ff}
  .ah-alert-title{margin:0;font-size:.88rem;font-weight:800;color:var(--ah-ink)}
  .ah-alert.is-danger .ah-alert-title{color:var(--ah-danger)}
  .ah-alert.is-warn .ah-alert-title{color:var(--ah-warn)}
  .ah-alert.is-info .ah-alert-title{color:var(--ah-info)}
  .ah-alert-body{margin:0;font-size:.8rem;color:var(--ah-muted);line-height:1.35}
  .ah-alert-cta{
    display:inline-flex;align-items:center;min-height:44px;padding:.35rem 0;margin-top:.1rem;
    font-size:.82rem;font-weight:700;color:var(--ah-accent);text-decoration:none;
  }
  .ah-alert-cta:hover{color:#e85a1a;text-decoration:underline}
  .ah-ok-state{
    display:flex;align-items:flex-start;gap:.65rem;padding:.5rem 0;color:var(--ah-muted);font-size:.88rem;
  }
  .ah-ok-state .bi{color:var(--ah-ok);font-size:1.15rem;flex:0 0 auto;margin-top:.1rem}

  .ah-qa{display:flex;flex-direction:column;gap:.5rem}
  .ah-qa-btn{
    display:inline-flex;align-items:center;gap:.55rem;min-height:48px;width:100%;
    padding:.65rem .9rem;border-radius:12px;border:1px solid var(--ah-line);
    background:var(--ah-soft);color:var(--ah-ink);font-size:.9rem;font-weight:700;
    text-decoration:none;transition:background .15s ease, border-color .15s ease, color .15s ease;
  }
  .ah-qa-btn .bi{font-size:1.05rem;flex:0 0 auto}
  .ah-qa-btn:hover{border-color:var(--ah-accent);background:#fff7f2;color:var(--ah-accent);text-decoration:none}
  .ah-qa-btn.is-primary{
    background:var(--ah-accent);border-color:var(--ah-accent);color:#fff;
  }
  .ah-qa-btn.is-primary:hover{background:#e85a1a;border-color:#e85a1a;color:#fff}

  /* Activity + membership */
  .ah-mid{
    display:grid;grid-template-columns:minmax(0,1.25fr) minmax(0,.75fr);gap:.85rem;
  }
  .ah-feed{list-style:none;margin:0;padding:0}
  .ah-feed-item{
    display:grid;grid-template-columns:36px minmax(0,1fr) auto;gap:.65rem;align-items:start;
    padding:.55rem 0;border-bottom:1px solid var(--ah-line);
  }
  .ah-feed-item:last-child{border-bottom:0;padding-bottom:0}
  .ah-feed-icon{
    width:36px;height:36px;border-radius:10px;display:grid;place-items:center;font-size:.95rem;flex:0 0 auto;
  }
  .ah-feed-icon.is-orange{background:#fff7f2;color:#c2410c}
  .ah-feed-icon.is-blue{background:#e0f2fe;color:#0369a1}
  .ah-feed-icon.is-navy{background:#eef2ff;color:#3730a3}
  .ah-feed-title{margin:0;font-size:.86rem;font-weight:700;color:var(--ah-ink);line-height:1.3;overflow-wrap:anywhere}
  .ah-feed-meta{margin:.15rem 0 0;font-size:.75rem;color:var(--ah-muted);line-height:1.3;overflow-wrap:anywhere}
  .ah-feed-when{font-size:.7rem;font-weight:600;color:var(--ah-muted);white-space:nowrap;padding-top:.15rem}
  .ah-empty{color:var(--ah-muted);font-size:.88rem;margin:0}

  .ah-mem-stack{
    display:flex;height:14px;border-radius:999px;overflow:hidden;background:#e2e8f0;margin:.35rem 0 .85rem;
  }
  .ah-mem-stack span{display:block;height:100%;min-width:0}
  .ah-mem-stack .is-active{background:#047857}
  .ah-mem-stack .is-expired{background:var(--ah-accent)}
  .ah-mem-stack .is-none{background:#94a3b8}
  .ah-mem-legend{display:flex;flex-direction:column;gap:.55rem}
  .ah-mem-row{
    display:flex;align-items:center;justify-content:space-between;gap:.75rem;
    font-size:.84rem;color:var(--ah-ink);
  }
  .ah-mem-row-left{display:inline-flex;align-items:center;gap:.45rem;min-width:0}
  .ah-mem-dot{width:9px;height:9px;border-radius:999px;flex:0 0 auto}
  .ah-mem-dot.is-active{background:#047857}
  .ah-mem-dot.is-expired{background:var(--ah-accent)}
  .ah-mem-dot.is-none{background:#94a3b8}
  .ah-mem-count{font-weight:800}

  /* Modules */
  .ah-modules{
    display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:.85rem;
  }
  .ah-mod{
    background:#fff;border:1px solid var(--ah-line);border-radius:14px;padding:.9rem 1rem;
    box-shadow:0 2px 10px rgba(11,37,69,.04);min-width:0;
  }
  .ah-mod-head{display:flex;align-items:flex-start;gap:.6rem;margin-bottom:.65rem}
  .ah-mod-icon{
    width:36px;height:36px;border-radius:10px;display:grid;place-items:center;flex:0 0 auto;font-size:1rem;
  }
  .ah-mod-icon.is-navy{background:#eef2ff;color:#3730a3}
  .ah-mod-icon.is-green{background:#ecfdf5;color:#047857}
  .ah-mod-icon.is-orange{background:#fff7f2;color:#c2410c}
  .ah-mod-icon.is-blue{background:#e0f2fe;color:#0369a1}
  .ah-mod h3{margin:0;font-size:.95rem;font-weight:800;color:var(--ah-ink)}
  .ah-mod p{margin:.2rem 0 0;color:var(--ah-muted);font-size:.78rem;line-height:1.35}
  .ah-mod-primary{
    display:inline-flex;align-items:center;justify-content:center;gap:.35rem;
    min-height:44px;width:100%;padding:.5rem .75rem;margin-bottom:.45rem;
    border-radius:10px;border:1px solid var(--ah-accent);background:#fff7f2;
    color:var(--ah-accent);font-size:.84rem;font-weight:800;text-decoration:none;
    transition:background .15s ease, color .15s ease;
  }
  .ah-mod-primary:hover{background:var(--ah-accent);color:#fff;text-decoration:none}
  .ah-mod-more{margin:0}
  .ah-mod-more > summary{
    list-style:none;cursor:pointer;font-size:.78rem;font-weight:700;color:var(--ah-muted);
    min-height:40px;display:inline-flex;align-items:center;user-select:none;
  }
  .ah-mod-more > summary::-webkit-details-marker{display:none}
  .ah-mod-more > summary::after{content:' ▾';opacity:.7}
  .ah-mod-more[open] > summary::after{content:' ▴'}
  .ah-mod-links{display:flex;flex-wrap:wrap;gap:.35rem;padding-top:.35rem}
  .ah-mod-link{
    display:inline-flex;align-items:center;min-height:36px;padding:.3rem .65rem;border-radius:999px;
    border:1px solid var(--ah-line);background:var(--ah-soft);color:var(--ah-ink);
    font-size:.76rem;font-weight:700;text-decoration:none;
  }
  .ah-mod-link:hover{border-color:var(--ah-accent);background:#fff7f2;color:var(--ah-accent);text-decoration:none}

  @media (min-width:1280px){
    .ah-kpis{grid-template-columns:repeat(6,minmax(0,1fr))}
  }
  @media (max-width:1279px) and (min-width:992px){
    .ah-kpis{grid-template-columns:repeat(3,minmax(0,1fr))}
  }
  @media (max-width:991px){
    .ah-kpis{grid-template-columns:repeat(2,minmax(0,1fr))}
    .ah-ops,.ah-mid{grid-template-columns:1fr}
    .ah-modules{grid-template-columns:repeat(2,minmax(0,1fr))}
  }
  @media (max-width:640px){
    .ah-kpis{grid-template-columns:1fr}
    .ah-modules{grid-template-columns:1fr}
    .ah-feed-item{grid-template-columns:32px minmax(0,1fr);gap:.5rem}
    .ah-feed-when{grid-column:2;padding-top:0;margin-top:-.15rem}
  }
</style>

@include('auth.partials.admin-page-header', [
  'title' => 'Admin Home',
  'subtitle' => 'Welcome back, ' . ($adminName ?? 'Admin') . '. What needs attention, recent activity, and quick jumps into every module.',
  'crumbs' => [
    ['label' => 'Dashboard'],
  ],
])

<div class="container-fluid px-3 px-md-4 ah-page ah-wrap">

  {{-- Overview --}}
  <section class="ah-section" aria-labelledby="ah-overview-label">
    <div class="ah-section-label">
      <h2 id="ah-overview-label">Overview</h2>
      <span class="ah-clock" aria-label="Server time">{{ $clock }}</span>
    </div>
    <div class="ah-kpis">
      @foreach($kpis as $kpi)
        <a class="ah-kpi{{ !empty($kpi['alert']) ? ' is-alert' : '' }}" href="{{ $kpi['url'] ?? '#' }}">
          @if(!empty($kpi['alert']))
            <span class="ah-kpi-badge" aria-label="Needs attention">!</span>
          @endif
          <div class="ah-kpi-icon is-{{ $kpi['tone'] ?? 'navy' }}">
            <i class="bi {{ $kpi['icon'] ?? 'bi-bar-chart' }}" aria-hidden="true"></i>
          </div>
          <div class="ah-kpi-body">
            <p class="ah-kpi-label">{{ $kpi['label'] }}</p>
            <p class="ah-kpi-value">{{ number_format((int) ($kpi['value'] ?? 0)) }}</p>
            <p class="ah-kpi-meta">{{ $kpi['meta'] ?? '' }}</p>
            @if(!empty($kpi['bar']) && is_array($kpi['bar']))
              <div class="ah-mix-bar" title="Admin vs member mix" aria-hidden="true">
                <span class="is-admin" style="width:{{ (int) ($kpi['bar']['admin'] ?? 0) }}%"></span>
                <span class="is-member" style="width:{{ (int) ($kpi['bar']['member'] ?? 0) }}%"></span>
              </div>
            @endif
          </div>
        </a>
      @endforeach
    </div>
  </section>

  {{-- Operations --}}
  <section class="ah-section" aria-labelledby="ah-ops-label">
    <div class="ah-section-label">
      <h2 id="ah-ops-label">Operations</h2>
    </div>
    <div class="ah-ops">
      <div class="ah-card">
        <h3 class="ah-card-title"><i class="bi bi-bell" aria-hidden="true"></i> Needs attention</h3>
        @forelse($alerts as $alert)
          <div class="ah-alert is-{{ $alert['level'] ?? 'info' }}">
            <p class="ah-alert-title">{{ $alert['title'] ?? '' }}</p>
            <p class="ah-alert-body">{{ $alert['body'] ?? '' }}</p>
            @if(!empty($alert['href']))
              <a class="ah-alert-cta" href="{{ $alert['href'] }}">{{ $alert['cta'] ?? 'Open' }} →</a>
            @endif
          </div>
        @empty
          <div class="ah-ok-state">
            <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
            <span>Nothing urgent. Memberships, ingest, and email list look healthy.</span>
          </div>
        @endforelse
      </div>

      <div class="ah-card">
        <h3 class="ah-card-title"><i class="bi bi-lightning-charge" aria-hidden="true"></i> Quick actions</h3>
        <div class="ah-qa">
          @foreach($quickActions as $action)
            <a class="ah-qa-btn{{ !empty($action['primary']) ? ' is-primary' : '' }}" href="{{ $action['href'] }}">
              <i class="bi {{ $action['icon'] ?? 'bi-arrow-right' }}" aria-hidden="true"></i>
              <span>{{ $action['label'] }}</span>
            </a>
          @endforeach
          @if($quickActions === [])
            <p class="ah-empty">No shortcuts available.</p>
          @endif
        </div>
      </div>
    </div>
  </section>

  {{-- Activity + membership --}}
  <section class="ah-section" aria-labelledby="ah-activity-label">
    <div class="ah-section-label">
      <h2 id="ah-activity-label">Activity</h2>
    </div>
    <div class="ah-mid">
      <div class="ah-card">
        <h3 class="ah-card-title"><i class="bi bi-activity" aria-hidden="true"></i> Recent activity</h3>
        @if($activity !== [])
          <ul class="ah-feed">
            @foreach($activity as $item)
              <li class="ah-feed-item">
                <div class="ah-feed-icon is-{{ $item['tone'] ?? 'navy' }}">
                  <i class="bi {{ $item['icon'] ?? 'bi-circle' }}" aria-hidden="true"></i>
                </div>
                <div>
                  <p class="ah-feed-title">{{ $item['title'] ?? '' }}</p>
                  <p class="ah-feed-meta">{{ $item['meta'] ?? '' }}</p>
                </div>
                <span class="ah-feed-when">{{ $item['when'] ?? '' }}</span>
              </li>
            @endforeach
          </ul>
        @else
          <p class="ah-empty">No recent logins or orders yet.</p>
        @endif
      </div>

      <div class="ah-card">
        <h3 class="ah-card-title"><i class="bi bi-pie-chart" aria-hidden="true"></i> Membership snapshot</h3>
        <div class="ah-mem-stack" role="img" aria-label="Membership mix stacked bar">
          @if(($memBars['active'] ?? 0) > 0)
            <span class="is-active" style="width:{{ (int) $memBars['active'] }}%"></span>
          @endif
          @if(($memBars['expired'] ?? 0) > 0)
            <span class="is-expired" style="width:{{ (int) $memBars['expired'] }}%"></span>
          @endif
          @if(($memBars['none'] ?? 0) > 0)
            <span class="is-none" style="width:{{ (int) $memBars['none'] }}%"></span>
          @endif
        </div>
        <div class="ah-mem-legend">
          <div class="ah-mem-row">
            <span class="ah-mem-row-left"><span class="ah-mem-dot is-active" aria-hidden="true"></span> Active</span>
            <span class="ah-mem-count">{{ number_format((int) ($memCounts['active'] ?? 0)) }}</span>
          </div>
          <div class="ah-mem-row">
            <span class="ah-mem-row-left"><span class="ah-mem-dot is-expired" aria-hidden="true"></span> Expired</span>
            <span class="ah-mem-count">{{ number_format((int) ($memCounts['expired'] ?? 0)) }}</span>
          </div>
          <div class="ah-mem-row">
            <span class="ah-mem-row-left"><span class="ah-mem-dot is-none" aria-hidden="true"></span> No plan</span>
            <span class="ah-mem-count">{{ number_format((int) ($memCounts['none'] ?? 0)) }}</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- Modules --}}
  <section class="ah-section" aria-labelledby="ah-modules-label">
    <div class="ah-section-label">
      <h2 id="ah-modules-label">Modules</h2>
    </div>
    <div class="ah-modules">
      @foreach($modules as $module)
        <section class="ah-mod">
          <div class="ah-mod-head">
            <div class="ah-mod-icon is-{{ $module['tone'] ?? 'navy' }}">
              <i class="bi {{ $module['icon'] ?? 'bi-folder' }}" aria-hidden="true"></i>
            </div>
            <div>
              <h3>{{ $module['title'] }}</h3>
              <p>{{ $module['blurb'] ?? '' }}</p>
            </div>
          </div>
          @if(!empty($module['primary']['href']))
            <a class="ah-mod-primary" href="{{ $module['primary']['href'] }}">
              {{ $module['primary']['label'] ?? 'Open' }}
            </a>
          @endif
          @if(!empty($module['links']))
            <details class="ah-mod-more">
              <summary>More links ({{ count($module['links']) }})</summary>
              <div class="ah-mod-links">
                @foreach($module['links'] as $link)
                  <a class="ah-mod-link" href="{{ $link['href'] }}">{{ $link['label'] }}</a>
                @endforeach
              </div>
            </details>
          @endif
        </section>
      @endforeach
    </div>
  </section>
</div>
@endsection
