@extends('auth.layouts')

@section('content')
<!-- CSS -->
<link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.bootstrap5.min.css" rel="stylesheet">

<style>
.page-header {
    background: linear-gradient(135deg, #0061f2 0%, #6900f2 100%);
    padding: 2rem;
    border-radius: 0.5rem;
    margin-bottom: 2rem;
    box-shadow: 0 0.15rem 1.75rem 0 rgba(33, 40, 50, 0.15);
}

.page-header h1 {
    color: white;
    font-size: 2rem;
    margin: 0;
    font-weight: 600;
}

.breadcrumb {
    background: transparent;
    margin: 0.5rem 0 0;
}

.breadcrumb-item a {
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
}

.breadcrumb-item.active {
    color: white;
}

.card {
    border: none;
    box-shadow: 0 0.15rem 1.75rem 0 rgba(33, 40, 50, 0.15);
    border-radius: 0.5rem;
}

.card-header {
    background: white;
    border-bottom: 1px solid rgba(33, 40, 50, 0.125);
    padding: 1.5rem;
}

.btn-add {
    background: linear-gradient(45deg, #2bd025, #1fa512);
    border: none;
    color: white;
    padding: 0.75rem 1.5rem;
    transition: all 0.3s ease;
}

.btn-add:hover {
    transform: translateY(-2px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
}

.btn-default {
    background: linear-gradient(45deg, #0061f2, #6900f2);
    border: none;
    color: white;
}

.table {
    width: 100% !important;
}

.dataTables_wrapper .dataTables_filter input {
    border: 1px solid #ddd;
    border-radius: 0.35rem;
    padding: 0.5rem;
}

.dataTables_wrapper .dataTables_length select {
    border: 1px solid #ddd;
    border-radius: 0.35rem;
    padding: 0.5rem;
}

.modal-content {
    border: none;
    border-radius: 0.5rem;
}

.modal-header {
    background: linear-gradient(135deg, #0061f2 0%, #6900f2 100%);
    color: white;
    border: none;
}

.modal-header .btn-close {
    color: white;
    opacity: 1;
}

.form-control {
    border-radius: 0.35rem;
    padding: 0.75rem;
    border: 1px solid #ddd;
}

.form-control:focus {
    border-color: #6900f2;
    box-shadow: 0 0 0 0.25rem rgba(105, 0, 242, 0.25);
}

.btn-success, .btn-primary {
    padding: 0.75rem 1.5rem;
    border-radius: 0.35rem;
    font-weight: 500;
}

.table thead th {
    background: #f8f9fa;
    border-bottom: none;
}

.action-buttons .btn {
    padding: 0.4rem 0.75rem;
    border-radius: 0.25rem;
}

.spinner-grow {
    color: #6900f2;
}

.form-check-inline {
    margin-right: 1rem;
}

.form-check-input:checked {
    background-color: #6900f2;
    border-color: #6900f2;
}
</style>

<div class="page-header">
    <h1>4 Core Football</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">4 Core Football Settings</li>
        </ol>
    </nav>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Manage Records</h5>
        <div>
            <button type="button" class="btn btn-add me-2" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
                <i class="bi-plus-circle me-2"></i>Add New Record
            </button>
            <button type="button" class="btn btn-default" data-bs-toggle="modal" data-bs-target="#defaultsport">
                <i class="bi-house me-2"></i>Default Sport
            </button>
        </div>
    </div>
    <div class="card-body">
        <div id="show_spotlight">
            <div class="text-center p-5">
                <div class="spinner-grow" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addEmployeeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New 4 Core Football</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="add_employee_form" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md">
                            <label class="form-label">Date</label>
                            <input type="week" name="date" class="form-control" required>
                        </div>
                        <div class="col-md">
                            <label class="form-label">Win</label>
                            <input type="text" name="win" class="form-control" placeholder="Win" required>
                        </div>
                        <div class="col-md">
                            <label class="form-label">Loss</label>
                            <input type="text" name="loss" class="form-control" placeholder="Loss" required>
                        </div>
                        <div class="col-md">
                            <label class="form-label">Profit</label>
                            <input type="text" name="profit" class="form-control" placeholder="Profit" required>
                        </div>
                        <div class="col-md">
                            <label class="form-label">For</label>
                            <select name="core" class="form-control" required>
                                <option value="4core CFB">4core - CFB</option>
                                <option value="LYear CFB">Last Year - CFB</option>
                                <option value="4core NFL">4core - NFL</option>
                                <option value="LYear NFL">Last Year - NFL</option>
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

<!-- Default Sport Modal -->
<div class="modal fade" id="defaultsport" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Default Sport</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="save_default_sport">
                @csrf
                <div class="modal-body">
                    <div class="d-flex flex-wrap gap-3">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="sport" value="all" id="all">
                            <label class="form-check-label" for="all">OVERALL</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="sport" value="4core NFL" id="nfl">
                            <label class="form-check-label" for="nfl">NFL</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="sport" value="4core CFB" id="cfb">
                            <label class="form-check-label" for="cfb">CFB</label>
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

<!-- Edit Modal -->
<div class="modal fade" id="editheaderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit 4 Core Football Values</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="loadings text-center p-5">
                <div class="spinner-grow" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
            <form id="edit_header_form" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="header_id" id="header_id">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md">
                            <label class="form-label">Date</label>
                            <input type="week" name="date_update" id="date_update" class="form-control" required>
                        </div>
                        <div class="col-md">
                            <label class="form-label">Win</label>
                            <input type="text" name="win_update" id="win_update" class="form-control" required>
                        </div>
                        <div class="col-md">
                            <label class="form-label">Loss</label>
                            <input type="text" name="loss_update" id="loss_update" class="form-control" required>
                        </div>
                        <div class="col-md">
                            <label class="form-label">Profit</label>
                            <input type="text" name="profit_update" id="profit_update" class="form-control" required>
                        </div>
                        <div class="col-md">
                            <label class="form-label">For</label>
                            <select name="core_update" id="core_update" class="form-control" required>
                                <option value="4core CFB">4core - CFB</option>
                                <option value="LYear CFB">Last Year - CFB</option>
                                <option value="4core NFL">4core - NFL</option>
                                <option value="LYear NFL">Last Year - NFL</option>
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

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.9/js/responsive.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>

<script>
$(function() {
    // Initialize DataTable
    function initializeDataTable() {
        if ($.fn.DataTable.isDataTable('#settings')) {
            $('#settings').DataTable().destroy();
        }
        
        $('#settings').DataTable({
            responsive: true,
            dom: 'Bfrtip',
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ],
            pageLength: 10,
            order: [[0, 'desc']],
            language: {
                search: "<i class='bi bi-search'></i>",
                searchPlaceholder: "Search records..."
            }
        });
    }

    // add new employee ajax request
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
                    Swal.fire(
                        'Added!',
                        '4 Cores Added Successfully!',
                        'success'
                    )
                    fetchSettings();
                }
                $("#add_employee_btn").text('Save');
                $("#add_employee_form")[0].reset();
                $("#addEmployeeModal").modal('hide');
                $('body').removeClass('modal-open');
                $('.modal-backdrop').remove();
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
                $('body').removeClass('modal-open');
                $('.modal-backdrop').remove();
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
                    Swal.fire(
                        'Updated!',
                        '4 Cores Updated Successfully!',
                        'success'
                    )
                    fetchSettings();
                }
                $("#edit_header_btn").text('Update');
                $("#edit_header_form")[0].reset();
                $("#editheaderModal").modal('hide');
                $('body').removeClass('modal-open');
                $('.modal-backdrop').remove();
            }
        });
    });

    // edit Header ajax request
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

    function fetchSettings() {
        $.ajax({
            url: '{{ route('fourcore') }}',
            method: 'get',
            success: function(response) {
                $("#show_spotlight").html(response);
                initializeDataTable();
            }
        });
    }

    function show_load() {
        $('.loadings').show();
        $('form').hide();
    }

    function hide_load() {
        $('.loadings').hide();
        $('form').show();
    }

    // Initial fetch
    fetchSettings();
});
</script>
@endsection