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
    .insidescore-card .table td, .insidescore-card .table th { vertical-align: middle; }
    .insidescore-card .dataTables_wrapper { padding: 1rem 1.5rem; }
    .insidescore-card .dataTables_wrapper .row:first-child { margin-bottom: 1rem; align-items: center; }
    .insidescore-card .dataTables_length label, .insidescore-card .dataTables_filter label { margin: 0; font-size: 0.9rem; color: #495057; }
    .insidescore-card .dataTables_filter input { margin-left: 0.5rem; padding: 0.5rem 0.75rem; border: 1px solid #ced4da; border-radius: 6px; min-width: 180px; }
    .insidescore-card .dataTables_wrapper .row:last-child { margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #dee2e6; }
    .insidescore-card .actions-cell { white-space: nowrap; }
    .insidescore-card .actions-cell .btn { margin-left: 0.25rem; }
    .insidescore-card .actions-cell .btn:first-child { margin-left: 0; }
</style>
<div class="page-header">
    <div class="p-2">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('inmate-facilities.index') }}">Insidescore</a></li>
                <li class="breadcrumb-item active">Inmate Facilities</li>
            </ol>
        </nav>
        <h1>Inmate Facilities</h1>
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
                    <span><i class="bi bi-building me-2"></i>Facilities</span>
                    <a href="{{ route('inmate-facilities.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i> Add</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table id="inmateFacilitiesTable" class="table table-bordered table-striped table-hover align-middle mb-0 w-100">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Address</th>
                                    <th>City</th>
                                    <th>State</th>
                                    <th>Zip Code</th>
                                    <th class="text-end no-sort">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($items as $item)
                                    <tr>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->address ?? '—' }}</td>
                                        <td>{{ $item->city ?? '—' }}</td>
                                        <td>{{ $item->state ?? '—' }}</td>
                                        <td>{{ $item->zip_code ?? '—' }}</td>
                                        <td class="text-end actions-cell">
                                            <a href="{{ route('inmate-facilities.edit', $item) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                                            <form action="{{ route('inmate-facilities.destroy', $item) }}" method="POST" class="d-inline insidescore-delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center text-muted py-4">No facilities yet. <a href="{{ route('inmate-facilities.create') }}">Add one</a>.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
$(function() {
    $(document).on('submit', 'form.insidescore-delete-form', function(e) {
        e.preventDefault();
        var form = this;
        Swal.fire({ title: 'Delete this record?', text: 'This action cannot be undone.', icon: 'warning', showCancelButton: true, confirmButtonColor: '#dc3545', cancelButtonColor: '#6c757d', confirmButtonText: 'Yes, delete it' }).then(function(result) {
            if (result.isConfirmed) form.submit();
        });
        return false;
    });
    @if($items->isNotEmpty())
    $('#inmateFacilitiesTable').DataTable({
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
