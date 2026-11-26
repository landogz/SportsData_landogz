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
    
    .btn-success {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
        box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
    }
    
    .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(40, 167, 69, 0.4);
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
    
    /* Change the background color of the row when hovered */
    .table tbody tr:hover {
        background-color: #f1f1f1; /* Light gray background */
        cursor: pointer; /* Change cursor to indicate clickable item */
    }
    /* Apply borders between table columns */
    .table th, .table td {
        border-right: 1px solid #ddd; /* Add border between columns */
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
    .cke_notifications_area {
        display: none !important;
    }
    /* Hide G Default column - target the header and cells */
    /* TODAY tab: G Default is 10th column */
    /* Target header row (tr with th elements, excluding division headers) */
    #pills-home table tbody tr:not(.division-header) th:nth-child(10),
    /* Target data rows (tr with td elements) */
    #pills-home table tbody tr:not(.division-header) td:nth-child(10),
    /* Also target any th that comes after "Dogs" header */
    #pills-home table tbody tr th:nth-child(10) {
        display: none !important;
    }
    /* YESTERDAY tab: G Default is 11th column (has Day column) */
    /* Target header row (tr with th elements, excluding division headers) */
    #pills-profile table tbody tr:not(.division-header) th:nth-child(11),
    /* Target data rows (tr with td elements) */
    #pills-profile table tbody tr:not(.division-header) td:nth-child(11),
    /* Also target any th that comes after "Dogs" header */
    #pills-profile table tbody tr th:nth-child(11) {
        display: none !important;
    }
    /* Also hide G Default cells that contain the select dropdown (for browser compatibility) */
    td:has(select.gtendy-select) {
        display: none !important;
    }
    
    /* Force hide inactive tab panes to prevent white space */
    #boxesModalTabsContent .tab-pane:not(.show) {
        display: none !important;
    }
    
    #boxesModalTabsContent .tab-pane.show {
        display: flex !important;
    }
    
    /* Make tab icons smaller */
    #boxesModalTabs .nav-link i {
        font-size: 0.875rem;
    }
    
    /* Ensure G Default selector and related elements are always visible in Tendency tab */
    #tendency-pane #tendency_gtendy,
    #tendency-pane .team-tendency-gtendy {
        display: block !important;
    }
    
    #tendency-pane .ats-section-body .ats-form-group {
        display: block !important;
    }
</style>

<div class="container-fluid">
    <!-- Professional Header -->
    <div class="page-header">
        <div class="p-2">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">NFL 4 Point Play Settings</li>
                </ol>
            </nav>
            <h1>NFL 4 Point Play</h1>
        </div>
    </div>

    <div class="">
        <!-- Main Card -->
        <div class="main-card">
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
                      <!-- TODAY'S TAB SETTINGS -->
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
                                  <button type="button" class="btn btn-dark me-2 btn-reverse-all-play-on" title="2nd half regression: what's good we Play against, what's bad we Play on. Press again to put it back.">
                                      <i class="fas fa-exchange-alt me-2"></i>Reverse All Play On
                                  </button>
                                  <button type="button" class="btn btn-success me-2" id="btnBoxesAll">
                                      <i class="fas fa-box me-2"></i>Boxes
                                  </button>
                                  <button type="button" class="btn btn-primary set_yesterday">
                                      <i class="bi-bookmark-plus-fill me-2"></i>Set this as Yesterday Data
                                  </button>
                                  <button type="button" class="btn btn-info me-2" data-bs-toggle="modal" data-bs-target="#injuriesModal">
                                      <i class="fas fa-user-injured me-2"></i>Injuries · Backpage · OT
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

                              <div class="table-responsive">
                                  <table class="table table-bordered text-center">
                                      <tbody id="tableBody">
                                          @php
                                              // Group teams by division
                                              $teamsByDivision = $teamsWithNfl4->groupBy('division');
                                          @endphp
                                          
                                          @foreach ($teamsByDivision as $division => $teams)
                                              <!-- Division Header -->
                                              <tr class="division-header">
                                                  <td colspan="13" style="background-color: #f1f1f1; font-weight: bold; text-align: center;">
                                                      {{ $division }}
                                                  </td>
                                              </tr>

                                              <tr>
                                                  <th width="20">Active</th>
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
                                                  <tr data-id="{{ $team->nfl4s_id }}">
                                                      <td>
                                                          <input type="checkbox" class="active-checkbox" data-id="{{ $team->nfl4s_id }}" {{ $team->Active == 'yes' ? 'checked' : '' }} style="transform: scale(1.5);">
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
                                                      <td>
                                                          <div class="foe-container" style="display: flex; align-items: center; gap: 10px;">
                                                              <select class="form-select foe-play-select" data-id="{{ $team->nfl4s_id }}" data-column="foe_play" style="flex: 1;">
                                                                  <option value="">Select Opponent</option>
                                                                  @foreach ($allTeamsWithNfl4 as $opponent)
                                                                      @php
                                                                          // Nickname comes from App\Support\TeamNicknames, which scopes the
                                                                          // lookup to this sport and carries the teams whose teams.id and
                                                                          // teams_name.team_id disagree. This used to be a DB query right
                                                                          // here - once per option, per select, per row.

                                                                          // Display-name overrides for dropdown label only
                                                                          $opponentDisplayName = $opponent->team_name;
                                                                          if ($opponentDisplayName === 'New Orleans') {
                                                                              $opponentDisplayName = "N Orleans";
                                                                          } elseif ($opponentDisplayName === 'San Francisco') {
                                                                              $opponentDisplayName = "San Fran";
                                                                          } elseif ($opponentDisplayName === 'Philadelphia') {
                                                                              $opponentDisplayName = "Phil'dphia";
                                                                          } elseif ($opponentDisplayName === 'Washington') {
                                                                              $opponentDisplayName = "Wash'ton";
                                                                          }
                                                                      @endphp
                                                                      <option value="{{ $opponent->team_id }}" data-logo="{{ asset($opponent->logo) }}" {{ (isset($team->foe_play) && $team->foe_play == $opponent->team_id) ? 'selected' : '' }}>
                                                                          {{ \App\Support\TeamNicknames::labelByTeamsId('NFL', $opponent->team_id, $opponentDisplayName) }}
                                                                      </option>
                                                                  @endforeach
                                                              </select>
                                                              <div class="foe-play-logo" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                                                  @if(isset($team->foe_play) && $team->foe_play)
                                                                      @php
                                                                          $foePlayTeam = DB::table('teams')
                                                                              ->where('id', $team->foe_play)
                                                                              ->first();
                                                                      @endphp
                                                                      @if($foePlayTeam)
                                                                          <img src="{{ asset($foePlayTeam->logo) }}" alt="Foe Play Logo" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                                                      @endif
                                                                  @endif
                                                              </div>
                                                          </div>
                                                      </td>
                                                      <td contenteditable="true" class="editable" data-column="home">{{ $team->home }}</td>
                                                      <td contenteditable="true" class="editable" data-column="favs">{{ $team->favs }}</td>
                                                      <td contenteditable="true" class="editable" data-column="away">{{ $team->away }}</td>
                                                      <td contenteditable="true" class="editable" data-column="dogs">{{ $team->dogs }}</td>
                                                      <td>
                                                          <select class="form-select gtendy-select" data-id="{{ $team->nfl4s_id }}" data-column="Gtendy">
                                                              <option value="">Select</option>
                                                              <option value="G1" {{ (isset($team->Gtendy) && $team->Gtendy == 'G1') ? 'selected' : '' }}>G1</option>
                                                              <option value="G2" {{ (isset($team->Gtendy) && $team->Gtendy == 'G2') ? 'selected' : '' }}>G2</option>
                                                              <option value="G3" {{ (isset($team->Gtendy) && $team->Gtendy == 'G3') ? 'selected' : '' }}>G3</option>
                                                          </select>
                                                      </td>
                                                      <td>
                                                          <div class="foe-container" style="display: flex; align-items: center; gap: 10px;">
                                                              <button type="button" class="btn btn-sm btn-outline-dark btn-reverse-play-on" data-id="{{ $team->nfl4s_id }}" title="Reverse this row's Play On">
                                                                  <i class="fas fa-exchange-alt"></i>
                                                              </button>
                                                              <select class="form-select foe-select" data-id="{{ $team->nfl4s_id }}" data-column="foe" style="flex: 1;">
                                                                  <option value="">Select Opponent</option>
                                                                  @foreach ($allTeamsWithNfl4 as $opponent)
                                                                      @php
                                                                          // Nickname comes from App\Support\TeamNicknames, which scopes the
                                                                          // lookup to this sport and carries the teams whose teams.id and
                                                                          // teams_name.team_id disagree. This used to be a DB query right
                                                                          // here - once per option, per select, per row.

                                                                          // Display-name overrides for dropdown label only
                                                                          $opponentDisplayName = $opponent->team_name;
                                                                          if ($opponentDisplayName === 'New Orleans') {
                                                                              $opponentDisplayName = "N Orleans";
                                                                          } elseif ($opponentDisplayName === 'San Francisco') {
                                                                              $opponentDisplayName = "San Fran";
                                                                          } elseif ($opponentDisplayName === 'Philadelphia') {
                                                                              $opponentDisplayName = "Phil'dphia";
                                                                          } elseif ($opponentDisplayName === 'Washington') {
                                                                              $opponentDisplayName = "Wash'ton";
                                                                          }
                                                                      @endphp
                                                                      <option value="{{ $opponent->team_id }}" data-logo="{{ asset($opponent->logo) }}" {{ $team->foe == $opponent->team_id ? 'selected' : '' }}>
                                                                          {{ \App\Support\TeamNicknames::labelByTeamsId('NFL', $opponent->team_id, $opponentDisplayName) }}
                                                                      </option>
                                                                  @endforeach
                                                              </select>
                                                              <div class="foe-logo" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                                                  @if($team->foe)
                                                                      @php
                                                                          $foeTeam = DB::table('teams')
                                                                              ->where('id', $team->foe)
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
                                                          <select class="form-select series-select" data-id="{{ $team->nfl4s_id }}" data-column="series">
                                                              <option value="">Select Series</option>
                                                              <option value="Series 5" {{ $team->series == 'Series 5' ? 'selected' : '' }}>Series 5</option>
                                                              <option value="Series 4" {{ $team->series == 'Series 4' ? 'selected' : '' }}>Series 4</option>
                                                          </select>
                                                      </td>
                                                      <td>
                                                          <select class="form-select status-select" data-id="{{ $team->nfl4s_id }}" data-column="status">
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
                                                          <a href="{{ route('nfl4.editTendencies', $team->nfl4s_id) }}" class="btn btn-info btn-sm" style="margin-bottom: 5px;">
                                                              <i class="fas fa-edit"></i> Tendency
                                                          </a>
                                                          <!-- Boxes Button -->
                                                          <button class="btn btn-success btn-sm btn-boxes" data-id="{{ $team->nfl4s_id }}" data-team-name="{{ $team->team_name }}" style="margin-bottom: 5px;">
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
                      <!-- YESTERDAY'S TAB SETTINGS -->
                      <div class="main-card">
                          <div class="section-header">
                              <h5 class="section-title">
                                  <i class="bi bi-calendar-day"></i>
                                  YESTERDAY'S TAB SETTINGS
                              </h5>
                          </div>
                          <div class="card-body p-3">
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
                                              // Group teams by division for yesterday
                                              $teamsByDivision_yesterday = $teamsWithNfl4_yesterday->groupBy('division');
                                          @endphp
                                          
                                          @foreach ($teamsByDivision_yesterday as $division => $teams)
                                              <!-- Division Header -->
                                              <tr class="division-header">
                                                  <td colspan="15" style="background-color: #f1f1f1; font-weight: bold; text-align: center;">
                                                      {{ $division }}
                                                  </td>
                                              </tr>
     
                                              <tr>
                                                  <th width="20">Active</th>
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
                                                  <tr data-id="{{ $team->nfl4s_id }}">
                                                      <td>
                                                          <input type="checkbox" disabled class="active-checkbox" data-id="{{ $team->nfl4s_id }}" {{ $team->Active == 'yes' ? 'checked' : '' }} style="transform: scale(1.5);">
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
                                                              <select class="form-select foe-play-select" data-id="{{ $team->nfl4s_id }}" data-column="foe_play" disabled style="flex: 1;">
                                                                  <option value="">Select Opponent</option>
                                                                  @foreach ($allTeamsWithNfl4 as $opponent)
                                                                      @php
                                                                          // Nickname comes from App\Support\TeamNicknames, which scopes the
                                                                          // lookup to this sport and carries the teams whose teams.id and
                                                                          // teams_name.team_id disagree. This used to be a DB query right
                                                                          // here - once per option, per select, per row.
                                                                      @endphp
                                                                      <option value="{{ $opponent->team_id }}" data-logo="{{ asset($opponent->logo) }}" {{ (isset($team->foe_play) && $team->foe_play == $opponent->team_id) ? 'selected' : '' }}>
                                                                          {{ \App\Support\TeamNicknames::labelByTeamsId('NFL', $opponent->team_id, $opponent->team_name) }}
                                                                      </option>
                                                                  @endforeach
                                                              </select>
                                                              <div class="foe-play-logo" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                                                  @if(isset($team->foe_play) && $team->foe_play)
                                                                      @php
                                                                          $foePlayTeam = DB::table('teams')
                                                                              ->where('id', $team->foe_play)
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
                                                          <select class="form-select gtendy-select" data-id="{{ $team->nfl4s_id }}" data-column="Gtendy" disabled>
                                                              <option value="">Select</option>
                                                              <option value="G1" {{ (isset($team->Gtendy) && $team->Gtendy == 'G1') ? 'selected' : '' }}>G1</option>
                                                              <option value="G2" {{ (isset($team->Gtendy) && $team->Gtendy == 'G2') ? 'selected' : '' }}>G2</option>
                                                              <option value="G3" {{ (isset($team->Gtendy) && $team->Gtendy == 'G3') ? 'selected' : '' }}>G3</option>
                                                          </select>
                                                      </td>
                                                      <td>
                                                          <div class="foe-container" style="display: flex; align-items: center; gap: 10px;">
                                                              <select class="form-select foe-select" data-id="{{ $team->nfl4s_id }}" data-column="foe" disabled style="flex: 1;">
                                                                  <option value="">Select Opponent</option>
                                                                  @foreach ($allTeamsWithNfl4 as $opponent)
                                                                      @php
                                                                          // Nickname comes from App\Support\TeamNicknames, which scopes the
                                                                          // lookup to this sport and carries the teams whose teams.id and
                                                                          // teams_name.team_id disagree. This used to be a DB query right
                                                                          // here - once per option, per select, per row.
                                                                      @endphp
                                                                      <option value="{{ $opponent->team_id }}" data-logo="{{ asset($opponent->logo) }}" {{ (isset($team->foe) && $team->foe == $opponent->team_id) ? 'selected' : '' }}>
                                                                          {{ \App\Support\TeamNicknames::labelByTeamsId('NFL', $opponent->team_id, $opponent->team_name) }}
                                                                      </option>
                                                                  @endforeach
                                                              </select>
                                                              <div class="foe-logo" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                                                  @if(isset($team->foe) && $team->foe)
                                                                      @php
                                                                          $foeTeam = DB::table('teams')
                                                                              ->where('id', $team->foe)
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
                                                          <select class="form-select series-select" data-id="{{ $team->nfl4s_id }}" data-column="series">
                                                              <option value="">Select Series</option>
                                                              <option value="Series 5" {{ $team->series == 'Series 5' ? 'selected' : '' }}>Series 5</option>
                                                              <option value="Series 4" {{ $team->series == 'Series 4' ? 'selected' : '' }}>Series 4</option>
                                                          </select>
                                                      </td>
                                                      <td>
                                                          <select class="form-select status-select" data-id="{{ $team->nfl4s_id }}" data-column="status">
                                                              <option value="">Select Here</option>
                                                              <option value="Win" {{ $team->status == 'Win' ? 'selected' : '' }}>Win</option>
                                                              <option value="Loss" {{ $team->status == 'Loss' ? 'selected' : '' }}>Loss</option>
                                                              <option value="Rain" {{ $team->status == 'Rain' ? 'selected' : '' }}>Rain</option>
                                                              <option value="Rain1" {{ $team->status == 'Rain1' ? 'selected' : '' }}>Rain1</option>
                                                              <option value="Push" {{ $team->status == 'Push' ? 'selected' : '' }}>Push</option>
                                                              <option value="Ghost" {{ $team->status == 'Ghost' ? 'selected' : '' }}>Ghost</option>
                                                          </select>
                                                      </td>
                                                      <td width="200"></td>
                                                  </tr>
                                              @endforeach
                                          @endforeach

                                          @foreach ($total as $total)
                                              <!-- Manually Input Total Row -->
                                              <tr data-id="-1">
                                                  <td colspan="2" style="font-weight: bold;">Total</td>
                                                  <td contenteditable="true" data-column="dup_line">{{ $total->dup_line ?? 0 }}</td>
                                                  <td contenteditable="true" data-column="line">{{ $total->line ?? 0 }}</td>
                                                  <td contenteditable="true" data-column="home">{{ $total->home ?? 0 }}</td>
                                                  <td contenteditable="true" data-column="favs">{{ $total->favs ?? 0 }}</td>
                                                  <td contenteditable="true" data-column="day">{{ $total->day ?? 0 }}</td>
                                                  <td contenteditable="true" data-column="away">{{ $total->away ?? 0 }}</td>
                                                  <td contenteditable="true" data-column="dogs">{{ $total->dogs ?? 0 }}</td>
                                                  <td></td> <!-- G Default -->
                                                  <td></td> <!-- Foe -->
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
<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width: 95%; width: 95%;">
  <div class="modal-content">
      <div class="modal-header">
      <h5 class="modal-title" id="injuriesModalLabel">Injuries · Backpage · OT Situations</h5>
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
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="backpage-tab" data-bs-toggle="tab" data-bs-target="#backpage" type="button" role="tab" aria-controls="backpage" aria-selected="false">
            <i class="fas fa-file-alt me-2"></i>Backpage Data
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="ot-tallies-tab" data-bs-toggle="tab" data-bs-target="#ot-tallies" type="button" role="tab" aria-controls="ot-tallies" aria-selected="false">
            <i class="fas fa-clock me-2"></i>Overtime Situations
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
                          @foreach ($teamsWithNfl4 as $team)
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
            <div class="card-header">
              <h6 class="mb-0">Current Injuries</h6>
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
                <!-- Active Checkbox and Double Top Matchup Checkbox at the top -->
                <div class="row" style="padding-top: 20px;">
                  <div class="col-md-6">
                    <div class="form-group mb-3">
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="margin_active" name="active" value="1" checked>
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
                          @foreach ($teamsWithNfl4 as $team)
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
                          @foreach ($teamsWithNfl4 as $team)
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
                          @foreach ($teamsWithNfl4 as $team)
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

        <!-- Backpage Data Tab -->
        <div class="tab-pane fade" id="backpage" role="tabpanel" aria-labelledby="backpage-tab">
          <div class="card mb-3">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
              <h6 class="mb-0">Backpage Data · <span id="bpYearLabel">{{ (int) date('Y') }}</span></h6>
            </div>
            <div class="card-body">
              <div class="d-flex flex-wrap align-items-end gap-2 mb-3">
                <div>
                  <label for="bpYearSelect" class="form-label mb-1 small fw-semibold">Season year</label>
                  <select id="bpYearSelect" class="form-select" style="min-width:7rem;min-height:44px">
                    @php $bpDefaultYear = (int) date('Y'); @endphp
                    <option value="{{ $bpDefaultYear - 1 }}">{{ $bpDefaultYear - 1 }}</option>
                    <option value="{{ $bpDefaultYear }}" selected>{{ $bpDefaultYear }}</option>
                  </select>
                </div>
                <div>
                  <label for="bpAddYearInput" class="form-label mb-1 small fw-semibold">Add year</label>
                  <input type="number" id="bpAddYearInput" class="form-control" placeholder="{{ $bpDefaultYear + 1 }}" min="2000" max="2100" style="min-width:6.5rem;min-height:44px">
                </div>
                <button type="button" class="btn btn-outline-primary" id="bpAddYearBtn" style="min-height:44px">
                  <i class="fas fa-plus me-1"></i>Add year
                </button>
              </div>
              <p class="text-muted small mb-3">
                Saves per year for the volume cover. Admin defaults to the current year ({{ (int) date('Y') }}). Public pages load their own season year.
              </p>
              <form id="backpageDataForm">
                @csrf
                
                <style>
                  .backpage-boxes-row {
                    display: flex;
                    gap: 1.5rem;
                    margin-bottom: 1.5rem;
                    flex-wrap: wrap;
                  }
                  
                  .backpage-stat-box {
                    border: 2px solid #A3B1C4;
                    border-radius: 15px;
                    padding: 1.5rem 2rem;
                    background-color: #ffffff;
                    flex: 1 1 16rem;
                    min-width: 0;
                  }
                  
                  .backpage-stat-item {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    gap: 0.75rem;
                    padding: 0.75rem 0;
                    border-bottom: 1px solid #e9ecef;
                    flex-wrap: wrap;
                  }
                  
                  .backpage-stat-item:last-child {
                    border-bottom: none;
                  }
                  
                  .backpage-stat-label {
                    font-weight: 600;
                    color: #495057;
                    font-size: 0.95rem;
                    margin: 0;
                  }
                  
                  .backpage-stat-input {
                    border: none;
                    border-bottom: 1px solid #A3B1C4;
                    border-radius: 0;
                    padding: 0.25rem 0.5rem;
                    text-align: center;
                    font-weight: 600;
                    color: #495057;
                    font-size: 0.95rem;
                    width: 80px;
                    min-height: 44px;
                    background: transparent;
                  }
                  
                  .backpage-stat-input:focus {
                    outline: none;
                    border-bottom: 2px solid #007bff;
                    background: #f8f9fa;
                  }
                  
                  .backpage-stat-group {
                    margin-bottom: 1rem;
                  }
                  
                  .backpage-stat-group:last-child {
                    margin-bottom: 0;
                  }
                  
                  @media (max-width: 992px) {
                    .backpage-boxes-row {
                      flex-direction: column;
                    }
                  }
                </style>
                
                <div class="backpage-boxes-row">
                  <!-- Box 1: Home Team Statistics -->
                  <div class="backpage-stat-box">
                    <div class="backpage-stat-group">
                      <div class="backpage-stat-item">
                        <label class="backpage-stat-label" for="bp_last_week_home">Last Week Home</label>
                        <input type="text" class="backpage-stat-input" id="bp_last_week_home" name="last_week_home" placeholder="—">
                      </div>
                      <div class="backpage-stat-item">
                        <label class="backpage-stat-label" for="bp_ytd_home">YTD Home</label>
                        <input type="text" class="backpage-stat-input" id="bp_ytd_home" name="ytd_home" placeholder="—">
                      </div>
                    </div>
                    <div class="backpage-stat-group">
                      <div class="backpage-stat-item">
                        <label class="backpage-stat-label" for="bp_last_week_hfs">Last Week HF's</label>
                        <input type="text" class="backpage-stat-input" id="bp_last_week_hfs" name="last_week_hfs" placeholder="—">
                      </div>
                      <div class="backpage-stat-item">
                        <label class="backpage-stat-label" for="bp_ytd_home_favs">YTD Home Favs</label>
                        <input type="text" class="backpage-stat-input" id="bp_ytd_home_favs" name="ytd_home_favs" placeholder="—">
                      </div>
                    </div>
                  </div>
                  
                  <!-- Box 2: Underdog Statistics -->
                  <div class="backpage-stat-box">
                    <div class="backpage-stat-group">
                      <div class="backpage-stat-item">
                        <label class="backpage-stat-label" for="bp_last_week_dogs">Last Week Dogs</label>
                        <input type="text" class="backpage-stat-input" id="bp_last_week_dogs" name="last_week_dogs" placeholder="—">
                      </div>
                      <div class="backpage-stat-item">
                        <label class="backpage-stat-label" for="bp_ytd_dogs">YTD Dogs</label>
                        <input type="text" class="backpage-stat-input" id="bp_ytd_dogs" name="ytd_dogs" placeholder="—">
                      </div>
                    </div>
                    <div class="backpage-stat-group">
                      <div class="backpage-stat-item">
                        <label class="backpage-stat-label" for="bp_last_week_hds">Last Week HD's</label>
                        <input type="text" class="backpage-stat-input" id="bp_last_week_hds" name="last_week_hds" placeholder="—">
                      </div>
                      <div class="backpage-stat-item">
                        <label class="backpage-stat-label" for="bp_ytd_home_dogs">YTD Home Dogs</label>
                        <input type="text" class="backpage-stat-input" id="bp_ytd_home_dogs" name="ytd_home_dogs" placeholder="—">
                      </div>
                    </div>
                  </div>
                  
                  <!-- Box 3: Straight Up Results -->
                  <div class="backpage-stat-box">
                    <div class="backpage-stat-group">
                      <div class="backpage-stat-item">
                        <label class="backpage-stat-label" for="bp_last_week_sufl">Last Week SuFL</label>
                        <input type="text" class="backpage-stat-input" id="bp_last_week_sufl" name="last_week_sufl" placeholder="—">
                      </div>
                      <div class="backpage-stat-item">
                        <label class="backpage-stat-label" for="bp_ytd_su_fav_loss">YTD Su Fav Loss</label>
                        <input type="text" class="backpage-stat-input" id="bp_ytd_su_fav_loss" name="ytd_su_fav_loss" placeholder="—">
                      </div>
                    </div>
                    <div class="backpage-stat-group">
                      <div class="backpage-stat-item">
                        <label class="backpage-stat-label" for="bp_last_week_sudw">Last Week SuDW</label>
                        <input type="text" class="backpage-stat-input" id="bp_last_week_sudw" name="last_week_sudw" placeholder="—">
                      </div>
                      <div class="backpage-stat-item">
                        <label class="backpage-stat-label" for="bp_ytd_su_dog_win">YTD Su Dog Win</label>
                        <input type="text" class="backpage-stat-input" id="bp_ytd_su_dog_win" name="ytd_su_dog_win" placeholder="—">
                      </div>
                    </div>
                  </div>
                </div>
                
                <div class="row mt-4">
                  <div class="col-md-12">
                    <button type="submit" class="btn btn-success" id="bpSaveBtn" style="min-height:44px">
                      <i class="fas fa-save me-2"></i>Save Backpage Data
                    </button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>

        <!-- Overtime Situations Tab (feeds /nfltouchdown2026 OT grids) -->
        <div class="tab-pane fade" id="ot-tallies" role="tabpanel" aria-labelledby="ot-tallies-tab">
          <div class="card mb-3">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
              <h6 class="mb-0">Overtime Situations · <span id="otYearLabel">{{ (int) date('Y') }}</span></h6>
              <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-outline-secondary btn-sm" id="otTalliesReloadBtn" style="min-height:44px">
                  <i class="fas fa-sync-alt me-1"></i>Reload
                </button>
              </div>
            </div>
            <div class="card-body">
              <div class="d-flex flex-wrap align-items-end gap-2 mb-3">
                <div>
                  <label for="otYearSelect" class="form-label mb-1 small fw-semibold">Season year</label>
                  <select id="otYearSelect" class="form-select" style="min-width:7rem;min-height:44px">
                    @php $otDefaultYear = (int) date('Y'); @endphp
                    <option value="{{ $otDefaultYear - 1 }}">{{ $otDefaultYear - 1 }}</option>
                    <option value="{{ $otDefaultYear }}" selected>{{ $otDefaultYear }}</option>
                  </select>
                </div>
                <div>
                  <label for="otAddYearInput" class="form-label mb-1 small fw-semibold">Add year</label>
                  <input type="number" id="otAddYearInput" class="form-control" placeholder="{{ $otDefaultYear + 1 }}" min="2000" max="2100" style="min-width:6.5rem;min-height:44px">
                </div>
                <button type="button" class="btn btn-outline-primary" id="otAddYearBtn" style="min-height:44px">
                  <i class="fas fa-plus me-1"></i>Add year
                </button>
              </div>
              <p class="text-muted small mb-3">
                Fills the OT grids on <code>/nfltouchdown2026</code> (AFT OT / OFF OT rows). Leave blank for —.
              </p>
              <form id="otTalliesForm">
                @csrf
                <div id="otTalliesGrid" class="ot-tallies-admin-grid"></div>
                <div class="mt-3">
                  <button type="submit" class="btn btn-success" id="otTalliesSaveBtn" style="min-height:44px">
                    <i class="fas fa-save me-2"></i>Save OT Tallies
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>

      </div>
    </div>
    
    <div class="modal-footer">
      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="min-height:44px">Close</button>
    </div>
  </div>
</div>
</div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script src='https://cdn.jsdelivr.net/npm/jquery@3.7.0/dist/jquery.min.js'></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<!-- CKEditor 4.19.1 -->
<script src="https://cdn.ckeditor.com/4.19.1/standard/ckeditor.js"></script>
<script>
  window.NFL_BACKPAGE_ADMIN = {
    defaultYear: {{ (int) date('Y') }},
    getUrl: @json(route('nfl4.getBackpageData')),
    saveUrl: @json(route('nfl4.saveBackpageData')),
    ensureYearUrl: @json(route('nfl4.ensureBackpageYear')),
    csrfToken: @json(csrf_token()),
  };
  window.NFL_OT_TALLIES_ADMIN = {
    year: {{ (int) date('Y') }},
    getUrl: @json(route('nfl4.getOtTallies')),
    saveUrl: @json(route('nfl4.saveOtTallies')),
    ensureYearUrl: @json(route('nfl4.ensureOtTalliesYear')),
    csrfToken: @json(csrf_token()),
  };
</script>
<script src="{{ asset('js/modules/nfl-touchdown/backpage-admin.js') }}?v={{ @filemtime(public_path('js/modules/nfl-touchdown/backpage-admin.js')) }}"></script>
<script src="{{ asset('js/modules/nfl-touchdown/ot-tallies-admin.js') }}?v={{ @filemtime(public_path('js/modules/nfl-touchdown/ot-tallies-admin.js')) }}"></script>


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
                url: '{{ route("nfl4.nfl4update") }}',  // Your update route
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
        url: '{{ route("nfl4.nfl4update") }}',  // Your update route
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
            url: '{{ route("nfl4.nfl4clear") }}',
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
                url: '{{ route("nfl4.nfl4clear") }}',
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
                url: '{{ route('nfl4.setyesterday_nfl4') }}', // Make sure this matches the route name
                method: 'POST', // Use POST for this bulk update
                data: {
                    _token: csrf  // Include the CSRF token for security
                },
                success: function(response) {
                    if (response.success) {
                        Swal.fire(
                            'Updated!',
                            'All game dates have been set to yesterday. Favs data has been preserved.',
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
        url: '{{ route('fetchSettings_nfl4') }}',
        method: 'get',
        data: { game: gameDate },  // Send the gameDate parameter
        success: function(response) {
            if (gameDate === 'today') {
                $("#show_settings").html(response);
                // Simple table - no DataTable initialization
            } else {
                $("#show_settings_yesterday").html(response);
                // Simple table - no DataTable initialization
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
          url: '{{ route('editSettings_nfl4') }}',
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
          url: '{{ route('updateSettings_nfl4') }}',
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

    // Reverse Play On - Marc's 2nd half regression.
    //
    // "so whats good - we Play against / so whats bad - we Play on". The server
    // does the flip (own team <-> foe) because only it knows the row's team_id;
    // this just repaints the select and the logo from what came back, so the
    // page never needs reloading. Pressing again puts the row back.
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
            url: '{{ route("nfl4.reversePlayOn") }}',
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
            url: '{{ route("nfl4.nfl4update") }}',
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
            url: '{{ route("nfl4.nfl4update") }}',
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
                toastr.error('An error occurred while updating foe.', 'Error', {
                    positionClass: 'toast-top-right',
                    timeOut: 5000
                });
            }
        });
    });

    // Listen for changes in the Series dropdown
    $('.gtendy-select').on('change', function () {
        var id = $(this).data('id');
        var selectedGtendy = $(this).val();

        var data = {
            id: id,
            column: 'Gtendy',
            value: selectedGtendy,
            _token: '{{ csrf_token() }}'
        };

        $.ajax({
            url: '{{ route('nfl4.nfl4update') }}',
            method: 'POST',
            data: data,
            success: function(response) {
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
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'An error occurred while updating G Default'
                });
            }
        });
    });

    $('.series-select').on('change', function () {
        var row = $(this).closest('tr');
        var id = $(this).data('id');
        var selectedSeries = $(this).val();

        var data = {
            id: id,
            column: 'series',
            value: selectedSeries,
            _token: '{{ csrf_token() }}'
        };

        $.ajax({
            url: '{{ route("nfl4.nfl4update") }}',
            method: 'POST',
            data: data,
            success: function (response) {
                if (response.success) {
                    toastr.success('Series updated successfully.', 'Success', { positionClass: 'toast-top-right', timeOut: 5000 });
                } else {
                    toastr.error('Failed to update series.', 'Error', { positionClass: 'toast-top-right', timeOut: 5000 });
                }
            },
            error: function (xhr, status, error) {
                toastr.error('There was an error updating the series.', 'Error', { positionClass: 'toast-top-right', timeOut: 5000 });
            }
        });
    });

    // Listen for changes in the Status dropdown
    $('.status-select').on('change', function () {
        var row = $(this).closest('tr');
        var id = $(this).data('id');
        var selectedStatus = $(this).val();

        var data = {
            id: id,
            column: 'status',
            value: selectedStatus,
            _token: '{{ csrf_token() }}'
        };

        $.ajax({
            url: '{{ route("nfl4.nfl4update") }}',
            method: 'POST',
            data: data,
            success: function (response) {
                if (response.success) {
                    toastr.success('Status updated successfully.', 'Success', { positionClass: 'toast-top-right', timeOut: 5000 });
                } else {
                    toastr.error('Failed to update status.', 'Error', { positionClass: 'toast-top-right', timeOut: 5000 });
                }
            },
            error: function (xhr, status, error) {
                toastr.error('There was an error updating the status.', 'Error', { positionClass: 'toast-top-right', timeOut: 5000 });
            }
        });
    });

    // NFL Injuries Modal Functionality
    $(document).ready(function() {
        // Load injuries when modal is shown
        $('#injuriesModal').on('shown.bs.modal', function() {
            loadInjuries();
        });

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
            }
        });

        // Initialize CKEditor and load margins when margins tab is shown
        // Load backpage / OT when tabs are clicked
        $('#backpage-tab').on('click', function() {
            if (window.NflBackpageAdmin && typeof window.NflBackpageAdmin.load === 'function') {
                window.NflBackpageAdmin.load();
            }
        });

        $('#ot-tallies-tab').on('click', function() {
            if (window.NflOtTalliesAdmin && typeof window.NflOtTalliesAdmin.load === 'function') {
                window.NflOtTalliesAdmin.load();
            }
        });

        $('#margins-tab').on('click', function() {
            if (typeof CKEDITOR !== 'undefined' && !CKEDITOR.instances.margin_text2) {
                CKEDITOR.replace('margin_text2');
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

        // Handle logo displayed dropdown change
        $('#margin_logo_displayed').on('change', function() {
            var selectedOption = $(this).find('option:selected');
            var logoUrl = selectedOption.data('logo');
            var logoDisplay = $('#margin_logo_displayed_logo_display');
            
            if (logoUrl && logoUrl !== '') {
                logoDisplay.html('<img src="' + logoUrl + '" alt="Team Logo" style="max-width: 100%; max-height: 100%; object-fit: contain;">');
            } else {
                logoDisplay.html('<i class="fas fa-image text-muted"></i>');
            }
        });

        // Handle opposite team logo display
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
                        $('#addMarginForm')[0].reset();
                        if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances.margin_text2) {
                            CKEDITOR.instances.margin_text2.setData('');
                        }
                        $('#margin_id').remove();
                        $('#addMarginForm').find('.card-header h6').text('Add New Margin');
                        $('#addMarginForm').find('button[type="submit"]').html('<i class="fas fa-plus me-2"></i>Add Margin');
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
    }

    // Function to load injuries list
    function loadInjuries() {
        $.ajax({
            url: '{{ route("injuries.index") }}',
            method: 'GET',
            success: function(response) {
                $('#injuriesList').html(response);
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
        $('#margin_active').prop('checked', true); // Default to checked for new margins
        $('#opposite_team_section').hide();
        $('#opposite_team_text_section').hide();
        $('#opposite_team_synopsis_section').hide();
        $('#margin_opposite_team').prop('required', false);
        
        // Clear team logo displays
        $('#margin_team_logo_display').html('<i class="fas fa-image text-muted"></i>');
        $('#margin_opposite_team_logo_display').html('<i class="fas fa-image text-muted"></i>');
        $('#margin_logo_displayed_logo_display').html('<i class="fas fa-image text-muted"></i>');
        
        // Reset CKEditor if it exists
        if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances.margin_text2) {
            CKEDITOR.instances.margin_text2.setData('');
        }
        if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances.margin_text4) {
            CKEDITOR.instances.margin_text4.setData('');
        }
    }

    // Backpage load/save handled by public/js/modules/nfl-touchdown/backpage-admin.js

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

    // Handle margin active toggle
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
                    text: 'An error occurred while updating.',
                    icon: 'error'
                });
            }
        });
    });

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
                    $('#margin_text1').val(response.margin.text1 || '');
                    $('#margin_result').val(response.margin.result || '');
                    $('#margin_rating').val(response.margin.rating || '');
                    $('#margin_logo_displayed').val(response.margin.logo || '');
                    
                    // Set duplicate checkbox
                    if (response.margin.duplicate == 1) {
                        $('#margin_duplicate').prop('checked', true);
                        $('#opposite_team_section').show();
                        $('#opposite_team_text_section').show();
                        $('#opposite_team_synopsis_section').show();
                        $('#margin_opposite_team').prop('required', true);
                    } else {
                        $('#margin_duplicate').prop('checked', false);
                        $('#opposite_team_section').hide();
                        $('#opposite_team_text_section').hide();
                        $('#opposite_team_synopsis_section').hide();
                        $('#margin_opposite_team').prop('required', false);
                    }
                    
                    // Set Active checkbox
                    $('#margin_active').prop('checked', (response.margin.active == 1 || response.margin.Active == 1));
                    
                    // Set CKEditor content if it exists
                    if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances.margin_text2) {
                        CKEDITOR.instances.margin_text2.setData(response.margin.text2 || '');
                    } else {
                        $('#margin_text2').val(response.margin.text2 || '');
                    }
                    
                    // Set text3 and text4 if they exist
                    $('#margin_text3').val(response.margin.text3 || '');
                    if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances.margin_text4) {
                        CKEDITOR.instances.margin_text4.setData(response.margin.text4 || '');
                    } else {
                        $('#margin_text4').val(response.margin.text4 || '');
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

    // Hide G Default column on page load and after tab switches
    function hideGDefaultColumn() {
        // TODAY tab - hide 10th column (G Default)
        $('#pills-home table tbody tr th:nth-child(10), #pills-home table tbody tr td:nth-child(10)').hide();
        // YESTERDAY tab - hide 11th column (G Default)
        $('#pills-profile table tbody tr th:nth-child(11), #pills-profile table tbody tr td:nth-child(11)').hide();
        // Also hide any th/td containing "G Default" text
        $('#pills-home table th, #pills-profile table th').each(function() {
            if ($(this).text().trim() === 'G Default') {
                $(this).hide();
            }
        });
        // Hide cells with gtendy-select dropdown
        $('td:has(select.gtendy-select)').hide();
    }

    // Run on page load
    $(document).ready(function() {
        hideGDefaultColumn();
    });

    // Run when tabs are switched
    $('#pills-home-tab, #pills-profile-tab').on('shown.bs.tab', function() {
        setTimeout(hideGDefaultColumn, 100);
    });

    // Boxes Modal Handler
    $(document).on('click', '.btn-boxes', function() {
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
        $('#tendency_gtendy').val('');
        $('#tendency_tbody').empty();
        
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
            url: '{{ route("nfl4.getBoxes", ":id") }}'.replace(':id', teamId),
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
                    
                    // Load tendency data (Gtendy and GData)
                    if (data.gtendy) {
                        $('#tendency_gtendy').val(data.gtendy || '');
                    }
                    
                    if (data.gdata) {
                        populateTendencyTable(data.gdata);
                    } else {
                        // Initialize empty table with 4 rows
                        populateTendencyTable({
                            g1: [{sequence: '', description: '', image_url: '', active: false}],
                            g2: [{sequence: '', description: '', image_url: '', active: false}],
                            g3: [{sequence: '', description: '', image_url: '', active: false}]
                        });
                    }
                }
            },
            error: function() {
                // Hide loading overlay on error too
                $('#boxesModalLoading').css('display', 'none');
                // Fields already cleared, just keep defaults
                // Initialize empty tendency table
                populateTendencyTable({
                    g1: [{sequence: '', description: '', image_url: '', active: false}],
                    g2: [{sequence: '', description: '', image_url: '', active: false}],
                    g3: [{sequence: '', description: '', image_url: '', active: false}]
                });
            }
        });
        
        // Update Q3 title display when input changes (set up once)
        $('#q3_title').off('input').on('input', function() {
            $('#q3_title_display').text($(this).val() || 'Q3 • ATS RESULTS GAMES 9-12 • 2022');
        });
        
        // Show single team content, hide accordion
        $('#stats-pane #allTeamsAccordion').hide();
        $('#tendency-pane #allTeamsTendencyAccordion').hide();
        $('#stats-pane #singleTeamContent').show();
        $('#tendency-pane #singleTeamTendencyContent').show();
    });
    
    // Boxes button handler for "All Teams" mode
    $(document).on('click', '#btnBoxesAll', function() {
        // Set modal title
        $('#boxesModalLabel').text('Edit ATS Results - All Teams');
        $('#boxes_team_name_badge').text('All Teams');
        $('#boxes_team_id').val('all');
        
        // Hide single team content, show accordion container with loading
        $('#stats-pane #singleTeamContent').hide();
        $('#tendency-pane #singleTeamTendencyContent').hide();
        $('#stats-pane #allTeamsAccordion').show().html('<div class="text-center p-4"><i class="fas fa-spinner fa-spin"></i> Loading teams...</div>');
        $('#tendency-pane #allTeamsTendencyAccordion').show().html('<div class="text-center p-4"><i class="fas fa-spinner fa-spin"></i> Loading teams...</div>');
        
        // Show modal
        const modalElement = document.getElementById('boxesModal');
        const modal = new bootstrap.Modal(modalElement);
        
        // Load data immediately when modal is shown
        modalElement.addEventListener('shown.bs.modal', function loadOnShow() {
            console.log('Modal shown event fired');
            loadAllTeamsData();
            // Remove listener after first use
            modalElement.removeEventListener('shown.bs.modal', loadOnShow);
        }, { once: true });
        
        modal.show();
        
        // Fallback: Load data after a short delay if event doesn't fire
        setTimeout(function() {
            const teamId = $('#boxes_team_id').val();
            if (teamId === 'all' && $('#allTeamsAccordion').html().includes('Loading teams')) {
                console.log('Fallback: Loading data directly');
                loadAllTeamsData();
            }
        }, 500);
    });
    
    // Auto-load all teams when modal opens (backup handler)
    let allTeamsLoaded = false;
    $('#boxesModal').on('shown.bs.modal', function() {
        // Ensure correct tab visibility on modal open
        // Hide tendency-pane and show stats-pane (default active tab)
        // CSS will handle display property based on .show class
        $('#tendency-pane').removeClass('show active');
        $('#stats-pane').addClass('show active');
        
        // Check if we're in "all teams" mode
        const teamId = $('#boxes_team_id').val();
        if (teamId === 'all') {
            // Small delay to ensure modal is fully rendered
            setTimeout(function() {
                if (!allTeamsLoaded) {
                    console.log('Loading from shown.bs.modal event');
                    loadAllTeamsData();
                    allTeamsLoaded = true;
                }
            }, 100);
        } else {
            // Reset flag when opening individual team modal
            allTeamsLoaded = false;
        }
    });
    
    // Reset flag when modal is hidden
    $('#boxesModal').on('hidden.bs.modal', function() {
        allTeamsLoaded = false;
        $('#boxes_team_id').val('');
    });
    
    // Function to load all teams data
    function loadAllTeamsData() {
        console.log('loadAllTeamsData called');
        // Ensure accordion is visible and show loading
        $('#stats-pane #singleTeamContent').hide();
        $('#tendency-pane #singleTeamTendencyContent').hide();
        $('#stats-pane #allTeamsAccordion').show().html('<div class="text-center p-4"><i class="fas fa-spinner fa-spin fa-2x"></i><br><br>Loading teams...</div>');
        $('#tendency-pane #allTeamsTendencyAccordion').show().html('<div class="text-center p-4"><i class="fas fa-spinner fa-spin fa-2x"></i><br><br>Loading teams...</div>');
        
        $.ajax({
            url: '{{ route("nfl4.getAllBoxes") }}',
            method: 'GET',
            timeout: 30000, // 30 second timeout
            success: function(response) {
                console.log('Response received:', response);
                if (response.success && response.teams) {
                    console.log('Teams count:', response.teams.length);
                    if (response.teams.length > 0) {
                        renderAllTeams(response.teams);
                    } else {
                        $('#stats-pane #allTeamsAccordion').html('<div class="alert alert-warning">No teams found. Make sure you have teams in the nfl4s table with game = "today".</div>');
                        $('#tendency-pane #allTeamsTendencyAccordion').html('<div class="alert alert-warning">No teams found. Make sure you have teams in the nfl4s table with game = "today".</div>');
                    }
                } else {
                    console.error('No teams in response or error:', response);
                    $('#stats-pane #allTeamsAccordion').html('<div class="alert alert-danger">Error loading teams data: ' + (response.message || 'No teams found') + '</div>');
                    $('#tendency-pane #allTeamsTendencyAccordion').html('<div class="alert alert-danger">Error loading teams data: ' + (response.message || 'No teams found') + '</div>');
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error, status, xhr);
                let errorMsg = 'Error loading teams data: ' + error;
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                } else if (xhr.status === 0) {
                    errorMsg = 'Network error. Please check your connection.';
                } else if (xhr.status === 404) {
                    errorMsg = 'Route not found. Please check the route configuration.';
                } else if (xhr.status === 500) {
                    errorMsg = 'Server error. Please check the server logs.';
                }
                $('#stats-pane #allTeamsAccordion').html('<div class="alert alert-danger">' + errorMsg + '</div>');
                $('#tendency-pane #allTeamsTendencyAccordion').html('<div class="alert alert-danger">' + errorMsg + '</div>');
            }
        });
    }
    
    // Handle tab switching to show/hide correct content
    $('#boxesModalTabs button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
        const targetId = $(e.target).attr('data-bs-target');
        const teamId = $('#boxes_team_id').val();
        const isAllTeamsMode = teamId === 'all';
        
        // Bootstrap handles show/hide via classes, CSS will handle display property
        // Just ensure classes are correct
        $('#stats-pane, #tendency-pane').removeClass('show active');
        $(targetId).addClass('show active');
        
        // Hide all content in both tabs first - use full selectors to ensure we target the correct elements
        $('#stats-pane #allTeamsAccordion, #stats-pane #singleTeamContent').hide();
        $('#tendency-pane #allTeamsTendencyAccordion, #tendency-pane #singleTeamTendencyContent').hide();
        
        if (targetId === '#stats-pane') {
            // On Stats tab - hide tendency accordion, show stats content based on mode
            $('#tendency-pane #allTeamsTendencyAccordion').hide();
            if (isAllTeamsMode) {
                $('#stats-pane #allTeamsAccordion').show();
            } else {
                $('#stats-pane #singleTeamContent').show();
            }
        } else if (targetId === '#tendency-pane') {
            // On Tendency tab - hide stats accordion, show tendency content based on mode
            $('#stats-pane #allTeamsAccordion').hide();
            if (isAllTeamsMode) {
                $('#tendency-pane #allTeamsTendencyAccordion').show();
            } else {
                $('#tendency-pane #singleTeamTendencyContent').show();
            }
        }
    });
    
    // Store teams data globally
    let nflTeams = [];
    
    // Load teams when modal opens
    function loadNflTeams() {
        return $.ajax({
            url: '{{ route("nfl4.getTeams") }}',
            method: 'GET',
            success: function(response) {
                if (response.success && response.teams) {
                    nflTeams = response.teams;
                }
            }
        });
    }
    
    // Generate image options for tendency selects (must be defined before renderAllTeamsTendency)
    @php
        $imageDir = public_path('img/adds');
        $imageOptions = '';
        if (is_dir($imageDir)) {
            $images = array_diff(scandir($imageDir), array('.', '..'));
            foreach ($images as $img) {
                if (in_array(strtolower(pathinfo($img, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif'])) {
                    $imageOptions .= '<option value="' . htmlspecialchars($img, ENT_QUOTES) . '">' . htmlspecialchars($img) . '</option>';
                }
            }
        }
    @endphp
    const imageOptionsHtml = `{!! $imageOptions !!}`;
    
    // Function to render all teams in accordion
    function renderAllTeams(teams) {
        console.log('Rendering teams:', teams.length);
        if (!teams || teams.length === 0) {
            $('#stats-pane #allTeamsAccordion').html('<div class="alert alert-warning">No teams found</div>');
            return;
        }
        
        let accordionHTML = '';
        const baseUrl = '{{ url("/") }}';
        
        teams.forEach(function(team, index) {
            const teamId = team.team_id || team.nfl4s_id;
            const teamName = team.team_fullname || team.team_name || 'Team ' + teamId;
            const collapseId = 'teamCollapse' + teamId;
            const headingId = 'teamHeading' + teamId;
            const isFirst = index === 0;
            
            // Get logo path
            let logoPath = '';
            if (team.logo) {
                if (team.logo.startsWith('http')) {
                    logoPath = team.logo;
                } else {
                    logoPath = baseUrl + '/' + team.logo.replace(/^\//, '');
                }
            }
            
            // Get team data with defaults
            const rushing = team.rushing_stats || {};
            const q3 = team.q3 || {};
            const allFoes = team.all_foes || {};
            const divisionData = team.division_data || {};
            
            accordionHTML += `
                <div class="accordion-item">
                    <h2 class="accordion-header" id="${headingId}">
                        <button class="accordion-button ${isFirst ? '' : 'collapsed'}" type="button" data-bs-toggle="collapse" data-bs-target="#${collapseId}" aria-expanded="${isFirst ? 'true' : 'false'}" aria-controls="${collapseId}">
                            ${logoPath ? `<img src="${logoPath}" alt="${teamName}" style="width: 30px; height: 30px; margin-right: 10px; object-fit: contain;">` : ''}
                            <strong>${teamName}</strong>
                        </button>
                    </h2>
                    <div id="${collapseId}" class="accordion-collapse collapse ${isFirst ? 'show' : ''}" aria-labelledby="${headingId}" data-bs-parent="#allTeamsAccordion">
                        <div class="accordion-body">
                            <input type="hidden" class="team-id-field" value="${teamId}">
                            <input type="hidden" class="team-nfl4s-id" value="${team.nfl4s_id || teamId}">
                            
                            <!-- RUSHING STATS Section -->
                            <div class="card ats-section-card mb-3">
                                <div class="ats-section-header text-white" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                                    <i class="fas fa-running me-2"></i> RUSHING STATS
                                </div>
                                <div class="ats-section-body">
                                    <div class="row g-4">
                                        <div class="col-md-6">
                                            <div class="ats-subsection-title"><i class="fas fa-home me-2 text-primary"></i>Home Team Stats</div>
                                            <div class="ats-form-group">
                                                <label class="ats-form-label">RUSH</label>
                                                <input type="text" class="form-control ats-form-input team-rushing-home-rush" data-team-id="${teamId}" value="${rushing.home_rush || ''}" placeholder="123">
                                            </div>
                                            <div class="ats-form-group">
                                                <label class="ats-form-label">OYPR</label>
                                                <input type="text" class="form-control ats-form-input team-rushing-home-oypr" data-team-id="${teamId}" value="${rushing.home_oypr || ''}" placeholder="5.1">
                                            </div>
                                            <div class="ats-form-group">
                                                <label class="ats-form-label">PASS</label>
                                                <input type="text" class="form-control ats-form-input team-rushing-home-pass" data-team-id="${teamId}" value="${rushing.home_pass || ''}" placeholder="281">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="ats-subsection-title"><i class="fas fa-plane me-2 text-info"></i>Away Team Stats</div>
                                            <div class="ats-form-group">
                                                <label class="ats-form-label">RUSH</label>
                                                <input type="text" class="form-control ats-form-input team-rushing-away-rush" data-team-id="${teamId}" value="${rushing.away_rush || ''}" placeholder="123">
                                            </div>
                                            <div class="ats-form-group">
                                                <label class="ats-form-label">DYPR</label>
                                                <input type="text" class="form-control ats-form-input team-rushing-away-dypr" data-team-id="${teamId}" value="${rushing.away_dypr || ''}" placeholder="4.0">
                                            </div>
                                            <div class="ats-form-group">
                                                <label class="ats-form-label">PASS</label>
                                                <input type="text" class="form-control ats-form-input team-rushing-away-pass" data-team-id="${teamId}" value="${rushing.away_pass || ''}" placeholder="297">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="ats-divider"></div>
                                    <div class="row g-4">
                                        <div class="col-md-12">
                                            <div class="ats-form-group">
                                                <label class="ats-form-label">Year, Record & Win Total</label>
                                                <input type="text" class="form-control ats-form-input team-rushing-year-record" data-team-id="${teamId}" value="${rushing.year_record || ''}" placeholder="2024 • 7-10 | 3rd • Win Total: 7.5">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Q3 Section -->
                            <div class="card ats-section-card mb-3">
                                <div class="ats-section-header text-white" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                                    <i class="fas fa-calendar-alt me-2"></i>
                                    <span class="team-q3-title-display" data-team-id="${teamId}">${q3.title || 'Q3 • ATS RESULTS GAMES 9-12 • 2022'}</span>
                                </div>
                                <div class="ats-section-body">
                                    <div class="ats-form-group mb-3">
                                        <label class="ats-form-label">Section Title</label>
                                        <input type="text" class="form-control ats-form-input team-q3-title" data-team-id="${teamId}" value="${q3.title || 'Q3 • ATS RESULTS GAMES 9-12 • 2022'}">
                                    </div>
                                    <div class="ats-stats-grid">
                                        <div class="ats-form-group">
                                            <label class="ats-form-label">HOME</label>
                                            <input type="text" class="form-control ats-form-input team-q3-home" data-team-id="${teamId}" value="${q3.home || ''}">
                                        </div>
                                        <div class="ats-form-group">
                                            <label class="ats-form-label">AWAY</label>
                                            <input type="text" class="form-control ats-form-input team-q3-away" data-team-id="${teamId}" value="${q3.away || ''}">
                                        </div>
                                        <div class="ats-form-group">
                                            <label class="ats-form-label">FAVS</label>
                                            <input type="text" class="form-control ats-form-input team-q3-favs" data-team-id="${teamId}" value="${q3.favs || ''}">
                                        </div>
                                        <div class="ats-form-group">
                                            <label class="ats-form-label">DOGS</label>
                                            <input type="text" class="form-control ats-form-input team-q3-dogs" data-team-id="${teamId}" value="${q3.dogs || ''}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- ALL FOES Section -->
                            <div class="card ats-section-card mb-3">
                                <div class="ats-section-header text-white" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                                    <i class="fas fa-globe me-2"></i> ATS RESULTS vs ALL FOES SINCE 2021
                                </div>
                                <div class="ats-section-body">
                                    <div class="row g-4">
                                        <div class="col-md-6">
                                            <div class="ats-subsection-title"><i class="fas fa-home me-2 text-primary"></i>Home Section</div>
                                            <div class="ats-form-group">
                                                <label class="ats-form-label">Home</label>
                                                <input type="text" class="form-control ats-form-input team-all-home" data-team-id="${teamId}" value="${allFoes.home || ''}">
                                            </div>
                                            <div class="ats-form-group">
                                                <label class="ats-form-label">H Fav</label>
                                                <input type="text" class="form-control ats-form-input team-all-h-fav" data-team-id="${teamId}" value="${allFoes.h_fav || ''}">
                                            </div>
                                            <div class="ats-form-group">
                                                <label class="ats-form-label">H Dog</label>
                                                <input type="text" class="form-control ats-form-input team-all-h-dog" data-team-id="${teamId}" value="${allFoes.h_dog || ''}">
                                            </div>
                                            <div class="ats-form-group">
                                                <label class="ats-form-label">H Conf</label>
                                                <input type="text" class="form-control ats-form-input team-all-h-conf" data-team-id="${teamId}" value="${allFoes.h_conf || ''}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="ats-subsection-title"><i class="fas fa-plane me-2 text-info"></i>Away Section</div>
                                            <div class="ats-form-group">
                                                <label class="ats-form-label">Away</label>
                                                <input type="text" class="form-control ats-form-input team-all-away" data-team-id="${teamId}" value="${allFoes.away || ''}">
                                            </div>
                                            <div class="ats-form-group">
                                                <label class="ats-form-label">A Fav</label>
                                                <input type="text" class="form-control ats-form-input team-all-a-fav" data-team-id="${teamId}" value="${allFoes.a_fav || ''}">
                                            </div>
                                            <div class="ats-form-group">
                                                <label class="ats-form-label">A Dog</label>
                                                <input type="text" class="form-control ats-form-input team-all-a-dog" data-team-id="${teamId}" value="${allFoes.a_dog || ''}">
                                            </div>
                                            <div class="ats-form-group">
                                                <label class="ats-form-label">A Conf</label>
                                                <input type="text" class="form-control ats-form-input team-all-a-conf" data-team-id="${teamId}" value="${allFoes.a_conf || ''}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="ats-divider"></div>
                                    <div class="ats-stats-grid">
                                        <div class="ats-form-group">
                                            <label class="ats-form-label">Hm off Away</label>
                                            <input type="text" class="form-control ats-form-input team-all-hm-off-away" data-team-id="${teamId}" value="${allFoes.hm_off_away || ''}">
                                        </div>
                                        <div class="ats-form-group">
                                            <label class="ats-form-label">2nd BB Home</label>
                                            <input type="text" class="form-control ats-form-input team-all-2nd-bb-home" data-team-id="${teamId}" value="${allFoes.second_bb_home || ''}">
                                        </div>
                                        <div class="ats-form-group">
                                            <label class="ats-form-label">Aw off Home</label>
                                            <input type="text" class="form-control ats-form-input team-all-aw-off-home" data-team-id="${teamId}" value="${allFoes.aw_off_home || ''}">
                                        </div>
                                        <div class="ats-form-group">
                                            <label class="ats-form-label">2nd BB Away</label>
                                            <input type="text" class="form-control ats-form-input team-all-2nd-bb-away" data-team-id="${teamId}" value="${allFoes.second_bb_away || ''}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- DIVISION DATA Section -->
                            <div class="card ats-section-card mb-3">
                                <div class="ats-section-header text-white" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                                    <i class="fas fa-shield-alt me-2"></i> DIVISION DATA SINCE 2021
                                </div>
                                <div class="ats-section-body">
                                    <div class="row g-4">
                                        <div class="col-md-6">
                                            <div class="ats-subsection-title"><i class="fas fa-home me-2 text-primary"></i>Home Section</div>
                                            <div class="ats-form-group">
                                                <label class="ats-form-label">H Favs</label>
                                                <input type="text" class="form-control ats-form-input team-div-h-favs" data-team-id="${teamId}" value="${divisionData.h_favs || ''}">
                                            </div>
                                            <div class="ats-form-group">
                                                <label class="ats-form-label">H Dogs</label>
                                                <input type="text" class="form-control ats-form-input team-div-h-dogs" data-team-id="${teamId}" value="${divisionData.h_dogs || ''}">
                                            </div>
                                            <div class="ats-form-group">
                                                <label class="ats-form-label">H vRvg</label>
                                                <input type="text" class="form-control ats-form-input team-div-h-vrvg" data-team-id="${teamId}" value="${divisionData.h_vrvg || ''}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="ats-subsection-title"><i class="fas fa-plane me-2 text-info"></i>Away Section</div>
                                            <div class="ats-form-group">
                                                <label class="ats-form-label">A Favs</label>
                                                <input type="text" class="form-control ats-form-input team-div-a-favs" data-team-id="${teamId}" value="${divisionData.a_favs || ''}">
                                            </div>
                                            <div class="ats-form-group">
                                                <label class="ats-form-label">A Dogs</label>
                                                <input type="text" class="form-control ats-form-input team-div-a-dogs" data-team-id="${teamId}" value="${divisionData.a_dogs || ''}">
                                            </div>
                                            <div class="ats-form-group">
                                                <label class="ats-form-label">A wRvg</label>
                                                <input type="text" class="form-control ats-form-input team-div-a-wrvg" data-team-id="${teamId}" value="${divisionData.a_wrvg || ''}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="ats-divider"></div>
                                    <div class="ats-stats-grid">
                                        <div class="ats-form-group">
                                            <label class="ats-form-label">Before Div</label>
                                            <input type="text" class="form-control ats-form-input team-div-before-div" data-team-id="${teamId}" value="${divisionData.before_div || ''}">
                                        </div>
                                        <div class="ats-form-group">
                                            <label class="ats-form-label">2nd BB Div</label>
                                            <input type="text" class="form-control ats-form-input team-div-2nd-bb-div" data-team-id="${teamId}" value="${divisionData.second_bb_div || ''}">
                                        </div>
                                        <div class="ats-form-group">
                                            <label class="ats-form-label">After Div</label>
                                            <input type="text" class="form-control ats-form-input team-div-after-div" data-team-id="${teamId}" value="${divisionData.after_div || ''}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });
        
        console.log('Accordion HTML generated, length:', accordionHTML.length);
        $('#stats-pane #allTeamsAccordion').html(accordionHTML);
        // Only show if we're on the Stats tab (the tab switching handler will manage visibility)
        // But we'll show it here as a fallback if the Stats tab is active
        if ($('#stats-tab').hasClass('active')) {
            $('#stats-pane #allTeamsAccordion').show();
        }
        $('#stats-pane #singleTeamContent').hide();
        
        // Update Q3 title display when input changes
        $('.team-q3-title').off('input').on('input', function() {
            const teamId = $(this).data('team-id');
            const value = $(this).val() || 'Q3 • ATS RESULTS GAMES 9-12 • 2022';
            $(`.team-q3-title-display[data-team-id="${teamId}"]`).text(value);
        });
        
        // Also render tendency accordion
        renderAllTeamsTendency(teams);
    }
    
    // Function to render all teams tendency in accordion
    function renderAllTeamsTendency(teams) {
        console.log('Rendering teams tendency:', teams.length);
        if (!teams || teams.length === 0) {
            $('#tendency-pane #allTeamsTendencyAccordion').html('<div class="alert alert-warning">No teams found</div>');
            return;
        }
        
        let accordionHTML = '';
        const baseUrl = '{{ url("/") }}';
        
        teams.forEach(function(team, index) {
            const teamId = team.team_id || team.nfl4s_id;
            const teamName = team.team_fullname || team.team_name || 'Team ' + teamId;
            const collapseId = 'teamTendencyCollapse' + teamId;
            const headingId = 'teamTendencyHeading' + teamId;
            const isFirst = index === 0;
            
            // Get logo path
            let logoPath = '';
            if (team.logo) {
                if (team.logo.startsWith('http')) {
                    logoPath = team.logo;
                } else {
                    logoPath = baseUrl + '/' + team.logo.replace(/^\//, '');
                }
            }
            
            // Get tendency data
            const gtendy = team.gtendy || '';
            const gdata = team.gdata || { g1: [], g2: [], g3: [] };
            
            // Ensure we have at least 4 rows
            const maxRows = Math.max(
                gdata.g1 ? gdata.g1.length : 0,
                gdata.g2 ? gdata.g2.length : 0,
                gdata.g3 ? gdata.g3.length : 0,
                4
            );
            
            // Build tendency table rows
            let tendencyRowsHTML = '';
            for (let i = 0; i < maxRows; i++) {
                const g1Item = gdata.g1 && gdata.g1[i] ? gdata.g1[i] : {sequence: '', description: '', image_url: '', active: false};
                const g2Item = gdata.g2 && gdata.g2[i] ? gdata.g2[i] : {sequence: '', description: '', image_url: '', active: false};
                const g3Item = gdata.g3 && gdata.g3[i] ? gdata.g3[i] : {sequence: '', description: '', image_url: '', active: false};
                
                // Parse description (may contain <br>)
                const desc1 = g1Item.description ? g1Item.description.split('<br>')[0] : '';
                const desc2 = g1Item.description && g1Item.description.includes('<br>') ? g1Item.description.split('<br>')[1] : '';
                
                tendencyRowsHTML += `
                    <tr>
                        <td>
                            <input type="text" class="form-control form-control-sm team-tendency-desc-1" data-team-id="${teamId}" data-row="${i}" placeholder="Description 1" value="${desc1 || ''}">
                            <input type="text" class="form-control form-control-sm mt-1 team-tendency-desc-2" data-team-id="${teamId}" data-row="${i}" placeholder="Description 2" value="${desc2 || ''}">
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <select class="form-select form-select-sm team-tendency-image" data-team-id="${teamId}" data-row="${i}" data-group="g1">
                                    <option value="">-- Select Image --</option>
                                    ${imageOptionsHtml}
                                </select>
                                <input type="checkbox" class="form-check-input ms-2 team-tendency-active" data-team-id="${teamId}" data-row="${i}" ${g1Item.active ? 'checked' : ''}>
                            </div>
                            <img src="" class="team-tendency-preview-img mt-1" data-team-id="${teamId}" data-row="${i}" data-group="g1" style="max-width: 100px; display: none;">
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <select class="form-select form-select-sm team-tendency-image" data-team-id="${teamId}" data-row="${i}" data-group="g2">
                                    <option value="">-- Select Image --</option>
                                    ${imageOptionsHtml}
                                </select>
                                <input type="checkbox" class="form-check-input ms-2 team-tendency-active" data-team-id="${teamId}" data-row="${i}" ${g2Item.active ? 'checked' : ''}>
                            </div>
                            <img src="" class="team-tendency-preview-img mt-1" data-team-id="${teamId}" data-row="${i}" data-group="g2" style="max-width: 100px; display: none;">
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <select class="form-select form-select-sm team-tendency-image" data-team-id="${teamId}" data-row="${i}" data-group="g3">
                                    <option value="">-- Select Image --</option>
                                    ${imageOptionsHtml}
                                </select>
                                <input type="checkbox" class="form-check-input ms-2 team-tendency-active" data-team-id="${teamId}" data-row="${i}" ${g3Item.active ? 'checked' : ''}>
                            </div>
                            <img src="" class="team-tendency-preview-img mt-1" data-team-id="${teamId}" data-row="${i}" data-group="g3" style="max-width: 100px; display: none;">
                        </td>
                    </tr>
                `;
            }
            
            accordionHTML += `
                <div class="accordion-item">
                    <h2 class="accordion-header" id="${headingId}">
                        <button class="accordion-button ${isFirst ? '' : 'collapsed'}" type="button" data-bs-toggle="collapse" data-bs-target="#${collapseId}" aria-expanded="${isFirst ? 'true' : 'false'}" aria-controls="${collapseId}">
                            ${logoPath ? `<img src="${logoPath}" alt="${teamName}" style="width: 30px; height: 30px; margin-right: 10px; object-fit: contain;">` : ''}
                            <strong>${teamName}</strong>
                        </button>
                    </h2>
                    <div id="${collapseId}" class="accordion-collapse collapse ${isFirst ? 'show' : ''}" aria-labelledby="${headingId}" data-bs-parent="#allTeamsTendencyAccordion">
                        <div class="accordion-body">
                            <input type="hidden" class="team-id-field-tendency" value="${teamId}">
                            <input type="hidden" class="team-nfl4s-id-tendency" value="${team.nfl4s_id || teamId}">
                            
                            <!-- TENDENCY Section -->
                            <div class="card ats-section-card">
                                <div class="ats-section-header text-white" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                                    <i class="fas fa-edit me-2"></i> TENDENCY
                                </div>
                                <div class="ats-section-body">
                                    <!-- G Default Selection -->
                                    <div class="ats-subsection-title mb-3">
                                        <i class="fas fa-cog me-2 text-primary"></i>G Default Selection
                                    </div>
                                    <div class="ats-form-group mb-4">
                                        <label class="ats-form-label">G Default</label>
                                        <select class="form-select ats-form-input team-tendency-gtendy" data-team-id="${teamId}">
                                            <option value="">-- Select G --</option>
                                            <option value="G1" ${gtendy === 'G1' ? 'selected' : ''}>G1</option>
                                            <option value="G2" ${gtendy === 'G2' ? 'selected' : ''}>G2</option>
                                            <option value="G3" ${gtendy === 'G3' ? 'selected' : ''}>G3</option>
                                        </select>
                                    </div>
                                    
                                    <div class="ats-divider"></div>
                                    
                                    <!-- Tendencies Data Table -->
                                    <div class="ats-subsection-title mb-3">
                                        <i class="fas fa-list-ul me-2 text-primary"></i>Tendencies Data
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-sm">
                                            <thead class="table-light">
                                                <tr>
                                                    <th style="width: 30%;">Description</th>
                                                    <th style="width: 23.33%;">G1</th>
                                                    <th style="width: 23.33%;">G2</th>
                                                    <th style="width: 23.33%;">G3</th>
                                                </tr>
                                            </thead>
                                            <tbody class="team-tendency-tbody" data-team-id="${teamId}">
                                                ${tendencyRowsHTML}
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });
        
        $('#tendency-pane #allTeamsTendencyAccordion').html(accordionHTML);
        
        // Only show if we're on the Tendency tab (the tab switching handler will manage visibility)
        // But we'll show it here as a fallback if the Tendency tab is active
        if ($('#tendency-tab').hasClass('active')) {
            $('#tendency-pane #allTeamsTendencyAccordion').show();
        }
        
        // Set selected image values and show previews
        teams.forEach(function(team) {
            const teamId = team.team_id || team.nfl4s_id;
            const gdata = team.gdata || { g1: [], g2: [], g3: [] };
            
            const maxRows = Math.max(
                gdata.g1 ? gdata.g1.length : 0,
                gdata.g2 ? gdata.g2.length : 0,
                gdata.g3 ? gdata.g3.length : 0,
                4
            );
            
            for (let i = 0; i < maxRows; i++) {
                const g1Item = gdata.g1 && gdata.g1[i] ? gdata.g1[i] : {image_url: ''};
                const g2Item = gdata.g2 && gdata.g2[i] ? gdata.g2[i] : {image_url: ''};
                const g3Item = gdata.g3 && gdata.g3[i] ? gdata.g3[i] : {image_url: ''};
                
                // Set selected image values
                $(`select.team-tendency-image[data-team-id="${teamId}"][data-row="${i}"][data-group="g1"]`).val(g1Item.image_url || '');
                $(`select.team-tendency-image[data-team-id="${teamId}"][data-row="${i}"][data-group="g2"]`).val(g2Item.image_url || '');
                $(`select.team-tendency-image[data-team-id="${teamId}"][data-row="${i}"][data-group="g3"]`).val(g3Item.image_url || '');
                
                // Show preview images
                if (g1Item.image_url) {
                    $(`.team-tendency-preview-img[data-team-id="${teamId}"][data-row="${i}"][data-group="g1"]`).attr('src', baseUrl + '/img/adds/' + g1Item.image_url).show();
                }
                if (g2Item.image_url) {
                    $(`.team-tendency-preview-img[data-team-id="${teamId}"][data-row="${i}"][data-group="g2"]`).attr('src', baseUrl + '/img/adds/' + g2Item.image_url).show();
                }
                if (g3Item.image_url) {
                    $(`.team-tendency-preview-img[data-team-id="${teamId}"][data-row="${i}"][data-group="g3"]`).attr('src', baseUrl + '/img/adds/' + g3Item.image_url).show();
                }
            }
        });
        
        // Image preview handler for tendency images
        $('.team-tendency-image').off('change').on('change', function() {
            const teamId = $(this).data('team-id');
            const row = $(this).data('row');
            const group = $(this).data('group');
            const selectedValue = $(this).val();
            const previewImg = $(`.team-tendency-preview-img[data-team-id="${teamId}"][data-row="${row}"][data-group="${group}"]`);
            
            if (selectedValue) {
                previewImg.attr('src', baseUrl + '/img/adds/' + selectedValue).show();
            } else {
                previewImg.hide();
            }
        });
    }
    
    // Function to save all teams data
    function saveAllTeamsData() {
        const saveBtn = $('#saveBoxesBtn');
        const originalText = saveBtn.html();
        saveBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');
        
        // Collect data for all teams
        const allTeamsData = {};
        
        $('.team-id-field').each(function() {
            const teamId = $(this).val();
            if (!teamId) return;
            
            // Get nfl4s_id from the accordion item (stored as data attribute)
            const accordionItem = $(this).closest('.accordion-item');
            const nfl4sId = accordionItem.find('.team-nfl4s-id').val() || teamId;
            
            // Collect tendency data
            const gtendy = $(`.team-tendency-gtendy[data-team-id="${teamId}"]`).val() || '';
            const gdata = {
                g1: [],
                g2: [],
                g3: []
            };
            
            // Collect tendency rows for this team
            const tendencyRows = $(`.team-tendency-tbody[data-team-id="${teamId}"] tr`);
            tendencyRows.each(function(index) {
                const row = $(this);
                const desc1 = row.find(`.team-tendency-desc-1[data-team-id="${teamId}"][data-row="${index}"]`).val() || '';
                const desc2 = row.find(`.team-tendency-desc-2[data-team-id="${teamId}"][data-row="${index}"]`).val() || '';
                let description = '';
                if (desc1 && desc2) {
                    description = desc1 + '<br>' + desc2;
                } else if (desc1) {
                    description = desc1;
                } else if (desc2) {
                    description = desc2;
                }
                
                const isActive = row.find(`.team-tendency-active[data-team-id="${teamId}"][data-row="${index}"]`).is(':checked');
                const sequence = index === 0 ? '1st' : (index === 1 ? '2nd' : (index === 2 ? '3rd' : '4th'));
                
                const g1Img = row.find(`select.team-tendency-image[data-team-id="${teamId}"][data-row="${index}"][data-group="g1"]`).val() || '';
                const g2Img = row.find(`select.team-tendency-image[data-team-id="${teamId}"][data-row="${index}"][data-group="g2"]`).val() || '';
                const g3Img = row.find(`select.team-tendency-image[data-team-id="${teamId}"][data-row="${index}"][data-group="g3"]`).val() || '';
                
                gdata.g1.push({
                    sequence: sequence,
                    description: description,
                    image_url: g1Img,
                    active: isActive
                });
                gdata.g2.push({
                    sequence: sequence,
                    description: description,
                    image_url: g2Img,
                    active: isActive
                });
                gdata.g3.push({
                    sequence: sequence,
                    description: description,
                    image_url: g3Img,
                    active: isActive
                });
            });
            
            const teamData = {
                rushing_stats: {
                    home_rush: $(`.team-rushing-home-rush[data-team-id="${teamId}"]`).val() || '',
                    home_oypr: $(`.team-rushing-home-oypr[data-team-id="${teamId}"]`).val() || '',
                    home_pass: $(`.team-rushing-home-pass[data-team-id="${teamId}"]`).val() || '',
                    year_record: $(`.team-rushing-year-record[data-team-id="${teamId}"]`).val() || '',
                    away_rush: $(`.team-rushing-away-rush[data-team-id="${teamId}"]`).val() || '',
                    away_dypr: $(`.team-rushing-away-dypr[data-team-id="${teamId}"]`).val() || '',
                    away_pass: $(`.team-rushing-away-pass[data-team-id="${teamId}"]`).val() || ''
                },
                q3: {
                    title: $(`.team-q3-title[data-team-id="${teamId}"]`).val() || 'Q3 • ATS RESULTS GAMES 9-12 • 2022',
                    home: $(`.team-q3-home[data-team-id="${teamId}"]`).val() || '',
                    away: $(`.team-q3-away[data-team-id="${teamId}"]`).val() || '',
                    favs: $(`.team-q3-favs[data-team-id="${teamId}"]`).val() || '',
                    dogs: $(`.team-q3-dogs[data-team-id="${teamId}"]`).val() || ''
                },
                all_foes: {
                    home: $(`.team-all-home[data-team-id="${teamId}"]`).val() || '',
                    h_fav: $(`.team-all-h-fav[data-team-id="${teamId}"]`).val() || '',
                    h_dog: $(`.team-all-h-dog[data-team-id="${teamId}"]`).val() || '',
                    h_conf: $(`.team-all-h-conf[data-team-id="${teamId}"]`).val() || '',
                    away: $(`.team-all-away[data-team-id="${teamId}"]`).val() || '',
                    a_fav: $(`.team-all-a-fav[data-team-id="${teamId}"]`).val() || '',
                    a_dog: $(`.team-all-a-dog[data-team-id="${teamId}"]`).val() || '',
                    a_conf: $(`.team-all-a-conf[data-team-id="${teamId}"]`).val() || '',
                    hm_off_away: $(`.team-all-hm-off-away[data-team-id="${teamId}"]`).val() || '',
                    second_bb_home: $(`.team-all-2nd-bb-home[data-team-id="${teamId}"]`).val() || '',
                    aw_off_home: $(`.team-all-aw-off-home[data-team-id="${teamId}"]`).val() || '',
                    second_bb_away: $(`.team-all-2nd-bb-away[data-team-id="${teamId}"]`).val() || ''
                },
                division_data: {
                    h_favs: $(`.team-div-h-favs[data-team-id="${teamId}"]`).val() || '',
                    h_dogs: $(`.team-div-h-dogs[data-team-id="${teamId}"]`).val() || '',
                    h_vrvg: $(`.team-div-h-vrvg[data-team-id="${teamId}"]`).val() || '',
                    a_favs: $(`.team-div-a-favs[data-team-id="${teamId}"]`).val() || '',
                    a_dogs: $(`.team-div-a-dogs[data-team-id="${teamId}"]`).val() || '',
                    a_wrvg: $(`.team-div-a-wrvg[data-team-id="${teamId}"]`).val() || '',
                    before_div: $(`.team-div-before-div[data-team-id="${teamId}"]`).val() || '',
                    second_bb_div: $(`.team-div-2nd-bb-div[data-team-id="${teamId}"]`).val() || '',
                    after_div: $(`.team-div-after-div[data-team-id="${teamId}"]`).val() || ''
                },
                gtendy: gtendy,
                gdata: gdata
            };
            
            allTeamsData[nfl4sId] = teamData;
        });
        
        // Save all teams - send as JSON to avoid max_input_vars limit
        $.ajax({
            url: '{{ route("nfl4.saveAllBoxes") }}',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({
                _token: '{{ csrf_token() }}',
                teams_data: allTeamsData
            }),
            success: function(response) {
                saveBtn.prop('disabled', false).html(originalText);
                
                if (response.success) {
                    Swal.fire({
                        title: 'Success!',
                        text: 'All teams data saved successfully!',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    });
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
                
                let errorMessage = 'Failed to save data.';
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
    }
    
    // Function to populate tendency table
    function populateTendencyTable(gdata) {
        const tbody = $('#tendency_tbody');
        tbody.empty();
        
        // Ensure we have at least 4 rows (NFL uses 4 items per group)
        const maxRows = Math.max(
            gdata.g1 ? gdata.g1.length : 0,
            gdata.g2 ? gdata.g2.length : 0,
            gdata.g3 ? gdata.g3.length : 0,
            4
        );
        
        for (let i = 0; i < maxRows; i++) {
            const g1Item = gdata.g1 && gdata.g1[i] ? gdata.g1[i] : {sequence: '', description: '', image_url: '', active: false};
            const g2Item = gdata.g2 && gdata.g2[i] ? gdata.g2[i] : {sequence: '', description: '', image_url: '', active: false};
            const g3Item = gdata.g3 && gdata.g3[i] ? gdata.g3[i] : {sequence: '', description: '', image_url: '', active: false};
            
            // Parse description (may contain <br>)
            const desc1 = g1Item.description ? g1Item.description.split('<br>')[0] : '';
            const desc2 = g1Item.description && g1Item.description.includes('<br>') ? g1Item.description.split('<br>')[1] : '';
            
            const row = `
                <tr>
                    <td>
                        <input type="text" class="form-control form-control-sm tendency-desc-1" data-row="${i}" placeholder="Description 1" value="${desc1 || ''}">
                        <input type="text" class="form-control form-control-sm mt-1 tendency-desc-2" data-row="${i}" placeholder="Description 2" value="${desc2 || ''}">
                    </td>
                    <td>
                        <div class="d-flex align-items-center">
                            <select class="form-select form-select-sm tendency-image" data-row="${i}" data-group="g1">
                                <option value="">-- Select Image --</option>
                                ${imageOptionsHtml}
                            </select>
                            <input type="checkbox" class="form-check-input ms-2 tendency-active" data-row="${i}" ${g1Item.active ? 'checked' : ''}>
                        </div>
                        <img src="" class="tendency-preview-img mt-1" data-row="${i}" data-group="g1" style="max-width: 100px; display: none;">
                    </td>
                    <td>
                        <div class="d-flex align-items-center">
                            <select class="form-select form-select-sm tendency-image" data-row="${i}" data-group="g2">
                                <option value="">-- Select Image --</option>
                                ${imageOptionsHtml}
                            </select>
                            <input type="checkbox" class="form-check-input ms-2 tendency-active" data-row="${i}" ${g2Item.active ? 'checked' : ''}>
                        </div>
                        <img src="" class="tendency-preview-img mt-1" data-row="${i}" data-group="g2" style="max-width: 100px; display: none;">
                    </td>
                    <td>
                        <div class="d-flex align-items-center">
                            <select class="form-select form-select-sm tendency-image" data-row="${i}" data-group="g3">
                                <option value="">-- Select Image --</option>
                                ${imageOptionsHtml}
                            </select>
                            <input type="checkbox" class="form-check-input ms-2 tendency-active" data-row="${i}" ${g3Item.active ? 'checked' : ''}>
                        </div>
                        <img src="" class="tendency-preview-img mt-1" data-row="${i}" data-group="g3" style="max-width: 100px; display: none;">
                    </td>
                </tr>
            `;
            tbody.append(row);
            
            // Set selected image values
            $(`select.tendency-image[data-row="${i}"][data-group="g1"]`).val(g1Item.image_url || '');
            $(`select.tendency-image[data-row="${i}"][data-group="g2"]`).val(g2Item.image_url || '');
            $(`select.tendency-image[data-row="${i}"][data-group="g3"]`).val(g3Item.image_url || '');
            
            // Show preview images
            if (g1Item.image_url) {
                $(`.tendency-preview-img[data-row="${i}"][data-group="g1"]`).attr('src', '{{ url("/") }}/img/adds/' + g1Item.image_url).show();
            }
            if (g2Item.image_url) {
                $(`.tendency-preview-img[data-row="${i}"][data-group="g2"]`).attr('src', '{{ url("/") }}/img/adds/' + g2Item.image_url).show();
            }
            if (g3Item.image_url) {
                $(`.tendency-preview-img[data-row="${i}"][data-group="g3"]`).attr('src', '{{ url("/") }}/img/adds/' + g3Item.image_url).show();
            }
        }
        
        // Image preview handler
        $('.tendency-image').off('change').on('change', function() {
            const row = $(this).data('row');
            const group = $(this).data('group');
            const selectedValue = $(this).val();
            const previewImg = $(`.tendency-preview-img[data-row="${row}"][data-group="${group}"]`);
            
            if (selectedValue) {
                previewImg.attr('src', '{{ url("/") }}/img/adds/' + selectedValue).show();
            } else {
                previewImg.hide();
            }
        });
    }
    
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
        
        // Check if we're in "all teams" mode (check team ID instead of accordion visibility)
        const isAllTeamsMode = teamId === 'all';
        
        if (isAllTeamsMode) {
            saveAllTeamsData();
            return;
        }
        
        const formData = {
            all_foes: {
                home: $('#all_home').val(),
                h_fav: $('#all_h_fav').val(),
                h_dog: $('#all_h_dog').val(),
                h_conf: $('#all_h_conf').val(),
                away: $('#all_away').val(),
                a_fav: $('#all_a_fav').val(),
                a_dog: $('#all_a_dog').val(),
                a_conf: $('#all_a_conf').val(),
                hm_off_away: $('#all_hm_off_away').val(),
                second_bb_home: $('#all_2nd_bb_home').val(),
                aw_off_home: $('#all_aw_off_home').val(),
                second_bb_away: $('#all_2nd_bb_away').val()
            },
            division_data: {
                h_favs: $('#div_h_favs').val(),
                h_dogs: $('#div_h_dogs').val(),
                h_vrvg: $('#div_h_vrvg').val(),
                a_favs: $('#div_a_favs').val(),
                a_dogs: $('#div_a_dogs').val(),
                a_wrvg: $('#div_a_wrvg').val(),
                before_div: $('#div_before_div').val(),
                second_bb_div: $('#div_2nd_bb_div').val(),
                after_div: $('#div_after_div').val()
            },
            q3: {
                title: $('#q3_title').val(),
                home: $('#q3_home').val(),
                away: $('#q3_away').val(),
                favs: $('#q3_favs').val(),
                dogs: $('#q3_dogs').val()
            },
            rushing_stats: {
                home_rush: $('#rushing_home_rush').val(),
                home_oypr: $('#rushing_home_oypr').val(),
                home_pass: $('#rushing_home_pass').val(),
                year_record: $('#rushing_year_record').val(),
                away_rush: $('#rushing_away_rush').val(),
                away_dypr: $('#rushing_away_dypr').val(),
                away_pass: $('#rushing_away_pass').val()
            },
            gtendy: $('#tendency_gtendy').val() || '',
            gdata: {
                g1: [],
                g2: [],
                g3: []
            }
        };
        
        // Collect tendency data
        const tendencyRows = $('#tendency_tbody tr');
        tendencyRows.each(function(index) {
            const row = $(this);
            const desc1 = row.find(`.tendency-desc-1[data-row="${index}"]`).val() || '';
            const desc2 = row.find(`.tendency-desc-2[data-row="${index}"]`).val() || '';
            let description = '';
            if (desc1 && desc2) {
                description = desc1 + '<br>' + desc2;
            } else if (desc1) {
                description = desc1;
            } else if (desc2) {
                description = desc2;
            }
            
            const isActive = row.find(`.tendency-active[data-row="${index}"]`).is(':checked');
            const sequence = index === 0 ? '1st' : (index === 1 ? '2nd' : (index === 2 ? '3rd' : '4th'));
            
            const g1Img = row.find(`select.tendency-image[data-row="${index}"][data-group="g1"]`).val() || '';
            const g2Img = row.find(`select.tendency-image[data-row="${index}"][data-group="g2"]`).val() || '';
            const g3Img = row.find(`select.tendency-image[data-row="${index}"][data-group="g3"]`).val() || '';
            
            formData.gdata.g1.push({
                sequence: sequence,
                description: description,
                image_url: g1Img,
                active: isActive
            });
            formData.gdata.g2.push({
                sequence: sequence,
                description: description,
                image_url: g2Img,
                active: isActive
            });
            formData.gdata.g3.push({
                sequence: sequence,
                description: description,
                image_url: g3Img,
                active: isActive
            });
        });
        
        // Show loading
        const saveBtn = $(this);
        const originalText = saveBtn.html();
        saveBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');
        
        $.ajax({
            url: '{{ route("nfl4.saveBoxes", ":id") }}'.replace(':id', teamId),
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
                
                let errorMessage = 'Failed to save data.';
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

</script>

<!-- Boxes Modal -->
<div class="modal fade" id="boxesModal" tabindex="-1" aria-labelledby="boxesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" style="max-width: 95%; width: 95%; height: 95vh; max-height: 95vh; margin: 2.5vh auto;">
        <div class="modal-content shadow-lg border-0" style="height: 100%; display: flex; flex-direction: column;">
            <div class="modal-header bg-gradient-primary text-white border-0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); flex-shrink: 0;">
                <div class="d-flex align-items-center">
                    <i class="fas fa-chart-line me-2 fs-5"></i>
                    <h5 class="modal-title mb-0 fw-bold" id="boxesModalLabel">Edit ATS Results</h5>
                    <span class="badge bg-light text-dark ms-3" id="boxes_team_name_badge"></span>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body bg-light" style="flex: 1; overflow-y: auto; position: relative; min-height: 0; padding-top: 0px;">
                <input type="hidden" id="boxes_team_id" value="">
                
                <!-- Loading Overlay with Skeleton Cards -->
                <div id="boxesModalLoading" class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(255, 255, 255, 0.95); z-index: 1050; display: none !important; padding: 1.5rem; overflow-y: auto;">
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
                    
                    <!-- Skeleton for DIVISION DATA Section -->
                    <div class="card mb-3" style="border: none; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                        <div style="height: 50px; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 12px 12px 0 0; opacity: 0.7;"></div>
                        <div style="padding: 1.5rem;">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="skeleton-card mb-3" style="height: 20px; width: 40%; border-radius: 4px;"></div>
                                    <div class="skeleton-card mb-3" style="height: 38px; border-radius: 6px;"></div>
                                    <div class="skeleton-card mb-3" style="height: 38px; border-radius: 6px;"></div>
                                    <div class="skeleton-card mb-3" style="height: 38px; border-radius: 6px;"></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="skeleton-card mb-3" style="height: 20px; width: 40%; border-radius: 4px;"></div>
                                    <div class="skeleton-card mb-3" style="height: 38px; border-radius: 6px;"></div>
                                    <div class="skeleton-card mb-3" style="height: 38px; border-radius: 6px;"></div>
                                    <div class="skeleton-card mb-3" style="height: 38px; border-radius: 6px;"></div>
                                </div>
                            </div>
                            <div style="height: 1px; background: #dee2e6; margin: 1.5rem 0;"></div>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="skeleton-card mb-2" style="height: 16px; width: 60%; border-radius: 4px;"></div>
                                    <div class="skeleton-card" style="height: 38px; border-radius: 6px;"></div>
                                </div>
                                <div class="col-md-4">
                                    <div class="skeleton-card mb-2" style="height: 16px; width: 60%; border-radius: 4px;"></div>
                                    <div class="skeleton-card" style="height: 38px; border-radius: 6px;"></div>
                                </div>
                                <div class="col-md-4">
                                    <div class="skeleton-card mb-2" style="height: 16px; width: 60%; border-radius: 4px;"></div>
                                    <div class="skeleton-card" style="height: 38px; border-radius: 6px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Skeleton for Q3 Section -->
                    <div class="card mb-3" style="border: none; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                        <div style="height: 50px; background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); border-radius: 12px 12px 0 0; opacity: 0.7;"></div>
                        <div style="padding: 1.5rem;">
                            <div class="skeleton-card mb-3" style="height: 20px; width: 50%; border-radius: 4px;"></div>
                            <div class="row g-3">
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

                <style>
                    #boxesModalTabs {
                        position: sticky;
                        top: 0;
                        z-index: 1000;
                        background-color: #fff;
                        padding-top: 10px;
                        padding-bottom: 10px;
                        margin-bottom: 15px !important;
                        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                    }
                </style>

                <!-- Tabs Navigation -->
                <ul class="nav nav-tabs mb-3" id="boxesModalTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="stats-tab" data-bs-toggle="tab" data-bs-target="#stats-pane" type="button" role="tab" aria-controls="stats-pane" aria-selected="true">
                            <i class="fas fa-chart-bar me-2"></i>Stats & Results
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tendency-tab" data-bs-toggle="tab" data-bs-target="#tendency-pane" type="button" role="tab" aria-controls="tendency-pane" aria-selected="false">
                            <i class="fas fa-edit me-2"></i>Tendency
                        </button>
                    </li>
                </ul>

                <!-- Tabs Content -->
                <div class="tab-content" id="boxesModalTabsContent" style="flex: 1; min-height: 0; display: flex; flex-direction: column; position: relative;">
                    <!-- Tab 1: Stats & Results -->
                    <div class="tab-pane fade show active" id="stats-pane" role="tabpanel" aria-labelledby="stats-tab" style="height: 100%; flex-direction: column; overflow-y: auto;">
                        <!-- All Teams Accordion Container -->
                        <div class="accordion" id="allTeamsAccordion" style="padding: 0; display: none;">
                            <!-- Teams will be dynamically added here -->
                        </div>
                        
                        <!-- Single Team Content (shown when editing individual team) -->
                        <div id="singleTeamContent" style="display: block;">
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

                    <!-- Q3 Section -->
                    <div class="card ats-section-card">
                    <div class="ats-section-header text-white" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                        <i class="fas fa-calendar-alt me-2"></i>
                        <span id="q3_title_display">Q3 • ATS RESULTS GAMES 9-12 • 2022</span>
                    </div>
                    <div class="ats-section-body">
                        <div class="ats-form-group mb-3">
                            <label class="ats-form-label">Section Title</label>
                            <input type="text" class="form-control ats-form-input" id="q3_title" value="Q3 • ATS RESULTS GAMES 9-12 • 2022">
                            <small class="text-muted">This text will appear as the section header</small>
                        </div>
                        <div class="ats-stats-grid">
                            <div class="ats-form-group">
                                <label class="ats-form-label">HOME</label>
                                <input type="text" class="form-control ats-form-input" id="q3_home">
                            </div>
                            <div class="ats-form-group">
                                <label class="ats-form-label">AWAY</label>
                                <input type="text" class="form-control ats-form-input" id="q3_away">
                            </div>
                            <div class="ats-form-group">
                                <label class="ats-form-label">FAVS</label>
                                <input type="text" class="form-control ats-form-input" id="q3_favs">
                            </div>
                            <div class="ats-form-group">
                                <label class="ats-form-label">DOGS</label>
                                <input type="text" class="form-control ats-form-input" id="q3_dogs">
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- ALL FOES Section -->
                <div class="card ats-section-card">
                    <div class="ats-section-header text-white" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                        <i class="fas fa-globe me-2"></i>
                        ATS RESULTS vs ALL FOES SINCE 2021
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
                                    <label class="ats-form-label">H Conf</label>
                                    <input type="text" class="form-control ats-form-input" id="all_h_conf">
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
                                    <label class="ats-form-label">A Conf</label>
                                    <input type="text" class="form-control ats-form-input" id="all_a_conf">
                                </div>
                            </div>
                        </div>
                        <div class="ats-divider"></div>
                        <div class="ats-stats-grid">
                            <div class="ats-form-group">
                                <label class="ats-form-label">Hm off Away</label>
                                <input type="text" class="form-control ats-form-input" id="all_hm_off_away">
                            </div>
                            <div class="ats-form-group">
                                <label class="ats-form-label">2nd BB Home</label>
                                <input type="text" class="form-control ats-form-input" id="all_2nd_bb_home">
                            </div>
                            <div class="ats-form-group">
                                <label class="ats-form-label">Aw off Home</label>
                                <input type="text" class="form-control ats-form-input" id="all_aw_off_home">
                            </div>
                            <div class="ats-form-group">
                                <label class="ats-form-label">2nd BB Away</label>
                                <input type="text" class="form-control ats-form-input" id="all_2nd_bb_away">
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- DIVISION DATA Section -->
                <div class="card ats-section-card">
                    <div class="ats-section-header text-white" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                        <i class="fas fa-shield-alt me-2"></i>
                        DIVISION DATA SINCE 2021
                    </div>
                    <div class="ats-section-body">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="ats-subsection-title">
                                    <i class="fas fa-home me-2 text-primary"></i>Home Section
                                </div>
                                <div class="ats-form-group">
                                    <label class="ats-form-label">H Favs</label>
                                    <input type="text" class="form-control ats-form-input" id="div_h_favs">
                                </div>
                                <div class="ats-form-group">
                                    <label class="ats-form-label">H Dogs</label>
                                    <input type="text" class="form-control ats-form-input" id="div_h_dogs">
                                </div>
                                <div class="ats-form-group">
                                    <label class="ats-form-label">H vRvg</label>
                                    <input type="text" class="form-control ats-form-input" id="div_h_vrvg">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="ats-subsection-title">
                                    <i class="fas fa-plane me-2 text-info"></i>Away Section
                                </div>
                                <div class="ats-form-group">
                                    <label class="ats-form-label">A Favs</label>
                                    <input type="text" class="form-control ats-form-input" id="div_a_favs">
                                </div>
                                <div class="ats-form-group">
                                    <label class="ats-form-label">A Dogs</label>
                                    <input type="text" class="form-control ats-form-input" id="div_a_dogs">
                                </div>
                                <div class="ats-form-group">
                                    <label class="ats-form-label">A wRvg</label>
                                    <input type="text" class="form-control ats-form-input" id="div_a_wrvg">
                                </div>
                            </div>
                        </div>
                        <div class="ats-divider"></div>
                        <div class="ats-stats-grid">
                            <div class="ats-form-group">
                                <label class="ats-form-label">Before Div</label>
                                <input type="text" class="form-control ats-form-input" id="div_before_div">
                            </div>
                            <div class="ats-form-group">
                                <label class="ats-form-label">2nd BB Div</label>
                                <input type="text" class="form-control ats-form-input" id="div_2nd_bb_div">
                            </div>
                            <div class="ats-form-group">
                                <label class="ats-form-label">After Div</label>
                                <input type="text" class="form-control ats-form-input" id="div_after_div">
                            </div>
                        </div>
                    </div>
                </div>
                        </div>
                        <!-- End of Single Team Content -->
                    </div>
                    <!-- End of Tab 1: Stats & Results -->
                    
                    <!-- Tab 2: Tendency -->
                    <div class="tab-pane fade" id="tendency-pane" role="tabpanel" aria-labelledby="tendency-tab" style="height: 100%; flex-direction: column; overflow-y: auto; display: none;">
                        <!-- All Teams Accordion Container for Tendency -->
                        <div class="accordion" id="allTeamsTendencyAccordion" style="padding: 0; display: none;">
                            <!-- Teams will be dynamically added here -->
                        </div>
                        
                        <!-- Single Team Content (shown when editing individual team) -->
                        <div id="singleTeamTendencyContent" style="display: block;">
                            <!-- TENDENCY Section -->
                            <div class="card ats-section-card">
                                <div class="ats-section-header text-white" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                                    <i class="fas fa-edit me-2"></i>
                                    TENDENCY
            </div>
                                <div class="ats-section-body">
                                    <!-- G Default Selection -->
                                    <div class="ats-subsection-title mb-3">
                                        <i class="fas fa-cog me-2 text-primary"></i>G Default Selection
                                    </div>
                                    <div class="ats-form-group mb-4">
                                        <label class="ats-form-label">G Default</label>
                                        <select class="form-select ats-form-input" id="tendency_gtendy">
                                            <option value="">-- Select G --</option>
                                            <option value="G1">G1</option>
                                            <option value="G2">G2</option>
                                            <option value="G3">G3</option>
                                        </select>
                                    </div>
                                    
                                    <div class="ats-divider"></div>
                                    
                                    <!-- Tendencies Data Table -->
                                    <div class="ats-subsection-title mb-3">
                                        <i class="fas fa-list-ul me-2 text-primary"></i>Tendencies Data
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-sm">
                                            <thead class="table-light">
                                                <tr>
                                                    <th style="width: 30%;">Description</th>
                                                    <th style="width: 23.33%;">G1</th>
                                                    <th style="width: 23.33%;">G2</th>
                                                    <th style="width: 23.33%;">G3</th>
                                                </tr>
                                            </thead>
                                            <tbody id="tendency_tbody">
                                                <!-- Rows will be added dynamically -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End of Single Team Tendency Content -->
                    </div>
                    <!-- End of Tab 2: Tendency -->
                </div>
                <!-- End of Tabs Content -->
                
            </div>
            <div class="modal-footer bg-white border-top border-2" style="flex-shrink: 0;">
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