@extends('auth.layouts')

@section('content')
<script src="https://cdn.ckeditor.com/4.19.1/standard/ckeditor.js"></script>

<div class="container">
    <h1 class="mb-4">Create Blog Post</h1>

    <form action="{{ route('blogs.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Title -->
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" name="title" id="title" class="form-control" placeholder="Enter blog title" required>
        </div>

        <!-- Body -->
        <div class="mb-3">
            <label for="body" class="form-label">Body (HTML Allowed)</label>
            <textarea name="body" id="body" class="form-control" rows="5" placeholder="Enter blog content" required></textarea>
        </div>

        <!-- Author -->
        <div class="mb-3">
            <label for="author" class="form-label">Author</label>
            <input type="text" name="author" id="author" class="form-control" placeholder="Author name" required>
        </div>

        <!-- reading -->
        <div class="form-group mb-3">
            <label for="author">Reading Time:</label>
            <input type="text" name="reading" id="reading" class="form-control" value="{{ $post->reading }}" required>
        </div>

          <!-- Date -->
          <div class="form-group mb-3">
            <label for="published_at">Published Date:</label>
            <input type="datetime-local" name="published_at" class="form-control"  required>
        </div>

        <!-- Image Upload -->
        <div class="mb-3">
            <label for="image" class="form-label">Banner Image</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*">
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>
<script>
    CKEDITOR.replace('body');
</script>
@endsection
