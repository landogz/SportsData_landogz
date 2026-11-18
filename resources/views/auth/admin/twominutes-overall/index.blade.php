@extends('auth.layouts')

@section('content')

<style>
  .tmo-page{
    --tmo-ink:#0f172a;--tmo-muted:#64748b;--tmo-line:#e2e8f0;--tmo-soft:#f1f5f9;
    --tmo-primary:#2563eb;--tmo-primary-hover:#1d4ed8;
    --tmo-ok:#059669;--tmo-danger:#dc2626;
  }
  #main .admin-page-header.is-light{
    background:#fff !important;color:var(--tmo-ink) !important;
    border-left:0 !important;border-bottom:1px solid var(--tmo-line) !important;
    border-radius:0 !important;box-shadow:0 1px 2px rgba(15,23,42,.04) !important;
    margin-bottom:1rem !important;padding:1.1rem 0 !important;
  }
  #main .admin-page-header.is-light h1{color:var(--tmo-ink) !important;font-weight:800 !important}
  #main .admin-page-header.is-light .breadcrumb-item a{color:var(--tmo-muted) !important}
  #main .admin-page-header.is-light .breadcrumb-item a:hover{color:var(--tmo-primary) !important}
  #main .admin-page-header.is-light .breadcrumb-item.active{color:var(--tmo-ink) !important}
  #main .admin-page-header.is-light .breadcrumb-item + .breadcrumb-item::before{color:#cbd5e1 !important}
  #main .admin-page-header.is-light .admin-page-header-sub{color:var(--tmo-muted) !important;opacity:1 !important}

  .tmo-wrap{padding-bottom:2.5rem;background:#f8fafc;margin:-1rem -0.75rem 0;padding:0 .75rem 2.5rem}
  @media (min-width:768px){.tmo-wrap{margin:-1rem -1.5rem 0;padding:0 1.5rem 2.5rem}}

  .tmo-card{
    background:#fff;border:1px solid var(--tmo-line);border-radius:16px;
    box-shadow:0 1px 3px rgba(15,23,42,.06);overflow:hidden;min-width:0;
  }
  .tmo-toolbar{
    display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:.75rem;
    padding:1rem 1.15rem;border-bottom:1px solid var(--tmo-line);
  }
  .tmo-toolbar h2{margin:0;font-size:.95rem;font-weight:800;color:var(--tmo-ink)}
  .tmo-toolbar-note{margin:.15rem 0 0;font-size:.78rem;color:var(--tmo-muted)}
  .tmo-toolbar-actions{display:flex;flex-wrap:wrap;align-items:center;gap:.45rem;margin-left:auto}
  .tmo-filters{
    display:flex;flex-wrap:wrap;align-items:flex-end;gap:.65rem .75rem;
    padding:.85rem 1.15rem;border-bottom:1px solid var(--tmo-line);background:#fafbfc;
  }
  .tmo-field{display:flex;flex-direction:column;gap:.25rem;min-width:0}
  .tmo-field-label{font-size:.72rem;font-weight:600;color:var(--tmo-muted)}
  .tmo-field .form-select,.tmo-field .form-control{min-height:38px;font-size:.84rem;border-radius:8px}
  .tmo-kpis{
    display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:.65rem;
    padding:.85rem 1.15rem;border-bottom:1px solid var(--tmo-line);
  }
  @media (min-width:768px){.tmo-kpis{grid-template-columns:repeat(4,minmax(0,1fr));gap:1rem}}
  .tmo-kpi{
    padding:.55rem .65rem;border:1px solid var(--tmo-line);border-radius:10px;background:#fff;min-width:0;
  }
  .tmo-kpi-label{
    display:block;font-size:11px;font-weight:600;letter-spacing:.06em;text-transform:uppercase;color:#64748b;
  }
  .tmo-kpi-value{
    display:block;margin-top:.2rem;font-size:1.2rem;font-weight:800;color:var(--tmo-ink);
    font-variant-numeric:tabular-nums;
  }
  .tmo-kpi-value.is-up{color:var(--tmo-ok)}
  .tmo-kpi-value.is-down{color:var(--tmo-danger)}
  .tmo-default-badge{
    display:inline-flex;align-items:center;gap:.35rem;margin-top:.35rem;padding:.15rem .5rem;
    border-radius:999px;background:#eff6ff;border:1px solid #bfdbfe;color:#1d4ed8;
    font-size:.68rem;font-weight:700;
  }

  .tmo-page .btn{
    border-radius:10px;font-weight:600;font-size:.82rem;min-height:40px;
    display:inline-flex;align-items:center;justify-content:center;gap:.35rem;
  }
  .tmo-page .btn-primary{background:var(--tmo-primary);border-color:var(--tmo-primary)}
  .tmo-page .btn-primary:hover{background:var(--tmo-primary-hover);border-color:var(--tmo-primary-hover)}
  .tmo-page .btn-outline-secondary{border-color:var(--tmo-line);background:#fff;color:var(--tmo-ink)}
  .tmo-page .btn-outline-secondary:hover{background:var(--tmo-soft)}

  .tmo-grid-scroll{overflow:auto;-webkit-overflow-scrolling:touch}
  #tmoLedgerTable{width:100%!important;font-size:13px;margin-bottom:0}
  #tmoLedgerTable thead th{
    background:#f8fafc;border-bottom-color:var(--tmo-line);
    font-size:11px;font-weight:600;letter-spacing:.06em;text-transform:uppercase;
    color:#64748b;white-space:nowrap;padding:.55rem .65rem;
  }
  #tmoLedgerTable th.tmo-num,#tmoLedgerTable td.tmo-num{text-align:right;font-variant-numeric:tabular-nums}
  #tmoLedgerTable td{border-color:#eef2f6;vertical-align:middle;padding:.55rem .65rem;white-space:nowrap}
  #tmoLedgerTable td.tmo-sport-cell{white-space:normal}
  .tmo-sport-pill{
    display:inline-flex;align-items:center;gap:.35rem;padding:.2rem .55rem;border-radius:999px;
    background:#f8fafc;border:1px solid var(--tmo-line);font-size:.74rem;font-weight:700;color:#334155;
  }
  .tmo-sport-pill.is-default{background:#eff6ff;border-color:#bfdbfe;color:#1d4ed8}
  .tmo-type-pill{
    display:inline-flex;align-items:center;padding:.2rem .55rem;border-radius:999px;
    background:#f8fafc;border:1px solid var(--tmo-line);font-size:.74rem;font-weight:700;color:#334155;
    letter-spacing:.04em;
  }
  .tmo-type-pill.is-ats{background:#eff6ff;border-color:#bfdbfe;color:#1d4ed8}
  .tmo-type-pill.is-ou{background:#f0fdf4;border-color:#bbf7d0;color:#15803d}
  .tmo-type-pill.is-su{background:#fff7ed;border-color:#fed7aa;color:#c2410c}
  .tmo-profit.is-up{color:var(--tmo-ok);font-weight:700}
  .tmo-profit.is-down{color:var(--tmo-danger);font-weight:700}
  .tmo-actions{display:flex;gap:.15rem;justify-content:flex-end;align-items:center}
  .tmo-icon-btn{
    appearance:none;border:0;background:transparent;color:#64748b;
    width:32px;height:32px;border-radius:6px;display:grid;place-items:center;cursor:pointer;padding:0;
  }
  .tmo-icon-btn:hover{background:#f1f5f9;color:#0f172a}
  .tmo-icon-btn.is-danger:hover{background:#fff1f2;color:#e11d48}
  .tmo-empty{padding:2rem 1rem;text-align:center;color:var(--tmo-muted);font-size:.86rem}
  .tmo-grid-filter-host .dataTables_filter{margin:0!important}
  .tmo-grid-filter-host .dataTables_filter label{
    margin:0;display:flex;align-items:center;gap:.4rem;font-size:.78rem;font-weight:600;color:var(--tmo-muted);
  }
  .tmo-grid-filter-host .dataTables_filter input{margin:0!important;min-width:180px;min-height:38px;border-radius:8px}
  #tmoLedgerTable_wrapper .dataTables_filter{display:none}
  #tmoLedgerTable_wrapper .dataTables_length{padding:.65rem 1.15rem 0}
  #tmoLedgerTable_wrapper .dataTables_length label{
    display:inline-flex;align-items:center;gap:.45rem;margin:0;padding:0;
    background:transparent!important;background-color:transparent!important;border:0;
    font-size:.78rem;font-weight:600;color:#64748b;white-space:nowrap;
  }
  #tmoLedgerTable_wrapper .dataTables_length select{
    width:auto;min-width:4.25rem;margin:0;padding:.25rem 1.65rem .25rem .55rem;
    border:1px solid var(--tmo-line);border-radius:8px;
    background:#fff!important;background-color:#fff!important;
    font-size:.84rem;font-weight:600;color:var(--tmo-ink);min-height:38px;box-shadow:none;
  }
  #tmoLedgerTable_wrapper .dataTables_length select:focus{
    outline:0;border-color:var(--tmo-primary);box-shadow:0 0 0 3px rgba(37,99,235,.14);
  }
  #tmoLedgerTable_wrapper .dataTables_info{padding:.65rem 1.15rem .25rem;font-size:.78rem;color:var(--tmo-muted);font-weight:600}
  #tmoLedgerTable_wrapper .dataTables_paginate{
    display:flex;flex-wrap:wrap;gap:.25rem;justify-content:flex-end;
    padding:.35rem 1.15rem .85rem;
  }
  #tmoLedgerTable_wrapper .dataTables_paginate .paginate_button{
    display:inline-flex!important;align-items:center;justify-content:center;
    min-width:36px;min-height:36px;padding:.25rem .55rem!important;margin:0!important;
    border:1px solid var(--tmo-line)!important;border-radius:8px!important;
    background:#fff!important;color:#64748b!important;font-size:.82rem!important;font-weight:600;
  }
  #tmoLedgerTable_wrapper .dataTables_paginate .paginate_button.current{
    background:var(--tmo-primary)!important;border-color:var(--tmo-primary)!important;color:#fff!important;
  }
  #tmoLedgerTable_wrapper .dataTables_paginate .paginate_button:hover:not(.disabled):not(.current){
    background:var(--tmo-soft)!important;color:var(--tmo-ink)!important;border-color:#cbd5e1!important;
  }
  #tmoLedgerTable_wrapper .dataTables_paginate .paginate_button.disabled{opacity:.45}
  .tmo-modal-grid{display:grid;grid-template-columns:1fr;gap:.75rem}
  @media (min-width:640px){.tmo-modal-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
  .tmo-modal-grid .span-2{grid-column:1/-1}
  .tmo-sport-radios{display:flex;flex-wrap:wrap;gap:.45rem .65rem}
  .tmo-sport-radios .form-check{margin:0;min-height:44px;display:flex;align-items:center}
  .tmo-context{
    position:fixed;z-index:2000;min-width:200px;background:#fff;border:1px solid var(--tmo-line);
    border-radius:12px;box-shadow:0 16px 34px rgba(15,23,42,.18);padding:.35rem;
  }
  .tmo-context-item{
    display:block;width:100%;text-align:left;border:0;background:transparent;padding:.6rem .7rem;
    border-radius:9px;font-size:.85rem;font-weight:600;color:#374151;min-height:44px;cursor:pointer;
  }
  .tmo-context-item:hover{background:var(--tmo-soft)}
  .tmo-context-item.is-danger{color:var(--tmo-danger)}
  body.tmo-busy .tmo-page button,
  body.tmo-busy .tmo-page select,
  body.tmo-busy .tmo-page .form-control{pointer-events:none;opacity:.75}
  @media (max-width:767px){
    .tmo-toolbar-actions{width:100%;justify-content:stretch}
    .tmo-grid-filter-host{width:100%}
    .tmo-grid-filter-host .dataTables_filter,.tmo-grid-filter-host .dataTables_filter label{width:100%}
    .tmo-grid-filter-host .dataTables_filter input{width:100%;min-width:0}
    .tmo-filters .tmo-field{flex:1 1 100%}
    .tmo-filters .tmo-field.tmo-field-compact{flex:1 1 calc(50% - .375rem)}
  }
  @media (max-width:991px){
    .tmo-page .btn,.tmo-page .form-control,.tmo-page .form-select,.tmo-icon-btn{min-height:44px}
    .tmo-icon-btn{width:44px;height:44px}
  }
</style>

@include('auth.partials.admin-page-header', [
  'title' => '2 Minutes Overall',
  'subtitle' => 'Golden win-loss ledger — search, verify and audit every league report.',
  'variant' => 'light',
  'crumbs' => [
    ['label' => 'Dashboard', 'url' => route('dashboard')],
    ['label' => '2 Minutes Overall'],
  ],
])

<div class="tmo-wrap tmo-page" id="tmoApp" aria-live="polite">
  <div class="tmo-card">
    <div class="tmo-toolbar">
      <div>
        <h2 id="tmo-ledger-label">Ledger</h2>
        <p class="tmo-toolbar-note">Newest dates first · edits are audited</p>
      </div>
      <div class="tmo-toolbar-actions">
        <div id="tmoFilterHost" class="tmo-grid-filter-host" aria-label="Search ledger"></div>
        <a href="{{ route('twomins-admin.index') }}" class="btn btn-sm btn-outline-secondary">
          <i class="bi bi-sliders" aria-hidden="true"></i> Board admin
        </a>
        <button type="button" class="btn btn-sm btn-outline-secondary" id="tmoDefaultOpen">
          <i class="bi bi-star" aria-hidden="true"></i> Default sport
        </button>
        <button type="button" class="btn btn-sm btn-primary" id="tmoAddOpen">
          <i class="bi bi-plus-lg" aria-hidden="true"></i> Add report
        </button>
      </div>
    </div>

    <div class="tmo-filters">
      <div class="tmo-field tmo-field-compact">
        <label class="tmo-field-label" for="tmoFilterSport">Sport</label>
        <select class="form-select form-select-sm" id="tmoFilterSport">
          <option value="all">All leagues</option>
          @foreach($sports as $sport)
            <option value="{{ $sport }}">{{ $sport }}</option>
          @endforeach
        </select>
      </div>
      <div class="tmo-field tmo-field-compact">
        <label class="tmo-field-label" for="tmoFilterType">Type</label>
        <select class="form-select form-select-sm" id="tmoFilterType">
          <option value="all">All types</option>
          @foreach($types as $type)
            <option value="{{ $type }}">{{ $type }}</option>
          @endforeach
        </select>
      </div>
      <div class="tmo-field tmo-field-compact">
        <label class="tmo-field-label" for="tmoFilterSeason">Season</label>
        <select class="form-select form-select-sm" id="tmoFilterSeason">
          <option value="">All seasons</option>
        </select>
      </div>
      <div class="tmo-field">
        <span class="tmo-field-label">Default sport</span>
        <span class="tmo-default-badge" id="tmoDefaultBadge">
          <i class="bi bi-star-fill" aria-hidden="true"></i>
          <span id="tmoDefaultLabel">Overall</span>
        </span>
      </div>
    </div>

    <div class="tmo-kpis" id="tmoKpis" aria-label="Ledger summary"></div>

    <div class="tmo-grid-scroll">
      <table class="table table-hover align-middle mb-0" id="tmoLedgerTable" aria-labelledby="tmo-ledger-label">
        <thead>
          <tr>
            <th>Date</th>
            <th class="tmo-num">Win</th>
            <th class="tmo-num">Loss</th>
            <th class="tmo-num">Profit</th>
            <th>Sport</th>
            <th>Type</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody id="tmoLedgerBody"></tbody>
      </table>
    </div>
  </div>
</div>

{{-- Add report --}}
<div class="modal fade tmo-page" id="tmoAddModal" tabindex="-1" aria-labelledby="tmoAddTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="tmoAddTitle">Add ledger report</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="tmoAddForm">
        <div class="modal-body">
          <div class="tmo-modal-grid">
            <div class="tmo-field">
              <label class="tmo-field-label" for="tmoAddDate">Date</label>
              <input type="date" class="form-control" id="tmoAddDate" required>
            </div>
            <div class="tmo-field">
              <label class="tmo-field-label" for="tmoAddSport">Sport</label>
              <select class="form-select" id="tmoAddSport" required>
                <option value="">Select sport</option>
                @foreach($sports as $sport)
                  <option value="{{ $sport }}">{{ $sport }}</option>
                @endforeach
              </select>
            </div>
            <div class="tmo-field">
              <label class="tmo-field-label" for="tmoAddType">Type</label>
              <select class="form-select" id="tmoAddType" required>
                @foreach($types as $type)
                  <option value="{{ $type }}" @selected($type === 'ATS')>{{ $type }}</option>
                @endforeach
              </select>
            </div>
            <div class="tmo-field">
              <label class="tmo-field-label" for="tmoAddWin">Win</label>
              <input type="number" class="form-control" id="tmoAddWin" min="0" step="1" required>
            </div>
            <div class="tmo-field">
              <label class="tmo-field-label" for="tmoAddLoss">Loss</label>
              <input type="number" class="form-control" id="tmoAddLoss" min="0" step="1" required>
            </div>
            <div class="tmo-field span-2">
              <label class="tmo-field-label" for="tmoAddProfit">Profit</label>
              <input type="number" class="form-control" id="tmoAddProfit" step="1" required>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary" id="tmoAddSubmit">Save report</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- Edit report --}}
<div class="modal fade tmo-page" id="tmoEditModal" tabindex="-1" aria-labelledby="tmoEditTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="tmoEditTitle">Edit ledger report</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="tmoEditForm">
        <input type="hidden" id="tmoEditId">
        <div class="modal-body">
          <div class="tmo-modal-grid">
            <div class="tmo-field">
              <label class="tmo-field-label" for="tmoEditDate">Date</label>
              <input type="date" class="form-control" id="tmoEditDate" required>
            </div>
            <div class="tmo-field">
              <label class="tmo-field-label" for="tmoEditSport">Sport</label>
              <select class="form-select" id="tmoEditSport" required>
                @foreach($sports as $sport)
                  <option value="{{ $sport }}">{{ $sport }}</option>
                @endforeach
              </select>
            </div>
            <div class="tmo-field">
              <label class="tmo-field-label" for="tmoEditType">Type</label>
              <select class="form-select" id="tmoEditType" required>
                @foreach($types as $type)
                  <option value="{{ $type }}">{{ $type }}</option>
                @endforeach
              </select>
            </div>
            <div class="tmo-field">
              <label class="tmo-field-label" for="tmoEditWin">Win</label>
              <input type="number" class="form-control" id="tmoEditWin" min="0" step="1" required>
            </div>
            <div class="tmo-field">
              <label class="tmo-field-label" for="tmoEditLoss">Loss</label>
              <input type="number" class="form-control" id="tmoEditLoss" min="0" step="1" required>
            </div>
            <div class="tmo-field span-2">
              <label class="tmo-field-label" for="tmoEditProfit">Profit</label>
              <input type="number" class="form-control" id="tmoEditProfit" step="1" required>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary" id="tmoEditSubmit">Update report</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- Default sport --}}
<div class="modal fade tmo-page" id="tmoDefaultModal" tabindex="-1" aria-labelledby="tmoDefaultTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="tmoDefaultTitle">Default sport</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="tmoDefaultForm">
        <div class="modal-body">
          <p class="text-muted small mb-3">Which league should the lobby KPI spotlight by default?</p>
          <div class="tmo-sport-radios">
            <div class="form-check">
              <input class="form-check-input" type="radio" name="default_sport" id="tmoDefaultAll" value="all">
              <label class="form-check-label" for="tmoDefaultAll">Overall (all leagues)</label>
            </div>
            @foreach($sports as $sport)
              <div class="form-check">
                <input class="form-check-input" type="radio" name="default_sport" id="tmoDefault{{ $sport }}" value="{{ $sport }}">
                <label class="form-check-label" for="tmoDefault{{ $sport }}">{{ $sport }}</label>
              </div>
            @endforeach
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary" id="tmoDefaultSubmit">Save default</button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios@1.7.7/dist/axios.min.js"></script>
<script>
  window.twoMinutesOverallConfig = {
    apiBase: '/api/v1/twominutes-overall',
    payload: @json($payload),
    csrfToken: @json(csrf_token()),
  };
</script>
<script src="{{ asset('js/modules/twominutes-overall/twominutes-overall.js') }}?v=3"></script>
@endpush
