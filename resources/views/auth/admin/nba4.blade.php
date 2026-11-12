@extends('auth.layouts')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />



<link href="https://cdn.datatables.net/2.0.4/css/dataTables.dataTables.css" rel="stylesheet">
<link href="https://cdn.datatables.net/responsive/3.0.2/css/responsive.dataTables.css" rel="stylesheet">
@include('auth.admin.four-core.partials.styles')

@include('auth.partials.admin-page-header', [
    'title' => 'NBA 4 Core',
    'crumbs' => [
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'NBA 4 Core'],
    ],
])

<div class="container-fluid fc4-page fc4-wrap px-3 px-md-4">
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
                  <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-nba-stats-tab" data-bs-toggle="pill" data-bs-target="#pills-nba-stats" type="button" role="tab" aria-controls="pills-nba-stats" aria-selected="false">Stats &amp; Results</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-nba-dow-tab" data-bs-toggle="pill" data-bs-target="#pills-nba-dow" type="button" role="tab" aria-controls="pills-nba-dow" aria-selected="false">Day Of Week</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-nba-sched-tab" data-bs-toggle="pill" data-bs-target="#pills-nba-sched" type="button" role="tab" aria-controls="pills-nba-sched" aria-selected="false">Scheduled Games</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-nba-tend-tab" data-bs-toggle="pill" data-bs-target="#pills-nba-tend" type="button" role="tab" aria-controls="pills-nba-tend" aria-selected="false">Tendency</button>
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
                                          <button type="button" class="btn btn-dark me-2 btn-reverse-all-play-on" title="2nd half regression: what's good we Play against, what's bad we Play on. Press again to put it back.">
                                              <i class="fas fa-exchange-alt me-2"></i>Reverse All Play On
                                          </button>
                                          <button type="button" class="btn btn-success me-2" id="btnBoxesAll">
                                              <i class="fas fa-box me-2"></i>Boxes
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
                                                                <td colspan="14" style="background-color: #f1f1f1; font-weight: bold; text-align: center;">
                                                                    {{ $division }}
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
                                                                <th>Play On</th>
                                                                <th>Series</th>
                                                                <th>Status</th>
                                                                <th>Actions</th>
                                                            </tr>
                                                
                                                            <!-- Team Rows -->
                                                            @foreach ($chunk as $team)
                                                                <tr data-id="{{ $team->nba4s_id }}">
                                                                    <td>
                                                                        <input type="checkbox" class="active-checkbox" data-id="{{ $team->nba4s_id }}" {{ $team->Active == 'yes' ? 'checked' : '' }} style="transform: scale(1.5);">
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
                                                                    <td>
                                                                        <div class="foe-container" style="display: flex; align-items: center; gap: 10px;">
                                                                            <select class="form-select foe-select" data-id="{{ $team->nba4s_id }}" data-column="foe" style="flex: 1;">
                                                                                <option value="">Select Opponent</option>
                                                                                @foreach ($allTeamsWithNba4 as $opponent)
                                                                                    <option value="{{ $opponent->id }}" data-logo="{{ asset($opponent->logo) }}" {{ (isset($team->foe) && $team->foe == $opponent->id) ? 'selected' : '' }}>
                                                                                        {{ $opponent->team_name }}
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
                                                                    <td contenteditable="true" class="editable" data-column="home">{{ $team->home }}</td>
                                                                    <td contenteditable="true" class="editable" data-column="favs">{{ $team->favs }}</td>
                                                                    <td contenteditable="true" class="editable" data-column="day">{{ $team->day }}</td>
                                                                    <td contenteditable="true" class="editable" data-column="away">{{ $team->away }}</td>
                                                                    <td contenteditable="true" class="editable" data-column="dogs">{{ $team->dogs }}</td>
                                                                    <td>
                                                                        <div class="foe-container" style="display: flex; align-items: center; gap: 10px;">
                                                                            <button type="button" class="btn btn-sm btn-outline-dark btn-reverse-play-on" data-id="{{ $team->nba4s_id }}" title="Reverse this row's Play On">
                                                                                <i class="fas fa-exchange-alt"></i>
                                                                            </button>
                                                                            <select class="form-select foe-play-select" data-id="{{ $team->nba4s_id }}" data-column="foe_play" style="flex: 1;">
                                                                                <option value="">Select Opponent</option>
                                                                                @foreach ($allTeamsWithNba4 as $opponent)
                                                                                    <option value="{{ $opponent->id }}" data-logo="{{ asset($opponent->logo) }}" {{ (isset($team->foe_play) && $team->foe_play == $opponent->id) ? 'selected' : '' }}>
                                                                                        {{ $opponent->team_name }}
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
                                                                    <td>
                                                                        <select class="form-select series-select" data-id="{{ $team->nba4s_id }}" data-column="series">
                                                                            <option value="">Select Series</option>
                                                                            <option value="Series 5" {{ $team->series == 'Series 5' ? 'selected' : '' }}>Series 5</option>
                                                                            <option value="Series 4" {{ $team->series == 'Series 4' ? 'selected' : '' }}>Series 4</option>
                                                                        </select>
                                                                    </td>
                                                                    <td>
                                                                        <select class="form-select status-select" data-id="{{ $team->nba4s_id }}" data-column="status">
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
                                                                    <td colspan="14" style="background-color: #f1f1f1; font-weight: bold; text-align: center;">
                                                                        {{ $division }}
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
                                                                    <th>Play On</th>
                                                                    <th>Series</th>
                                                                    <th>Status</th>
                                                                    <th>Actions</th>
                                                                </tr>
                                                    
                                                                <!-- Team Rows -->
                                                                @foreach ($chunk as $team)
                                                                    <tr data-id="{{ $team->nba4s_id }}">
                                                                        <td>
                                                                            <input type="checkbox" disabled class="active-checkbox" data-id="{{ $team->nba4s_id }}" {{ $team->Active == 'yes' ? 'checked' : '' }} style="transform: scale(1.5);">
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
                                                                        <td>
                                                                            <div class="foe-container" style="display: flex; align-items: center; gap: 10px;">
                                                                                <select class="form-select foe-select" data-id="{{ $team->nba4s_id }}" data-column="foe" disabled style="flex: 1;">
                                                                                    <option value="">Select Opponent</option>
                                                                                    @foreach ($allTeamsWithNba4 as $opponent)
                                                                                        <option value="{{ $opponent->id }}" data-logo="{{ asset($opponent->logo) }}" {{ (isset($team->foe) && $team->foe == $opponent->id) ? 'selected' : '' }}>
                                                                                            {{ $opponent->team_name }}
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
                                                                        <td contenteditable="false" class="editable" data-column="home">{{ $team->home }}</td>
                                                                        <td contenteditable="false" class="editable" data-column="favs">{{ $team->favs }}</td>
                                                                        <td contenteditable="false" class="editable" data-column="day">{{ $team->day }}</td>
                                                                        <td contenteditable="false" class="editable" data-column="away">{{ $team->away }}</td>
                                                                        <td contenteditable="false" class="editable" data-column="dogs">{{ $team->dogs }}</td>
                                                                        <td>
                                                                            <div class="foe-container" style="display: flex; align-items: center; gap: 10px;">
                                                                                <select class="form-select foe-play-select" data-id="{{ $team->nba4s_id }}" data-column="foe_play" disabled style="flex: 1;">
                                                                                    <option value="">Select Opponent</option>
                                                                                    @foreach ($allTeamsWithNba4 as $opponent)
                                                                                        <option value="{{ $opponent->id }}" data-logo="{{ asset($opponent->logo) }}" {{ (isset($team->foe_play) && $team->foe_play == $opponent->id) ? 'selected' : '' }}>
                                                                                            {{ $opponent->team_name }}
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
                                                                        <td>
                                                                            <select class="form-select series-select" data-id="{{ $team->nba4s_id }}" data-column="series" disabled>
                                                                                <option value="">Select Series</option>
                                                                                <option value="Series 5" {{ $team->series == 'Series 5' ? 'selected' : '' }}>Series 5</option>
                                                                                <option value="Series 4" {{ $team->series == 'Series 4' ? 'selected' : '' }}>Series 4</option>
                                                                            </select>
                                                                        </td>
                                                                        <td>
                                                                            <select class="form-select status-select" data-id="{{ $team->nba4s_id }}" data-column="status" disabled>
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
                                                                    <td></td> <!-- Play On -->
                                                                    <td></td> <!-- Series -->
                                                                    <td></td> <!-- Status -->
                                                                    <td></td> <!-- Actions -->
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
                  <div class="tab-pane fade" id="pills-nba-stats" role="tabpanel" aria-labelledby="pills-nba-stats-tab">
                    <div class="main-card">
                      <div class="section-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <h5 class="section-title mb-0"><i class="fas fa-chart-bar"></i> Stats &amp; Results</h5>
                        <div class="tend-toolbar">
                          <input type="search" id="nbaStatsSearch" class="tend-search" placeholder="Filter teams…" autocomplete="off">
                          <span class="tend-count"><span id="nbaStatsShown">0</span> of <span id="nbaStatsTotal">0</span> teams</span>
                          <button type="button" class="btn btn-primary js-save-all-boxes" style="background:#0b2545;border:none;min-height:44px;"><i class="fas fa-save me-2"></i>Save Changes</button>
                        </div>
                      </div>
                      <div class="card-body p-3">
                        <div id="allTeamsAccordion" style="padding: 0;"></div>
                      </div>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="pills-nba-dow" role="tabpanel" aria-labelledby="pills-nba-dow-tab">
                    <div class="main-card">
                      <div class="section-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <h5 class="section-title mb-0"><i class="fas fa-calendar-day"></i> Day Of Week</h5>
                        <div class="tend-toolbar">
                          <input type="search" id="nbaDowSearch" class="tend-search" placeholder="Filter teams…" autocomplete="off">
                          <span class="tend-count"><span id="nbaDowShown">0</span> of <span id="nbaDowTotal">0</span> teams</span>
                          <button type="button" class="btn btn-primary js-save-all-boxes" style="background:#0b2545;border:none;min-height:44px;"><i class="fas fa-save me-2"></i>Save Changes</button>
                        </div>
                      </div>
                      <div class="card-body p-3">
                        <div id="allTeamsDayOfWeekAccordion" style="padding: 0;"></div>
                      </div>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="pills-nba-sched" role="tabpanel" aria-labelledby="pills-nba-sched-tab">
                    <div class="main-card">
                      <div class="section-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <h5 class="section-title mb-0"><i class="fas fa-calendar-check"></i> Scheduled Games</h5>
                        <div class="tend-toolbar">
                          <input type="search" id="nbaSchedSearch" class="tend-search" placeholder="Filter teams…" autocomplete="off">
                          <span class="tend-count"><span id="nbaSchedShown">0</span> of <span id="nbaSchedTotal">0</span> teams</span>
                          <button type="button" class="btn btn-primary js-save-all-boxes" style="background:#0b2545;border:none;min-height:44px;"><i class="fas fa-save me-2"></i>Save Changes</button>
                        </div>
                      </div>
                      <div class="card-body p-3">
                        <div id="allTeamsScheduledGamesAccordion" style="padding: 0;"></div>
                      </div>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="pills-nba-tend" role="tabpanel" aria-labelledby="pills-nba-tend-tab">
                    <div class="main-card">
                      <div class="section-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <h5 class="section-title mb-0"><i class="fas fa-edit"></i> Tendency</h5>
                        <div class="tend-toolbar">
                          <input type="search" id="nbaTendSearch" class="tend-search" placeholder="Filter teams…" autocomplete="off">
                          <span class="tend-count"><span id="nbaTendShown">0</span> of <span id="nbaTendTotal">0</span> teams</span>
                          <button type="button" class="btn btn-primary js-save-all-boxes" style="background:#0b2545;border:none;min-height:44px;"><i class="fas fa-save me-2"></i>Save Changes</button>
                        </div>
                      </div>
                      <div class="card-body p-3">
                        <div id="allTeamsTendencyAccordion" style="padding: 0;"></div>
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

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script src='https://cdn.jsdelivr.net/npm/jquery@3.7.0/dist/jquery.min.js'></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <!-- SortableJS for drag and drop -->
  <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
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
        var id = $(this).data('id'); // This is nba4s primary key (nba4s_id)
        var isActive = $(this).prop('checked') ? 'yes' : 'no'; // Determine whether active or not

        // Prepare data for saving
        var data = {
            id: id,
            column: 'Active', // Match DB column name and controller branch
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

// Reverse Play On - Marc's 2nd half regression.
//
// "so whats good - we Play against / so whats bad - we Play on". The server
// does the flip (own team <-> foe) because only it knows the row's team_id,
// which id space this board stores it in, and that nba4s carries a lane marker
// the other two boards do not. This just repaints the control from what came
// back. Pressing again puts the row back.
//
// The repaint has to tell Select2, which renders its own copy of the value - a
// bare .val() would leave the old team on screen until the next reload. The
// trigger is namespaced, as it is everywhere else on this page, so Select2
// redraws without waking the delegated 'change' handler above and firing a
// second, pointless save of the value the server just wrote.
function applyReversedPlayOn(rows) {
    $.each(rows, function (_, row) {
        // foe-play-select, not foe-select: on this board Play On is foe_play.
        var select = $('.foe-play-select[data-id="' + row.id + '"]').not('[disabled]');
        if (!select.length) {
            return;
        }

        select.val(row.foe === null ? '' : String(row.foe)).trigger('change.select2');

        var logoContainer = select.closest('.foe-container').find('.foe-play-logo');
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
        url: '{{ route("nba4.reversePlayOn") }}',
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

$(document).on('click', '.btn-reverse-play-on', function () {
    reversePlayOn($(this).data('id'), $(this));
});

$(document).on('click', '.btn-reverse-all-play-on', function () {
    var button = $(this);

    if (!confirm("Reverse Play On for every team on today's board?\n\nWhat's good becomes Play against, what's bad becomes Play on. Press the button again to put it back.")) {
        return;
    }

    reversePlayOn('all', button);
});

// Handle foe-select change event
$(document).on('change', '.foe-select', function () {
    var row = $(this).closest('tr');
    var id = $(this).data('id');
    var selectedFoe = $(this).val();
    var selectedOption = $(this).find('option:selected');
    var logoUrl = selectedOption.data('logo');
    
    console.log('Foe - ID:', id, 'Selected Foe:', selectedFoe);
    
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
        url: '{{ route("nba4.nba4update") }}',
        method: 'POST',
        data: data,
        success: function (response) {
            console.log('Foe - Response:', response);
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
                toastr.error('Failed to update Foe: ' + (response.message || 'Unknown error'), 'Error', {
                    positionClass: 'toast-top-right',
                    timeOut: 5000
                });
            }
        },
        error: function (xhr, status, error) {
            console.error('Foe - Error:', error);
            toastr.error('An error occurred while updating Foe.', 'Error', {
                positionClass: 'toast-top-right',
                timeOut: 5000
            });
        }
    });
});

// Handle foe-play-select change event
$(document).on('change', '.foe-play-select', function () {
    var row = $(this).closest('tr');
    var id = $(this).data('id');
    var selectedFoe = $(this).val();
    var selectedOption = $(this).find('option:selected');
    var logoUrl = selectedOption.data('logo');
    
    console.log('Play On - ID:', id, 'Selected Foe:', selectedFoe);
    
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
        url: '{{ route("nba4.nba4update") }}',
        method: 'POST',
        data: data,
        success: function (response) {
            console.log('Play On - Response:', response);
            if (response.success) {
                if (selectedFoe) {
                    toastr.success('Play On updated successfully.', 'Success', {
                        positionClass: 'toast-top-right',
                        timeOut: 5000
                    });
                } else {
                    toastr.success('Play On cleared successfully.', 'Success', {
                        positionClass: 'toast-top-right',
                        timeOut: 5000
                    });
                }
            } else {
                toastr.error('Failed to update Play On: ' + (response.message || 'Unknown error'), 'Error', {
                    positionClass: 'toast-top-right',
                    timeOut: 5000
                });
            }
        },
        error: function (xhr, status, error) {
            console.error('Play On - AJAX Error:', xhr.responseJSON || error);
            var errorMsg = 'An error occurred while updating Play On.';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMsg = xhr.responseJSON.message;
            }
            toastr.error(errorMsg, 'Error', {
                positionClass: 'toast-top-right',
                timeOut: 5000
            });
        }
    });
});

// Handle series-select change event
$(document).on('change', '.series-select', function () {
    var row = $(this).closest('tr');
    var id = $(this).data('id');
    var selectedSeries = $(this).val();

    console.log('Series - ID:', id, 'Selected Series:', selectedSeries);

    var data = {
        id: id,
        column: 'series',
        value: selectedSeries,
        _token: '{{ csrf_token() }}'
    };

    $.ajax({
        url: '{{ route("nba4.nba4update") }}',
        method: 'POST',
        data: data,
        success: function (response) {
            console.log('Series - Response:', response);
            if (response.success) {
                toastr.success('Series updated successfully.', 'Success', { positionClass: 'toast-top-right', timeOut: 5000 });
            } else {
                toastr.error('Failed to update series: ' + (response.message || 'Unknown error'), 'Error', { positionClass: 'toast-top-right', timeOut: 5000 });
            }
        },
        error: function (xhr, status, error) {
            console.error('Series - AJAX Error:', xhr.responseJSON || error);
            var errorMsg = 'There was an error updating the series.';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMsg = xhr.responseJSON.message;
            }
            toastr.error(errorMsg, 'Error', { positionClass: 'toast-top-right', timeOut: 5000 });
        }
    });
});

// Handle status-select change event
$(document).on('change', '.status-select', function () {
    var row = $(this).closest('tr');
    var id = $(this).data('id');
    var selectedStatus = $(this).val();

    console.log('Status - ID:', id, 'Selected Status:', selectedStatus);

    var data = {
        id: id,
        column: 'status',
        value: selectedStatus,
        _token: '{{ csrf_token() }}'
    };

    $.ajax({
        url: '{{ route("nba4.nba4update") }}',
        method: 'POST',
        data: data,
        success: function (response) {
            console.log('Status - Response:', response);
            if (response.success) {
                toastr.success('Status updated successfully.', 'Success', { positionClass: 'toast-top-right', timeOut: 5000 });
            } else {
                toastr.error('Failed to update status: ' + (response.message || 'Unknown error'), 'Error', { positionClass: 'toast-top-right', timeOut: 5000 });
            }
        },
        error: function (xhr, status, error) {
            console.error('Status - AJAX Error:', xhr.responseJSON || error);
            var errorMsg = 'There was an error updating the status.';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMsg = xhr.responseJSON.message;
            }
            toastr.error(errorMsg, 'Error', { positionClass: 'toast-top-right', timeOut: 5000 });
        }
    });
});

// Clear button action (per row)
$(document).on('click', '.btn-clear', function () {
    let row = $(this).closest('tr');
    let id = row.data('id');
    
    // Immediately update UI for this row: Uncheck active checkbox
    row.find('.active-checkbox').prop('checked', false);
    
    // Reset Foe / Play On (Select2 UI without firing save handlers)
    row.find('.foe-select').val('').trigger('change.select2');
    row.find('.foe-logo').empty();
    row.find('.foe-play-select').val('').trigger('change.select2');
    row.find('.foe-play-logo').empty();
    
    // Reset Series dropdown for this row
    row.find('.series-select').val('');
    
    // Reset Status dropdown for this row
    row.find('.status-select').val('');
    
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
                toastr.success('Team data cleared successfully.', 'Success', {
                    positionClass: 'toast-top-right',
                    timeOut: 5000
                });
            } else {
                // Toastr error notification
                toastr.error('Failed to clear team data.', 'Error', {
                    positionClass: 'toast-top-right',
                    timeOut: 5000
                });
            }
        },
        error: function () {
            // Toastr error notification
            toastr.error('There was an error clearing the team data.', 'Error', {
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
        $('#rushing_ppg, #rushing_fg_percent, #rushing_3pt_percent, #rushing_right_3pt_percent, #rushing_asst, #rushing_topg, #rushing_su, #rushing_ats, #rushing_2025_wins, #rushing_2024_wins, #rushing_2024_su, #rushing_2024_ats, #rushing_2024_first_place').val('');
        $('#q3_title_display').text('Q3 • ATS RESULTS GAMES 9-12 • 2022');
        // Clear scheduled games table
        $('#scheduledGamesBody').empty();
        
        // Set default Q3 title
        $('#q3_title').val('Q3 • ATS RESULTS GAMES 9-12 • 2022');
        
        // Load teams first
        loadNbaTeams();
        
        // Show modal first
        const modalElement = document.getElementById('boxesModal');
        const modal = new bootstrap.Modal(modalElement);
        modal.show();
        
        // Auto-load all teams data will happen when modal is shown (handled by shown.bs.modal event)
        $.ajax({
            url: '{{ route("nba4.getBoxes", ":id") }}'.replace(':id', teamId),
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
                        if (data.rushing_stats.ppg != null && data.rushing_stats.ppg !== '') $('#rushing_ppg').val(data.rushing_stats.ppg);
                        if (data.rushing_stats.fg_percent != null && data.rushing_stats.fg_percent !== '') $('#rushing_fg_percent').val(data.rushing_stats.fg_percent);
                        if (data.rushing_stats.three_pt_percent != null && data.rushing_stats.three_pt_percent !== '') $('#rushing_3pt_percent').val(data.rushing_stats.three_pt_percent);
                        if (data.rushing_stats.right_3pt_percent != null && data.rushing_stats.right_3pt_percent !== '') $('#rushing_right_3pt_percent').val(data.rushing_stats.right_3pt_percent);
                        if (data.rushing_stats.asst != null && data.rushing_stats.asst !== '') $('#rushing_asst').val(data.rushing_stats.asst);
                        if (data.rushing_stats.topg != null && data.rushing_stats.topg !== '') $('#rushing_topg').val(data.rushing_stats.topg);
                        if (data.rushing_stats.su != null && data.rushing_stats.su !== '') $('#rushing_su').val(data.rushing_stats.su);
                        if (data.rushing_stats.ats != null && data.rushing_stats.ats !== '') $('#rushing_ats').val(data.rushing_stats.ats);
                        if (data.rushing_stats.wins_2025 != null && data.rushing_stats.wins_2025 !== '') $('#rushing_2025_wins').val(data.rushing_stats.wins_2025);
                        if (data.rushing_stats.wins_2024 != null && data.rushing_stats.wins_2024 !== '') $('#rushing_2024_wins').val(data.rushing_stats.wins_2024);
                        if (data.rushing_stats.su_2024 != null && data.rushing_stats.su_2024 !== '') $('#rushing_2024_su').val(data.rushing_stats.su_2024);
                        if (data.rushing_stats.ats_2024 != null && data.rushing_stats.ats_2024 !== '') $('#rushing_2024_ats').val(data.rushing_stats.ats_2024);
                        if (data.rushing_stats.first_place_2024 != null && data.rushing_stats.first_place_2024 !== '') $('#rushing_2024_first_place').val(data.rushing_stats.first_place_2024);
                    }
                    
                    // Days of Week section
                    if (data.days_of_week) {
                        if (data.days_of_week.mon != null && data.days_of_week.mon !== '') $('#dow_mon').val(data.days_of_week.mon);
                        if (data.days_of_week.tue != null && data.days_of_week.tue !== '') $('#dow_tue').val(data.days_of_week.tue);
                        if (data.days_of_week.wed != null && data.days_of_week.wed !== '') $('#dow_wed').val(data.days_of_week.wed);
                        if (data.days_of_week.thu != null && data.days_of_week.thu !== '') $('#dow_thu').val(data.days_of_week.thu);
                        if (data.days_of_week.fri != null && data.days_of_week.fri !== '') $('#dow_fri').val(data.days_of_week.fri);
                        if (data.days_of_week.sat != null && data.days_of_week.sat !== '') $('#dow_sat').val(data.days_of_week.sat);
                        if (data.days_of_week.sun != null && data.days_of_week.sun !== '') $('#dow_sun').val(data.days_of_week.sun);
                        if (data.days_of_week.atlantic != null && data.days_of_week.atlantic !== '') $('#dow_atlantic').val(data.days_of_week.atlantic);
                        if (data.days_of_week.central != null && data.days_of_week.central !== '') $('#dow_central').val(data.days_of_week.central);
                        if (data.days_of_week.seast != null && data.days_of_week.seast !== '') $('#dow_seast').val(data.days_of_week.seast);
                        if (data.days_of_week.nwest != null && data.days_of_week.nwest !== '') $('#dow_nwest').val(data.days_of_week.nwest);
                        if (data.days_of_week.pacific != null && data.days_of_week.pacific !== '') $('#dow_pacific').val(data.days_of_week.pacific);
                        if (data.days_of_week.swest != null && data.days_of_week.swest !== '') $('#dow_swest').val(data.days_of_week.swest);
                        // Set active division from single field or fallback to east/west
                        const activeDiv = data.days_of_week.active_division || data.days_of_week.active_division_east || data.days_of_week.active_division_west || '';
                        if (activeDiv !== '') {
                            $(`.team-dow-active-division[data-team-id="${teamId}"]`).val(activeDiv);
                        }
                    }
                    
                    // Scheduled Games section
                    if (data.scheduled_games && Array.isArray(data.scheduled_games)) {
                        $('#scheduledGamesBody').empty();
                        // Wait a bit for teams to load, then add rows
                        setTimeout(function() {
                            data.scheduled_games.forEach(function(game, index) {
                                let teamId = game.team_id;
                                let site = game.site || ''; // Get site (Home/Away) from database
                                
                                // If site is not available, try to extract from opponent (for backward compatibility)
                                if (!site && game.opponent) {
                                    const originalOpponent = game.opponent || '';
                                    const oppLower = originalOpponent.toLowerCase();
                                    if (oppLower.startsWith('home ') || oppLower.startsWith('home')) {
                                        site = 'Home';
                                    } else if (oppLower.startsWith('away ') || oppLower.startsWith('away')) {
                                        site = 'Away';
                                    } else if (oppLower.startsWith('vs ') || oppLower.startsWith('vs')) {
                                        site = 'Home'; // Convert legacy vs to Home
                                    } else if (oppLower.startsWith('@ ') || oppLower.startsWith('@')) {
                                        site = 'Away'; // Convert legacy @ to Away
                                    }
                                }
                                
                                // If we have a team_id, verify it exists in teams
                                if (teamId) {
                                    const team = nbaTeams.find(t => t.team_id == teamId);
                                    if (!team) {
                                        // Try to find team by name in opponent (for backward compatibility)
                                        if (game.opponent) {
                                            const teamNameMatch = nbaTeams.find(t => {
                                                const name = t.team_name || t.team_fullname || '';
                                                return name && game.opponent.includes(name);
                                            });
                                            if (teamNameMatch) {
                                                teamId = teamNameMatch.team_id;
                                            }
                                        }
                                    }
                                } else if (game.opponent) {
                                    // Try to find team by name in opponent (for backward compatibility)
                                    const teamNameMatch = nbaTeams.find(t => {
                                        const name = t.team_name || t.team_fullname || '';
                                        return name && game.opponent.includes(name);
                                    });
                                    if (teamNameMatch) {
                                        teamId = teamNameMatch.team_id;
                                    }
                                }
                                
                                const gameData = {
                                    ...game,
                                    team_id: teamId,
                                    opponent: site ? site + ' ' : '' // Set opponent prefix for display
                                };
                                addScheduledGameRow(gameData);
                            });
                            
                            // Re-initialize sortable after rows are loaded
                            setTimeout(function() {
                                if (sortableInstance) {
                                    sortableInstance.destroy();
                                    sortableInstance = null;
                                }
                                initializeSortable();
                                updateRowNumbers();
                            }, 100);
                        }, 300);
                    } else {
                        // No scheduled games, but still initialize sortable for future additions
                        setTimeout(function() {
                            if (sortableInstance) {
                                sortableInstance.destroy();
                                sortableInstance = null;
                            }
                            initializeSortable();
                        }, 100);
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
    
    // Boxes button handler for "All Teams" mode — open page Stats tab
    $(document).on('click', '#btnBoxesAll', function() {
        $('#boxes_team_id').val('all');
        const statsTab = document.getElementById('pills-nba-stats-tab');
        if (statsTab) {
            bootstrap.Tab.getOrCreateInstance(statsTab).show();
        }
    });
    
    // Auto-load all teams when modal opens
    let allTeamsLoaded = false;
    $('#boxesModal').on('shown.bs.modal', function() {
        // Check if we're in "all teams" mode
        const teamId = $('#boxes_team_id').val();
        if (teamId === 'all' || !teamId) {
            if (!allTeamsLoaded) {
                loadAllTeamsData();
                allTeamsLoaded = true;
            }
        }
    });
    
    // Function to load all teams data
    function loadAllTeamsData() {
        $('#allTeamsAccordion').html('<div class="text-center p-4"><i class="fas fa-spinner fa-spin"></i> Loading teams...</div>');
        $('#allTeamsDayOfWeekAccordion').html('<div class="text-center p-4"><i class="fas fa-spinner fa-spin"></i> Loading teams...</div>');
        $('#allTeamsScheduledGamesAccordion').html('<div class="text-center p-4"><i class="fas fa-spinner fa-spin"></i> Loading teams...</div>');
        
        // Ensure teams are loaded first
        if (!nbaTeams || nbaTeams.length === 0) {
            loadNbaTeams().then(function() {
                fetchAllTeamsData();
            });
        } else {
            fetchAllTeamsData();
        }
    }
    
    function fetchAllTeamsData() {
        $.ajax({
            url: '{{ route("nba4.getAllBoxes") }}',
            method: 'GET',
            success: function(response) {
                if (response.success && response.teams) {
                    renderAllTeams(response.teams);
                    // Populate scheduled games team dropdowns after rendering
                    setTimeout(function() {
                        populateScheduledGamesTeamDropdowns();
                    }, 200);
                } else {
                    $('#allTeamsAccordion').html('<div class="alert alert-danger">Error loading teams data</div>');
                    $('#allTeamsDayOfWeekAccordion').html('<div class="alert alert-danger">Error loading teams data</div>');
                    $('#allTeamsScheduledGamesAccordion').html('<div class="alert alert-danger">Error loading teams data</div>');
                }
            },
            error: function() {
                $('#allTeamsAccordion').html('<div class="alert alert-danger">Error loading teams data</div>');
                $('#allTeamsDayOfWeekAccordion').html('<div class="alert alert-danger">Error loading teams data</div>');
                $('#allTeamsScheduledGamesAccordion').html('<div class="alert alert-danger">Error loading teams data</div>');
            }
        });
    }
    
    // Function to render all teams as a Qx table (not accordion)
    function splitRecord(val) {
        const s = String(val || '').trim();
        if (!s) return { w: '0', l: '0' };
        const parts = s.split(/\s*[-–]\s*/);
        return { w: parts[0] || '0', l: parts[1] || '0' };
    }
    function parseQ3Title(title) {
        const t = String(title || '');
        const q = (t.match(/Q\s*([1-4])/i) || [])[1] || '';
        const range = ((t.match(/GAMES?\s+([0-9]+\s*[-–]\s*[0-9]+)/i) || [])[1] || '').replace(/\s+/g, '');
        const year = (t.match(/(20\d{2})/) || [])[1] || '';
        return { q, range, year };
    }
    const nbaQRanges = { '1': '1-20', '2': '21-41', '3': '42-61', '4': '62-82' };
    function syncNbaQ3Row(teamId) {
        const q = $(`.team-q3-quarter[data-team-id="${teamId}"]`).val();
        const rangeInput = $(`.team-q3-range[data-team-id="${teamId}"]`);
        if (q && nbaQRanges[q]) {
            rangeInput.val(nbaQRanges[q]);
        }
        const range = rangeInput.val() || '9-12';
        const year = $(`.team-q3-year[data-team-id="${teamId}"]`).val() || '2022';
        const title = (q ? ('Q' + q) : 'Q3') + ' • ATS RESULTS GAMES ' + range + ' • ' + year;
        $(`.team-q3-title[data-team-id="${teamId}"]`).val(title);
        ['home', 'away', 'favs', 'dogs'].forEach(function(key) {
            const w = $(`.team-q3-${key}-w[data-team-id="${teamId}"]`).val() || '0';
            const l = $(`.team-q3-${key}-l[data-team-id="${teamId}"]`).val() || '0';
            $(`.team-q3-${key}[data-team-id="${teamId}"]`).val(w + '-' + l);
        });
    }
    function escAttr(v) {
        return String(v == null ? '' : v)
            .replace(/&/g, '&amp;')
            .replace(/"/g, '&quot;')
            .replace(/</g, '&lt;');
    }
    function hiddenInput(cls, teamId, val) {
        return '<input type="hidden" class="' + cls + '" data-team-id="' + teamId + '" value="' + escAttr(val) + '">';
    }
    function renderAllTeams(teams) {
        const baseUrl = '{{ url("/") }}';
        let rows = '';
        teams.forEach(function(team) {
            const teamId = team.team_id;
            const teamName = team.team_fullname || team.team_name || ('Team ' + teamId);
            let logoPath = '';
            if (team.logo) {
                logoPath = team.logo.startsWith('http') ? team.logo : (baseUrl + '/' + String(team.logo).replace(/^\//, ''));
                }
            const rushing = team.rushing_stats || {};
            const q3 = team.q3 || {};
            const allFoes = team.all_foes || {};
            const divisionData = team.division_data || {};
            const parsed = parseQ3Title(q3.title);
            const home = splitRecord(q3.home);
            const away = splitRecord(q3.away);
            const favs = splitRecord(q3.favs);
            const dogs = splitRecord(q3.dogs);
            const qOpts = ['1','2','3','4'].map(function(n) {
                return '<option value="' + n + '"' + (String(parsed.q) === n ? ' selected' : '') + '>Q' + n + '</option>';
            }).join('');
            function inp(cls, val, ph) {
                return '<input type="text" class="stat-input ' + cls + '" data-team-id="' + teamId + '" value="' + escAttr(val || '') + '" placeholder="' + escAttr(ph || '') + '">';
            }
            function num(cls, val) {
                return '<input type="number" min="0" class="stat-input stat-input-sm ' + cls + '" data-team-id="' + teamId + '" value="' + escAttr(val) + '">';
            }
            function field(label, html, span) {
                return '<div class="dow-field' + (span ? ' span-2' : '') + '"><label>' + label + '</label>' + html + '</div>';
            }
            function wl(label, wCls, lCls, rec) {
                return '<div class="dow-field"><label>' + label + '</label><div class="stats-wl">' + num(wCls, rec.w) + num(lCls, rec.l) + '</div></div>';
            }
            rows += `
                <tr data-team-id="${teamId}">
                    <td class="stats-row-cell">
                        <div class="stats-team-bar">
                            ${logoPath ? '<img src="' + logoPath + '" alt="">' : ''}
                            <span class="tend-team-name">${escAttr(teamName)}</span>
                            <input type="hidden" class="team-id-field" value="${teamId}">
                            ${hiddenInput('team-q3-title', teamId, q3.title || 'Q3 • ATS RESULTS GAMES 9-12 • 2022')}
                            ${hiddenInput('team-q3-home', teamId, q3.home || '')}
                            ${hiddenInput('team-q3-away', teamId, q3.away || '')}
                            ${hiddenInput('team-q3-favs', teamId, q3.favs || '')}
                            ${hiddenInput('team-q3-dogs', teamId, q3.dogs || '')}
                        </div>
                        <div class="stats-stack">
                            <div class="dow-panel">
                                <div class="dow-panel-head stats-rush">Rushing Stats</div>
                                <div class="dow-panel-body"><div class="stats-fields-grid">
                                    ${field('Team Name', inp('stat-name team-rushing-team-name', rushing.team_name, 'TEAM • DIV'))}
                                    ${field('PPG', inp('team-rushing-ppg', rushing.ppg, '0'))}
                                    ${field('FG%', inp('team-rushing-fg-percent', rushing.fg_percent, '0.0'))}
                                    ${field('3PT% (Left)', inp('team-rushing-3pt-percent', rushing.three_pt_percent, '0'))}
                                    ${field('3PT% (Right)', inp('team-rushing-right-3pt-percent', rushing.right_3pt_percent, '0'))}
                                    ${field('ASST', inp('team-rushing-asst', rushing.asst, '0'))}
                                    ${field('TOPG', inp('team-rushing-topg', rushing.topg, '0'))}
                                    ${field('2025 Wins', inp('team-rushing-2025-wins', rushing.wins_2025, '0'))}
                                    ${field('2025 SU', inp('team-rushing-su', rushing.su, '0-0'))}
                                    ${field('2025 ATS', inp('team-rushing-ats', rushing.ats, '0-0'))}
                                    ${field('2024 Wins', inp('team-rushing-2024-wins', rushing.wins_2024, '0'))}
                                    ${field('2024 SU', inp('team-rushing-2024-su', rushing.su_2024, '0-0'))}
                                    ${field('2024 ATS', inp('team-rushing-2024-ats', rushing.ats_2024, '0-0'))}
                                    ${field('2024 1st Place', inp('team-rushing-2024-first-place', rushing.first_place_2024, ''))}
                                </div></div>
                            </div>
                            <div class="dow-panel">
                                <div class="dow-panel-head stats-qx">Qx • ATS Results</div>
                                <div class="dow-panel-body"><div class="stats-fields-grid">
                                    ${field('Quarter', '<select class="stat-input stat-input-sm team-q3-quarter" data-team-id="' + teamId + '"><option value="">--</option>' + qOpts + '</select>')}
                                    ${field('Game Range', '<input type="text" class="stat-input team-q3-range" data-team-id="' + teamId + '" value="' + escAttr(parsed.range || (parsed.q ? nbaQRanges[parsed.q] : '')) + '" readonly tabindex="-1" style="background:#f1f2f4;color:#555;">')}
                                    ${field('Year', '<input type="text" class="stat-input stat-input-sm team-q3-year" data-team-id="' + teamId + '" value="' + escAttr(parsed.year || '2022') + '" placeholder="2022">')}
                                    ${wl('Home', 'team-q3-home-w', 'team-q3-home-l', home)}
                                    ${wl('Away', 'team-q3-away-w', 'team-q3-away-l', away)}
                                    ${wl('Favs', 'team-q3-favs-w', 'team-q3-favs-l', favs)}
                                    ${wl('Dogs', 'team-q3-dogs-w', 'team-q3-dogs-l', dogs)}
                                </div></div>
                            </div>
                            <div class="dow-panel">
                                <div class="dow-panel-head stats-foes">ATS Results vs All Foes Since 2021</div>
                                <div class="dow-panel-body"><div class="stats-fields-grid">
                                    ${field('Home', inp('team-all-home', allFoes.home, '0-0'))}
                                    ${field('H Fav', inp('team-all-h-fav', allFoes.h_fav, '0-0'))}
                                    ${field('H Dog', inp('team-all-h-dog', allFoes.h_dog, '0-0'))}
                                    ${field('H Conf', inp('team-all-h-conf', allFoes.h_conf, '0-0'))}
                                    ${field('Away', inp('team-all-away', allFoes.away, '0-0'))}
                                    ${field('A Fav', inp('team-all-a-fav', allFoes.a_fav, '0-0'))}
                                    ${field('A Dog', inp('team-all-a-dog', allFoes.a_dog, '0-0'))}
                                    ${field('A Conf', inp('team-all-a-conf', allFoes.a_conf, '0-0'))}
                                    ${field('Hm off Away', inp('team-all-hm-off-away', allFoes.hm_off_away, '0-0'))}
                                    ${field('2nd BB Home', inp('team-all-2nd-bb-home', allFoes.second_bb_home, '0-0'))}
                                    ${field('Aw off Home', inp('team-all-aw-off-home', allFoes.aw_off_home, '0-0'))}
                                    ${field('2nd BB Away', inp('team-all-2nd-bb-away', allFoes.second_bb_away, '0-0'))}
                                </div></div>
                            </div>
                            <div class="dow-panel">
                                <div class="dow-panel-head stats-div">Division Data Since 2021</div>
                                <div class="dow-panel-body"><div class="stats-fields-grid">
                                    ${field('H Favs', inp('team-div-h-favs', divisionData.h_favs, '0-0'))}
                                    ${field('H Dogs', inp('team-div-h-dogs', divisionData.h_dogs, '0-0'))}
                                    ${field('H vRvg', inp('team-div-h-vrvg', divisionData.h_vrvg, '0-0'))}
                                    ${field('A Favs', inp('team-div-a-favs', divisionData.a_favs, '0-0'))}
                                    ${field('A Dogs', inp('team-div-a-dogs', divisionData.a_dogs, '0-0'))}
                                    ${field('A wRvg', inp('team-div-a-wrvg', divisionData.a_wrvg, '0-0'))}
                                    ${field('Before Div', inp('team-div-before-div', divisionData.before_div, '0-0'))}
                                    ${field('2nd BB Div', inp('team-div-2nd-bb-div', divisionData.second_bb_div, '0-0'))}
                                    ${field('After Div', inp('team-div-after-div', divisionData.after_div, '0-0'))}
                                </div></div>
                            </div>
                        </div>
                    </td>
                </tr>`;
        });
        $('#allTeamsAccordion').html(`
            <div class="ats-table-wrap">
                <table class="ats-table nba-stats-table">
                    <thead>
                        <tr>
                            <th>Team · Rushing · Qx ATS · All Foes · Division</th>
                        </tr>
                    </thead>
                    <tbody>${rows}</tbody>
                </table>
            </div>`);
        $(document).off('change.nbaq3 input.nbaq3', '.team-q3-quarter, .team-q3-year, .team-q3-home-w, .team-q3-home-l, .team-q3-away-w, .team-q3-away-l, .team-q3-favs-w, .team-q3-favs-l, .team-q3-dogs-w, .team-q3-dogs-l');
        $(document).on('change.nbaq3 input.nbaq3', '.team-q3-quarter, .team-q3-year, .team-q3-home-w, .team-q3-home-l, .team-q3-away-w, .team-q3-away-l, .team-q3-favs-w, .team-q3-favs-l, .team-q3-dogs-w, .team-q3-dogs-l', function() {
            syncNbaQ3Row($(this).data('team-id'));
        });
        teams.forEach(function(team) { syncNbaQ3Row(team.team_id); });
        bindNbaTeamFilter('nbaStatsSearch', 'nbaStatsShown', 'nbaStatsTotal', '#allTeamsAccordion tbody tr', '.tend-team-name', 'nbastats');
        renderAllTeamsDayOfWeek(teams);
        renderAllTeamsScheduledGames(teams);
        renderAllTeamsTendency(teams);
    }
    
    function renderAllTeamsDayOfWeek(teams) {
        const baseUrl = '{{ url("/") }}';
        const days = ['mon','tue','wed','thu','fri','sat','sun'];
        const labels = {mon:'Mon',tue:'Tue',wed:'Wed',thu:'Thu',fri:'Fri',sat:'Sat',sun:'Sun'};
        function statusOpts(cur) {
            const opts = [
                ['', 'Select Here'],
                ['money.png', 'Win'],
                ['trash.png', 'Loss'],
                ['push.png', 'TIE'],
                ['down_.png', 'OVR'],
                ['up_.png', 'UND']
            ];
            return opts.map(function(o) {
                const selected = (cur === o[0] || (o[0]==='money.png' && cur==='Win') || (o[0]==='trash.png' && cur==='Loss') || (o[0]==='down_.png' && cur==='down') || (o[0]==='up_.png' && cur==='up')) ? ' selected' : '';
                return '<option value="' + o[0] + '"' + selected + '>' + o[1] + '</option>';
            }).join('');
        }
        let rows = '';
        teams.forEach(function(team) {
            const teamId = team.team_id;
            const teamName = team.team_fullname || team.team_name || ('Team ' + teamId);
            let logoPath = '';
            if (team.logo) {
                logoPath = team.logo.startsWith('http') ? team.logo : (baseUrl + '/' + String(team.logo).replace(/^\//, ''));
            }
            const d = team.days_of_week || {};
            function dowDayFields(suffix, yearLabel) {
                const cls = suffix ? '-2020' : '';
                const year = yearLabel ? ' (2022)' : '';
                const fields = days.map(function(key) {
                    const val = suffix ? (d[key + '_2020'] || '') : (d[key] || '');
                    return '<div class="dow-field"><label>' + labels[key] + year + '</label>' +
                        '<input type="text" class="stat-input team-dow-' + key + cls + '" data-team-id="' + teamId + '" value="' + escAttr(val) + '" placeholder="0-0"></div>';
                }).join('');
                const statusVal = suffix ? (d.status_2020 || '') : (d.status || '');
                const statusCls = suffix ? 'team-dow-status-2020' : 'team-dow-status';
                const statusLabel = suffix ? 'Status (2022)' : 'Status';
                return fields + '<div class="dow-field"><label>' + statusLabel + '</label>' +
                    '<select class="stat-input ' + statusCls + '" data-team-id="' + teamId + '">' + statusOpts(statusVal) + '</select></div>';
            }
            const activeDiv = d.active_division || d.active_division_east || d.active_division_west || '';
            const divOpts = [
                ['', '-- Select Division --'],
                ['Atlantic', 'Atlantic'],
                ['Central', 'Central'],
                ['S East', 'S East'],
                ['N West', 'N West'],
                ['Pacific', 'Pacific'],
                ['S West', 'S West']
            ].map(function(o) {
                return '<option value="' + o[0] + '"' + (activeDiv === o[0] ? ' selected' : '') + '>' + o[1] + '</option>';
            }).join('');
            const hidden = '<input type="hidden" class="team-id-field-dow" value="' + teamId + '">';
            rows += `
                <tr>
                    <td class="team-name-cell">${logoPath ? '<img src="'+logoPath+'" alt="">' : ''}<span class="tend-team-name">${escAttr(teamName)}</span>${hidden}</td>
                    <td class="dow-details-cell">
                        <div class="dow-stack">
                            <div class="dow-panel">
                                <div class="dow-panel-head">Days of the Week</div>
                                <div class="dow-panel-body"><div class="dow-days-grid">${dowDayFields('', false)}</div></div>
                            </div>
                            <div class="dow-panel">
                                <div class="dow-panel-head dow-2022">2022 Days of the Week</div>
                                <div class="dow-panel-body"><div class="dow-days-grid">${dowDayFields('2020', true)}</div></div>
                            </div>
                            <div class="dow-panel">
                                <div class="dow-panel-head">Active Divisions</div>
                                <div class="dow-panel-body">
                                    <div class="dow-field">
                                        <label>Active Division</label>
                                        <select class="stat-input dow-div-select team-dow-active-division" data-team-id="${teamId}">${divOpts}</select>
                                    </div>
                                </div>
                            </div>
                            <div class="dow-conf-grid">
                                <div class="dow-panel">
                                    <div class="dow-panel-head dow-east">Eastern Conference</div>
                                    <div class="dow-panel-body">
                                        <div class="dow-three">
                                            <div class="dow-field"><label>Atlantic</label><input type="text" class="stat-input team-dow-atlantic" data-team-id="${teamId}" value="${escAttr(d.atlantic || '')}" placeholder="DNA"></div>
                                            <div class="dow-field"><label>Central</label><input type="text" class="stat-input team-dow-central" data-team-id="${teamId}" value="${escAttr(d.central || '')}" placeholder="DNA"></div>
                                            <div class="dow-field"><label>S East</label><input type="text" class="stat-input team-dow-seast" data-team-id="${teamId}" value="${escAttr(d.seast || '')}" placeholder="DNA"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="dow-panel">
                                    <div class="dow-panel-head dow-west">Western Conference</div>
                                    <div class="dow-panel-body">
                                        <div class="dow-three">
                                            <div class="dow-field"><label>N West</label><input type="text" class="stat-input team-dow-nwest" data-team-id="${teamId}" value="${escAttr(d.nwest || '')}" placeholder="DNA"></div>
                                            <div class="dow-field"><label>Pacific</label><input type="text" class="stat-input team-dow-pacific" data-team-id="${teamId}" value="${escAttr(d.pacific || '')}" placeholder="DNA"></div>
                                            <div class="dow-field"><label>S West</label><input type="text" class="stat-input team-dow-swest" data-team-id="${teamId}" value="${escAttr(d.swest || '')}" placeholder="DNA"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>`;
        });
        $('#allTeamsDayOfWeekAccordion').html(`
            <div class="ats-table-wrap">
                <table class="ats-table nba-dow-table">
                    <colgroup>
                        <col class="col-team">
                        <col class="col-dow">
                    </colgroup>
                    <thead>
                        <tr>
                            <th>Team</th>
                            <th>$ATS Days of the Week</th>
                        </tr>
                    </thead>
                    <tbody>${rows}</tbody>
                </table>
            </div>`);
        bindNbaTeamFilter('nbaDowSearch', 'nbaDowShown', 'nbaDowTotal', '#allTeamsDayOfWeekAccordion tbody tr', '.tend-team-name', 'nbadow');
    }
    
    // Function to render all teams Scheduled Games
    function renderAllTeamsScheduledGames(teams) {
        let accordionHTML = '';
        const baseUrl = '{{ url("/") }}';
        
        teams.forEach(function(team, index) {
            const teamId = team.team_id;
            const teamName = team.team_fullname || team.team_name || 'Team ' + teamId;
            const collapseId = 'teamSchedCollapse' + teamId;
            const headingId = 'teamSchedHeading' + teamId;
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
            
            // Get scheduled games data
            let scheduledGames = team.scheduled_games || [];
            if (typeof scheduledGames === 'string') {
                try { scheduledGames = JSON.parse(scheduledGames); } catch (e) { scheduledGames = []; }
            }
            if (!Array.isArray(scheduledGames)) {
                scheduledGames = scheduledGames && typeof scheduledGames === 'object' ? Object.values(scheduledGames) : [];
            }

            // Generate table rows for scheduled games
            let gamesRowsHTML = '';
            scheduledGames.forEach(function(game, gameIndex) {
                const rowId = 'gameRow_' + teamId + '_' + gameIndex;
                const dateValue = game.date || '';
                const prefixSelected = (game.site === 'Home') ? 'Home ' : (game.site === 'Away') ? 'Away ' : '';
                
                // Build team dropdown options using nbaTeams array
                // game.team_id should match teams.team_id (not teams.id)
                let teamOptions = '<option value="">-- Select Team --</option>';
                const selectedTeamId = game.team_id ? String(game.team_id) : '';
                let selectedTeamLogo = '';
                const baseUrl = '{{ url("/") }}';
                
                if (nbaTeams && nbaTeams.length > 0) {
                    nbaTeams.forEach(function(team) {
                        // Use team.team_id (not team.id) for matching
                        const teamIdValue = team.team_id ? String(team.team_id) : '';
                        const selected = (teamIdValue === selectedTeamId) ? 'selected' : '';
                        const displayName = team.team_fullname || team.team_name || `Team ${team.team_id}`;
                        teamOptions += `<option value="${team.team_id}" ${selected}>${displayName}</option>`;
                        
                        // Get logo for selected team
                        if (selected && team.logo) {
                            if (team.logo.startsWith('http')) {
                                selectedTeamLogo = team.logo;
                            } else {
                                selectedTeamLogo = baseUrl + '/' + team.logo.replace(/^\//, '');
                            }
                        }
                    });
                }
                
                gamesRowsHTML += `
                    <tr data-row-id="${rowId}">
                        <td style="text-align: center; font-weight: 600; color: #6c757d;">${gameIndex + 1}</td>
                        <td style="text-align: center;" class="drag-handle">
                            <i class="fas fa-grip-vertical"></i>
                        </td>
                        <td>
                            <div class="d-flex gap-2 align-items-center">
                                <select class="form-select form-select-sm team-sched-opponent-prefix" data-team-id="${teamId}" data-game-index="${gameIndex}" style="flex: 0 0 100px;">
                                    <option value="">--</option>
                                    <option value="Home " ${prefixSelected === 'Home ' ? 'selected' : ''}>Home</option>
                                    <option value="Away " ${prefixSelected === 'Away ' ? 'selected' : ''}>Away</option>
                                </select>
                                <input type="text" class="form-control form-control-sm team-sched-foe-rest" data-team-id="${teamId}" data-game-index="${gameIndex}" value="${(game.foe_rest || '').replace(/"/g, '&quot;')}" placeholder="Foe Rest" style="flex: 0 0 80px;">
                                <select class="form-select form-select-sm team-sched-team-id" data-team-id="${teamId}" data-game-index="${gameIndex}" data-game-team-id="${selectedTeamId}" style="flex: 1;" required>
                                    ${teamOptions}
                                </select>
                                <img src="${selectedTeamLogo}" alt="Team Logo" class="team-sched-team-logo" data-team-id="${teamId}" data-game-index="${gameIndex}" style="width: 30px; height: 30px; object-fit: contain; ${selectedTeamLogo ? '' : 'display: none;'} flex-shrink: 0;">
                            </div>
                        </td>
                        <td><input type="text" class="form-control form-control-sm team-sched-marg" data-team-id="${teamId}" data-game-index="${gameIndex}" value="${(game.marg || '').replace(/"/g, '&quot;')}" placeholder=""></td>
                        <td><input type="text" class="form-control form-control-sm team-sched-rvng" data-team-id="${teamId}" data-game-index="${gameIndex}" value="${(game.rvng || '').replace(/"/g, '&quot;')}" placeholder="Y1"></td>
                        <td><input type="date" class="form-control form-control-sm team-sched-date" data-team-id="${teamId}" data-game-index="${gameIndex}" value="${dateValue}"></td>
                        <td><input type="text" class="form-control form-control-sm text-center team-sched-result" data-team-id="${teamId}" data-game-index="${gameIndex}" value="${(game.result || '').replace(/"/g, '&quot;')}" placeholder="W/L" maxlength="1" style="width: 50px;"></td>
                        <td><input type="text" class="form-control form-control-sm team-sched-pf-pa" data-team-id="${teamId}" data-game-index="${gameIndex}" value="${(game.pf_pa || '').replace(/"/g, '&quot;')}" placeholder="116-117"></td>
                        <td><input type="text" class="form-control form-control-sm team-sched-line" data-team-id="${teamId}" data-game-index="${gameIndex}" value="${(game.line || '').replace(/"/g, '&quot;')}" placeholder="-5"></td>
                        <td><input type="text" class="form-control form-control-sm team-sched-role" data-team-id="${teamId}" data-game-index="${gameIndex}" value="${(game.role || '').replace(/"/g, '&quot;')}" placeholder="HFL"></td>
                        <td><input type="text" class="form-control form-control-sm team-sched-ou" data-team-id="${teamId}" data-game-index="${gameIndex}" value="${(game.ou || '').replace(/"/g, '&quot;')}" placeholder="230"></td>
                        <td>
                            <select class="form-select form-select-sm team-sched-ou-result" data-team-id="${teamId}" data-game-index="${gameIndex}">
                                <option value="">--</option>
                                <option value="OVR" ${(game.ou_result || '').toUpperCase() === 'OVR' ? 'selected' : ''}>OVR</option>
                                <option value="Und" ${(game.ou_result || '').toUpperCase() === 'UND' ? 'selected' : ''}>Und</option>
                            </select>
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-danger remove-scheduled-game-row" data-team-id="${teamId}" data-game-index="${gameIndex}" title="Remove Game">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });
            
            // Count scheduled games
            const gamesCount = scheduledGames.length;
            const gamesCountBadge = gamesCount > 0 ? `<span class="badge bg-primary ms-2">${gamesCount}</span>` : '';
            
            accordionHTML += `
                <div class="ats-table-wrap mb-3 nba-sched-block" data-team-name="${escAttr(teamName)}">
                    <input type="hidden" class="team-id-field-sched" value="${teamId}">
                    <div class="d-flex justify-content-between align-items-center px-3 py-2" style="background:#0b2545;color:#fff;gap:8px;flex-wrap:wrap;">
                        <div class="d-flex align-items-center" style="min-height:44px;">
                            ${logoPath ? `<img src="${logoPath}" alt="${teamName}" style="width: 28px; height: 28px; margin-right: 10px; object-fit: contain;">` : ''}
                            <strong class="nba-sched-team-name">${escAttr(teamName)}</strong>
                            ${gamesCountBadge}
                                </div>
                        <button type="button" class="btn btn-sm btn-success add-scheduled-game-btn" data-team-id="${teamId}" style="min-height:44px;">
                                            <i class="fas fa-plus me-1"></i>Add Game
                                        </button>
                                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm table-hover team-scheduled-games-table mb-0" data-team-id="${teamId}">
                                            <thead class="table-light" style="position: sticky; top: 0; z-index: 10; background-color: #f8f9fa;">
                                                <tr>
                                                    <th style="min-width: 50px; text-align: center;">#</th>
                                                    <th style="min-width: 30px; text-align: center;"><i class="fas fa-grip-vertical"></i></th>
                                                    <th style="min-width: 280px;">SITE/FOE</th>
                                                    <th style="min-width: 60px;">Marg</th>
                                                    <th style="min-width: 60px;">RVNG</th>
                                                    <th style="min-width: 120px;">DATE</th>
                                                    <th style="min-width: 50px;">SU</th>
                                                    <th style="min-width: 100px;">PF-PA</th>
                                                    <th style="min-width: 70px;">LINE</th>
                                                    <th style="min-width: 70px;">ROLE</th>
                                                    <th style="min-width: 70px;">OU</th>
                                                    <th style="min-width: 90px;">OU Result</th>
                                                    <th style="min-width: 80px;">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody class="team-scheduled-games-body" data-team-id="${teamId}">
                                                ${gamesRowsHTML}
                                            </tbody>
                                        </table>
                    </div>
                </div>
            `;
        });
        
        $('#allTeamsScheduledGamesAccordion').html(accordionHTML);
        bindNbaTeamFilter('nbaSchedSearch', 'nbaSchedShown', 'nbaSchedTotal', '#allTeamsScheduledGamesAccordion .nba-sched-block', '.nba-sched-team-name', 'nbasched');
        
        // Initialize sortable for each team's scheduled games table
        setTimeout(function() {
            $('.team-scheduled-games-body').each(function() {
                const tbody = this;
                const scrollableContainer = $(tbody).closest('.table-responsive');
                
                if (!$(tbody).data('sortable-initialized')) {
                    new Sortable(tbody, {
                        handle: '.drag-handle',
                        animation: 150,
                        ghostClass: 'sortable-ghost',
                        scroll: scrollableContainer.length ? scrollableContainer[0] : true,
                        scrollSensitivity: 50,
                        scrollSpeed: 20,
                        bubbleScroll: true,
                        onEnd: function(evt) {
                            // Update row numbers
                            const teamId = $(tbody).data('team-id');
                            updateScheduledGamesRowNumbers(teamId);
                        }
                    });
                    $(tbody).data('sortable-initialized', true);
                }
            });
        }, 100);
        
        // Populate team dropdowns after teams are loaded
        if (nbaTeams && nbaTeams.length > 0) {
            populateScheduledGamesTeamDropdowns();
        }
    }
    
    // Function to render all teams Tendency
    function tendSplitDesc(raw) {
        const fullDesc = String(raw || '').replace(/&lt;br&gt;/gi, '<br>');
        const parts = fullDesc.split(/<br\s*\/?>/i);
        return { d1: parts[0] || '', d2: parts[1] || '' };
    }
    function tendResultOptions(cur) {
        const opts = [
            ['', '--'],
            ['money.png', 'Win'],
            ['trash.png', 'Loss'],
            ['push.png', 'TIE'],
            ['checkactive.png', 'Active'],
            ['noimage.png', 'Blank']
        ];
        return opts.map(function(o) {
            return '<option value="' + o[0] + '"' + (cur === o[0] ? ' selected' : '') + '>' + o[1] + '</option>';
        }).join('');
    }
    function tendPadGroup(items) {
        const list = (items || []).slice(0, 4);
        while (list.length < 4) {
            list.push({ sequence: '', description: '', image_url: '', active: false });
        }
        return list;
    }
    function renderAllTeamsTendency(teams) {
        const baseUrl = '{{ url("/") }}';
        const groups = [
            { key: 'g1', label: 'G1', color: '#2a5a2a' },
            { key: 'g2', label: 'G2', color: '#2a2a8a' },
            { key: 'g3', label: 'G3', color: '#8a4500' },
            { key: 'g4', label: 'G4', color: '#5a2a2a' }
        ];
        let rows = '';
        teams.forEach(function(team) {
            const teamId = team.team_id;
            const teamName = team.team_fullname || team.team_name || ('Team ' + teamId);
            let logoPath = '';
            if (team.logo) {
                logoPath = team.logo.startsWith('http') ? team.logo : (baseUrl + '/' + String(team.logo).replace(/^\//, ''));
            }
            const gtendy = team.gtendy || '';
            const gdata = team.gdata || {};
            const packed = {
                g1: tendPadGroup(gdata.g1),
                g2: tendPadGroup(gdata.g2),
                g3: tendPadGroup(gdata.g3),
                g4: tendPadGroup(gdata.g4)
            };
            const parsed = parseQ3Title((team.q3 || {}).title);
            const qtr = parsed.q ? ('Q' + parsed.q) : 'Q3';
            const year = parsed.year || '2022';
            const hidden = [
                '<input type="hidden" class="team-id-field-tendency" value="' + teamId + '">',
                '<select class="team-tendency-gtendy" data-team-id="' + teamId + '" hidden>',
                '<option value=""></option>',
                '<option value="G1"' + (gtendy === 'G1' ? ' selected' : '') + '>G1</option>',
                '<option value="G2"' + (gtendy === 'G2' ? ' selected' : '') + '>G2</option>',
                '<option value="G3"' + (gtendy === 'G3' ? ' selected' : '') + '>G3</option>',
                '<option value="G4"' + (gtendy === 'G4' ? ' selected' : '') + '>G4</option>',
                '</select>'
            ].join('');
            let panels = '';
            groups.forEach(function(g) {
                let slots = '';
                for (let i = 0; i < 4; i++) {
                    const item = packed[g.key][i];
                    const desc = tendSplitDesc(item.description);
                    const isActive = item.active === true || item.active === '1' || item.active === 1 || item.active === 'yes';
                    const lineA = (i * 2) + 1;
                    const lineB = lineA + 1;
                    slots += `
                        <div class="tend-slot tend-${g.key}">
                            <div class="tend-slot-lines">
                                <div class="tend-line-row">
                                    <span class="tend-line-no">${lineA}</span>
                                    <input type="text" class="stat-input tend-line-input tendency-description-row"
                                        data-team-id="${teamId}" data-row="${i}" data-desc="1" data-group="${g.key}"
                                        value="${escAttr(desc.d1)}" placeholder="Line ${lineA}" maxlength="40">
                                </div>
                                <div class="tend-line-row">
                                    <span class="tend-line-no">${lineB}</span>
                                    <input type="text" class="stat-input tend-line-input tendency-description-row"
                                        data-team-id="${teamId}" data-row="${i}" data-desc="2" data-group="${g.key}"
                                        value="${escAttr(desc.d2)}" placeholder="Line ${lineB}" maxlength="40">
                                </div>
                            </div>
                            <div class="tend-slot-result">
                                <input type="checkbox" class="tendency-active-checkbox" data-team-id="${teamId}" data-row="${i}" data-group="${g.key}" ${isActive ? 'checked' : ''} hidden>
                                <select class="result-select tendency-image" data-team-id="${teamId}" data-row="${i}" data-group="${g.key}" aria-label="${g.label} slot ${i + 1} result">
                                    ${tendResultOptions(item.image_url || '')}
                                </select>
                            </div>
                        </div>`;
                }
                panels += `
                    <div class="tend-g-panel">
                        <div class="tend-g-head tend-${g.key}">${g.label}</div>
                        <div class="tend-g-body">${slots}</div>
                    </div>`;
            });
            rows += `
                <tr data-team-id="${teamId}">
                    <td class="team-name-cell">
                        <span class="tend-team-cell">
                            ${logoPath ? '<img src="' + logoPath + '" alt="" class="tend-team-logo">' : ''}
                            <span class="tend-team-name">${escAttr(teamName)}</span>
                        </span>
                        ${hidden}
                    </td>
                    <td><input type="text" class="stat-input stat-input-sm team-tendency-quarter" data-team-id="${teamId}" value="${escAttr(qtr)}" placeholder="Q3"></td>
                    <td><input type="text" class="stat-input stat-input-sm team-tendency-year" data-team-id="${teamId}" value="${escAttr(year)}" placeholder="2022"></td>
                    <td class="section-divider tend-lines-cell">
                        <div class="tend-g-grid">${panels}</div>
                    </td>
                </tr>`;
        });
        $('#allTeamsTendencyAccordion').html(`
            <div class="ats-table-wrap">
                <table class="ats-table nba-tend-table">
                    <colgroup>
                        <col class="col-team">
                        <col class="col-info">
                        <col class="col-info">
                        <col class="col-g">
                    </colgroup>
                    <thead>
                        <tr>
                            <th class="col-team">Team</th>
                            <th style="background:#8a4500;">Qtr</th>
                            <th style="background:#8a4500;">Year</th>
                            <th class="section-divider">G1 · G2 · G3 · G4</th>
                        </tr>
                    </thead>
                    <tbody>${rows}</tbody>
                </table>
            </div>`);
        bindNbaTeamFilter('nbaTendSearch', 'nbaTendShown', 'nbaTendTotal', '#allTeamsTendencyAccordion tbody tr', '.tend-team-name', 'nbatend');
    }
    function bindNbaTeamFilter(inputId, shownId, totalId, itemSelector, nameSelector, ns) {
        const input = document.getElementById(inputId);
        const shown = document.getElementById(shownId);
        const total = document.getElementById(totalId);
        const items = document.querySelectorAll(itemSelector);
        if (!input) return;
        if (total) total.textContent = String(items.length);
        function apply() {
            const q = (input.value || '').trim().toLowerCase();
            let visible = 0;
            items.forEach(function(item) {
                const nameEl = item.querySelector(nameSelector);
                const name = ((nameEl && nameEl.textContent) || item.getAttribute('data-team-name') || '').toLowerCase();
                const hit = q === '' || name.indexOf(q) !== -1;
                item.classList.toggle('is-hidden', !hit);
                if (hit) visible++;
            });
            if (shown) shown.textContent = String(visible);
        }
        $(input).off('input.' + ns).on('input.' + ns, apply);
        apply();
    }

    // Helper function to update row numbers for scheduled games
    function updateScheduledGamesRowNumbers(teamId) {
        $(`.team-scheduled-games-body[data-team-id="${teamId}"] tr`).each(function(index) {
            $(this).find('td:first').text(index + 1);
        });
    }
    
    // Helper function to update team logo based on selected team_id
    function updateTeamLogo($select) {
        const selectedTeamId = $select.val();
        const $logoImg = $select.siblings('.team-sched-team-logo');
        const baseUrl = '{{ url("/") }}';
        
        if (selectedTeamId && nbaTeams && nbaTeams.length > 0) {
            const selectedTeam = nbaTeams.find(function(team) {
                return String(team.team_id) === String(selectedTeamId);
            });
            
            if (selectedTeam && selectedTeam.logo) {
                let logoPath = '';
                if (selectedTeam.logo.startsWith('http')) {
                    logoPath = selectedTeam.logo;
                } else {
                    logoPath = baseUrl + '/' + selectedTeam.logo.replace(/^\//, '');
                }
                $logoImg.attr('src', logoPath).show();
            } else {
                $logoImg.hide();
            }
        } else {
            $logoImg.hide();
        }
    }
    
    // Helper function to populate team dropdowns in scheduled games
    function populateScheduledGamesTeamDropdowns() {
        $('.team-sched-team-id').each(function() {
            const $select = $(this);
            const teamId = $select.data('team-id');
            const gameIndex = $select.data('game-index');
            
            // Get the team_id from game data (stored in data attribute or current value)
            // Priority: data-game-team-id (from initial render) > current value
            const gameTeamId = $select.data('game-team-id') || $select.val();
            const currentValue = gameTeamId ? String(gameTeamId) : '';
            
            let options = '<option value="">-- Select Team --</option>';
            if (nbaTeams && nbaTeams.length > 0) {
                nbaTeams.forEach(function(team) {
                    // Use team.team_id (not team.id) for matching
                    const teamIdValue = team.team_id ? String(team.team_id) : '';
                    const selected = (teamIdValue === currentValue) ? 'selected' : '';
                    const displayName = team.team_fullname || team.team_name || `Team ${team.team_id}`;
                    options += `<option value="${team.team_id}" ${selected}>${displayName}</option>`;
                });
            }
            
            $select.html(options);
            
            // Update logo after populating dropdown
            updateTeamLogo($select);
        });
    }
    
    // Event handler for team dropdown change
    $(document).on('change', '.team-sched-team-id', function() {
        updateTeamLogo($(this));
    });
    
    // Handler for adding scheduled game row
    $(document).on('click', '.add-scheduled-game-btn', function() {
        const teamId = $(this).data('team-id');
        const tbody = $(`.team-scheduled-games-body[data-team-id="${teamId}"]`);
        const rowCount = tbody.find('tr').length;
        const rowId = 'gameRow_' + teamId + '_' + rowCount;
        
        let teamOptions = '<option value="">-- Select Team --</option>';
        if (nbaTeams && nbaTeams.length > 0) {
            nbaTeams.forEach(function(team) {
                teamOptions += `<option value="${team.team_id}">${team.team_fullname || team.team_name}</option>`;
            });
        }
        
        const row = `
            <tr data-row-id="${rowId}">
                <td style="text-align: center; font-weight: 600; color: #6c757d;">${rowCount + 1}</td>
                <td style="text-align: center;" class="drag-handle">
                    <i class="fas fa-grip-vertical"></i>
                </td>
                <td>
                    <div class="d-flex gap-2 align-items-center">
                        <select class="form-select form-select-sm team-sched-opponent-prefix" data-team-id="${teamId}" data-game-index="${rowCount}" style="flex: 0 0 100px;">
                            <option value="">--</option>
                            <option value="Home ">Home</option>
                            <option value="Away ">Away</option>
                        </select>
                        <input type="text" class="form-control form-control-sm team-sched-foe-rest" data-team-id="${teamId}" data-game-index="${rowCount}" placeholder="Foe Rest" style="flex: 0 0 80px;">
                        <select class="form-select form-select-sm team-sched-team-id" data-team-id="${teamId}" data-game-index="${rowCount}" style="flex: 1;" required>
                            ${teamOptions}
                        </select>
                        <img src="" alt="Team Logo" class="team-sched-team-logo" data-team-id="${teamId}" data-game-index="${rowCount}" style="width: 30px; height: 30px; object-fit: contain; display: none; flex-shrink: 0;">
                    </div>
                </td>
                <td><input type="text" class="form-control form-control-sm team-sched-marg" data-team-id="${teamId}" data-game-index="${rowCount}" placeholder=""></td>
                <td><input type="text" class="form-control form-control-sm team-sched-rvng" data-team-id="${teamId}" data-game-index="${rowCount}" placeholder="Y1"></td>
                <td><input type="date" class="form-control form-control-sm team-sched-date" data-team-id="${teamId}" data-game-index="${rowCount}"></td>
                <td><input type="text" class="form-control form-control-sm text-center team-sched-result" data-team-id="${teamId}" data-game-index="${rowCount}" placeholder="W/L" maxlength="1" style="width: 50px;"></td>
                <td><input type="text" class="form-control form-control-sm team-sched-pf-pa" data-team-id="${teamId}" data-game-index="${rowCount}" placeholder="116-117"></td>
                <td><input type="text" class="form-control form-control-sm team-sched-line" data-team-id="${teamId}" data-game-index="${rowCount}" placeholder="-5"></td>
                <td><input type="text" class="form-control form-control-sm team-sched-role" data-team-id="${teamId}" data-game-index="${rowCount}" placeholder="HFL"></td>
                <td><input type="text" class="form-control form-control-sm team-sched-ou" data-team-id="${teamId}" data-game-index="${rowCount}" placeholder="230"></td>
                <td>
                    <select class="form-select form-select-sm team-sched-ou-result" data-team-id="${teamId}" data-game-index="${rowCount}">
                        <option value="">--</option>
                        <option value="OVR">OVR</option>
                        <option value="Und">Und</option>
                    </select>
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-danger remove-scheduled-game-row" data-team-id="${teamId}" data-game-index="${rowCount}" title="Remove Game">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
        
        tbody.append(row);
        updateScheduledGamesRowNumbers(teamId);
        updateScheduledGamesCountBadge(teamId);
    });
    
    // Handler for removing scheduled game row
    $(document).on('click', '.remove-scheduled-game-row', function() {
        const teamId = $(this).data('team-id');
        $(this).closest('tr').remove();
        updateScheduledGamesRowNumbers(teamId);
        updateScheduledGamesCountBadge(teamId);
    });
    
    // Function to update the scheduled games count badge
    function updateScheduledGamesCountBadge(teamId) {
        const tbody = $(`.team-scheduled-games-body[data-team-id="${teamId}"]`);
        const gamesCount = tbody.find('tr').length;
        const headingId = '#teamSchedHeading' + teamId;
        const $button = $(headingId).find('button');
        
        // Remove existing badge if any
        $button.find('.badge').remove();
        
        // Add new badge if there are games
        if (gamesCount > 0) {
            $button.append(`<span class="badge bg-primary ms-2">${gamesCount}</span>`);
        }
    }
    
    // Function to collect and save all teams data
    function saveAllTeamsData() {
        const teamsData = [];
        $('.team-q3-quarter').each(function() {
            syncNbaQ3Row($(this).data('team-id'));
        });
        
        // Get all team IDs from the Stats & Results table
        const teamIds = new Set();
        $('.team-id-field').each(function() {
            teamIds.add($(this).val());
        });
        $('.team-id-field-dow').each(function() {
            teamIds.add($(this).val());
        });
        $('.team-id-field-sched').each(function() {
            teamIds.add($(this).val());
        });
        $('.team-id-field-tendency').each(function() {
            teamIds.add($(this).val());
        });
        
        // Process each team
        teamIds.forEach(function(teamId) {
            teamId = parseInt(teamId);
            const teamData = {
                team_id: teamId,
                rushing_stats: {
                    team_name: $(`.team-rushing-team-name[data-team-id="${teamId}"]`).val() || '',
                    ppg: $(`.team-rushing-ppg[data-team-id="${teamId}"]`).val() || '',
                    fg_percent: $(`.team-rushing-fg-percent[data-team-id="${teamId}"]`).val() || '',
                    three_pt_percent: $(`.team-rushing-3pt-percent[data-team-id="${teamId}"]`).val() || '',
                    right_3pt_percent: $(`.team-rushing-right-3pt-percent[data-team-id="${teamId}"]`).val() || '',
                    asst: $(`.team-rushing-asst[data-team-id="${teamId}"]`).val() || '',
                    topg: $(`.team-rushing-topg[data-team-id="${teamId}"]`).val() || '',
                    su: $(`.team-rushing-su[data-team-id="${teamId}"]`).val() || '',
                    ats: $(`.team-rushing-ats[data-team-id="${teamId}"]`).val() || '',
                    wins_2025: $(`.team-rushing-2025-wins[data-team-id="${teamId}"]`).val() || '',
                    wins_2024: $(`.team-rushing-2024-wins[data-team-id="${teamId}"]`).val() || '',
                    su_2024: $(`.team-rushing-2024-su[data-team-id="${teamId}"]`).val() || '',
                    ats_2024: $(`.team-rushing-2024-ats[data-team-id="${teamId}"]`).val() || '',
                    first_place_2024: $(`.team-rushing-2024-first-place[data-team-id="${teamId}"]`).val() || ''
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
                days_of_week: {
                    mon: $(`.team-dow-mon[data-team-id="${teamId}"]`).val() || '',
                    tue: $(`.team-dow-tue[data-team-id="${teamId}"]`).val() || '',
                    wed: $(`.team-dow-wed[data-team-id="${teamId}"]`).val() || '',
                    thu: $(`.team-dow-thu[data-team-id="${teamId}"]`).val() || '',
                    fri: $(`.team-dow-fri[data-team-id="${teamId}"]`).val() || '',
                    sat: $(`.team-dow-sat[data-team-id="${teamId}"]`).val() || '',
                    sun: $(`.team-dow-sun[data-team-id="${teamId}"]`).val() || '',
                    mon_2020: $(`.team-dow-mon-2020[data-team-id="${teamId}"]`).val() || '',
                    tue_2020: $(`.team-dow-tue-2020[data-team-id="${teamId}"]`).val() || '',
                    wed_2020: $(`.team-dow-wed-2020[data-team-id="${teamId}"]`).val() || '',
                    thu_2020: $(`.team-dow-thu-2020[data-team-id="${teamId}"]`).val() || '',
                    fri_2020: $(`.team-dow-fri-2020[data-team-id="${teamId}"]`).val() || '',
                    sat_2020: $(`.team-dow-sat-2020[data-team-id="${teamId}"]`).val() || '',
                    sun_2020: $(`.team-dow-sun-2020[data-team-id="${teamId}"]`).val() || '',
                    status: $(`.team-dow-status[data-team-id="${teamId}"]`).val() || '',
                    status_2020: $(`.team-dow-status-2020[data-team-id="${teamId}"]`).val() || '',
                    active_division: $(`.team-dow-active-division[data-team-id="${teamId}"]`).val() || '',
                    active_division_east: (() => {
                        const activeDiv = $(`.team-dow-active-division[data-team-id="${teamId}"]`).val() || '';
                        return (['Atlantic', 'Central', 'S East'].includes(activeDiv)) ? activeDiv : '';
                    })(),
                    active_division_west: (() => {
                        const activeDiv = $(`.team-dow-active-division[data-team-id="${teamId}"]`).val() || '';
                        return (['N West', 'Pacific', 'S West'].includes(activeDiv)) ? activeDiv : '';
                    })(),
                    atlantic: $(`.team-dow-atlantic[data-team-id="${teamId}"]`).val() || '',
                    central: $(`.team-dow-central[data-team-id="${teamId}"]`).val() || '',
                    seast: $(`.team-dow-seast[data-team-id="${teamId}"]`).val() || '',
                    nwest: $(`.team-dow-nwest[data-team-id="${teamId}"]`).val() || '',
                    pacific: $(`.team-dow-pacific[data-team-id="${teamId}"]`).val() || '',
                    swest: $(`.team-dow-swest[data-team-id="${teamId}"]`).val() || ''
                },
                scheduled_games: [],
                gtendy: '',
                gdata: {
                    g1: [],
                    g2: [],
                    g3: [],
                    g4: []
                }
            };
            
            // Collect tendency data for this team
            teamData.gtendy = $(`.team-tendency-gtendy[data-team-id="${teamId}"]`).val() || '';
            const tendQtr = ($(`.team-tendency-quarter[data-team-id="${teamId}"]`).val() || '').replace(/^Q/i, '');
            const tendYear = $(`.team-tendency-year[data-team-id="${teamId}"]`).val() || '';
            if (tendQtr && $(`.team-q3-quarter[data-team-id="${teamId}"]`).length) {
                $(`.team-q3-quarter[data-team-id="${teamId}"]`).val(tendQtr);
            }
            if (tendYear && $(`.team-q3-year[data-team-id="${teamId}"]`).length) {
                $(`.team-q3-year[data-team-id="${teamId}"]`).val(tendYear);
            }
            if (tendQtr || tendYear) {
                syncNbaQ3Row(teamId);
            }
            const sequences = ['1st', '2nd', '3rd', '4th'];
            function tendJoinDesc(teamId, i, group) {
                const d1 = $(`.tendency-description-row[data-team-id="${teamId}"][data-row="${i}"][data-desc="1"][data-group="${group}"]`).val()
                    || $(`.tendency-description-row[data-team-id="${teamId}"][data-row="${i}"][data-desc="1"]`).first().val()
                    || '';
                const d2 = $(`.tendency-description-row[data-team-id="${teamId}"][data-row="${i}"][data-desc="2"][data-group="${group}"]`).val()
                    || $(`.tendency-description-row[data-team-id="${teamId}"][data-row="${i}"][data-desc="2"]`).first().val()
                    || '';
                if (d1 && d2) return d1 + '<br>' + d2;
                return d1 || d2;
            }
            for (let i = 0; i < 4; i++) {
                const sequence = sequences[i];
                ['g1', 'g2', 'g3', 'g4'].forEach(function(group) {
                    const $active = $(`.tendency-active-checkbox[data-team-id="${teamId}"][data-row="${i}"][data-group="${group}"]`);
                    const isActive = ($active.length ? $active : $(`.tendency-active-checkbox[data-team-id="${teamId}"][data-row="${i}"]`)).is(':checked');
                    teamData.gdata[group].push({
                        sequence: sequence,
                        description: tendJoinDesc(teamId, i, group),
                        image_url: $(`.tendency-image[data-team-id="${teamId}"][data-row="${i}"][data-group="${group}"]`).val() || '',
                        active: isActive
                    });
                });
            }
            
            // Collect scheduled games for this team
            const scheduledGamesRows = $(`.team-scheduled-games-body[data-team-id="${teamId}"] tr`);
            scheduledGamesRows.each(function() {
                const row = $(this);
                const opponentPrefix = row.find('.team-sched-opponent-prefix').val() || '';
                const selectedTeamId = row.find('.team-sched-team-id').val();
                
                if (!selectedTeamId) {
                    return; // Skip if no team selected
                }
                
                const site = opponentPrefix.trim().replace(' ', '');
                const siteValue = site === 'Home' ? 'Home' : (site === 'Away' ? 'Away' : '');
                
                const game = {
                    team_id: parseInt(selectedTeamId),
                    site: siteValue,
                    foe_rest: row.find('.team-sched-foe-rest').val() || '',
                    marg: row.find('.team-sched-marg').val() || '',
                    rvng: row.find('.team-sched-rvng').val() || '',
                    date: row.find('.team-sched-date').val() || '',
                    result: row.find('.team-sched-result').val() || '',
                    pf_pa: row.find('.team-sched-pf-pa').val() || '',
                    line: row.find('.team-sched-line').val() || '',
                    role: row.find('.team-sched-role').val() || '',
                    ou: row.find('.team-sched-ou').val() || '',
                    ou_result: row.find('.team-sched-ou-result').val() || ''
                };
                
                teamData.scheduled_games.push(game);
            });
            
            teamsData.push(teamData);
        });
        
        if (teamsData.length === 0) {
            Swal.fire({
                title: 'Error!',
                text: 'No teams data found to save.',
                icon: 'error'
            });
            return;
        }
        
        // Show loading
        Swal.fire({
            title: 'Saving...',
            text: 'Please wait while we save all teams data.',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        // Save all teams - send as JSON to avoid max_input_vars limit
        $.ajax({
            url: '{{ route("nba4.saveAllBoxes") }}',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({
                teams_data: teamsData
            }),
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            success: function(response) {
                Swal.fire({
                    title: 'Success!',
                    text: response.message || `Successfully saved ${response.saved_count || teamsData.length} team(s).`,
                    icon: 'success',
                    timer: 2000,
                    showConfirmButton: false
                });
            },
            error: function(xhr) {
                const errorMsg = xhr.responseJSON?.message || 'Error saving teams data';
                Swal.fire({
                    title: 'Error!',
                    text: errorMsg,
                    icon: 'error'
                });
            }
        });
    }
    
    $('#pills-nba-stats-tab, #pills-nba-dow-tab, #pills-nba-sched-tab, #pills-nba-tend-tab').on('shown.bs.tab', function() {
        $('#boxes_team_id').val('all');
        if (!allTeamsLoaded) {
            loadAllTeamsData();
            allTeamsLoaded = true;
        }
    });

    $(document).on('click', '.js-save-all-boxes', function() {
        $('#saveBoxesBtn').trigger('click');
    });
    
    // Save boxes data
    $(document).on('click', '#saveBoxesBtn', function() {
        // Check if we're in "all teams" mode (Stats & Results tab with accordion)
        const isAllTeamsMode = $('#allTeamsAccordion').children().length > 0;
        
        if (isAllTeamsMode) {
            // Save all teams data
            saveAllTeamsData();
            return;
        }
        
        // Single team mode (original functionality)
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
                ppg: $('#rushing_ppg').val(),
                fg_percent: $('#rushing_fg_percent').val(),
                three_pt_percent: $('#rushing_3pt_percent').val(),
                right_3pt_percent: $('#rushing_right_3pt_percent').val(),
                asst: $('#rushing_asst').val(),
                topg: $('#rushing_topg').val(),
                su: $('#rushing_su').val(),
                ats: $('#rushing_ats').val(),
                wins_2025: $('#rushing_2025_wins').val(),
                wins_2024: $('#rushing_2024_wins').val(),
                su_2024: $('#rushing_2024_su').val(),
                ats_2024: $('#rushing_2024_ats').val(),
                first_place_2024: $('#rushing_2024_first_place').val()
            },
            days_of_week: {
                mon: $('#dow_mon').val(),
                tue: $('#dow_tue').val(),
                wed: $('#dow_wed').val(),
                thu: $('#dow_thu').val(),
                fri: $('#dow_fri').val(),
                sat: $('#dow_sat').val(),
                sun: $('#dow_sun').val(),
                atlantic: $('#dow_atlantic').val(),
                central: $('#dow_central').val(),
                seast: $('#dow_seast').val(),
                nwest: $('#dow_nwest').val(),
                pacific: $('#dow_pacific').val(),
                swest: $('#dow_swest').val(),
                active_division: $('#dow_active_division').val() || '',
                active_division_east: (() => {
                    const activeDiv = $('#dow_active_division').val() || '';
                    return (['Atlantic', 'Central', 'S East'].includes(activeDiv)) ? activeDiv : '';
                })(),
                active_division_west: (() => {
                    const activeDiv = $('#dow_active_division').val() || '';
                    return (['N West', 'Pacific', 'S West'].includes(activeDiv)) ? activeDiv : '';
                })()
            },
            scheduled_games: getScheduledGamesData()
        };
        
        // Show loading
        const saveBtn = $(this);
        const originalText = saveBtn.html();
        saveBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');
        
        $.ajax({
            url: '{{ route("nba4.saveBoxes", ":id") }}'.replace(':id', teamId),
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

    // Store teams data globally
    let nbaTeams = [];
    
    // Load teams when modal opens
    function loadNbaTeams() {
        if (nbaTeams && nbaTeams.length > 0) {
            return Promise.resolve();
        }
        
        return $.ajax({
            url: '{{ route("nba4.getTeams") }}',
            method: 'GET',
            success: function(response) {
                if (response.success && response.teams) {
                    nbaTeams = response.teams;
                }
            },
            error: function() {
                console.error('Failed to load teams');
            }
        });
    }

    // Add scheduled game row
    function addScheduledGameRow(gameData = {}) {
        const rowId = 'game_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
        // Format date for input field (YYYY-MM-DD)
        let dateValue = '';
        if (gameData.date) {
            // If date is already in YYYY-MM-DD format, use it; otherwise try to parse
            if (gameData.date.match(/^\d{4}-\d{2}-\d{2}$/)) {
                dateValue = gameData.date;
            } else {
                // Try to parse other date formats
                const parsedDate = new Date(gameData.date);
                if (!isNaN(parsedDate.getTime())) {
                    dateValue = parsedDate.toISOString().split('T')[0];
                }
            }
        }
        
        // Build team dropdown options
        let teamOptions = '<option value="">Select Team</option>';
        const selectedTeamId = gameData.team_id || '';
        nbaTeams.forEach(function(team) {
            const selected = (team.team_id == selectedTeamId) ? 'selected' : '';
            const displayName = team.team_fullname || team.team_name || `Team ${team.team_id}`;
            teamOptions += `<option value="${team.team_id}" ${selected}>${displayName}</option>`;
        });
        
        // Determine selected prefix from gameData.opponent
        let prefixSelected = '';
        if (gameData.opponent) {
            const oppLower = gameData.opponent.toLowerCase().trim();
            // Check for Home or Away, also check for legacy vs/@ format
            if (oppLower.startsWith('home ')) {
                prefixSelected = 'Home ';
            } else if (oppLower.startsWith('away ')) {
                prefixSelected = 'Away ';
            } else if (oppLower.startsWith('home')) {
                prefixSelected = 'Home ';
            } else if (oppLower.startsWith('away')) {
                prefixSelected = 'Away ';
            } else if (oppLower.startsWith('vs ')) {
                prefixSelected = 'Home '; // Convert legacy vs to Home
            } else if (oppLower.startsWith('@ ')) {
                prefixSelected = 'Away '; // Convert legacy @ to Away
            } else if (oppLower.startsWith('vs')) {
                prefixSelected = 'Home '; // Convert legacy vs to Home
            } else if (oppLower.startsWith('@')) {
                prefixSelected = 'Away '; // Convert legacy @ to Away
            }
        }
        
        // Get row count for numbering
        const rowCount = $('#scheduledGamesBody tr').length + 1;
        
        const row = `
            <tr data-row-id="${rowId}">
                <td style="text-align: center; font-weight: 600; color: #6c757d;">${rowCount}</td>
                <td style="text-align: center;" class="drag-handle">
                    <i class="fas fa-grip-vertical"></i>
                </td>
                <td>
                    <div class="d-flex gap-2">
                        <select class="form-select form-select-sm" name="opponent_prefix" style="flex: 0 0 100px;">
                            <option value="">--</option>
                            <option value="Home " ${prefixSelected === 'Home ' ? 'selected' : ''}>Home</option>
                            <option value="Away " ${prefixSelected === 'Away ' ? 'selected' : ''}>Away</option>
                        </select>
                        <input type="text" class="form-control form-control-sm" name="foe_rest" value="${(gameData.foe_rest || '').replace(/"/g, '&quot;')}" placeholder="Foe Rest" style="flex: 0 0 80px;">
                        <select class="form-select form-select-sm" name="team_id" style="flex: 1;" required>
                            ${teamOptions}
                        </select>
                    </div>
                </td>
                <td><input type="text" class="form-control form-control-sm" name="marg" value="${(gameData.marg || '').replace(/"/g, '&quot;')}" placeholder=""></td>
                <td><input type="text" class="form-control form-control-sm" name="rvng" value="${(gameData.rvng || '').replace(/"/g, '&quot;')}" placeholder="Y1"></td>
                <td><input type="date" class="form-control form-control-sm" name="date" value="${dateValue}"></td>
                <td><input type="text" class="form-control form-control-sm text-center" name="result" value="${(gameData.result || '').replace(/"/g, '&quot;')}" placeholder="W/L" maxlength="1" style="width: 50px;"></td>
                <td><input type="text" class="form-control form-control-sm" name="pf_pa" value="${(gameData.pf_pa || '').replace(/"/g, '&quot;')}" placeholder="116-117"></td>
                <td><input type="text" class="form-control form-control-sm" name="line" value="${(gameData.line || '').replace(/"/g, '&quot;')}" placeholder="-5"></td>
                <td><input type="text" class="form-control form-control-sm" name="role" value="${(gameData.role || '').replace(/"/g, '&quot;')}" placeholder="HFL"></td>
                <td><input type="text" class="form-control form-control-sm" name="ou" value="${(gameData.ou || '').replace(/"/g, '&quot;')}" placeholder="230"></td>
                <td>
                    <select class="form-select form-select-sm" name="ou_result">
                        <option value="">--</option>
                        <option value="OVR" ${(gameData.ou_result || '').toUpperCase() === 'OVR' ? 'selected' : ''}>OVR</option>
                        <option value="Und" ${(gameData.ou_result || '').toUpperCase() === 'UND' ? 'selected' : ''}>Und</option>
                    </select>
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-danger remove-game-row" title="Remove Game">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
        $('#scheduledGamesBody').append(row);
    }

    // Get scheduled games data
    function getScheduledGamesData() {
        const games = [];
        $('#scheduledGamesBody tr').each(function() {
            const row = $(this);
            const opponentPrefix = row.find('select[name="opponent_prefix"]').val() || '';
            const selectedTeamId = row.find('select[name="team_id"]').val();
            const selectedTeam = nbaTeams.find(t => t.team_id == selectedTeamId);
            
            if (!selectedTeamId || !selectedTeam) {
                return; // Skip if no team selected
            }
            
            // Extract site (Home or Away) from prefix
            const site = opponentPrefix.trim().replace(' ', ''); // Remove trailing space if any
            const siteValue = site === 'Home' ? 'Home' : (site === 'Away' ? 'Away' : '');
            
            const game = {
                team_id: parseInt(selectedTeamId),
                site: siteValue, // Store Home or Away separately
                foe_rest: row.find('input[name="foe_rest"]').val() || '',
                marg: row.find('input[name="marg"]').val() || '',
                rvng: row.find('input[name="rvng"]').val() || '',
                date: row.find('input[name="date"]').val() || '',
                result: row.find('input[name="result"]').val() || '',
                pf_pa: row.find('input[name="pf_pa"]').val() || '',
                line: row.find('input[name="line"]').val() || '',
                role: row.find('input[name="role"]').val() || '',
                ou: row.find('input[name="ou"]').val() || '',
                ou_result: row.find('select[name="ou_result"]').val() || ''
            };
            
            games.push(game);
        });
        return games;
    }

    // Add game button handler
    $(document).on('click', '#addScheduledGameBtn', function() {
        addScheduledGameRow();
    });

    // Remove game row handler
    $(document).on('click', '.remove-game-row', function() {
        $(this).closest('tr').remove();
        // Update row numbers after removal
        updateRowNumbers();
    });
    
    // Update row numbers function
    function updateRowNumbers() {
        $('#scheduledGamesBody tr').each(function(index) {
            $(this).find('td:first').text(index + 1);
        });
    }
    
    // Initialize SortableJS for drag and drop
    let sortableInstance = null;
    
    function initializeSortable() {
        const tbody = document.getElementById('scheduledGamesBody');
        if (tbody && !sortableInstance) {
            // Find the scrollable container (table-responsive div)
            const scrollableContainer = tbody.closest('.table-responsive');
            
            sortableInstance = new Sortable(tbody, {
                handle: '.drag-handle',
                animation: 150,
                ghostClass: 'sortable-ghost',
                scroll: scrollableContainer || true,
                scrollSensitivity: 50,
                scrollSpeed: 20,
                bubbleScroll: true,
                forceFallback: false,
                onEnd: function(evt) {
                    // Update row numbers after drag ends
                    updateRowNumbers();
                }
            });
        }
    }
    
    // Initialize sortable when modal is shown
    $('#boxesModal').on('shown.bs.modal', function() {
        // Wait a bit for rows to be loaded
        setTimeout(function() {
            initializeSortable();
        }, 500);
    });
    
    // Clean up sortable when modal is hidden
    $('#boxesModal').on('hidden.bs.modal', function() {
        if (sortableInstance) {
            sortableInstance.destroy();
            sortableInstance = null;
        }
        // Reset all teams loaded flag so data reloads next time
        allTeamsLoaded = false;
    });
    
    // Re-initialize sortable after adding a new row
    $(document).on('click', '#addScheduledGameBtn', function() {
        setTimeout(function() {
            if (sortableInstance) {
                sortableInstance.destroy();
                sortableInstance = null;
            }
            initializeSortable();
            updateRowNumbers();
        }, 100);
    });
    
    // Re-initialize sortable after removing a row
    $(document).on('click', '.remove-game-row', function() {
        setTimeout(function() {
            if (sortableInstance) {
                sortableInstance.destroy();
                sortableInstance = null;
            }
            initializeSortable();
        }, 50);
    });
    
    });
</script>

<!-- Boxes Modal -->
<div class="modal fade" id="boxesModal" tabindex="-1" aria-labelledby="boxesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" style="max-width: 95%; width: 95%; height: 95vh; max-height: 95vh; margin: 2.5vh auto;">
        <div class="modal-content shadow-lg border-0" style="height: 100%; display: flex; flex-direction: column;">
            <div class="modal-header bg-gradient-primary text-white border-0" style="background: #0b2545; flex-shrink: 0;">
                <div class="d-flex align-items-center">
                    <i class="fas fa-chart-line me-2 fs-5"></i>
                    <h5 class="modal-title mb-0 fw-bold" id="boxesModalLabel">Edit ATS Results</h5>
                    <span class="badge bg-light text-dark ms-3" id="boxes_team_name_badge"></span>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body bg-light" style="flex: 1; overflow-y: auto; position: relative; min-height: 0; padding-top: 0;">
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
                        padding: 1rem;
                        background: white;
                    }
                    .ats-subsection-title {
                        font-size: 0.85rem;
                        font-weight: 600;
                        color: #495057;
                        text-transform: uppercase;
                        letter-spacing: 0.5px;
                        margin-bottom: 0.75rem;
                        padding-bottom: 0.4rem;
                        border-bottom: 2px solid #e9ecef;
                    }
                    .ats-form-group {
                        margin-bottom: 0.75rem;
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
                        border: 2px solid #212529;
                        border-radius: 6px;
                        padding: 0.5rem 0.75rem;
                        font-size: 0.9rem;
                        transition: all 0.2s;
                        font-weight: 500;
                    }
                    .ats-form-input:focus {
                        border-color: #ff6b2c;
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
                        flex-wrap: wrap;
                    }
                    #boxesModalTabsContent .tab-pane:not(.show) {
                        display: none !important;
                    }
                    #boxesModalTabsContent .tab-pane.show {
                        display: block !important;
                    }
                    #boxesModalTabsContent > [id$="Template"] {
                        display: none !important;
                    }
                    #pills-nba-sched .table-responsive {
                        max-height: min(58vh, 640px);
                        overflow: auto;
                        -webkit-overflow-scrolling: touch;
                    }
                    @media (max-width: 767px) {
                        #boxesModal .modal-dialog {
                            max-width: 100% !important;
                            width: 100% !important;
                            height: 100vh !important;
                            max-height: 100vh !important;
                            margin: 0 auto !important;
                        }
                        #boxesModalTabs .nav-link {
                            font-size: 12px;
                            padding: 8px 10px;
                        }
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
                        <button class="nav-link" id="dayofweek-tab" data-bs-toggle="tab" data-bs-target="#dayofweek-pane" type="button" role="tab" aria-controls="dayofweek-pane" aria-selected="false">
                            <i class="fas fa-calendar-day me-2"></i>Day Of Week
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="schedule-tab" data-bs-toggle="tab" data-bs-target="#schedule-pane" type="button" role="tab" aria-controls="schedule-pane" aria-selected="false">
                            <i class="fas fa-calendar-check me-2"></i>Scheduled Games
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tendency-tab" data-bs-toggle="tab" data-bs-target="#tendency-pane" type="button" role="tab" aria-controls="tendency-pane" aria-selected="false">
                            <i class="fas fa-edit me-2"></i>Tendency
                        </button>
                    </li>
                </ul>

                <!-- Tabs Content -->
                <div class="tab-content" id="boxesModalTabsContent">
                    <!-- Tab 1: Stats & Results -->
                    <div class="tab-pane fade show active" id="stats-pane" role="tabpanel" aria-labelledby="stats-tab">
                    </div>
                    <!-- End of Tab 1: Stats & Results -->
                    
                    <!-- Hidden template for team section (will be cloned) -->
                    <div id="teamSectionTemplate" style="display: none;">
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
                                            <i class="fas fa-chart-line me-2 text-primary"></i>Left
                                        </div>
                                        <div class="ats-form-group">
                                            <label class="ats-form-label">PPG</label>
                                            <input type="text" class="form-control ats-form-input" id="rushing_ppg" placeholder="0">
                                        </div>
                                        <div class="ats-form-group">
                                            <label class="ats-form-label">FG%</label>
                                            <input type="text" class="form-control ats-form-input" id="rushing_fg_percent" placeholder="0.0">
                                        </div>
                                        <div class="ats-form-group">
                                            <label class="ats-form-label">3PT%</label>
                                            <input type="text" class="form-control ats-form-input" id="rushing_3pt_percent" placeholder="0">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="ats-subsection-title">
                                            <i class="fas fa-chart-bar me-2 text-info"></i>Right
                                        </div>
                                        <div class="ats-form-group">
                                            <label class="ats-form-label">3PT%</label>
                                            <input type="text" class="form-control ats-form-input" id="rushing_right_3pt_percent" placeholder="0">
                                        </div>
                                        <div class="ats-form-group">
                                            <label class="ats-form-label">ASST</label>
                                            <input type="text" class="form-control ats-form-input" id="rushing_asst" placeholder="0">
                                        </div>
                                        <div class="ats-form-group">
                                            <label class="ats-form-label">TOPG</label>
                                            <input type="text" class="form-control ats-form-input" id="rushing_topg" placeholder="0">
                                        </div>
                                    </div>
                                </div>
                                <div class="ats-divider"></div>
                                <div class="ats-subsection-title"><i class="fas fa-calendar me-2 text-success"></i>2025</div>
                                <div class="row g-4">
                                    <div class="col-md-4">
                                        <div class="ats-form-group">
                                            <label class="ats-form-label">Wins</label>
                                            <input type="text" class="form-control ats-form-input" id="rushing_2025_wins" placeholder="0">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="ats-form-group">
                                            <label class="ats-form-label">SU</label>
                                            <input type="text" class="form-control ats-form-input" id="rushing_su" placeholder="1-0">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="ats-form-group">
                                            <label class="ats-form-label">ATS</label>
                                            <input type="text" class="form-control ats-form-input" id="rushing_ats" placeholder="1-0">
                                        </div>
                                    </div>
                                </div>
                                <div class="ats-divider"></div>
                                <div class="ats-subsection-title"><i class="fas fa-calendar me-2 text-warning"></i>2024</div>
                                <div class="row g-4">
                                    <div class="col-md-4">
                                        <div class="ats-form-group">
                                            <label class="ats-form-label">Wins</label>
                                            <input type="text" class="form-control ats-form-input" id="rushing_2024_wins" placeholder="0">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="ats-form-group">
                                            <label class="ats-form-label">SU</label>
                                            <input type="text" class="form-control ats-form-input" id="rushing_2024_su" placeholder="0-0">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="ats-form-group">
                                            <label class="ats-form-label">ATS</label>
                                            <input type="text" class="form-control ats-form-input" id="rushing_2024_ats" placeholder="0-0">
                                        </div>
                                    </div>
                                </div>
                                <div class="ats-form-group mt-3">
                                    <label class="ats-form-label">2024 1st Place</label>
                                    <input type="text" class="form-control ats-form-input" id="rushing_2024_first_place" placeholder="">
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
                    <!-- End of team section template -->

                    <!-- Tab 2: Day Of Week -->
                    <div class="tab-pane fade" id="dayofweek-pane" role="tabpanel" aria-labelledby="dayofweek-tab">
                    </div>
                    <!-- End of Tab 2: Day Of Week -->
                    
                    <!-- Hidden template for Day Of Week section (will be cloned) -->
                    <div id="dayOfWeekSectionTemplate" style="display: none;">
                        <!-- DAY OF WEEK Section -->
                        <div class="card ats-section-card">
                            <div class="ats-section-header text-white" style="background: #0b2545;">
                                <i class="fas fa-calendar-day me-2"></i>
                                2022 $ATS DAYS OF THE WEEK
                            </div>
                            <div class="ats-section-body">
                                <!-- Days of the Week -->
                                <div class="ats-subsection-title mb-3">
                                    <i class="fas fa-calendar-alt me-2 text-primary"></i>Days of the Week
                                </div>
                                <div class="row g-2 mb-4">
                                    <div class="col">
                                        <div class="ats-form-group">
                                            <label class="ats-form-label">Mon</label>
                                            <input type="text" class="form-control ats-form-input" id="dow_mon" placeholder="1">
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="ats-form-group">
                                            <label class="ats-form-label">Tue</label>
                                            <input type="text" class="form-control ats-form-input" id="dow_tue" placeholder="1">
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="ats-form-group">
                                            <label class="ats-form-label">Wed</label>
                                            <input type="text" class="form-control ats-form-input" id="dow_wed" placeholder="1">
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="ats-form-group">
                                            <label class="ats-form-label">Thu</label>
                                            <input type="text" class="form-control ats-form-input" id="dow_thu" placeholder="1">
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="ats-form-group">
                                            <label class="ats-form-label">Fri</label>
                                            <input type="text" class="form-control ats-form-input" id="dow_fri" placeholder="1">
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="ats-form-group">
                                            <label class="ats-form-label">Sat</label>
                                            <input type="text" class="form-control ats-form-input" id="dow_sat" placeholder="1">
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="ats-form-group">
                                            <label class="ats-form-label">Sun</label>
                                            <input type="text" class="form-control ats-form-input" id="dow_sun" placeholder="1">
                                        </div>
                                    </div>
                                </div>

                                <div class="ats-divider"></div>

                                <!-- Active Divisions -->
                                <div class="ats-subsection-title mb-3">
                                    <i class="fas fa-star me-2 text-warning"></i>Active Divisions
                                </div>
                                <div class="row g-3 mb-4">
                                    <div class="col-md-12">
                                        <div class="ats-form-group">
                                            <label class="ats-form-label">Active Division</label>
                                            <select class="form-select ats-form-input" id="dow_active_division">
                                                <option value="">-- Select Division --</option>
                                                <optgroup label="Eastern Conference">
                                                    <option value="Atlantic">Atlantic</option>
                                                    <option value="Central">Central</option>
                                                    <option value="S East">S East</option>
                                                </optgroup>
                                                <optgroup label="Western Conference">
                                                    <option value="N West">N West</option>
                                                    <option value="Pacific">Pacific</option>
                                                    <option value="S West">S West</option>
                                                </optgroup>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="ats-divider"></div>

                                <!-- Eastern Conference -->
                                <div class="ats-subsection-title mb-3">
                                    <i class="fas fa-map-marker-alt me-2 text-info"></i>Eastern Conference
                                </div>
                                <div class="row g-3 mb-4">
                                    <div class="col-md-4">
                                        <div class="ats-form-group">
                                            <label class="ats-form-label">Atlantic</label>
                                            <input type="text" class="form-control ats-form-input" id="dow_atlantic" placeholder="0-3">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="ats-form-group">
                                            <label class="ats-form-label">Central</label>
                                            <input type="text" class="form-control ats-form-input" id="dow_central" placeholder="2-3">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="ats-form-group">
                                            <label class="ats-form-label">S East</label>
                                            <input type="text" class="form-control ats-form-input" id="dow_seast" placeholder="3-0">
                                        </div>
                                    </div>
                                </div>

                                <div class="ats-divider"></div>

                                <!-- Western Conference -->
                                <div class="ats-subsection-title mb-3">
                                    <i class="fas fa-map-marker-alt me-2 text-warning"></i>Western Conference
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <div class="ats-form-group">
                                            <label class="ats-form-label">N West</label>
                                            <input type="text" class="form-control ats-form-input" id="dow_nwest" placeholder="0-0">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="ats-form-group">
                                            <label class="ats-form-label">Pacific</label>
                                            <input type="text" class="form-control ats-form-input" id="dow_pacific" placeholder="0-0">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="ats-form-group">
                                            <label class="ats-form-label">S West</label>
                                            <input type="text" class="form-control ats-form-input" id="dow_swest" placeholder="1-0">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End of Day Of Week template -->

                    <!-- Tab 3: Scheduled Games -->
                    <div class="tab-pane fade" id="schedule-pane" role="tabpanel" aria-labelledby="schedule-tab">
                    </div>
                    <!-- End of Tab 3: Scheduled Games -->
                    
                    <!-- Hidden template for Scheduled Games section (will be cloned) -->
                    <div id="scheduledGamesSectionTemplate" style="display: none;">
                        <!-- SCHEDULED GAMES Section -->
                        <div class="card ats-section-card" style="flex: 1; display: flex; flex-direction: column; min-height: 0;">
                            <div class="ats-section-header text-white" style="background: #0b2545; flex-shrink: 0;">
                                <i class="fas fa-calendar-check me-2"></i>
                                SCHEDULED GAMES
                            </div>
                            <div class="ats-section-body" style="flex: 1; display: flex; flex-direction: column; min-height: 0; overflow: hidden;">
                                <div class="d-flex justify-content-between align-items-center mb-3" style="flex-shrink: 0;">
                                    <h6 class="mb-0">Game Schedule</h6>
                                    <button type="button" class="btn btn-sm btn-success" id="addScheduledGameBtn">
                                        <i class="fas fa-plus me-1"></i>Add Game
                                    </button>
                                </div>
                                <div class="table-responsive" style="flex: 1; overflow-y: auto; min-height: 0;">
                                    <table class="table table-bordered table-sm table-hover" id="scheduledGamesTable" style="margin-bottom: 0;">
                                        <thead class="table-light" style="position: sticky; top: 0; z-index: 10; background-color: #f8f9fa;">
                                            <tr>
                                                <th style="min-width: 50px; text-align: center;">#</th>
                                                <th style="min-width: 30px; text-align: center;"><i class="fas fa-grip-vertical"></i></th>
                                                <th style="min-width: 380px;">SITE/FOE</th>
                                                <th style="min-width: 60px;">Marg</th>
                                                <th style="min-width: 60px;">RVNG</th>
                                                <th style="min-width: 120px;">DATE</th>
                                                <th style="min-width: 50px;">SU</th>
                                                <th style="min-width: 100px;">PF-PA</th>
                                                <th style="min-width: 70px;">LINE</th>
                                                <th style="min-width: 70px;">ROLE</th>
                                                <th style="min-width: 70px;">OU</th>
                                                <th style="min-width: 90px;">OU Result</th>
                                                <th style="min-width: 80px;">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="scheduledGamesBody">
                                            <!-- Games will be added here dynamically -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End of Scheduled Games template -->
                    
                    <!-- Tab 4: Tendency -->
                    <div class="tab-pane fade" id="tendency-pane" role="tabpanel" aria-labelledby="tendency-tab">
                    </div>
                    <!-- End of Tab 4: Tendency -->
                    
                    <!-- Hidden template for Tendency section (will be cloned) -->
                    <div id="tendencySectionTemplate" style="display: none;">
                        <!-- TENDENCY Section -->
                        <div class="card ats-section-card">
                            <div class="ats-section-header text-white" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                                <i class="fas fa-edit me-2"></i>
                                TENDENCY
                            </div>
                            <div class="ats-section-body">
                                <!-- Hidden team ID field -->
                                <input type="hidden" class="team-id-field-tendency" value="">
                                
                                <!-- G Default Selection -->
                                <div class="ats-subsection-title mb-3" style="display: none;">
                                    <i class="fas fa-cog me-2 text-primary"></i>G Default Selection
                                </div>
                                <div class="ats-form-group mb-4" style="display: none;">
                                    <label class="ats-form-label">G Default</label>
                                    <select class="form-select ats-form-input team-tendency-gtendy" data-team-id="" id="tendency_gtendy">
                                        <option value="">-- Select G --</option>
                                        <option value="G1">G1</option>
                                        <option value="G2">G2</option>
                                        <option value="G3">G3</option>
                                        <option value="G4">G4</option>
                                    </select>
                                </div>
                                
                                <div class="ats-divider" style="display: none;"></div>
                                
                                <!-- Tendencies Data Table -->
                                <div class="ats-subsection-title mb-3">
                                    <i class="fas fa-list-ul me-2 text-primary"></i>Tendencies Data
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm">
                                        <thead class="table-light">
                                            <tr>
                                                <th style="width: 30%;">Description</th>
                                                <th style="width: 17.5%;">G1</th>
                                                <th style="width: 17.5%;">G2</th>
                                                <th style="width: 17.5%;">G3</th>
                                                <th style="width: 17.5%;">G4</th>
                                            </tr>
                                        </thead>
                                        <tbody class="team-tendency-tbody" data-team-id="">
                                            <!-- Rows will be added dynamically -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End of Tendency template -->
                </div>
                <!-- End of Tabs Content -->
                
            </div>
            <div class="modal-footer bg-white border-top border-2" style="flex-shrink: 0;">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Cancel
                </button>
                <button type="button" class="btn btn-primary px-4" id="saveBoxesBtn" style="background: #0b2545; border: none;">
                    <i class="fas fa-save me-2"></i>Save Changes
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // Function to scroll to top and open first accordion
    function scrollToTopAndOpenFirstAccordion(accordionId) {
        // Scroll to top of the modal content
        const modalContent = document.querySelector('#boxesModal .modal-body');
        if (modalContent) {
            modalContent.scrollTop = 0;
        }
        
        // Wait for tab to switch, then open first accordion
        setTimeout(function() {
            const accordion = document.querySelector(accordionId);
            if (accordion) {
                // Find the first accordion item
                const firstAccordionItem = accordion.querySelector('.accordion-item:first-child');
                if (firstAccordionItem) {
                    const firstButton = firstAccordionItem.querySelector('.accordion-button');
                    const firstCollapse = firstAccordionItem.querySelector('.accordion-collapse');
                    
                    if (firstButton && firstCollapse) {
                        // Check if it's already open
                        if (firstButton.classList.contains('collapsed')) {
                            // Open it using Bootstrap's collapse API
                            const bsCollapse = new bootstrap.Collapse(firstCollapse, {
                                show: true
                            });
                        }
                    }
                }
            }
        }, 150);
    }
    
    // Add event listeners to tab buttons
    $(document).on('click', '#stats-tab, #dayofweek-tab, #schedule-tab', function() {
        const tabId = $(this).attr('id');
        let accordionId = '';
        
        // Map tab to accordion
        if (tabId === 'stats-tab') {
            accordionId = '#allTeamsAccordion';
        } else if (tabId === 'dayofweek-tab') {
            accordionId = '#allTeamsDayOfWeekAccordion';
        } else if (tabId === 'schedule-tab') {
            accordionId = '#allTeamsScheduledGamesAccordion';
        }
        
        if (accordionId) {
            scrollToTopAndOpenFirstAccordion(accordionId);
        }
    });
    
    // Image preview handler for tendency images
    $(document).on('change', '.tendency-image', function() {
        const selectedValue = $(this).val();
        const previewId = $(this).data('preview');
        if (!previewId) return;
        const $previewImg = $('#' + previewId);
        const baseUrl = '{{ url("/") }}';
        
        if (selectedValue && selectedValue !== '') {
            $previewImg.attr('src', baseUrl + '/img/adds/' + selectedValue);
            $previewImg.show();
        } else {
            $previewImg.hide();
        }
    });
    
    // Also listen to Bootstrap's shown.bs.tab event for more reliable timing
    $('#boxesModalTabs button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
        const targetId = $(e.target).attr('data-bs-target');
        let accordionId = '';
        
        // Map tab pane to accordion
        if (targetId === '#stats-pane') {
            accordionId = '#allTeamsAccordion';
        } else if (targetId === '#dayofweek-pane') {
            accordionId = '#allTeamsDayOfWeekAccordion';
        } else if (targetId === '#schedule-pane') {
            accordionId = '#allTeamsScheduledGamesAccordion';
        }
        
        if (accordionId) {
            const modalContent = document.querySelector('#boxesModal .modal-body');
            if (modalContent) {
                modalContent.scrollTop = 0;
            }
            const pane = document.querySelector(targetId);
            if (pane) {
                pane.scrollTop = 0;
            }
            
            // Open first accordion
            setTimeout(function() {
                const accordion = document.querySelector(accordionId);
                if (accordion) {
                    const firstAccordionItem = accordion.querySelector('.accordion-item:first-child');
                    if (firstAccordionItem) {
                        const firstButton = firstAccordionItem.querySelector('.accordion-button');
                        const firstCollapse = firstAccordionItem.querySelector('.accordion-collapse');
                        
                        if (firstButton && firstCollapse && firstButton.classList.contains('collapsed')) {
                            const bsCollapse = new bootstrap.Collapse(firstCollapse, {
                                show: true
                            });
                        }
                    }
                }
            }, 50);
        }
    });
</script>

    
</div>

@push('scripts')
<script>
(function ($) {
  function initFc4OpponentSelects() {
    if (!$.fn.select2) {
      return;
    }
    $('.fc4-page .foe-select, .fc4-page .foe-play-select').each(function () {
      var $el = $(this);
      if ($el.hasClass('select2-hidden-accessible')) {
        return;
      }
      $el.select2({
        theme: 'bootstrap-5',
        width: '100%',
        placeholder: 'Select Opponent',
        allowClear: true,
        dropdownParent: $(document.body),
      });
      if ($el.prop('disabled')) {
        $el.prop('disabled', true).trigger('change.select2');
      }
    });
  }
  $(function () {
    initFc4OpponentSelects();
  });
})(jQuery);
</script>
@endpush

@endsection
