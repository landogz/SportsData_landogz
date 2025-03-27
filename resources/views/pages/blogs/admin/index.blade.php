@extends('auth.layouts')

@section('content')

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
    .hidden {
    display: none;
}

.container {
    max-width: 1450px;
}
</style>
<!-- Lightbox2 CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css"><!-- Lightbox2 JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>




<div class="container">
    <h1 class="mb-4 text-center">Admin Panel - Manage Blogs</h1>

    <!-- Create New Blog Button -->
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('blogs.create') }}" class="btn btn-success">
            <i class="fas fa-plus"></i> Create New Blog
        </a>
    </div>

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

    <!-- Blog Management Table -->
    <div class="card shadow-lg">
        <div class="card-body">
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
    {{-- <div class="d-flex justify-content-center mt-3">
        {{ $posts->links() }}
    </div> --}}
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
