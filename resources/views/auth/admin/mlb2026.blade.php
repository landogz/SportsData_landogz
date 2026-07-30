@extends('auth.layouts')

@section('content')
@if (session('status'))
    <div class="alert alert-success alert-dismissible fade show mx-3 mt-2" role="alert">
        {{ session('status') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />

<style>
    .mlb-stat-card {
        background: #fff;
        border-radius: 12px;
        padding: 18px 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,.05);
        border: 1px solid #eef0f3;
    }
    .mlb-stat-card .label {
        font-size: 12px;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: .5px;
        margin-bottom: 6px;
    }
    .mlb-stat-card .value {
        font-size: 26px;
        font-weight: 700;
        color: #2c3e50;
    }
    .mlb-stat-card .sub {
        font-size: 12px;
        color: #868e96;
        margin-top: 4px;
    }
    .mlb-card {
        background: #fff;
        border-radius: 12px;
        border: 1px solid #eef0f3;
        box-shadow: 0 2px 10px rgba(0,0,0,.05);
        margin-bottom: 20px;
        overflow: hidden;
    }
    .mlb-card.mlb-card-overflow-visible {
        overflow: visible;
    }
    .mlb-card-header {
        padding: 14px 18px;
        border-bottom: 1px solid #eef0f3;
        background: linear-gradient(135deg,#f8f9fa 0%,#eef0f3 100%);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .mlb-card-header h5 { margin: 0; font-weight: 700; color: #2c3e50; font-size: 15px; }
    .mlb-pill {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 10px;
        font-size: 11px;
        font-weight: 600;
        background: #e9ecef;
        color: #495057;
    }
    .mlb-pill.good { background: #d3f9d8; color: #2b8a3e; }
    .mlb-pill.bad  { background: #ffe3e3; color: #c92a2a; }
    .mlb-pill.misc { background: #e9ecef; color: #495057; }
    .mlb-table { width: 100%; border-collapse: collapse; }
    .mlb-table th, .mlb-table td {
        padding: 8px 12px;
        border-bottom: 1px solid #f1f3f5;
        font-size: 13px;
        text-align: center;
    }
    .mlb-table th {
        background: #f8f9fa;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: .5px;
        color: #6c757d;
    }
    .mlb-table td.team { text-align: left; white-space: nowrap; }
    .mlb-table td.team img { height: 22px; margin-right: 6px; vertical-align: middle; }
    .mlb-empty { padding: 24px; text-align: center; color: #adb5bd; }
    .mlb-actions .btn { margin-right: 6px; }
    .conv-badge {
        display: inline-block;
        min-width: 32px;
        padding: 2px 8px;
        border-radius: 12px;
        font-weight: 700;
        color: #fff;
        background: #868e96;
        font-size: 12px;
    }
    .conv-badge.pos { background: #2b8a3e; }
    .conv-badge.neg { background: #c92a2a; }
    .conv-badge.strong { background: #1864ab; }
    .date-picker-form {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .mlb-table-scroll {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    .mlb-table.mlb-table-compact th,
    .mlb-table.mlb-table-compact td {
        font-size: 11px;
        padding: 4px 6px;
        white-space: nowrap;
    }
    .mlb-table.mlb-table-compact th {
        position: relative;
    }
    .mlb-stat-hint { font-size: 11px; color: #868e96; }
    .mlb-admin-tabs {
        background: #fff;
        border: 1px solid #eef0f3;
        border-bottom: 0;
        border-radius: 10px 10px 0 0;
        padding: 0.5rem 0.5rem 0;
        margin-bottom: 0;
        flex-wrap: nowrap;
    }
    .mlb-admin-tabs .nav-item { margin: 0 0.1rem; }
    .mlb-admin-tabs .nav-link {
        color: #6c757d;
        font-weight: 600;
        font-size: 0.9rem;
        border: 1px solid transparent;
        border-radius: 8px 8px 0 0;
        white-space: nowrap;
        padding: 0.5rem 0.75rem;
    }
    .mlb-admin-tabs .nav-link:hover { color: #2c3e50; }
    .mlb-admin-tabs .nav-link.active {
        color: #2c3e50;
        background: #f8f9fa;
        border-color: #dee2e6 #dee2e6 #f8f9fa;
    }
    .mlb-tab-content-wrap {
        background: #fff;
        border: 1px solid #eef0f3;
        border-radius: 0 0 10px 10px;
        padding: 1rem 1.25rem 1.5rem;
        margin-bottom: 0;
    }
    .mlb-tab-content-wrap .tab-pane > .mlb-card:last-child { margin-bottom: 0; }
    @media (max-width: 575px) {
        .mlb-admin-tabs { overflow-x: auto; -webkit-overflow-scrolling: touch; }
    }

    /* Win-Loss header panel */
    .mlb-wl-header-panel{
        background:linear-gradient(180deg,#1a1a1a 0%,#0d0d0d 100%);
        border:1px solid #333;
        border-radius:10px;
        padding:14px 18px;
        margin-bottom:16px;
        display:flex;
        flex-wrap:wrap;
        align-items:center;
        gap:12px 20px;
    }
    .mlb-wl-header-title{
        font-family:'Barlow Condensed',sans-serif;
        font-size:13px;
        font-weight:700;
        letter-spacing:.6px;
        text-transform:uppercase;
        color:#FFD54F;
        margin-right:8px;
    }
    .mlb-wl-windows{display:flex;flex-wrap:wrap;gap:10px;flex:1;min-width:0}
    .mlb-wl-window{
        background:#111;
        border:1px solid #444;
        border-radius:8px;
        padding:8px 12px;
        min-width:100px;
        text-align:center;
    }
    .mlb-wl-window--pnl{border-color:#FFD54F}
    .mlb-wl-label{font-size:10px;color:#aaa;text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px}
    .mlb-wl-pair{display:flex;gap:6px;justify-content:center}
    .mlb-wl-w,.mlb-wl-l{
        flex:1;
        padding:4px 8px;
        border-radius:4px;
        font-weight:700;
        font-size:15px;
        font-family:'Barlow Condensed',sans-serif;
    }
    .mlb-wl-w{background:#2E7D32;color:#fff}
    .mlb-wl-l{background:#C62828;color:#fff}
    .mlb-wl-window--manual{border-color:#FFD54F;box-shadow:0 0 0 1px rgba(255,213,79,.25)}
    .mlb-wl-panel-body{flex:1;min-width:min(100%,520px)}
    .mlb-wl-tabs{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:10px}
    .mlb-wl-tabs button{
        padding:6px 14px;border:1px solid #555;border-radius:999px;background:#111;
        color:#ccc;font-size:11px;font-weight:700;font-family:'Barlow Condensed',sans-serif;
        letter-spacing:.4px;cursor:pointer;min-height:34px;
    }
    .mlb-wl-tabs button.active{background:#FFD54F;color:#111;border-color:#FFD54F}
    .mlb-wl-pnl-val{color:#FFD54F;font-weight:700;font-size:14px;font-family:'Barlow Condensed',sans-serif;margin-top:4px}
    .mlb-wl-edit-btn{border-color:#FFD54F!important;color:#FFD54F!important}
    .mlb-wl-edit-btn:hover{background:#FFD54F!important;color:#111!important}
    .wl-modal-grid{display:grid;gap:10px;text-align:left}
    .wl-modal-row{display:grid;grid-template-columns:72px 1fr 1fr 1fr;gap:8px;align-items:center}
    .wl-modal-row--pnl{grid-template-columns:72px 1fr 1fr 1fr}
    .wl-modal-row label{font-size:11px;font-weight:700;color:#555;margin:0}
    .wl-modal-row input{width:100%;padding:6px 8px;border:1px solid #ccc;border-radius:6px;font-size:13px}
    @media (max-width:480px){.wl-modal-row{grid-template-columns:1fr 1fr;}.wl-modal-row label{grid-column:1/-1}}
    .mlb-admin-grid-card .mlb-card-header{background:#f5f0ea}
    .mlb-grid-form-row td{vertical-align:middle}
    .mlb-grid-form-row input,.mlb-grid-form-row select{font-size:12px}
    .mlb-issue-panel{
        background:#faf8f5;
        border:1px solid #e8e0d6;
        border-radius:8px;
        padding:12px 14px;
        margin-top:12px;
    }
    .mlb-issue-panel h6{font-weight:700;color:#7B4A2D;margin-bottom:10px}
    .mlb-grid-override-panel{
        background:#faf8f5;
        border:1px solid #e8e0d6;
        border-radius:8px;
        padding:12px 14px;
    }
    .mlb-grid-override-panel h6{font-weight:700;color:#7B4A2D}
    .mlb-ctx-menu{
        position:fixed;
        z-index:1050;
        display:none;
        min-width:140px;
        background:#fff;
        border:1px solid #dee2e6;
        border-radius:6px;
        box-shadow:0 4px 16px rgba(0,0,0,.12);
        padding:4px 0;
    }
    .mlb-ctx-menu button{
        display:block;width:100%;text-align:left;border:0;background:transparent;
        padding:8px 14px;font-size:13px;
    }
    .mlb-ctx-menu button:hover{background:#f8f9fa}
    @media (max-width:768px){
        .mlb-wl-windows{width:100%}
        .mlb-wl-window{flex:1;min-width:calc(50% - 8px)}
    }
</style>

@include('auth.partials.admin-page-header', [
  'title' => 'MLB 2026 Admin',
  'crumbs' => [
    ['label' => 'Dashboard', 'url' => route('dashboard')],
    ['label' => 'MLB 2026 Admin'],
  ],
  'subtitle' => 'Season stats, ATS boards, and admin tools for MLB 2026.',
])

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="mb-0" style="font-weight:700;color:#2c3e50;">
                <i class="fas fa-baseball-ball me-2" style="color:#f28500;"></i>
                MLB 2026 — Admin Dashboard
            </h2>
            <small class="text-muted">Schedule, stats, and qualifier health for the 2026 season.</small>
        </div>
        <div class="mlb-actions">
            <button type="button" id="mlb2026-scrape-btn" class="btn btn-outline-primary btn-sm" title="Pulls the 2026 schedule from the MLB Stats API (can take 30+ seconds)">
                <i class="fas fa-cloud-download-alt me-1"></i> Scrape Schedule
            </button>
            <button type="button" id="mlb2026-requalify-btn" class="btn btn-outline-success btn-sm" title="Re-runs the engine for the selected day when the date range is a single day; past days include final games. Otherwise requalifies calendar today.">
                <i class="fas fa-sync me-1"></i> {{ $from === $to ? 'Requalify this day' : 'Requalify today' }}
            </button>
            <a href="{{ route('mlb2026.index') }}" target="_blank" class="btn btn-outline-dark btn-sm">
                <i class="fas fa-external-link-alt me-1"></i> View Public Page
            </a>
            <a href="{{ route('mlb2026.teams') }}" target="_blank" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-users me-1"></i> 30-team audit
            </a>
            <a href="{{ route('mlb2026.qualifications') }}" target="_blank" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-id-card me-1"></i> Qualifications
            </a>
        </div>
    </div>

    {{-- Win-Loss Panel — Admin Grid (CH-2 / Mjr + Rolan) --}}
    <div class="mlb-wl-header-panel" id="mlbWlHeaderPanel" aria-label="Win-Loss panel">
        <span class="mlb-wl-header-title"><i class="fas fa-chart-bar me-1"></i> Win-Loss Panel</span>
        <div class="mlb-wl-panel-body">
            <div class="mlb-wl-tabs" id="mlbWlPanelTabs" role="tablist">
                <button type="button" class="active" data-wl-tab="today" id="mlbWlTabToday">Today</button>
                <button type="button" data-wl-tab="yesterday" id="mlbWlTabYesterday">Y&rsquo;Day</button>
            </div>
            <div class="mlb-wl-windows" id="mlbWlWindows">
                <div class="mlb-wl-window" data-wl-period="daily">
                    <div class="mlb-wl-label">Daily</div>
                    <div class="mlb-wl-pair">
                        <span class="mlb-wl-w" id="wlPanelDailyW">{{ (int) ($wlPanel['daily']['w'] ?? 0) }}</span>
                        <span class="mlb-wl-l" id="wlPanelDailyL">{{ (int) ($wlPanel['daily']['l'] ?? 0) }}</span>
                    </div>
                </div>
                <div class="mlb-wl-window" data-wl-period="weekly">
                    <div class="mlb-wl-label">Weekly</div>
                    <div class="mlb-wl-pair">
                        <span class="mlb-wl-w" id="wlPanelWeeklyW">{{ (int) ($wlPanel['weekly']['w'] ?? 0) }}</span>
                        <span class="mlb-wl-l" id="wlPanelWeeklyL">{{ (int) ($wlPanel['weekly']['l'] ?? 0) }}</span>
                    </div>
                </div>
                <div class="mlb-wl-window" data-wl-period="last_week">
                    <div class="mlb-wl-label">Last Week</div>
                    <div class="mlb-wl-pair">
                        <span class="mlb-wl-w" id="wlPanelLastWeekW">{{ (int) ($wlPanel['last_week']['w'] ?? 0) }}</span>
                        <span class="mlb-wl-l" id="wlPanelLastWeekL">{{ (int) ($wlPanel['last_week']['l'] ?? 0) }}</span>
                    </div>
                </div>
                <div class="mlb-wl-window mlb-wl-window--pnl" data-wl-period="pnl">
                    <div class="mlb-wl-label" style="color:#FFD54F">P&amp;L</div>
                    <div class="mlb-wl-pair">
                        <span class="mlb-wl-w" id="wlPanelPnlW">{{ (int) ($wlPanel['pnl']['w'] ?? 0) }}</span>
                        <span class="mlb-wl-l" id="wlPanelPnlL">{{ (int) ($wlPanel['pnl']['l'] ?? 0) }}</span>
                    </div>
                    <div class="mlb-wl-pnl-val" id="wlPanelPnl">{{ $wlPanel['pnl']['display'] ?? '0-0 +$0' }}</div>
                </div>
            </div>
        </div>
        <div class="d-flex gap-2 flex-wrap align-items-center">
            <button type="button" class="btn btn-sm btn-outline-warning mlb-wl-edit-btn" id="mlbWlPanelEditBtn">
                <i class="fas fa-edit me-1"></i> Edit W-L
            </button>
            <button type="button" class="btn btn-sm btn-outline-warning" id="mlbAdminImportBtn" title="Import settled qualifiers into grid">
                <i class="fas fa-file-import me-1"></i> Import Qualifiers
            </button>
            <button type="button" class="btn btn-sm btn-outline-light" id="mlbAdminRefreshBtn">
                <i class="fas fa-sync me-1"></i> Refresh
            </button>
        </div>
    </div>

    <div class="mlb-card mlb-admin-grid-card mb-3">
        <div class="mlb-card-header">
            <h5 class="mb-0"><i class="fas fa-table me-2"></i> Admin Grid — Manual W-L Entry</h5>
        </div>
        <div class="p-3">
            <div class="table-responsive">
                <table class="mlb-table table table-sm align-middle mb-0" id="mlbAdminGridTable" style="width:100%">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Team</th>
                            <th>Section</th>
                            <th>Tab</th>
                            <th>Display overrides</th>
                            <th>Hide</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="mlbAdminGridBody"></tbody>
                    <tfoot>
                        <tr class="mlb-grid-form-row table-light" id="mlbAdminGridEditRow">
                            <td><input type="date" class="form-control form-control-sm" id="gridEntryDate" value="{{ $viewDate ?? $from }}"></td>
                            <td><select class="form-select form-select-sm" id="gridEntryTeam"><option value="">—</option></select></td>
                            <td><select class="form-select form-select-sm" id="gridEntrySection"></select></td>
                            <td><select class="form-select form-select-sm" id="gridEntryTab"></select></td>
                            <td colspan="2" class="text-muted small">Use panel below — only filled fields override /mlb2mins-test</td>
                            <td class="text-nowrap">
                                <button type="button" class="btn btn-sm btn-success" id="gridEntrySaveBtn"><i class="fas fa-save"></i> Save</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary d-none" id="gridEntryCancelBtn">Cancel</button>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="mlb-grid-override-panel mt-3" id="mlbGridOverridePanel">
                <h6 class="mb-2"><i class="fas fa-edit me-1"></i> Money Moves display overrides <span class="text-muted fw-normal">(only non-empty fields replace engine values on /mlb2mins-test)</span></h6>
                <div class="row g-2">
                    <div class="col-6 col-md-3">
                        <label class="form-label small mb-0">Site Day</label>
                        <input type="text" class="form-control form-control-sm" id="gridOvSiteDy" placeholder="2-3 Aw" maxlength="32">
                    </div>
                    <div class="col-6 col-md-2">
                        <label class="form-label small mb-0">Day Week</label>
                        <input type="text" class="form-control form-control-sm" id="gridOvDayWeek" placeholder="Wed" maxlength="32">
                    </div>
                    <div class="col-6 col-md-2">
                        <label class="form-label small mb-0">Series MRT</label>
                        <input type="text" class="form-control form-control-sm" id="gridOvSerMrt" placeholder="5-2" maxlength="32">
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="form-label small mb-0">Series Site</label>
                        <input type="text" class="form-control form-control-sm" id="gridOvSerSite" placeholder="4-5 Aw G2" maxlength="32">
                    </div>
                    <div class="col-6 col-md-2">
                        <label class="form-label small mb-0">Game Number</label>
                        <input type="text" class="form-control form-control-sm" id="gridOvGameNum" placeholder="5-2" maxlength="32">
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="form-label small mb-0">The Good — label</label>
                        <input type="text" class="form-control form-control-sm" id="gridOvGoodLabel" placeholder="SITE DAY" maxlength="32">
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="form-label small mb-0">The Good — value</label>
                        <input type="text" class="form-control form-control-sm" id="gridOvGoodVal" placeholder="4-1 Aw" maxlength="32">
                    </div>
                    <div class="col-6 col-md-3 d-flex align-items-end">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="gridEntryHidden" value="1">
                            <label class="form-check-label small" for="gridEntryHidden">Hide team from this section on Money Moves</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mlb-issue-panel" id="mlbIssuePanel">
                <h6><i class="fas fa-exclamation-circle me-1"></i> Issue Log</h6>
                <div class="row g-2 align-items-end">
                    <div class="col-6 col-md-2"><label class="form-label small mb-0">Date</label><input type="date" class="form-control form-control-sm" id="issueDate" value="{{ $viewDate ?? $from }}"></div>
                    <div class="col-6 col-md-2"><label class="form-label small mb-0">Team</label><select class="form-select form-select-sm" id="issueTeam"><option value="">—</option></select></div>
                    <div class="col-6 col-md-2"><label class="form-label small mb-0">Section</label><select class="form-select form-select-sm" id="issueSection"></select></div>
                    <div class="col-6 col-md-1"><label class="form-label small mb-0">Tab</label><select class="form-select form-select-sm" id="issueTab"></select></div>
                    <div class="col-4 col-md-1"><label class="form-label small mb-0">Core</label><input type="text" class="form-control form-control-sm" id="issueCoreWl" maxlength="24"></div>
                    <div class="col-4 col-md-1"><label class="form-label small mb-0">MRT</label><input type="text" class="form-control form-control-sm" id="issueMrtWl" maxlength="24"></div>
                    <div class="col-12 col-md-2"><label class="form-label small mb-0">Description</label><input type="text" class="form-control form-control-sm" id="issueDescription" placeholder="Change notes"></div>
                    <div class="col-6 col-md-1">
                        <label class="form-label small mb-0" title="N = hide team on /mlb2mins-test Money Moves for this section/date">Display?</label>
                        <select class="form-select form-select-sm" id="issueDisplayChange" title="Y = show on Money Moves · N = hide from Money Moves">
                            <option value="1">Y</option>
                            <option value="0">N</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-1">
                        <button type="button" class="btn btn-sm btn-warning w-100" id="issueSaveBtn"><i class="fas fa-flag"></i> Issue</button>
                    </div>
                </div>
                <div class="table-responsive mt-3">
                    <table class="mlb-table table table-sm mb-0" id="mlbAdminIssuesTable" style="width:100%">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Team</th>
                                <th>Section</th>
                                <th>Tab</th>
                                <th>Core</th>
                                <th>MRT</th>
                                <th>Description</th>
                                <th>Disp</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="mlbAdminIssuesBody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="mlb-ctx-menu" id="mlbAdminCtxMenu" role="menu" aria-hidden="true">
        <button type="button" data-action="edit">Edit</button>
        <button type="button" data-action="delete">Delete</button>
        <button type="button" data-action="issue">Log Issue</button>
    </div>

    <ul class="nav nav-tabs mlb-admin-tabs" id="mlb2026AdminTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="mlb-tab-overview" data-bs-toggle="tab" data-bs-target="#mlb-pane-overview" type="button" role="tab" aria-controls="mlb-pane-overview" aria-selected="true">
                <i class="fas fa-tachometer-alt me-1 d-none d-sm-inline"></i>Overview
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="mlb-tab-games" data-bs-toggle="tab" data-bs-target="#mlb-pane-games" type="button" role="tab" aria-controls="mlb-pane-games" aria-selected="false">
                <i class="fas fa-calendar-day me-1 d-none d-sm-inline"></i>Games
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="mlb-tab-qualifiers" data-bs-toggle="tab" data-bs-target="#mlb-pane-qualifiers" type="button" role="tab" aria-controls="mlb-pane-qualifiers" aria-selected="false">
                <i class="fas fa-bullseye me-1 d-none d-sm-inline"></i>Qualifiers
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="mlb-tab-mrt" data-bs-toggle="tab" data-bs-target="#mlb-pane-mrt" type="button" role="tab" aria-controls="mlb-pane-mrt" aria-selected="false">
                <i class="fas fa-chart-line me-1 d-none d-sm-inline"></i>MRT
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="mlb-tab-teamstats" data-bs-toggle="tab" data-bs-target="#mlb-pane-teamstats" type="button" role="tab" aria-controls="mlb-pane-teamstats" aria-selected="false">
                <i class="fas fa-table me-1 d-none d-sm-inline"></i>Team stats
            </button>
        </li>
    </ul>

    <div class="mlb-tab-content-wrap">
    <div class="tab-content" id="mlb2026AdminTabContent">
    <div class="tab-pane fade show active" id="mlb-pane-overview" role="tabpanel" aria-labelledby="mlb-tab-overview" tabindex="0">

    <!-- Summary cards -->
    <div class="row g-3 mb-3">
        <div class="col-md-3 col-sm-6">
            <div class="mlb-stat-card">
                <div class="label">Teams Seeded</div>
                <div class="value">{{ $teamCount }}</div>
                <div class="sub">Expected: 30</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="mlb-stat-card">
                <div class="label">Total Games</div>
                <div class="value">{{ number_format($totalGames) }}</div>
                <div class="sub">
                    @if ($firstDate && $lastDate)
                        {{ \Carbon\Carbon::parse($firstDate)->format('M j') }} –
                        {{ \Carbon\Carbon::parse($lastDate)->format('M j, Y') }}
                    @else
                        No schedule loaded yet
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="mlb-stat-card">
                <div class="label">Finals / Pending</div>
                <div class="value">{{ number_format($finalGames) }} <small class="text-muted">/ {{ number_format($pendingGames) }}</small></div>
                <div class="sub">
                    {{ $totalGames ? round($finalGames / $totalGames * 100, 1) : 0 }}% complete
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="mlb-stat-card">
                <div class="label">Games with Lines</div>
                <div class="value">{{ number_format($withLines) }}</div>
                <div class="sub">
                    {{ $totalGames ? round($withLines / $totalGames * 100, 1) : 0 }}% from DonBest
                </div>
            </div>
        </div>
    </div>

    <!-- Date range selector -->
    <div class="mlb-card mlb-card-overflow-visible">
        <div class="mlb-card-header">
            <h5>
                Range:
                {{ \Carbon\Carbon::parse($from)->format('M j, Y') }}
                @if ($from !== $to)
                    — {{ \Carbon\Carbon::parse($to)->format('M j, Y') }}
                @endif
                <small class="text-muted ms-2">({{ $rangeGames->count() }} games)</small>
            </h5>
            <form method="GET" class="date-picker-form">
                <label class="small text-muted mb-0">From</label>
                <input type="date" name="from" value="{{ $from }}" class="form-control form-control-sm" style="width:150px;">
                <label class="small text-muted mb-0">To</label>
                <input type="date" name="to" value="{{ $to }}" class="form-control form-control-sm" style="width:150px;">
                <button class="btn btn-sm btn-primary">Go</button>
            </form>
        </div>
        <div class="px-3 py-2 border-top" style="background:#fafbfc;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="d-flex gap-1 flex-wrap">
                    <small class="text-muted me-2 align-self-center">Presets:</small>
                    @foreach ([
                        'today'     => 'Today',
                        'yesterday' => 'Yesterday',
                        'last7'     => 'Last 7 days',
                        'week'      => 'Next 7 days',
                        'twoweeks'  => 'Next 2 weeks',
                        'month'     => 'Next 30 days',
                    ] as $preset => $label)
                        <a href="{{ route('mlb2026.admin', ['preset' => $preset]) }}"
                           class="btn btn-sm btn-outline-secondary">{{ $label }}</a>
                    @endforeach
                </div>
                <div class="d-flex gap-1">
                    <div class="dropdown">
                        <button class="btn btn-sm btn-success dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="fas fa-download me-1"></i> Export
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><h6 class="dropdown-header">Games ({{ $rangeGames->count() }} rows)</h6></li>
                            <li>
                                <a class="dropdown-item" href="{{ route('mlb2026.export', ['from' => $from, 'to' => $to, 'dataset' => 'games', 'format' => 'csv']) }}">
                                    <i class="fas fa-file-csv me-1"></i> CSV
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('mlb2026.export', ['from' => $from, 'to' => $to, 'dataset' => 'games', 'format' => 'json']) }}">
                                    <i class="fas fa-file-code me-1"></i> JSON
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li><h6 class="dropdown-header">Qualifiers</h6></li>
                            <li>
                                <a class="dropdown-item" href="{{ route('mlb2026.export', ['from' => $from, 'to' => $to, 'dataset' => 'qualifiers', 'format' => 'csv']) }}">
                                    <i class="fas fa-file-csv me-1"></i> CSV
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('mlb2026.export', ['from' => $from, 'to' => $to, 'dataset' => 'qualifiers', 'format' => 'json']) }}">
                                    <i class="fas fa-file-code me-1"></i> JSON
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Qualifier breakdown -->
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="mlb-stat-card" style="border-left:4px solid #2b8a3e;">
                <div class="label">The Good</div>
                <div class="value" style="color:#2b8a3e;">{{ $qualifierTotals['good'] }}</div>
                <div class="sub">Qualifying teams today</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mlb-stat-card" style="border-left:4px solid #c92a2a;">
                <div class="label">The Bad</div>
                <div class="value" style="color:#c92a2a;">{{ $qualifierTotals['bad'] }}</div>
                <div class="sub">Negative ratio teams</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mlb-stat-card" style="border-left:4px solid #495057;">
                <div class="label">Misc</div>
                <div class="value" style="color:#495057;">{{ $qualifierTotals['misc'] }}</div>
                <div class="sub">Mixed / conflicted</div>
            </div>
        </div>
    </div>

    </div>{{-- mlb-pane-overview --}}

    <div class="tab-pane fade" id="mlb-pane-games" role="tabpanel" aria-labelledby="mlb-tab-games" tabindex="0">
    <!-- Games in range -->
    <div class="mlb-card">
        <div class="mlb-card-header">
            <h5>
                <i class="fas fa-calendar-day me-2"></i>
                Games
                @if ($from === $to)
                    on {{ \Carbon\Carbon::parse($from)->format('M j, Y') }}
                @else
                    {{ \Carbon\Carbon::parse($from)->format('M j') }} – {{ \Carbon\Carbon::parse($to)->format('M j, Y') }}
                @endif
            </h5>
            <span class="mlb-pill">{{ $rangeGames->count() }} games</span>
        </div>
        @if ($rangeGames->isEmpty())
            <div class="mlb-empty">No games scheduled in this range.</div>
        @else
            <div style="max-height:520px;overflow:auto;">
                <table class="mlb-table">
                    <thead style="position:sticky;top:0;z-index:1;">
                        <tr>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Away</th>
                            <th></th>
                            <th>Home</th>
                            <th>Series G#</th>
                            <th>Line (A)</th>
                            <th>Line (H)</th>
                            <th>Score</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rangeGames as $g)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($g->game_date)->format('D M j') }}</td>
                                <td>{{ $g->game_time ? \Carbon\Carbon::parse($g->game_time)->format('g:i A') : '—' }}</td>
                                <td class="team">
                                    <img src="/img/mlblogo/{{ $g->away_team_id }}.png" onerror="this.src='/img/logos/mlb.png'">
                                    {{ $g->awayTeam->name ?? $g->away_team_id }}
                                </td>
                                <td>@</td>
                                <td class="team">
                                    <img src="/img/mlblogo/{{ $g->home_team_id }}.png" onerror="this.src='/img/logos/mlb.png'">
                                    {{ $g->homeTeam->name ?? $g->home_team_id }}
                                </td>
                                <td>G{{ $g->game_number_in_series ?: '—' }}</td>
                                <td>{{ $g->moneyline_away !== null ? ($g->moneyline_away > 0 ? '+' : '') . $g->moneyline_away : '—' }}</td>
                                <td>{{ $g->moneyline_home !== null ? ($g->moneyline_home > 0 ? '+' : '') . $g->moneyline_home : '—' }}</td>
                                <td>
                                    @if ($g->is_final)
                                        {{ $g->score_away }} – {{ $g->score_home }}
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>
                                    @if ($g->is_final)
                                        <span class="mlb-pill good">Final</span>
                                    @else
                                        <span class="mlb-pill">Upcoming</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
    </div>{{-- mlb-pane-games --}}

    <div class="tab-pane fade" id="mlb-pane-mrt" role="tabpanel" aria-labelledby="mlb-tab-mrt" tabindex="0">
    <!-- mlb_mrt: rolling MRT window (per team / metric) -->
    <div class="mlb-card">
        <div class="mlb-card-header">
            <div>
                <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i> <code>mlb_mrt</code></h5>
                <div class="mlb-stat-hint mt-1">Most-recent-trend rows (up to 10 games per bucket) from <code>MlbStatsCalculator</code>. Empty until final games are processed.</div>
            </div>
            <span class="mlb-pill">{{ $mrtRows->count() }} rows</span>
        </div>
        @if ($mrtRows->isEmpty())
            <div class="mlb-empty">No MRT data yet — run the stats recalculation pipeline after you have final games.</div>
        @else
            <div class="mlb-table-scroll" style="max-height: 420px; overflow-y: auto;">
                <table class="mlb-table">
                    <thead style="position: sticky; top: 0; z-index: 1;">
                        <tr>
                            <th>Team</th>
                            <th>ID</th>
                            <th>Metric</th>
                            <th>W</th>
                            <th>L</th>
                            <th>Streak W</th>
                            <th>Streak L</th>
                            <th>Streak</th>
                            <th>Updated</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($mrtRows as $m)
                            <tr>
                                <td class="team">
                                    <img src="/img/mlblogo/{{ $m->team_id }}.png" onerror="this.src='/img/logos/mlb.png'">
                                    {{ $mlbTeamNicknames[$m->team_id] ?? $mlbTeamLabels[$m->team_id] ?? $m->team_id }}
                                </td>
                                <td><code>{{ $m->team_id }}</code></td>
                                <td><code>{{ $m->metric }}</code></td>
                                <td>{{ $m->wins }}</td>
                                <td>{{ $m->losses }}</td>
                                <td>{{ $m->streak_w ?? 0 }}</td>
                                <td>{{ $m->streak_l ?? 0 }}</td>
                                <td>{{ $m->streak_direction ?? '—' }}</td>
                                <td>{{ $m->updated_at ? \Carbon\Carbon::parse($m->updated_at)->timezone(config('app.timezone'))->format('M j, g:i A T') : '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
    </div>{{-- mlb-pane-mrt --}}

    <div class="tab-pane fade" id="mlb-pane-teamstats" role="tabpanel" aria-labelledby="mlb-tab-teamstats" tabindex="0">
    <!-- mlb_team_stats: day / game-number splits -->
    <div class="mlb-card">
        <div class="mlb-card-header">
            <div>
                <h5 class="mb-0"><i class="fas fa-table me-2"></i> <code>mlb_team_stats</code></h5>
                <div class="mlb-stat-hint mt-1">Season {{ $statsSeason }} — W/L by weekday and series game # (home/away splits). Populated by <code>MlbStatsCalculator::recalculateTeam</code>. Scroll horizontally on small screens.</div>
            </div>
            <span class="mlb-pill">{{ $mlbTeamStatsRows->count() }} teams</span>
        </div>
        @if ($mlbTeamStatsRows->isEmpty())
            <div class="mlb-empty">No team stat rows for {{ $statsSeason }} yet — stats fill when games are final and the calculator has run.</div>
        @else
            <div class="mlb-table-scroll">
                <table class="mlb-table mlb-table-compact">
                    <thead>
                        <tr>
                            <th>Team</th>
                            <th>ID</th>
                            <th>Season</th>
                            @foreach ($mlbStatsDataColumns as $col)
                                <th title="{{ $col }}">{{ $col }}</th>
                            @endforeach
                            <th>Updated</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($mlbTeamStatsRows as $s)
                            <tr>
                                <td class="team">
                                    <img src="/img/mlblogo/{{ $s->team_id }}.png" onerror="this.src='/img/logos/mlb.png'">
                                    {{ $mlbTeamNicknames[$s->team_id] ?? $mlbTeamLabels[$s->team_id] ?? $s->team_id }}
                                </td>
                                <td><code>{{ $s->team_id }}</code></td>
                                <td>{{ $s->season_year }}</td>
                                @foreach ($mlbStatsDataColumns as $col)
                                    <td>{{ $s->{$col} ?? '—' }}</td>
                                @endforeach
                                <td>{{ $s->updated_at ? \Carbon\Carbon::parse($s->updated_at)->timezone(config('app.timezone'))->format('M j, g:i A T') : '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
    </div>{{-- mlb-pane-teamstats --}}

    <div class="tab-pane fade" id="mlb-pane-qualifiers" role="tabpanel" aria-labelledby="mlb-tab-qualifiers" tabindex="0">
    <!-- Qualifiers per direction -->
    @foreach (['good' => ['The Good', 'good'], 'bad' => ['The Bad', 'bad'], 'misc' => ['Misc', 'misc']] as $key => [$title, $pillClass])
        <div class="mlb-card">
            <div class="mlb-card-header">
                <h5>
                    <i class="fas fa-bullseye me-2"></i> {{ $title }}
                </h5>
                <span class="mlb-pill {{ $pillClass }}">
                    {{ $qualifiers->get($key, collect())->count() }} qualifiers
                </span>
            </div>
            @php $rows = $qualifiers->get($key, collect()); @endphp
            @if ($rows->isEmpty())
                <div class="mlb-empty">No {{ strtolower($title) }} qualifiers in this range.</div>
            @else
                <div style="max-height:420px;overflow:auto;">
                <table class="mlb-table">
                    <thead style="position:sticky;top:0;z-index:1;">
                        <tr>
                            <th>Date</th>
                            <th>Team</th>
                            <th>Site</th>
                            <th>Line</th>
                            <th>Day Week</th>
                            <th>Site Day</th>
                            <th>Good/Bad/Misc</th>
                            <th>Series MRT</th>
                            <th>MRT dual</th>
                            <th>Series Site</th>
                            <th>Tabulation</th>
                            <th>Core Ratio</th>
                            <th>Conviction</th>
                            <th>Recertify</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $q)
                            @php
                                $cs = (int) $q->conviction_score;
                                $csClass = $cs >= 4 ? 'strong' : ($cs > 0 ? 'pos' : ($cs < 0 ? 'neg' : ''));
                                $ml = $q->moneyline;
                                $mlStr = $ml === null ? '—' : (($ml > 0 ? '+' : '') . $ml);
                                $cr = (float) ($q->core_ratio ?? 0);
                                $rowClass = '';
                                if ($q->recertify_flag ?? false) {
                                    $rowClass = 'table-danger';
                                } elseif ($cr >= 2.5) {
                                    $rowClass = 'table-success';
                                } elseif ($cr >= 2.0) {
                                    $rowClass = 'table-warning';
                                }
                            @endphp
                            <tr class="{{ $rowClass }}">
                                <td>{{ \Carbon\Carbon::parse($q->game_date)->format('D M j') }}</td>
                                <td class="team">
                                    <img src="/img/mlblogo/{{ $q->team_id }}.png" onerror="this.src='/img/logos/mlb.png'">
                                    {{ $q->team->name ?? $q->team_id }}
                                </td>
                                <td>{{ strtoupper($q->site) }}</td>
                                <td>{{ $mlStr }}</td>
                                <td>{{ $q->day_record }}</td>
                                <td>{{ $q->day_site_record }}</td>
                                <td>{{ $q->game_number_record }}</td>
                                <td>{{ $q->series_mrt_record }}</td>
                                <td>{{ $q->mrt_dual_display }}</td>
                                <td>{{ $q->series_site_record }}</td>
                                <td>{{ $q->tabulation_display }}</td>
                                <td>{{ number_format($q->core_ratio, 2) }}</td>
                                <td>
                                    <span class="conv-badge {{ $csClass }}">
                                        {{ $cs > 0 ? '+' : '' }}{{ $cs }}
                                    </span>
                                </td>
                                <td>
                                    @if ($q->recertify_flag ?? false)
                                        <span class="badge bg-danger">FLAG</span>
                                        <form method="post" action="{{ route('mlb2026.recertify_clear') }}" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="qualifier_id" value="{{ $q->id }}">
                                            <button type="submit" class="btn btn-link btn-sm p-0">Clear</button>
                                        </form>
                                    @else
                                        —
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
            @endif
        </div>
    @endforeach

    <div class="mlb-card">
        <div class="mlb-card-header">
            <h5><i class="fas fa-list-ol me-2"></i> Qualifier ledger (finals, −240 cap)</h5>
            <span class="mlb-pill">{{ count($qualifierLedger) }} rows</span>
        </div>
        @if (empty($qualifierLedger))
            <div class="mlb-empty">No settled qualifiers in this range (or all games still pending / skipped).</div>
        @else
            <div class="mlb-table-scroll" style="max-height: 360px;">
                <table class="mlb-table">
                    <thead style="position: sticky; top: 0; z-index: 1;">
                        <tr>
                            <th>Date</th>
                            <th>Team</th>
                            <th>Line</th>
                            <th>Result</th>
                            <th>Run W</th>
                            <th>Run L</th>
                            <th>Δ u</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($qualifierLedger as $row)
                            <tr>
                                <td>{{ $row['date'] }}</td>
                                <td class="team">{{ $row['team'] }}</td>
                                <td>{{ $row['ml_display'] }}</td>
                                <td>{{ $row['result'] }}</td>
                                <td>{{ $row['run_w'] }}</td>
                                <td>{{ $row['run_l'] }}</td>
                                <td>@if ($row['profit_units'] !== null){{ number_format($row['profit_units'], 2) }}@else — @endif</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr style="font-weight:700;background:#f8f9fa;">
                            <td colspan="4">TOTAL</td>
                            <td>{{ $qualifierLedger[count($qualifierLedger)-1]['run_w'] ?? 0 }}</td>
                            <td>{{ $qualifierLedger[count($qualifierLedger)-1]['run_l'] ?? 0 }}</td>
                            <td>
                                @php
                                    $su = array_sum(array_map(fn ($r) => (float) ($r['profit_units'] ?? 0), $qualifierLedger));
                                echo number_format($su, 2);
                                @endphp
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @endif
    </div>
    </div>{{-- mlb-pane-qualifiers --}}
    </div>{{-- mlb2026AdminTabContent --}}
    </div>{{-- mlb-tab-content-wrap --}}
</div>

<script>
window.__MLB2026_ADMIN__ = @json($mlb2026AdminJsConfig);
</script>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/axios@1.7.7/dist/axios.min.js"></script>
<script src="/js/modules/mlb2026-admin-grid.js?v=11"></script>
<script>
(function () {
    function mlbErrorMessage(e, fallback) {
        if (e.response && e.response.data) {
            if (typeof e.response.data.message === 'string') {
                return e.response.data.message;
            }
            if (e.response.data.errors && e.response.data.message) {
                return e.response.data.message;
            }
            if (typeof e.response.data === 'string') {
                return e.response.data;
            }
        }
        if (e.message) {
            return e.message;
        }
        return fallback;
    }
    const tokenEl = document.querySelector('meta[name="csrf-token"]');
    const token = tokenEl ? tokenEl.getAttribute('content') : '';
    if (token) {
        axios.defaults.headers.common['X-CSRF-TOKEN'] = token;
        axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
        axios.defaults.headers.common['Accept'] = 'application/json';
    }
    const scrapeUrl = @json(route('mlb2026.scrape'));
    const requalifyUrl = @json(route('mlb2026.requalify'));
    const mlbFrom = @json($from);
    const mlbTo = @json($to);
    const mlbSingleDay = mlbFrom && mlbTo && mlbFrom === mlbTo;

    const scrapeBtn = document.getElementById('mlb2026-scrape-btn');
    if (scrapeBtn) {
        scrapeBtn.addEventListener('click', function () {
            Swal.fire({
                title: 'Scrape full schedule?',
                text: 'Pulls the 2026 schedule from the MLB Stats API. This can take 30+ seconds (large seasons may need longer).',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, start scrape',
                cancelButtonText: 'Cancel',
            }).then(function (r) {
                if (!r.isConfirmed) {
                    return;
                }
                Swal.fire({
                    title: 'Scraping…',
                    html: 'Please wait. Do not close this page.',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: function () {
                        Swal.showLoading();
                    },
                });
                axios
                    .post(scrapeUrl, {}, { timeout: 300000 })
                    .then(function (res) {
                        const n = res.data && res.data.games_processed != null ? res.data.games_processed : '—';
                        Swal.fire({
                            icon: 'success',
                            title: 'Schedule updated',
                            html: '<p>Games processed: <strong>' + n + '</strong></p>',
                            confirmButtonText: 'OK',
                        });
                    })
                    .catch(function (e) {
                        Swal.fire({ icon: 'error', title: 'Scrape failed', text: mlbErrorMessage(e, 'Scrape failed.') });
                    });
            });
        });
    }

    const requalifyBtn = document.getElementById('mlb2026-requalify-btn');
    if (requalifyBtn) {
        requalifyBtn.addEventListener('click', function () {
            const title = mlbSingleDay
                ? 'Requalify ' + mlbFrom + '?'
                : 'Requalify today\'s games?';
            const text = mlbSingleDay
                ? 'Runs the 2.5:1 + congruence engine for that calendar day. Past days include final games (needed for history / Y\'Day view).'
                : 'Re-runs the 2.5:1 + congruence engine for calendar today only. To requalify a past day, set From and To to the same date, then use this again.';
            Swal.fire({
                title: title,
                text: text,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, requalify',
                cancelButtonText: 'Cancel',
            }).then(function (r) {
                if (!r.isConfirmed) {
                    return;
                }
                Swal.fire({
                    title: 'Requalifying…',
                    html: 'Please wait.',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: function () {
                        Swal.showLoading();
                    },
                });
                const payload = mlbSingleDay ? { date: mlbFrom } : {};
                axios
                    .post(requalifyUrl, payload, { timeout: 120000 })
                    .then(function (res) {
                        const n = res.data && res.data.evaluated != null ? res.data.evaluated : '—';
                        const d = res.data && res.data.date != null ? res.data.date : '—';
                        Swal.fire({
                            icon: 'success',
                            title: 'Requalify complete',
                            html: '<p>Date: <strong>' + d + '</strong></p><p>Team-games evaluated: <strong>' + n + '</strong></p>',
                            confirmButtonText: 'OK',
                        });
                    })
                    .catch(function (e) {
                        Swal.fire({ icon: 'error', title: 'Requalify failed', text: mlbErrorMessage(e, 'Requalify failed.') });
                    });
            });
        });
    }
})();
</script>
@endpush
