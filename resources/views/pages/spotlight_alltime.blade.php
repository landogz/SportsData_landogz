@extends('auth.layouts')

@section('content')
@include('auth.admin.alltime.partials.styles')

@include('auth.partials.admin-page-header', [
    'title' => 'Marquee',
    'crumbs' => [
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'ALL TIME'],
        ['label' => 'Marquee'],
    ],
])

<section class="section at-admin at-admin-wrap px-3 px-md-4">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="at-panel-head">
            <h5 class="card-title">Marquee</h5>
            <div class="at-toolbar">
              <button type="button" class="btn at-btn-primary" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
                <i class="bi-plus-circle me-2"></i>Add New Record
              </button>
            </div>
          </div>
          <div id="show_spotlight">
            <div style="text-align:center;">
              <div class="spinner-grow" role="status">
                <span class="visually-hidden">Loading...</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


    <!-- Main content -->
    <section class="content at-admin">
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
               <input type="text" name="profit" class="form-control" placeholder="Loss" >
            </div>   
            <div class="col-lg">
              <label for="two_loss">Day</label>
              <select name="day" id="day" class="form-control">
                <option value="Today">Today</option>
                <option value="Yesterday">Yesterday</option>
            </select>
            </div>        
          </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn at-btn-ghost" data-bs-dismiss="modal">Close</button>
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
               <input type="text" name="profit_update" id="profit_update" class="form-control" placeholder="Loss" >
            </div>  
                    
            <div class="col-lg">
              <label for="two_loss">Day</label>
              <select name="day_update" id="day_update" class="form-control">
                <option value="Today">Today</option>
                <option value="Yesterday">Yesterday</option>
            </select>
            </div>  

            </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn at-btn-ghost" data-bs-dismiss="modal">Close</button>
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
          url: '{{ route('store_spotlight') }}',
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
          url: '{{ route('updateSettings_spot') }}',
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
          url: '{{ route('spotlight') }}',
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
            $("#day_update").val(response.category);
            $("#profit_update").val(response.profit);
            // $("#category_update").val(response.category);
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
          confirmButtonColor: '#dc3545',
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
                Swal.fire({toast:true,position:'top-end',icon:'success',title:'Record removed.',showConfirmButton:false,timer:2200})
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