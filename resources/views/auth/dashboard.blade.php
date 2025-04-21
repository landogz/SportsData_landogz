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
    margin-bottom: 1.5rem;
}

.card-header {
    background: white;
    border-bottom: 1px solid rgba(33, 40, 50, 0.125);
    padding: 1.5rem;
}

.card-title {
    color: #2c3e50;
    font-weight: 600;
    margin: 0;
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

.nav-pills .nav-link {
    color: #2c3e50;
    font-weight: 500;
    padding: 0.75rem 1.5rem;
    border-radius: 0.5rem;
    transition: all 0.3s ease;
}

.nav-pills .nav-link.active {
    background: linear-gradient(45deg, #0061f2, #6900f2);
    color: white;
}

.nav-pills .nav-link:hover:not(.active) {
    background: rgba(33, 40, 50, 0.05);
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

.form-check-input:checked {
    background-color: #6900f2;
    border-color: #6900f2;
}

.tab-content {
    padding-top: 1.5rem;
}

.loadings {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 200px;
}
</style>

<div class="page-header">
    <h1>NBA2Mins</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">NBA2Mins Settings</li>
        </ol>
    </nav>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-title">GAME</h5>
        <ul class="nav nav-pills" id="pills-tab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">TODAY</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">YESTERDAY</button>
            </li>
        </ul>
    </div>
    <div class="card-body">
        <div class="tab-content" id="myTabContent">
            <!-- Today's Tab -->
            <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="home-tab">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title">TODAY'S TAB SETTINGS</h5>
                        <div>
                            <button type="button" class="btn btn-add me-2" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
                                <i class="bi-plus-circle me-2"></i>Add New NBA2Mins
                            </button>
                            <button type="button" class="btn btn-default set_yesterday">
                                <i class="bi-bookmark-plus-fill me-2"></i>Set this as Yesterday Data
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="show_settings">
                            <div class="text-center p-5">
                                <div class="spinner-grow" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">The Good</h5>
                    </div>
                    <div class="card-body" id="show_all_employees_good">
                        <div class="text-center p-5">
                            <div class="spinner-grow" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">The Bad</h5>
                    </div>
                    <div class="card-body" id="show_all_employees_bad">
                        <div class="text-center p-5">
                            <div class="spinner-grow" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">The Ugly</h5>
                    </div>
                    <div class="card-body" id="show_all_employees_ugly">
                        <div class="text-center p-5">
                            <div class="spinner-grow" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title">Misc</h5>
                    </div>
                    <div class="card-body" id="show_all_employees_misc">
                        <div class="text-center p-5">
                            <div class="spinner-grow" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Yesterday's Tab -->
            <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="profile-tab">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">YESTERDAY'S TAB SETTINGS</h5>
                    </div>
                    <div class="card-body" id="show_settings_yday">
                        <div class="text-center p-5">
                            <div class="spinner-grow" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">The Good</h5>
                    </div>
                    <div class="card-body" id="show_all_employees_good_yday">
                        <div class="text-center p-5">
                            <div class="spinner-grow" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">The Bad</h5>
                    </div>
                    <div class="card-body" id="show_all_employees_bad_yday">
                        <div class="text-center p-5">
                            <div class="spinner-grow" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">The Ugly</h5>
                    </div>
                    <div class="card-body" id="show_all_employees_ugly_yday">
                        <div class="text-center p-5">
                            <div class="spinner-grow" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title">Misc</h5>
                        <div>
                            <button type="button" class="btn btn-default set_ghost">
                                <i class="bi-bookmark-plus-fill me-2"></i>Set All to Ghost
                            </button>
                        </div>
                    </div>
                    <div class="card-body" id="show_all_employees_misc_yday">
                        <div class="text-center p-5">
                            <div class="spinner-grow" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                    </div>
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
                <h5 class="modal-title">Add New NBA2Mins</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="add_employee_form" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Team</label>
                            <select name="team_id" class="form-control" required>
                                @foreach($teamsData as $teamName)
                                    <option value="{{ $teamName->id }}">{{ $teamName->team_fullname }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Category</label>
                            <select name="category" class="form-control" required>
                                <option value="The Good">The Good</option>
                                <option value="The Bad">The Bad</option>
                                <option value="The Ugly">The Ugly</option>
                                <option value="Misc">Misc</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-3 mt-2">
                        <div class="col-md-3">
                            <label class="form-label">MRT</label>
                            <input type="text" name="mrt" class="form-control" placeholder="MRT">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">One Loss</label>
                            <input type="text" name="one_loss" class="form-control" placeholder="One Loss">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Two Loss</label>
                            <input type="text" name="two_loss" class="form-control" placeholder="Two Loss">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Type</label>
                            <input type="text" name="type" class="form-control" placeholder="Type">
                        </div>
                    </div>
                    <div class="row g-3 mt-2">
                        <div class="col-12">
                            <label class="form-label">Middle Text</label>
                            <input type="text" name="the_category" class="form-control" placeholder="E-Middle Text">
                        </div>
                    </div>
                    <div class="row g-3 mt-2">
                        <div class="col-md-3">
                            <label class="form-label">LINE</label>
                            <input type="text" name="line" class="form-control" placeholder="LINE">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">AVG LINE</label>
                            <input type="text" name="avg_line" class="form-control" placeholder="AVG LINE">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">AVG LDIFF</label>
                            <input type="text" name="avg_ldiff" class="form-control" placeholder="AVG LDIFF">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">YTD</label>
                            <input type="text" name="ytd" class="form-control" placeholder="YTD">
                        </div>
                    </div>
                    <div class="row g-3 mt-2">
                        <div class="col-md-6">
                            <label class="form-label">Game Number</label>
                            <input type="text" name="game" id="game" class="form-control" placeholder="Game Rotation Number">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" id="add_employee_btn" class="btn btn-primary">Add NBA2Mins</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Header Modal -->
<div class="modal fade" id="editheaderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Header Values</h5>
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
                    <div class="mb-3">
                        <label class="form-label">Date</label>
                        <input type="text" class="form-control" name="date_settings" id="date_settings" placeholder="Enter Date">
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Yesterday W-L Tally</label>
                            <input type="text" name="yesterday_1_settings" id="yesterday_1_settings" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">&nbsp;</label>
                            <input type="text" name="yesterday_2_settings" id="yesterday_2_settings" class="form-control" required>
                        </div>
                    </div>
                    <div class="row g-3 mt-2">
                        <div class="col-md-6">
                            <label class="form-label">Week W-L Tally</label>
                            <input type="text" name="thisweek_1_settings" id="thisweek_1_settings" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">&nbsp;</label>
                            <input type="text" name="thisweek_2_settings" id="thisweek_2_settings" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3 mt-2">
                        <label class="form-label">Week W-L Tally Text</label>
                        <input type="text" name="week_text" id="week_text" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" id="edit_header_btn" class="btn btn-success">Update Header Settings</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Employee Modal -->
<div class="modal fade" id="editEmployeeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit NBA2Mins</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="loadings text-center p-5">
                <div class="spinner-grow" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
            <form id="edit_employee_form" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="emp_id" id="emp_id">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Team</label>
                            <select name="team_update" id="team_update" class="form-control" required>
                                <option value="">Select Team</option>
                                @foreach($teamsData as $teamName)
                                    <option value="{{ $teamName->id }}">{{ $teamName->team_fullname }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Category</label>
                            <select name="category_update" id="category_update" class="form-control" required>
                                <option value="The Good">The Good</option>
                                <option value="The Bad">The Bad</option>
                                <option value="The Ugly">The Ugly</option>
                                <option value="Misc">Misc</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-3 mt-2">
                        <div class="col-md-3">
                            <label class="form-label">MRT</label>
                            <input type="text" name="mrt_update" id="mrt_update" class="form-control" placeholder="MRT">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">One Loss</label>
                            <input type="text" name="one_loss_update" id="one_loss_update" class="form-control" placeholder="One Loss">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Two Loss</label>
                            <input type="text" name="two_loss_update" id="two_loss_update" class="form-control" placeholder="Two Loss">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Type</label>
                            <input type="text" name="type_update" id="type_update" class="form-control" placeholder="Type">
                        </div>
                    </div>
                    <div class="row g-3 mt-2">
                        <div class="col-12">
                            <label class="form-label">Middle Text</label>
                            <input type="text" name="the_category_update" id="the_category_update" class="form-control" placeholder="E-Middle Text" required>
                        </div>
                    </div>
                    <div class="row g-3 mt-2">
                        <div class="col-md-3">
                            <label class="form-label">LINE</label>
                            <input type="text" name="line_update" id="line_update" class="form-control" placeholder="LINE">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">AVG LINE</label>
                            <input type="text" name="avg_line_update" id="avg_line_update" class="form-control" placeholder="AVG LINE">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">AVG LDIFF</label>
                            <input type="text" name="avg_ldiff_update" id="avg_ldiff_update" class="form-control" placeholder="AVG LDIFF">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">YTD</label>
                            <input type="text" name="ytd_update" id="ytd_update" class="form-control" placeholder="YTD">
                        </div>
                    </div>
                    <div class="row g-3 mt-2">
                        <div class="col-md-6">
                            <label class="form-label">Game Number</label>
                            <input type="text" name="game_update" id="game_update" class="form-control" placeholder="Game Rotation Number">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="team_status" id="team_status" class="form-control">
                                <option value="">Select Here</option>
                                <option value="Win">Win</option>
                                <option value="Loss">Loss</option>
                                <option value="Rain">Rain</option>
                                <option value="Rain1">Rain1</option>
                                <option value="Push">Push</option>
                                <option value="Ghost">Ghost</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" id="edit_employee_btn" class="btn btn-success">Update NBA2Mins</button>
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

<script>
$(function() {
    // Initialize DataTable
    function initializeDataTable(tableId) {
        if ($.fn.DataTable.isDataTable(tableId)) {
            $(tableId).DataTable().destroy();
        }
        
        $(tableId).DataTable({
            responsive: true,
            pageLength: 10,
            order: [[0, 'asc']],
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
            url: '{{ route('store') }}',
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
                        'Team Added Successfully!',
                        'success'
                    )
                    fetchAllEmployees();
                }
                $("#add_employee_btn").text('Add NBA2Mins');
                $("#add_employee_form")[0].reset();
                $("#addEmployeeModal").modal('hide');
                $('body').removeClass('modal-open');
                $('.modal-backdrop').remove();
            }
        });
    });

    // edit employee ajax request
    $(document).on('click', '.editIcon', function(e) {
        e.preventDefault();
        show_load();
        let id = $(this).attr('id');
        $.ajax({
            url: '{{ route('edit') }}',
            method: 'get',
            data: {
                id: id,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                $("#team_update").val(response.team_id);
                $("#category_update").val(response.category);
                $("#mrt_update").val(response.mrt);
                $("#one_loss_update").val(response.one_loss);
                $("#two_loss_update").val(response.two_loss);
                $("#type_update").val(response.type);
                $("#the_category_update").val(response.the_category);
                $("#line_update").val(response.line);
                $("#avg_line_update").val(response.avg_line);
                $("#avg_ldiff_update").val(response.avg_ldiff);
                $("#ytd_update").val(response.ytd);
                $("#team_status").val(response.status);
                $("#game_update").val(response.Game_Number);
                $("#emp_id").val(response.id);
                hide_load();
            }
        });
    });

    // update employee ajax request
    $("#edit_employee_form").submit(function(e) {
        e.preventDefault();
        const fd = new FormData(this);
        $("#edit_employee_btn").text('Updating...');
        $.ajax({
            url: '{{ route('update') }}',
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
                        'Team Updated Successfully!',
                        'success'
                    )
                    fetchAllEmployees();
                }
                $("#edit_employee_btn").text('Update NBA2Mins');
                $("#edit_employee_form")[0].reset();
                $("#editEmployeeModal").modal('hide');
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
            url: '{{ route('updateSettings') }}',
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
                        'Header Updated Successfully!',
                        'success'
                    )
                    fetchSettings();
                }
                $("#edit_header_btn").text('Update Header Settings');
                $("#edit_header_form")[0].reset();
                $("#editheaderModal").modal('hide');
                $('body').removeClass('modal-open');
                $('.modal-backdrop').remove();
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
                    url: '{{ route('delete') }}',
                    method: 'delete',
                    data: {
                        id: id,
                        _token: csrf
                    },
                    success: function(response) {
                        Swal.fire(
                            'Deleted!',
                            'Your file has been deleted.',
                            'success'
                        )
                        fetchAllEmployees();
                    }
                });
            }
        })
    });

    // set yesterday ajax request
    $(document).on('click', '.set_yesterday', function(e) {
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
            confirmButtonText: 'Yes, Move it!'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Processing...',
                    html: 'Please wait while we update the data.',
                    allowOutsideClick: false,
                    onBeforeOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                $.ajax({
                    url: '{{ route('setYesterday') }}',
                    method: 'delete',
                    data: {
                        id: id,
                        _token: csrf
                    },
                    success: function(response) {
                        Swal.fire(
                            'Moved!',
                            'Data has been moved to yesterday.',
                            'success'
                        )
                        fetchAllEmployees();
                        fetchSettings();
                    },
                    error: function(xhr, textStatus, errorThrown) {
                        console.error(xhr.responseText);
                        Swal.fire(
                            'Error!',
                            'An error occurred while processing your request.',
                            'error'
                        )
                    }
                });
            }
        });
    });

    // set ghost ajax request
    $(document).on('click', '.set_ghost', function(e) {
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
            confirmButtonText: 'Yes, Set it!'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Processing...',
                    html: 'Please wait while we update the data.',
                    allowOutsideClick: false,
                    onBeforeOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                $.ajax({
                    url: '{{ route('setghost') }}',
                    method: 'delete',
                    data: {
                        id: id,
                        _token: csrf
                    },
                    success: function(response) {
                        Swal.fire(
                            'Success',
                            'All Misc record set to Ghost Status',
                            'success'
                        )
                        fetchAllEmployees();
                        fetchSettings();
                    },
                    error: function(xhr, textStatus, errorThrown) {
                        console.error(xhr.responseText);
                        Swal.fire(
                            'Error!',
                            'An error occurred while processing your request.',
                            'error'
                        )
                    }
                });
            }
        });
    });

    // edit Header ajax request
    $(document).on('click', '.editIconSettings', function(e) {
        e.preventDefault();
        show_load();
        let id = $(this).attr('id');
        $.ajax({
            url: '{{ route('editSettings') }}',
            method: 'get',
            data: {
                id: id,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                $("#yesterday_1_settings").val(response.category);
                $("#yesterday_2_settings").val(response.mrt);
                $("#thisweek_1_settings").val(response.one_loss);
                $("#thisweek_2_settings").val(response.two_loss);
                $("#date_settings").val(response.type);
                $("#week_text").val(response.the_category);
                $("#header_id").val(response.id);
                hide_load();
            }
        });
    });

    function fetchAllEmployees() {
        // Today's tab
        $.ajax({
            url: '{{ route('fetchAll') }}',
            method: 'get',
            success: function(response) {
                $("#show_all_employees_good").html(response);
                initializeDataTable("#list_fetchAll");
            }
        });

        $.ajax({
            url: '{{ route('fetchAll_bad') }}',
            method: 'get',
            success: function(response) {
                $("#show_all_employees_bad").html(response);
                initializeDataTable("#list_fetchAll_bad");
            }
        });

        $.ajax({
            url: '{{ route('fetchAll_ugly') }}',
            method: 'get',
            success: function(response) {
                $("#show_all_employees_ugly").html(response);
                initializeDataTable("#list_fetchAll_ugly");
            }
        });

        $.ajax({
            url: '{{ route('fetchAll_misc') }}',
            method: 'get',
            success: function(response) {
                $("#show_all_employees_misc").html(response);
                initializeDataTable("#list_fetchAll_misc");
            }
        });

        // Yesterday's tab
        $.ajax({
            url: '{{ route('fetchAll_yday') }}',
            method: 'get',
            success: function(response) {
                $("#show_all_employees_good_yday").html(response);
                initializeDataTable("#list_fetchAll_yday");
            }
        });

        $.ajax({
            url: '{{ route('fetchAll_bad_yday') }}',
            method: 'get',
            success: function(response) {
                $("#show_all_employees_bad_yday").html(response);
                initializeDataTable("#list_fetchAll_bad_yday");
            }
        });

        $.ajax({
            url: '{{ route('fetchAll_ugly_yday') }}',
            method: 'get',
            success: function(response) {
                $("#show_all_employees_ugly_yday").html(response);
                initializeDataTable("#list_fetchAll_ugly_yday");
            }
        });

        $.ajax({
            url: '{{ route('fetchAll_misc_yday') }}',
            method: 'get',
            success: function(response) {
                $("#show_all_employees_misc_yday").html(response);
                initializeDataTable("#list_fetchAll_misc_yday");
            }
        });
    }

    function fetchSettings() {
        $.ajax({
            url: '{{ route('fetchSettings') }}',
            method: 'get',
            success: function(response) {
                $("#show_settings").html(response);
                initializeDataTable("#settings");
            }
        });

        $.ajax({
            url: '{{ route('fetchSettings_yday') }}',
            method: 'get',
            success: function(response) {
                $("#show_settings_yday").html(response);
                initializeDataTable("#settings_yday");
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
    fetchAllEmployees();
    fetchSettings();
});
</script>
@endsection