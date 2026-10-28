@extends('auth.layouts')

@section('content')
@include('auth.admin.alltime.partials.styles')

@include('auth.partials.admin-page-header', [
    'title' => '4 Core WNBA',
    'crumbs' => [
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'ALL TIME'],
        ['label' => '4 Core WNBA'],
    ],
])

<section class="section at-admin at-admin-wrap px-3 px-md-4">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="at-panel-head">
            <h5 class="card-title">4 Core WNBA</h5>
            <div class="at-toolbar">
              <button type="button" class="btn at-btn-primary" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
                <i class="bi-plus-circle me-2"></i>Add New Record
              </button>
              <button type="button" class="btn at-btn-navy" data-bs-toggle="modal" data-bs-target="#defaultsport">
                <i class="bi-house me-2"></i>Default Sport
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
  {{-- new record modal --}}
<div class="modal fade" id="addEmployeeModal" tabindex="-1" aria-labelledby="exampleModalLabel"
  data-bs-backdrop="static" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Add New 4 Core WNBA</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="#" method="POST" id="add_employee_form" enctype="multipart/form-data">
        @csrf
        <div class="modal-body p-4 bg-light">

          <div class="row mb-3">
            <div class="col-lg">
              <label for="date">Date</label>
               <input type="week" name="date" id="date" class="form-control" placeholder="2026-W43" pattern="\d{4}-W\d{2}" title="Year and ISO week, e.g. 2026-W43">
            </div>
            <div class="col-lg">
              <label for="win">Win</label>
               <input type="text" name="win" id="win" class="form-control" placeholder="Win" >
            </div>
            <div class="col-lg">
              <label for="loss">Loss</label>
               <input type="text" name="loss" id="loss" class="form-control" placeholder="Loss" >
            </div>
            <div class="col-lg">
              <label for="profit">Profit</label>
               <input type="text" name="profit" id="profit" class="form-control" placeholder="Profit" >
            </div>

            <div class="col-lg">
              <label for="core">For</label>
              <select name="core" id="core" class="form-control">
                  <option value="4core WNBA">4core - WNBA</option>
                  <option value="LYear WNBA">Last Year - WNBA</option>
              </select>
            </div>
          </div>

          {{-- The WNBA 4 Core page keeps its own season record. Pulling it here
               saves copying it across; profit has no source there, so it stays
               typed by hand. --}}
          <div class="d-flex align-items-center flex-wrap gap-2">
            <button type="button"
                    class="btn btn-outline-secondary btn-sm rounded-pill"
                    data-wnba-pull
                    data-url="{{ route('api.v1.four-core.wnba-record.show') }}"
                    data-win-target="#win"
                    data-loss-target="#loss">
              <i class="bi-download me-1"></i>Pull from WNBA 4 Core
            </button>
            <small class="text-muted">Fills Win and Loss from the record on <a href="{{ route('wnba4') }}" target="_blank" rel="noopener">WNBA 4 Core</a>.</small>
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
                  <input class="form-check-input" type="radio" name="sport" value="4core WNBA" id="wnba">
                  <label class="form-check-label" for="wnba">WNBA</label>
              </div>
          </div>
          </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn at-btn-ghost" data-bs-dismiss="modal">Close</button>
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
        <h5 class="modal-title" id="exampleModalLabel">Edit 4 Core WNBA Values</h5>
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
          <div class="row mb-3">
                <div class="col-lg">
                    <label for="date_update">Date</label>
                    <input type="week" name="date_update" id="date_update" class="form-control" placeholder="2026-W43" pattern="\d{4}-W\d{2}" title="Year and ISO week, e.g. 2026-W43">
                </div>
                <div class="col-lg">
                    <label for="win_update">Win</label>
                    <input type="text" name="win_update" id="win_update" class="form-control" placeholder="Win" >
                </div>
                <div class="col-lg">
                    <label for="loss_update">Loss</label>
                    <input type="text" name="loss_update" id="loss_update" class="form-control" placeholder="Loss" >
                </div>
            <div class="col-lg">
              <label for="profit_update">Profit</label>
               <input type="text" name="profit_update" id="profit_update" class="form-control" placeholder="Profit" >
            </div>

            <div class="col-lg">
              <label for="core_update">For</label>
              <select name="core_update" id="core_update" class="form-control">
                  <option value="4core WNBA">4core - WNBA</option>
                  <option value="LYear WNBA">Last Year - WNBA</option>
              </select>
            </div>
            </div>

          <div class="d-flex align-items-center flex-wrap gap-2">
            <button type="button"
                    class="btn btn-outline-secondary btn-sm rounded-pill"
                    data-wnba-pull
                    data-url="{{ route('api.v1.four-core.wnba-record.show') }}"
                    data-win-target="#win_update"
                    data-loss-target="#loss_update">
              <i class="bi-download me-1"></i>Pull from WNBA 4 Core
            </button>
            <small class="text-muted">Overwrites Win and Loss with the record on <a href="{{ route('wnba4') }}" target="_blank" rel="noopener">WNBA 4 Core</a>.</small>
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
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

  <script>
    $(function() {

      function toast(icon, title) {
        Swal.fire({
          toast: true,
          position: 'top-end',
          icon: icon,
          title: title,
          showConfirmButton: false,
          timer: icon === 'error' ? 5000 : 3200,
          timerProgressBar: true
        });
      }

      // add new record ajax request
      $("#add_employee_form").submit(function(e) {
        e.preventDefault();
        const fd = new FormData(this);
        $("#add_employee_btn").text('Adding...');
        $.ajax({
          url: '{{ route('store_fourcore') }}',
          method: 'post',
          data: fd,
          cache: false,
          contentType: false,
          processData: false,
          dataType: 'json',
          success: function(response) {
            if (response.status == 200) {
              toast('success', '4 Core WNBA record added');
              fetchSettings();
            }
            $("#add_employee_btn").text('Save');
            $("#add_employee_form")[0].reset();
            $("#addEmployeeModal").modal('hide');
            $('body').removeClass('modal-open');
            $('.modal-backdrop').remove();
          },
          error: function() {
            toast('error', 'Unable to add the record');
            $("#add_employee_btn").text('Save');
          }
        });
      });


      $("#defaultsport").on('show.bs.modal', function() {
          $.ajax({
              url: '{{ route('get_default_sport_core') }}',
              method: 'get',
              dataType: 'json',
              success: function(response) {
                if (response.status == 200 && response.sport) {

                    $("input[name='sport']").prop('checked', false);

                    if (response.sport && response.sport !== "all") {
                        $("input[name='sport'][value='" + response.sport + "']").prop('checked', true);
                    } else {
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
          url: '{{ route('store_defaultminutes_core') }}',
          method: 'post',
          data: fd,
          cache: false,
          contentType: false,
          processData: false,
          dataType: 'json',
          success: function(response) {
            if (response.status == 200) {
              toast('success', 'Selected sport updated');
              fetchSettings();
            }
            $("#add_default_btn").text('Save');
            $("#save_default_sport")[0].reset();
            $("#defaultsport").modal('hide');
            $('body').removeClass('modal-open');
            $('.modal-backdrop').remove();
          },
          error: function() {
            toast('error', 'Unable to update the default sport');
            $("#add_default_btn").text('Save');
          }
        });
      });


      // update header ajax request
      $("#edit_header_form").submit(function(e) {
        e.preventDefault();
        const fd = new FormData(this);
        $("#edit_header_btn").text('Updating...');
        $.ajax({
          url: '{{ route('updateSettings_fourcore') }}',
          method: 'post',
          data: fd,
          cache: false,
          contentType: false,
          processData: false,
          dataType: 'json',
          success: function(response) {
            if (response.status == 200) {
              toast('success', '4 Core WNBA record updated');
              fetchSettings();
            }
            $("#edit_header_btn").text('Update');
            $("#edit_header_form")[0].reset();
            $("#editheaderModal").modal('hide');
            $('body').removeClass('modal-open');
            $('.modal-backdrop').remove();
          },
          error: function() {
            toast('error', 'Unable to update the record');
            $("#edit_header_btn").text('Update');
          }
        });
      });


      fetchSettings();


      function fetchSettings() {
        $.ajax({
          url: '{{ route('fourcore_wnba_table') }}',
          method: 'get',
          success: function(response) {
            $("#show_spotlight").html(response);
            $("#settings").DataTable({
              order: [[0, 'desc']],
              pageLength: 100,
            });
          }
        });
      }


      // edit record ajax request
      $(document).on('click', '.editIconSettings', function(e) {
        e.preventDefault();
        show_load();
        let id = $(this).attr('id');
        $.ajax({
          url: '{{ route('editfourcore') }}',
          method: 'get',
          data: {
            id: id,
            _token: '{{ csrf_token() }}'
          },
          success: function(response) {
            $("#date_update").val(response.date_week);
            $("#win_update").val(response.win);
            $("#loss_update").val(response.loss);
            $("#profit_update").val(response.profit);
            $("#core_update").val(response.sport);
            $("#header_id").val(response.id);
            hide_load();
          }
        });
      });


      // delete fourcore ajax request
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
              url: '{{ route('deletefourcore') }}',
              method: 'delete',
              data: { id: id, _token: csrf },
              success: function() {
                toast('success', 'Record deleted');
                fetchSettings();
              },
              error: function() {
                toast('error', 'Unable to delete the record');
              }
            });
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
  <script src="{{ asset('js/modules/four-core/wnba-pull.js') }}?v={{ @filemtime(public_path('js/modules/four-core/wnba-pull.js')) ?: 1 }}"></script>

@endsection
