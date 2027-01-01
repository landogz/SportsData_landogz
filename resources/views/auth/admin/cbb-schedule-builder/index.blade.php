@extends('auth.layouts')

@section('content')
@php
  $meta = $meta ?? ['conferences' => [], 'default_conferences' => [], 'season_start' => '2026-11-01'];
  $defaults = $meta['default_conferences'] ?? [];
  $conferences = $meta['conferences'] ?? [];
  $seasonStart = $meta['season_start'] ?? '2026-11-01';
  $maxLineDays = (int) ($meta['max_range_days_with_odds'] ?? 3);
  $sports = $meta['sports'] ?? [['id' => 'cbb', 'label' => 'CBB', 'season_start' => $seasonStart]];
  $today = now()->toDateString();
@endphp

<style>
  .csb-card{
    background:#fff;border:1px solid #e5e7eb;border-radius:14px;
    box-shadow:0 2px 12px rgba(0,0,0,.06);padding:1.15rem 1.25rem;margin-bottom:1.1rem;
  }
  .csb-title{
    font-size:.75rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:#64748b;margin-bottom:.75rem;
  }
  .csb-hint{font-size:.85rem;color:#64748b;margin:0 0 .85rem}
  .csb-toolbar{display:flex;flex-wrap:wrap;gap:.65rem;align-items:flex-end}
  .csb-field{display:flex;flex-direction:column;gap:.3rem;min-width:0;flex:1 1 160px}
  .csb-field label{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#64748b}
  .csb-field input[type="file"],
  .csb-field input[type="date"]{
    min-height:44px;border:1px solid #d0d5dd;border-radius:10px;padding:.45rem .75rem;
    font-weight:600;color:#0b2545;background:#f8fafc;width:100%;
  }
  .csb-btn{
    appearance:none;border:0;border-radius:10px;min-height:44px;padding:.5rem 1rem;
    font-weight:700;font-size:.88rem;cursor:pointer;white-space:nowrap;
  }
  .csb-btn:disabled{opacity:.55;cursor:not-allowed}
  .csb-btn-primary{background:#ff6b2c;color:#fff}
  .csb-btn-dark{background:#0b2545;color:#fff}
  .csb-btn-ghost{background:#f1f5f9;color:#0b2545;border:1px solid #e2e8f0}
  .csb-btn.is-loading{position:relative;padding-left:2.35rem}
  .csb-btn.is-loading::before{
    content:"";position:absolute;left:.85rem;top:50%;width:14px;height:14px;margin-top:-7px;
    border:2px solid rgba(255,255,255,.35);border-top-color:#fff;border-radius:50%;
    animation:csb-spin .7s linear infinite;
  }
  @keyframes csb-spin{to{transform:rotate(360deg)}}
  @media (prefers-reduced-motion:reduce){
    .csb-btn.is-loading::before{animation:none;border-top-color:rgba(255,255,255,.85)}
  }
  .csb-toggle{
    display:flex;align-items:center;gap:.55rem;min-height:44px;
    font-weight:700;color:#0b2545;font-size:.9rem;
  }
  .csb-toggle input{width:18px;height:18px;accent-color:#ff6b2c}
  .csb-mode{
    display:flex;flex-wrap:wrap;gap:.55rem;margin-bottom:.85rem;
  }
  .csb-mode label{
    display:inline-flex;align-items:center;gap:.4rem;min-height:44px;
    border:1px solid #e2e8f0;border-radius:10px;padding:.35rem .75rem;
    background:#f8fafc;font-weight:700;font-size:.85rem;color:#0b2545;cursor:pointer;
    transition:border-color .15s ease, background .15s ease, box-shadow .15s ease;
  }
  .csb-mode label.is-active{
    border-color:#ff6b2c;background:#fff7ed;box-shadow:0 0 0 2px rgba(255,107,44,.18);
  }
  .csb-mode input{accent-color:#ff6b2c}
  .csb-btn:focus-visible,
  .csb-mode label:focus-within,
  .csb-conf:focus-within,
  .csb-field input:focus-visible{
    outline:2px solid #ff6b2c;outline-offset:2px;
  }
  .csb-conf-actions{display:flex;flex-wrap:wrap;gap:.45rem;margin-bottom:.65rem}
  .csb-conf-grid{
    display:grid;grid-template-columns:repeat(auto-fill,minmax(88px,1fr));gap:.45rem;
  }
  .csb-conf{
    display:flex;align-items:center;gap:.35rem;min-height:44px;
    border:1px solid #e2e8f0;border-radius:10px;padding:.35rem .55rem;background:#f8fafc;
    font-size:.8rem;font-weight:700;color:#0b2545;cursor:pointer;
  }
  .csb-conf input{width:16px;height:16px;accent-color:#ff6b2c}
  .csb-chips{display:flex;flex-wrap:wrap;gap:.45rem;margin:.75rem 0 0}
  .csb-chip{
    display:inline-flex;align-items:center;gap:.3rem;min-height:36px;
    background:#f8fafc;border:1px solid #e2e8f0;border-radius:999px;
    padding:.25rem .7rem;font-size:.78rem;font-weight:700;color:#0b2545;
  }
  .csb-chip strong{color:#ff6b2c}
  .csb-preview-head{
    display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;
    gap:.55rem .85rem;margin-bottom:.75rem;
  }
  .csb-preview-head .csb-title{margin-bottom:0}
  .csb-preview-meta{
    display:flex;flex-wrap:wrap;align-items:center;gap:.45rem;
    font-size:.78rem;font-weight:700;color:#64748b;
  }
  .csb-preview-count{
    display:inline-flex;align-items:center;min-height:32px;
    padding:.2rem .65rem;border-radius:999px;border:1px solid #e2e8f0;
    background:#f8fafc;color:#0b2545;
  }
  .csb-preview-count strong{color:#ff6b2c;margin-left:.2rem}
  .csb-scroll-hint{font-size:.72rem;font-weight:600;color:#94a3b8;letter-spacing:.02em}
  .csb-table-wrap{
    overflow:auto;-webkit-overflow-scrolling:touch;max-height:min(62vh,720px);
    border:1px solid #e5e7eb;border-radius:12px;background:#fff;
  }
  #csbTable{width:100%!important;font-size:12px;margin:0}
  #csbTable thead th{
    position:sticky;top:0;z-index:2;background:#0b2545;color:#fff;
    font-size:10px;letter-spacing:.04em;text-transform:uppercase;font-weight:700;
    border-bottom:0;padding:.55rem .6rem;white-space:nowrap;
  }
  #csbTable tbody td{
    white-space:nowrap;vertical-align:middle;padding:.5rem .6rem;
    border-color:#eef2f7;color:#0b2545;font-weight:600;
  }
  #csbTable tbody tr:hover td{background:#fff7ed}
  .csb-num{font-variant-numeric:tabular-nums;font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:11px}
  .csb-key{font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:11px;color:#334155}
  .csb-src{
    display:inline-flex;align-items:center;min-height:24px;padding:.1rem .45rem;
    border-radius:6px;font-size:10px;font-weight:800;letter-spacing:.03em;text-transform:uppercase;
    border:1px solid transparent;
  }
  .csb-src-espn{background:#ecfdf5;color:#047857;border-color:#a7f3d0}
  .csb-src-upload,.csb-src-file{background:#eff6ff;color:#1d4ed8;border-color:#bfdbfe}
  .csb-src-mixed{background:#fef3c7;color:#b45309;border-color:#fde68a}
  .csb-src-other{background:#f1f5f9;color:#475569;border-color:#e2e8f0}
  .csb-empty{
    display:flex;flex-direction:column;align-items:flex-start;gap:.55rem;
    padding:1.35rem 1.1rem;border:1px dashed #cbd5e1;border-radius:12px;background:#f8fafc;
  }
  .csb-empty h3{margin:0;font-size:1rem;font-weight:800;color:#0b2545}
  .csb-empty p{margin:0;font-size:.88rem;color:#64748b;max-width:36rem;line-height:1.45}
  .csb-empty[hidden],.csb-cards[hidden],#csbTableWrap[hidden]{display:none!important}
  .csb-cards{display:none;flex-direction:column;gap:.65rem}
  .csb-card-row{
    border:1px solid #e5e7eb;border-radius:12px;padding:.85rem .9rem;background:#fff;
    box-shadow:0 1px 4px rgba(15,23,42,.04);
  }
  .csb-card-row-top{
    display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:.35rem .55rem;
    margin-bottom:.45rem;
  }
  .csb-card-matchup{font-size:.95rem;font-weight:800;color:#0b2545;line-height:1.25;min-width:0}
  .csb-card-matchup span{color:#64748b;font-weight:700}
  .csb-card-grid{
    display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:.35rem .75rem;
  }
  .csb-card-grid dt{
    font-size:10px;font-weight:700;letter-spacing:.04em;text-transform:uppercase;color:#94a3b8;margin:0;
  }
  .csb-card-grid dd{margin:0;font-size:.82rem;font-weight:700;color:#0b2545;word-break:break-word}
  .csb-card-grid-span{grid-column:1/-1}
  .csb-skel-block{display:block;margin-bottom:.55rem;max-width:70%}
  .csb-skel-full{display:block;max-width:100%}
  .visually-hidden{
    position:absolute!important;width:1px;height:1px;padding:0;margin:-1px;
    overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0;
  }
  .csb-skel{
    display:inline-block;height:12px;border-radius:6px;min-width:48px;width:100%;max-width:110px;
    background:linear-gradient(90deg,#eef2f7 25%,#f8fafc 50%,#eef2f7 75%);
    background-size:200% 100%;
    animation:csb-skel-shine 1.1s ease-in-out infinite;
  }
  .csb-skel-sm{max-width:56px}
  .csb-skel-lg{max-width:140px}
  .csb-chip-skel{
    min-width:88px;min-height:36px;border-radius:999px;border:1px solid #e2e8f0;
    background:linear-gradient(90deg,#eef2f7 25%,#f8fafc 50%,#eef2f7 75%);
    background-size:200% 100%;
    animation:csb-skel-shine 1.1s ease-in-out infinite;
  }
  @keyframes csb-skel-shine{
    0%{background-position:100% 0}
    100%{background-position:-100% 0}
  }
  @media (prefers-reduced-motion:reduce){
    .csb-skel,.csb-chip-skel{animation:none}
    .csb-mode label{transition:none}
  }
  @media (max-width:767px){
    .csb-card{padding:1rem}
    .csb-conf-grid{grid-template-columns:repeat(auto-fill,minmax(72px,1fr))}
    #csbTableWrap{display:none!important}
    .csb-cards:not([hidden]){display:flex}
    .csb-scroll-hint{display:none}
    .csb-table-wrap{max-height:none}
  }
  @media (min-width:768px){
    .csb-cards{display:none!important}
  }
</style>

<div class="pagetitle">
  <h1>Schedule Builder</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
      <li class="breadcrumb-item active">Schedule Builder</li>
    </ol>
  </nav>
</div>

<section
  id="csb-root"
  class="section"
  data-meta-url="{{ url('/api/v1/cbb-schedule-builder/meta') }}"
  data-preview-url="{{ url('/api/v1/cbb-schedule-builder/preview') }}"
  data-export-url="{{ url('/api/v1/cbb-schedule-builder/export') }}"
  data-csrf="{{ csrf_token() }}"
>
  <div class="csb-card">
    <div class="csb-title">Build · Preview · Download</div>
    <p class="csb-hint" id="csbHint">
      <strong>Build from ESPN</strong> (no hand-typing) for one day or season start→current,
      or upload Marc CB-NEW / Diana MSG. Export keeps <strong>Date</strong>, <strong>Key</strong>, Line, OU, scores.
      Conferences default to <strong>all</strong>.
    </p>

    <div class="csb-mode" role="radiogroup" aria-label="Sport" id="csbSportGroup">
      @foreach ($sports as $sport)
        @php $sportId = (string) ($sport['id'] ?? ''); @endphp
        <label class="{{ $sportId === 'cbb' ? 'is-active' : '' }}">
          <input type="radio" name="csbSport" value="{{ $sportId }}" @if ($sportId === 'cbb') checked @endif>
          {{ $sport['label'] ?? strtoupper($sportId) }}
        </label>
      @endforeach
    </div>

    <div class="csb-mode" role="radiogroup" aria-label="Build source" id="csbSourceGroup">
      <label class="is-active">
        <input type="radio" name="csbSource" value="espn" checked>
        Build from ESPN
      </label>
      <label>
        <input type="radio" name="csbSource" value="upload">
        Upload files
      </label>
    </div>

    <div class="csb-toolbar" id="csbEspnPane">
      <div class="csb-field">
        <label for="csbDate">Single day (test)</label>
        <input id="csbDate" type="date" value="{{ $today }}">
      </div>
      <div class="csb-field">
        <label for="csbDateFrom">Range from</label>
        <input id="csbDateFrom" type="date" value="{{ $seasonStart }}">
      </div>
      <div class="csb-field">
        <label for="csbDateTo">Range to</label>
        <input id="csbDateTo" type="date" value="{{ $today }}">
      </div>
      <label class="csb-toggle" title="Range export uses date_from/date_to and downloads a ZIP of per-day files">
        <input type="checkbox" id="csbUseRange">
        Use date range (ZIP)
      </label>
      <label class="csb-toggle">
        <input type="checkbox" id="csbWithOdds" checked>
        Include ESPN lines (ranges: max {{ $maxLineDays }} days)
      </label>
    </div>

    <div class="csb-toolbar" id="csbUploadPane" hidden>
      <div class="csb-field" style="flex:2 1 260px">
        <label for="csbFiles">Files (multi)</label>
        <input id="csbFiles" type="file" multiple accept=".txt,.csv,.rtf,text/plain,text/csv">
      </div>
      <label class="csb-toggle">
        <input type="checkbox" id="csbFillEspn" checked>
        Fill gaps from ESPN
      </label>
    </div>

    <div class="csb-toolbar" style="margin-top:.65rem">
      <button type="button" class="csb-btn csb-btn-primary" id="csbPreviewBtn">Preview</button>
      <button type="button" class="csb-btn csb-btn-dark" id="csbExportBtn">Download</button>
      <label class="csb-toggle" id="csbFormat35Wrap" title="CB 3.5 layout: Team, Foe, M/D/YYYY, Line, Site, TScore, FScore, OU">
        <input type="checkbox" id="csbFormat35">
        CB 3.5 format
      </label>
    </div>

    <div class="csb-chips" id="csbChips" aria-live="polite"></div>
  </div>

  <div class="csb-card" id="csbConfCard">
    <div class="csb-title">Conferences (default: all)</div>
    <div class="csb-conf-actions">
      <button type="button" class="csb-btn csb-btn-ghost" id="csbSelectAllConf">Select all</button>
      <button type="button" class="csb-btn csb-btn-ghost" id="csbClearConf">Clear</button>
      <button type="button" class="csb-btn csb-btn-ghost" id="csbResetConfBtn">Reset defaults</button>
    </div>
    <div class="csb-conf-grid" id="csbConfGrid">
      @foreach ($conferences as $conf)
        @php $checked = in_array($conf, $defaults, true); @endphp
        <label class="csb-conf">
          <input type="checkbox" class="csb-conf-cb" value="{{ $conf }}" @if ($checked) checked @endif>
          <span>{{ $conf }}</span>
        </label>
      @endforeach
    </div>
  </div>

  <div class="csb-card" id="csbPreviewCard">
    <div class="csb-preview-head">
      <div class="csb-title" id="csbPreviewHeading">Preview</div>
      <div class="csb-preview-meta" aria-live="polite">
        <span class="csb-preview-count" id="csbPreviewCount">Rows <strong>0</strong></span>
        <span class="csb-scroll-hint" id="csbScrollHint" hidden>Scroll sideways for Key / Src</span>
      </div>
    </div>

    <div class="csb-empty" id="csbEmpty" role="status">
      <h3>No schedule yet</h3>
      <p>Pick ESPN day or range (or upload files), leave conferences on all, then tap Preview. Download stays disabled until rows load.</p>
      <button type="button" class="csb-btn csb-btn-primary" id="csbEmptyPreviewBtn">Run Preview</button>
    </div>

    <div class="csb-cards" id="csbCards" hidden aria-label="Preview cards"></div>

    <div class="csb-table-wrap" id="csbTableWrap" hidden>
      <table class="table table-sm table-hover" id="csbTable" aria-labelledby="csbPreviewHeading">
        <caption class="visually-hidden">Schedule preview rows with Date, Team, Foe, Site, Line, OU, scores, conferences, Key, and source</caption>
        <thead>
          <tr>
            <th scope="col">Date</th>
            <th scope="col">Team</th>
            <th scope="col">Foe</th>
            <th scope="col">Site</th>
            <th scope="col">Line</th>
            <th scope="col">OULine</th>
            <th scope="col">TScore</th>
            <th scope="col">FScore</th>
            <th scope="col">TConf</th>
            <th scope="col">FConf</th>
            <th scope="col">Key</th>
            <th scope="col">Src</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
  window.CbbScheduleBuilderConfig = {
    metaUrl: @json(url('/api/v1/cbb-schedule-builder/meta')),
    previewUrl: @json(url('/api/v1/cbb-schedule-builder/preview')),
    exportUrl: @json(url('/api/v1/cbb-schedule-builder/export')),
    csrfToken: @json(csrf_token()),
    defaultConferences: @json($defaults),
    seasonStart: @json($seasonStart),
    maxRangeDaysWithOdds: @json($maxLineDays),
    sports: @json($sports),
  };
</script>
<script src="{{ asset('js/modules/cbb-schedule-builder/admin-board.js') }}?v=10"></script>
@endpush
