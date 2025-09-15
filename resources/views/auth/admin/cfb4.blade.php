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

  <div class="pagetitle">
      <h1>CFB 4 Point Play</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Home</a></li>
          <li class="breadcrumb-item active">CFB 4 Point Play Settings</li>
        </ol>
      </nav>
    </div>


    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card">

            <div class="card-body">
                <h5 class="card-title">GAME</h5>
  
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
  
                              <div class="card">
                                <div class="card-body">
                                  <div class="card-body d-flex justify-content-between align-items-center">
                                      <h5 class="card-title">TODAY'S TAB SETTINGS</h5>
  
                                      <!-- Buttons aligned to the right -->
                                      <div>
                                          <button type="button" class="btn btn-warning rounded-pill me-2 btn-clear-all">
                                            <i class="fas fa-trash-alt me-2"></i>Clear All Today's Data
                                          </button>
                                          <button type="button" class="btn btn-primary rounded-pill set_yesterday">
                                              <i class="bi-bookmark-plus-fill me-2"></i>Set this as Yesterday Data
                                          </button>
                                      </div>
                                  </div>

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
                                                            // Group teams by conference
                                                            $teamsByConference = $teamsWithCfb4->groupBy('conference');
                                                        @endphp
                                                
                                                        @foreach ($teamsByConference as $conference => $teams)
                                                            <!-- Conference Header -->
                                                            <tr class="conference-header">
                                                                <td colspan="10" style="background-color: #f1f1f1; font-weight: bold; text-align: center;">
                                                                    {{ $conference }}
                                                                </td>
                                                            </tr>

                                                            <tr>
                                                                <th  width="20">Active</th>
                                                                <th>Team Name</th>
                                                                <th>Logo</th>
                                                                <th>Line</th>
                                                                <th>Home</th>
                                                                <th>Favs</th>
                                                                <th>Away</th>
                                                                <th>Dogs</th>
                                                                <th>Foe</th>
                                                                <th>Status</th>
                                                                <th>Actions</th>
                                                            </tr>
                                                
                                                            <!-- Team Rows -->
                                                            @foreach ($teams as $team)
                                                                <tr data-id="{{ $team->cfb4s_id }}">
                                                                    <td>
                                                                        <input type="checkbox" class="active-checkbox" data-id="{{ $team->cfb4s_id }}" {{ $team->Active == 'yes' ? 'checked' : '' }} style="transform: scale(1.5);">
                                                                    </td>
                                                                    <td contenteditable="false" class="editable" data-column="name">{{ $team->team_name }}</td>
                                                                    <td contenteditable="false" class="editable" data-column="logo">
                                                                        @if($team->logo)
                                                                        <img src="{{ asset($team->logo) }}" alt="{{ $team->team_name }} Logo" style="width: 50px; height: 50px;">
                                                                        @else
                                                                            No logo available
                                                                        @endif
                                                                    </td>
                                                                    <td contenteditable="true" class="editable" data-column="line">{{ $team->line }}</td>
                                                                    <td contenteditable="true" class="editable" data-column="home">{{ $team->home }}</td>
                                                                    <td contenteditable="true" class="editable" data-column="favs">{{ $team->favs }}</td>
                                                                    <td contenteditable="true" class="editable" data-column="away">{{ $team->away }}</td>
                                                                    <td contenteditable="true" class="editable" data-column="dogs">{{ $team->dogs }}</td>
                                                                    <td>
                                                                        <div class="foe-container" style="display: flex; align-items: center; gap: 10px;">
                                                                            <select class="form-select foe-select" data-id="{{ $team->cfb4s_id }}" data-column="foe" style="flex: 1;">
                                                                                <option value="">Select Opponent</option>
                                                                                @foreach ($allCfbTeams as $opponent)
                                                                                    @if($opponent->team_id != $team->team_id)
                                                                                        @php
                                                                                            // Get the team nickname from teams_name table
                                                                                            $opponentNickname = DB::table('teams_name')
                                                                                                ->where('team_id', $opponent->team_id)
                                                                                                ->value('team_nickname');
                                                                                        @endphp
                                                                                        <option value="{{ $opponent->team_id }}" data-logo="{{ asset($opponent->logo) }}" {{ $team->foe == $opponent->team_id ? 'selected' : '' }}>
                                                                                            {{ $opponent->team_name }} ({{ $opponentNickname }})
                                                                                        </option>
                                                                                    @endif
                                                                                @endforeach
                                                                            </select>
                                                                            <div class="foe-logo" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                                                                @if($team->foe)
                                                                                    @php
                                                                                        $foeTeam = DB::table('teams')
                                                                                            ->where('team_id', $team->foe)
                                                                                            ->first();
                                                                                    @endphp
                                                                                    @if($foeTeam)
                                                                                        <img src="{{ asset($foeTeam->logo) }}" alt="Foe Logo" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                                                                    @endif
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <select class="form-select status-select" data-id="{{ $team->cfb4s_id }}" data-column="status">
                                                                            <option value="">Select Here</option>
                                                                            <option value="Win" {{ $team->status == 'Win' ? 'selected' : '' }}>Win</option>
                                                                            <option value="Loss" {{ $team->status == 'Loss' ? 'selected' : '' }}>Loss</option>
                                                                            <option value="Rain" {{ $team->status == 'Rain' ? 'selected' : '' }}>Rain</option>
                                                                            <option value="Rain1" {{ $team->status == 'Rain1' ? 'selected' : '' }}>Rain1</option>
                                                                            <option value="Push" {{ $team->status == 'Push' ? 'selected' : '' }}>Push</option>
                                                                            <option value="Ghost" {{ $team->status == 'Ghost' ? 'selected' : '' }}>Ghost</option>
                                                                        </select>
                                                                    </td>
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
  
                                <div class="card">
                                    <div class="card-body">
                                      <div class="card-body d-flex justify-content-between align-items-center">
                                          <h5 class="card-title">YESTERDAY'S TAB SETTINGS</h5>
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
                                                                // Group teams by conference for yesterday
                                                                $teamsByConference_yesterday = $teamsWithCfb4_yesterday->groupBy('conference');
                                                            @endphp
                                                    
                                                            @foreach ($teamsByConference_yesterday as $conference => $teams)
                                                                <!-- Conference Header -->
                                                                <tr class="conference-header">
                                                                    <td colspan="11" style="background-color: #f1f1f1; font-weight: bold; text-align: center;">
                                                                        {{ $conference }}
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
                                                                    <th>Status</th>
                                                                    <th>Actions</th>
                                                                </tr>
                                                     
                                                                <!-- Team Rows -->
                                                                @foreach ($teams as $team)
                                                                    <tr data-id="{{ $team->cfb4s_id }}">
                                                                        <td>
                                                                            <input type="checkbox" disabled class="active-checkbox" data-id="{{ $team->cfb4s_id }}" {{ $team->Active == 'yes' ? 'checked' : '' }} style="transform: scale(1.5);">
                                                                        </td>
                                                                        <td contenteditable="false" class="editable" data-column="name">{{ $team->team_name }}</td>
                                                                        <td contenteditable="false" class="editable" data-column="logo">
                                                                            @if($team->logo)                                                                               
                                                                            <img src="{{ asset($team->logo) }}" alt="{{ $team->team_name }} Logo" style="width: 50px; height: 50px;">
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
                                                                        <td>
                                                                            <select class="form-select status-select" data-id="{{ $team->cfb4s_id }}" data-column="status">
                                                                                <option value="">Select Here</option>
                                                                                <option value="Win" {{ $team->status == 'Win' ? 'selected' : '' }}>Win</option>
                                                                                <option value="Loss" {{ $team->status == 'Loss' ? 'selected' : '' }}>Loss</option>
                                                                                <option value="Rain" {{ $team->status == 'Rain' ? 'selected' : '' }}>Rain</option>
                                                                                <option value="Rain1" {{ $team->status == 'Rain1' ? 'selected' : '' }}>Rain1</option>
                                                                                <option value="Push" {{ $team->status == 'Push' ? 'selected' : '' }}>Push</option>
                                                                                <option value="Ghost" {{ $team->status == 'Ghost' ? 'selected' : '' }}>Ghost</option>
                                                                            </select>
                                                                        </td>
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
    </section>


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
                url: '{{ route("cfb4.cfb4update") }}',  // Your update route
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
        url: '{{ route("cfb4.cfb4update") }}',  // Your update route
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
            url: '{{ route("cfb4.cfb4clear") }}',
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
                url: '{{ route("cfb4.cfb4clear") }}',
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
                url: '{{ route('cfb4.setyesterday_cfb4') }}', // Make sure this matches the route name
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
        url: '{{ route('fetchSettings_cfb4') }}',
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
          url: '{{ route('editSettings_cfb4') }}',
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
          url: '{{ route('updateSettings_cfb4') }}',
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

    // Listen for changes in the Status dropdown
    $('.status-select').on('change', function () {
        var row = $(this).closest('tr');
        var id = $(this).data('id');
        var selectedStatus = $(this).val();

        // Prepare data for saving
        var data = {
            id: id,
            column: 'status',
            value: selectedStatus,
            _token: '{{ csrf_token() }}'
        };

        // Send AJAX request to save the data
        $.ajax({
            url: '{{ route("cfb4.cfb4update") }}',
            method: 'POST',
            data: data,
            success: function (response) {
                if (response.success) {
                    if (selectedStatus) {
                        toastr.success('Status updated successfully.', 'Success', {
                            positionClass: 'toast-top-right',
                            timeOut: 5000
                        });
                    } else {
                        toastr.success('Status cleared successfully.', 'Success', {
                            positionClass: 'toast-top-right',
                            timeOut: 5000
                        });
                    }
                } else {
                    toastr.error('Failed to update status.', 'Error', {
                        positionClass: 'toast-top-right',
                        timeOut: 5000
                    });
                }
            },
            error: function (xhr, status, error) {
                toastr.error('There was an error updating the status.', 'Error', {
                    positionClass: 'toast-top-right',
                    timeOut: 5000
                });
            }
        });
    });

    // Listen for changes in the Foe dropdown
    $('.foe-select').on('change', function () {
        var row = $(this).closest('tr');
        var id = $(this).data('id');
        var selectedFoe = $(this).val();
        var selectedOption = $(this).find('option:selected');
        var logoUrl = selectedOption.data('logo');
        

        
        // Update the logo display immediately
        var logoContainer = $(this).closest('.foe-container').find('.foe-logo');
        if (selectedFoe && logoUrl) {
            logoContainer.html('<img src="' + logoUrl + '" alt="Foe Logo" style="max-width: 100%; max-height: 100%; object-fit: contain;">');
        } else {
            logoContainer.empty();
        }

        // Prepare data for saving
        var data = {
            id: id,
            column: 'foe',
            value: selectedFoe,
            _token: '{{ csrf_token() }}'
        };



        // Send AJAX request to save the data
        $.ajax({
            url: '{{ route("cfb4.cfb4update") }}',
            method: 'POST',
            data: data,
            success: function (response) {
                if (response.success) {
                    if (selectedFoe) {
                        toastr.success('Opponent updated successfully.', 'Success', {
                            positionClass: 'toast-top-right',
                            timeOut: 5000
                        });
                    } else {
                        toastr.success('Opponent cleared successfully.', 'Success', {
                            positionClass: 'toast-top-right',
                            timeOut: 5000
                        });
                    }
                } else {
                    toastr.error('Failed to update opponent.', 'Error', {
                        positionClass: 'toast-top-right',
                        timeOut: 5000
                    });
                }
            },
            error: function (xhr, status, error) {
                toastr.error('There was an error updating the opponent.', 'Error', {
                    positionClass: 'toast-top-right',
                    timeOut: 5000
                });
            }
        });
    });

</script>

    
@endsection 