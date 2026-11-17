@extends('auth.layouts')

@section('content')
@php
  $stats = $stats ?? ['total' => 0, 'active' => 0, 'expired' => 0, 'soon' => 0, 'none' => 0];
  $focusActive = $focusActive ?? '';
  $paymentMethodChoices = $paymentMethodChoices ?? [];
  $isRenewalsMode = $isRenewalsMode ?? false;
  $isRenewalsDay = $isRenewalsDay ?? false;
  $showExport = $showExport ?? false;
  $focusQuery = function (?string $focus = null) use ($isRenewalsMode) {
      $q = [];
      if ($focus !== null && $focus !== '') {
          $q['focus'] = $focus;
      }
      if ($isRenewalsMode) {
          $q['mode'] = 'renewals';
      }
      return $q;
  };
  $listReturnUrl = route('inmate-accounts.index', $focusQuery($focusActive !== '' ? $focusActive : null));
@endphp

<style>
  .ia-page{
    --ia-ink:#0b2545;--ia-muted:#64748b;--ia-line:#e2e8f0;--ia-soft:#f8fafc;--ia-accent:#ff6b2c;
  }
  .ia-wrap{padding-bottom:2.5rem}
  .ia-btn{
    appearance:none;border:0;border-radius:10px;min-height:44px;padding:.55rem 1.05rem;
    font-weight:700;font-size:.88rem;cursor:pointer;white-space:nowrap;
    display:inline-flex;align-items:center;justify-content:center;gap:.4rem;
    text-decoration:none;transition:transform .15s ease, opacity .15s ease;
    -webkit-text-fill-color:currentColor;
  }
  .ia-btn:hover{transform:translateY(-1px);text-decoration:none}
  .ia-btn:disabled{opacity:.55;cursor:not-allowed;transform:none}
  .ia-btn-primary{
    background:#ff6b2c !important;color:#fff !important;-webkit-text-fill-color:#fff !important;
    box-shadow:0 6px 16px rgba(255,107,44,.28);
  }
  .ia-btn-ghost{
    background:#f1f5f9 !important;color:#0b2545 !important;-webkit-text-fill-color:#0b2545 !important;
    border:1px solid #e2e8f0;
  }
  .ia-btn-warn{
    background:#fff7f2 !important;color:#c2410c !important;-webkit-text-fill-color:#c2410c !important;
    border:1px solid #fed7aa;
  }
  .ia-btn-renew{
    background:#0b2545 !important;color:#fff !important;-webkit-text-fill-color:#fff !important;
  }
  .ia-stats{
    display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:.85rem;margin-bottom:1.1rem;
  }
  @media (min-width:768px){
    .ia-stats{grid-template-columns:repeat(4,minmax(0,1fr))}
  }
  .ia-stat{
    background:#fff;border:1px solid var(--ia-line);border-radius:16px;
    box-shadow:0 2px 12px rgba(0,0,0,.05);padding:1rem 1.1rem;
    display:flex;align-items:center;gap:.85rem;min-width:0;text-decoration:none;color:inherit;
    transition:transform .2s ease, box-shadow .2s ease, border-color .15s ease;
  }
  .ia-stat:hover{transform:translateY(-2px);box-shadow:0 8px 22px rgba(11,37,69,.08);border-color:#fdba74;color:inherit;text-decoration:none}
  .ia-stat.is-active{border-color:var(--ia-accent);background:linear-gradient(180deg,#fff7f2 0%,#fff 60%)}
  .ia-stat-icon{
    width:46px;height:46px;border-radius:14px;display:grid;place-items:center;font-size:1.15rem;flex:0 0 auto;
  }
  .ia-stat-icon.is-total{background:#eef2ff;color:#3730a3}
  .ia-stat-icon.is-active{background:#ecfdf5;color:#047857}
  .ia-stat-icon.is-expired{background:#fff7f2;color:#c2410c}
  .ia-stat-icon.is-soon{background:#e0f2fe;color:#0369a1}
  .ia-stat-label{font-size:.68rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--ia-muted);margin:0}
  .ia-stat-value{font-size:1.45rem;font-weight:800;color:var(--ia-ink);line-height:1.15;margin:.1rem 0 0}
  .ia-card{
    background:#fff;border:1px solid var(--ia-line);border-radius:16px;
    box-shadow:0 2px 12px rgba(0,0,0,.05);padding:1.15rem 1.25rem;
  }
  .ia-card-head{
    display:flex;flex-wrap:wrap;align-items:flex-start;justify-content:space-between;gap:.75rem;margin-bottom:1rem;
  }
  .ia-title{font-size:.75rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--ia-muted);margin:0}
  .ia-focus{display:flex;flex-wrap:wrap;gap:.4rem;margin:.65rem 0 0;align-items:center}
  .ia-focus-label{
    font-size:.65rem;font-weight:800;letter-spacing:.06em;text-transform:uppercase;
    color:var(--ia-muted);margin:0 .15rem 0 0;width:100%;
  }
  @media (min-width:640px){.ia-focus-label{width:auto}}
  .ia-chip{
    appearance:none;border:1px solid var(--ia-line);background:#fff;color:#475569;
    border-radius:999px;padding:.45rem .9rem;min-height:44px;font-size:.8rem;font-weight:700;
    cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;
    transition:background .15s ease, color .15s ease, border-color .15s ease;
  }
  .ia-chip:hover{border-color:var(--ia-accent);color:var(--ia-accent);text-decoration:none}
  .ia-chip.is-active{background:#fff7f2;border-color:var(--ia-accent);color:var(--ia-accent)}
  .ia-banner{
    border-radius:14px;padding:1rem 1.1rem;margin-bottom:1rem;
    border:1px solid #fed7aa;background:#fff7f2;color:#9a3412;
  }
  .ia-banner.is-day{
    border-color:#fdba74;background:linear-gradient(135deg,#fff7f2 0%,#ffedd5 100%);
    box-shadow:0 8px 20px rgba(194,65,12,.08);
  }
  .ia-banner-title{font-weight:800;margin:0 0 .25rem;font-size:.95rem;color:#9a3412}
  .ia-banner-body{margin:0;font-size:.86rem;color:#c2410c}
  .ia-banner-actions{display:flex;flex-wrap:wrap;gap:.5rem;margin-top:.75rem}
  .ia-toolbar{
    display:flex;flex-wrap:wrap;gap:.5rem;align-items:center;justify-content:flex-end;margin-bottom:.85rem;
  }
  .ia-bulk-bar{
    display:none;flex-wrap:wrap;gap:.5rem;align-items:center;justify-content:space-between;
    padding:.75rem .9rem;margin-bottom:.85rem;border-radius:12px;
    background:#0b2545;color:#fff;
  }
  .ia-bulk-bar.is-on{display:flex}
  .ia-bulk-bar .ia-btn{min-height:40px}
  .ia-bulk-count{font-weight:700;font-size:.9rem;margin:0}
  .ia-table-wrap{overflow:auto;-webkit-overflow-scrolling:touch;position:relative}
  #inmateAccountsTable{width:100%!important;font-size:13px}
  #inmateAccountsTable th,#inmateAccountsTable td{vertical-align:middle;white-space:nowrap;padding:.55rem .65rem}
  #inmateAccountsTable thead th{
    font-size:11px;text-transform:uppercase;letter-spacing:.04em;color:var(--ia-muted);font-weight:700;border-bottom-width:1px;
  }
  #inmateAccountsTable th.ia-col-actions,
  #inmateAccountsTable td.ia-col-actions{
    position:sticky;right:0;z-index:2;background:#fff;
    box-shadow:-6px 0 10px -8px rgba(11,37,69,.25);
  }
  #inmateAccountsTable thead th.ia-col-actions{z-index:3}
  #inmateAccountsTable tbody tr.ia-row-expired{border-left:3px solid #c2410c;background:linear-gradient(90deg,rgba(194,65,12,.04),transparent 24%)}
  #inmateAccountsTable tbody tr.ia-row-soon{border-left:3px solid #0369a1;background:linear-gradient(90deg,rgba(3,105,161,.04),transparent 24%)}
  #inmateAccountsTable tbody tr.ia-row-active{border-left:3px solid #047857}
  .ia-person{display:flex;flex-direction:column;gap:.1rem;min-width:0;max-width:200px}
  .ia-person-name{font-weight:700;color:var(--ia-ink);margin:0;overflow:hidden;text-overflow:ellipsis}
  .ia-person-sub{font-size:.78rem;color:var(--ia-muted);margin:0;overflow:hidden;text-overflow:ellipsis}
  .ia-badge{
    display:inline-flex;align-items:center;min-height:28px;padding:.15rem .55rem;border-radius:999px;
    font-size:.72rem;font-weight:800;
  }
  .ia-badge.is-active{background:#ecfdf5;color:#047857}
  .ia-badge.is-expired{background:#fff7f2;color:#c2410c}
  .ia-badge.is-soon{background:#e0f2fe;color:#0369a1}
  .ia-badge.is-none{background:#f1f5f9;color:#64748b}
  .ia-actions{display:flex;gap:.35rem;flex-wrap:nowrap;justify-content:flex-end}
  .ia-icon-btn{
    appearance:none;border:1px solid var(--ia-line);background:#fff;color:var(--ia-ink);
    width:44px;height:44px;border-radius:10px;display:inline-grid;place-items:center;cursor:pointer;
    text-decoration:none;padding:0;
  }
  .ia-icon-btn:hover{background:#fff7f2;border-color:var(--ia-accent);color:var(--ia-accent);text-decoration:none}
  .ia-icon-btn.is-renew:hover{background:#ecfdf5;border-color:#047857;color:#047857}
  .ia-icon-btn.is-danger:hover{background:#fef2f2;border-color:#ef4444;color:#dc2626}
  .ia-check{width:18px;height:18px;cursor:pointer}
  .ia-empty{color:var(--ia-muted);text-align:center;padding:1.5rem}
  .ia-form-grid{
    display:grid;grid-template-columns:1fr;gap:.85rem;
  }
  @media (min-width:640px){
    .ia-form-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
  }
  .ia-form-grid .ia-span-2{grid-column:1 / -1}
  .ia-form-label{font-size:.78rem;font-weight:700;color:var(--ia-muted);margin-bottom:.3rem;display:block}
  .ia-hint{font-size:.78rem;color:var(--ia-muted);margin:.15rem 0 0}
  @media (max-width:767px){
    .ia-card-head{align-items:stretch}
    .ia-btn{width:100%}
    .ia-toolbar .ia-btn,.ia-banner-actions .ia-btn,.ia-bulk-bar .ia-btn{width:auto;flex:1 1 auto}
  }
</style>

@include('auth.partials.admin-page-header', [
  'title' => 'Inmate Accounts',
  'subtitle' => 'Insidescore subscriptions — monitor Sub Exp, renewals, and payment history.',
  'crumbs' => [
    ['label' => 'Dashboard', 'url' => route('dashboard')],
    ['label' => 'Insidescore', 'url' => route('inmate-accounts.index')],
    ['label' => 'Inmate Accounts'],
  ],
])

<div class="container-fluid px-3 px-md-4 ia-page ia-wrap">
  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  @if($isRenewalsMode || $isRenewalsDay)
    <div class="ia-banner{{ $isRenewalsDay ? ' is-day' : '' }}" role="status">
      <p class="ia-banner-title">
        @if($isRenewalsDay)
          Renewals day (24th) — review expired inmate subs
        @else
          Renewals mode
        @endif
      </p>
      <p class="ia-banner-body">
        Extend Sub Exp by +30 days from max(today, current Sub Exp). Optional payment fields update payment history when provided.
        Select rows for bulk renew, or use Renew on a single account.
      </p>
      <div class="ia-banner-actions">
        @if(!$isRenewalsMode)
          <a class="ia-btn ia-btn-warn" href="{{ route('inmate-accounts.index', ['focus' => 'expired', 'mode' => 'renewals']) }}">
            Open renewals view
          </a>
        @endif
        <a class="ia-btn ia-btn-ghost" href="{{ route('inmate-accounts.index', ['focus' => 'expired', 'mode' => 'renewals']) }}">
          Expired ({{ number_format((int) $stats['expired']) }})
        </a>
        @if($showExport)
          <a class="ia-btn ia-btn-ghost" href="{{ route('inmate-accounts.export', ['focus' => $focusActive ?: 'expired']) }}">
            <i class="bi bi-download" aria-hidden="true"></i> Export CSV
          </a>
        @endif
      </div>
    </div>
  @endif

  <div class="ia-stats">
    <a class="ia-stat{{ $focusActive === '' ? ' is-active' : '' }}" href="{{ route('inmate-accounts.index', $focusQuery()) }}">
      <div class="ia-stat-icon is-total"><i class="bi bi-people" aria-hidden="true"></i></div>
      <div>
        <p class="ia-stat-label">Total</p>
        <p class="ia-stat-value">{{ number_format((int) $stats['total']) }}</p>
      </div>
    </a>
    <a class="ia-stat{{ $focusActive === 'active' ? ' is-active' : '' }}" href="{{ route('inmate-accounts.index', $focusQuery('active')) }}">
      <div class="ia-stat-icon is-active"><i class="bi bi-shield-check" aria-hidden="true"></i></div>
      <div>
        <p class="ia-stat-label">Active</p>
        <p class="ia-stat-value">{{ number_format((int) $stats['active']) }}</p>
      </div>
    </a>
    <a class="ia-stat{{ $focusActive === 'expired' ? ' is-active' : '' }}" href="{{ route('inmate-accounts.index', $focusQuery('expired')) }}">
      <div class="ia-stat-icon is-expired"><i class="bi bi-exclamation-triangle" aria-hidden="true"></i></div>
      <div>
        <p class="ia-stat-label">Expired</p>
        <p class="ia-stat-value">{{ number_format((int) $stats['expired']) }}</p>
      </div>
    </a>
    <a class="ia-stat{{ $focusActive === 'soon' ? ' is-active' : '' }}" href="{{ route('inmate-accounts.index', $focusQuery('soon')) }}">
      <div class="ia-stat-icon is-soon"><i class="bi bi-clock-history" aria-hidden="true"></i></div>
      <div>
        <p class="ia-stat-label">Expiring 7d</p>
        <p class="ia-stat-value">{{ number_format((int) $stats['soon']) }}</p>
      </div>
    </a>
  </div>

  <div class="ia-card">
    <div class="ia-card-head">
      <div>
        <p class="ia-title">Directory</p>
        <div class="ia-focus" role="group" aria-label="Filter by subscription status">
          <span class="ia-focus-label">Focus</span>
          <a class="ia-chip{{ $focusActive === '' ? ' is-active' : '' }}" href="{{ route('inmate-accounts.index', $focusQuery()) }}">All</a>
          <a class="ia-chip{{ $focusActive === 'active' ? ' is-active' : '' }}" href="{{ route('inmate-accounts.index', $focusQuery('active')) }}">Active</a>
          <a class="ia-chip{{ $focusActive === 'expired' ? ' is-active' : '' }}" href="{{ route('inmate-accounts.index', $focusQuery('expired')) }}">Expired</a>
          <a class="ia-chip{{ $focusActive === 'soon' ? ' is-active' : '' }}" href="{{ route('inmate-accounts.index', $focusQuery('soon')) }}">Expiring 7d</a>
          <a class="ia-chip{{ $focusActive === 'none' ? ' is-active' : '' }}" href="{{ route('inmate-accounts.index', $focusQuery('none')) }}">No Sub Exp</a>
          <a class="ia-chip{{ $isRenewalsMode ? ' is-active' : '' }}" href="{{ route('inmate-accounts.index', ['focus' => 'expired', 'mode' => 'renewals']) }}">Renewals</a>
        </div>
      </div>
      <div class="d-flex flex-wrap gap-2">
        @if($showExport)
          <a href="{{ route('inmate-accounts.export', ['focus' => $focusActive ?: 'expired']) }}" class="ia-btn ia-btn-ghost">
            <i class="bi bi-download" aria-hidden="true"></i> Export CSV
          </a>
        @endif
        <a href="{{ route('inmate-accounts.create', ['return' => $listReturnUrl]) }}" class="ia-btn ia-btn-primary">
          <i class="bi bi-plus-lg" aria-hidden="true"></i> Add account
        </a>
      </div>
    </div>

    <div id="iaBulkBar" class="ia-bulk-bar" aria-live="polite">
      <p class="ia-bulk-count"><span id="iaBulkCount">0</span> selected</p>
      <div class="d-flex flex-wrap gap-2">
        <button type="button" class="ia-btn ia-btn-renew" id="iaBulkRenewBtn">
          <i class="bi bi-arrow-repeat" aria-hidden="true"></i> Renew selected (+30d)
        </button>
        <button type="button" class="ia-btn ia-btn-ghost" id="iaBulkClearBtn">Clear</button>
      </div>
    </div>

    <div class="ia-table-wrap">
      <table id="inmateAccountsTable" class="table table-hover align-middle mb-0" aria-label="Inmate accounts directory">
        <thead>
          <tr>
            <th class="no-sort" style="width:42px;">
              <input type="checkbox" class="ia-check" id="iaSelectAll" title="Select all on page" aria-label="Select all on page">
            </th>
            <th>Account</th>
            <th>Sub options</th>
            <th>Sub Exp</th>
            <th>Status</th>
            <th>SMS</th>
            <th>SMS Exp</th>
            <th>Facility</th>
            <th>Corrlinks</th>
            <th>Pay date</th>
            <th>Pay method</th>
            <th class="text-end">Amount</th>
            <th class="ia-col-actions no-sort text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($items as $item)
            @php
              $subExp = $item->sub_exp_date;
              if (!$subExp) {
                $status = 'none';
                $rowClass = '';
              } elseif (!$subExp->isFuture()) {
                $status = 'expired';
                $rowClass = 'ia-row-expired';
              } elseif ($subExp->lte(now()->addDays(7))) {
                $status = 'soon';
                $rowClass = 'ia-row-soon';
              } else {
                $status = 'active';
                $rowClass = 'ia-row-active';
              }
              $statusLabel = [
                'active' => 'Active',
                'expired' => 'Expired',
                'soon' => 'Expiring',
                'none' => 'No date',
              ][$status];
            @endphp
            <tr class="{{ $rowClass }}" data-id="{{ $item->id }}">
              <td>
                <input type="checkbox"
                  class="ia-check ia-row-check"
                  value="{{ $item->id }}"
                  aria-label="Select {{ $item->name }}">
              </td>
              <td>
                <div class="ia-person">
                  <p class="ia-person-name">{{ $item->name }}</p>
                  <p class="ia-person-sub">{{ $item->inmate_id ?: 'No inmate ID' }}</p>
                </div>
              </td>
              <td>{{ $item->sub_options ?: '—' }}</td>
              <td>{{ $subExp ? $subExp->format('Y-m-d') : '—' }}</td>
              <td><span class="ia-badge is-{{ $status }}">{{ $statusLabel }}</span></td>
              <td>{{ $item->sms_number ?: '—' }}</td>
              <td>{{ $item->sms_exp_date ? $item->sms_exp_date->format('Y-m-d') : '—' }}</td>
              <td>{{ $item->inmateFacility?->name ?? '—' }}</td>
              <td>
                <div class="ia-person">
                  <p class="ia-person-name" style="font-size:.86rem;">{{ $item->corrlinksAccount?->username ?? '—' }}</p>
                  @if($item->secondCorrlinksAccount?->username)
                    <p class="ia-person-sub">{{ $item->secondCorrlinksAccount->username }}</p>
                  @endif
                </div>
              </td>
              <td>{{ $item->payment_date ? $item->payment_date->format('Y-m-d') : '—' }}</td>
              <td>{{ $item->payment_method ? ($paymentMethodChoices[$item->payment_method] ?? $item->payment_method) : '—' }}</td>
              <td class="text-end">{{ $item->payment_amount !== null ? number_format((float) $item->payment_amount, 2) : '—' }}</td>
              <td class="ia-col-actions text-end">
                <div class="ia-actions">
                  <button type="button"
                    class="ia-icon-btn is-renew btn-renew"
                    title="Renew +30 days"
                    aria-label="Renew {{ $item->name }}"
                    data-url="{{ route('inmate-accounts.renew', $item) }}"
                    data-name="{{ $item->name }}"
                    data-sub-exp="{{ $subExp ? $subExp->format('Y-m-d') : '' }}">
                    <i class="bi bi-arrow-repeat" aria-hidden="true"></i>
                  </button>
                  <button type="button"
                    class="ia-icon-btn btn-payment-history"
                    title="Payment history"
                    aria-label="Payment history"
                    data-url="{{ route('inmate-accounts.payment-history', $item) }}"
                    data-name="{{ $item->name }}">
                    <i class="bi bi-clock-history" aria-hidden="true"></i>
                  </button>
                  <a href="{{ route('inmate-accounts.edit', ['inmateAccount' => $item, 'return' => $listReturnUrl]) }}" class="ia-icon-btn" title="Edit" aria-label="Edit">
                    <i class="bi bi-pencil" aria-hidden="true"></i>
                  </a>
                  <form action="{{ route('inmate-accounts.destroy', $item) }}" method="POST" class="d-inline insidescore-delete-form">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="return" value="{{ $listReturnUrl }}">
                    <button type="submit" class="ia-icon-btn is-danger" title="Delete" aria-label="Delete">
                      <i class="bi bi-trash" aria-hidden="true"></i>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="13" class="ia-empty">
                No accounts in this view.
                <a href="{{ route('inmate-accounts.create', ['return' => $listReturnUrl]) }}">Add one</a>
                @if($focusActive !== '')
                  · <a href="{{ route('inmate-accounts.index') }}">Show all</a>
                @endif
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="modal fade" id="paymentHistoryModal" tabindex="-1" aria-labelledby="paymentHistoryModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="paymentHistoryModalLabel">Payment history</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="paymentHistoryModalBody">
        <div class="text-center text-muted py-4">Loading…</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="renewModal" tabindex="-1" aria-labelledby="renewModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="renewModalLabel">Renew subscription</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="renewForm">
        <div class="modal-body">
          <p class="mb-3" id="renewAccountLabel">Extend Sub Exp by +30 days.</p>
          <p class="ia-hint mb-3" id="renewPreviewHint"></p>
          <div class="ia-form-grid">
            <div>
              <label class="ia-form-label" for="renewDays">Days</label>
              <input type="number" class="form-control" id="renewDays" name="days" min="1" max="365" value="30" required>
            </div>
            <div>
              <label class="ia-form-label" for="renewPaymentDate">Payment date (optional)</label>
              <input type="date" class="form-control" id="renewPaymentDate" name="payment_date">
            </div>
            <div>
              <label class="ia-form-label" for="renewPaymentMethod">Payment method (optional)</label>
              <select class="form-select" id="renewPaymentMethod" name="payment_method">
                <option value="">—</option>
                @foreach($paymentMethodChoices as $key => $label)
                  <option value="{{ $key }}">{{ $label }}</option>
                @endforeach
              </select>
            </div>
            <div>
              <label class="ia-form-label" for="renewPaymentAmount">Amount (optional)</label>
              <input type="number" class="form-control" id="renewPaymentAmount" name="payment_amount" min="0" step="0.01" placeholder="0.00">
            </div>
            <div class="ia-span-2">
              <label class="ia-form-label" for="renewRemarks">Remarks (optional)</label>
              <textarea class="form-control" id="renewRemarks" name="remarks" rows="2" maxlength="2000"></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="ia-btn ia-btn-renew" id="renewSubmitBtn">
            <i class="bi bi-arrow-repeat" aria-hidden="true"></i> Renew
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

@push('scripts')
<script>
(function () {
  var csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
  var renewUrl = null;
  var renewName = '';
  var renewSubExp = '';

  function toast(icon, title) {
    if (typeof Swal === 'undefined') return;
    Swal.fire({
      toast: true,
      position: 'top-end',
      icon: icon,
      title: title,
      showConfirmButton: false,
      timer: icon === 'error' ? 3400 : 2200,
    });
  }

  function selectedIds() {
    return $('.ia-row-check:checked').map(function () {
      return parseInt(this.value, 10);
    }).get().filter(function (id) { return !!id; });
  }

  function syncBulkBar() {
    var ids = selectedIds();
    var $bar = $('#iaBulkBar');
    $('#iaBulkCount').text(ids.length);
    $bar.toggleClass('is-on', ids.length > 0);
  }

  function paymentPayloadFromForm() {
    return {
      days: parseInt($('#renewDays').val(), 10) || 30,
      payment_date: $('#renewPaymentDate').val() || null,
      payment_method: $('#renewPaymentMethod').val() || null,
      payment_amount: $('#renewPaymentAmount').val() || null,
      remarks: ($('#renewRemarks').val() || '').trim() || null,
    };
  }

  function previewNewExp(currentSubExp, days) {
    var today = new Date();
    today.setHours(0, 0, 0, 0);
    var base = today;
    if (currentSubExp) {
      var cur = new Date(currentSubExp + 'T00:00:00');
      if (!isNaN(cur.getTime()) && cur > today) base = cur;
    }
    var next = new Date(base.getTime());
    next.setDate(next.getDate() + (days || 30));
    var y = next.getFullYear();
    var m = String(next.getMonth() + 1).padStart(2, '0');
    var d = String(next.getDate()).padStart(2, '0');
    return y + '-' + m + '-' + d;
  }

  function updateRenewPreview() {
    var days = parseInt($('#renewDays').val(), 10) || 30;
    var next = previewNewExp(renewSubExp, days);
    var curLabel = renewSubExp || 'none';
    $('#renewPreviewHint').text('Current Sub Exp: ' + curLabel + ' → new: ' + next + ' (from max(today, current)).');
  }

  function postJson(url, data) {
    if (typeof axios !== 'undefined') {
      return axios.post(url, data, {
        headers: {
          'X-CSRF-TOKEN': csrf,
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
        },
      }).then(function (res) { return res.data; });
    }
    return $.ajax({
      url: url,
      method: 'POST',
      data: JSON.stringify(data),
      contentType: 'application/json',
      dataType: 'json',
      headers: {
        'X-CSRF-TOKEN': csrf,
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
      },
    });
  }

  $(function () {
    var paymentHistoryModalEl = document.getElementById('paymentHistoryModal');
    var paymentHistoryModal = paymentHistoryModalEl ? new bootstrap.Modal(paymentHistoryModalEl) : null;
    var renewModalEl = document.getElementById('renewModal');
    var renewModal = renewModalEl ? new bootstrap.Modal(renewModalEl) : null;

    $(document).on('change', '#iaSelectAll', function () {
      var on = this.checked;
      $('#inmateAccountsTable tbody .ia-row-check').prop('checked', on);
      syncBulkBar();
    });

    $(document).on('change', '.ia-row-check', function () {
      syncBulkBar();
    });

    $('#iaBulkClearBtn').on('click', function () {
      $('#iaSelectAll').prop('checked', false);
      $('.ia-row-check').prop('checked', false);
      syncBulkBar();
    });

    $(document).on('click', '.btn-payment-history', function () {
      if (!paymentHistoryModal) return;
      var $btn = $(this);
      var url = $btn.data('url');
      var name = $btn.data('name') || 'Account';
      $('#paymentHistoryModalLabel').text('Payment history — ' + name);
      $('#paymentHistoryModalBody').html('<div class="text-center py-4"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading…</span></div></div>');
      paymentHistoryModal.show();
      $.get(url).done(function (html) {
        $('#paymentHistoryModalBody').html(html);
      }).fail(function () {
        $('#paymentHistoryModalBody').html('<p class="text-danger mb-0">Could not load payment history.</p>');
        toast('error', 'Could not load payment history');
      });
    });

    $(document).on('click', '.btn-renew', function () {
      if (!renewModal) return;
      var $btn = $(this);
      renewUrl = $btn.data('url');
      renewName = $btn.data('name') || 'Account';
      renewSubExp = $btn.data('sub-exp') || '';
      $('#renewModalLabel').text('Renew — ' + renewName);
      $('#renewAccountLabel').text('Extend Sub Exp for ' + renewName + ' by +30 days (default).');
      $('#renewDays').val(30);
      $('#renewPaymentDate').val('');
      $('#renewPaymentMethod').val('');
      $('#renewPaymentAmount').val('');
      $('#renewRemarks').val('');
      updateRenewPreview();
      renewModal.show();
    });

    $('#renewDays').on('input change', updateRenewPreview);

    $('#renewForm').on('submit', function (e) {
      e.preventDefault();
      if (!renewUrl) return;
      var $btn = $('#renewSubmitBtn').prop('disabled', true);
      postJson(renewUrl, paymentPayloadFromForm())
        .then(function (res) {
          if (renewModal) renewModal.hide();
          toast('success', (res && res.message) ? res.message : 'Renewed');
          window.setTimeout(function () { window.location.reload(); }, 700);
        })
        .catch(function (err) {
          var msg = 'Renew failed';
          if (err && err.response && err.response.data && err.response.data.message) {
            msg = err.response.data.message;
          } else if (err && err.responseJSON && err.responseJSON.message) {
            msg = err.responseJSON.message;
          }
          toast('error', msg);
        })
        .then(function () {
          $btn.prop('disabled', false);
        }, function () {
          $btn.prop('disabled', false);
        });
    });

    $('#iaBulkRenewBtn').on('click', function () {
      var ids = selectedIds();
      if (!ids.length) {
        toast('error', 'Select at least one account');
        return;
      }
      Swal.fire({
        title: 'Renew selected accounts?',
        text: 'Extend Sub Exp by +30 days for ' + ids.length + ' account' + (ids.length === 1 ? '' : 's') + '.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#0b2545',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Yes, renew +30d',
        cancelButtonText: 'Cancel',
      }).then(function (result) {
        if (!result.isConfirmed) return;
        postJson(@json(route('inmate-accounts.renew-bulk')), { ids: ids, days: 30 })
          .then(function (res) {
            toast('success', (res && res.message) ? res.message : 'Renewed');
            window.setTimeout(function () { window.location.reload(); }, 700);
          })
          .catch(function (err) {
            var msg = 'Bulk renew failed';
            if (err && err.response && err.response.data && err.response.data.message) {
              msg = err.response.data.message;
            } else if (err && err.responseJSON && err.responseJSON.message) {
              msg = err.responseJSON.message;
            }
            toast('error', msg);
          });
      });
    });

    $(document).on('submit', 'form.insidescore-delete-form', function (e) {
      e.preventDefault();
      var form = this;
      Swal.fire({
        title: 'Delete this account?',
        text: 'This action cannot be undone.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Yes, delete',
        cancelButtonText: 'Cancel',
      }).then(function (result) {
        if (result.isConfirmed) form.submit();
      });
      return false;
    });

    @if($items->isNotEmpty())
    $('#inmateAccountsTable').DataTable({
      order: [[1, 'asc']],
      pageLength: 25,
      lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
      columnDefs: [
        { orderable: false, targets: [0, 12] },
        { responsivePriority: 1, targets: [0, 1, 4, 12] },
        { responsivePriority: 6, targets: [5, 6, 8, 9, 10] },
      ],
      responsive: true,
      language: {
        search: '',
        searchPlaceholder: 'Search name, facility, ID…',
        lengthMenu: 'Show _MENU_',
        info: 'Showing _START_–_END_ of _TOTAL_',
        infoEmpty: 'No accounts',
        infoFiltered: '(from _MAX_)',
        emptyTable: 'No inmate accounts found',
        zeroRecords: 'No matching accounts',
      },
      drawCallback: function () {
        syncBulkBar();
      },
    });
    @endif

    @if(session('success'))
    toast('success', @json(session('success')));
    @endif
  });
})();
</script>
@endpush
@endsection
