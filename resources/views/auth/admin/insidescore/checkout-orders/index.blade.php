@extends('auth.layouts')

@section('content')
@include('auth.admin.insidescore.checkout-orders.partials.styles')
@include('auth.partials.admin-page-header', [
  'title' => 'Checkout Orders',
  'subtitle' => 'InsideScore PayPal orders · needs review, donations, and activations',
  'crumbs' => [
    ['label' => 'Dashboard', 'url' => route('dashboard')],
    ['label' => 'Insidescore', 'url' => route('inmate-accounts.index')],
    ['label' => 'Checkout Orders'],
  ],
])

<div class="container-fluid px-3 px-md-4 pb-4 isco-page">
  <div class="isco-metrics" aria-label="Order metrics">
    <div class="isco-metric">
      <span class="isco-metric-label">All orders</span>
      <span class="isco-metric-value" data-metric="all">0</span>
    </div>
    <div class="isco-metric is-warn">
      <span class="isco-metric-label">Needs review</span>
      <span class="isco-metric-value" data-metric="needs_review">0</span>
    </div>
    <div class="isco-metric is-pool">
      <span class="isco-metric-label">Donation pool</span>
      <span class="isco-metric-value" data-metric="donation">0</span>
    </div>
    <div class="isco-metric is-ok">
      <span class="isco-metric-label">Activated</span>
      <span class="isco-metric-value" data-metric="activated">0</span>
    </div>
  </div>

  <div class="isco-toolbar">
    <p class="isco-help">
      <strong>Needs review</strong> = paid, inmate unmatched.
      <strong>Donation pool</strong> = no inmate named (sponsor-style).
      Use Actions (or right-click) to view a receipt, link an inmate, or open PayPal.
    </p>
    <div class="isco-filters" id="iscOrdersFilters" role="group" aria-label="Filter by status">
      <button type="button" class="isco-chip is-active" data-status="all" aria-pressed="true">
        All <span class="isco-chip-count" data-count-for="all">0</span>
      </button>
      <button type="button" class="isco-chip" data-status="needs_review" aria-pressed="false">
        Needs review <span class="isco-chip-count" data-count-for="needs_review">0</span>
      </button>
      <button type="button" class="isco-chip" data-status="donation" aria-pressed="false">
        Donation <span class="isco-chip-count" data-count-for="donation">0</span>
      </button>
      <button type="button" class="isco-chip" data-status="activated" aria-pressed="false">
        Activated <span class="isco-chip-count" data-count-for="activated">0</span>
      </button>
      <button type="button" class="isco-chip" data-status="paid" aria-pressed="false">
        Paid <span class="isco-chip-count" data-count-for="paid">0</span>
      </button>
      <button type="button" class="isco-chip" data-status="failed" aria-pressed="false">
        Failed <span class="isco-chip-count" data-count-for="failed">0</span>
      </button>
      <button type="button" class="isco-chip" data-status="created" aria-pressed="false">
        Created <span class="isco-chip-count" data-count-for="created">0</span>
      </button>
      <button type="button" class="isco-chip" data-status="refunded" aria-pressed="false">
        Refunded <span class="isco-chip-count" data-count-for="refunded">0</span>
      </button>
    </div>
    <span class="isco-live" id="iscOrdersLive" role="status" aria-atomic="true"></span>
    <input type="hidden" id="iscOrdersStatus" value="all">
  </div>

  <div class="isco-card card border-0">
    <div class="card-body">
      <div class="isco-table-wrap table-responsive">
        <table class="table table-sm align-middle mb-0" id="iscCheckoutOrdersTable" style="width:100%;">
          <thead>
            <tr>
              <th>Created</th>
              <th>Status</th>
              <th>Inmate / Pool</th>
              <th>ID</th>
              <th>Plan</th>
              <th>Amount</th>
              <th>Buyer</th>
              <th>PayPal</th>
              <th class="isco-col-actions">Actions</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<div id="iscOrdersCtx" class="isco-ctx" role="menu" aria-label="Order actions" hidden>
  <button type="button" data-act="view" role="menuitem">View receipt</button>
  <button type="button" data-act="link" role="menuitem">Link to inmate</button>
  <button type="button" data-act="paypal" role="menuitem">Open in PayPal</button>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
  window.ISC_CHECKOUT_ORDERS = {
    listUrl: @json(url('/api/v1/insidescore/checkout-orders')),
    linkUrl: @json(url('/api/v1/insidescore/checkout-orders')),
    csrf: @json(csrf_token()),
  };
</script>
<script src="{{ asset('js/modules/insidescore-checkout/orders-admin.js') }}?v=5"></script>
@endpush
