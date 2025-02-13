@extends('auth.layouts')

@section('content')

    <div class="pagetitle">
      <h1>2MINUTES OVERALL</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Home</a></li>
          <li class="breadcrumb-item active">2MINUTES OVERALL SETTINGS</li>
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
              <!-- <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">SPOTLIGHT</button>
                </li>
              </ul> -->
              <div class="tab-content pt-2" id="myTabContent">
                <div class="tab-pane fade  active show" id="pills-home" role="tabpanel" aria-labelledby="home-tab">
                    <section class="section">
                        <div class="row">
                          <div class="col-lg-12">

                            <div class="card">
                              <div class="card-body">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <h5 class="card-title">2MINUTES OVERALL</h5>

                                    <!-- Buttons aligned to the right -->
                                    <div>
                                        <button type="button" class="btn btn-success rounded-pill me-2" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
                                            <i class="bi-plus-circle me-2"></i>Add New Record
                                        </button>
                                        <button type="button" class="btn btn-primary rounded-pill me-2" data-bs-toggle="modal" data-bs-target="#defaultsport">
                                            <i class="bi-house me-2"></i>Default Sport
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
        <h5 class="modal-title" id="exampleModalLabel">Add New </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="#" method="POST" id="add_employee_form" enctype="multipart/form-data">
        @csrf
        <div class="modal-body p-4 bg-light">
          
          <div class="row mb-4">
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
            <div class="col-lg">
              <label for="two_loss">Profit</label>
               <input type="text" name="profit" class="form-control" placeholder="Profit" >
            </div>   
            <div class="col-lg">
              <label for="sport">Sport</label>
              <select name="sport" id="sport" class="form-control">
                  <option value="">Select Sport</option>
                  <option value="NBA">NBA</option>
                  <option value="NFL">NFL</option>
                  <option value="NCAAF">NCAAF</option>
                  <option value="NCAAB">NCAAB</option>
                  <option value="MLB">MLB</option>
              </select>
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



<div class="modal fade" id="defaultsport" tabindex="-1" aria-labelledby="exampleModalLabel"
  data-bs-backdrop="static" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Default Sport </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="#" method="POST" id="save_default_sport" enctype="multipart/form-data">
        @csrf
        <div class="modal-body p-4 bg-light">
          
          <div class="row mb-4">
            <div class="d-flex flex-wrap">
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="sport" value="all" id="all">
                <label class="form-check-label" for="all">OVERALL</label>
            </div>
              <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="sport" value="NBA" id="nba">
                  <label class="form-check-label" for="nba">NBA</label>
              </div>
              <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="sport" value="NFL" id="nfl">
                  <label class="form-check-label" for="nfl">NFL</label>
              </div>
              <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="sport" value="NCAAF" id="ncaaf">
                  <label class="form-check-label" for="ncaaf">NCAAF</label>
              </div>
              <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="sport" value="NCAAB" id="ncaab">
                  <label class="form-check-label" for="ncaab">NCAAB</label>
              </div>
              <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="sport" value="MLB" id="mlb">
                  <label class="form-check-label" for="mlb">MLB</label>
              </div>
          </div>     
          </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" id="add_default_btn" class="btn btn-primary">Save</button>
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
        <h5 class="modal-title" id="exampleModalLabel">Edit 2 Minutes Overall Values</h5>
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
            <div class="col-lg">
              <label for="two_loss">Profit</label>
               <input type="text" name="profit_update" id="profit_update" class="form-control" placeholder="profit_update" >
            </div>    
             
            <div class="col-lg">
              <label for="sport">Sport</label>
              <select name="sport_update" id="sport_update" class="form-control">
                  <option value="">Select Sport</option>
                  <option value="NBA">NBA</option>
                  <option value="NFL">NFL</option>
                  <option value="NCAAF">NCAAF</option>
                  <option value="NCAAB">NCAAB</option>
                  <option value="MLB">MLB</option>
              </select>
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
          url: '{{ route('store_twominutes') }}',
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
                '2Minutes Overall Added Successfully!',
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
 

      $("#defaultsport").on('show.bs.modal', function() {
          $.ajax({
              url: '{{ route('get_default_sport') }}', // Make sure to add this route in your routes file
              method: 'get',
              dataType: 'json',
              success: function(response) {
                  if (response.status == 200 && response.sport) {
                    
                    $("input[name='sport']").prop('checked', false);
                      // Deselect all radio buttons first
                      console.log("Sport received:", response.sport); // Debugging

                    if (response.sport && response.sport !== "all") {
                        $("input[name='sport'][value='" + response.sport + "']").prop('checked', true);
                    } else {
                        console.log("Setting 'all' as checked"); // Debugging
                        $("input[name='sport'][value='all']").prop("checked", true).trigger("change");
                    }

                  }
              }
          });
      });


      
      $("#save_default_sport").submit(function(e) {
        e.preventDefault();
        const fd = new FormData(this);
        $("#add_default_btn").text('Adding...');
        $.ajax({
          url: '{{ route('store_defaultminutes') }}',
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
                    'Selected sport updated successfully!',
                    'success'
                );
              fetchSettings();
            }
            $("#add_default_btn").text('Save');
            $("#save_default_sport")[0].reset();
            $("#defaultsport").modal('hide');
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
          url: '{{ route('updateSettings_twominutes') }}',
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
                '2Minutes Overall Updated Successfully!',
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
          url: '{{ route('twominutes') }}',
          method: 'get',
          success: function(response) {
            $("#show_spotlight").html(response);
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
          url: '{{ route('editspotlight') }}',
          method: 'get',
          data: {
            id: id,
            _token: '{{ csrf_token() }}'
          },
          success: function(response) {
            $("#date_update").val(response.date);
            $("#win_update").val(response.win);
            $("#loss_update").val(response.loss);
            $("#profit_update").val(response.profit);
            $("#sport_update").val(response.sport_name);
            $("#category_update").val(response.category);
            $("#header_id").val(response.id);
            hide_load();
          }
        });
      });

        // delete employee ajax request
        $(document).on('click', '.deleteIcon', function(e) {
        e.preventDefault();
        let id = $(this).attr('id');
        let csrf = '{{ csrf_token() }}';
        Swal.fire({
          title: 'Are you sure?',
          text: "You won't be able to revert this!",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
          if (result.isConfirmed) {
            $.ajax({
              url: '{{ route('deletespotlight') }}',
              method: 'delete',
              data: {
                id: id,
                _token: csrf
              },
              success: function(response) {
                console.log(response);
                Swal.fire(
                  'Deleted!',
                  'Your file has been deleted.',
                  'success'
                )
                fetchSettings();
              }
            });
          }
        })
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