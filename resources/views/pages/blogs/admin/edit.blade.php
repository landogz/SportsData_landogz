@extends('auth.layouts')

@section('content')
<script src="https://cdn.ckeditor.com/4.19.1/standard/ckeditor.js"></script>
    <div class="container">
        <h2>Edit Blog Post</h2>
    
        <form action="{{ route('blogs.update', $post->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
    
            <!-- Title -->
            <div class="form-group mb-3">
                <label for="title">Title:</label>
                <input type="text" name="title" class="form-control" value="{{ $post->title }}" required>
            </div>
    
            <!-- Author -->
            <div class="form-group mb-3">
                <label for="author">Author:</label>
                <input type="text" name="author" class="form-control" value="{{ $post->author }}" required>
            </div>

            <!-- reading -->
            <div class="form-group mb-3">
                <label for="author">Reading Time:</label>
                <input type="text" name="reading" class="form-control" value="{{ $post->reading }}" required>
            </div>
    
    
            <!-- Date -->
            <div class="form-group mb-3">
                <label for="published_at">Published Date:</label>
                <input type="datetime-local" name="published_at" class="form-control" 
                    value="{{ \Carbon\Carbon::parse($post->published_at)->format('Y-m-d\TH:i') }}" required>
            </div>
    
            <!-- Image -->
            <div class="form-group mb-3">
                <label for="image">Banner Image:</label>
                <input type="file" name="image" class="form-control">
                @if($post->image)
                    <img src="{{ asset('storage/'.$post->image) }}" alt="Current Image" style="width: 100px; margin-top: 10px;">
                @endif
            </div>
    
            <!-- Body -->
            <div class="form-group mb-3">
                <label for="body" class="form-label">Body (HTML Allowed)</label>
                <textarea name="body" id="body" class="form-control" rows="5" placeholder="Enter blog content" required> {!! $post->body !!}</textarea>
            </div>
            
    
            <!-- Submit -->
            <button type="submit" class="btn btn-primary">Update Post</button>
        </form>
    </div>
    <script>
        CKEDITOR.replace('body', {
            startupMode: 'source' // Automatically show Source mode on load
        });
    </script>
@endsection
