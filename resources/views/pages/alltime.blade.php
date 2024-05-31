@extends('auth.layouts')

@section('content')

    <div class="pagetitle">
      <h1>NBA - ALL TIME</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Home</a></li>
          <li class="breadcrumb-item active">NBA All Time Settings</li>
        </ol>
      </nav>
    </div>


    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title"></h5>

              <!-- Pills Tabs -->
              <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">SPOTLIGHT</button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link " id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false"  tabindex="-1">TENDENCIES</button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link " id="pills-pbxperts-tab" data-bs-toggle="pill" data-bs-target="#pills-pbxperts" type="button" role="tab" aria-controls="pills-pbxperts" aria-selected="false"  tabindex="-1">PBXPERTS</button>
                </li>
              </ul>
              <div class="tab-content pt-2" id="myTabContent">
                <div class="tab-pane fade  active show" id="pills-home" role="tabpanel" aria-labelledby="home-tab">
                    <section class="section">
                        <div class="row">
                          <div class="col-lg-12">

                            <div class="card">
                              <div class="card-body">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <h5 class="card-title">SPOTLIGHT ALL TIME</h5>

                                    <!-- Buttons aligned to the right -->
                                    <div>
                                        <button type="button" class="btn btn-success rounded-pill me-2" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
                                            <i class="bi-plus-circle me-2"></i>Add New Record
                                        </button>
                                    </div>
                                </div>

                                <!-- Table with stripped rows -->
                                <div id="show_spotlight">
                                  <div style="text-align:center;">
                                    <div class="spinner-grow" role="status">
                                      <span class="visually-hidden">Loading...</span>
                                    </div>
                                  </div>
                                </div>
                                <!-- End Table with stripped rows -->
                              </div>
                            </div>

                          </div>
                        </div>
                    </section>
                </div>
                <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="profile-tab">
                  <section class="section">
                        <div class="row">
                          <div class="col-lg-12">

                            <div class="card">
                              <div class="card-body">
                                <h5 class="card-title">TENDENCIES ALL TIME</h5>

                                <!-- Table with stripped rows -->
                                <div class="card-body" id="show_tendencies">
                                  <div style="text-align:center;">
                                    <div class="spinner-grow" role="status">
                                      <span class="visually-hidden">Loading...</span>
                                    </div>
                                  </div>
                                </div>

                                <!-- End Table with stripped rows -->
                              </div>
                            </div>


                          </div>
                        </div>
                    </section>
                </div>
                
                <div class="tab-pane fade" id="pills-pbxperts" role="tabpanel" aria-labelledby="profile-tab">
                  <section class="section">
                        <div class="row">
                          <div class="col-lg-12">

                            <div class="card">
                              <div class="card-body">
                                <h5 class="card-title">PBXPERTS (N/A)</h5>

                                <!-- Table with stripped rows -->
                                <div class="card-body" id="show_settings_yday">
                                  <div style="text-align:center;">
                                    <div class="spinner-grow" role="status">
                                      <span class="visually-hidden">Loading...</span>
                                    </div>
                                  </div>
                                </div>

                                <!-- End Table with stripped rows -->
                              </div>
                            </div>


                          </div>
                        </div>
                    </section>
                </div>
              </div>

            </div>
          </div>

        </div>

        

      </div>
    </section>


    <!-- Main content -->
    <section class="content">
  {{-- new employee modal --}}
<div class="modal fade" id="addEmployeeModal" tabindex="-1" aria-labelledby="exampleModalLabel"
  data-bs-backdrop="static" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Add New Spotlight</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="#" method="POST" id="add_employee_form" enctype="multipart/form-data">
        @csrf
        <div class="modal-body p-4 bg-light">
          
          <div class="row mb-4">
            <div class="col-lg">
                <label for="category">Category</label>
                <select name="category" class="form-control" required>
                    <option value="spotlight">Spotlight</option>
                    <option value="tendencies">Tendencies</option>
                </select>
            </div>
            <div class="col-lg">
              <label for="fname">Date</label>
               <input type="date" name="date" class="form-control" placeholder="date">
            </div>
            <div class="col-lg">
              <label for="one_loss">Win</label>
               <input type="text" name="win" class="form-control" placeholder="Win" >
            </div>
            <div class="col-lg">
              <label for="two_loss">Loss</label>
               <input type="text" name="loss" class="form-control" placeholder="Loss" >
            </div>           
          </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" id="add_employee_btn" class="btn btn-primary">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>


{{-- edit header modal --}}
<div class="modal fade" id="editheaderModal" tabindex="-1" aria-labelledby="exampleModalLabel"
  data-bs-backdrop="static" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Edit Spotlight Values</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
                            <div class="loadings" style="text-align:center;height: 200px;display: flex;align-items: center;justify-content: center;">
                              <div class="spinner-grow" role="status">
                                <span class="visually-hidden">Loading...</span>
                              </div>
                            </div>
      <form action="#" method="POST" id="edit_header_form" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="header_id" id="header_id">
         <div class="modal-body p-4 bg-light">
          <div class="row mb-4">
            <div class="col-lg">
                <label for="category_update">Category</label>
                <select name="category_update" id="category_update" class="form-control" required>
                    <option value="spotlight">Spotlight</option>
                    <option value="tendencies">Tendencies</option>
                </select>
            </div>
                <div class="col-lg">
                    <label for="fname">Date</label>
                    <input type="date" name="date_update" id="date_update" class="form-control" placeholder="date">
                </div>
                <div class="col-lg">
                    <label for="one_loss">Win</label>
                    <input type="text" name="win_update" id="win_update" class="form-control" placeholder="Win" >
                </div>
                <div class="col-lg">
                    <label for="two_loss">Loss</label>
                    <input type="text" name="loss_update" id="loss_update" class="form-control" placeholder="Loss" >
                </div>           
            </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" id="edit_header_btn" class="btn btn-success">Update</button>
        </div>
      </form>
    </div>
  </div>
</div>
 
    </section>
    <!-- /.content -->
  <script src='https://cdn.jsdelivr.net/npm/jquery@3.7.0/dist/jquery.min.js'></script>
  <!-- <script src='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js'></script> -->
  <!-- <script type="text/javascript" src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script> -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
    $(function() {
 
      // add new employee ajax request
      $("#add_employee_form").submit(function(e) {
        e.preventDefault();
        const fd = new FormData(this);
        $("#add_employee_btn").text('Adding...');
        $.ajax({
          url: '{{ route('store_nba_spotlight') }}',
          method: 'post',
          data: fd,
          cache: false,
          contentType: false,
          processData: false,
          dataType: 'json',
          success: function(response) {
            if (response.status == 200) {
              Swal.fire(
                'Added!',
                'Spotlight Added Successfully!',
                'success'
              )
              fetchSettings();
            }
            $("#add_employee_btn").text('Save');
            $("#add_employee_form")[0].reset();
            $("#addEmployeeModal").modal('hide');
            $('body').removeClass('modal-open'); // Remove modal-open class from body
            $('.modal-backdrop').remove(); // Remove modal backdrop
          }
        });
      });
 
   

      // update header ajax request
      $("#edit_header_form").submit(function(e) {
        e.preventDefault();
        const fd = new FormData(this);
        $("#edit_header_btn").text('Updating...');
        $.ajax({
          url: '{{ route('updateSettings_nba') }}',
          method: 'post',
          data: fd,
          cache: false,
          contentType: false,
          processData: false,
          dataType: 'json',
          success: function(response) {
            if (response.status == 200) {
              Swal.fire(
                'Updated!',
                'Spotlight Updated Successfully!',
                'success'
              )
      fetchSettings();
            }
            $("#edit_header_btn").text('Update');
            $("#edit_header_form")[0].reset();
            $("#editheaderModal").modal('hide');
            $('body').removeClass('modal-open'); // Remove modal-open class from body
            $('.modal-backdrop').remove(); // Remove modal backdrop
          }
        });
      });


 
      fetchSettings();
 

      function fetchSettings() {
        $.ajax({
          url: '{{ route('nba_spotlight') }}',
          method: 'get',
          success: function(response) {
            $("#show_spotlight").html(response);
            $("#settings").DataTable({
             order: [[0, 'asc']], // Order by the first column in descending order
    pageLength: 100, // Display 100 records per page
            });
          }
        });

        $.ajax({
          url: '{{ route('nba_tendencies') }}',
          method: 'get',
          success: function(response) {
            $("#show_tendencies").html(response);
            $("#settings").DataTable({
             order: [[0, 'asc']], // Order by the first column in descending order
    pageLength: 100, // Display 100 records per page
            });
          }
        });

      }


      // edit Header ajax request
      $(document).on('click', '.editIconSettings', function(e) {
        e.preventDefault();
        show_load();
        let id = $(this).attr('id');
        $.ajax({
          url: '{{ route('editspotlight_nba') }}',
          method: 'get',
          data: {
            id: id,
            _token: '{{ csrf_token() }}'
          },
          success: function(response) {
            $("#date_update").val(response.date);
            $("#win_update").val(response.win);
            $("#loss_update").val(response.loss);
            $("#category_update").val(response.category);
            $("#header_id").val(response.id);
            hide_load();
          }
        });
      });


function show_load(){  
        $('.loadings').show();
        $('form').hide();
}

function hide_load(){  
        $('.loadings').hide();
        $('form').show();
}
    });
  </script>
    
@endsection