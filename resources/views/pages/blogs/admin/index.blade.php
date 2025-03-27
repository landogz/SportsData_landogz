@extends('auth.layouts')

@section('content')

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
    .hidden {
    display: none;
}
</style>
<div class="container">
    <h1 class="mb-4">Admin Panel - Manage Blogs</h1>

    <!-- Create New Blog Button -->
    <a href="{{ route('blogs.create') }}" class="btn btn-success mb-3">Create New Blog</a>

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
    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead class="table-dark">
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
                        <td>
                            @if($post->image)
                                <img src="{{ asset('storage/'.$post->image) }}" alt="Blog Image" class="img-thumbnail" style="width: 100px;">
                            @else
                                <span class="text-muted">No Image</span>
                            @endif
                        </td>
                        <td>{{ $post->title }}</td>
                        <td>{{ $post->author }}</td>
                        <td>{{ $post->reading }}</td>
                        <td>{{ \Carbon\Carbon::parse($post->published_at)->format('F d, Y') }}</td>
                        <td>
                            <a href="{{ route('blogs.edit', $post->id) }}" class="btn btn-primary btn-sm">Edit</a>
                            <button class="btn btn-danger btn-sm delete-btn" data-id="{{ $post->id }}">Delete</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-3">
        {{ $posts->links() }}
    </div>
</div>

<script>
$(document).ready(function () {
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
