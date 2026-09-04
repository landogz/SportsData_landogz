@extends('auth.layouts')

@section('content')
@php
  $page = $page ?? ['total' => 0, 'admins' => 0, 'users' => 0];
  $actorId = (int) ($actorId ?? auth()->id());
@endphp

<style>
  .users-page,
  .users-modal-backdrop,
  #usersContextMenu{
    --u-ink:#0b2545;--u-muted:#64748b;--u-line:#e2e8f0;--u-soft:#f8fafc;
    --u-admin:#0b2545;--u-user:#0369a1;--u-accent:#ff6b2c;--u-ok:#059669;
  }
  .users-btn{
    appearance:none;border:0;border-radius:10px;min-height:42px;padding:.55rem 1.05rem;
    font-weight:700;font-size:.88rem;cursor:pointer;white-space:nowrap;
    display:inline-flex;align-items:center;justify-content:center;gap:.4rem;
    transition:transform .15s ease, opacity .15s ease, box-shadow .15s ease;
    -webkit-text-fill-color:currentColor;
  }
  .users-btn:hover{transform:translateY(-1px)}
  .users-btn:disabled{opacity:.55;cursor:not-allowed;transform:none}
  .users-btn-primary{
    background:#ff6b2c !important;
    color:#ffffff !important;
    -webkit-text-fill-color:#ffffff !important;
    box-shadow:0 6px 16px rgba(255,107,44,.28);
  }
  .users-btn-dark{
    background:#0b2545 !important;
    color:#ffffff !important;
    -webkit-text-fill-color:#ffffff !important;
  }
  .users-btn-ghost{
    background:#f1f5f9 !important;
    color:#0b2545 !important;
    -webkit-text-fill-color:#0b2545 !important;
    border:1px solid #e2e8f0;
  }
  .users-btn-danger{
    background:#fee2e2 !important;
    color:#b91c1c !important;
    -webkit-text-fill-color:#b91c1c !important;
    border:1px solid #fecaca;
  }
  .users-stats{
    display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:.85rem;margin-bottom:1.1rem;
  }
  .users-stat{
    background:#fff;border:1px solid var(--u-line);border-radius:16px;
    box-shadow:0 2px 12px rgba(0,0,0,.05);padding:1rem 1.1rem;
    display:flex;align-items:center;gap:.85rem;min-width:0;
    transition:transform .2s ease, box-shadow .2s ease;
  }
  .users-stat:hover{transform:translateY(-2px);box-shadow:0 8px 22px rgba(11,37,69,.08)}
  .users-stat-icon{
    width:46px;height:46px;border-radius:14px;display:grid;place-items:center;
    font-size:1.15rem;flex:0 0 auto;
  }
  .users-stat-icon.is-total{background:#eef2ff;color:#3730a3}
  .users-stat-icon.is-admin{background:#ecfdf5;color:#047857}
  .users-stat-icon.is-user{background:#e0f2fe;color:#0369a1}
  .users-stat-body{min-width:0}
  .users-stat-label{
    font-size:.68rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--u-muted);margin:0
  }
  .users-stat-value{font-size:1.55rem;font-weight:800;color:var(--u-ink);line-height:1.15;margin:.1rem 0 0}
  .users-card{
    background:#fff;border:1px solid var(--u-line);border-radius:16px;
    box-shadow:0 2px 12px rgba(0,0,0,.05);padding:1.15rem 1.25rem;margin-bottom:1.1rem;
  }
  .users-card-head{
    display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:.75rem;margin-bottom:1rem;
  }
  .users-title{
    font-size:.75rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--u-muted);margin:0
  }
  .users-tabs{display:flex;gap:.4rem;flex-wrap:wrap}
  .users-tab{
    appearance:none;border:1px solid var(--u-line);background:var(--u-soft);color:#475569;
    border-radius:999px;padding:.45rem 1rem;min-height:40px;font-size:.82rem;font-weight:700;cursor:pointer;
    transition:background .15s ease, color .15s ease, border-color .15s ease, transform .15s ease;
  }
  .users-tab:hover{transform:translateY(-1px)}
  .users-tab.active{background:var(--u-ink);border-color:var(--u-ink);color:#fff}
  .users-tab[data-type="admin"].active{background:var(--u-ok);border-color:var(--u-ok)}
  .users-tab[data-type="user"].active{background:var(--u-user);border-color:var(--u-user)}
  .users-focus{
    display:flex;flex-wrap:wrap;gap:.4rem;margin:.65rem 0 0;align-items:center;
  }
  .users-focus-label{
    font-size:.65rem;font-weight:800;letter-spacing:.06em;text-transform:uppercase;
    color:var(--u-muted);margin:0 .15rem 0 0;width:100%;
  }
  @media (min-width:640px){
    .users-focus-label{width:auto}
  }
  .users-chip{
    appearance:none;border:1px solid var(--u-line);background:#fff;color:#475569;
    border-radius:999px;padding:.45rem .9rem;min-height:44px;font-size:.8rem;font-weight:700;
    cursor:pointer;transition:background .15s ease, color .15s ease, border-color .15s ease;
  }
  .users-chip:hover{border-color:var(--u-accent);color:var(--u-accent)}
  .users-chip.is-active{background:#fff7f2;border-color:var(--u-accent);color:var(--u-accent)}
  .users-plan-badge{
    appearance:none;display:inline-flex;align-items:center;justify-content:center;
    min-height:32px;padding:.2rem .65rem;border-radius:999px;border:1px solid transparent;
    font-size:.72rem;font-weight:800;letter-spacing:.02em;cursor:pointer;
    transition:transform .12s ease, box-shadow .12s ease;background:#f8fafc;color:#94a3b8;
  }
  .users-plan-badge:hover{transform:translateY(-1px);box-shadow:0 2px 8px rgba(11,37,69,.08)}
  .users-plan-badge.is-active{background:#ecfdf5;color:#047857;border-color:#a7f3d0}
  .users-plan-badge.is-expired{background:#fff7f2;color:#c2410c;border-color:#fed7aa}
  .users-plan-badge.is-none{background:#f1f5f9;color:#64748b;border-color:#e2e8f0}
  .users-plan-badge.is-na{
    background:#f8fafc;color:#94a3b8;border-color:#e2e8f0;cursor:default;pointer-events:none;
  }
  .users-rel-muted{color:#94a3b8;font-weight:600}
  .users-toolbar{display:flex;flex-wrap:wrap;gap:.65rem;align-items:flex-end;margin-bottom:1rem}
  .users-field{display:flex;flex-direction:column;gap:.3rem;min-width:0;flex:1 1 160px}
  .users-field label{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--u-muted)}
  .users-field input,.users-field select,.users-modal input,.users-modal select{
    min-height:42px;border:1px solid #d0d5dd;border-radius:10px;padding:.5rem .75rem;
    font-weight:600;color:var(--u-ink);background:var(--u-soft);width:100%;
  }
  .users-field input:focus,.users-modal input:focus,.users-modal select:focus{
    outline:none;border-color:var(--u-accent);background:#fff;box-shadow:0 0 0 3px rgba(255,107,44,.15);
  }
  .users-bulk-bar{
    display:none;align-items:center;flex-wrap:wrap;gap:.55rem;
    margin:0 0 1rem;padding:.75rem .9rem;border-radius:14px;
    background:linear-gradient(135deg,#0b2545,#163a66);color:#fff;
    box-shadow:0 8px 22px rgba(11,37,69,.18);
  }
  .users-bulk-bar.is-open{display:flex}
  .users-bulk-count{font-weight:800;font-size:.9rem;margin-right:.25rem}
  .users-bulk-bar .users-btn{min-height:40px}
  .users-bulk-bar .users-btn-ghost{
    background:rgba(255,255,255,.12) !important;
    color:#fff !important;
    -webkit-text-fill-color:#fff !important;
    border-color:rgba(255,255,255,.22) !important;
  }
  .users-bulk-bar .users-btn-ghost:hover{background:rgba(255,255,255,.2) !important}
  .users-bulk-bar .users-btn-primary{box-shadow:none}
  .users-bulk-bar .users-btn-danger{
    background:#fee2e2 !important;
    color:#b91c1c !important;
    -webkit-text-fill-color:#b91c1c !important;
  }
  .users-check{
    width:18px;height:18px;accent-color:#ff6b2c;cursor:pointer;
    vertical-align:middle;
  }
  .users-check-wrap{
    display:inline-flex;align-items:center;justify-content:center;
    width:44px;height:44px;margin:-12px;
  }
  #usersTable tbody tr.is-selected{background:#fff7f2!important}
  #usersTable tbody tr.is-selected:hover{background:#ffedd5!important}
  #usersTable tbody tr.users-row{cursor:pointer;border-left:3px solid transparent;transition:background .15s ease, border-color .15s ease}
  #usersTable tbody tr.users-row:hover{background:#f8fafc!important}
  #usersTable tbody tr.users-row.is-plan-active{border-left-color:#047857;background:linear-gradient(90deg,rgba(4,120,87,.04),transparent 28%)}
  #usersTable tbody tr.users-row.is-plan-expired{border-left-color:#c2410c;background:linear-gradient(90deg,rgba(194,65,12,.05),transparent 28%)}
  #usersTable tbody tr.users-row.is-plan-none{border-left-color:#cbd5e1}
  #usersTable tbody tr.users-row.is-plan-na{border-left-color:transparent}
  .users-table-wrap{overflow:auto;-webkit-overflow-scrolling:touch;position:relative}
  #usersTable{width:100%!important;font-size:13px}
  #usersTable th,#usersTable td{vertical-align:middle;white-space:nowrap;padding:.55rem .65rem}
  #usersTable thead th{
    font-size:11px;text-transform:uppercase;letter-spacing:.04em;color:var(--u-muted);font-weight:700;border-bottom-width:1px;
  }
  #usersTable th.users-col-actions,
  #usersTable td.users-col-actions{
    position:sticky;right:0;z-index:2;background:#fff;
    box-shadow:-6px 0 10px -8px rgba(11,37,69,.25);
  }
  #usersTable thead th.users-col-actions{z-index:3;background:#fff}
  #usersTable tbody tr.is-selected td.users-col-actions{background:#fff7f2}
  #usersTable tbody tr.is-selected:hover td.users-col-actions{background:#ffedd5}
  #usersTable tbody tr.users-row:hover td.users-col-actions{background:#f8fafc}
  .users-person{display:flex;align-items:center;gap:.7rem;min-width:0}
  .users-avatar{
    width:40px;height:40px;border-radius:12px;display:grid;place-items:center;flex:0 0 auto;
    font-size:.78rem;font-weight:800;color:#fff;background:linear-gradient(135deg,#0b2545,#1d4ed8);
  }
  .users-avatar.is-user{background:linear-gradient(135deg,#0369a1,#0ea5e9)}
  .users-person-text{min-width:0}
  .users-person-name{font-weight:700;color:var(--u-ink);margin:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:220px}
  .users-person-email{font-size:.78rem;color:var(--u-muted);margin:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:220px}
  .users-ip-cell{min-width:0;max-width:240px}
  .users-ip-value{font-weight:700;color:var(--u-ink);margin:0;font-variant-numeric:tabular-nums;white-space:nowrap}
  .users-ip-loc{
    font-size:.78rem;color:var(--u-muted);margin:.1rem 0 0;max-width:240px;
    white-space:normal;overflow:hidden;
    display:-webkit-box;-webkit-box-orient:vertical;-webkit-line-clamp:2;line-clamp:2;
    line-height:1.25;
  }
  .users-ip-loc.is-empty{opacity:.65;font-style:italic;display:block;-webkit-line-clamp:unset;line-clamp:unset}
  .users-badge{
    display:inline-flex;align-items:center;gap:.3rem;border-radius:999px;padding:.28rem .7rem;
    font-size:.72rem;font-weight:800;letter-spacing:.03em;text-transform:uppercase;
  }
  .users-badge.is-admin{background:#ecfdf5;color:#047857;border:1px solid #a7f3d0}
  .users-badge.is-user{background:#e0f2fe;color:#0369a1;border:1px solid #bae6fd}
  .users-actions{display:flex;gap:.35rem;flex-wrap:nowrap}
  .users-icon-btn{
    appearance:none;border:1px solid var(--u-line);background:#fff;color:var(--u-ink);
    width:44px;height:44px;border-radius:10px;display:inline-grid;place-items:center;cursor:pointer;
    transition:background .15s ease, border-color .15s ease, color .15s ease;
  }
  .users-icon-btn:hover,.users-icon-btn:focus{background:#fff7f2;border-color:var(--u-accent);color:var(--u-accent);outline:none}
  .users-icon-btn.is-danger:hover,.users-icon-btn.is-danger:focus{background:#fef2f2;border-color:#ef4444;color:#dc2626}
  /* DataTables responsive child detail */
  #usersTable tbody tr.child td{white-space:normal;background:#f8fafc;padding:.75rem .9rem}
  #usersTable tbody tr.child ul.dtr-details{
    display:grid;grid-template-columns:1fr;gap:.45rem;width:100%;margin:0;padding:0;list-style:none;
  }
  #usersTable tbody tr.child ul.dtr-details > li{
    display:flex;flex-wrap:wrap;justify-content:space-between;gap:.35rem .75rem;
    padding:.45rem .55rem;border:1px solid #e2e8f0;border-radius:10px;background:#fff;
  }
  #usersTable tbody tr.child ul.dtr-details .dtr-title{
    font-size:.68rem;font-weight:800;letter-spacing:.05em;text-transform:uppercase;color:var(--u-muted);
  }
  #usersTable tbody tr.child ul.dtr-details .dtr-data{font-size:.84rem;font-weight:600;color:var(--u-ink);text-align:right}
  #usersContextMenu{
    position:fixed;z-index:2000;min-width:170px;display:none;
    background:#fff;border:1px solid var(--u-line);border-radius:12px;
    box-shadow:0 12px 32px rgba(0,0,0,.16);padding:.35rem;
  }
  #usersContextMenu button{
    display:block;width:100%;text-align:left;border:0;background:transparent;
    padding:.55rem .7rem;border-radius:8px;font-size:.85rem;font-weight:600;color:var(--u-ink);cursor:pointer;min-height:40px;
  }
  #usersContextMenu button:hover{background:#f1f5f9}
  #usersContextMenu button.is-danger{color:#b91c1c}
  .users-modal-backdrop{
    position:fixed;inset:0;z-index:1055;background:rgba(15,23,42,.45);
    display:none;align-items:flex-end;justify-content:center;padding:0;
    -webkit-backdrop-filter:blur(3px);backdrop-filter:blur(3px);
  }
  .users-modal-backdrop.is-open{display:flex}
  .users-modal{
    width:100%;max-width:520px;background:#fff;border-radius:18px 18px 0 0;
    box-shadow:0 -8px 40px rgba(0,0,0,.18);padding:1.15rem 1.15rem 1.35rem;
    max-height:92vh;overflow:auto;-webkit-overflow-scrolling:touch;
    animation:usersSheetIn .22s ease;
  }
  @keyframes usersSheetIn{
    from{transform:translateY(18px);opacity:.6}
    to{transform:translateY(0);opacity:1}
  }
  .users-modal-head{display:flex;align-items:flex-start;justify-content:space-between;gap:.75rem;margin-bottom:1rem}
  .users-modal-head h2{font-size:1.15rem;font-weight:800;color:var(--u-ink);margin:0}
  .users-modal-head p{margin:.25rem 0 0;color:var(--u-muted);font-size:.88rem}
  .users-modal-grid{display:grid;grid-template-columns:1fr;gap:.85rem}
  .users-privilege-toggle{display:grid;grid-template-columns:1fr 1fr;gap:.5rem}
  .users-privilege-opt{
    appearance:none;border:1px solid var(--u-line);background:var(--u-soft);border-radius:12px;
    min-height:52px;padding:.55rem .7rem;cursor:pointer;text-align:left;
    transition:border-color .15s ease, background .15s ease, box-shadow .15s ease;
  }
  .users-privilege-opt strong{display:block;font-size:.88rem;color:var(--u-ink)}
  .users-privilege-opt span{display:block;font-size:.72rem;color:var(--u-muted);margin-top:.1rem}
  .users-privilege-opt.is-active{border-color:var(--u-accent);background:#fff7f2;box-shadow:0 0 0 3px rgba(255,107,44,.12)}
  .users-modal-actions{display:flex;flex-wrap:wrap;gap:.55rem;justify-content:flex-end;margin-top:1.15rem}
  .users-section-label{display:block;font-size:.72rem;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:var(--u-muted);margin:0 0 .65rem}
  .users-sub-quick{display:flex;flex-wrap:wrap;gap:.45rem}
  .users-btn-danger{background:#fef2f2!important;color:#b91c1c!important;border:1px solid #fecaca!important}
  @media (min-width:640px){
    .users-modal-backdrop{align-items:center;padding:1.25rem}
    .users-modal{border-radius:18px;max-height:85vh}
    .users-modal-grid{grid-template-columns:1fr 1fr}
    .users-modal-grid .users-span-2{grid-column:1 / -1}
  }
  @media (max-width:767px){
    .users-stats{grid-template-columns:1fr}
    .users-field{flex:1 1 100%}
    .users-btn{width:100%}
    .users-card-head{align-items:stretch}
    .users-tabs{width:100%}
    .users-tab{flex:1 1 auto;text-align:center}
    .users-person-name,.users-person-email{max-width:140px}
    .users-bulk-bar .users-btn{flex:1 1 calc(50% - .55rem);min-width:140px}
    .users-bulk-count{width:100%;margin-bottom:.15rem}
  }
  @media (min-width:768px) and (max-width:991px){
    .users-stats{grid-template-columns:repeat(3,minmax(0,1fr))}
  }
</style>

@include('auth.partials.admin-page-header', [
  'title' => 'Users',
  'subtitle' => 'Manage administrators and members. Separate roles, search instantly, edit without leaving the page.',
  'crumbs' => [
    ['label' => 'Dashboard', 'url' => route('dashboard')],
    ['label' => 'Settings', 'url' => route('home.settings')],
    ['label' => 'Users'],
  ],
])

<div
  class="container-fluid px-3 px-md-4 pb-5 users-page"
  id="users-root"
  data-datatable-url="{{ url('/api/v1/users/datatable') }}"
  data-meta-url="{{ url('/api/v1/users/meta') }}"
  data-store-url="{{ url('/api/v1/users') }}"
  data-update-url="{{ url('/api/v1/users') }}"
  data-bulk-url="{{ url('/api/v1/users/bulk') }}"
  data-csrf="{{ csrf_token() }}"
  data-actor-id="{{ $actorId }}"
>
  <div class="users-stats" data-users-stats>
    <div class="users-stat">
      <div class="users-stat-icon is-total"><i class="bi bi-people"></i></div>
      <div class="users-stat-body">
        <p class="users-stat-label">Total accounts</p>
        <p class="users-stat-value" data-stat="total">{{ (int) ($page['total'] ?? 0) }}</p>
      </div>
    </div>
    <div class="users-stat">
      <div class="users-stat-icon is-admin"><i class="bi bi-shield-lock"></i></div>
      <div class="users-stat-body">
        <p class="users-stat-label">Administrators</p>
        <p class="users-stat-value" data-stat="admins">{{ (int) ($page['admins'] ?? 0) }}</p>
      </div>
    </div>
    <div class="users-stat">
      <div class="users-stat-icon is-user"><i class="bi bi-person"></i></div>
      <div class="users-stat-body">
        <p class="users-stat-label">Members</p>
        <p class="users-stat-value" data-stat="users">{{ (int) ($page['users'] ?? 0) }}</p>
      </div>
    </div>
  </div>

  <div class="users-card">
    <div class="users-card-head">
      <div>
        <p class="users-title">Directory</p>
        <div class="users-tabs mt-2" role="tablist" aria-label="Filter by privilege">
          <button type="button" class="users-tab active" data-users-type="all" role="tab" aria-selected="true">All</button>
          <button type="button" class="users-tab" data-users-type="admin" data-type="admin" role="tab" aria-selected="false">Admins</button>
          <button type="button" class="users-tab" data-users-type="user" data-type="user" role="tab" aria-selected="false">Users</button>
        </div>
        <div class="users-focus" role="group" aria-label="Filter by plan or login">
          <span class="users-focus-label">Focus</span>
          <button type="button" class="users-chip is-active" data-users-focus="" aria-pressed="true">All plans</button>
          <button type="button" class="users-chip" data-users-focus="active" aria-pressed="false">Active</button>
          <button type="button" class="users-chip" data-users-focus="expired" aria-pressed="false">Expired</button>
          <button type="button" class="users-chip" data-users-focus="none" aria-pressed="false">No plan</button>
          <button type="button" class="users-chip" data-users-focus="logged24h" aria-pressed="false">Logged in 24h</button>
        </div>
      </div>
      <button type="button" class="users-btn users-btn-primary" data-users-create>
        <i class="bi bi-plus-lg" aria-hidden="true"></i>
        Add account
      </button>
    </div>

    <div class="users-toolbar">
      <div class="users-field" style="flex:2 1 220px;">
        <label for="users-search">Search</label>
        <input type="search" id="users-search" data-users-search placeholder="Name, email, IP…" autocomplete="off">
      </div>
      <button type="button" class="users-btn users-btn-dark" data-users-apply>Apply</button>
      <button type="button" class="users-btn users-btn-ghost" data-users-reset>Reset</button>
    </div>

    <div class="users-bulk-bar" data-users-bulk-bar aria-live="polite">
      <span class="users-bulk-count"><span data-users-selected-count>0</span> selected</span>
      <button type="button" class="users-btn users-btn-primary" data-users-bulk="admin">
        <i class="bi bi-shield-check" aria-hidden="true"></i> Make Admin
      </button>
      <button type="button" class="users-btn users-btn-ghost" data-users-bulk="user">
        <i class="bi bi-person" aria-hidden="true"></i> Make User
      </button>
      <button type="button" class="users-btn users-btn-danger" data-users-bulk="delete">
        <i class="bi bi-trash" aria-hidden="true"></i> Delete
      </button>
      <button type="button" class="users-btn users-btn-ghost" data-users-bulk="clear">Clear</button>
    </div>

    <div class="users-table-wrap">
      <table class="table table-hover align-middle" id="usersTable" aria-label="Users directory">
        <thead>
          <tr>
            <th style="width:48px;">
              <label class="users-check-wrap" title="Select all on this page">
                <input type="checkbox" class="users-check" data-users-select-all aria-label="Select all on this page">
              </label>
            </th>
            <th>ID</th>
            <th>Account</th>
            <th>Privilege</th>
            <th>Plan</th>
            <th>Expires</th>
            <th>IP</th>
            <th>Last login</th>
            <th>Joined</th>
            <th class="users-col-actions">Actions</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
</div>

<div id="usersContextMenu" hidden>
  <button type="button" data-users-ctx="view">View</button>
  <button type="button" data-users-ctx="edit">Edit</button>
  <button type="button" data-users-ctx="subscription">Manage subscription</button>
  <button type="button" data-users-ctx="toggle">Toggle privilege</button>
  <button type="button" class="is-danger" data-users-ctx="delete">Delete</button>
</div>

<div class="users-modal-backdrop" id="usersModal" aria-hidden="true">
  <div class="users-modal" role="dialog" aria-modal="true" aria-labelledby="usersModalTitle">
    <div class="users-modal-head">
      <div>
        <h2 id="usersModalTitle" data-users-modal-title>Add account</h2>
        <p data-users-modal-sub>Create an administrator or member login.</p>
      </div>
      <button type="button" class="users-icon-btn" data-users-modal-close aria-label="Close">
        <i class="bi bi-x-lg" aria-hidden="true"></i>
      </button>
    </div>
    <form id="usersForm" autocomplete="off" novalidate>
      <input type="hidden" name="id" data-users-field="id" value="">
      <div class="users-modal-grid">
        <div class="users-field users-span-2">
          <label for="users-name">Full name</label>
          <input type="text" id="users-name" name="name" data-users-field="name" required maxlength="250">
        </div>
        <div class="users-field users-span-2">
          <label for="users-email">Email</label>
          <input type="email" id="users-email" name="email" data-users-field="email" required maxlength="250">
        </div>
        <div class="users-field">
          <label for="users-password">Password <span data-users-pass-hint></span></label>
          <input type="password" id="users-password" name="password" data-users-field="password" minlength="8" autocomplete="new-password">
        </div>
        <div class="users-field">
          <label for="users-password-confirm">Confirm password</label>
          <input type="password" id="users-password-confirm" name="password_confirmation" data-users-field="password_confirmation" minlength="8" autocomplete="new-password">
        </div>
        <div class="users-field users-span-2" data-users-last-login-wrap hidden>
          <label>Last login</label>
          <input type="text" data-users-field="last_login_display" readonly>
        </div>
        <div class="users-field users-span-2">
          <label>Privilege</label>
          <div class="users-privilege-toggle" role="radiogroup" aria-label="Privilege">
            <button type="button" class="users-privilege-opt is-active" data-users-privilege="Admin">
              <strong>Administrator</strong>
              <span>Full dashboard &amp; settings</span>
            </button>
            <button type="button" class="users-privilege-opt" data-users-privilege="User">
              <strong>User</strong>
              <span>Member dashboard only</span>
            </button>
          </div>
          <input type="hidden" name="privilege" data-users-field="privilege" value="Admin">
        </div>
        <div class="users-field users-span-2" data-users-subscription-wrap hidden>
          <label class="users-section-label">Subscription</label>
          <div class="users-modal-grid">
            <div class="users-field">
              <label for="users-sub-plan">Plan</label>
              <select id="users-sub-plan" data-users-field="subscription_plan">
                <option value="">None</option>
              </select>
            </div>
            <div class="users-field">
              <label for="users-sub-expires">Expires at</label>
              <input type="datetime-local" id="users-sub-expires" data-users-field="subscription_expires_at">
            </div>
            <div class="users-field">
              <label for="users-sub-sport">Entitled sport (early)</label>
              <select id="users-sub-sport" data-users-field="entitled_sport">
                <option value="">All / n/a</option>
              </select>
            </div>
            <div class="users-field">
              <label for="users-sub-level">Permission level</label>
              <select id="users-sub-level" data-users-field="permission_level">
                <option value="0">0 · Free</option>
                <option value="1">1 · Paid</option>
              </select>
            </div>
          </div>
          <div class="users-sub-quick mt-2">
            <button type="button" class="users-btn users-btn-ghost" data-users-sub-action="extend" data-days="1">Grant 1 day</button>
            <button type="button" class="users-btn users-btn-ghost" data-users-sub-action="extend" data-days="7">Grant 7 days</button>
            <button type="button" class="users-btn users-btn-danger" data-users-sub-action="revoke">Revoke</button>
          </div>
        </div>
      </div>
      <div class="users-modal-actions">
        <button type="button" class="users-btn users-btn-ghost" data-users-modal-close>Cancel</button>
        <button type="submit" class="users-btn users-btn-primary" data-users-save>Save changes</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
  window.UsersAdminConfig = {
    datatableUrl: @json(url('/api/v1/users/datatable')),
    metaUrl: @json(url('/api/v1/users/meta')),
    storeUrl: @json(url('/api/v1/users')),
    updateUrl: @json(url('/api/v1/users')),
    subscriptionUrl: @json(url('/api/v1/users')),
    bulkUrl: @json(url('/api/v1/users/bulk')),
    csrfToken: @json(csrf_token()),
    actorId: {{ $actorId }},
  };
</script>
<script src="{{ asset('js/modules/users/admin-board.js') }}?v=7"></script>
@endpush
