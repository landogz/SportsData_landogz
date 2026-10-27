@extends('auth.layouts')

@section('content')
<style>
    .page-header {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        color: white;
        padding: 2rem 0;
        margin-bottom: 2rem;
        border-radius: 0 0 20px 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    .page-header h1 { font-weight: 700; font-size: 2.2rem; margin: 0; text-shadow: 0 2px 4px rgba(0,0,0,0.3); }
    .page-header .breadcrumb { background: transparent; padding: 0; margin: 0; font-size: 0.9rem; opacity: 0.9; }
    .page-header .breadcrumb-item + .breadcrumb-item::before { content: ">"; color: rgba(255,255,255,0.7); }
    .page-header .breadcrumb-item a { color: rgba(255,255,255,0.9); text-decoration: none; }
    .page-header .breadcrumb-item a:hover { color: white; text-decoration: underline; }
    .page-header .breadcrumb-item.active { color: white; }
    .email-list-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 24px rgba(0,0,0,0.08);
        border: 1px solid #e9ecef;
        overflow: hidden;
    }
    .email-list-card .card-header {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-bottom: 2px solid #dee2e6;
        padding: 1rem 1.5rem;
        font-weight: 600;
        color: #2c3e50;
    }
    /* DataTable: borders, spacing, toolbar & footer */
    #emailListTable {
        border-collapse: collapse;
    }
    #emailListTable thead th {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-bottom: 2px solid #dee2e6;
        padding: 0.75rem 1rem;
        font-weight: 600;
        color: #495057;
        font-size: 0.875rem;
    }
    #emailListTable tbody td {
        border: 1px solid #dee2e6;
        padding: 0.75rem 1rem;
        vertical-align: middle;
        font-size: 0.9rem;
    }
    #emailListTable tbody tr:nth-of-type(even) { background-color: rgba(0,0,0,.02); }
    #emailListTable tbody tr:hover { background-color: rgba(0,123,255,.06); }
    #emailListTable .actions-cell {
        white-space: nowrap;
        padding: 0.5rem 1rem;
    }
    #emailListTable .actions-cell .btn {
        padding: 0.4rem 0.6rem;
        font-size: 0.8rem;
        margin-left: 0.25rem;
    }
    #emailListTable .actions-cell .btn:first-child { margin-left: 0; }
    /* DataTables wrapper: toolbar & footer */
    .email-list-card .dataTables_wrapper {
        padding: 1rem 1.5rem;
    }
    .email-list-card .dataTables_wrapper .row:first-child {
        margin-bottom: 1rem;
        align-items: center;
    }
    .email-list-card .dataTables_length label,
    .email-list-card .dataTables_filter label {
        margin: 0;
        font-size: 0.9rem;
        color: #495057;
    }
    .email-list-card .dataTables_length select {
        margin: 0 0.35rem;
        padding: 0.4rem 2rem 0.4rem 0.6rem;
        border: 1px solid #ced4da;
        border-radius: 6px;
        font-size: 0.9rem;
    }
    .email-list-card .dataTables_filter input {
        margin-left: 0.5rem;
        padding: 0.5rem 0.75rem;
        border: 1px solid #ced4da;
        border-radius: 6px;
        font-size: 0.9rem;
        min-width: 200px;
    }
    .email-list-card .dataTables_filter input:focus {
        border-color: #86b7fe;
        outline: 0;
        box-shadow: 0 0 0 0.2rem rgba(13,110,253,.25);
    }
    .email-list-card .dataTables_wrapper .row:last-child {
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid #dee2e6;
        align-items: center;
    }
    .email-list-card .dataTables_info {
        font-size: 0.9rem;
        color: #6c757d;
    }
    .email-list-card .dataTables_paginate {
        padding: 0;
    }
    .email-list-card .dataTables_paginate .paginate_button {
        padding: 0.35rem 0.75rem;
        margin-left: 2px;
        border-radius: 6px;
        font-size: 0.9rem;
    }
    .email-list-card .dataTables_paginate .paginate_button.current {
        background: #0d6efd !important;
        border-color: #0d6efd !important;
        color: #fff !important;
    }
    .email-list-bulk-bar{
        display:none;align-items:center;flex-wrap:wrap;gap:.55rem;
        margin:0 1.5rem 0;padding:.75rem .9rem;border-radius:12px;
        background:linear-gradient(135deg,#0b2545,#163a66);color:#fff;
    }
    .email-list-bulk-bar.is-open{display:flex}
    .email-list-bulk-count{font-weight:800;font-size:.9rem;margin-right:.25rem}
    .email-list-bulk-bar .btn{min-height:40px}
    .email-list-check{width:18px;height:18px;accent-color:#0d6efd;cursor:pointer}
    #emailListTable tbody tr.is-selected{background-color:rgba(13,110,253,.12)}
    @media (max-width:767px){
        .email-list-bulk-bar .btn{flex:1 1 calc(50% - .55rem);min-width:140px}
        .email-list-bulk-count{width:100%}
        .email-list-card .card-header .btn{min-height:44px}
    }
    .email-list-purge-table{margin:0}
    .email-list-purge-table th,.email-list-purge-table td{font-size:.875rem;word-break:break-word}
    .email-list-purge-table .email-list-check{width:18px;height:18px;min-width:18px}
    .email-list-purge-table tbody tr.is-selected{background-color:rgba(220,53,69,.08)}
    .email-list-purge-empty{color:#6c757d;padding:1.25rem 0;margin:0}
    .email-list-purge-toolbar{display:flex;flex-wrap:wrap;align-items:center;gap:.5rem;margin-bottom:.75rem}
    .email-list-purge-toolbar .btn{min-height:44px}
    #emailListPurgeModal .modal-dialog{max-width:min(920px,calc(100vw - 1.5rem))}
    #emailListPurgeModal .btn{min-height:44px}
    #emailListPurgeModal .email-list-purge-check-cell{width:44px;min-width:44px;text-align:center;vertical-align:middle}
</style>
<div class="page-header">
    <div class="p-2">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Email List</li>
            </ol>
        </nav>
        <h1>Email List</h1>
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

            <div
                class="email-list-card"
                id="email-list-root"
                data-csrf="{{ csrf_token() }}"
                data-bulk-url="{{ url('/api/v1/email-list/bulk') }}"
                data-purge-preview-url="{{ url('/api/v1/email-list/purge-preview') }}"
                data-purge-url="{{ url('/api/v1/email-list/purge') }}"
            >
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <span><i class="bi bi-envelope-at me-2"></i>Subscribers</span>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" class="btn btn-outline-danger btn-sm" data-email-list-preview-bots>
                            <i class="bi bi-bug"></i> Preview bots
                        </button>
                        <a href="{{ route('email-list.create') }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-lg me-1"></i> Add entry
                        </a>
                    </div>
                </div>
                <div class="email-list-bulk-bar" data-email-list-bulk-bar aria-live="polite">
                    <span class="email-list-bulk-count"><span data-email-list-selected-count>0</span> selected</span>
                    <button type="button" class="btn btn-sm btn-danger" data-email-list-bulk="delete">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-light" data-email-list-bulk="clear">Clear</button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table id="emailListTable" class="table table-bordered table-striped table-hover align-middle mb-0 w-100">
                            <thead>
                                <tr>
                                    <th class="no-sort text-center" style="width:48px;">
                                        <input type="checkbox" class="email-list-check" data-email-list-select-all aria-label="Select all on this page">
                                    </th>
                                    <th>Email</th>
                                    <th>Name</th>
                                    <th>Added</th>
                                    <th class="text-end no-sort">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($entries as $entry)
                                    <tr data-id="{{ $entry->id }}">
                                        <td class="text-center">
                                            <input
                                                type="checkbox"
                                                class="email-list-check"
                                                data-email-list-row-check
                                                value="{{ $entry->id }}"
                                                aria-label="Select {{ $entry->email }}"
                                            >
                                        </td>
                                        <td>{{ $entry->email }}</td>
                                        <td>{{ $entry->name ?? '—' }}</td>
                                        <td>{{ $entry->created_at->format('M j, Y') }}</td>
                                        <td class="text-end actions-cell">
                                            <a href="{{ route('email-list.edit', $entry) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                                            <form action="{{ route('email-list.destroy', $entry->id) }}" method="POST" class="d-inline email-list-delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Remove"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted py-4">No entries yet. <a href="{{ route('email-list.create') }}">Add your first entry</a>.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="emailListPurgeModal" tabindex="-1" aria-labelledby="emailListPurgeTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0" id="emailListPurgeTitle">Preview bots</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small mb-2" data-email-list-purge-summary>Real member accounts stay on the list.</p>
                <div class="email-list-purge-toolbar" data-email-list-purge-toolbar hidden>
                    <span class="small text-muted"><span data-email-list-purge-selected-count>0</span> selected</span>
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-email-list-purge-select="all">Select all</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-email-list-purge-select="junk">Junk hosts</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-email-list-purge-select="none">Clear</button>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-striped table-bordered email-list-purge-table mb-0">
                        <thead>
                            <tr>
                                <th class="email-list-purge-check-cell">
                                    <input type="checkbox" class="email-list-check" data-email-list-purge-select-all aria-label="Select all flagged emails">
                                </th>
                                <th>Email</th>
                                <th>Name</th>
                                <th>Why flagged</th>
                            </tr>
                        </thead>
                        <tbody data-email-list-purge-rows></tbody>
                    </table>
                </div>
                <p class="email-list-purge-empty" data-email-list-purge-empty hidden>No suspected bot emails.</p>
            </div>
            <div class="modal-footer flex-wrap gap-2">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" data-email-list-purge-confirm disabled>Delete selected</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(function() {
    // Delete confirmation with SweetAlert2
    $(document).on('submit', 'form.email-list-delete-form', function(e) {
        e.preventDefault();
        var form = this;
        Swal.fire({
            title: 'Remove entry?',
            text: 'This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, remove it'
        }).then(function(result) {
            if (result.isConfirmed) {
                form.submit();
            }
        });
        return false;
    });

    @if($entries->isNotEmpty())
    $('#emailListTable').DataTable({
        order: [[3, 'desc']],
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
        columnDefs: [
            { orderable: false, searchable: false, targets: [0, 4] }
        ],
        language: {
            search: '',
            searchPlaceholder: 'Search...',
            lengthMenu: 'Show _MENU_ entries',
            info: 'Showing _START_ to _END_ of _TOTAL_ entries',
            infoEmpty: 'No entries',
            infoFiltered: '(filtered from _MAX_)',
            paginate: { first: 'First', last: 'Last', next: 'Next', previous: 'Previous' }
        }
    });
    @endif
});
</script>
<script src="https://cdn.jsdelivr.net/npm/axios@1.7.7/dist/axios.min.js"></script>
<script src="{{ asset('js/modules/email-list/index.js') }}?v=3"></script>
@endpush
@endsection
