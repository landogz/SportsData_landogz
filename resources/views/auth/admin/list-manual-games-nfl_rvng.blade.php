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
    
    .form-control, .form-select {
        border-radius: 10px;
        border: 2px solid #e9ecef;
        padding: 0.25rem 1rem;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }
    
    .btn {
        border-radius: 10px;
        padding: 0.5rem 1rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        border: none;
        box-shadow: 0 5px 15px rgba(0, 123, 255, 0.3);
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(0, 123, 255, 0.4);
        color: white;
    }
    
    .btn-success {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
        box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
    }
    
    .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(40, 167, 69, 0.4);
        color: white;
    }
    
    /* Adjust table spacing and alignment */
    .table td, .table th {
        vertical-align: middle;
        padding: 10px 12px;
    }

    /* Make Home/Away RVNG columns aligned and equal */
    .rvng-input {
        width: 150px;
        text-align: center;
        margin-right: 8px;
        border: 2px solid #e9ecef;
        border-radius: 10px;
        padding: 0.5rem 0.75rem;
        font-size: 0.9rem;
        display: inline-block;
        transition: all 0.3s ease;
    }
    
    .rvng-input:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    /* Make both RVNG columns consistent width */
    .table th:nth-child(5),
    .table th:nth-child(6),
    .table td:nth-child(5),
    .table td:nth-child(6) {
        width: 160px;
    }

    /* Add space between Away RVNG and Action button */
    .save-rvng {
        margin-left: 5px;
    }

    /* Optional: make columns more readable */
    .table-striped > tbody > tr:nth-of-type(odd) {
        background-color: #f8f9fa;
    }
    
    /* Pagination Styling - Hide duplicate elements */
    .pagination-info,
    .pagination-wrapper p,
    .pagination .showing,
    .pagination .text-muted,
    .pagination .small,
    .flex.justify-between.items-center,
    .flex.items-center.justify-between {
        display: none !important;
    }
    
    /* Hide any large chevron/arrow icons */
    svg,
    .pagination svg,
    .pagination .page-link svg,
    .pagination .page-link::before,
    .pagination .page-link::after {
        display: none !important;
    }
    
    /* Remove any input fields in pagination */
    .pagination input,
    .pagination .form-control,
    input[type="text"].pagination-input {
        display: none !important;
    }
    
    /* Hide any wrapper divs that contain duplicate pagination info */
    .pagination + div,
    div:has(.pagination-info),
    div:has(.showing) {
        display: none !important;
    }
    
    /* Pagination Styling */
    .pagination {
        display: flex !important;
        justify-content: center;
        align-items: center;
        list-style: none;
        padding: 0;
        margin: 1.5rem 0;
        gap: 0.5rem;
        flex-wrap: wrap;
    }
    
    .pagination .page-item {
        margin: 0;
    }
    
    .pagination .page-link {
        border-radius: 8px;
        border: 2px solid #e9ecef !important;
        padding: 0.5rem 0.75rem;
        color: #495057 !important;
        background: white !important;
        transition: all 0.3s ease;
        font-weight: 600;
        min-width: 38px;
        text-align: center;
        text-decoration: none;
        display: inline-block;
    }
    
    .pagination .page-link:hover:not(.disabled) {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%) !important;
        color: white !important;
        border-color: #007bff !important;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(0, 123, 255, 0.3);
    }
    
    .pagination .page-item.active .page-link {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%) !important;
        color: white !important;
        border-color: #007bff !important;
        box-shadow: 0 2px 8px rgba(0, 123, 255, 0.3);
    }
    
    .pagination .page-item.disabled .page-link {
        opacity: 0.5;
        cursor: not-allowed !important;
        pointer-events: none;
        background: #f8f9fa !important;
        color: #6c757d !important;
    }
    
    /* Style Previous/Next text */
    .pagination .page-item:first-child .page-link,
    .pagination .page-item:last-child .page-link {
        font-weight: 600;
        padding: 0.5rem 1rem;
    }
    
    /* Hide any text that says "Showing X to Y" if it appears in pagination */
    .pagination .showing,
    .pagination .text-muted,
    .pagination .small {
        display: none !important;
    }
</style>

<div class="container-fluid">
    <!-- Professional Header -->
    <div class="page-header">
        <div class="p-2">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active">NFL RVNG Edit</li>
                </ol>
            </nav>
            <h1>NFL RVNG Edit</h1>
        </div>
    </div>

    <div class="">
        <!-- Main Card -->
        <div class="main-card">
            <div class="section-header d-flex justify-content-between align-items-center">
                <h5 class="section-title">
                    <i class="bi bi-calendar2-event"></i>
                    Current Games
                </h5>
                <a href="{{ route('nfl.create') }}" class="btn btn-success">
                    <i class="bi bi-plus-circle me-2"></i>Add New Game
                </a>
            </div>
            
            <div class="card-body p-3">

                @if($games->isEmpty())
                    <div class="alert alert-info">No games available.</div>
                @else
                    <table class="table table-bordered table-striped text-center align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Event ID</th>
                                <th>Event</th>
                                <th>Game Date</th>
                                <th>Home RVNG</th>
                                <th>Away RVNG</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($games as $index => $game)
                                <tr>
                                    <td>{{ ($games->currentPage() - 1) * $games->perPage() + $loop->iteration }}</td>
                                    <td>{{ $game->event_id }}</td>
                                    <td>{{ $game->event_name }}</td>
                                    <td>{{ \Carbon\Carbon::parse($game->event_datetime_input)->format('M d, Y h:i A') }}</td>
                                    <td>
                                        <input type="text"
                                            class="form-control form-control-sm rvng-input w-75"
                                            value="{{ $game->home_rvng ?? '' }}"
                                            data-event-id="{{ $game->event_id }}"
                                            data-side="HOME">
                                    </td>
                                    <td>
                                        <input type="text"
                                            class="form-control form-control-sm rvng-input w-75"
                                            value="{{ $game->away_rvng ?? '' }}"
                                            data-event-id="{{ $game->event_id }}"
                                            data-side="AWAY">                           
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-success save-rvng"
                                                data-event-id="{{ $game->event_id }}">
                                            Save
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="d-flex flex-column align-items-center mt-3">
                        <p class="text-muted mb-2 small">Showing {{ $games->firstItem() ?? 0 }} to {{ $games->lastItem() ?? 0 }} of {{ $games->total() }} results</p>
                        <div>
                            {{ $games->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>


{{-- 🟡 AJAX script --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.save-rvng').forEach(button => {
        button.addEventListener('click', function () {
            const eventId = this.dataset.eventId;
            const inputs = document.querySelectorAll(`.rvng-input[data-event-id="${eventId}"]`);

            inputs.forEach(input => {
                const rvngValue = input.value;
                const side = input.dataset.side;

                fetch('{{ route('update.rvng') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json', 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        event_id: eventId,
                        side: side,
                        rvng: rvngValue
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: `${side} - ${data.message || 'RVNG updated successfully'}`,
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true,
                            didOpen: (toast) => {
                                toast.addEventListener('mouseenter', Swal.stopTimer)
                                toast.addEventListener('mouseleave', Swal.resumeTimer)
                            }
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: data.message || 'Error updating RVNG.',
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true
                        });
                    }
                })
                .catch(() => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Something went wrong. Please try again.',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true
                    });
                });
            });
        });
    });

    
    // ✅ Fix duplicate pagination - Remove any duplicate pagination elements
    function fixPagination() {
        const paginationContainers = document.querySelectorAll('.pagination');
        if (paginationContainers.length > 1) {
            // Keep only the first pagination, remove the rest
            for (let i = 1; i < paginationContainers.length; i++) {
                paginationContainers[i].remove();
            }
        }
        
        // Hide any duplicate "Showing X to Y" text that appears after pagination
        const pagination = document.querySelector('.pagination');
        if (pagination) {
            const nextSibling = pagination.nextElementSibling;
            if (nextSibling && (nextSibling.textContent.includes('Showing') || nextSibling.textContent.includes('results'))) {
                nextSibling.style.display = 'none';
            }
            
            // Hide any previous sibling that contains duplicate info
            const prevSibling = pagination.previousElementSibling;
            if (prevSibling && prevSibling.classList.contains('pagination-wrapper')) {
                const showingText = prevSibling.querySelector('p');
                if (showingText && showingText.textContent.includes('Showing')) {
                    prevSibling.style.display = 'none';
                }
            }
        }
        
        // Hide any large SVG icons or chevrons
        document.querySelectorAll('.pagination svg').forEach(svg => {
            svg.style.display = 'none';
        });
        
        // Hide any input fields in pagination area
        document.querySelectorAll('.pagination input, .pagination + input, input[type="text"]').forEach(input => {
            if (input.closest('.pagination') || input.parentElement && input.parentElement.classList.contains('pagination')) {
                input.style.display = 'none';
            }
        });
    }
    
    // Run on page load
    fixPagination();
    
    // Also run after a short delay to catch any dynamically loaded elements
    setTimeout(fixPagination, 100);
    setTimeout(fixPagination, 500);
});
</script>
@endsection
