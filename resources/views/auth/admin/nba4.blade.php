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


  </style>

  <div class="pagetitle">
      <h1>NBA 4 Point Play</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Home</a></li>
          <li class="breadcrumb-item active">NBA 4 Point Play Settings</li>
        </ol>
      </nav>
    </div>


    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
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
                                            <th>Team Name</th>
                                            <th>Logo</th>
                                            <th>Line</th>
                                            <th>Home</th>
                                            <th>Away</th>
                                            <th>Day</th>
                                            <th>Favs</th>
                                            <th>Dogs</th>
                                            <th>Dup Line</th>
                                            <th>Actions</th>
                                        </tr>
                            
                                        <!-- Team Rows -->
                                        @foreach ($chunk as $team)
                                            <tr data-id="{{ $team->id }}">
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
                                                <td contenteditable="true" class="editable" data-column="away">{{ $team->away }}</td>
                                                <td contenteditable="true" class="editable" data-column="day">{{ $team->day }}</td>
                                                <td contenteditable="true" class="editable" data-column="favs">{{ $team->favs }}</td>
                                                <td contenteditable="true" class="editable" data-column="dogs">{{ $team->dogs }}</td>
                                                <td contenteditable="true" class="editable" data-column="dup_line">{{ $team->dup_line }}</td>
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


            </div>
          </div>

        </div>

        

      </div>
    </section>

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

    
    });
</script>

    
@endsection