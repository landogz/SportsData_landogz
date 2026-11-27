@extends('auth.layouts')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />



<link href="https://cdn.datatables.net/2.0.4/css/dataTables.dataTables.css" rel="stylesheet">
<link href="https://cdn.datatables.net/responsive/3.0.2/css/responsive.dataTables.css" rel="stylesheet">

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
    
    .btn-warning {
        background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
        border: none;
        box-shadow: 0 5px 15px rgba(255, 193, 7, 0.3);
    }
    
    .btn-warning:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(255, 193, 7, 0.4);
    }
    
    .btn-info {
        background: linear-gradient(135deg, #6f42c1 0%, #5a32a3 100%);
        border: none;
        box-shadow: 0 5px 15px rgba(111, 66, 193, 0.3);
        color: white;
    }
    
    .btn-info:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(111, 66, 193, 0.4);
        color: white;
        background: linear-gradient(135deg, #5a32a3 0%, #4a2a8a 100%);
    }
    
    /* Change the background color of the row when hovered */
    .table tbody tr:hover {
        background-color: #f1f1f1; /* Light gray background */
        cursor: pointer; /* Change cursor to indicate clickable item */
    }
    /* Apply borders between table columns */
    .table th, .table td {
        border-right: 1px solid #ddd; /* Add border between columns */ */
        align-content: center !important;
    }

    /* Remove the right border on the last column */
    .table th:last-child, .table td:last-child {
        border-right: none;
    }

    /* Apply a border between rows */
    .table tbody tr {
        border-bottom: 1px solid #ddd; /* Add border between rows */
    }

    .active-checkbox {
        transform: scale(1.5); /* Adjust the scale to make it bigger */
        -webkit-transform: scale(1.5); /* For Safari */
        -moz-transform: scale(1.5); /* For Firefox */
        margin: 5px; /* Optional: Add some spacing around the checkbox */
    }
    .cke_notifications_area {
        display: none !important;
    }
    .bg-warning {
        background-color: purple !important;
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
    
    .conference-header {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%) !important;
        font-weight: 700;
        font-size: 1.1rem;
    }
</style>

<div class="container-fluid">
    <!-- Professional Header -->
    <div class="page-header">
        <div class="p-2">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active">CFB 4 Point Play Settings</li>
                </ol>
            </nav>
            <h1>CFB 4 Point Play</h1>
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
                      <!-- Today's Settings Section -->
                      <div class="main-card">
                          <div class="section-header">
                              <h5 class="section-title">
                                  <i class="bi bi-calendar-day"></i>
                                  TODAY'S TAB SETTINGS
                              </h5>
                          </div>
                          
                          <div class="card-body p-3">
                              <!-- Buttons -->
                              <div class="d-flex justify-content-end gap-2 mb-3">
                                  <button type="button" class="btn btn-warning btn-clear-all">
                                    <i class="fas fa-trash-alt me-2"></i>Clear All Today's Data
                                  </button>
                                  <button type="button" class="btn btn-dark btn-reverse-all-play-on" title="2nd half regression: what's good we Play against, what's bad we Play on. Press again to put it back.">
                                      <i class="fas fa-exchange-alt me-2"></i>Reverse All Play On
                                  </button>
                                  <button type="button" class="btn btn-primary set_yesterday">
                                      <i class="bi-bookmark-plus-fill me-2"></i>Set this as Yesterday Data
                                  </button>
                                  <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#injuriesModal">
                                      <i class="fas fa-user-injured me-2"></i>Manage Additional Information
                                  </button>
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

                              <div class="table-responsive">
                                  <table class="table table-bordered text-center">
                                      <tbody id="tableBody">
                                          @php
                                              // Group teams by conference
                                              $teamsByConference = $teamsWithCfb4->groupBy('conference');
                                          @endphp
                                  
                                          @foreach ($teamsByConference as $conference => $teams)
                                              <!-- Conference Header -->
                                              <tr class="conference-header  bg-dark text-white" >
                                                  <td colspan="13" style="text-align: center;">
                                                      {{ $conference }}
                                                  </td>
                                              </tr>

                                              <tr>
                                                  <th  width="20">Active</th>
                                                  <th>Team Name</th>
                                                  <th>Logo</th>
                                                  <th>Line</th>
                                                  <th>Foe</th>
                                                  <th>Home</th>
                                                  <th>Favs</th>
                                                  <th>Away</th>
                                                  <th>Dogs</th>
                                                  <th>G Default</th>
                                                  <th>Play On</th>
                                                  <th>Series</th>
                                                  <th>Status</th>
                                                  <th>Actions</th>
                                              </tr>
                                  
                                              <!-- Team Rows -->
                                              @foreach ($teams as $team)
                                                  <tr data-id="{{ $team->cfb4s_id }}" style="align-content: center !important;">
                                                      <td>
                                                          <input type="checkbox" class="active-checkbox" data-id="{{ $team->cfb4s_id }}" {{ $team->Active == 'yes' ? 'checked' : '' }} style="transform: scale(1.5);">
                                                      </td>
                                                      <td contenteditable="false" class="editable" data-column="name" style="align-content: center !important;">{{ $team->team_name }}</td>
                                                      <td contenteditable="false" class="editable" data-column="logo">
                                                          @if($team->logo)
                                                          <img src="{{ asset($team->logo) }}" alt="{{ $team->team_name }} Logo" style="width: 50px; height: 50px;">
                                                          @else
                                                              No logo available
                                                          @endif
                                                      </td>
                                                      <td contenteditable="true" class="editable" data-column="line" style="align-content: center !important;">{{ $team->line }}</td>
                                                      <td>
                                                          <div class="foe-container" style="display: flex; align-items: center; gap: 10px;">
                                                              <select class="form-select foe-play-select" data-id="{{ $team->cfb4s_id }}" data-column="foe_play" style="flex: 1;">
                                                                  <option value="">Select Opponent</option>
                                                                  @foreach ($allCfbTeams as $opponent)
                                                                      @if($opponent->team_id != $team->team_id)
                                                                          @php
                                                                              // Nickname comes from App\Support\TeamNicknames, which scopes the
                                                                              // lookup to this sport and carries the teams whose teams.id and
                                                                              // teams_name.team_id disagree. This used to be a DB query right
                                                                              // here - once per option, per select, per row.
                                                                              // Display team name with nickname, or just team name if no nickname
                                                                              $displayName = \App\Support\TeamNicknames::labelByFeedId('NCAAF', $opponent->team_id, $opponent->team_name);
                                                                          @endphp
                                                                          <option value="{{ $opponent->team_id }}" data-logo="{{ asset($opponent->logo) }}" {{ (isset($team->foe_play) && $team->foe_play == $opponent->team_id) ? 'selected' : '' }}>
                                                                              {{ $displayName }}
                                                                          </option>
                                                                      @endif
                                                                  @endforeach
                                                              </select>
                                                              <div class="foe-play-logo" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                                                  @if(isset($team->foe_play) && $team->foe_play)
                                                                      @php
                                                                          $foePlayTeam = DB::table('teams')
                                                                              ->where('team_id', $team->foe_play)
                                                                              ->first();
                                                                      @endphp
                                                                      @if($foePlayTeam)
                                                                          <img src="{{ asset($foePlayTeam->logo) }}" alt="Foe Play Logo" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                                                      @endif
                                                                  @endif
                                                              </div>
                                                          </div>
                                                      </td>
                                                      <td contenteditable="true" class="editable" data-column="home" style="align-content: center !important;">{{ $team->home }}</td>
                                                      <td contenteditable="true" class="editable" data-column="favs" style="align-content: center !important;">{{ $team->favs }}</td>
                                                      <td contenteditable="true" class="editable" data-column="away" style="align-content: center !important;">{{ $team->away }}</td>
                                                      <td contenteditable="true" class="editable" data-column="dogs" style="align-content: center !important;">{{ $team->dogs }}</td>
                                                      <td style="align-content: center !important;">
                                                          <select class="form-select gtendy-select" data-id="{{ $team->cfb4s_id }}" data-column="Gtendy">
                                                              <option value="">Select G Default</option>
                                                              <option value="G1" {{ (isset($team->Gtendy) && $team->Gtendy == 'G1') ? 'selected' : '' }}>G1</option>
                                                              <option value="G2" {{ (isset($team->Gtendy) && $team->Gtendy == 'G2') ? 'selected' : '' }}>G2</option>
                                                              <option value="G3" {{ (isset($team->Gtendy) && $team->Gtendy == 'G3') ? 'selected' : '' }}>G3</option>
                                                          </select>
                                                      </td>
                                                      <td width="350" style="align-content: center !important;">
                                                          <div class="foe-container" style="display: flex; align-items: center; gap: 10px;">
                                                              <button type="button" class="btn btn-sm btn-outline-dark btn-reverse-play-on" data-id="{{ $team->cfb4s_id }}" title="Reverse this row's Play On">
                                                                  <i class="fas fa-exchange-alt"></i>
                                                              </button>
                                                              <select class="form-select foe-select" data-id="{{ $team->cfb4s_id }}" data-column="foe" style="flex: 1;">
                                                                  <option value="">Select Opponent</option>
                                                                  @foreach ($allCfbTeams as $opponent)
                                                                      @php
                                                                          // Nickname comes from App\Support\TeamNicknames, which scopes the
                                                                          // lookup to this sport and carries the teams whose teams.id and
                                                                          // teams_name.team_id disagree. This used to be a DB query right
                                                                          // here - once per option, per select, per row.
                                                                          // Display team name with nickname, or just team name if no nickname
                                                                          $displayName = \App\Support\TeamNicknames::labelByFeedId('NCAAF', $opponent->team_id, $opponent->team_name);
                                                                      @endphp
                                                                      <option value="{{ $opponent->team_id }}" data-logo="{{ asset($opponent->logo) }}" {{ $team->foe == $opponent->team_id ? 'selected' : '' }}>
                                                                          {{ $displayName }}
                                                                      </option>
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
                                                      <td style="align-content: center !important;">
                                                          <select class="form-select series-select" data-id="{{ $team->cfb4s_id }}" data-column="series">
                                                              <option value="">Select Series</option>
                                                              <option value="Series 5" {{ $team->series == 'Series 5' ? 'selected' : '' }}>Series 5</option>
                                                              <option value="Series 4" {{ $team->series == 'Series 4' ? 'selected' : '' }}>Series 4</option>
                                                              <option value="Sleeper Cell" {{ $team->series == 'Sleeper Cell' ? 'selected' : '' }}>Sleeper Cell</option>
                                                          </select>
                                                      </td>
                                                      <td style="align-content: center !important;">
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
                                                      <td width="250" style="align-content: center !important;">
                                                          <!-- Edit Tendency Button -->
                                                          <a href="{{ route('cfb4.editTendencies', $team->cfb4s_id) }}" class="btn btn-info btn-sm">
                                                              <i class="fas fa-edit"></i> Tendency
                                                          </a>
                                                          <!-- Boxes Button -->
                                                          <button class="btn btn-success btn-sm btn-boxes" data-id="{{ $team->cfb4s_id }}" data-team-name="{{ $team->team_name }}">
                                                              <i class="fas fa-box"></i> Boxes
                                                          </button>
                                                          <!-- Clear Button with Icon -->
                                                          <button class="btn btn-warning btn-sm btn-clear">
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
                      </div>
                  </div>
                  <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="profile-tab">
                      <!-- Yesterday's Settings Section -->
                      <div class="main-card">
                          <div class="section-header">
                              <h5 class="section-title">
                                  <i class="bi bi-calendar-check"></i>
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
    
                              <div class="table-responsive">
                                  <table class="table table-bordered text-center">
                                      <tbody id="tableBody">
                                          @php
                                              // Group teams by conference for yesterday
                                              $teamsByConference_yesterday = $teamsWithCfb4_yesterday->groupBy('conference');
                                          @endphp
                                  
                                          @foreach ($teamsByConference_yesterday as $conference => $teams)
                                              <!-- Conference Header -->
                                              <tr class="conference-header">
                                                  <td colspan="15" style="text-align: center;">
                                                      {{ $conference }}
                                                  </td>
                                              </tr>
     
                                              <tr>
                                                  <th  width="20">Active</th>
                                                  <th>Team Name</th>
                                                  <th>Logo</th>
                                                  <th>Line</th>
                                                  <th>Foe</th>
                                                  <th>Home</th>
                                                  <th>Favs</th>
                                                  <th>Day</th>
                                                  <th>Away</th>
                                                  <th>Dogs</th>
                                                  <th>G Default</th>
                                                  <th>Play On</th>
                                                  <th>Series</th>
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
                                                      <td>
                                                          <div class="foe-container" style="display: flex; align-items: center; gap: 10px;">
                                                              <select class="form-select foe-play-select" data-id="{{ $team->cfb4s_id }}" data-column="foe_play" disabled style="flex: 1;">
                                                                  <option value="">Select Opponent</option>
                                                                  @foreach ($allCfbTeams as $opponent)
                                                                      @if($opponent->team_id != $team->team_id)
                                                                          @php
                                                                              // Nickname comes from App\Support\TeamNicknames, which scopes the
                                                                              // lookup to this sport and carries the teams whose teams.id and
                                                                              // teams_name.team_id disagree. This used to be a DB query right
                                                                              // here - once per option, per select, per row.
                                                                              // Display team name with nickname, or just team name if no nickname
                                                                              $displayName = \App\Support\TeamNicknames::labelByFeedId('NCAAF', $opponent->team_id, $opponent->team_name);
                                                                          @endphp
                                                                          <option value="{{ $opponent->team_id }}" data-logo="{{ asset($opponent->logo) }}" {{ (isset($team->foe_play) && $team->foe_play == $opponent->team_id) ? 'selected' : '' }}>
                                                                              {{ $displayName }}
                                                                          </option>
                                                                      @endif
                                                                  @endforeach
                                                              </select>
                                                              <div class="foe-play-logo" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                                                  @if(isset($team->foe_play) && $team->foe_play)
                                                                      @php
                                                                          $foePlayTeam = DB::table('teams')
                                                                              ->where('team_id', $team->foe_play)
                                                                              ->first();
                                                                      @endphp
                                                                      @if($foePlayTeam)
                                                                          <img src="{{ asset($foePlayTeam->logo) }}" alt="Foe Play Logo" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                                                      @endif
                                                                  @endif
                                                              </div>
                                                          </div>
                                                      </td>
                                                      <td contenteditable="false" class="editable" data-column="home">{{ $team->home }}</td>
                                                      <td contenteditable="false" class="editable" data-column="favs">{{ $team->favs }}</td>
                                                      <td contenteditable="false" class="editable" data-column="day">{{ $team->day }}</td>
                                                      <td contenteditable="false" class="editable" data-column="away">{{ $team->away }}</td>
                                                      <td contenteditable="false" class="editable" data-column="dogs">{{ $team->dogs }}</td>
                                                      <td>
                                                          <select class="form-select gtendy-select" data-id="{{ $team->cfb4s_id }}" data-column="Gtendy" disabled>
                                                              <option value="">Select G Default</option>
                                                              <option value="G1" {{ (isset($team->Gtendy) && $team->Gtendy == 'G1') ? 'selected' : '' }}>G1</option>
                                                              <option value="G2" {{ (isset($team->Gtendy) && $team->Gtendy == 'G2') ? 'selected' : '' }}>G2</option>
                                                              <option value="G3" {{ (isset($team->Gtendy) && $team->Gtendy == 'G3') ? 'selected' : '' }}>G3</option>
                                                          </select>
                                                      </td>
                                                      <td>
                                                          <div class="foe-container" style="display: flex; align-items: center; gap: 10px;">
                                                              <select class="form-select foe-select" data-id="{{ $team->cfb4s_id }}" data-column="foe" disabled style="flex: 1;">
                                                                  <option value="">Select Opponent</option>
                                                                  @foreach ($allCfbTeams as $opponent)
                                                                      @php
                                                                          // Nickname comes from App\Support\TeamNicknames, which scopes the
                                                                          // lookup to this sport and carries the teams whose teams.id and
                                                                          // teams_name.team_id disagree. This used to be a DB query right
                                                                          // here - once per option, per select, per row.
                                                                          // Display team name with nickname, or just team name if no nickname
                                                                          $displayName = \App\Support\TeamNicknames::labelByFeedId('NCAAF', $opponent->team_id, $opponent->team_name);
                                                                      @endphp
                                                                      <option value="{{ $opponent->team_id }}" data-logo="{{ asset($opponent->logo) }}" {{ (isset($team->foe) && $team->foe == $opponent->team_id) ? 'selected' : '' }}>
                                                                          {{ $displayName }}
                                                                      </option>
                                                                  @endforeach
                                                              </select>
                                                              <div class="foe-logo" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                                                  @if(isset($team->foe) && $team->foe)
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
                                                          <select class="form-select series-select" data-id="{{ $team->cfb4s_id }}" data-column="series">
                                                              <option value="">Select Series</option>
                                                              <option value="Series 5" {{ $team->series == 'Series 5' ? 'selected' : '' }}>Series 5</option>
                                                              <option value="Series 4" {{ $team->series == 'Series 4' ? 'selected' : '' }}>Series 4</option>
                                                              <option value="Sleeper Cell" {{ $team->series == 'Sleeper Cell' ? 'selected' : '' }}>Sleeper Cell</option>
                                                          </select>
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
                                                  <td></td> <!-- G Default column for totals -->
                                              </tr>
                                          @endforeach
                                      </tbody>
                                  </table>
                              </div>
                          </div>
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
                <div class="row">
                  <div class="col-sm-6">
                    <div class="form-group">
                      <label>Win</label>
                      <input type="text" name="win_today" id="win_today" class="form-control" placeholder="">
                    </div>
                  </div>
                  <div class="col-sm-6">                    
                    <div class="form-group">
                        <label>Loss</label>
                            <input type="text" name="loss_today" id="loss_today" class="form-control" placeholder="">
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

    {{-- Injuries Modal --}}
<div class="modal fade" id="injuriesModal" tabindex="-1" aria-labelledby="injuriesModalLabel"
data-bs-backdrop="static" aria-hidden="true">
<div class="modal-dialog modal-dialog-centered" style="max-width: 75%; width: 75%;">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="injuriesModalLabel">Manage Additional Information</h5>
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>

    <div class="modal-body">
      <!-- Tab Navigation -->
      <ul class="nav nav-tabs" id="injuriesTab" role="tablist">
        <li class="nav-item" role="presentation">
          <button class="nav-link active" id="injuries-tab" data-bs-toggle="tab" data-bs-target="#injuries" type="button" role="tab" aria-controls="injuries" aria-selected="true">
            <i class="fas fa-user-injured me-2"></i>Injuries
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="margins-tab" data-bs-toggle="tab" data-bs-target="#margins" type="button" role="tab" aria-controls="margins" aria-selected="false">
            <i class="fas fa-chart-line me-2"></i>Margins
          </button>
        </li>
      </ul>

      <!-- Tab Content -->
      <div class="tab-content" id="injuriesTabContent">
        <!-- Injuries Tab -->
        <div class="tab-pane fade show active" id="injuries" role="tabpanel" aria-labelledby="injuries-tab">
          <!-- Add New Injury Form -->
          <div class="card mb-3">
            <div class="card-header">
              <h6 class="mb-0">Add New Injury</h6>
            </div>
            <div class="card-body">
              <form id="addInjuryForm">
                @csrf
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group mb-3">
                      <label for="injury_active">Active</label>
                      <select class="form-select" id="injury_active" name="Active" required>
                        <option value="">Select Status</option>
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group mb-3">
                      <label for="injury_team">Team</label>
                      <div class="d-flex align-items-center">
                        <select class="form-select me-2" id="injury_team" name="team_id" required style="flex: 1;">
                          <option value="">Select Team</option>
                          @foreach ($allCfbTeams as $team)
                            <option value="{{ $team->team_id }}" data-logo="{{ asset($team->logo) }}">{{ $team->team_name }}</option>
                          @endforeach
                        </select>
                        <div id="team_logo_display" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border: 1px solid #ddd; border-radius: 4px; background-color: #f8f9fa;">
                          <i class="fas fa-image text-muted"></i>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group mb-3">
                      <label for="injury_first_name">First Name</label>
                      <input type="text" class="form-control" id="injury_first_name" name="first_name" required>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group mb-3">
                      <label for="injury_last_name">Last Name</label>
                      <input type="text" class="form-control" id="injury_last_name" name="last_name" required>
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group mb-3">
                      <label for="injury_position">Position</label>
                      <select class="form-select" id="injury_position" name="position" required>
                        <option value="">Select Position</option>
                        <option value="QB">QB</option>
                        <option value="RB">RB</option>
                        <option value="WR">WR</option>
                        <option value="OL">OL</option>
                        <option value="C">C</option>
                        <option value="DL">DL</option>
                        <option value="LB">LB</option>
                        <option value="DB">DB</option>
                        <option value="CB">CB</option>
                        <option value="P">P</option>
                        <option value="PK">PK</option>
                        <option value="TE">TE</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group mb-3">
                      <label for="injury_status">Status</label>
                      <select class="form-select" id="injury_status" name="status" required>
                        <option value="">Select Status</option>
                        <option value="Doubtful">Doubtful</option>
                        <option value="Game Time">Game Time</option>
                        <option value="Out">Out</option>
                        <option value="Probable">Probable</option>
                        <option value="Personal">Personal</option>
                        <option value="Questions">Questions</option>
                        <option value="Unknown">Unknown</option>
                      </select>
                    </div>
                  </div>
                </div>
                <div class="text-end">
                  <button type="submit" class="btn btn-success">
                    <i class="fas fa-plus me-2"></i>Add Injury
                  </button>
                </div>
              </form>
            </div>
          </div>

          <!-- Injuries List -->
          <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h6 class="mb-0">Current Injuries</h6>
              <button type="button" class="btn btn-outline-warning btn-sm" onclick="resetInjuriesActiveStatus()">
                <i class="fas fa-undo me-1"></i>Reset All Active
              </button>
            </div>
            <div class="card-body">
              <div id="injuriesList">
                <div class="text-center">
                  <div class="spinner-grow" role="status">
                    <span class="visually-hidden">Loading...</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Margins Tab -->
        <div class="tab-pane fade" id="margins" role="tabpanel" aria-labelledby="margins-tab">
          <!-- Add New Margin Form -->
          <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h6 class="mb-0">Add New Margin</h6>
              <button type="button" class="btn btn-outline-primary btn-sm" onclick="resetMarginForm()">
                <i class="fas fa-plus me-1"></i>New Margin
              </button>
            </div>
            <div class="card-body">
              <form id="addMarginForm">
                @csrf
                <!-- Flags Row: Active + Double Top Matchup -->
                <div class="row" style="padding-top: 20px;">
                  <div class="col-md-6">
                    <div class="form-group mb-3">
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="margin_active" value="1">
                        <label class="form-check-label" for="margin_active">
                          <strong>Active</strong>
                        </label>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group mb-3">
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="margin_duplicate" name="duplicate" value="1">
                        <label class="form-check-label" for="margin_duplicate">
                          <strong>Yes, this is a Double Top Matchup</strong>
                        </label>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-3">
                    <div class="form-group mb-3">
                      <label for="margin_team">Team</label>
                      <div class="d-flex align-items-center">
                        <select class="form-select me-2" id="margin_team" name="team_id" required style="flex: 1;">
                          <option value="">Select Team</option>
                          @foreach ($allCfbTeams as $team)
                            <option value="{{ $team->team_id }}" data-logo="{{ asset($team->logo) }}">{{ $team->team_name }}</option>
                          @endforeach
                        </select>
                        <div id="margin_team_logo_display" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border: 1px solid #ddd; border-radius: 4px; background-color: #f8f9fa;">
                          <i class="fas fa-image text-muted"></i>
                        </div>
                      </div>
                    </div>
                    <div class="form-group mb-3">
                      <label for="margin_rot1">Rot #</label>
                      <input type="text" class="form-control" id="margin_rot1" name="rot1" placeholder="Enter rotation number">
                    </div>
                  </div>
                  <div class="col-md-3" id="opposite_team_section" style="display: none;">
                    <div class="form-group mb-3">
                      <label for="margin_opposite_team">Opposite Team</label>
                      <div class="d-flex align-items-center">
                        <select class="form-select me-2" id="margin_opposite_team" name="opposite_team_id" style="flex: 1;">
                          <option value="">Select Opposite Team</option>
                          @foreach ($allCfbTeams as $team)
                            <option value="{{ $team->team_id }}" data-logo="{{ asset($team->logo) }}">{{ $team->team_name }}</option>
                          @endforeach
                        </select>
                        <div id="margin_opposite_team_logo_display" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border: 1px solid #ddd; border-radius: 4px; background-color: #f8f9fa;">
                          <i class="fas fa-image text-muted"></i>
                        </div>
                      </div>
                    </div>
                    <div class="form-group mb-3">
                      <label for="margin_rot2">Rot #</label>
                      <input type="text" class="form-control" id="margin_rot2" name="rot2" placeholder="Enter rotation number">
                    </div>
                  </div>
                  <div class="col-md-3">                    
                    <div class="form-group mb-3">
                        <label for="margin_result">Result</label>
                        <select class="form-select" id="margin_result" name="result">
                          <option value="">Select Here</option>
                          <option value="Win">Win</option>
                          <option value="Loss">Loss</option>
                          <option value="Rain">Rain</option>
                          <option value="Rain1">Rain1</option>
                          <option value="Push">Push</option>
                          <option value="Ghost">Ghost</option>
                        </select>
                      </div>
                    <div class="form-group mb-3">
                      <label for="margin_logo_displayed">Logo Displayed</label>
                      <div class="d-flex align-items-center">
                        <select class="form-select me-2" id="margin_logo_displayed" name="logo" required style="flex: 1;">
                          <option value="">Select Team</option>
                          @foreach ($allCfbTeams as $team)
                            <option value="{{ $team->team_id }}" data-logo="{{ asset($team->logo) }}">{{ $team->team_name }}</option>
                          @endforeach
                        </select>
                        <div id="margin_logo_displayed_logo_display" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border: 1px solid #ddd; border-radius: 4px; background-color: #f8f9fa;">
                          <i class="fas fa-image text-muted"></i>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="form-group mb-3">
                      <label for="margin_rating">Rating</label>
                      <select class="form-select" id="margin_rating" name="rating" required>
                        <option value="">Select Rating</option>
                        <option value="1">1 Star</option>
                        <option value="2">2 Stars</option>
                        <option value="Pass">Pass</option>
                      </select>
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-12">
                    <div class="form-group mb-3">
                      <label for="margin_text1">Title Team</label>
                      <input type="text" class="form-control" id="margin_text1" name="text1">
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-12">
                    <div class="form-group mb-3">
                      <label for="margin_text2">Synopsis Team</label>
                      <textarea class="form-control" id="margin_text2" name="text2" rows="5"></textarea>
                    </div>
                  </div>
                </div>
                <div class="row" id="opposite_team_text_section" style="display: none;">
                  <div class="col-md-12">
                    <div class="form-group mb-3">
                      <label for="margin_text3">Title Opposite Team</label>
                      <input type="text" class="form-control" id="margin_text3" name="text3">
                    </div>
                  </div>
                </div>
                <div class="row" id="opposite_team_synopsis_section" style="display: none;">
                  <div class="col-md-12">
                    <div class="form-group mb-3">
                      <label for="margin_text4">Synopsis Opposite Team</label>
                      <textarea class="form-control" id="margin_text4" name="text4" rows="5"></textarea>
                    </div>
                  </div>
                </div>
                <div class="text-end">
                  <button type="submit" class="btn btn-success">
                    <i class="fas fa-plus me-2"></i>Add Margin
                  </button>
                </div>
              </form>
            </div>
          </div>

          <!-- Margins List -->
          <div class="card">
            <div class="card-header">
              <h6 class="mb-0">Current Margins</h6>
            </div>
            <div class="card-body">
              <div id="marginsList">
                <div class="text-center">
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
    
    <div class="modal-footer">
      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
    </div>
  </div>
</div>
</div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script src='https://cdn.jsdelivr.net/npm/jquery@3.7.0/dist/jquery.min.js'></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<!-- CKEditor 4.19.1 -->
<script src="https://cdn.ckeditor.com/4.19.1/standard/ckeditor.js"></script>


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
        
        // Immediately update UI for this row: Uncheck active checkbox
        row.find('.active-checkbox').prop('checked', false);
        
        // Reset FOE dropdown for this row
        row.find('.foe-select').val('');
        
        // Reset Play On dropdown for this row
        row.find('.foe-play-select').val('');
        
        // Reset Series dropdown for this row
        row.find('.series-select').val('');
        
        // Clear foe logo for this row
        row.find('.foe-logo').empty();
        
        // Clear foe-play logo for this row
        row.find('.foe-play-logo').empty();
        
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
            // Immediately update UI: Uncheck all active checkboxes
            $('.active-checkbox').prop('checked', false);
            
            // Reset all FOE dropdowns (without triggering change to avoid multiple AJAX calls)
            $('.foe-select').val('');
            
            // Reset all Play On dropdowns (without triggering change to avoid multiple AJAX calls)
            $('.foe-play-select').val('');
            
            // Reset all Series dropdowns (without triggering change to avoid multiple AJAX calls)
            $('.series-select').val('');
            
            // Clear all foe logos
            $('.foe-logo').empty();
            
            // Clear all foe-play logos
            $('.foe-play-logo').empty();
            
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
                // Table is now a simple table, no DataTable initialization
            } else {
                $("#show_settings_yesterday").html(response);
                // Table is now a simple table, no DataTable initialization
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
            $("#win_today").val(response.away);
            $("#loss_today").val(response.day);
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

    // Listen for changes in the Series dropdown
    $('.series-select').on('change', function () {
        var row = $(this).closest('tr');
        var id = $(this).data('id');
        var selectedSeries = $(this).val();

        // Prepare data for saving
        var data = {
            id: id,
            column: 'series',
            value: selectedSeries,
            _token: '{{ csrf_token() }}'
        };

        // Send AJAX request to save the data
        $.ajax({
            url: '{{ route("cfb4.cfb4update") }}',
            method: 'POST',
            data: data,
            success: function (response) {
                if (response.success) {
                    if (selectedSeries) {
                        toastr.success('Series updated successfully.', 'Success', {
                            positionClass: 'toast-top-right',
                            timeOut: 5000
                        });
                    } else {
                        toastr.success('Series cleared successfully.', 'Success', {
                            positionClass: 'toast-top-right',
                            timeOut: 5000
                        });
                    }
                } else {
                    toastr.error('Failed to update series.', 'Error', {
                        positionClass: 'toast-top-right',
                        timeOut: 5000
                    });
                }
            },
            error: function (xhr, status, error) {
                toastr.error('There was an error updating the series.', 'Error', {
                    positionClass: 'toast-top-right',
                    timeOut: 5000
                });
            }
        });
    });

    // Listen for changes in the G Default dropdown
    $('.gtendy-select').on('change', function () {
        var row = $(this).closest('tr');
        var id = $(this).data('id');
        var selectedGtendy = $(this).val();

        // Prepare data for saving
        var data = {
            id: id,
            column: 'Gtendy',
            value: selectedGtendy,
            _token: '{{ csrf_token() }}'
        };

        // Send AJAX request to save the data
        $.ajax({
            url: '{{ route("cfb4.cfb4update") }}',
            method: 'POST',
            data: data,
            success: function (response) {
                if (response.success) {
                    if (selectedGtendy) {
                        toastr.success('G Default updated successfully.', 'Success', {
                            positionClass: 'toast-top-right',
                            timeOut: 5000
                        });
                    } else {
                        toastr.success('G Default cleared successfully.', 'Success', {
                            positionClass: 'toast-top-right',
                            timeOut: 5000
                        });
                    }
                } else {
                    toastr.error('Failed to update G Default.', 'Error', {
                        positionClass: 'toast-top-right',
                        timeOut: 5000
                    });
                }
            },
            error: function (xhr, status, error) {
                toastr.error('There was an error updating the G Default.', 'Error', {
                    positionClass: 'toast-top-right',
                    timeOut: 5000
                });
            }
        });
    });

    // Reverse Play On - Marc's 2nd half regression.
    //
    // "so whats good - we Play against / so whats bad - we Play on". The server
    // does the flip (own team <-> foe) because only it knows the row's team_id
    // and which id space this board stores it in; this just repaints the select
    // and the logo from what came back, so the page never needs reloading.
    // Pressing again puts the row back.
    function applyReversedPlayOn(rows) {
        $.each(rows, function (_, row) {
            var select = $('.foe-select[data-id="' + row.id + '"]');
            if (!select.length) {
                return;
            }

            select.val(row.foe === null ? '' : String(row.foe));

            var logoContainer = select.closest('.foe-container').find('.foe-logo');
            if (row.logo) {
                logoContainer.html('<img src="' + row.logo + '" alt="Foe Logo" style="max-width: 100%; max-height: 100%; object-fit: contain;">');
            } else {
                logoContainer.empty();
            }
        });
    }

    function reversePlayOn(target, button) {
        button.prop('disabled', true);

        $.ajax({
            url: '{{ route("cfb4.reversePlayOn") }}',
            method: 'POST',
            data: { id: target, _token: '{{ csrf_token() }}' },
            success: function (response) {
                if (response.success) {
                    applyReversedPlayOn(response.rows);

                    if (response.reversed > 0) {
                        toastr.success(
                            'Play On reversed on ' + response.reversed + ' row' + (response.reversed === 1 ? '' : 's') + '.',
                            'Reversed',
                            { positionClass: 'toast-top-right', timeOut: 5000 }
                        );
                    } else {
                        toastr.info('Nothing to reverse - no row changed.', 'Reverse Play On', {
                            positionClass: 'toast-top-right',
                            timeOut: 5000
                        });
                    }
                } else {
                    toastr.error(response.message || 'Failed to reverse Play On.', 'Error', {
                        positionClass: 'toast-top-right',
                        timeOut: 5000
                    });
                }
            },
            error: function () {
                toastr.error('There was an error reversing Play On.', 'Error', {
                    positionClass: 'toast-top-right',
                    timeOut: 5000
                });
            },
            complete: function () {
                button.prop('disabled', false);
            }
        });
    }

    $('.btn-reverse-play-on').on('click', function () {
        reversePlayOn($(this).data('id'), $(this));
    });

    $('.btn-reverse-all-play-on').on('click', function () {
        var button = $(this);

        if (!confirm("Reverse Play On for every team on today's board?\n\nWhat's good becomes Play against, what's bad becomes Play on. Press the button again to put it back.")) {
            return;
        }

        reversePlayOn('all', button);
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

    // Handle foe-play-select change event
    $('.foe-play-select').on('change', function () {
        var row = $(this).closest('tr');
        var id = $(this).data('id');
        var selectedFoe = $(this).val();
        var selectedOption = $(this).find('option:selected');
        var logoUrl = selectedOption.data('logo');
        
        // Update the logo display immediately
        var logoContainer = $(this).closest('.foe-container').find('.foe-play-logo');
        if (selectedFoe && logoUrl) {
            logoContainer.html('<img src="' + logoUrl + '" alt="Foe Play Logo" style="max-width: 100%; max-height: 100%; object-fit: contain;">');
        } else {
            logoContainer.empty();
        }

        // Prepare data for saving
        var data = {
            id: id,
            column: 'foe_play',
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
                        toastr.success('Foe updated successfully.', 'Success', {
                            positionClass: 'toast-top-right',
                            timeOut: 5000
                        });
                    } else {
                        toastr.success('Foe cleared successfully.', 'Success', {
                            positionClass: 'toast-top-right',
                            timeOut: 5000
                        });
                    }
                } else {
                    toastr.error('Failed to update foe.', 'Error', {
                        positionClass: 'toast-top-right',
                        timeOut: 5000
                    });
                }
            },
            error: function (xhr, status, error) {
                console.error('Error updating foe:', error);
                toastr.error('An error occurred while updating foe.', 'Error', {
                    positionClass: 'toast-top-right',
                    timeOut: 5000
                });
            }
        });
    });

    // Injuries Modal Functionality
    $(document).ready(function() {
        // Load injuries when modal is shown
        $('#injuriesModal').on('shown.bs.modal', function() {
            loadInjuries();
        });

        // Initialize CKEditor and load margins when margins tab is shown
        $('#margins-tab').on('click', function() {
            if (typeof CKEDITOR !== 'undefined' && !CKEDITOR.instances.margin_text2) {
                CKEDITOR.replace('margin_text2');
            }
            if (typeof CKEDITOR !== 'undefined' && !CKEDITOR.instances.margin_text4) {
                CKEDITOR.replace('margin_text4');
            }
            loadMargins();
        });

        // Handle team logo display for margins
        $('#margin_team').on('change', function() {
            var selectedOption = $(this).find('option:selected');
            var logoUrl = selectedOption.data('logo');
            var logoDisplay = $('#margin_team_logo_display');
            
            if (logoUrl && logoUrl !== '') {
                logoDisplay.html('<img src="' + logoUrl + '" alt="Team Logo" style="max-width: 100%; max-height: 100%; object-fit: contain;">');
            } else {
                logoDisplay.html('<i class="fas fa-image text-muted"></i>');
            }
        });

        // Handle opposite team logo display for margins
        $('#margin_opposite_team').on('change', function() {
            var selectedOption = $(this).find('option:selected');
            var logoUrl = selectedOption.data('logo');
            var logoDisplay = $('#margin_opposite_team_logo_display');
            
            if (logoUrl && logoUrl !== '') {
                logoDisplay.html('<img src="' + logoUrl + '" alt="Opposite Team Logo" style="max-width: 100%; max-height: 100%; object-fit: contain;">');
            } else {
                logoDisplay.html('<i class="fas fa-image text-muted"></i>');
            }
        });

        // Handle logo displayed team selection for margins
        $('#margin_logo_displayed').on('change', function() {
            var selectedOption = $(this).find('option:selected');
            var logoUrl = selectedOption.data('logo');
            var logoDisplay = $('#margin_logo_displayed_logo_display');
            
            if (logoUrl && logoUrl !== '') {
                logoDisplay.html('<img src="' + logoUrl + '" alt="Logo Displayed" style="max-width: 100%; max-height: 100%; object-fit: contain;">');
            } else {
                logoDisplay.html('<i class="fas fa-image text-muted"></i>');
            }
        });

        // Reset modal when Injuries button is clicked
        $('button[data-bs-target="#injuriesModal"]').on('click', function() {
            resetInjuriesModal();
        });

        // Handle team logo display when team is selected
        $('#injury_team').on('change', function() {
            var selectedOption = $(this).find('option:selected');
            var logoUrl = selectedOption.data('logo');
            var logoDisplay = $('#team_logo_display');
            
            if (logoUrl && logoUrl !== '') {
                logoDisplay.html('<img src="' + logoUrl + '" alt="Team Logo" style="max-width: 100%; max-height: 100%; object-fit: contain;">');
            } else {
                logoDisplay.html('<i class="fas fa-image text-muted"></i>');
            }
        });

        // Margins form submission handler
        $('#addMarginForm').off('submit').on('submit', function(e) {
            e.preventDefault();
            
            var formData = $(this).serialize();
            // Ensure Active flag is included explicitly
            formData += '&active=' + ($('#margin_active').is(':checked') ? 1 : 0);
            var marginId = $('#margin_id').val();
            var url, method;
            
            // Determine if this is an edit or add operation
            if (marginId && marginId !== '') {
                // Update existing margin
                url = '{{ route("margins.update", ":id") }}'.replace(':id', marginId);
                method = 'PUT';
            } else {
                // Add new margin
                url = '{{ route("margins.store") }}';
                method = 'POST';
            }
            
            // Get CKEditor content if it exists
            if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances.margin_text2) {
                formData += '&text2=' + encodeURIComponent(CKEDITOR.instances.margin_text2.getData());
            }
            if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances.margin_text4) {
                formData += '&text4=' + encodeURIComponent(CKEDITOR.instances.margin_text4.getData());
            }
            
            $.ajax({
                url: url,
                method: method,
                data: formData,
                success: function(response) {
                    if (response.success) {
                        var message = marginId ? 'Margin updated successfully!' : 'Margin added successfully!';
                        Swal.fire({
                            title: 'Success!',
                            text: message,
                            icon: 'success',
                            timer: 2000,
                            showConfirmButton: false
                        });
                        
                        // Reset form and UI
                        resetMarginForm();
                        loadMargins();
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: response.message || 'Failed to save margin.',
                            icon: 'error'
                        });
                    }
                },
                error: function(xhr) {
                    var errorMessage = 'An error occurred while saving the margin.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    Swal.fire({
                        title: 'Error!',
                        text: errorMessage,
                        icon: 'error'
                    });
                }
            });
        });

        // Delegate Active toggle handler in margins list
        $(document).off('change', '.margin-active-toggle').on('change', '.margin-active-toggle', function() {
            var id = $(this).data('id');
            var active = $(this).is(':checked') ? 1 : 0;
            $.ajax({
                url: '{{ route("margins.setActive", ":id") }}'.replace(':id', id),
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    active: active
                },
                success: function(resp){
                    if(resp.success){
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            title: 'Updated!',
                            text: 'Active status changed.',
                            icon: 'success',
                            timer: 1500,
                            showConfirmButton: false
                        });
                    } else {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            title: 'Error!',
                            text: resp.message || 'Failed to update active status.',
                            icon: 'error'
                        });
                    }
                },
                error: function(){
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        title: 'Error!',
                        text: 'Failed to update Active.',
                        icon: 'error'
                    });
                }
            });
        });

        // Consolidated form submission handler for both add and edit
        $('#addInjuryForm').off('submit').on('submit', function(e) {
            e.preventDefault();
            
            var formData = $(this).serialize();
            var injuryId = $('#injury_id').val();
            var url, method;
            
            // Determine if this is an edit or add operation
            if (injuryId && injuryId !== '') {
                // Update existing injury
                url = '{{ route("injuries.update", ":id") }}'.replace(':id', injuryId);
                method = 'PUT';
            } else {
                // Add new injury
                url = '{{ route("injuries.store") }}';
                method = 'POST';
            }
            
            $.ajax({
                url: url,
                method: method,
                data: formData,
                success: function(response) {
                    if (response.success) {
                        var message = injuryId ? 'Injury updated successfully!' : 'Injury added successfully!';
                        Swal.fire({
                            title: 'Success!',
                            text: message,
                            icon: 'success',
                            timer: 2000,
                            showConfirmButton: false
                        });
                        
                        // Reset form and UI
                        $('#addInjuryForm')[0].reset();
                        $('#injury_id').remove();
                        $('#addInjuryForm').find('.card-header h6').text('Add New Injury');
                        $('#addInjuryForm').find('button[type="submit"]').html('<i class="fas fa-plus me-2"></i>Add Injury');
                        loadInjuries();
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: response.message || 'Failed to save injury.',
                            icon: 'error'
                        });
                    }
                },
                error: function(xhr) {
                    var errorMessage = 'An error occurred while saving the injury.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    Swal.fire({
                        title: 'Error!',
                        text: errorMessage,
                        icon: 'error'
                    });
                }
            });
        });
    });

    // Function to reset the injuries modal
    function resetInjuriesModal() {
        // Reset injuries form
        $('#addInjuryForm')[0].reset();
        $('#injury_id').remove();
        $('#addInjuryForm').find('.card-header h6').text('Add New Injury');
        $('#addInjuryForm').find('button[type="submit"]').html('<i class="fas fa-plus me-2"></i>Add Injury');
        $('#team_logo_display').html('<i class="fas fa-image text-muted"></i>');
        
        // Reset margins form
        $('#addMarginForm')[0].reset();
        $('#margin_id').remove();
        $('#addMarginForm').find('.card-header h6').text('Add New Margin');
        $('#addMarginForm').find('button[type="submit"]').html('<i class="fas fa-plus me-2"></i>Add Margin');
        $('#margin_team_logo_display').html('<i class="fas fa-image text-muted"></i>');
        
        // Reset CKEditor if it exists
        if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances.margin_text2) {
            CKEDITOR.instances.margin_text2.setData('');
        }
        if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances.margin_text4) {
            CKEDITOR.instances.margin_text4.setData('');
        }
    }

    // Function to reset all injuries active status
    function resetInjuriesActiveStatus() {
        Swal.fire({
            title: 'Are you sure?',
            text: 'Are you sure you want to uncheck all Active status for injuries?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, reset all!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                // Uncheck all injury active checkboxes
                $('.injury-active-checkbox').prop('checked', false);
                
                // Update all injuries to inactive status
                $('.injury-active-checkbox').each(function() {
                    var injuryId = $(this).data('id');
                    var isChecked = $(this).is(':checked');
                    
                    $.ajax({
                        url: '{{ route("injuries.update", ":id") }}'.replace(':id', injuryId),
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            _method: 'PUT',
                            Active: isChecked ? 'yes' : 'no'
                        },
                        success: function(response) {
                            console.log('Injury active status updated');
                        },
                        error: function(xhr, status, error) {
                            console.error('Error updating injury active status:', error);
                        }
                    });
                });
                
                // Show success message
                Swal.fire({
                    title: 'Success!',
                    text: 'All injuries have been set to inactive status',
                    icon: 'success',
                    timer: 2000,
                    showConfirmButton: false
                });
            }
        });
    }

    // Function to load injuries list
    function loadInjuries() {
        $.ajax({
            url: '{{ route("injuries.index") }}',
            method: 'GET',
            success: function(response) {
                $('#injuriesList').html(response);
                
                // Add event handler for injury active checkboxes
                $('.injury-active-checkbox').on('change', function() {
                    var injuryId = $(this).data('id');
                    var isChecked = $(this).is(':checked');
                    
                    $.ajax({
                        url: '{{ route("injuries.update", ":id") }}'.replace(':id', injuryId),
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            _method: 'PUT',
                            Active: isChecked ? 'yes' : 'no'
                        },
                        success: function(response) {
                            toastr.success('Injury active status updated');
                        },
                        error: function(xhr, status, error) {
                            toastr.error('Error updating injury active status');
                            // Revert checkbox state on error
                            $(this).prop('checked', !isChecked);
                        }
                    });
                });
            },
            error: function() {
                $('#injuriesList').html('<div class="alert alert-danger">Failed to load injuries.</div>');
            }
        });
    }

    // Function to delete injury
    function deleteInjury(injuryId) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("injuries.destroy", ":id") }}'.replace(':id', injuryId),
                    method: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                title: 'Deleted!',
                                text: 'Injury has been deleted.',
                                icon: 'success',
                                timer: 2000,
                                showConfirmButton: false
                            });
                            loadInjuries();
                        } else {
                            Swal.fire({
                                title: 'Error!',
                                text: response.message || 'Failed to delete injury.',
                                icon: 'error'
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            title: 'Error!',
                            text: 'An error occurred while deleting the injury.',
                            icon: 'error'
                        });
                    }
                });
            }
        });
    }

    // Function to load margins list
    function loadMargins() {
        $.ajax({
            url: '{{ route("margins.index") }}',
            method: 'GET',
            success: function(response) {
                $('#marginsList').html(response);
            },
            error: function() {
                $('#marginsList').html('<div class="alert alert-danger">Failed to load margins.</div>');
            }
        });
    }

    // Function to delete margin
    function deleteMargin(marginId) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("margins.destroy", ":id") }}'.replace(':id', marginId),
                    method: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                title: 'Deleted!',
                                text: 'Margin has been deleted.',
                                icon: 'success',
                                timer: 2000,
                                showConfirmButton: false
                            });
                            loadMargins();
                        } else {
                            Swal.fire({
                                title: 'Error!',
                                text: response.message || 'Failed to delete margin.',
                                icon: 'error'
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            title: 'Error!',
                            text: 'An error occurred while deleting the margin.',
                            icon: 'error'
                        });
                    }
                });
            }
        });
    }

    // Function to edit margin
    function editMargin(marginId) {
        $.ajax({
            url: '{{ route("margins.show", ":id") }}'.replace(':id', marginId),
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    $('#margin_team').val(response.margin.team_id);
                    $('#margin_opposite_team').val(response.margin.opposite_team_id);
                    $('#margin_rot1').val(response.margin.rot1 || '');
                    $('#margin_rot2').val(response.margin.rot2 || '');
                    $('#margin_text1').val(response.margin.text1);
                    $('#margin_text3').val(response.margin.text3 || '');
                    $('#margin_logo_displayed').val(response.margin.logo || '');
                    $('#margin_duplicate').prop('checked', response.margin.duplicate == 1);
                    $('#margin_rating').val(response.margin.rating);
                    $('#margin_result').val(response.margin.result);
                    // Active flag
                    $('#margin_active').prop('checked', (response.margin.active == 1 || response.margin.Active == 1));
                    
                    // Set CKEditor content if it exists
                    if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances.margin_text2) {
                        CKEDITOR.instances.margin_text2.setData(response.margin.text2 || '');
                    } else {
                        $('#margin_text2').val(response.margin.text2);
                    }
                    
                    // Set CKEditor content for text4 if it exists
                    if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances.margin_text4) {
                        CKEDITOR.instances.margin_text4.setData(response.margin.text4 || '');
                    } else {
                        $('#margin_text4').val(response.margin.text4);
                    }
                    
                    // Add hidden field for margin ID
                    if ($('#margin_id').length === 0) {
                        $('#addMarginForm').append('<input type="hidden" id="margin_id" name="margin_id">');
                    }
                    $('#margin_id').val(marginId);
                    
                    // Change form title and button
                    $('#addMarginForm').find('.card-header h6').text('Edit Margin');
                    $('#addMarginForm').find('button[type="submit"]').html('<i class="fas fa-save me-2"></i>Update Margin');
                    
                    // Trigger team logo display for the selected team
                    $('#margin_team').trigger('change');
                    $('#margin_opposite_team').trigger('change');
                    $('#margin_logo_displayed').trigger('change');
                    
                    // Handle duplicate checkbox display
                    if (response.margin.duplicate == 1) {
                        $('#opposite_team_section').show();
                        $('#opposite_team_text_section').show();
                        $('#opposite_team_synopsis_section').show();
                        $('#margin_opposite_team').prop('required', true);
                    } else {
                        $('#opposite_team_section').hide();
                        $('#opposite_team_text_section').hide();
                        $('#opposite_team_synopsis_section').hide();
                        $('#margin_opposite_team').prop('required', false);
                    }
                    
                    // Debug: Log the duplicate value
                    console.log('Duplicate value:', response.margin.duplicate);
                    console.log('Checkbox checked:', $('#margin_duplicate').is(':checked'));
                }
            },
            error: function() {
                Swal.fire({
                    title: 'Error!',
                    text: 'Failed to load margin data.',
                    icon: 'error'
                });
            }
        });
    }

    // Handle duplicate checkbox change
    $('#margin_duplicate').on('change', function() {
        if ($(this).is(':checked')) {
            $('#opposite_team_section').show();
            $('#opposite_team_text_section').show();
            $('#opposite_team_synopsis_section').show();
            $('#margin_opposite_team').prop('required', true);
        } else {
            $('#opposite_team_section').hide();
            $('#opposite_team_text_section').hide();
            $('#opposite_team_synopsis_section').hide();
            $('#margin_opposite_team').prop('required', false);
            $('#margin_opposite_team').val('');
            $('#margin_rot2').val('');
            $('#margin_text3').val('');
            $('#margin_text4').val('');
            $('#margin_opposite_team_logo_display').html('<i class="fas fa-image text-muted"></i>');
            
            // Clear CKEditor content if it exists
            if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances.margin_text4) {
                CKEDITOR.instances.margin_text4.setData('');
            }
        }
    });

    // Function to toggle margin details
    function toggleDetails(marginId) {
        const detailsRow = document.getElementById('details-' + marginId);
        const icon = document.getElementById('icon-' + marginId);
        
        if (detailsRow.style.display === 'none') {
            detailsRow.style.display = 'table-row';
            icon.className = 'fas fa-minus';
        } else {
            detailsRow.style.display = 'none';
            icon.className = 'fas fa-plus';
        }
    }

    // Function to reset margin form
    function resetMarginForm() {
        // Reset form fields
        $('#addMarginForm')[0].reset();
        
        // Clear hidden margin ID if it exists
        $('#margin_id').remove();
        
        // Reset form title and button
        $('#addMarginForm').find('.card-header h6').text('Add New Margin');
        $('#addMarginForm').find('button[type="submit"]').html('<i class="fas fa-plus me-2"></i>Add Margin');
        
        // Reset checkbox state and hide conditional sections
        $('#margin_duplicate').prop('checked', false);
        $('#margin_active').prop('checked', false);
        $('#opposite_team_section').hide();
        $('#opposite_team_text_section').hide();
        $('#opposite_team_synopsis_section').hide();
        $('#margin_opposite_team').prop('required', false);
        
        // Clear team logo displays
        $('#margin_team_logo_display').html('<i class="fas fa-image text-muted"></i>');
        $('#margin_opposite_team_logo_display').html('<i class="fas fa-image text-muted"></i>');
        $('#margin_logo_displayed_logo_display').html('<i class="fas fa-image text-muted"></i>');
        
        // Clear CKEditor content if it exists
        if (typeof CKEDITOR !== 'undefined') {
            if (CKEDITOR.instances.margin_text2) {
                CKEDITOR.instances.margin_text2.setData('');
            }
            if (CKEDITOR.instances.margin_text4) {
                CKEDITOR.instances.margin_text4.setData('');
            }
        }
        
    }

    // Function to edit injury
    function editInjury(injuryId) {
        // Get injury data and populate form
        $.ajax({
            url: '{{ route("injuries.show", ":id") }}'.replace(':id', injuryId),
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    $('#injury_active').val(response.injury.Active);
                    $('#injury_team').val(response.injury.team_id);
                    $('#injury_first_name').val(response.injury.first_name);
                    $('#injury_last_name').val(response.injury.last_name);
                    $('#injury_position').val(response.injury.position);
                    $('#injury_status').val(response.injury.status);
                    
                    // Add hidden field for injury ID
                    if ($('#injury_id').length === 0) {
                        $('#addInjuryForm').append('<input type="hidden" id="injury_id" name="injury_id">');
                    }
                    $('#injury_id').val(injuryId);
                    
                    // Change form title and button
                    $('#addInjuryForm').find('.card-header h6').text('Edit Injury');
                    $('#addInjuryForm').find('button[type="submit"]').html('<i class="fas fa-save me-2"></i>Update Injury');
                    
                    // Trigger team logo display for the selected team
                    $('#injury_team').trigger('change');
                }
            },
            error: function() {
                Swal.fire({
                    title: 'Error!',
                    text: 'Failed to load injury data.',
                    icon: 'error'
                });
            }
        });
    }

    // Boxes Modal Handler
    $(document).on('click', '.btn-boxes', function() {
        const teamId = $(this).data('id');
        const teamName = $(this).data('team-name');
        
        // Set team info in modal
        $('#boxesModalLabel').text('Edit ATS Results');
        $('#boxes_team_name_badge').text(teamName || 'Team');
        $('#boxes_team_id').val(teamId);
        
        // Clear all input fields first
        $('#rushing_home_rush, #rushing_home_oypr, #rushing_home_pass, #rushing_year_record, #rushing_away_rush, #rushing_away_dypr, #rushing_away_pass').val('');
        $('#sec_home, #sec_h_fav, #sec_h_dog, #sec_h_vrvg, #sec_away, #sec_a_fav, #sec_a_dog, #sec_awrvg, #sec_hm_off_away, #sec_2nd_bb_home, #sec_aw_off_home, #sec_2nd_bb_away').val('');
        $('#playoff_home, #playoff_h_fav, #playoff_h_dog, #playoff_h_vrvg, #playoff_away, #playoff_a_fav, #playoff_a_dog, #playoff_awrvg, #playoff_off_win, #playoff_off_loss, #playoff_vs_conf, #playoff_non_conf').val('');
        $('#all_home, #all_h_fav, #all_h_dog, #all_h_vrvg, #all_away, #all_a_fav, #all_a_dog, #all_awrvg, #all_off_win, #all_off_loss, #all_foe_off_win, #all_foe_off_loss').val('');
        $('#q4_title, #q4_home, #q4_away, #q4_favs, #q4_dogs').val('');
        $('#q4_title_display').text('Q4 • ATS RESULTS Games 10-12 • 2022');
        
        // Set default Q4 title
        $('#q4_title').val('Q4 • ATS RESULTS Games 10-12 • 2022');
        
        // Show modal first
        const modalElement = document.getElementById('boxesModal');
        const modal = new bootstrap.Modal(modalElement);
        modal.show();
        
        // Show loading overlay
        $('#boxesModalLoading').css('display', 'block');
        
        // Load existing data
        $.ajax({
            url: '{{ route("cfb4.getBoxes", ":id") }}'.replace(':id', teamId),
            method: 'GET',
            success: function(response) {
                // Hide loading overlay
                $('#boxesModalLoading').css('display', 'none');
                
                if (response.success && response.data) {
                    const data = response.data;
                    
                    // SEC FOES section
                    if (data.sec_foes) {
                        if (data.sec_foes.home != null && data.sec_foes.home !== '') $('#sec_home').val(data.sec_foes.home);
                        if (data.sec_foes.h_fav != null && data.sec_foes.h_fav !== '') $('#sec_h_fav').val(data.sec_foes.h_fav);
                        if (data.sec_foes.h_dog != null && data.sec_foes.h_dog !== '') $('#sec_h_dog').val(data.sec_foes.h_dog);
                        if (data.sec_foes.h_vrvg != null && data.sec_foes.h_vrvg !== '') $('#sec_h_vrvg').val(data.sec_foes.h_vrvg);
                        if (data.sec_foes.away != null && data.sec_foes.away !== '') $('#sec_away').val(data.sec_foes.away);
                        if (data.sec_foes.a_fav != null && data.sec_foes.a_fav !== '') $('#sec_a_fav').val(data.sec_foes.a_fav);
                        if (data.sec_foes.a_dog != null && data.sec_foes.a_dog !== '') $('#sec_a_dog').val(data.sec_foes.a_dog);
                        if (data.sec_foes.awrvg != null && data.sec_foes.awrvg !== '') $('#sec_awrvg').val(data.sec_foes.awrvg);
                        if (data.sec_foes.hm_off_away != null && data.sec_foes.hm_off_away !== '') $('#sec_hm_off_away').val(data.sec_foes.hm_off_away);
                        if (data.sec_foes.second_bb_home != null && data.sec_foes.second_bb_home !== '') $('#sec_2nd_bb_home').val(data.sec_foes.second_bb_home);
                        if (data.sec_foes.aw_off_home != null && data.sec_foes.aw_off_home !== '') $('#sec_aw_off_home').val(data.sec_foes.aw_off_home);
                        if (data.sec_foes.second_bb_away != null && data.sec_foes.second_bb_away !== '') $('#sec_2nd_bb_away').val(data.sec_foes.second_bb_away);
                    }
                    
                    // CFB PLAYOFF section
                    if (data.cfb_playoff) {
                        if (data.cfb_playoff.home != null && data.cfb_playoff.home !== '') $('#playoff_home').val(data.cfb_playoff.home);
                        if (data.cfb_playoff.h_fav != null && data.cfb_playoff.h_fav !== '') $('#playoff_h_fav').val(data.cfb_playoff.h_fav);
                        if (data.cfb_playoff.h_dog != null && data.cfb_playoff.h_dog !== '') $('#playoff_h_dog').val(data.cfb_playoff.h_dog);
                        if (data.cfb_playoff.h_vrvg != null && data.cfb_playoff.h_vrvg !== '') $('#playoff_h_vrvg').val(data.cfb_playoff.h_vrvg);
                        if (data.cfb_playoff.away != null && data.cfb_playoff.away !== '') $('#playoff_away').val(data.cfb_playoff.away);
                        if (data.cfb_playoff.a_fav != null && data.cfb_playoff.a_fav !== '') $('#playoff_a_fav').val(data.cfb_playoff.a_fav);
                        if (data.cfb_playoff.a_dog != null && data.cfb_playoff.a_dog !== '') $('#playoff_a_dog').val(data.cfb_playoff.a_dog);
                        if (data.cfb_playoff.awrvg != null && data.cfb_playoff.awrvg !== '') $('#playoff_awrvg').val(data.cfb_playoff.awrvg);
                        if (data.cfb_playoff.off_win != null && data.cfb_playoff.off_win !== '') $('#playoff_off_win').val(data.cfb_playoff.off_win);
                        if (data.cfb_playoff.off_loss != null && data.cfb_playoff.off_loss !== '') $('#playoff_off_loss').val(data.cfb_playoff.off_loss);
                        if (data.cfb_playoff.vs_conf != null && data.cfb_playoff.vs_conf !== '') $('#playoff_vs_conf').val(data.cfb_playoff.vs_conf);
                        if (data.cfb_playoff.non_conf != null && data.cfb_playoff.non_conf !== '') $('#playoff_non_conf').val(data.cfb_playoff.non_conf);
                    }
                    
                    // ALL FOES section
                    if (data.all_foes) {
                        if (data.all_foes.home != null && data.all_foes.home !== '') $('#all_home').val(data.all_foes.home);
                        if (data.all_foes.h_fav != null && data.all_foes.h_fav !== '') $('#all_h_fav').val(data.all_foes.h_fav);
                        if (data.all_foes.h_dog != null && data.all_foes.h_dog !== '') $('#all_h_dog').val(data.all_foes.h_dog);
                        if (data.all_foes.h_vrvg != null && data.all_foes.h_vrvg !== '') $('#all_h_vrvg').val(data.all_foes.h_vrvg);
                        if (data.all_foes.away != null && data.all_foes.away !== '') $('#all_away').val(data.all_foes.away);
                        if (data.all_foes.a_fav != null && data.all_foes.a_fav !== '') $('#all_a_fav').val(data.all_foes.a_fav);
                        if (data.all_foes.a_dog != null && data.all_foes.a_dog !== '') $('#all_a_dog').val(data.all_foes.a_dog);
                        if (data.all_foes.awrvg != null && data.all_foes.awrvg !== '') $('#all_awrvg').val(data.all_foes.awrvg);
                        if (data.all_foes.off_win != null && data.all_foes.off_win !== '') $('#all_off_win').val(data.all_foes.off_win);
                        if (data.all_foes.off_loss != null && data.all_foes.off_loss !== '') $('#all_off_loss').val(data.all_foes.off_loss);
                        if (data.all_foes.foe_off_win != null && data.all_foes.foe_off_win !== '') $('#all_foe_off_win').val(data.all_foes.foe_off_win);
                        if (data.all_foes.foe_off_loss != null && data.all_foes.foe_off_loss !== '') $('#all_foe_off_loss').val(data.all_foes.foe_off_loss);
                    }
                    
                    // Q4 section
                    if (data.q4) {
                        if (data.q4.title != null && data.q4.title !== '') {
                            $('#q4_title').val(data.q4.title);
                            $('#q4_title_display').text(data.q4.title);
                        }
                        if (data.q4.home != null && data.q4.home !== '') $('#q4_home').val(data.q4.home);
                        if (data.q4.away != null && data.q4.away !== '') $('#q4_away').val(data.q4.away);
                        if (data.q4.favs != null && data.q4.favs !== '') $('#q4_favs').val(data.q4.favs);
                        if (data.q4.dogs != null && data.q4.dogs !== '') $('#q4_dogs').val(data.q4.dogs);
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
        
        // Update Q4 title display when input changes (set up once)
        $('#q4_title').off('input').on('input', function() {
            $('#q4_title_display').text($(this).val() || 'Q4 • ATS RESULTS Games 10-12 • 2022');
        });
    });
    
    // Save boxes data
    $(document).on('click', '#saveBoxesBtn', function() {
        const teamId = $('#boxes_team_id').val();
        
        if (!teamId) {
            Swal.fire({
                title: 'Error!',
                text: 'Team ID is missing. Please try again.',
                icon: 'error'
            });
            return;
        }
        
        const formData = {
            sec_foes: {
                home: $('#sec_home').val(),
                h_fav: $('#sec_h_fav').val(),
                h_dog: $('#sec_h_dog').val(),
                h_vrvg: $('#sec_h_vrvg').val(),
                away: $('#sec_away').val(),
                a_fav: $('#sec_a_fav').val(),
                a_dog: $('#sec_a_dog').val(),
                awrvg: $('#sec_awrvg').val(),
                hm_off_away: $('#sec_hm_off_away').val(),
                second_bb_home: $('#sec_2nd_bb_home').val(),
                aw_off_home: $('#sec_aw_off_home').val(),
                second_bb_away: $('#sec_2nd_bb_away').val()
            },
            cfb_playoff: {
                home: $('#playoff_home').val(),
                h_fav: $('#playoff_h_fav').val(),
                h_dog: $('#playoff_h_dog').val(),
                h_vrvg: $('#playoff_h_vrvg').val(),
                away: $('#playoff_away').val(),
                a_fav: $('#playoff_a_fav').val(),
                a_dog: $('#playoff_a_dog').val(),
                awrvg: $('#playoff_awrvg').val(),
                off_win: $('#playoff_off_win').val(),
                off_loss: $('#playoff_off_loss').val(),
                vs_conf: $('#playoff_vs_conf').val(),
                non_conf: $('#playoff_non_conf').val()
            },
            all_foes: {
                home: $('#all_home').val(),
                h_fav: $('#all_h_fav').val(),
                h_dog: $('#all_h_dog').val(),
                h_vrvg: $('#all_h_vrvg').val(),
                away: $('#all_away').val(),
                a_fav: $('#all_a_fav').val(),
                a_dog: $('#all_a_dog').val(),
                awrvg: $('#all_awrvg').val(),
                off_win: $('#all_off_win').val(),
                off_loss: $('#all_off_loss').val(),
                foe_off_win: $('#all_foe_off_win').val(),
                foe_off_loss: $('#all_foe_off_loss').val()
            },
            q4: {
                title: $('#q4_title').val(),
                home: $('#q4_home').val(),
                away: $('#q4_away').val(),
                favs: $('#q4_favs').val(),
                dogs: $('#q4_dogs').val()
            },
            rushing_stats: {
                home_rush: $('#rushing_home_rush').val(),
                home_oypr: $('#rushing_home_oypr').val(),
                home_pass: $('#rushing_home_pass').val(),
                year_record: $('#rushing_year_record').val(),
                away_rush: $('#rushing_away_rush').val(),
                away_dypr: $('#rushing_away_dypr').val(),
                away_pass: $('#rushing_away_pass').val()
            }
        };
        
        // Show loading
        const saveBtn = $(this);
        const originalText = saveBtn.html();
        saveBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');
        
        $.ajax({
            url: '{{ route("cfb4.saveBoxes", ":id") }}'.replace(':id', teamId),
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                boxes_data: formData
            },
            success: function(response) {
                saveBtn.prop('disabled', false).html(originalText);
                
                if (response.success) {
                    Swal.fire({
                        title: 'Success!',
                        text: 'ATS Results saved successfully!',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    });
                    
                    // Modal stays open - user can continue editing or close manually
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: response.message || 'Failed to save data.',
                        icon: 'error'
                    });
                }
            },
            error: function(xhr) {
                saveBtn.prop('disabled', false).html(originalText);
                
                let errorMessage = 'Failed to save ATS Results.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                } else if (xhr.responseText) {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        errorMessage = response.message || errorMessage;
                    } catch(e) {
                        errorMessage = xhr.responseText.substring(0, 200);
                    }
                }
                
                Swal.fire({
                    title: 'Error!',
                    text: errorMessage,
                    icon: 'error'
                });
                
                console.error('Save error:', xhr);
            }
        });
    });

    </script>

<!-- Boxes Modal -->
<div class="modal fade" id="boxesModal" tabindex="-1" aria-labelledby="boxesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-gradient-primary text-white border-0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="d-flex align-items-center">
                    <i class="fas fa-chart-line me-2 fs-5"></i>
                    <h5 class="modal-title mb-0 fw-bold" id="boxesModalLabel">Edit ATS Results</h5>
                    <span class="badge bg-light text-dark ms-3" id="boxes_team_name_badge"></span>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body bg-light" style="max-height: 75vh; overflow-y: auto; position: relative;">
                <input type="hidden" id="boxes_team_id" value="">
                
                <!-- Loading Overlay with Skeleton Cards -->
                <div id="boxesModalLoading" class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(255, 255, 255, 0.95); z-index: 1050; display: none !important; padding: 1.5rem; overflow-y: auto;">
                    <!-- Skeleton for SEC FOES Section -->
                    <div class="card mb-3" style="border: none; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                        <div style="height: 50px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 12px 12px 0 0; opacity: 0.7;"></div>
                        <div style="padding: 1.5rem;">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="skeleton-card mb-3" style="height: 20px; width: 40%; border-radius: 4px;"></div>
                                    <div class="skeleton-card mb-3" style="height: 38px; border-radius: 6px;"></div>
                                    <div class="skeleton-card mb-3" style="height: 38px; border-radius: 6px;"></div>
                                    <div class="skeleton-card mb-3" style="height: 38px; border-radius: 6px;"></div>
                                    <div class="skeleton-card mb-3" style="height: 38px; border-radius: 6px;"></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="skeleton-card mb-3" style="height: 20px; width: 40%; border-radius: 4px;"></div>
                                    <div class="skeleton-card mb-3" style="height: 38px; border-radius: 6px;"></div>
                                    <div class="skeleton-card mb-3" style="height: 38px; border-radius: 6px;"></div>
                                    <div class="skeleton-card mb-3" style="height: 38px; border-radius: 6px;"></div>
                                    <div class="skeleton-card mb-3" style="height: 38px; border-radius: 6px;"></div>
                                </div>
                            </div>
                            <div style="height: 1px; background: #dee2e6; margin: 1.5rem 0;"></div>
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <div class="skeleton-card mb-2" style="height: 16px; width: 60%; border-radius: 4px;"></div>
                                    <div class="skeleton-card" style="height: 38px; border-radius: 6px;"></div>
                                </div>
                                <div class="col-md-3">
                                    <div class="skeleton-card mb-2" style="height: 16px; width: 60%; border-radius: 4px;"></div>
                                    <div class="skeleton-card" style="height: 38px; border-radius: 6px;"></div>
                                </div>
                                <div class="col-md-3">
                                    <div class="skeleton-card mb-2" style="height: 16px; width: 60%; border-radius: 4px;"></div>
                                    <div class="skeleton-card" style="height: 38px; border-radius: 6px;"></div>
                                </div>
                                <div class="col-md-3">
                                    <div class="skeleton-card mb-2" style="height: 16px; width: 60%; border-radius: 4px;"></div>
                                    <div class="skeleton-card" style="height: 38px; border-radius: 6px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Skeleton for CFB PLAYOFF Section -->
                    <div class="card mb-3" style="border: none; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                        <div style="height: 50px; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 12px 12px 0 0; opacity: 0.7;"></div>
                        <div style="padding: 1.5rem;">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="skeleton-card mb-3" style="height: 20px; width: 40%; border-radius: 4px;"></div>
                                    <div class="skeleton-card mb-3" style="height: 38px; border-radius: 6px;"></div>
                                    <div class="skeleton-card mb-3" style="height: 38px; border-radius: 6px;"></div>
                                    <div class="skeleton-card mb-3" style="height: 38px; border-radius: 6px;"></div>
                                    <div class="skeleton-card mb-3" style="height: 38px; border-radius: 6px;"></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="skeleton-card mb-3" style="height: 20px; width: 40%; border-radius: 4px;"></div>
                                    <div class="skeleton-card mb-3" style="height: 38px; border-radius: 6px;"></div>
                                    <div class="skeleton-card mb-3" style="height: 38px; border-radius: 6px;"></div>
                                    <div class="skeleton-card mb-3" style="height: 38px; border-radius: 6px;"></div>
                                    <div class="skeleton-card mb-3" style="height: 38px; border-radius: 6px;"></div>
                                </div>
                            </div>
                            <div style="height: 1px; background: #dee2e6; margin: 1.5rem 0;"></div>
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <div class="skeleton-card mb-2" style="height: 16px; width: 60%; border-radius: 4px;"></div>
                                    <div class="skeleton-card" style="height: 38px; border-radius: 6px;"></div>
                                </div>
                                <div class="col-md-3">
                                    <div class="skeleton-card mb-2" style="height: 16px; width: 60%; border-radius: 4px;"></div>
                                    <div class="skeleton-card" style="height: 38px; border-radius: 6px;"></div>
                                </div>
                                <div class="col-md-3">
                                    <div class="skeleton-card mb-2" style="height: 16px; width: 60%; border-radius: 4px;"></div>
                                    <div class="skeleton-card" style="height: 38px; border-radius: 6px;"></div>
                                </div>
                                <div class="col-md-3">
                                    <div class="skeleton-card mb-2" style="height: 16px; width: 60%; border-radius: 4px;"></div>
                                    <div class="skeleton-card" style="height: 38px; border-radius: 6px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Skeleton for ALL FOES Section -->
                    <div class="card mb-3" style="border: none; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                        <div style="height: 50px; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border-radius: 12px 12px 0 0; opacity: 0.7;"></div>
                        <div style="padding: 1.5rem;">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="skeleton-card mb-3" style="height: 20px; width: 40%; border-radius: 4px;"></div>
                                    <div class="skeleton-card mb-3" style="height: 38px; border-radius: 6px;"></div>
                                    <div class="skeleton-card mb-3" style="height: 38px; border-radius: 6px;"></div>
                                    <div class="skeleton-card mb-3" style="height: 38px; border-radius: 6px;"></div>
                                    <div class="skeleton-card mb-3" style="height: 38px; border-radius: 6px;"></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="skeleton-card mb-3" style="height: 20px; width: 40%; border-radius: 4px;"></div>
                                    <div class="skeleton-card mb-3" style="height: 38px; border-radius: 6px;"></div>
                                    <div class="skeleton-card mb-3" style="height: 38px; border-radius: 6px;"></div>
                                    <div class="skeleton-card mb-3" style="height: 38px; border-radius: 6px;"></div>
                                    <div class="skeleton-card mb-3" style="height: 38px; border-radius: 6px;"></div>
                                </div>
                            </div>
                            <div style="height: 1px; background: #dee2e6; margin: 1.5rem 0;"></div>
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <div class="skeleton-card mb-2" style="height: 16px; width: 60%; border-radius: 4px;"></div>
                                    <div class="skeleton-card" style="height: 38px; border-radius: 6px;"></div>
                                </div>
                                <div class="col-md-3">
                                    <div class="skeleton-card mb-2" style="height: 16px; width: 60%; border-radius: 4px;"></div>
                                    <div class="skeleton-card" style="height: 38px; border-radius: 6px;"></div>
                                </div>
                                <div class="col-md-3">
                                    <div class="skeleton-card mb-2" style="height: 16px; width: 60%; border-radius: 4px;"></div>
                                    <div class="skeleton-card" style="height: 38px; border-radius: 6px;"></div>
                                </div>
                                <div class="col-md-3">
                                    <div class="skeleton-card mb-2" style="height: 16px; width: 60%; border-radius: 4px;"></div>
                                    <div class="skeleton-card" style="height: 38px; border-radius: 6px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Skeleton for Q4 Section -->
                    <div class="card mb-3" style="border: none; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                        <div style="height: 50px; background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); border-radius: 12px 12px 0 0; opacity: 0.7;"></div>
                        <div style="padding: 1.5rem;">
                            <div class="skeleton-card mb-3" style="height: 20px; width: 50%; border-radius: 4px;"></div>
                            <div class="skeleton-card mb-2" style="height: 38px; border-radius: 6px;"></div>
                            <div class="row g-3 mt-3">
                                <div class="col-md-3">
                                    <div class="skeleton-card mb-2" style="height: 16px; width: 50%; border-radius: 4px;"></div>
                                    <div class="skeleton-card" style="height: 38px; border-radius: 6px;"></div>
                                </div>
                                <div class="col-md-3">
                                    <div class="skeleton-card mb-2" style="height: 16px; width: 50%; border-radius: 4px;"></div>
                                    <div class="skeleton-card" style="height: 38px; border-radius: 6px;"></div>
                                </div>
                                <div class="col-md-3">
                                    <div class="skeleton-card mb-2" style="height: 16px; width: 50%; border-radius: 4px;"></div>
                                    <div class="skeleton-card" style="height: 38px; border-radius: 6px;"></div>
                                </div>
                                <div class="col-md-3">
                                    <div class="skeleton-card mb-2" style="height: 16px; width: 50%; border-radius: 4px;"></div>
                                    <div class="skeleton-card" style="height: 38px; border-radius: 6px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <style>
                    .ats-section-card {
                        border: none;
                        border-radius: 12px;
                        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
                        transition: transform 0.2s, box-shadow 0.2s;
                        margin-bottom: 1.5rem;
                        overflow: hidden;
                    }
                    .ats-section-card:hover {
                        transform: translateY(-2px);
                        box-shadow: 0 4px 12px rgba(0,0,0,0.12);
                    }
                    .ats-section-header {
                        padding: 1rem 1.25rem;
                        font-weight: 600;
                        font-size: 0.95rem;
                        letter-spacing: 0.5px;
                        border-bottom: 2px solid rgba(255,255,255,0.2);
                    }
                    .ats-section-body {
                        padding: 1.5rem;
                        background: white;
                    }
                    .ats-subsection-title {
                        font-size: 0.85rem;
                        font-weight: 600;
                        color: #495057;
                        text-transform: uppercase;
                        letter-spacing: 0.5px;
                        margin-bottom: 1rem;
                        padding-bottom: 0.5rem;
                        border-bottom: 2px solid #e9ecef;
                    }
                    .ats-form-group {
                        margin-bottom: 1rem;
                    }
                    .ats-form-label {
                        font-size: 0.8rem;
                        font-weight: 600;
                        color: #6c757d;
                        margin-bottom: 0.4rem;
                        text-transform: uppercase;
                        letter-spacing: 0.3px;
                    }
                    .ats-form-input {
                        border: 2px solid #e9ecef;
                        border-radius: 6px;
                        padding: 0.5rem 0.75rem;
                        font-size: 0.9rem;
                        transition: all 0.2s;
                        font-weight: 500;
                    }
                    .ats-form-input:focus {
                        border-color: #667eea;
                        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
                        outline: none;
                    }
                    .ats-divider {
                        height: 1px;
                        background: linear-gradient(to right, transparent, #dee2e6, transparent);
                        margin: 1.5rem 0;
                    }
                    .ats-stats-grid {
                        display: grid;
                        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
                        gap: 1rem;
                        margin-top: 1rem;
                    }
                    .skeleton-card {
                        background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
                        background-size: 200% 100%;
                        animation: loading 1.5s ease-in-out infinite;
                    }
                    @keyframes loading {
                        0% {
                            background-position: 200% 0;
                        }
                        100% {
                            background-position: -200% 0;
                        }
                    }
                </style>

                    <!-- RUSHING STATS Section -->
                <div class="card ats-section-card">
                    <div class="ats-section-header text-white" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                        <i class="fas fa-running me-2"></i>
                        RUSHING STATS
                    </div>
                    <div class="ats-section-body">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="ats-subsection-title">
                                    <i class="fas fa-home me-2 text-primary"></i>Home Team Stats
                                </div>
                                <div class="ats-form-group">
                                    <label class="ats-form-label">RUSH</label>
                                    <input type="text" class="form-control ats-form-input" id="rushing_home_rush" placeholder="123">
                                </div>
                                <div class="ats-form-group">
                                    <label class="ats-form-label">OYPR</label>
                                    <input type="text" class="form-control ats-form-input" id="rushing_home_oypr" placeholder="5.1">
                                </div>
                                <div class="ats-form-group">
                                    <label class="ats-form-label">PASS</label>
                                    <input type="text" class="form-control ats-form-input" id="rushing_home_pass" placeholder="281">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="ats-subsection-title">
                                    <i class="fas fa-plane me-2 text-info"></i>Away Team Stats
                                </div>
                                <div class="ats-form-group">
                                    <label class="ats-form-label">RUSH</label>
                                    <input type="text" class="form-control ats-form-input" id="rushing_away_rush" placeholder="123">
                                </div>
                                <div class="ats-form-group">
                                    <label class="ats-form-label">DYPR</label>
                                    <input type="text" class="form-control ats-form-input" id="rushing_away_dypr" placeholder="4.0">
                                </div>
                                <div class="ats-form-group">
                                    <label class="ats-form-label">PASS</label>
                                    <input type="text" class="form-control ats-form-input" id="rushing_away_pass" placeholder="297">
                                </div>
                            </div>
                        </div>
                        <div class="ats-divider"></div>
                        <div class="row g-4">
                            <div class="col-md-12">
                                <div class="ats-form-group">
                                    <label class="ats-form-label">Year, Record & Win Total</label>
                                    <input type="text" class="form-control ats-form-input" id="rushing_year_record" placeholder="2024 • 7-10 | 3rd • Win Total: 7.5">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                      <!-- Q4 Section -->
                      <div class="card ats-section-card">
                    <div class="ats-section-header text-white" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                        <i class="fas fa-calendar-alt me-2"></i>
                        <span id="q4_title_display">Q4 • ATS RESULTS Games 10-12 • 2022</span>
                    </div>
                    <div class="ats-section-body">
                        <div class="ats-form-group mb-3">
                            <label class="ats-form-label">Section Title</label>
                            <input type="text" class="form-control ats-form-input" id="q4_title" value="Q4 • ATS RESULTS Games 10-12 • 2022">
                            <small class="text-muted">This text will appear as the section header</small>
                        </div>
                        <div class="ats-stats-grid">
                            <div class="ats-form-group">
                                <label class="ats-form-label">HOME</label>
                                <input type="text" class="form-control ats-form-input" id="q4_home">
                            </div>
                            <div class="ats-form-group">
                                <label class="ats-form-label">AWAY</label>
                                <input type="text" class="form-control ats-form-input" id="q4_away">
                            </div>
                            <div class="ats-form-group">
                                <label class="ats-form-label">FAVS</label>
                                <input type="text" class="form-control ats-form-input" id="q4_favs">
                            </div>
                            <div class="ats-form-group">
                                <label class="ats-form-label">DOGS</label>
                                <input type="text" class="form-control ats-form-input" id="q4_dogs">
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- SEC FOES Section -->
                <div class="card ats-section-card">
                    <div class="ats-section-header text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <i class="fas fa-shield-alt me-2"></i>
                        ATS RESULTS VS SEC FOES SINCE 2022
                    </div>
                    <div class="ats-section-body">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="ats-subsection-title">
                                    <i class="fas fa-home me-2 text-primary"></i>Home Section
                                </div>
                                <div class="ats-form-group">
                                    <label class="ats-form-label">Home</label>
                                    <input type="text" class="form-control ats-form-input" id="sec_home">
                                </div>
                                <div class="ats-form-group">
                                    <label class="ats-form-label">H Fav</label>
                                    <input type="text" class="form-control ats-form-input" id="sec_h_fav">
                                </div>
                                <div class="ats-form-group">
                                    <label class="ats-form-label">H Dog</label>
                                    <input type="text" class="form-control ats-form-input" id="sec_h_dog">
                                </div>
                                <div class="ats-form-group">
                                    <label class="ats-form-label">H vRvg</label>
                                    <input type="text" class="form-control ats-form-input" id="sec_h_vrvg">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="ats-subsection-title">
                                    <i class="fas fa-plane me-2 text-info"></i>Away Section
                                </div>
                                <div class="ats-form-group">
                                    <label class="ats-form-label">Away</label>
                                    <input type="text" class="form-control ats-form-input" id="sec_away">
                                </div>
                                <div class="ats-form-group">
                                    <label class="ats-form-label">A Fav</label>
                                    <input type="text" class="form-control ats-form-input" id="sec_a_fav">
                                </div>
                                <div class="ats-form-group">
                                    <label class="ats-form-label">A Dog</label>
                                    <input type="text" class="form-control ats-form-input" id="sec_a_dog">
                                </div>
                                <div class="ats-form-group">
                                    <label class="ats-form-label">AwRvg</label>
                                    <input type="text" class="form-control ats-form-input" id="sec_awrvg">
                                </div>
                            </div>
                        </div>
                        <div class="ats-divider"></div>
                        <div class="ats-stats-grid">
                            <div class="ats-form-group">
                                <label class="ats-form-label">Hm off Away</label>
                                <input type="text" class="form-control ats-form-input" id="sec_hm_off_away">
                            </div>
                            <div class="ats-form-group">
                                <label class="ats-form-label">2nd BB Home</label>
                                <input type="text" class="form-control ats-form-input" id="sec_2nd_bb_home">
                            </div>
                            <div class="ats-form-group">
                                <label class="ats-form-label">Aw off Home</label>
                                <input type="text" class="form-control ats-form-input" id="sec_aw_off_home">
                            </div>
                            <div class="ats-form-group">
                                <label class="ats-form-label">2nd BB Away</label>
                                <input type="text" class="form-control ats-form-input" id="sec_2nd_bb_away">
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- CFB PLAYOFF Section -->
                <div class="card ats-section-card">
                    <div class="ats-section-header text-white" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                        <i class="fas fa-trophy me-2"></i>
                        vs CFB PLAYOFF TEAMS 2014
                    </div>
                    <div class="ats-section-body">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="ats-subsection-title">
                                    <i class="fas fa-home me-2 text-primary"></i>Home Section
                                </div>
                                <div class="ats-form-group">
                                    <label class="ats-form-label">Home</label>
                                    <input type="text" class="form-control ats-form-input" id="playoff_home">
                                </div>
                                <div class="ats-form-group">
                                    <label class="ats-form-label">H Fav</label>
                                    <input type="text" class="form-control ats-form-input" id="playoff_h_fav">
                                </div>
                                <div class="ats-form-group">
                                    <label class="ats-form-label">H Dog</label>
                                    <input type="text" class="form-control ats-form-input" id="playoff_h_dog">
                                </div>
                                <div class="ats-form-group">
                                    <label class="ats-form-label">H vRvg</label>
                                    <input type="text" class="form-control ats-form-input" id="playoff_h_vrvg">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="ats-subsection-title">
                                    <i class="fas fa-plane me-2 text-info"></i>Away Section
                                </div>
                                <div class="ats-form-group">
                                    <label class="ats-form-label">Away</label>
                                    <input type="text" class="form-control ats-form-input" id="playoff_away">
                                </div>
                                <div class="ats-form-group">
                                    <label class="ats-form-label">A Fav</label>
                                    <input type="text" class="form-control ats-form-input" id="playoff_a_fav">
                                </div>
                                <div class="ats-form-group">
                                    <label class="ats-form-label">A Dog</label>
                                    <input type="text" class="form-control ats-form-input" id="playoff_a_dog">
                                </div>
                                <div class="ats-form-group">
                                    <label class="ats-form-label">AwRvg</label>
                                    <input type="text" class="form-control ats-form-input" id="playoff_awrvg">
                                </div>
                            </div>
                        </div>
                        <div class="ats-divider"></div>
                        <div class="ats-stats-grid">
                            <div class="ats-form-group">
                                <label class="ats-form-label">Off Win</label>
                                <input type="text" class="form-control ats-form-input" id="playoff_off_win">
                            </div>
                            <div class="ats-form-group">
                                <label class="ats-form-label">Off Loss</label>
                                <input type="text" class="form-control ats-form-input" id="playoff_off_loss">
                            </div>
                            <div class="ats-form-group">
                                <label class="ats-form-label">vs Conf</label>
                                <input type="text" class="form-control ats-form-input" id="playoff_vs_conf">
                            </div>
                            <div class="ats-form-group">
                                <label class="ats-form-label">Non Conf</label>
                                <input type="text" class="form-control ats-form-input" id="playoff_non_conf">
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- ALL FOES Section -->
                <div class="card ats-section-card">
                    <div class="ats-section-header text-white" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                        <i class="fas fa-globe me-2"></i>
                        ATS RESULTS vs ALL FOES SINCE 2022
                    </div>
                    <div class="ats-section-body">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="ats-subsection-title">
                                    <i class="fas fa-home me-2 text-primary"></i>Home Section
                                </div>
                                <div class="ats-form-group">
                                    <label class="ats-form-label">Home</label>
                                    <input type="text" class="form-control ats-form-input" id="all_home">
                                </div>
                                <div class="ats-form-group">
                                    <label class="ats-form-label">H Fav</label>
                                    <input type="text" class="form-control ats-form-input" id="all_h_fav">
                                </div>
                                <div class="ats-form-group">
                                    <label class="ats-form-label">H Dog</label>
                                    <input type="text" class="form-control ats-form-input" id="all_h_dog">
                                </div>
                                <div class="ats-form-group">
                                    <label class="ats-form-label">H vRvg</label>
                                    <input type="text" class="form-control ats-form-input" id="all_h_vrvg">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="ats-subsection-title">
                                    <i class="fas fa-plane me-2 text-info"></i>Away Section
                                </div>
                                <div class="ats-form-group">
                                    <label class="ats-form-label">Away</label>
                                    <input type="text" class="form-control ats-form-input" id="all_away">
                                </div>
                                <div class="ats-form-group">
                                    <label class="ats-form-label">A Fav</label>
                                    <input type="text" class="form-control ats-form-input" id="all_a_fav">
                                </div>
                                <div class="ats-form-group">
                                    <label class="ats-form-label">A Dog</label>
                                    <input type="text" class="form-control ats-form-input" id="all_a_dog">
                                </div>
                                <div class="ats-form-group">
                                    <label class="ats-form-label">AwRvg</label>
                                    <input type="text" class="form-control ats-form-input" id="all_awrvg">
                                </div>
                            </div>
                        </div>
                        <div class="ats-divider"></div>
                        <div class="ats-stats-grid">
                            <div class="ats-form-group">
                                <label class="ats-form-label">Off Win</label>
                                <input type="text" class="form-control ats-form-input" id="all_off_win">
                            </div>
                            <div class="ats-form-group">
                                <label class="ats-form-label">Off Loss</label>
                                <input type="text" class="form-control ats-form-input" id="all_off_loss">
                            </div>
                            <div class="ats-form-group">
                                <label class="ats-form-label">Foe off Win</label>
                                <input type="text" class="form-control ats-form-input" id="all_foe_off_win">
                            </div>
                            <div class="ats-form-group">
                                <label class="ats-form-label">Foe off Loss</label>
                                <input type="text" class="form-control ats-form-input" id="all_foe_off_loss">
                            </div>
                        </div>
                    </div>
                </div>
                
          
            </div>
            <div class="modal-footer bg-white border-top border-2">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Cancel
                </button>
                <button type="button" class="btn btn-primary px-4" id="saveBoxesBtn" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                    <i class="fas fa-save me-2"></i>Save Changes
                </button>
            </div>
        </div>
    </div>
</div>

@endsection 