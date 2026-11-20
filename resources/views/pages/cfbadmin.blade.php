@extends('auth.layouts')

@section('content')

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
    
    .cfb-team-select + .select2 .select2-selection {
        min-height: 44px;
        display: flex;
        align-items: center;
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

@include('partials.twomins-board-modal-styles')

<div class="container-fluid">
    <!-- Professional Header -->
    <div class="page-header">
        <div class="p-2">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active">CFB2Mins Settings</li>
                </ol>
            </nav>
            <h1>CFB2Mins</h1>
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

                      <!-- Today's Settings Section -->
                      <div class="main-card">
                          <div class="section-header d-flex justify-content-between align-items-center">
                              <h5 class="section-title">
                                  <i class="bi bi-calendar-day"></i>
                                  TODAY'S TAB SETTINGS
                              </h5>
                              <!-- Buttons aligned to the right -->
                              <div>
                                  <button type="button" class="btn btn-success me-2" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
                                      <i class="bi-plus-circle me-2"></i>Add New CFB2Mins
                                  </button>
                                  <button type="button" class="btn btn-primary set_yesterday">
                                      <i class="bi-bookmark-plus-fill me-2"></i>Set this as Yesterday Data
                                  </button>
                              </div>
                          </div>
                          
                          <div class="card-body p-3">



                                <!-- Table with stripped rows -->
                                <div id="show_settings">
                                  <div style="text-align:center;">
                                    <div class="spinner-grow" role="status">
                                      <span class="visually-hidden">Loading...</span>
                                    </div>
                                  </div>
                                </div>
                                <!-- End Table with stripped rows -->
                              </div>
                            </div>

                      <!-- The Good Section -->
                      <div class="main-card">
                          <div class="section-header">
                              <h5 class="section-title">
                                  <i class="bi bi-check-circle"></i>
                                  The Good
                              </h5>
                          </div>
                          
                          <div class="card-body p-3">
                                <!-- Table with stripped rows -->
                                <div class="card-body" id="show_all_employees_good">
                                  <div style="text-align:center;">
                                    <div class="spinner-grow" role="status">
                                      <span class="visually-hidden">Loading...</span>
                                    </div>
                                  </div>
                                </div>
                                <!-- End Table with stripped rows -->
                              </div>
                            </div>

                      <!-- The Bad Section -->
                      <div class="main-card">
                          <div class="section-header">
                              <h5 class="section-title">
                                  <i class="bi bi-x-circle"></i>
                                  The Bad
                              </h5>
                          </div>
                          
                          <div class="card-body p-3">
                                <!-- Table with stripped rows -->
                                <div class="card-body" id="show_all_employees_bad">
                                  <div style="text-align:center;">
                                    <div class="spinner-grow" role="status">
                                      <span class="visually-hidden">Loading...</span>
                                    </div>
                                  </div>
                                </div>
                                <!-- End Table with stripped rows -->
                              </div>
                            </div>

                      <!-- The Ugly Section -->
                      <div class="main-card">
                          <div class="section-header">
                              <h5 class="section-title">
                                  <i class="bi bi-exclamation-triangle"></i>
                                  The Ugly
                              </h5>
                          </div>
                          
                          <div class="card-body p-3">
                                <!-- Table with stripped rows -->
                                <div class="card-body" id="show_all_employees_ugly">
                                  <div style="text-align:center;">
                                    <div class="spinner-grow" role="status">
                                      <span class="visually-hidden">Loading...</span>
                                    </div>
                                  </div>
                                </div>
                                <!-- End Table with stripped rows -->
                              </div>
                            </div>

                      <!-- The TV Good Section -->
                      <div class="main-card">
                          <div class="section-header">
                              <h5 class="section-title">
                                  <i class="bi bi-tv"></i>
                                  The TV Good
                              </h5>
                          </div>
                          
                          <div class="card-body p-3">
                                <!-- Table with stripped rows -->
                                <div class="card-body" id="show_all_tvgood">
                                  <div style="text-align:center;">
                                    <div class="spinner-grow" role="status">
                                      <span class="visually-hidden">Loading...</span>
                                    </div>
                                  </div>
                                </div>
                                <!-- End Table with stripped rows -->
                              </div>
                            </div>
                            
                      <!-- The TV Bad Section -->
                      <div class="main-card">
                          <div class="section-header">
                              <h5 class="section-title">
                                  <i class="bi bi-tv"></i>
                                  The TV Bad
                              </h5>
                          </div>
                          
                          <div class="card-body p-3">
                                <!-- Table with stripped rows -->
                                <div class="card-body" id="show_all_tvbad">
                                  <div style="text-align:center;">
                                    <div class="spinner-grow" role="status">
                                      <span class="visually-hidden">Loading...</span>
                                    </div>
                                  </div>
                                </div>
                                <!-- End Table with stripped rows -->
                              </div>
                            </div>

                      <!-- Misc Section -->
                      <div class="main-card">
                          <div class="section-header">
                              <h5 class="section-title">
                                  <i class="bi bi-list-ul"></i>
                                  Misc
                              </h5>
                          </div>
                          
                          <div class="card-body p-3">
                                <!-- Table with stripped rows -->
                                <div class="card-body" id="show_all_employees_misc">
                                  <div style="text-align:center;">
                                    <div class="spinner-grow" role="status">
                                      <span class="visually-hidden">Loading...</span>
                                    </div>
                                  </div>
                                </div>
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

                      <!-- Yesterday's Settings Section -->
                      <div class="main-card">
                          <div class="section-header">
                              <h5 class="section-title">
                                  <i class="bi bi-calendar-day"></i>
                                  YESTERDAY'S TAB SETTINGS
                              </h5>
                          </div>
                          
                          <div class="card-body p-3">

                                <!-- Table with stripped rows -->
                                <div class="card-body" id="show_settings_yday">
                                  <div style="text-align:center;">
                                    <div class="spinner-grow" role="status">
                                      <span class="visually-hidden">Loading...</span>
                                    </div>
                                  </div>
                                </div>
                                <!-- End Table with stripped rows -->
                              </div>
                            </div>

                      <!-- The Good Yday Section -->
                      <div class="main-card">
                          <div class="section-header">
                              <h5 class="section-title">
                                  <i class="bi bi-check-circle"></i>
                                  The Good
                              </h5>
                          </div>
                          
                          <div class="card-body p-3">
                                <!-- Table with stripped rows -->
                                <div class="card-body" id="show_all_employees_good_yday">
                                  <div style="text-align:center;">
                                    <div class="spinner-grow" role="status">
                                      <span class="visually-hidden">Loading...</span>
                                    </div>
                                  </div>
                                </div>
                                <!-- End Table with stripped rows -->
                              </div>
                            </div>

                      <!-- The Bad Yday Section -->
                      <div class="main-card">
                          <div class="section-header">
                              <h5 class="section-title">
                                  <i class="bi bi-x-circle"></i>
                                  The Bad
                              </h5>
                          </div>
                          
                          <div class="card-body p-3">
                                <!-- Table with stripped rows -->
                                <div class="card-body" id="show_all_employees_bad_yday">
                                  <div style="text-align:center;">
                                    <div class="spinner-grow" role="status">
                                      <span class="visually-hidden">Loading...</span>
                                    </div>
                                  </div>
                                </div>
                                <!-- End Table with stripped rows -->
                              </div>
                            </div>

                      <!-- The Ugly Yday Section -->
                      <div class="main-card">
                          <div class="section-header">
                              <h5 class="section-title">
                                  <i class="bi bi-exclamation-triangle"></i>
                                  The Ugly
                              </h5>
                          </div>
                          
                          <div class="card-body p-3">
                                <!-- Table with stripped rows -->
                                <div class="card-body" id="show_all_employees_ugly_yday">
                                  <div style="text-align:center;">
                                    <div class="spinner-grow" role="status">
                                      <span class="visually-hidden">Loading...</span>
                                    </div>
                                  </div>
                                </div>
                                <!-- End Table with stripped rows -->
                              </div>
                            </div>

                      <!-- The TV Good Yday Section -->
                      <div class="main-card">
                          <div class="section-header">
                              <h5 class="section-title">
                                  <i class="bi bi-tv"></i>
                                  The TV Good
                              </h5>
                          </div>
                          
                          <div class="card-body p-3">
                                <!-- Table with stripped rows -->
                                <div class="card-body" id="show_all_tvgood_yday">
                                  <div style="text-align:center;">
                                    <div class="spinner-grow" role="status">
                                      <span class="visually-hidden">Loading...</span>
                                    </div>
                                  </div>
                                </div>
                                <!-- End Table with stripped rows -->
                              </div>
                            </div>
                            
                      <!-- The TV Bad Yday Section -->
                      <div class="main-card">
                          <div class="section-header">
                              <h5 class="section-title">
                                  <i class="bi bi-tv"></i>
                                  The TV Bad
                              </h5>
                          </div>
                          
                          <div class="card-body p-3">
                                <!-- Table with stripped rows -->
                                <div class="card-body" id="show_all_tvbad_yday">
                                  <div style="text-align:center;">
                                    <div class="spinner-grow" role="status">
                                      <span class="visually-hidden">Loading...</span>
                                    </div>
                                  </div>
                                </div>
                                <!-- End Table with stripped rows -->
                              </div>
                            </div>

                      <!-- Misc Yday Section -->
                      <div class="main-card">
                          <div class="section-header d-flex justify-content-between align-items-center">
                              <h5 class="section-title">
                                  <i class="bi bi-list-ul"></i>
                                  Misc
                              </h5>
                              <div>
                                  <button type="button" class="btn btn-primary set_ghost">
                                      <i class="bi-bookmark-plus-fill me-2"></i>Set All to Ghost
                                  </button>
                              </div>
                          </div>
                          
                          <div class="card-body p-3">
                                <!-- Table with stripped rows -->
                                <div class="card-body" id="show_all_employees_misc_yday">
                                  <div style="text-align:center;">
                                    <div class="spinner-grow" role="status">
                                      <span class="visually-hidden">Loading...</span>
                                    </div>
                                  </div>
                                </div>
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



    <!-- Main content -->
    <section class="content">
  {{-- new employee modal --}}
<div class="modal fade tmm-modal" id="addEmployeeModal" tabindex="-1" aria-labelledby="addEmployeeModalLabel"
  data-bs-backdrop="static" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addEmployeeModalLabel">Add CFB2Mins</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="#" method="POST" id="add_employee_form" enctype="multipart/form-data">
        @csrf
        <div class="modal-body tmm-modal__body">
          <div class="tmm-modal__section">
            <p class="tmm-modal__section-title">Matchup</p>
            <div class="tmm-modal__grid tmm-modal__grid--2">
              <div class="tmm-modal__field">
                <label for="team_id">Team</label>
                <select name="team_id" id="team_id" class="form-control cfb-team-select" required>
                  <option value="">Select Team</option>
                @foreach($teamsData as $teamName)
                    <option value="{{ $teamName->id }}">{{ $teamName->team_fullname }}</option>
                @endforeach
                </select>
              </div>
              <div class="tmm-modal__field">
                <label for="category">Category</label>
                <select name="category" id="category" class="form-control" required>
                  <option value="The Good">The Good</option>
                  <option value="The Bad">The Bad</option>
                  <option value="The Ugly">The Ugly</option>
                  <option value="The TV Good">The TV Good</option>
                  <option value="The TV Bad">The TV Bad</option>
                  <option value="Misc">Misc</option>
                </select>
              </div>
            </div>
          </div>
          <div class="tmm-modal__section">
            <p class="tmm-modal__section-title">Record</p>
            <div class="tmm-modal__grid tmm-modal__grid--4">
              <div class="tmm-modal__field">
                <label for="mrt">MRT</label>
                <input type="text" name="mrt" id="mrt" class="form-control" placeholder="0-0">
              </div>
              <div class="tmm-modal__field">
                <label for="one_loss">One Loss</label>
                <input type="text" name="one_loss" id="one_loss" class="form-control" placeholder="0-0">
              </div>
              <div class="tmm-modal__field">
                <label for="two_loss">Two Loss</label>
                <input type="text" name="two_loss" id="two_loss" class="form-control" placeholder="0-0">
              </div>
              <div class="tmm-modal__field">
                <label for="type">Type</label>
                <input type="text" name="type" id="type" class="form-control" placeholder="ATS">
              </div>
            </div>
          </div>
          <div class="tmm-modal__section">
            <p class="tmm-modal__section-title">Note</p>
            <div class="tmm-modal__field">
              <label for="the_category">Middle Text</label>
              <input type="text" name="the_category" id="the_category" class="form-control" placeholder="Middle text">
            </div>
          </div>
          <div class="tmm-modal__section">
            <p class="tmm-modal__section-title">Line &amp; Play</p>
            <div class="tmm-modal__grid tmm-modal__grid--5">
              <div class="tmm-modal__field">
                <label for="line">Line</label>
                <input type="text" name="line" id="line" class="form-control" placeholder="0.0">
              </div>
              <div class="tmm-modal__field">
                <label for="play_on">Play On</label>
                <select name="play_on" id="play_on" class="form-control cfb-team-select">
                  <option value="">Select Opponent</option>
                @foreach($teamsData as $teamName)
                    <option value="{{ $teamName->id }}" data-logo="{{ asset($teamName->logo) }}">{{ $teamName->team_name ?? $teamName->team_fullname }}</option>
                @endforeach
                </select>
              </div>
              <div class="tmm-modal__field">
                <label for="avg_line">Avg Line</label>
                <input type="text" name="avg_line" id="avg_line" class="form-control" placeholder="0.0">
              </div>
              <div class="tmm-modal__field">
                <label for="avg_ldiff">Avg LDiff</label>
                <input type="text" name="avg_ldiff" id="avg_ldiff" class="form-control" placeholder="0.0">
              </div>
              <div class="tmm-modal__field">
                <label for="ytd">YTD</label>
                <input type="text" name="ytd" id="ytd" class="form-control" placeholder="0-0">
              </div>
            </div>
          </div>
          <div class="tmm-modal__section">
            <p class="tmm-modal__section-title">Game</p>
            <div class="tmm-modal__grid tmm-modal__grid--2">
              <div class="tmm-modal__field">
                <label for="game">Game Number</label>
                <input type="text" name="game" id="game" class="form-control" placeholder="Rotation number">
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" id="add_employee_btn" class="btn btn-primary">Add CFB2Mins</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- edit header modal --}}
<div class="modal fade tmm-modal" id="editheaderModal" tabindex="-1" aria-labelledby="editheaderModalLabel"
  data-bs-backdrop="static" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editheaderModalLabel">Edit Header</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="loadings">
        <div class="spinner-grow" role="status">
          <span class="visually-hidden">Loading...</span>
        </div>
      </div>
      <form action="#" method="POST" id="edit_header_form" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="header_id" id="header_id">
        <div class="modal-body tmm-modal__body">
          <div class="tmm-modal__section">
            <p class="tmm-modal__section-title">Board Date</p>
            <div class="tmm-modal__field">
              <label for="date_settings">Date</label>
              <input type="text" class="form-control" placeholder="Enter date" name="date_settings" id="date_settings">
            </div>
          </div>
          <div class="tmm-modal__section">
            <p class="tmm-modal__section-title">Yesterday W-L</p>
            <div class="tmm-modal__grid tmm-modal__grid--2">
              <div class="tmm-modal__field">
                <label for="yesterday_1_settings">Tally</label>
                <input type="text" name="yesterday_1_settings" id="yesterday_1_settings" class="form-control" placeholder="W-L">
              </div>
              <div class="tmm-modal__field">
                <label for="yesterday_2_settings">Detail</label>
                <input type="text" name="yesterday_2_settings" id="yesterday_2_settings" class="form-control" placeholder="Detail" required>
              </div>
            </div>
          </div>
          <div class="tmm-modal__section">
            <p class="tmm-modal__section-title">Week W-L</p>
            <div class="tmm-modal__grid tmm-modal__grid--2">
              <div class="tmm-modal__field">
                <label for="thisweek_1_settings">Tally</label>
                <input type="text" name="thisweek_1_settings" id="thisweek_1_settings" class="form-control" placeholder="W-L">
              </div>
              <div class="tmm-modal__field">
                <label for="thisweek_2_settings">Detail</label>
                <input type="text" name="thisweek_2_settings" id="thisweek_2_settings" class="form-control" placeholder="Detail" required>
              </div>
            </div>
            <div class="tmm-modal__field" style="margin-top: 0.75rem;">
              <label for="week_text">Week W-L Text</label>
              <input type="text" name="week_text" id="week_text" class="form-control" placeholder="Week label">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" id="edit_header_btn" class="btn btn-success">Update Header</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- edit employee modal --}}
<div class="modal fade tmm-modal" id="editEmployeeModal" tabindex="-1" aria-labelledby="editEmployeeModalLabel"
  data-bs-backdrop="static" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editEmployeeModalLabel">Edit CFB2Mins</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="loadings">
        <div class="spinner-grow" role="status">
          <span class="visually-hidden">Loading...</span>
        </div>
      </div>
      <form action="#" method="POST" id="edit_employee_form" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="emp_id" id="emp_id">
        <div class="modal-body tmm-modal__body">
          <div class="tmm-modal__section">
            <p class="tmm-modal__section-title">Matchup</p>
            <div class="tmm-modal__grid tmm-modal__grid--2">
              <div class="tmm-modal__field">
                <label for="team_update">Team</label>
                <select name="team_update" id="team_update" class="form-control cfb-team-select" required>
                  <option value="">Select Team</option>
                @foreach($teamsData as $teamName)
                    <option value="{{ $teamName->id }}">{{ $teamName->team_fullname }}</option>
                @endforeach
                </select>
              </div>
              <div class="tmm-modal__field">
                <label for="category_update">Category</label>
                <select name="category_update" id="category_update" class="form-control" required>
                  <option value="The Good">The Good</option>
                  <option value="The Bad">The Bad</option>
                  <option value="The Ugly">The Ugly</option>
                  <option value="The TV Good">The TV Good</option>
                  <option value="The TV Bad">The TV Bad</option>
                  <option value="Misc">Misc</option>
                </select>
              </div>
            </div>
          </div>
          <div class="tmm-modal__section">
            <p class="tmm-modal__section-title">Record</p>
            <div class="tmm-modal__grid tmm-modal__grid--4">
              <div class="tmm-modal__field">
                <label for="mrt_update">MRT</label>
                <input type="text" name="mrt_update" id="mrt_update" class="form-control" placeholder="0-0">
              </div>
              <div class="tmm-modal__field">
                <label for="one_loss_update">One Loss</label>
                <input type="text" name="one_loss_update" id="one_loss_update" class="form-control" placeholder="0-0">
              </div>
              <div class="tmm-modal__field">
                <label for="two_loss_update">Two Loss</label>
                <input type="text" name="two_loss_update" id="two_loss_update" class="form-control" placeholder="0-0">
              </div>
              <div class="tmm-modal__field">
                <label for="type_update">Type</label>
                <input type="text" name="type_update" id="type_update" class="form-control" placeholder="ATS">
              </div>
            </div>
          </div>
          <div class="tmm-modal__section">
            <p class="tmm-modal__section-title">Note</p>
            <div class="tmm-modal__field">
              <label for="the_category_update">Middle Text</label>
              <input type="text" name="the_category_update" id="the_category_update" class="form-control" placeholder="Middle text" required>
            </div>
          </div>
          <div class="tmm-modal__section">
            <p class="tmm-modal__section-title">Line &amp; Play</p>
            <div class="tmm-modal__grid tmm-modal__grid--5">
              <div class="tmm-modal__field">
                <label for="line_update">Line</label>
                <input type="text" name="line_update" id="line_update" class="form-control" placeholder="0.0">
              </div>
              <div class="tmm-modal__field">
                <label for="play_on_update">Play On</label>
                <select name="play_on_update" id="play_on_update" class="form-control cfb-team-select">
                  <option value="">Select Opponent</option>
                @foreach($teamsData as $teamName)
                    <option value="{{ $teamName->id }}" data-logo="{{ asset($teamName->logo) }}">{{ $teamName->team_name ?? $teamName->team_fullname }}</option>
                @endforeach
                </select>
              </div>
              <div class="tmm-modal__field">
                <label for="avg_line_update">Avg Line</label>
                <input type="text" name="avg_line_update" id="avg_line_update" class="form-control" placeholder="0.0">
              </div>
              <div class="tmm-modal__field">
                <label for="avg_ldiff_update">Avg LDiff</label>
                <input type="text" name="avg_ldiff_update" id="avg_ldiff_update" class="form-control" placeholder="0.0">
              </div>
              <div class="tmm-modal__field">
                <label for="ytd_update">YTD</label>
                <input type="text" name="ytd_update" id="ytd_update" class="form-control" placeholder="0-0">
              </div>
            </div>
          </div>
          <div class="tmm-modal__section">
            <p class="tmm-modal__section-title">Game</p>
            <div class="tmm-modal__grid tmm-modal__grid--2">
              <div class="tmm-modal__field">
                <label for="game_update">Game Number</label>
                <input type="text" name="game_update" id="game_update" class="form-control" placeholder="Rotation number">
              </div>
              <div class="tmm-modal__field" id="stat">
                <label for="team_status">Status</label>
                <select name="team_status" id="team_status" class="form-control">
                  <option value="">Select status</option>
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
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" id="edit_employee_btn" class="btn btn-success">Update CFB2Mins</button>
        </div>
      </form>
    </div>
  </div>
</div>

 
    </section>
    <!-- /.content -->
  <script src='https://cdn.jsdelivr.net/npm/jquery@3.7.0/dist/jquery.min.js'></script>
  <!-- <script src='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js'></script>  -->
  <!-- <script type="text/javascript" src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script> -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
    $(function() {
      function toast(icon, title) {
        Swal.fire({
          toast: true,
          position: 'top-end',
          icon: icon,
          title: title,
          showConfirmButton: false,
          timer: icon === 'error' ? 3400 : 2200,
        });
      }

      function setEditTeam(teamId) {
        var $jq = window.jQuery || window.$;
        var $sel = $jq('#team_update');
        var value = String(teamId == null ? '' : teamId);
        if (value !== '' && $sel.find('option[value="' + value + '"]').length) {
          $sel.val(value).trigger('change');
          return;
        }
        var sdx = $sel.find('option').filter(function () {
          return $.trim($jq(this).text()) === 'SDXperts';
        }).first().val();
        if (sdx && (value === '16034' || value === String(sdx))) {
          $sel.val(sdx).trigger('change');
          return;
        }
        $sel.val(value).trigger('change');
      }
 
      // add new employee ajax request
      $("#add_employee_form").submit(function(e) {
        e.preventDefault();
        const fd = new FormData(this);
        $("#add_employee_btn").text('Adding...');
        $.ajax({
          url: '{{ route('store_cfb') }}',
          method: 'post',
          data: fd,
          cache: false,
          contentType: false,
          processData: false,
          dataType: 'json',
          success: function(response) {
            if (response.status == 200) {
              toast('success', 'Team Added Successfully!');
              fetchAllEmployees();
            }
            $("#add_employee_btn").text('Add CFB2Mins');
            $("#add_employee_form")[0].reset();
            (window.jQuery || window.$)('#play_on').val('').trigger('change');
            (window.jQuery || window.$)('#team_id').val('').trigger('change');
            $("#addEmployeeModal").modal('hide');
            $('body').removeClass('modal-open'); // Remove modal-open class from body
            $('.modal-backdrop').remove(); // Remove modal backdrop
          }
        });
      });
 
      // edit employee ajax request
      $(document).on('click', '.editIcon', function(e) {
        e.preventDefault();
        show_load();
        let id = $(this).attr('id');
        $.ajax({
          url: '{{ route('edit_cfb') }}',
          method: 'get',
          data: {
            id: id,
            _token: '{{ csrf_token() }}'
          },
          success: function(response) {
            setEditTeam(response.team_id);
            $("#category_update").val(response.category);
            $("#mrt_update").val(response.mrt);
            $("#one_loss_update").val(response.one_loss);
            $("#two_loss_update").val(response.two_loss);
            $("#type_update").val(response.type);
            $("#the_category_update").val(response.the_category);
            $("#line_update").val(response.line);
            (window.jQuery || window.$)('#play_on_update').val(response.play_on || '').trigger('change');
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
          url: '{{ route('update_cfb') }}',
          method: 'post',
          data: fd,
          cache: false,
          contentType: false,
          processData: false,
          dataType: 'json',
          success: function(response) {
            if (response.status == 200) {
              toast('success', 'Team Updated Successfully!');
              fetchAllEmployees();
            }
            $("#edit_employee_btn").text('Update CFB2Mins');
            $("#edit_employee_form")[0].reset();
            (window.jQuery || window.$)('#team_update').val('').trigger('change');
            $("#editEmployeeModal").modal('hide');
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
          url: '{{ route('updateSettings_cfb') }}',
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
            $('body').removeClass('modal-open'); // Remove modal-open class from body
            $('.modal-backdrop').remove(); // Remove modal backdrop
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
              url: '{{ route('delete_cfb') }}',
              method: 'delete',
              data: {
                id: id,
                _token: csrf
              },
              success: function(response) {
                console.log(response);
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
                url: '{{ route('setghost_cfb') }}',
                method: 'delete',
                data: {
                    id: id,
                    _token: csrf
                },
                success: function(response) {
                    console.log(response);
                    Swal.fire(
                        'Success',
                        'All Misc record set to Ghost Status ',
                        'success'
                    )
                    // fetch all  ajax request
                    fetchAllEmployees();
                    fetchSettings();
                },
                error: function(xhr, textStatus, errorThrown) {
                    // Handle error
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

// delete employee ajax request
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
                url: '{{ route('setYesterday_cfb') }}',
                method: 'delete',
                data: {
                    id: id,
                    _token: csrf
                },
                success: function(response) {
                    console.log(response);
                    Swal.fire(
                        'Deleted!',
                        'Your file has been deleted.',
                        'success'
                    )
                    // fetch all  ajax request
                    fetchAllEmployees();
                    fetchSettings();
                },
                error: function(xhr, textStatus, errorThrown) {
                    // Handle error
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


 
      // fetch all employees ajax request
      fetchAllEmployees();
      fetchSettings();
 
      function safeInitDT(selector, options) {
        var $table = typeof selector === 'string' ? $(selector) : selector;
        // Only initialize if table exists
        if ($table.length === 0 || !$table.is('table')) {
          return false;
        }
        // Destroy existing DataTable if it exists (can pass jQuery object directly)
        if ($.fn.DataTable.isDataTable($table)) {
          $table.DataTable().clear().destroy();
        }
        // Initialize DataTable
        $table.DataTable(options || {});
        return true;
      }
 
      function fetchAllEmployees() {

        //todays tab
        $.ajax({
          url: '{{ route('fetchAll_cfb') }}',
          method: 'get',
          success: function(response) {
            $("#show_all_employees_good").html(response);
            // Wait a bit to ensure DOM is updated, then check if table exists
            setTimeout(function() {
              var $table = $("#show_all_employees_good").find('table#list_fetchAll');
              if ($table.length > 0 && $table.find('tbody tr').length > 0) {
                safeInitDT($table, {
                  order: [[0, 'asc']],
                  pageLength: 100,
                });
              }
            }, 100);
          }
        });

        $.ajax({
          url: '{{ route('fetchAll_bad_cfb') }}',
          method: 'get',
          success: function(response) {
            $("#show_all_employees_bad").html(response);
            setTimeout(function() {
              var $table = $("#show_all_employees_bad").find('table#list_fetchAll_bad');
              if ($table.length > 0 && $table.find('tbody tr').length > 0) {
                safeInitDT($table, {
                  order: [[0, 'asc']],
                  pageLength: 100,
                });
              }
            }, 100);
          }
        });

        $.ajax({
          url: '{{ route('fetchAll_ugly_cfb') }}',
          method: 'get',
          success: function(response) {
            $("#show_all_employees_ugly").html(response);
            setTimeout(function() {
              var $table = $("#show_all_employees_ugly").find('table#list_fetchAll_ugly');
              if ($table.length > 0 && $table.find('tbody tr').length > 0) {
                safeInitDT($table, {
                  order: [[0, 'asc']],
                  pageLength: 100,
                });
              }
            }, 100);
          }
        });

          //tv good
          $.ajax({
          url: '{{ route('fetchAll_tvgood_cfb') }}',
          method: 'get',
          success: function(response) {
            $("#show_all_tvgood").html(response);
            setTimeout(function() {
              var $table = $("#show_all_tvgood").find('table#list_fetchAll');
              if ($table.length > 0 && $table.find('tbody tr').length > 0) {
                safeInitDT($table, {
                  order: [[0, 'asc']],
                  pageLength: 100,
                });
              }
            }, 100);
          }
        });

        
        //tv bad
        $.ajax({
          url: '{{ route('fetchAll_tvbad_cfb') }}',
          method: 'get',
          success: function(response) {
            $("#show_all_tvbad").html(response);
            setTimeout(function() {
              var $table = $("#show_all_tvbad").find('table#list_fetchAll');
              if ($table.length > 0 && $table.find('tbody tr').length > 0) {
                safeInitDT($table, {
                  order: [[0, 'asc']],
                  pageLength: 100,
                });
              }
            }, 100);
          }
        });


        $.ajax({
          url: '{{ route('fetchAll_misc_cfb') }}',
          method: 'get',
          success: function(response) {
            $("#show_all_employees_misc").html(response);
            setTimeout(function() {
              var $table = $("#show_all_employees_misc").find('table#list_fetchAll_misc');
              if ($table.length > 0 && $table.find('tbody tr').length > 0) {
                safeInitDT($table, {
                  order: [[0, 'asc']],
                  pageLength: 100,
                });
              }
            }, 100);
          }
        });


        //yday tab
        $.ajax({
          url: '{{ route('fetchAll_yday_cfb') }}',
          method: 'get',
          success: function(response) {
            $("#show_all_employees_good_yday").html(response);
            setTimeout(function() {
              var $table = $("#show_all_employees_good_yday").find('table#list_fetchAll_yday');
              if ($table.length > 0 && $table.find('tbody tr').length > 0) {
                safeInitDT($table, {
                  order: [[0, 'asc']],
                  pageLength: 100,
                });
              }
            }, 100);
          }
        });

        $.ajax({
          url: '{{ route('fetchAll_bad_yday_cfb') }}',
          method: 'get',
          success: function(response) {
            $("#show_all_employees_bad_yday").html(response);
            setTimeout(function() {
              var $table = $("#show_all_employees_bad_yday").find('table#list_fetchAll_bad_yday');
              if ($table.length > 0 && $table.find('tbody tr').length > 0) {
                safeInitDT($table, {
                  order: [[0, 'asc']],
                  pageLength: 100,
                });
              }
            }, 100);
          }
        });

        $.ajax({
          url: '{{ route('fetchAll_ugly_yday_cfb') }}',
          method: 'get',
          success: function(response) {
            $("#show_all_employees_ugly_yday").html(response);
            setTimeout(function() {
              var $table = $("#show_all_employees_ugly_yday").find('table#list_fetchAll_ugly_yday');
              if ($table.length > 0 && $table.find('tbody tr').length > 0) {
                safeInitDT($table, {
                  order: [[0, 'asc']],
                  pageLength: 100,
                });
              }
            }, 100);
          }
        });


        $.ajax({
          url: '{{ route('fetchAll_tvgood_yday_cfb') }}',
          method: 'get',
          success: function(response) {
            $("#show_all_tvgood_yday").html(response);
            setTimeout(function() {
              var $table = $("#show_all_tvgood_yday").find('table#list_fetchAll_yday');
              if ($table.length > 0 && $table.find('tbody tr').length > 0) {
                safeInitDT($table, {
                  order: [[0, 'asc']],
                  pageLength: 100,
                });
              }
            }, 100);
          }
        });

        $.ajax({
          url: '{{ route('fetchAll_tvbad_yday_cfb') }}',
          method: 'get',
          success: function(response) {
            $("#show_all_tvbad_yday").html(response);
            setTimeout(function() {
              var $table = $("#show_all_tvbad_yday").find('table#list_fetchAll_yday');
              if ($table.length > 0 && $table.find('tbody tr').length > 0) {
                safeInitDT($table, {
                  order: [[0, 'asc']],
                  pageLength: 100,
                });
              }
            }, 100);
          }
        });

        $.ajax({
          url: '{{ route('fetchAll_misc_yday_cfb') }}',
          method: 'get',
          success: function(response) {
            $("#show_all_employees_misc_yday").html(response);
            setTimeout(function() {
              var $table = $("#show_all_employees_misc_yday").find('table#list_fetchAll_misc_yday');
              if ($table.length > 0 && $table.find('tbody tr').length > 0) {
                safeInitDT($table, {
                  order: [[0, 'asc']],
                  pageLength: 100,
                });
              }
            }, 100);
          }
        });


      }

      function fetchSettings() {
        $.ajax({
          url: '{{ route('fetchSettings_cfb') }}',
          method: 'get',
          success: function(response) {
            $("#show_settings").html(response);
            // Table is now a simple table, no DataTable initialization
          }
        });

        $.ajax({
          url: '{{ route('fetchSettings_yday_cfb') }}',
          method: 'get',
          success: function(response) {
            $("#show_settings_yday").html(response);
            // Table is now a simple table, no DataTable initialization
          }
        });
      }


      // edit Header ajax request
      $(document).on('click', '.editIconSettings', function(e) {
        e.preventDefault();
        show_load();
        let id = $(this).attr('id');
        $.ajax({
          url: '{{ route('editSettings_cfb') }}',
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
            hide_load()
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
@push('scripts')
<script>
(function ($) {
  function initCfbTeamSelect(selector, modalSelector) {
    var $el = $(selector);
    if (!$el.length || !$.fn.select2) {
      return;
    }
    $el.select2({
      theme: 'bootstrap-5',
      width: '100%',
      dropdownParent: $(modalSelector),
      placeholder: 'Select Team',
    });
  }
  $(function () {
    initCfbTeamSelect('#team_id', '#addEmployeeModal');
    initCfbTeamSelect('#play_on', '#addEmployeeModal');
    initCfbTeamSelect('#team_update', '#editEmployeeModal');
    initCfbTeamSelect('#play_on_update', '#editEmployeeModal');
  });
})(jQuery);
</script>
@endpush
    
@endsection