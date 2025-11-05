@extends('auth.layouts')

@section('content')

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Lightbox2 CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css"><!-- Lightbox2 JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>

<!-- Professional Styles -->
<style>
    .hidden {
        display: none;
    }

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
    }
    
    .btn-success {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
        box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
    }
    
    .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(40, 167, 69, 0.4);
    }
    
    .btn-danger {
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        border: none;
        box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
    }
    
    .btn-danger:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(220, 53, 69, 0.4);
    }
    
    .container {
        max-width: 1450px;
    }
</style>

<div class="container-fluid">
    <!-- Professional Header -->
    <div class="page-header">
        <div class="p-2">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active">Manage Blogs</li>
                </ol>
            </nav>
            <h1>Admin Panel - Manage Blogs</h1>
        </div>
    </div>

    <div class="container">
        <!-- Main Card -->
        <div class="main-card">
            <!-- Section Header -->
            <div class="section-header d-flex justify-content-between align-items-center">
                <h5 class="section-title">
                    <i class="bi bi-journal-text"></i>
                    Blog Posts
                </h5>
                <!-- Create New Blog Button -->
                <a href="{{ route('blogs.create') }}" class="btn btn-success">
                    <i class="fas fa-plus"></i> Create New Blog
                </a>
            </div>
            
            <div class="card-body p-3">

                <!-- Success Message -->
                @if(session('success'))
                    <script>
                        Swal.fire({
                            title: "Success!",
                            text: "{{ session('success') }}",
                            icon: "success",
                            confirmButtonText: "OK"
                        });
                    </script>
                @endif

                <!-- DataTable Controls -->
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div id="blogTable_length"></div> <!-- Show Entries Dropdown -->
                    <div id="blogTable_filter"></div> <!-- Search Box -->
                </div>

                <div class="table-responsive">
                    <table id="blogTable" class="table table-striped table-bordered">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Reading Time</th>
                            <th>Published At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($posts as $post)
                            <tr>
                                <td class="text-center">
                                    @if($post->image)
                                        <a href="{{ asset('storage/'.$post->image) }}" data-lightbox="image-gallery" data-title="{{ $post->title }}">
                                            <img src="{{ asset('storage/'.$post->image) }}" alt="Blog Image" class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover; cursor: pointer;">
                                        </a>
                                    @else
                                        <span class="text-muted">No Image</span>
                                    @endif
                                </td>
                                <td>{{ $post->title }}</td>
                                <td>{{ $post->author }}</td>
                                <td class="text-center">{{ $post->reading }} min</td>
                                <td class="text-center">{{ \Carbon\Carbon::parse($post->published_at)->format('F d, Y') }}</td>
                                <td class="text-center">
                                    <a href="{{ route('blogs.edit', $post->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                    <button class="btn btn-danger btn-sm delete-btn" data-id="{{ $post->id }}">Delete</button>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-3">
            {{ $posts->links() }}
        </div>
    </div>
</div>

<!-- Include jQuery & DataTables -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>


<script>
$(document).ready(function () {

    // Initialize DataTable
    let table = $('#blogTable').DataTable({
            "ordering": true,
            "paging": true,
            "info": true,
            "searching": true,
            "responsive": true,
            "columnDefs": [
                { "orderable": false, "targets": [0, 5] }, // Disable sorting for Image & Actions
                { "className": "text-center", "targets": [3, 4, 5] } // Center align columns
            ],
            "dom": '<"d-flex justify-content-between align-items-center mb-2"l f>t<"d-flex justify-content-between align-items-center"i p>', // Custom layout
            "language": {
                "search": "🔍 Search:",
                "lengthMenu": "Show _MENU_ entries"
            }
        });


    $(".delete-btn").click(function () {
        let postId = $(this).data("id");
        
        Swal.fire({
            title: "Are you sure?",
            text: "This post will be deleted permanently!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('blogs.delete', '') }}/" + postId,
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        _method: "DELETE"
                    },
                    success: function (response) {
                        Swal.fire("Deleted!", "The post has been deleted.", "success");
                        $("button[data-id='" + postId + "']").closest("tr").fadeOut();
                    },
                    error: function () {
                        Swal.fire("Error!", "Something went wrong. Try again.", "error");
                    }
                });
            }
        });
    });
});
</script>
@endsection
