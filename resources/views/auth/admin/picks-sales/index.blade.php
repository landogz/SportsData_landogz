@extends('auth.layouts')

@section('content')
<style>
  .psl-card{background:#fff;border:1px solid #e5e7eb;border-radius:14px;padding:1.15rem;margin-bottom:1rem;box-shadow:0 2px 12px rgba(0,0,0,.06)}
  .psl-tiles{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:.75rem;margin-bottom:1rem}
  .psl-tile{background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:.85rem 1rem}
  .psl-tile-label{font-size:10px;font-weight:700;text-transform:uppercase;color:#64748b;letter-spacing:.04em}
  .psl-tile-value{font-size:22px;font-weight:800;color:#0b2545;line-height:1.2;margin-top:.15rem}
  .psl-tile.is-warn{border-color:#f0b429;background:#fffbf0}
  .psl-tile.is-warn .psl-tile-value{color:#b45309}
  .psl-tile.is-bad{border-color:#dc2626;background:#fef2f2}
  .psl-tile.is-bad .psl-tile-value{color:#b91c1c}
  .psl-toolbar{display:flex;flex-wrap:wrap;gap:.65rem;align-items:flex-end;margin-bottom:1rem}
  .psl-field{display:flex;flex-direction:column;gap:.3rem;flex:1 1 140px}
  .psl-field label{font-size:10px;font-weight:700;text-transform:uppercase;color:#64748b}
  .psl-field input,.psl-field select{min-height:44px;border:1px solid #d0d5dd;border-radius:10px;padding:.45rem .75rem}
  .psl-btn{appearance:none;border:0;border-radius:10px;min-height:44px;padding:.5rem 1rem;font-weight:700;cursor:pointer}
  .psl-btn-primary{background:#ff6b2c;color:#fff}
  .psl-btn-ghost{background:#f1f5f9;color:#0b2545;border:1px solid #e2e8f0}
  .psl-btn-retry{min-height:32px;padding:.25rem .6rem;font-size:11px;background:#0b2545;color:#fff}
  .psl-btn-retry[disabled]{opacity:.5;cursor:default}
  #pslTable{font-size:12px}
  #pslTable td{vertical-align:middle}
  .psl-pill{display:inline-block;font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:.03em;padding:.2rem .5rem;border-radius:999px;white-space:nowrap}
  .psl-pill.is-yes{background:#dcfce7;color:#166534}
  .psl-pill.is-no{background:#fee2e2;color:#991b1b}
  .psl-pill.is-unknown{background:#f1f5f9;color:#475569}
  .psl-pill.is-local{background:#e0e7ff;color:#3730a3}
  .psl-pill.is-na{background:transparent;color:#94a3b8}
  .psl-pill.is-captured{background:#dcfce7;color:#166534}
  .psl-pill.is-authorized{background:#dbeafe;color:#1e40af}
  .psl-pill.is-pending{background:#fef3c7;color:#92400e}
  .psl-pill.is-voided,.psl-pill.is-refunded{background:#ede9fe;color:#5b21b6}
  .psl-pill.is-failed{background:#fee2e2;color:#991b1b}
  .psl-ref{font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:11px}
  .psl-muted{color:#64748b;font-size:11px}
  .psl-note{border-left:3px solid #f0b429;background:#fffbf0;padding:.6rem .85rem;border-radius:8px;font-size:12px;color:#713f12;margin-bottom:1rem}
  .psl-empty{text-align:center;padding:2.5rem 1rem;color:#64748b}
</style>

<div class="admin-page-header">
  <div class="container-fluid px-3 px-md-4">
    <h1>Picks Sales</h1>
    <p class="admin-page-header-sub mb-0">Every card sale, and whether the capper report knows about it.</p>
  </div>
</div>

<div class="container-fluid px-3 px-md-4 pb-5" id="psl-root">
  <div class="psl-tiles">
    <div class="psl-tile">
      <div class="psl-tile-label">Orders</div>
      <div class="psl-tile-value">{{ number_format($summary['orders']) }}</div>
    </div>
    <div class="psl-tile">
      <div class="psl-tile-label">Gross taken or held</div>
      <div class="psl-tile-value">${{ number_format($summary['gross_cents'] / 100, 2) }}</div>
    </div>
    <div class="psl-tile {{ $summary['unreported'] > 0 ? 'is-bad' : '' }}">
      <div class="psl-tile-label">Sale not reported</div>
      <div class="psl-tile-value">{{ number_format($summary['unreported']) }}</div>
    </div>
    <div class="psl-tile {{ $summary['local_only'] > 0 ? 'is-warn' : '' }}">
      <div class="psl-tile-label">Stored, never sent</div>
      <div class="psl-tile-value">{{ number_format($summary['local_only']) }}</div>
    </div>
    <div class="psl-tile {{ $summary['unsettled'] > 0 ? 'is-warn' : '' }}">
      <div class="psl-tile-label">Settlement not sent</div>
      <div class="psl-tile-value">{{ number_format($summary['unsettled']) }}</div>
    </div>
    <div class="psl-tile {{ $summary['at_risk'] > 0 ? 'is-bad' : '' }}">
      <div class="psl-tile-label">Possibly charged</div>
      <div class="psl-tile-value">{{ number_format($summary['at_risk']) }}</div>
    </div>
  </div>

  @if ($summary['at_risk'] > 0)
    <div class="psl-note">
      <strong>{{ $summary['at_risk'] }} checkout(s) reached the gateway and were never recorded.</strong>
      The card may have been charged. Look each <code>cart_ref</code> up as the invoice
      number in the Authorize.Net portal &mdash; <code>php artisan picks:reconcile-orders</code>
      prints the same list from the server.
    </div>
  @endif

  @unless (config('picks.purchase_api_active'))
    <div class="psl-note">
      <strong>Upstream reporting is off (PICKS_PURCHASE_API_ACTIVE).</strong>
      Sales are being stored here and not sent to the Experts app, so they read
      <span class="psl-pill is-local">local</span> rather than reported. Retry
      refuses while the switch is off &mdash; it would mark them sent without
      sending anything. Turn reporting on first, then clear the list.
    </div>
  @endunless

  @if ($summary['unreported'] > 0)
    <div class="psl-note">
      <strong>{{ $summary['unreported'] }} sale(s) never reached the capper report.</strong>
      Retry re-sends one; it is safe to press twice because upstream ignores a
      duplicate. It stops working once the pick locks, so these are worth
      clearing before the games start.
    </div>
  @endif

  <div class="psl-card">
    <form method="GET" class="psl-toolbar">
      <div class="psl-field">
        <label for="psl-q">Search</label>
        <input type="search" id="psl-q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="order, cart, member, play">
      </div>
      <div class="psl-field">
        <label for="psl-status">Gateway status</label>
        <select id="psl-status" name="status">
          <option value="">All</option>
          @foreach ($statuses as $status)
            <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>
          @endforeach
        </select>
      </div>
      <div class="psl-field">
        <label for="psl-type">Type</label>
        <select id="psl-type" name="purchase_type">
          <option value="">All</option>
          <option value="PREPAID" @selected(($filters['purchase_type'] ?? '') === 'PREPAID')>Pre-Paid</option>
          <option value="PAW" @selected(($filters['purchase_type'] ?? '') === 'PAW')>Pay After Win</option>
        </select>
      </div>
      <div class="psl-field">
        <label for="psl-reported">Needs attention</label>
        <select id="psl-reported" name="reported">
          <option value="">Everything</option>
          <option value="no" @selected(($filters['reported'] ?? '') === 'no')>Sale not reported</option>
          <option value="local" @selected(($filters['reported'] ?? '') === 'local')>Stored, never sent</option>
          <option value="unsettled" @selected(($filters['reported'] ?? '') === 'unsettled')>Settlement not sent</option>
          <option value="at_risk" @selected(($filters['reported'] ?? '') === 'at_risk')>Possibly charged</option>
        </select>
      </div>
      <div class="psl-field">
        <label for="psl-days">Last</label>
        <select id="psl-days" name="days">
          @foreach ([7 => '7 days', 30 => '30 days', 90 => '90 days', 365 => '1 year', 0 => 'All time'] as $value => $label)
            <option value="{{ $value }}" @selected((string) ($filters['days'] ?? 30) === (string) $value)>{{ $label }}</option>
          @endforeach
        </select>
      </div>
      <div class="psl-field" style="flex:0 0 auto">
        <button type="submit" class="psl-btn psl-btn-primary">Filter</button>
      </div>
      <div class="psl-field" style="flex:0 0 auto">
        <a href="{{ route('picks-sales.index') }}" class="psl-btn psl-btn-ghost" style="display:inline-flex;align-items:center;text-decoration:none">Reset</a>
      </div>
    </form>

    <div class="table-responsive">
      <table class="table table-striped" id="pslTable">
        <thead>
          <tr>
            <th>Bought</th>
            <th>Order</th>
            <th>Member</th>
            <th>Play</th>
            <th>Type</th>
            <th class="text-end">Amount</th>
            <th>Gateway</th>
            <th>Sale reported</th>
            <th>Settlement</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @forelse ($orders as $order)
            @php $gates = $ledger->gatesFor($order); @endphp
            <tr data-order-ref="{{ $order->order_ref }}">
              <td class="psl-muted">{{ $order->created_at?->format('d M Y H:i') }}</td>
              <td>
                <div class="psl-ref">{{ $order->order_ref }}</div>
                <div class="psl-muted">cart {{ $order->cart_ref ?: '—' }}</div>
              </td>
              <td class="psl-ref">{{ $order->member_ref }}</td>
              <td>
                {{ $order->play ?: '—' }}
                @if ($order->group_key)
                  <div class="psl-muted">package {{ $order->group_key }}</div>
                @endif
              </td>
              <td><span class="psl-muted">{{ $order->purchase_type }}</span></td>
              <td class="text-end">${{ number_format(((int) $order->amount_cents) / 100, 2) }}</td>
              <td>
                <span class="psl-pill is-{{ $order->status }}">{{ $order->status }}</span>
                @if ($order->status === 'pending' && $order->charge_attempted_at)
                  <div class="psl-muted" title="The gateway was reached and the answer was never recorded.">may be charged</div>
                @endif
                @if ($order->gateway_transaction_id)
                  {{-- The value you search for in the Authorize.Net portal. --}}
                  <div class="psl-ref psl-muted">txn {{ $order->gateway_transaction_id }}</div>
                @endif
                @if ($order->card_brand || $order->card_last4)
                  <div class="psl-muted">{{ $order->card_brand }} {{ $order->card_last4 ? '••'.$order->card_last4 : '' }}</div>
                @endif
              </td>
              <td>
                <span class="psl-pill is-{{ str_replace('/', '', $gates['sale']) }}" data-psl-sale>{{ $gates['sale'] }}</span>
                @if ($gates['sale'] === 'no' && data_get($order->meta, 'sale.report_message'))
                  <div class="psl-muted">{{ data_get($order->meta, 'sale.report_message') }}</div>
                @endif
                @if ($gates['sale'] === 'unknown')
                  <div class="psl-muted" title="Written before the sale flag existed.">no record either way</div>
                @endif
                @if ($gates['sale'] === 'local')
                  <div class="psl-muted" title="PICKS_PURCHASE_API_ACTIVE was off, so nothing was sent.">stored here only</div>
                @endif
              </td>
              <td>
                <span class="psl-pill is-{{ str_replace('/', '', $gates['settlement']) }}">{{ $gates['settlement'] }}</span>
              </td>
              <td class="text-end">
                @if (in_array($gates['sale'], ['no', 'unknown', 'local'], true))
                  <button type="button" class="psl-btn psl-btn-retry" data-psl-retry>Retry</button>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="10" class="psl-empty">No sales match those filters.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{ $orders->links() }}
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
  window.PicksSalesConfig = {
    reportUrl: @json(url('/api/v1/picks-sales')),
    csrfToken: @json(csrf_token()),
  };
</script>
<script src="{{ asset('js/modules/picks/sales-ledger.js') }}?v=1"></script>
@endpush
