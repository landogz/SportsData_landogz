@extends('auth.layouts')

@section('content')
@php
  $page = $page ?? ['sport' => 'nba', 'dates' => [], 'total' => 0];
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
    min-height:40px;border:1px solid #d0d5dd;border-radius:10px;padding:.45rem .75rem;
    font-weight:600;color:#0b2545;background:#f8fafc;
  }
  .t4d-btn{
    appearance:none;border:0;border-radius:10px;min-height:40px;padding:.5rem 1rem;
    font-weight:700;font-size:.88rem;cursor:pointer;white-space:nowrap;
  }
  .t4d-btn:disabled{opacity:.55;cursor:not-allowed}
  .t4d-btn-primary{background:#ff6b2c;color:#fff}
  .t4d-btn-dark{background:#0b2545;color:#fff}
  .t4d-btn-ghost{background:#f1f5f9;color:#0b2545;border:1px solid #e2e8f0}
  .t4d-tabs{display:flex;gap:.4rem;flex-wrap:wrap;margin-bottom:.85rem}
  .t4d-tab{
    appearance:none;border:1px solid #e2e8f0;background:#f8fafc;color:#475569;
    border-radius:999px;padding:.4rem .9rem;font-size:.8rem;font-weight:700;cursor:pointer;
  }
  .t4d-tab.active{background:#0b2545;border-color:#0b2545;color:#fff}
  .t4d-meta{font-size:.9rem;color:#64748b;margin:0}
  .t4d-meta strong{color:#0b2545}
  .t4d-table-wrap{overflow:auto;-webkit-overflow-scrolling:touch}
  #t4dTable{width:100%!important;font-size:12px}
  #t4dTable th,#t4dTable td{white-space:nowrap;vertical-align:middle}
  #t4dTable .t4d-role-btn{
    appearance:none;border:1px solid #d0d5dd;background:#f8fafc;color:#0b2545;
    border-radius:8px;min-height:36px;max-width:220px;padding:.35rem .65rem;
    font-size:12px;font-weight:600;text-align:left;cursor:pointer;
    white-space:nowrap;overflow:hidden;text-overflow:ellipsis;
  }
  #t4dTable .t4d-role-btn:hover,#t4dTable .t4d-role-btn:focus{
    border-color:#ff6b2c;background:#fff7f2;outline:none;
  }
  #t4dTable .t4d-role-btn.is-empty{color:#94a3b8;font-style:italic;}
  #t4dContextMenu{
    position:fixed;z-index:2000;min-width:160px;display:none;
    background:#fff;border:1px solid #e5e7eb;border-radius:10px;
    box-shadow:0 10px 30px rgba(0,0,0,.16);padding:.35rem;
  }
  #t4dContextMenu button{
    display:block;width:100%;text-align:left;border:0;background:transparent;
    padding:.45rem .65rem;border-radius:8px;font-size:.85rem;font-weight:600;color:#0b2545;cursor:pointer;
  }
  #t4dContextMenu button:hover{background:#f1f5f9}
  @media (max-width:560px){
    .t4d-field{flex:1 1 100%}
    .t4d-btn{width:100%}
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
      Daily TXT / Excel import → DataTables. Click <strong>Role</strong> (or right-click → Edit role) to polish the middle connection text.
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
  data-csrf="{{ csrf_token() }}"
>
  <div class="t4d-card">
    <div class="t4d-title">Import daily feed</div>
    <div class="t4d-toolbar">
      <div class="t4d-field">
        <label for="t4d-sport">Sport</label>
        <select id="t4d-sport" data-t4d-sport>
          <option value="nba" selected>NBA</option>
          <option value="cbb">CBB</option>
          <option value="nfl">NFL</option>
          <option value="cfb">CFB</option>
        </select>
      </div>
      <div class="t4d-field" style="flex:2 1 220px;">
        <label for="t4d-file">2Mins file (.txt / .csv / .xlsx)</label>
        <input type="file" id="t4d-file" data-t4d-file accept=".txt,.tsv,.csv,.xlsx,.xls,text/plain,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-excel">
      </div>
      <button type="button" class="t4d-btn t4d-btn-primary" data-t4d-import>Import</button>
    </div>
    <p class="t4d-meta mt-3" data-t4d-meta>
      Loaded rows: <strong>{{ (int) ($page['total'] ?? 0) }}</strong>
    </p>
  </div>

  <div class="t4d-card">
    <div class="t4d-title">Board</div>
    <div class="t4d-tabs">
      <button type="button" class="t4d-tab active" data-t4d-view="raw">Raw import</button>
      <button type="button" class="t4d-tab" data-t4d-view="premium">Premium view</button>
    </div>
    <div class="t4d-toolbar mb-3">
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
            <th>Rot</th>
            <th>TC</th>
            <th>Team</th>
            <th>MRT</th>
            <th>Streak</th>
            <th>Role</th>
            <th>Current Line</th>
            <th>AVG Line</th>
            <th>AVG LD</th>
            <th>This Year</th>
            <th>Overall</th>
            <th>PCT</th>
            <th>Crit#</th>
            <th>Criteria Code</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
</div>

<div id="t4dContextMenu" hidden>
  <button type="button" data-t4d-ctx="edit-role">Edit role</button>
  <button type="button" data-t4d-ctx="copy-role">Copy role</button>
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
    roleUpdateUrl: @json(url('/api/v1/twominutes-4d')),
    csrfToken: @json(csrf_token()),
  };
</script>
<script src="{{ asset('js/modules/twominutes-4d/admin-board.js') }}?v=4"></script>
@endpush
