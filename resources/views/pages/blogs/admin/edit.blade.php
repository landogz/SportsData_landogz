@extends('auth.layouts')

@section('content')
<script src="https://cdn.ckeditor.com/4.19.1/standard/ckeditor.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <div class="container">
        <h2>Edit Blog Post</h2>
    
        <form action="{{ route('blogs.update', $post->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
    
              <!-- Upload Image Button -->
        <button type="button" class="btn btn-secondary mb-3" data-bs-toggle="modal" data-bs-target="#mediaLibraryModal">Upload Image</button>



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

            <div class="row mb-3">
                <div class="col-lg">
                  <label for="fname">Win</label>
                   <input type="text" name="win" id="win" class="form-control" placeholder="win"  value="{{ $post->win }}" >
                </div>
                <div class="col-lg">
                  <label for="one_loss">Loss</label>
                   <input type="text" name="loss" id="loss" class="form-control" placeholder="loss"  value="{{ $post->loss }}" >
                </div>
                <div class="col-lg" id="stat">
                    <label for="status">Status</label>
                    <select name="status" id="status" class="form-control">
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
