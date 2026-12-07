@extends('auth.layouts')

@section('content')
@php
  $orders = ($page['orders'] ?? []);
@endphp
@include('auth.members.partials.styles')
@include('auth.members.partials.header', [
  'mcTitle' => 'Orders',
  'mcSubtitle' => 'Your subscription, token, and promo history in one place.',
])

<div class="container-fluid px-3 px-md-4 mc-page mc-wrap">
  <div class="mc-card">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
      <p class="mc-card-title mb-0">Order history</p>
      <a href="{{ route('subscriptions') }}" class="mc-btn mc-btn-primary" style="width:auto;">New plan</a>
    </div>
    @if(count($orders))
      <div class="mc-table-wrap">
        <table class="mc-table" id="mcOrdersTable">
          <thead>
            <tr>
              <th>When</th>
              <th>Type</th>
              <th>Description</th>
              <th>Amount</th>
              <th>Ends</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            @foreach($orders as $order)
              <tr>
                <td>{{ $order['created_at'] }}</td>
                <td>{{ $order['kind_label'] ?? ucfirst($order['kind']) }}</td>
                <td>{{ $order['label'] }}</td>
                <td>{{ $order['amount_label'] }}</td>
                <td>{{ $order['ends_at_label'] ?? '—' }}</td>
                <td>
                  <span class="mc-badge {{ in_array($order['status'], ['paid','redeemed'], true) ? 'is-active' : 'is-none' }}">
                    {{ $order['status'] }}
                  </span>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @else
      <div class="mc-empty">
        <i class="bi bi-bag"></i>
        No orders yet.
        <div class="mt-3 d-flex flex-wrap gap-2 justify-content-center">
          <a href="{{ route('subscriptions') }}" class="mc-btn mc-btn-primary">Browse plans</a>
          <a href="{{ route('token') }}" class="mc-btn mc-btn-ghost">Token offers</a>
        </div>
      </div>
    @endif
  </div>
</div>
@endsection

@push('scripts')
@include('auth.members.partials.scripts')
<script>
  (function () {
    if (typeof jQuery === 'undefined' || !jQuery.fn.DataTable) return;
    var $t = jQuery('#mcOrdersTable');
    if (!$t.length || !$t.find('tbody tr').length) return;
    $t.DataTable({
      order: [[0, 'desc']],
      pageLength: 10,
      responsive: true,
      language: { search: 'Filter:', emptyTable: 'No orders' },
    });
  })();
</script>
@endpush
