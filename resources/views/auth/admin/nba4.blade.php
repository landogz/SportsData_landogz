@extends('auth.layouts')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />



<link href="https://cdn.datatables.net/2.0.4/css/dataTables.dataTables.css" rel="stylesheet">
<link href="https://cdn.datatables.net/responsive/3.0.2/css/responsive.dataTables.css" rel="stylesheet">
  <style>
    /* Change the background color of the row when hovered */
.table tbody tr:hover {
    background-color: #f1f1f1; /* Light gray background */
    cursor: pointer; /* Change cursor to indicate clickable item */
}
/* Apply borders between table columns */
.table th, .table td {
    border-right: 1px solid #ddd; /* Add border between columns */
}

/* Remove the right border on the last column */
.table th:last-child, .table td:last-child {
    border-right: none;
}

/* Apply a border between rows */
.table tbody tr {
    border-bottom: 1px solid #ddd; /* Add border between rows */
}

/* Add hover effect */
.table tbody tr:hover {
    background-color: #f1f1f1;
    cursor: pointer;
}

.active-checkbox {
    transform: scale(1.5); /* Adjust the scale to make it bigger */
    -webkit-transform: scale(1.5); /* For Safari */
    -moz-transform: scale(1.5); /* For Firefox */
    margin: 5px; /* Optional: Add some spacing around the checkbox */
}
  </style>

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
    
    .form-control, .form-select {
        border-radius: 10px;
        border: 2px solid #e9ecef;
        padding: 0.25rem 1rem;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }
    
    .btn {
        border-radius: 10px;
        padding: 0.5rem 1rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        border: none;
        box-shadow: 0 5px 15px rgba(0, 123, 255, 0.3);
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(0, 123, 255, 0.4);
    }
    
    .btn-success {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
        box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
    }
    
    .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(40, 167, 69, 0.4);
    }
    
    .btn-warning {
        background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
        border: none;
        box-shadow: 0 5px 15px rgba(255, 193, 7, 0.3);
    }
    
    .btn-warning:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(255, 193, 7, 0.4);
    }
    
    .nav-pills .nav-link {
        border-radius: 10px;
        font-weight: 600;
        padding: 0.75rem 1.5rem;
        transition: all 0.3s ease;
    }
    
    .nav-pills .nav-link.active {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        box-shadow: 0 5px 15px rgba(0, 123, 255, 0.3);
    }
    .fade:not(.show) {
    opacity: 0;
    display: none !important;
}
</style>

<div class="container-fluid">
    <!-- Professional Header -->
    <div class="page-header">
        <div class="p-2">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active">NBA 4 Point Play Settings</li>
                </ol>
            </nav>
            <h1>NBA 4 Point Play</h1>
        </div>
    </div>

    <div class="">
        <!-- Main Card -->
        <div class="main-card">
            <!-- Game Section Header -->
            <div class="section-header">
                <h5 class="section-title">
                    <i class="bi bi-calendar-event"></i>
                    GAME
                </h5>
            </div>
            
            <div class="card-body p-3">
  
                <!-- Pills Tabs -->
                <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                  <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">TODAY</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link " id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false"  tabindex="-1">YESTERDAY</button>
                  </li>
                </ul>
                <div class="tab-content pt-2" id="myTabContent">
                  <div class="tab-pane fade  active show" id="pills-home" role="tabpanel" aria-labelledby="home-tab">
                      <section class="section">
                          <div class="row">
                            <div class="col-lg-12">
  
                              <div class="main-card">
                                  <div class="section-header d-flex justify-content-between align-items-center">
                                      <h5 class="section-title">
                                          <i class="bi bi-calendar-day"></i>
                                          TODAY'S TAB SETTINGS
                                      </h5>
  
                                      <!-- Buttons aligned to the right -->
                                      <div>
                                          <button type="button" class="btn btn-warning me-2 btn-clear-all">
                                            <i class="fas fa-trash-alt me-2"></i>Clear All Today's Data
                                          </button>
                                          <button type="button" class="btn btn-primary set_yesterday">
                                              <i class="bi-bookmark-plus-fill me-2"></i>Set this as Yesterday Data
                                          </button>
                                      </div>
                                  </div>
                                  <div class="card-body p-3">

                                  <div id="show_settings">
                                    <div style="text-align:center;">
                                      <div class="spinner-grow" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                      </div>
                                    </div>
                                  </div>
  
                                {{--   
  
                                  <!-- Table with stripped rows -->
                                  <div id="show_settings">
                                    <div style="text-align:center;">
                                      <div class="spinner-grow" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                      </div>
                                    </div>
                                  </div> --}}

                                <section class="section">
                                    <div class="row">
                                    <div class="col-lg-12">

                                                <table class="table table-bordered text-center">
                                                    <tbody id="tableBody">
                                                        @php
                                                            // Chunk teams into groups of 5
                                                            $chunks = $teamsWithNba4->chunk(5);
                                                        @endphp
                                                
                                                        @foreach ($chunks as $index => $chunk)
                                                            @php
                                                                // Set division name based on index
                                                                $division = '';
                                                                switch ($index) {
                                                                    case 0:
                                                                        $division = 'Atlantic';
                                                                        break;
                                                                    case 1:
                                                                        $division = 'Central';
                                                                        break;
                                                                    case 2:
                                                                        $division = 'Southeast';
                                                                        break;
                                                                    case 3:
                                                                        $division = 'Northwest';
                                                                        break;
                                                                    case 4:
                                                                        $division = 'Pacific';
                                                                        break;
                                                                    case 5:
                                                                        $division = 'Southwest';
                                                                        break;
                                                                }
                                                            @endphp
                                                            <!-- Division Header -->
                                                            <tr class="division-header">
                                                                <td colspan="10" style="background-color: #f1f1f1; font-weight: bold; text-align: center;">
                                                                    {{ $division }}
                                                                </td>
                                                            </tr>

                                                            <tr>
                                                                <th  width="20">Active</th>
                                                                <th>Team Name</th>
                                                                <th>Logo</th>
                                                                <th>Line</th>
                                                                <th>Home</th>
                                                                <th>Favs</th>
                                                                <th>Day</th>
                                                                <th>Away</th>
                                                                <th>Dogs</th>
                                                                <th>Actions</th>
                                                            </tr>
                                                
                                                            <!-- Team Rows -->
                                                            @foreach ($chunk as $team)
                                                                <tr data-id="{{ $team->id }}">
                                                                    <td>
                                                                        <input type="checkbox" class="active-checkbox" data-id="{{ $team->id }}" {{ $team->Active == 'yes' ? 'checked' : '' }} style="transform: scale(1.5);">
                                                                    </td>
                                                                    <td contenteditable="false" class="editable" data-column="name">{{ $team->team_name }}</td>
                                                                    <td contenteditable="false" class="editable" data-column="logo">
                                                                        @if($team->logo)
                                                                        <img src="{{ asset($team->logo) }}" alt="{{ $team->team_name }} Logo" style="width: {{ $team->team_name === 'Oklahoma City' ? '70px' : '50px' }}; height: {{ $team->team_name === 'Oklahoma City' ? '70px' : '50px' }};">
                                                                           
                                                                        @else
                                                                            No logo available
                                                                        @endif
                                                                    </td>
                                                                    <td contenteditable="true" class="editable" data-column="line">{{ $team->line }}</td>
                                                                    <td contenteditable="true" class="editable" data-column="home">{{ $team->home }}</td>
                                                                    <td contenteditable="true" class="editable" data-column="favs">{{ $team->favs }}</td>
                                                                    <td contenteditable="true" class="editable" data-column="day">{{ $team->day }}</td>
                                                                    <td contenteditable="true" class="editable" data-column="away">{{ $team->away }}</td>
                                                                    <td contenteditable="true" class="editable" data-column="dogs">{{ $team->dogs }}</td>
                                                                    {{-- <td contenteditable="true" class="editable" data-column="dup_line">{{ $team->dup_line }}</td> --}}
                                                                    <td width="200">
                                                                        <!-- Save Button with Icon -->
                                                                        {{-- <button class="btn btn-success btn-save">
                                                                            <i class="fas fa-save"></i> Save
                                                                        </button> --}}
                                                                        &nbsp;
                                                                        <!-- Clear Button with Icon -->
                                                                        <button class="btn btn-warning btn-clear">
                                                                            <i class="fas fa-trash-alt"></i> Clear
                                                                        </button>
                                                                            <button class="btn btn-warning btn-sm btn-scheduled">
                                                                            <i class="fas fa-calendar-alt"></i> TEST
                                                                        </button>
                                                                    </td>
                                                                    
                                                                </tr>
                                                            @endforeach
                                                        @endforeach
                                                    </tbody>
                                                </table>


                                    </div>
                                    </div>
                                </section>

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
  
                            <div class="main-card">
                              <div class="section-header">
                                <h5 class="section-title">
                                    <i class="bi bi-calendar-day"></i>
                                    YESTERDAY'S TAB SETTINGS
                                </h5>
                              </div>
                              <div class="card-body p-3">
      
                                    {{--   
      
                                      <!-- Table with stripped rows -->
                                      <div id="show_settings">
                                        <div style="text-align:center;">
                                          <div class="spinner-grow" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                          </div>
                                        </div>
                                      </div> --}}

                                      <div id="show_settings_yesterday">
                                        <div style="text-align:center;">
                                          <div class="spinner-grow" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                          </div>
                                        </div>
                                      </div>
    
                                    <section class="section">
                                        <div class="row">
                                        <div class="col-lg-12">
    
                                                    <table class="table table-bordered text-center">
                                                        <tbody id="tableBody">
                                                            @php
                                                                // Chunk teams into groups of 5
                                                                $chunks = $teamsWithNba4_yesterday->chunk(5);
                                                            @endphp
                                                    
                                                            @foreach ($chunks as $index => $chunk)
                                                                @php
                                                                    // Set division name based on index
                                                                    $division = '';
                                                                    switch ($index) {
                                                                        case 0:
                                                                            $division = 'Atlantic';
                                                                            break;
                                                                        case 1:
                                                                            $division = 'Central';
                                                                            break;
                                                                        case 2:
                                                                            $division = 'Southeast';
                                                                            break;
                                                                        case 3:
                                                                            $division = 'Northwest';
                                                                            break;
                                                                        case 4:
                                                                            $division = 'Pacific';
                                                                            break;
                                                                        case 5:
                                                                            $division = 'Southwest';
                                                                            break;
                                                                    }
                                                                @endphp
                                                                <!-- Division Header -->
                                                                <tr class="division-header">
                                                                    <td colspan="10" style="background-color: #f1f1f1; font-weight: bold; text-align: center;">
                                                                        {{ $division }}
                                                                    </td>
                                                                </tr>
    
                                                                <tr>
                                                                    <th  width="20">Active</th>
                                                                    <th>Team Name</th>
                                                                    <th>Logo</th>
                                                                    <th>Line</th>
                                                                    <th>Home</th>
                                                                    <th>Favs</th>
                                                                    <th>Day</th>
                                                                    <th>Away</th>
                                                                    <th>Dogs</th>
                                                                    <th>Actions</th>
                                                                </tr>
                                                    
                                                                <!-- Team Rows -->
                                                                @foreach ($chunk as $team)
                                                                    <tr data-id="{{ $team->id }}">
                                                                        <td>
                                                                            <input type="checkbox" disabled class="active-checkbox" data-id="{{ $team->id }}" {{ $team->Active == 'yes' ? 'checked' : '' }} style="transform: scale(1.5);">
                                                                        </td>
                                                                        <td contenteditable="false" class="editable" data-column="name">{{ $team->team_name }}</td>
                                                                        <td contenteditable="false" class="editable" data-column="logo">
                                                                            @if($team->logo)                                                                               
                                                                            <img src="{{ asset($team->logo) }}" alt="{{ $team->team_name }} Logo" style="width: {{ $team->team_name === 'Oklahoma City Logo' ? '70px' : '50px' }}; height: {{ $team->team_name === 'Oklahoma City Logo' ? '70px' : '50px' }};">
                                                                            @else
                                                                                No logo available
                                                                            @endif
                                                                        </td>
                                                                        <td contenteditable="false" class="editable" data-column="line">{{ $team->line }}</td>
                                                                        <td contenteditable="false" class="editable" data-column="home">{{ $team->home }}</td>
                                                                        <td contenteditable="false" class="editable" data-column="favs">{{ $team->favs }}</td>
                                                                        <td contenteditable="false" class="editable" data-column="day">{{ $team->day }}</td>
                                                                        <td contenteditable="false" class="editable" data-column="away">{{ $team->away }}</td>
                                                                        <td contenteditable="false" class="editable" data-column="dogs">{{ $team->dogs }}</td>
                                                                        {{-- <td contenteditable="true" class="editable" data-column="dup_line">{{ $team->dup_line }}</td> --}}
                                                                        <td width="200">
                                                                            <!-- Save Button with Icon -->
                                                                            {{-- <button class="btn btn-success btn-save">
                                                                                <i class="fas fa-save"></i> Save
                                                                            </button> --}}
                                                                            &nbsp;
                                                                            <!-- Clear Button with Icon -->
                                                                            {{-- <button class="btn btn-warning btn-clear">
                                                                                <i class="fas fa-trash-alt"></i> Clear
                                                                            </button> --}}
                                                                        </td>
                                                                        
                                                                    </tr>
                                                                @endforeach
                                                            @endforeach

                                                            @foreach ($total as $total)
                                                                <!-- Manually Input Total Row -->
                                                                <tr data-id="-1">
                                                                    <td colspan="2" style="font-weight: bold;">Total</td>
                                                                    <td contenteditable="true" data-column="dup_line">{{ $total->dup_line ?? 0 }}</td> <!-- Total for 'line' -->
                                                                    <td contenteditable="true" data-column="line">{{ $total->line ?? 0 }}</td> <!-- Total for 'line' -->
                                                                    <td contenteditable="true" data-column="home">{{ $total->home ?? 0 }}</td> <!-- Total for 'home' -->
                                                                    <td contenteditable="true" data-column="favs">{{ $total->favs ?? 0 }}</td> <!-- Total for 'favs' -->
                                                                    <td contenteditable="true" data-column="day">{{ $total->day ?? 0 }}</td> <!-- Total for 'day' -->
                                                                    <td contenteditable="true" data-column="away">{{ $total->away ?? 0 }}</td> <!-- Total for 'away' -->
                                                                    <td contenteditable="true" data-column="dogs">{{ $total->dogs ?? 0 }}</td> <!-- Total for 'dogs' -->
                                                                    <td></td>
                                                                </tr>
                                                                @endforeach
                                                        </tbody>
                                                    </table>
    
    
                                        </div>
                                        </div>
                                    </section>
    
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
</div>


    {{-- edit header modal --}}
<div class="modal fade" id="editheaderModal" tabindex="-1" aria-labelledby="exampleModalLabel"
data-bs-backdrop="static" aria-hidden="true">
<div class="modal-dialog modal-dialog-centered modal-lg">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabel">Edit Header values</h5>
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
        <div class="row">
                  <div class="col-sm-6">
                    <!-- select -->
                    <div class="form-group">
                      <label>Middle Text</label>
                       <input type="text" name="middletext_today" id="middletext_today" class="form-control" placeholder="">
                    </div>
                  </div>
                  <div class="col-sm-6">                    
                    <div class="form-group">
                        <label>Date</label>
                            <input type="text" name="date_today" id="date_today" class="form-control" placeholder="">
                      </div>
                  </div>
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

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script src='https://cdn.jsdelivr.net/npm/jquery@3.7.0/dist/jquery.min.js'></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>


  <script>
    $(document).ready(function () {

        toastr.options = {
    "closeButton": true, // Add close button
    "debug": false,
    "newestOnTop": true,
    "progressBar": true, // Show progress bar
    "positionClass": "toast-top-right",
    "preventDuplicates": true,
    "onclick": null,
    "showDuration": "300", // Show animation duration
    "hideDuration": "1000", // Hide animation duration
    "timeOut": "5000", // Time before auto-hiding
    "extendedTimeOut": "1000" // Time to wait before auto-hiding after hover
};

    // Store the original value when the cell is focused
    var originalValue;

    $('td[contenteditable="true"]').on('focus', function () {
        // Save the original value when the cell is focused
        originalValue = $(this).text();
    });

    // Listen for 'blur' event when the user leaves the editable cell
    $('td[contenteditable="true"]').on('blur', function () {
        var row = $(this).closest('tr');
        var id = row.data('id');
        var column = $(this).data('column');  // Get the column name (line, home, etc.)
        var newValue = $(this).text();  // Get the updated value

        // If the value has changed, save it to the database
        if (originalValue !== newValue) {
            // Prepare data for saving
            var data = {
                id: id,
                column: column,
                value: newValue,
                _token: '{{ csrf_token() }}'  // Add CSRF token for security
            };

            // Send an AJAX request to save the data
            $.ajax({
                url: '{{ route("nba4.nba4update") }}',  // Your update route
                method: 'POST',
                data: data,
                success: function (response) {
                    if (response.success) {
                        // Toastr success notification
                        toastr.success('Changes saved successfully.', 'Success', {
                            positionClass: 'toast-top-right',
                            timeOut: 5000
                        });
                    } else {
                        // Toastr error notification
                        toastr.error('Failed to save changes.', 'Error', {
                            positionClass: 'toast-top-right',
                            timeOut: 5000
                        });
                    }
                },
                error: function () {
                    // Toastr error notification
                    toastr.error('There was an error saving the data.', 'Error', {
                        positionClass: 'toast-top-right',
                        timeOut: 5000
                    });
                }
            });
        }
    });

    // Listen for changes in the Active checkbox
$('input.active-checkbox').on('change', function () {
    var row = $(this).closest('tr');
    var id = $(this).data('id'); // Get the team ID
    var isActive = $(this).prop('checked') ? 'yes' : 'no'; // Determine whether active or not

    // Prepare data for saving
    var data = {
        id: id,
        column: 'active',
        value: isActive,
        _token: '{{ csrf_token() }}'  // CSRF token for security
    };

    // Send AJAX request to save the data
    $.ajax({
        url: '{{ route("nba4.nba4update") }}',  // Your update route
        method: 'POST',
        data: data,
        success: function (response) {
            if (response.success) {
                toastr.success('Active status updated successfully.', 'Success', {
                    positionClass: 'toast-top-right',
                    timeOut: 5000
                });
            } else {
                toastr.error('Failed to update Active status.', 'Error', {
                    positionClass: 'toast-top-right',
                    timeOut: 5000
                });
            }
        },
        error: function () {
            toastr.error('There was an error updating the Active status.', 'Error', {
                positionClass: 'toast-top-right',
                timeOut: 5000
            });
        }
    });
});
//load nba games

 $(document).on('click', '.btn-scheduled', function() {
        const teamId = $(this).data('id');
        const teamName = $(this).data('team-name');
        
        // Set team info in modal
        $('#boxesModalLabel').text('Edit ATS Results');
        $('#boxes_team_name_badge').text(teamName || 'Team');
        $('#boxes_team_id').val(teamId);
        
        // Clear all input fields first
        $('#all_home, #all_h_fav, #all_h_dog, #all_h_conf, #all_away, #all_a_fav, #all_a_dog, #all_a_conf, #all_hm_off_away, #all_2nd_bb_home, #all_aw_off_home, #all_2nd_bb_away').val('');
        $('#div_h_favs, #div_h_dogs, #div_h_vrvg, #div_a_favs, #div_a_dogs, #div_a_wrvg, #div_before_div, #div_2nd_bb_div, #div_after_div').val('');
        $('#q3_title, #q3_home, #q3_away, #q3_favs, #q3_dogs').val('');
        $('#rushing_home_rush, #rushing_home_oypr, #rushing_home_pass, #rushing_year_record, #rushing_away_rush, #rushing_away_dypr, #rushing_away_pass').val('');
        $('#q3_title_display').text('Q3 • ATS RESULTS GAMES 9-12 • 2022');
        
        // Set default Q3 title
        $('#q3_title').val('Q3 • ATS RESULTS GAMES 9-12 • 2022');
        
        // Show modal first
        const modalElement = document.getElementById('boxesModal');
        const modal = new bootstrap.Modal(modalElement);
        modal.show();
        
        // Show loading overlay
        $('#boxesModalLoading').css('display', 'block');
        
        // Load existing data
        $.ajax({
            url: '{{ route("nba.getScheduled", ":id") }}'.replace(':id', teamId),
            method: 'GET',
            success: function(response) {
                // Hide loading overlay
                $('#boxesModalLoading').css('display', 'none');
                
                if (response.success && response.data) {
                    const data = response.data;
                    
                    // ALL FOES section
                    if (data.all_foes) {
                        if (data.all_foes.home != null && data.all_foes.home !== '') $('#all_home').val(data.all_foes.home);
                        if (data.all_foes.h_fav != null && data.all_foes.h_fav !== '') $('#all_h_fav').val(data.all_foes.h_fav);
                        if (data.all_foes.h_dog != null && data.all_foes.h_dog !== '') $('#all_h_dog').val(data.all_foes.h_dog);
                        if (data.all_foes.h_conf != null && data.all_foes.h_conf !== '') $('#all_h_conf').val(data.all_foes.h_conf);
                        if (data.all_foes.away != null && data.all_foes.away !== '') $('#all_away').val(data.all_foes.away);
                        if (data.all_foes.a_fav != null && data.all_foes.a_fav !== '') $('#all_a_fav').val(data.all_foes.a_fav);
                        if (data.all_foes.a_dog != null && data.all_foes.a_dog !== '') $('#all_a_dog').val(data.all_foes.a_dog);
                        if (data.all_foes.a_conf != null && data.all_foes.a_conf !== '') $('#all_a_conf').val(data.all_foes.a_conf);
                        if (data.all_foes.hm_off_away != null && data.all_foes.hm_off_away !== '') $('#all_hm_off_away').val(data.all_foes.hm_off_away);
                        if (data.all_foes.second_bb_home != null && data.all_foes.second_bb_home !== '') $('#all_2nd_bb_home').val(data.all_foes.second_bb_home);
                        if (data.all_foes.aw_off_home != null && data.all_foes.aw_off_home !== '') $('#all_aw_off_home').val(data.all_foes.aw_off_home);
                        if (data.all_foes.second_bb_away != null && data.all_foes.second_bb_away !== '') $('#all_2nd_bb_away').val(data.all_foes.second_bb_away);
                    }
                    
                    // DIVISION DATA section
                    if (data.division_data) {
                        if (data.division_data.h_favs != null && data.division_data.h_favs !== '') $('#div_h_favs').val(data.division_data.h_favs);
                        if (data.division_data.h_dogs != null && data.division_data.h_dogs !== '') $('#div_h_dogs').val(data.division_data.h_dogs);
                        if (data.division_data.h_vrvg != null && data.division_data.h_vrvg !== '') $('#div_h_vrvg').val(data.division_data.h_vrvg);
                        if (data.division_data.a_favs != null && data.division_data.a_favs !== '') $('#div_a_favs').val(data.division_data.a_favs);
                        if (data.division_data.a_dogs != null && data.division_data.a_dogs !== '') $('#div_a_dogs').val(data.division_data.a_dogs);
                        if (data.division_data.a_wrvg != null && data.division_data.a_wrvg !== '') $('#div_a_wrvg').val(data.division_data.a_wrvg);
                        if (data.division_data.before_div != null && data.division_data.before_div !== '') $('#div_before_div').val(data.division_data.before_div);
                        if (data.division_data.second_bb_div != null && data.division_data.second_bb_div !== '') $('#div_2nd_bb_div').val(data.division_data.second_bb_div);
                        if (data.division_data.after_div != null && data.division_data.after_div !== '') $('#div_after_div').val(data.division_data.after_div);
                    }
                    
                    // Q3 section
                    if (data.q3) {
                        if (data.q3.title != null && data.q3.title !== '') {
                            $('#q3_title').val(data.q3.title);
                            $('#q3_title_display').text(data.q3.title);
                        }
                        if (data.q3.home != null && data.q3.home !== '') $('#q3_home').val(data.q3.home);
                        if (data.q3.away != null && data.q3.away !== '') $('#q3_away').val(data.q3.away);
                        if (data.q3.favs != null && data.q3.favs !== '') $('#q3_favs').val(data.q3.favs);
                        if (data.q3.dogs != null && data.q3.dogs !== '') $('#q3_dogs').val(data.q3.dogs);
                    }
                    
                    // RushingStats section
                    if (data.rushing_stats) {
                        if (data.rushing_stats.home_rush != null && data.rushing_stats.home_rush !== '') $('#rushing_home_rush').val(data.rushing_stats.home_rush);
                        if (data.rushing_stats.home_oypr != null && data.rushing_stats.home_oypr !== '') $('#rushing_home_oypr').val(data.rushing_stats.home_oypr);
                        if (data.rushing_stats.home_pass != null && data.rushing_stats.home_pass !== '') $('#rushing_home_pass').val(data.rushing_stats.home_pass);
                        // Combine year_record and win_total if they exist separately, or use combined field
                        if (data.rushing_stats.year_record != null && data.rushing_stats.year_record !== '') {
                            let yearRecordValue = data.rushing_stats.year_record;
                            if (data.rushing_stats.win_total != null && data.rushing_stats.win_total !== '') {
                                yearRecordValue += ' • ' + data.rushing_stats.win_total;
                            }
                            $('#rushing_year_record').val(yearRecordValue);
                        } else if (data.rushing_stats.win_total != null && data.rushing_stats.win_total !== '') {
                            $('#rushing_year_record').val(data.rushing_stats.win_total);
                        }
                        if (data.rushing_stats.away_rush != null && data.rushing_stats.away_rush !== '') $('#rushing_away_rush').val(data.rushing_stats.away_rush);
                        if (data.rushing_stats.away_dypr != null && data.rushing_stats.away_dypr !== '') $('#rushing_away_dypr').val(data.rushing_stats.away_dypr);
                        if (data.rushing_stats.away_pass != null && data.rushing_stats.away_pass !== '') $('#rushing_away_pass').val(data.rushing_stats.away_pass);
                    }
                }
            },
            error: function() {
                // Hide loading overlay on error too
                $('#boxesModalLoading').css('display', 'none');
                // Fields already cleared, just keep defaults
            }
        });
        
        // Update Q3 title display when input changes (set up once)
        $('#q3_title').off('input').on('input', function() {
            $('#q3_title_display').text($(this).val() || 'Q3 • ATS RESULTS GAMES 9-12 • 2022');
        });
    });
    

         // Clear button action
    $('.btn-clear').click(function () {
        let row = $(this).closest('tr');
        let id = row.data('id');
        let originalData = {
            id: id,
            _token: '{{ csrf_token() }}' 
        };


        // Send the original data to the backend to reset it in the database
        $.ajax({
            url: '{{ route("nba4.nba4clear") }}',
            method: 'POST',
            data: originalData,
            success: function (response) {
                if (response.success) {
                     // Toastr success notification
                toastr.success('Data reset to default values.', 'Success', {
                    positionClass: 'toast-top-right',
                    timeOut: 5000
                });
                
                // Optionally refresh the page after success
                setTimeout(function () {
                    location.reload();
                }, 1000); // Delay for the toastr notification to appear
                } else {
                    // Toastr error notification
                toastr.error('Failed to reset data.', 'Error', {
                    positionClass: 'toast-top-right',
                    timeOut: 5000
                });
                }
            },
            error: function () {
            // Toastr error notification
            toastr.error('There was an error resetting the data.', 'Error', {
                positionClass: 'toast-top-right',
                timeOut: 5000
            });
            }
        });
    });

// Clear button action
$('.btn-clear-all').click(function () {
    // SweetAlert confirmation
    Swal.fire({
        title: 'Are you sure?',
        text: "This will reset all data to default values!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, reset it!',
        cancelButtonText: 'No, cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // User confirmed, proceed with the request
            let id = "alldata";
            let originalData = {
                id: id,
                _token: '{{ csrf_token() }}' 
            };

            // Send the original data to the backend to reset it in the database
            $.ajax({
                url: '{{ route("nba4.nba4clear") }}',
                method: 'POST',
                data: originalData,
                success: function (response) {
                    if (response.success) {
                        // Toastr success notification
                        toastr.success('Data reset to default values.', 'Success', {
                            positionClass: 'toast-top-right',
                            timeOut: 5000
                        });

                        // Optionally refresh the page after success
                        setTimeout(function () {
                            location.reload();
                        }, 1000); // Delay for the toastr notification to appear
                    } else {
                        // Toastr error notification
                        toastr.error('Failed to reset data.', 'Error', {
                            positionClass: 'toast-top-right',
                            timeOut: 5000
                        });
                    }
                },
                error: function () {
                    // Toastr error notification
                    toastr.error('There was an error resetting the data.', 'Error', {
                        positionClass: 'toast-top-right',
                        timeOut: 5000
                    });
                }
            });
        } else {
            // User canceled, no action taken
            toastr.info('Reset action canceled.', 'Info', {
                positionClass: 'toast-top-right',
                timeOut: 5000
            });
        }
    });
});


// Set all to yesterday button action
$(document).on('click', '.set_yesterday', function(e) {
    e.preventDefault();
    let csrf = '{{ csrf_token() }}';  // CSRF token for security

    // Ask for confirmation before proceeding
    Swal.fire({
        title: 'Are you sure?',
        text: "This will update all game dates to yesterday!",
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

            // Send the AJAX request to update all records
            $.ajax({
                url: '{{ route('nba4.setyesterday_nba4') }}', // Make sure this matches the route name
                method: 'POST', // Use POST for this bulk update
                data: {
                    _token: csrf  // Include the CSRF token for security
                },
                success: function(response) {
                    console.log(response);
                    if (response.success) {
                        Swal.fire(
                            'Updated!',
                            'All game dates have been set to yesterday.',
                            'success'
                        );
                        // Optionally, refresh the page or update the UI as needed
                        setTimeout(function() {
                            location.reload();  // Refresh the page after a success
                        }, 1000);
                    } else {
                        Swal.fire(
                            'Error!',
                            'An error occurred while updating the data.',
                            'error'
                        );
                    }
                },
                error: function(xhr, textStatus, errorThrown) {
                    // Handle error in case of AJAX failure
                    console.error(xhr.responseText);
                    Swal.fire(
                        'Error!',
                        'There was an error processing your request.',
                        'error'
                    );
                }
            });
        }
    });
});

fetchSettings_today();
fetchSettings_yesterday();
function fetchSettings(gameDate) {
    $.ajax({
        url: '{{ route('fetchSettings_nba4') }}',
        method: 'get',
        data: { game: gameDate },  // Send the gameDate parameter
        success: function(response) {
            if (gameDate === 'today') {
                $("#show_settings").html(response);
                $("#settings").DataTable();  // Initialize DataTable after inserting content
            } else {
                $("#show_settings_yesterday").html(response);
                $("#settings_yesterday").DataTable();  // Ensure the DataTable ID matches
            }
        }
    });
}

// Fetch today's data
function fetchSettings_today() {
    fetchSettings('today');
}

// Fetch yesterday's data
function fetchSettings_yesterday() {
    fetchSettings('yesterday');
}


         // edit Header ajax request
         $(document).on('click', '.editIconSettings', function(e) {
        e.preventDefault();
        show_load();
        let id = $(this).attr('id');
        $.ajax({
          url: '{{ route('editSettings_nba4') }}',
          method: 'get',
          data: {
            id: id,
            _token: '{{ csrf_token() }}'
          },
          success: function(response) {
            $("#middletext_today").val(response.line);
            $("#date_today").val(response.home);
            $("#header_id").val(response.id);
            hide_load()
          }
        });
      });

           // update header ajax request
           $("#edit_header_form").submit(function(e) {
        e.preventDefault();
        const fd = new FormData(this);
        $("#edit_header_btn").text('Updating...');
        $.ajax({
          url: '{{ route('updateSettings_nba4') }}',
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
fetchSettings_today();
fetchSettings_yesterday();
            }
            $("#edit_header_btn").text('Update Header Settings');
            $("#edit_header_form")[0].reset();
            $("#editheaderModal").modal('hide');
            $('body').removeClass('modal-open'); // Remove modal-open class from body
            $('.modal-backdrop').remove(); // Remove modal backdrop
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