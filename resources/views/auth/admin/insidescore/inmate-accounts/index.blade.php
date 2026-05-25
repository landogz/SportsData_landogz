@extends('auth.layouts')

@section('content')
<style>
    .page-header { background: linear-gradient(135deg, #007bff 0%, #0056b3 100%); color: white; padding: 2rem 0; margin-bottom: 2rem; border-radius: 0 0 20px 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
    .page-header h1 { font-weight: 700; font-size: 2.2rem; margin: 0; }
    .page-header .breadcrumb { background: transparent; padding: 0; margin: 0; font-size: 0.9rem; opacity: 0.9; }
    .page-header .breadcrumb-item a { color: rgba(255,255,255,0.9); text-decoration: none; }
    .page-header .breadcrumb-item.active { color: white; }
    .insidescore-card { background: #fff; border-radius: 12px; box-shadow: 0 4px 24px rgba(0,0,0,0.08); border: 1px solid #e9ecef; overflow: hidden; }
    .insidescore-card .card-header { background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-bottom: 2px solid #dee2e6; padding: 1rem 1.5rem; font-weight: 600; color: #2c3e50; }
    .insidescore-card .table td, .insidescore-card .table th { vertical-align: middle; font-size: 0.9rem; }
    .insidescore-card .dataTables_wrapper { padding: 1rem 1.5rem; }
    .insidescore-card .dataTables_wrapper .row:first-child { margin-bottom: 1rem; align-items: center; }
    .insidescore-card .dataTables_length label, .insidescore-card .dataTables_filter label { margin: 0; font-size: 0.9rem; color: #495057; }
    .insidescore-card .dataTables_filter input { margin-left: 0.5rem; padding: 0.5rem 0.75rem; border: 1px solid #ced4da; border-radius: 6px; min-width: 180px; }
    .insidescore-card .dataTables_wrapper .row:last-child { margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #dee2e6; }
    .insidescore-card .actions-cell { white-space: nowrap; }
    .insidescore-card .actions-cell .btn { margin-left: 0.25rem; }
    .insidescore-card .actions-cell .btn:first-child { margin-left: 0; }
    .sub-exp-today { color: #dc3545; font-weight: 500; }
</style>
<div class="page-header">
    <div class="p-2">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('inmate-accounts.index') }}">Insidescore</a></li>
                <li class="breadcrumb-item active">Inmate Accounts</li>
            </ol>
        </nav>
        <h1>Inmate Accounts</h1>
    </div>
</div>

<section class="section">
    <div class="row">
        <div class="col-12">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="insidescore-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-person-lines-fill me-2"></i>Accounts</span>
                    <a href="{{ route('inmate-accounts.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i> Add</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table id="inmateAccountsTable" class="table table-bordered table-striped table-hover align-middle mb-0 w-100">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Inmate ID</th>
                                    <th>Sub Options</th>
                                    <th>Sub Exp</th>
                                    <th>SMS Number</th>
                                    <th>SMS Exp</th>
                                    <th>Facility</th>
                                    <th>Corrlinks Account</th>
                                    <th>2nd Corrlinks Account</th>
                                    <th>Pay date</th>
                                    <th>Pay method</th>
                                    <th class="text-end">Amount</th>
                                    <th class="text-end no-sort">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($items as $item)
                                    <tr>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->inmate_id ?? '—' }}</td>
                                        <td>{{ $item->sub_options ?? '—' }}</td>
                                        <td><span @if($item->sub_exp_date && !$item->sub_exp_date->isFuture()) class="sub-exp-today" @endif>{{ $item->sub_exp_date ? $item->sub_exp_date->format('Y-m-d') : '—' }}</span></td>
                                        <td>{{ $item->sms_number ?? '—' }}</td>
                                        <td>{{ $item->sms_exp_date ? $item->sms_exp_date->format('Y-m-d') : '—' }}</td>
                                        <td>{{ $item->inmateFacility?->name ?? '—' }}</td>
                                        <td>{{ $item->corrlinksAccount?->username ?? '—' }}</td>
                                        <td>{{ $item->secondCorrlinksAccount?->username ?? '—' }}</td>
                                        <td>{{ $item->payment_date ? $item->payment_date->format('Y-m-d') : '—' }}</td>
                                        <td>{{ $item->payment_method ? ($paymentMethodChoices[$item->payment_method] ?? $item->payment_method) : '—' }}</td>
                                        <td class="text-end">{{ $item->payment_amount !== null ? number_format((float) $item->payment_amount, 2) : '—' }}</td>
                                        <td class="text-end actions-cell">
                                            <button type="button"
                                                class="btn btn-sm btn-outline-secondary btn-payment-history"
                                                title="Payment history"
                                                data-url="{{ route('inmate-accounts.payment-history', $item) }}"
                                                data-name="{{ $item->name }}">
                                                <i class="bi bi-clock-history me-1"></i> Payment history
                                            </button>
                                            <a href="{{ route('inmate-accounts.edit', $item) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                                            <form action="{{ route('inmate-accounts.destroy', $item) }}" method="POST" class="d-inline insidescore-delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="13" class="text-center text-muted py-4">No inmate accounts yet. <a href="{{ route('inmate-accounts.create') }}">Add one</a>.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="paymentHistoryModal" tabindex="-1" aria-labelledby="paymentHistoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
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

@push('scripts')
<script>
$(function() {
    var paymentHistoryModalEl = document.getElementById('paymentHistoryModal');
    var paymentHistoryModal = paymentHistoryModalEl ? new bootstrap.Modal(paymentHistoryModalEl) : null;

    $(document).on('click', '.btn-payment-history', function() {
        if (!paymentHistoryModal) return;
        var $btn = $(this);
        var url = $btn.data('url');
        var name = $btn.data('name') || 'Account';
        $('#paymentHistoryModalLabel').text('Payment history — ' + name);
        $('#paymentHistoryModalBody').html('<div class="text-center py-4"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading…</span></div></div>');
        paymentHistoryModal.show();
        $.get(url).done(function(html) {
            $('#paymentHistoryModalBody').html(html);
        }).fail(function() {
            $('#paymentHistoryModalBody').html('<p class="text-danger mb-0">Could not load payment history.</p>');
        });
    });

    $(document).on('submit', 'form.insidescore-delete-form', function(e) {
        e.preventDefault();
        var form = this;
        Swal.fire({ title: 'Delete this record?', text: 'This action cannot be undone.', icon: 'warning', showCancelButton: true, confirmButtonColor: '#dc3545', cancelButtonColor: '#6c757d', confirmButtonText: 'Yes, delete it' }).then(function(result) {
            if (result.isConfirmed) form.submit();
        });
        return false;
    });
    @if($items->isNotEmpty())
    $('#inmateAccountsTable').DataTable({
        order: [[0, 'asc']],
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
        columnDefs: [{ orderable: false, targets: 'no-sort' }],
        language: { search: '', searchPlaceholder: 'Search...', lengthMenu: 'Show _MENU_ entries', info: 'Showing _START_ to _END_ of _TOTAL_ entries', infoEmpty: 'No entries', infoFiltered: '(filtered from _MAX_)', paginate: { first: 'First', last: 'Last', next: 'Next', previous: 'Previous' } }
    });
    @endif
});
</script>
@endpush
@endsection
