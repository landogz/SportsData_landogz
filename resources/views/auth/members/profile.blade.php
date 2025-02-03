@extends('auth.layouts')

@section('content')



  <link href="https://cdn.datatables.net/2.0.4/css/dataTables.dataTables.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/responsive/3.0.2/css/responsive.dataTables.css" rel="stylesheet">
<div class="pagetitle">
      <h1>Profile Details</h1>
    </div>


    
  <section class="section dashboard">
    <div class="row justify-content-center">
        <!-- Left side columns -->
        <div class="col-lg-12">
            <div class="row justify-content-center">
                <div class="card">
                    <div class="card-body">
                      <h5 class="card-title">Edit Profile</h5>
                      
                      <form id="profileForm" enctype="multipart/form-data">
                        @csrf
                        <!-- Profile Image Section -->
                        <div class="row mb-3">
                            <label for="profileImage" class="col-md-4 col-lg-3 col-form-label">Profile Image</label>
                            <div class="col-md-8 col-lg-9">
                                <img id="profileImagePreview" 
                                    src="{{ auth()->user()->image ? 'data:image/jpeg;base64,' . auth()->user()->image : asset('img/newsletter-img.png') }}" 
                                    alt="Profile" 
                                    class="rounded-circle mb-2" 
                                    width="100" 
                                    height="100">

     <div class="pt-2">
                                    <input type="file" name="profile_image" id="profileImage" class="form-control-file" onchange="previewImage(event)">
                                </div>
                            </div>
                        </div>
                    
                        <!-- Full Name Section -->
                        <div class="row mb-3">
                            <label for="fullName" class="col-md-4 col-lg-3 col-form-label">Full Name</label>
                            <div class="col-md-8 col-lg-9">
                                <input name="fullName" type="text" class="form-control" id="fullName" value="{{ auth()->user()->name }}">
                            </div>
                        </div>
                    
                        <!-- Email Section -->
                        <div class="row mb-3">
                            <label for="Email" class="col-md-4 col-lg-3 col-form-label">Email</label>
                            <div class="col-md-8 col-lg-9">
                                <input name="email" type="email" class="form-control" id="Email" value="{{ auth()->user()->email }}">
                            </div>
                        </div>
                    
                        <!-- Change Password Section -->
                        <div class="row mb-3">
                            <label for="currentPassword" class="col-md-4 col-lg-3 col-form-label">Current Password</label>
                            <div class="col-md-8 col-lg-9">
                                <input name="current_password" type="password" class="form-control" id="currentPassword" placeholder="Enter your current password">
                            </div>
                        </div>
                    
                        <div class="row mb-3">
                            <label for="newPassword" class="col-md-4 col-lg-3 col-form-label">New Password</label>
                            <div class="col-md-8 col-lg-9">
                                <input name="new_password" type="password" class="form-control" id="newPassword" placeholder="Enter your new password">
                            </div>
                        </div>
                    
                        <div class="row mb-3">
                            <label for="confirmPassword" class="col-md-4 col-lg-3 col-form-label">Confirm New Password</label>
                            <div class="col-md-8 col-lg-9">
                                <input name="new_password_confirmation" type="password" class="form-control" id="confirmPassword" placeholder="Confirm your new password">
                            </div>
                        </div>
                    
                        <!-- Submit Button -->
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                    
                    
                      
                    </div>
                  </div>

            </div>
        </div><!-- End Left side columns -->
    </div>
</section>

  <script src='https://cdn.jsdelivr.net/npm/jquery@3.7.0/dist/jquery.min.js'></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    
  <script>
  function previewImage(event) {
    var reader = new FileReader();
    reader.onload = function(){
        var output = document.getElementById('profileImagePreview');
        output.src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
}

$(document).ready(function () {
    $('#profileForm').submit(function (e) {
        e.preventDefault();  // Prevent form from submitting normally

        // Prepare FormData
        var formData = new FormData(this);

        // Check if the profile image is empty (no file selected)
        if (!$('#profileImage')[0].files.length) {
            // If no image is selected, don't send profile_image field
            formData.delete('profile_image');
        }

        
        $.ajax({
    url: '{{ route('profile.update') }}',  // URL to send the POST request to
    type: 'POST',
    data: formData,
    contentType: false,  // Let jQuery handle the content-type
    processData: false,  // Let jQuery handle the data
    success: function (response) {
        if (response.success) {
            // Show success message
            Swal.fire({
                icon: 'success',
                title: 'Profile updated successfully!',
                showConfirmButton: false,
                timer: 1500
            }).then(function () {
                // Reload the page after the success message disappears
                window.location.reload();
            });
        } else {
            // Show error message if something went wrong
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: response.message || 'Something went wrong.',
            });
        }
    },
    error: function (xhr, status, error) {
        // Handle validation errors (client errors)
        if (xhr.status === 422 && xhr.responseJSON.errors) {
            let errorMessage = '';
            // Loop through the errors and concatenate them into a single string
            $.each(xhr.responseJSON.errors, function(key, value) {
                errorMessage += value + '\n'; // Add each error on a new line
            });

            // Show error messages in a SweetAlert
            Swal.fire({
                icon: 'error',
                title: 'Oops!',
                text: errorMessage,  // Display all the errors
            });
        } else {
            // Handle general server errors (e.g., 500)
            Swal.fire({
                icon: 'error',
                title: 'Oops!',
                text: 'There was an error updating your profile.',
            });
        }
    }
});



    });
});



</script>


@endsection