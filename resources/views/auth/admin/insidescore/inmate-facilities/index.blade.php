@extends('auth.layouts')

@section('content')
@include('auth.admin.insidescore.partials.styles')

@include('auth.partials.admin-page-header', [
    'title' => 'Inmate Facilities',
    'crumbs' => [
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Insidescore', 'url' => route('inmate-facilities.index')],
        ['label' => 'Inmate Facilities'],
    ],
])

<section class="section ie-admin ie-admin-wrap px-3 px-md-4">
    <div class="row">
        <div class="col-12">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="insidescore-card">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <span><i class="bi bi-building me-2"></i>Facilities</span>
                    <a href="{{ route('inmate-facilities.create') }}" class="btn ie-btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i> Add</a>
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
        Swal.fire({
            title: 'Delete this facility?',
            text: 'This cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete'
        }).then(function(result) {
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
