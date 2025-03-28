@extends('auth.layouts')

@section('content')

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
    .dropzone {
        border: 2px dashed #007bff;
        padding: 30px;
        text-align: center;
        cursor: pointer;
    }
    .image-preview {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }
    .image-preview img {
        max-width: 150px;
        cursor: pointer;
        border-radius: 8px;
    }
</style>
<div class="container">
    <h2 class="text-center text-primary fw-bold mb-4">Media Library</h2>

    <!-- Drag and Drop Upload Area -->
    <div class="dropzone my-3 p-5 border border-primary border-2 rounded text-center bg-light shadow" id="dropzone">
        <p class="mb-0 text-muted">Drag & Drop Images Here or Click to Upload</p>
    </div>
    
    <!-- File Input (Hidden) -->
    <input type="file" id="fileInput" multiple accept="image/*" hidden>
    
    <div class="image-preview mt-4 d-flex flex-wrap justify-content-center gap-3" id="imagePreview">
        @foreach ($images as $image)
            <div class="position-relative">
                <img src="{{ $image }}" class="rounded shadow-sm border border-secondary" 
                style="width: 150px; height: 150px; object-fit: cover; cursor: pointer; transition: transform 0.2s;" 
                data-url="{{ $image }}" 
                data-filename="{{ basename($image) }}" 
                onclick="openModal(this)">
            </div>
        @endforeach
    </div>
    

<!-- Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Image Preview</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" class="img-fluid rounded shadow w-100">
                <p class="mt-3">
                    <button class="btn btn-outline-primary me-2" onclick="copyToClipboard()">
                        <i class="bi bi-clipboard"></i> Copy Link
                    </button>
                    <button class="btn btn-outline-danger" onclick="deleteImage()">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                </p>
            </div>
        </div>
    </div>
</div>
<script>
    let selectedImageUrl = '';
    let selectedFilename = '';

    function openModal(img) {
        selectedImageUrl = img.getAttribute('data-url');
        selectedFilename = img.getAttribute('data-filename');
        document.getElementById('modalImage').src = selectedImageUrl;
        new bootstrap.Modal(document.getElementById('imageModal')).show();
    }

    function copyToClipboard() {
        navigator.clipboard.writeText(selectedImageUrl).then(() => {
            alert("Copied: " + selectedImageUrl);
        });
    }

    function deleteImage() {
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
                body: JSON.stringify({ filename: selectedFilename }),
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: "Deleted!",
                        text: "The image has been deleted.",
                        icon: "success",
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire("Error!", "Failed to delete image.", "error");
                }
            });
        }
    });
}

</script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let dropzone = document.getElementById('dropzone');
            let fileInput = document.getElementById('fileInput');

            dropzone.addEventListener('click', () => fileInput.click());

            dropzone.addEventListener('dragover', (e) => {
                e.preventDefault();
                dropzone.style.borderColor = "green";
            });

            dropzone.addEventListener('dragleave', () => {
                dropzone.style.borderColor = "#007bff";
            });

            dropzone.addEventListener('drop', (e) => {
                e.preventDefault();
                dropzone.style.borderColor = "#007bff";
                uploadFiles(e.dataTransfer.files);
            });

            fileInput.addEventListener('change', (e) => {
                uploadFiles(e.target.files);
            });

            function uploadFiles(files) {
                let formData = new FormData();
                for (let i = 0; i < files.length; i++) {
                    formData.append('images[]', files[i]);
                }

                fetch("{{ url('/blogs/media/upload') }}", {
                    method: "POST",
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) location.reload();
                });
            }
        });

        function copyToClipboard(img) {
            let url = img.getAttribute('data-url');
            navigator.clipboard.writeText(url).then(() => {
                alert("Copied: " + url);
            });
        }
    </script>

@endsection
