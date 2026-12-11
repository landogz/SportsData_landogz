@extends('auth.layouts')

@section('content')
@php
  $page = $page ?? ['sport' => 'nba', 'dates' => [], 'total' => 0, 'weeks' => []];
@endphp

<style>
  .t4d-card{
    background:#fff;border:1px solid #e5e7eb;border-radius:14px;
    box-shadow:0 2px 12px rgba(0,0,0,.06);padding:1.15rem 1.25rem;margin-bottom:1.1rem;
  }
  .t4d-title{
    font-size:.75rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:#64748b;margin-bottom:.75rem;
  }
  .t4d-toolbar{display:flex;flex-wrap:wrap;gap:.65rem;align-items:flex-end}
  .t4d-field{display:flex;flex-direction:column;gap:.3rem;min-width:0;flex:1 1 140px}
  .t4d-field label{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#64748b}
  .t4d-field input,.t4d-field select{
    min-height:44px;border:1px solid #d0d5dd;border-radius:10px;padding:.45rem .75rem;
    font-weight:600;color:#0b2545;background:#f8fafc;
  }
  .t4d-btn{
    appearance:none;border:0;border-radius:10px;min-height:44px;padding:.5rem 1rem;
    font-weight:700;font-size:.88rem;cursor:pointer;white-space:nowrap;
  }
  .t4d-btn:disabled{opacity:.55;cursor:not-allowed}
  .t4d-btn-primary{background:#ff6b2c;color:#fff}
  .t4d-btn-dark{background:#0b2545;color:#fff}
  .t4d-btn-ghost{background:#f1f5f9;color:#0b2545;border:1px solid #e2e8f0}
  .t4d-btn-grade{background:#0f766e;color:#fff}
  .t4d-tabs{display:flex;gap:.4rem;flex-wrap:wrap;margin-bottom:.85rem}
  .t4d-tab{
    appearance:none;border:1px solid #e2e8f0;background:#f8fafc;color:#475569;
    border-radius:999px;padding:.4rem .9rem;font-size:.8rem;font-weight:700;cursor:pointer;min-height:44px;
  }
  .t4d-tab.active{background:#0b2545;border-color:#0b2545;color:#fff}
  .t4d-meta{font-size:.9rem;color:#64748b;margin:0}
  .t4d-meta strong{color:#0b2545}
  .t4d-hint{font-size:.8rem;color:#64748b;margin:.5rem 0 0}
  .t4d-banana-out{
    display:flex;flex-wrap:wrap;gap:.55rem;align-items:center;margin-top:.85rem;
    font-size:.9rem;font-weight:700;color:#0b2545;min-height:1.4rem;
  }
  .t4d-banana-meta{
    font-weight:800;color:#64748b;font-size:11px;text-transform:uppercase;letter-spacing:.04em;
    flex:1 1 100%;
  }
  .t4d-banana-chip{
    display:inline-flex;align-items:center;gap:.35rem;flex-wrap:wrap;
    background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;
    padding:.4rem .7rem;min-height:44px;
  }
  .t4d-banana-chip span{font-size:10px;font-weight:800;letter-spacing:.04em;text-transform:uppercase;color:#64748b}
  .t4d-banana-team-wrap .select2-container{width:100%!important}
  .t4d-banana-team-wrap .select2-selection--single{
    min-height:44px!important;display:flex!important;align-items:center;
    border:1px solid #d0d5dd!important;border-radius:10px!important;background:#f8fafc!important;
  }
  .t4d-banana-team-wrap .select2-selection__rendered{line-height:1.2!important;padding-left:.75rem!important}
  .t4d-banana-team-wrap .select2-selection__arrow{height:42px!important}
  .t4d-table-wrap{overflow:auto;-webkit-overflow-scrolling:touch}
  #t4dTable{width:100%!important;font-size:12px}
  #t4dTable th,#t4dTable td{white-space:nowrap;vertical-align:middle}
  #t4dTable th.t4d-col-actions,
  #t4dTable td.t4d-col-actions{
    position:sticky;right:0;z-index:2;background:#fff;
    box-shadow:-6px 0 10px -8px rgba(11,37,69,.25);
  }
  #t4dTable thead th.t4d-col-actions{z-index:3;background:#f8fafc}
  #t4dTable.table-striped>tbody>tr:nth-of-type(odd)>td.t4d-col-actions{background:#f8f9fa}
  #t4dTable.table-hover>tbody>tr:hover>td.t4d-col-actions{background:#eef2f7}
  #t4dTable .t4d-role-btn,#t4dTable .t4d-action-btn{
    appearance:none;border:1px solid #d0d5dd;background:#f8fafc;color:#0b2545;
    border-radius:8px;min-height:44px;padding:.35rem .65rem;
    font-size:12px;font-weight:600;text-align:left;cursor:pointer;
  }
  #t4dTable .t4d-role-btn{max-width:220px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
  #t4dTable .t4d-role-btn:hover,#t4dTable .t4d-role-btn:focus,
  #t4dTable .t4d-action-btn:hover,#t4dTable .t4d-action-btn:focus{
    border-color:#ff6b2c;background:#fff7f2;outline:none;
  }
  #t4dTable .t4d-role-btn.is-empty{color:#94a3b8;font-style:italic;}
  #t4dTable .t4d-actions{display:flex;gap:.35rem;flex-wrap:wrap}
  #t4dTable .t4d-action-btn.is-danger{color:#b91c1c;border-color:#fecaca;background:#fef2f2}
  .t4d-badge{
    display:inline-block;border-radius:999px;padding:.15rem .55rem;font-size:10px;font-weight:800;text-transform:uppercase;
  }
  .t4d-badge-overall{background:#dcfce7;color:#166534}
  .t4d-badge-misc{background:#e2e8f0;color:#334155}
  .t4d-badge-discard{background:#fee2e2;color:#991b1b}
  .t4d-badge-other{background:#f1f5f9;color:#64748b}
  .t4d-swal-field{display:block;margin:0}
  .t4d-swal-field > span{display:block;font-size:12px;font-weight:700;color:#64748b;margin-bottom:4px}
  .t4d-swal-field input[type="date"],
  .t4d-swal-field input.swal2-input,
  .t4d-swal-field select{
    margin:0!important;width:100%!important;min-height:44px;box-sizing:border-box;
    border:1px solid #d0d5dd;border-radius:10px;padding:.45rem .75rem;font-weight:600;color:#0b2545;
  }
  .t4d-swal-grid{
    display:grid;grid-template-columns:1fr;gap:10px;text-align:left;max-height:min(70vh,640px);overflow:auto;
    -webkit-overflow-scrolling:touch;padding-right:2px;
  }
  .t4d-swal-span2{grid-column:1 / -1}
  .t4d-swal-check{
    display:flex;gap:8px;align-items:center;min-height:44px;font-size:13px;font-weight:600;color:#0b2545;
  }
  @media (min-width:560px){
    .t4d-swal-grid{grid-template-columns:1fr 1fr}
  }
  .t4d-swal-team-wrap .select2-container{width:100%!important;text-align:left}
  .t4d-swal-team-wrap .select2-selection--single{
    min-height:44px!important;display:flex!important;align-items:center;
    border:1px solid #d0d5dd!important;border-radius:10px!important;
  }
  .t4d-swal-team-wrap .select2-selection__rendered{line-height:1.2!important;padding-left:.75rem!important}
  .t4d-swal-team-wrap .select2-selection__arrow{height:42px!important}
  .select2-container--open{z-index:10000!important}
  #t4dContextMenu{
    position:fixed;z-index:2000;min-width:180px;display:none;
    background:#fff;border:1px solid #e5e7eb;border-radius:10px;
    box-shadow:0 10px 30px rgba(0,0,0,.16);padding:.35rem;
  }
  #t4dContextMenu button{
    display:block;width:100%;text-align:left;border:0;background:transparent;
    padding:.55rem .65rem;border-radius:8px;font-size:.85rem;font-weight:600;color:#0b2545;cursor:pointer;min-height:44px;
  }
  #t4dContextMenu button:hover{background:#f1f5f9}
  @media (max-width:767px){
    .t4d-field{flex:1 1 100%}
    .t4d-btn{width:100%}
    .t4d-tabs{width:100%}
    .t4d-tab{flex:1 1 auto;text-align:center}
  }
</style>

<div class="admin-page-header t4d-header">
  <div class="container-fluid px-3 px-md-4">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('twominutes_overall') }}">2 Minutes</a></li>
        <li class="breadcrumb-item active" aria-current="page">2mins from 4D</li>
      </ol>
    </nav>
    <h1>2mins from 4D</h1>
    <p class="mb-0 mt-2 admin-page-header-sub">
      Replace by filename · CRUD · Tue–Mon weeks (CFB/NFL) · ODDS grade · $Smart 10-x Overall / TV / Top 24 / Misc.
      <a href="{{ url('/2mins-matrix') }}" target="_blank" rel="noopener" style="color:#ffb08a;margin-left:.35rem;">Open Matrix →</a>
      <a href="{{ url('/2mins-complex') }}" target="_blank" rel="noopener" style="color:#ffb08a;margin-left:.35rem;">Legacy Complex →</a>
    </p>
  </div>
</div>

<div
  class="container-fluid px-3 px-md-4 pb-5"
  id="t4d-root"
  data-datatable-url="{{ url('/api/v1/twominutes-4d/datatable') }}"
  data-import-url="{{ url('/api/v1/twominutes-4d/import') }}"
  data-meta-url="{{ url('/api/v1/twominutes-4d/meta') }}"
  data-teams-url="{{ url('/api/v1/twominutes-4d/teams') }}"
  data-top24-url="{{ url('/api/v1/twominutes-4d/top24') }}"
  data-banana-url="{{ url('/api/v1/twominutes-4d/banana-splits') }}"
  data-grade-url="{{ url('/api/v1/twominutes-4d/grade') }}"
  data-store-url="{{ url('/api/v1/twominutes-4d/records') }}"
  data-csrf="{{ csrf_token() }}"
>
  <div class="t4d-card">
    <div class="t4d-title">Import daily feed</div>
    <div class="t4d-toolbar">
      <div class="t4d-field">
        <label for="t4d-sport">Sport</label>
        <select id="t4d-sport" data-t4d-sport>
          <option value="cfb" selected>CFB</option>
          <option value="nfl">NFL</option>
          <option value="nba">NBA</option>
          <option value="cbb">CBB</option>
        </select>
      </div>
      <div class="t4d-field" style="flex:2 1 220px;">
        <label for="t4d-file">2Mins file (.txt / .csv / .xlsx)</label>
        <input type="file" id="t4d-file" data-t4d-file accept=".txt,.tsv,.csv,.xlsx,.xls,text/plain,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-excel">
      </div>
      <button type="button" class="t4d-btn t4d-btn-primary" data-t4d-import>Import / Replace</button>
      <button type="button" class="t4d-btn t4d-btn-grade" data-t4d-grade>Grade week (ODDS)</button>
      <button type="button" class="t4d-btn t4d-btn-dark" data-t4d-add>Add row</button>
    </div>
    <p class="t4d-hint">Same filename + sport replaces that file’s rows (fixes bad Week re-uploads). CFB/NFL weeks are Tue→Mon.</p>
    <p class="t4d-meta mt-3" data-t4d-meta>
      Loaded rows: <strong>{{ (int) ($page['total'] ?? 0) }}</strong>
    </p>
  </div>

  <div class="t4d-card">
    <div class="t4d-title">Banana splits</div>
    <div class="t4d-toolbar">
      <div class="t4d-field t4d-banana-team-wrap" style="flex:2 1 220px;">
        <label for="t4d-banana-team">Team</label>
        <select id="t4d-banana-team" data-t4d-banana-team>
          <option value="">Select team…</option>
        </select>
      </div>
      <div class="t4d-field">
        <label for="t4d-banana-type">Type</label>
        <select id="t4d-banana-type" data-t4d-banana-type>
          <option value="ats" selected>ATS</option>
          <option value="ou">OU</option>
          <option value="su">SU</option>
        </select>
      </div>
      <button type="button" class="t4d-btn t4d-btn-dark" data-t4d-banana-load>Load splits</button>
    </div>
    <p class="t4d-hint">YTD graded W-L scoops: Overall · Top 24 · On TV · P√ · Px. Favs / home / road / conference deferred.</p>
    <div class="t4d-banana-out" data-t4d-banana-out aria-live="polite"></div>
  </div>

  <div class="t4d-card">
    <div class="t4d-title">Board</div>
    <div class="t4d-tabs">
      <button type="button" class="t4d-tab active" data-t4d-view="raw">Raw import</button>
      <button type="button" class="t4d-tab" data-t4d-view="premium">Overall 10-x</button>
      <button type="button" class="t4d-tab" data-t4d-surface="overall">Surface: Overall</button>
      <button type="button" class="t4d-tab" data-t4d-surface="tv">TV</button>
      <button type="button" class="t4d-tab" data-t4d-surface="top24">Top 24</button>
      <button type="button" class="t4d-tab" data-t4d-surface="misc">Misc 9-x</button>
      <button type="button" class="t4d-tab" data-t4d-surface="discard">Discard xx-3</button>
    </div>
    <div class="t4d-toolbar mb-3">
      <div class="t4d-field">
        <label for="t4d-week">Sport week</label>
        <select id="t4d-week" data-t4d-week>
          <option value="">All weeks</option>
          @foreach(($page['weeks'] ?? []) as $w)
            <option value="{{ $w['week'] }}">{{ $w['label'] }}</option>
          @endforeach
        </select>
      </div>
      <div class="t4d-field">
        <label for="t4d-date">Game date</label>
        <select id="t4d-date" data-t4d-date>
          <option value="">All dates</option>
          @foreach(($page['dates'] ?? []) as $d)
            <option value="{{ $d }}">{{ $d }}</option>
          @endforeach
        </select>
      </div>
      <div class="t4d-field">
        <label for="t4d-tc">TC</label>
        <select id="t4d-tc" data-t4d-tc>
          <option value="">All</option>
          <option value="Overall">Overall</option>
          <option value="Site">Site</option>
          <option value="Series">Series</option>
          <option value="Situational">Situational</option>
        </select>
      </div>
      <div class="t4d-field">
        <label for="t4d-team">Team</label>
        <input type="text" id="t4d-team" data-t4d-team placeholder="Filter team">
      </div>
      <button type="button" class="t4d-btn t4d-btn-dark" data-t4d-apply>Apply</button>
      <button type="button" class="t4d-btn t4d-btn-ghost" data-t4d-reset>Reset</button>
    </div>

    <div class="t4d-table-wrap">
      <table class="table table-striped table-hover align-middle" id="t4dTable">
        <thead>
          <tr>
            <th>Date</th>
            <th>Wk</th>
            <th>Rot</th>
            <th>TC</th>
            <th>Team</th>
            <th>MRT</th>
            <th>One Loss</th>
            <th>Two Loss</th>
            <th>Type</th>
            <th>Streak</th>
            <th>Bucket</th>
            <th>TV</th>
            <th>T24</th>
            <th>Role</th>
            <th>Line</th>
            <th>Avg Line</th>
            <th>Avg LDiff</th>
            <th>YTD</th>
            <th>PCT</th>
            <th>SU</th>
            <th>ATS</th>
            <th>OU</th>
            <th class="t4d-col-actions">Actions</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
</div>

<div id="t4dContextMenu" hidden>
  <button type="button" data-t4d-ctx="edit">Edit row</button>
  <button type="button" data-t4d-ctx="edit-role">Edit role</button>
  <button type="button" data-t4d-ctx="delete">Delete</button>
  <button type="button" data-t4d-ctx="copy-team">Copy team</button>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
  window.Twominutes4dConfig = {
    datatableUrl: @json(url('/api/v1/twominutes-4d/datatable')),
    importUrl: @json(url('/api/v1/twominutes-4d/import')),
    metaUrl: @json(url('/api/v1/twominutes-4d/meta')),
    teamsUrl: @json(url('/api/v1/twominutes-4d/teams')),
    top24Url: @json(url('/api/v1/twominutes-4d/top24')),
    bananaSplitsUrl: @json(url('/api/v1/twominutes-4d/banana-splits')),
    gradeUrl: @json(url('/api/v1/twominutes-4d/grade')),
    storeUrl: @json(url('/api/v1/twominutes-4d/records')),
    roleUpdateUrl: @json(url('/api/v1/twominutes-4d')),
    csrfToken: @json(csrf_token()),
  };
</script>
<script src="{{ asset('js/modules/twominutes-4d/admin-board.js') }}?v=12"></script>
@endpush
