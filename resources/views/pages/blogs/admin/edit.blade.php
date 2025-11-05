@extends('auth.layouts')

@section('content')
<script src="https://cdn.ckeditor.com/4.19.1/standard/ckeditor.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
    
    .back-btn {
        background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
        border: none;
        border-radius: 10px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        color: white;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(108, 117, 125, 0.3);
        display: inline-flex;
        align-items: center;
        margin-bottom: 1.5rem;
    }
    
    .back-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(108, 117, 125, 0.4);
        color: white;
    }
    
    .form-section {
        background: #f8f9fa;
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        border-left: 4px solid #007bff;
    }
    
    .form-label {
        font-weight: 600;
        color: #495057;
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
    }
    
    .form-control, .form-select {
        border-radius: 10px;
        border: 2px solid #e9ecef;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }
    
    .btn {
        border-radius: 10px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        border: none;
        box-shadow: 0 5px 15px rgba(0, 123, 255, 0.3);
        color: white;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(0, 123, 255, 0.4);
        color: white;
    }
    
    .btn-secondary {
        background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
        border: none;
        box-shadow: 0 5px 15px rgba(108, 117, 125, 0.3);
        color: white;
    }
    
    .btn-secondary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(108, 117, 125, 0.4);
        color: white;
    }
</style>

<div class="container-fluid">
    <!-- Professional Header -->
    <div class="page-header">
        <div class="p-2">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('blogs.admin.index') }}">Blogs</a></li>
                    <li class="breadcrumb-item active">Edit Blog Post</li>
                </ol>
            </nav>
            <h1>Edit Blog Post</h1>
        </div>
    </div>

    <div class="container">
        <!-- Main Card -->
        <div class="main-card">
            <!-- Section Header -->
            <div class="section-header">
                <h5 class="section-title">
                    <i class="bi bi-pencil-square"></i>
                    Edit: {{ $post->title }}
                </h5>
            </div>
            
            <div class="card-body p-4">
                <a href="{{ route('blogs.admin.index') }}" class="back-btn">
                    <i class="fas fa-arrow-left me-2"></i> Back to Blogs
                </a>

                <form action="{{ route('blogs.update', $post->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
    
                    <!-- Title Section -->
                    <div class="form-section">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" value="{{ $post->title }}" required>
                    </div>
    
                    <!-- Body Section -->
                    <div class="form-section">
                        <label for="body" class="form-label">Body (HTML Allowed)</label>
                        <textarea name="body" id="body" class="form-control" rows="5" placeholder="Enter blog content" required>{!! $post->body !!}</textarea>
                    </div>

                    <!-- Win/Loss/Status Section -->
                    <div class="form-section">
                        <div class="row">
                            <div class="col-lg">
                                <label for="win" class="form-label">Win</label>
                                <input type="text" name="win" id="win" class="form-control" placeholder="Win" value="{{ $post->win }}">
                            </div>
                            <div class="col-lg">
                                <label for="loss" class="form-label">Loss</label>
                                <input type="text" name="loss" id="loss" class="form-control" placeholder="Loss" value="{{ $post->loss }}">
                            </div>
                            <div class="col-lg">
                                <label for="status" class="form-label">Status</label>
                                <select name="status" id="status" class="form-select">
                                    <option value="">Select Here</option>
                                    <option value="Win" {{ $post->status == 'Win' ? 'selected' : '' }}>Win</option>
                                    <option value="Loss" {{ $post->status == 'Loss' ? 'selected' : '' }}>Loss</option>
                                    <option value="Rain" {{ $post->status == 'Rain' ? 'selected' : '' }}>Rain</option>
                                    <option value="Rain1" {{ $post->status == 'Rain1' ? 'selected' : '' }}>Rain1</option>
                                    <option value="Push" {{ $post->status == 'Push' ? 'selected' : '' }}>Push</option>
                                    <option value="Ghost" {{ $post->status == 'Ghost' ? 'selected' : '' }}>Ghost</option>
                                </select>
                            </div>
                        </div>
                    </div>
    
                    <!-- Author & Reading Time Section -->
                    <div class="form-section">
                        <div class="row">
                            <div class="col-lg">
                                <label for="author" class="form-label">Author</label>
                                <input type="text" name="author" class="form-control" value="{{ $post->author }}" required>
                            </div>
                            <div class="col-lg">
                                <label for="reading" class="form-label">Reading Time (minutes)</label>
                                <input type="text" name="reading" class="form-control" value="{{ $post->reading }}" required>
                            </div>
                        </div>
                    </div>
    
                    <!-- Date & Image Section -->
                    <div class="form-section">
                        <div class="row mb-3">
                            <div class="col-lg">
                                <label for="published_at" class="form-label">Published Date</label>
                                <input type="datetime-local" name="published_at" class="form-control" 
                                    value="{{ \Carbon\Carbon::parse($post->published_at)->format('Y-m-d\TH:i') }}" required>
                            </div>
                            <div class="col-lg">
                                <label for="image" class="form-label">Banner Image</label>
                                <input type="file" name="image" class="form-control">
                                @if($post->image)
                                    <div class="mt-2">
                                        <img src="{{ asset('storage/'.$post->image) }}" alt="Current Image" class="img-thumbnail" style="width: 150px; height: 150px; object-fit: cover;">
                                    </div>
                                @endif
                            </div>
                        </div>
                        <!-- Upload Image Button -->
                        <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#mediaLibraryModal">
                            <i class="fas fa-upload me-2"></i>Upload Image to Media Library
                        </button>
                    </div>
    
                    <!-- Submit Button -->
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('blogs.admin.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Update Post
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

    <!-- Image Upload & Media Library Modal -->
<div class="modal fade" id="mediaLibraryModal" tabindex="-1" aria-labelledby="mediaLibraryLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Media Library</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="dropzone p-4 border border-primary rounded text-center" id="dropzone">
                    <p class="text-muted">Drag & Drop Images Here or Click to Upload</p>
                </div>
                <input type="file" id="fileInput" multiple accept="image/*" hidden>
                <div class="image-preview mt-4 d-flex flex-wrap gap-3" id="imagePreview"></div>
            </div>
        </div>
    </div>
</div>


    <script>
        document.addEventListener("DOMContentLoaded", function () {
            let dropzone = document.getElementById("dropzone");
            let fileInput = document.getElementById("fileInput");
        
            // Click to open file input
            dropzone.addEventListener("click", () => fileInput.click());
        
            // Drag & Drop Styling
            dropzone.addEventListener("dragover", (e) => {
                e.preventDefault();
                dropzone.style.borderColor = "green";
            });
        
            dropzone.addEventListener("dragleave", () => {
                dropzone.style.borderColor = "#007bff";
            });
        
            dropzone.addEventListener("drop", (e) => {
                e.preventDefault();
                dropzone.style.borderColor = "#007bff";
                uploadFiles(e.dataTransfer.files);
            });
        
            fileInput.addEventListener("change", (e) => {
                uploadFiles(e.target.files);
            });
        
            function uploadFiles(files) {
    let formData = new FormData();
    for (let i = 0; i < files.length; i++) {
        formData.append("images[]", files[i]);
    }

    fetch("{{ url('/blogs/media/upload') }}", {
        method: "POST",
        body: formData,
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
    })
    .then(response => response.json().catch(() => { 
        throw new Error("Invalid JSON response from server.");
    }))
    .then(data => {
        if (data.success) {
            Swal.fire("Success!", "Images uploaded successfully!", "success");
            updateImagePreview();
        } else {
            let errorMessage = data.message || "Failed to upload images.";
            Swal.fire("Error!", errorMessage, "error");
        }
    })
    .catch(error => {
        console.error("Upload Error:", error);
        Swal.fire("Upload Failed!", error.message, "error");
    });
}

        
            function updateImagePreview() {
                fetch("{{ url('/blogs/media/list') }}")
                .then(response => response.json())
                .then(data => {
                    let imagePreview = document.getElementById('imagePreview');
                    imagePreview.innerHTML = "";
                    data.images.forEach(image => {
                        let imgElement = `<div class='position-relative'>
                                            <img src='${image}' class='rounded shadow-sm border border-secondary' 
                                            style='width: 150px; height: 150px; object-fit: cover; cursor: pointer;' 
                                            data-url='${image}' onclick='copyToClipboard(this)'>
                                            <button class='btn btn-sm btn-danger position-absolute top-0 end-0' 
                                            onclick='deleteImage("${image}")'>×</button>
                                          </div>`;
                        imagePreview.innerHTML += imgElement;
                    });
                });
            }
        
            window.copyToClipboard = function(imgElement) {
                let imageUrl = imgElement.getAttribute('data-url');
        
                let formattedLink = `<a href="${imageUrl}" data-lightbox="image-gallery" data-title="${imageUrl.split('/').pop()}">
                                        <img src="${imageUrl}" alt="" style="width:80%;height:auto;border-radius: unset !important;cursor:pointer;">
                                     </a>`;
        
                navigator.clipboard.writeText(formattedLink)
                .then(() => Swal.fire("Copied!", "Image link copied to clipboard!", "success"))
                .catch(error => console.error("Error copying link:", error));
            };
        
            window.deleteImage = function(imageUrl) {
                Swal.fire({
                    title: "Are you sure?",
                    text: "This image will be permanently deleted.",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#d33",
                    cancelButtonColor: "#6c757d",
                    confirmButtonText: "Yes, delete it!"
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch("{{ url('/blogs/media/delete') }}", {
                            method: "POST",
                            body: JSON.stringify({ imageUrl: imageUrl }),
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Content-Type': 'application/json'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire("Deleted!", "Image has been deleted.", "success");
                                updateImagePreview(); 
                            } else {
                                Swal.fire("Error!", "Failed to delete image.", "error");
                            }
                        });
                    }
                });
            };
        
            updateImagePreview();
        });
        
        </script>
    <script>
        CKEDITOR.replace('body', {
            startupMode: 'source' // Automatically show Source mode on load
        });
    </script>
@endsection
