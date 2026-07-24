@extends('auth.layouts')
@section('content')

<!-- Professional Styles -->
<style>
    .page-header {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        color: white;
        padding: 2rem 0;
        margin-bottom: 2rem;
        border-radius: 0 0 20px 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    .page-header h1 {
        font-weight: 700;
        font-size: 2.2rem;
        margin: 0;
        text-shadow: 0 2px 4px rgba(0,0,0,0.3);
    }
    
    .breadcrumb {
        background: transparent;
        padding: 0;
        margin: 0;
        font-size: 0.9rem;
        opacity: 0.9;
    }
    
    .breadcrumb-item + .breadcrumb-item::before {
        content: ">";
        color: rgba(255,255,255,0.7);
    }
    
    .breadcrumb-item a {
        color: rgba(255,255,255,0.9);
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    .breadcrumb-item a:hover {
        color: white;
        text-decoration: underline;
        opacity: 1;
    }
    
    .breadcrumb-item.active {
        color: white;
    }
    
    .main-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        border: none;
        overflow: hidden;
        margin-bottom: 2rem;
    }
    
    .section-header {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-bottom: 3px solid #007bff;
        padding: 1.5rem 2rem;
        margin: 0;
    }
    
    .section-title {
        font-weight: 700;
        color: #2c3e50;
        font-size: 1.3rem;
        margin: 0;
        display: flex;
        align-items: center;
    }
    
    .section-title i {
        margin-right: 0.75rem;
        color: #007bff;
        font-size: 1.4rem;
    }
    
    .btn-add {
        background: linear-gradient(135deg, #ff6000 0%, #e55a00 100%);
        border: none;
        border-radius: 10px;
        padding: 0.75rem 2rem;
        font-weight: 600;
        color: white;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(255, 96, 0, 0.3);
        display: inline-flex;
        align-items: center;
        font-size: 1rem;
        text-decoration: none;
    }
    
    .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(255, 96, 0, 0.4);
        color: white;
    }
    
    .btn-add i {
        margin-right: 0.5rem;
        font-size: 1.1rem;
    }
    
    .table-container {
        padding: 1.5rem 2rem;
    }
    
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
        margin-bottom: 1rem;
    }
    
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        border-radius: 8px;
        margin: 0 2px;
        /* padding: 0.5rem 0.75rem; */
        border: 1px solid #dee2e6;
        background: white;
        color: #495057;
        transition: all 0.3s ease;
    }
    
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: #007bff;
        color: white;
        border-color: #007bff;
    }
    
    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: #007bff;
        color: white;
        border-color: #007bff;
    }
    
    .dataTables_wrapper .dataTables_filter input {
        border-radius: 8px;
        border: 2px solid #e9ecef;
        padding: 0.5rem 1rem;
        transition: all 0.3s ease;
    }
    
    .dataTables_wrapper .dataTables_filter input:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }
    
    .dataTables_wrapper .dataTables_length select {
        border-radius: 8px;
        border: 2px solid #e9ecef;
        padding: 0.5rem;
        transition: all 0.3s ease;
    }
    
    .dataTables_wrapper .dataTables_length select:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }
</style>

<div class="container-fluid">
    <!-- Professional Header -->
    <div class="page-header">
        <div class="p-2">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('cbfgames.index') }}">Home</a></li>
                    <li class="breadcrumb-item active">CFB Upcoming Games</li>
                </ol>
            </nav>
            <h1>CFB Upcoming Games</h1>
        </div>
    </div>

    <div class="">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div></div>
            <div class="d-flex gap-2">
                <a href="{{ route('cbfcurrentgames.index2') }}" class="btn-add" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%); box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);">
                    <i class="bi bi-calendar2-event"></i> Current Games
                </a>
                <a href="{{ route('cbf.create') }}" class="btn-add">
                    <i class="bi bi-plus-circle"></i> Add New Game
                </a>
            </div>
        </div>

        <div class="main-card">
            <div class="section-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="section-title mb-0">
                    <i class="bi bi-table"></i>
                    Games Management
                </h5>
                <div class="d-flex align-items-center gap-2">
                    <label for="seasonFilter" class="mb-0 fw-semibold">Season:</label>
                    <select id="seasonFilter" class="form-select form-select-sm" style="width:auto;">
                        <option value="">All Seasons</option>
                        <option value="2026-2027">2026-2027</option>
                        <option value="2025-2026">2025-2026</option>
                    </select>
                </div>
            </div>
            <div class="table-container">
                <div class="table-responsive">
                    <table id="cfbGamesTable" class="table table-striped table-hover" style="width:100%">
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
</div>

<!-- DataTables Scripts -->
<script>
// Wait for jQuery to be available
function initializeCFBDataTable() {
    if (typeof $ !== 'undefined') {
        var cfbTable = $('#cfbGamesTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('cbfgames.datatable') }}",
            type: 'GET',
            data: function (d) {
                d.season = $('#seasonFilter').val();
            }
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
                            <a href="/cbfgames/${row.event_id}/edit" class="btn btn-sm btn-primary" title="Edit Game">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-danger" onclick="deleteGame(${row.event_id}, '${row.event_name}')" title="Delete Game">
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

    $('#seasonFilter').off('change').on('change', function () {
        cfbTable.ajax.reload();
    });
    } else {
        // Retry after a short delay if jQuery is not yet loaded
        setTimeout(initializeCFBDataTable, 100);
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    initializeCFBDataTable();
});

function viewGameDetails(eventId) {
    // You can implement a modal or redirect to a details page
    window.location.href = `/cbfgames/${eventId}/edit`;
}

// Delete Game Function
function deleteGame(eventId, eventName) {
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
            fetch(`/cbfgames/${eventId}/delete`, {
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
                        $('#cfbGamesTable').DataTable().ajax.reload();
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
