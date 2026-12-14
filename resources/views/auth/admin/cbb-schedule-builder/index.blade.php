@extends('auth.layouts')

@section('content')
@php
  $meta = $meta ?? ['conferences' => [], 'default_conferences' => []];
  $defaults = $meta['default_conferences'] ?? [];
  $conferences = $meta['conferences'] ?? [];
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
  .csb-field{display:flex;flex-direction:column;gap:.3rem;min-width:0;flex:1 1 200px}
  .csb-field label{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#64748b}
  .csb-field input[type="file"]{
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
  .csb-table-wrap{overflow:auto;-webkit-overflow-scrolling:touch}
  #csbTable{width:100%!important;font-size:12px}
  #csbTable th,#csbTable td{white-space:nowrap;vertical-align:middle}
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
  }
  @media (max-width:767px){
    .csb-card{padding:1rem}
    .csb-conf-grid{grid-template-columns:repeat(auto-fill,minmax(72px,1fr))}
  }
</style>

<div class="pagetitle">
  <h1>CBB Schedule Builder</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
      <li class="breadcrumb-item active">CBB Schedule Builder</li>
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
    <div class="csb-title">Import · Preview · Download</div>
    <p class="csb-hint">
      Upload Marc <strong>CB-NEW</strong> dumps and/or Diana MSG day files (.txt / .rtf).
      Preview keeps <strong>Date</strong>, <strong>Key</strong>, Line, OU, <strong>TScore/FScore</strong>.
      ESPN fills gaps only (does not overwrite dump values). Filtered to selected conferences.
    </p>

    <div class="csb-toolbar">
      <div class="csb-field" style="flex:2 1 260px">
        <label for="csbFiles">Files (multi)</label>
        <input id="csbFiles" type="file" multiple accept=".txt,.rtf,text/plain">
      </div>
      <label class="csb-toggle">
        <input type="checkbox" id="csbFillEspn" checked>
        Fill gaps from ESPN
      </label>
      <button type="button" class="csb-btn csb-btn-primary" id="csbPreviewBtn">Preview</button>
      <button type="button" class="csb-btn csb-btn-dark" id="csbExportBtn">Download TSV</button>
      <button type="button" class="csb-btn csb-btn-ghost" id="csbResetConfBtn">Reset 17 majors</button>
    </div>

    <div class="csb-chips" id="csbChips" aria-live="polite"></div>
  </div>

  <div class="csb-card">
    <div class="csb-title">Conferences (17 majors seeded)</div>
    <div class="csb-conf-grid" id="csbConfGrid">
      @foreach ($conferences as $conf)
        @php $checked = in_array($conf, $defaults, true); @endphp
        <label class="csb-conf">
          <input type="checkbox" class="csb-conf-cb" value="{{ $conf }}" @checked($checked)>
          <span>{{ $conf }}</span>
        </label>
      @endforeach
    </div>
  </div>

  <div class="csb-card">
    <div class="csb-title">Preview</div>
    <div class="csb-table-wrap">
      <table class="table table-sm table-striped table-hover" id="csbTable">
        <thead>
          <tr>
            <th>Date</th>
            <th>Team</th>
            <th>Foe</th>
            <th>Site</th>
            <th>Line</th>
            <th>OULine</th>
            <th>TScore</th>
            <th>FScore</th>
            <th>TConf</th>
            <th>FConf</th>
            <th>Key</th>
            <th>Src</th>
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
  };
</script>
<script src="{{ asset('js/modules/cbb-schedule-builder/admin-board.js') }}?v=4"></script>
@endpush
