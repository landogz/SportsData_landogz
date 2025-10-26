@extends('auth.layouts')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0 text-primary">
            <i class="bi bi-calendar2-event"></i> NFL Upcoming Games
        </h2>
        <a href="{{ route('nfl.create') }}" class="btn btn-dark shadow-sm px-4">
            <i class="bi bi-plus-circle"></i> Add New Game
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white border-bottom">
            <h5 class="card-title mb-0">
                <i class="bi bi-table"></i> Games Management
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="nflGamesTable" class="table table-striped table-hover" style="width:100%">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Event ID</th>
                            <th>Event Name</th>
                            <th>Game Date</th>
                            <th>Teams</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Data will be loaded via AJAX -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- DataTables Scripts -->
<script>
// Wait for jQuery to be available
function initializeNFLDataTable() {
    if (typeof $ !== 'undefined') {
        $('#nflGamesTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('nflgames.datatable') }}",
            type: 'GET'
        },
        columns: [
            { 
                data: 'id', 
                name: 'id',
                visible: false
            },
            { 
                data: 'event_id', 
                name: 'event_id',
                className: 'text-center'
            },
            { 
                data: 'event_name', 
                name: 'event_name',
                className: 'text-start'
            },
            { 
                data: 'game_date', 
                name: 'game_date',
                className: 'text-center',
                render: function(data, type, row) {
                    if (data) {
                        return new Date(data).toLocaleDateString('en-US', {
                            year: 'numeric',
                            month: 'short',
                            day: '2-digit',
                            hour: '2-digit',
                            minute: '2-digit'
                        });
                    }
                    return '-';
                }
            },
            { 
                data: 'teams', 
                name: 'teams',
                className: 'text-center',
                orderable: false,
                searchable: false
            },
            { 
                data: 'status', 
                name: 'status',
                className: 'text-center',
                render: function(data, type, row) {
                    const now = new Date();
                    const gameDate = new Date(row.game_date);
                    const diffTime = gameDate - now;
                    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                    
                    if (diffDays < 0) {
                        return '<span class="badge bg-secondary">Completed</span>';
                    } else if (diffDays === 0) {
                        return '<span class="badge bg-warning">Today</span>';
                    } else if (diffDays <= 7) {
                        return '<span class="badge bg-info">Upcoming</span>';
                    } else {
                        return '<span class="badge bg-primary">Future</span>';
                    }
                }
            },
            { 
                data: 'actions', 
                name: 'actions',
                className: 'text-center',
                orderable: false,
                searchable: false,
                render: function(data, type, row) {
                    return `
                        <div class="btn-group" role="group">
                            <a href="/nflgames/${row.event_id}/edit" class="btn btn-sm btn-primary" title="Edit Game">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-danger" onclick="deleteNFLGame(${row.event_id}, '${row.event_name}')" title="Delete Game">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    `;
                }
            }
        ],
        order: [[3, 'desc']], // Sort by game date descending
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        language: {
            processing: '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>',
            emptyTable: "No games available",
            zeroRecords: "No matching games found"
        },
        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
             '<"row"<"col-sm-12"tr>>' +
             '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        responsive: true,
        autoWidth: false
    });
    } else {
        // Retry after a short delay if jQuery is not yet loaded
        setTimeout(initializeNFLDataTable, 100);
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    initializeNFLDataTable();
});

function viewGameDetails(eventId) {
    // You can implement a modal or redirect to a details page
    window.location.href = `/nflgames/${eventId}/edit`;
}

// Delete NFL Game Function
function deleteNFLGame(eventId, eventName) {
    Swal.fire({
        title: 'Are you sure?',
        text: `You are about to delete the game "${eventName}". This action cannot be undone!`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading
            Swal.fire({
                title: 'Deleting...',
                text: 'Please wait while we delete the game.',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            // Make AJAX request to delete
            fetch(`/nflgames/${eventId}/delete`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: 'Deleted!',
                        text: data.message || 'Game has been deleted successfully.',
                        icon: 'success',
                        confirmButtonColor: '#007bff'
                    }).then(() => {
                        // Reload the DataTable
                        $('#nflGamesTable').DataTable().ajax.reload();
                    });
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: data.message || 'An error occurred while deleting the game.',
                        icon: 'error',
                        confirmButtonColor: '#dc3545'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    title: 'Error!',
                    text: 'An unexpected error occurred while deleting the game.',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
            });
        }
    });
}
</script>
@endsection
