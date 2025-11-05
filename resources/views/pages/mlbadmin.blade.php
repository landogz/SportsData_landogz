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
                    <li class="breadcrumb-item active">MLB2Mins Settings</li>
                </ol>
            </nav>
            <h1>MLB2Mins</h1>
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
                                      <i class="bi-plus-circle me-2"></i>Add New MLB2Mins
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
                                <div class="card-body" id="show_all_mlb">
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
                                <div class="card-body" id="show_all_mlb_bad">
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
                                <div class="card-body" id="show_all_mlb_ugly">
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
                                  <i class="bi bi-list"></i>
                                  Misc
                              </h5>
                          </div>
                          
                          <div class="card-body p-3">
                                <!-- Table with stripped rows -->
                                <div class="card-body" id="show_all_mlb_misc">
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
                                <div class="card-body" id="show_all_mlb_yday">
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
                                <div class="card-body" id="show_all_mlb_yday_bad">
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
                                <div class="card-body" id="show_all_mlb_yday_ugly">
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
                          <div class="section-header d-flex justify-content-between align-items-center">
                              <h5 class="section-title">
                                  <i class="bi bi-list"></i>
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
                                <div class="card-body" id="show_all_mlb_yday_misc">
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
<div class="modal fade" id="addEmployeeModal" tabindex="-1" aria-labelledby="exampleModalLabel"
  data-bs-backdrop="static" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Add New MLB2Mins</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form action="#" method="POST" id="add_employee_form" enctype="multipart/form-data">
        @csrf
        <div class="modal-body p-4 bg-light">
          <div class="row mb-4">
            <div class="col-lg">
              <label for="team_id">Team</label>
              <select name="team_id" class="form-control" required>
                @foreach($teamsData as $teamName)
                    <option value="{{ $teamName->id }}">{{  $teamName->team_fullname }} </option>
                @endforeach
            </select>
            </div>

            <div class="col-lg">
              <label for="category">Category</label>
              <select name="category"  id="category" class="form-control" required>
                    <option value="The Good">The Good</option>
                    <option value="The Bad">The Bad</option>
                    <option value="The Ugly">The Ugly</option>
                    <option value="Misc">Misc</option>
            </select>
            </div>

          </div>
          <div class="row mb-4">
            <div class="col-lg">
              <label for="fname">Line</label>
               <input type="text" name="mrt" class="form-control" placeholder="Line">
            </div>
            <div class="col-lg">
              <label for="type">Day Week</label>
               <input type="text" name="type" class="form-control" placeholder="Day of Week" >
            </div>
            <div class="col-lg">
              <label for="one_loss">Day Site</label>
               <input type="text" name="one_loss" class="form-control" placeholder="Day Site" >
            </div>         
          </div>
          <div class="row mb-4">
            <div class="col-lg">
              <label for="fname">Middle Text</label>
               <input type="text" name="middle" class="form-control" placeholder="Middle Text">
            </div>         
          </div>

          <div class="row mb-4"> 

            <div class="col-lg">
              <label for="fname">Game Number</label>
               <input type="text" name="game" id="game" class="form-control" placeholder="Game Rotation Number">
            </div>
            <div class="col-lg">
              <label for="two_loss">Series MRT</label>
               <input type="text" name="two_loss" class="form-control" placeholder="Series MRT" >
            </div> 
            <div class="col-lg">
              <label for="the_category">Series Site</label>
              <input type="text" name="the_category" class="form-control" placeholder="Series Site" >
            </div>           
          </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" id="add_employee_btn" class="btn btn-primary">Add MLB2Mins</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- edit header modal today--}}
<div class="modal fade" id="editheaderModal_today" tabindex="-1" aria-labelledby="exampleModalLabel"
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
      <form action="#" method="POST" id="edit_header_form_today" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="header_id_today" id="header_id_today">
         <div class="modal-body p-4 bg-light">
          <div class="form-group">
              <label for="date_settings">Date Title</label>
              <input type="text" class="form-control" placeholder="Enter Date"  name="date_settings_today" id="date_settings_today">
          </div>          

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" id="edit_header_btn_today" class="btn btn-success">Update Header Settings</button>
        </div>
      </form>
    </div>
  </div>
</div>



{{-- edit employee modal --}}
<div class="modal fade" id="editEmployeeModal" tabindex="-1" aria-labelledby="exampleModalLabel"
  data-bs-backdrop="static" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Edit MLB2Mins</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

                            <div class="loadings" style="text-align:center;height: 200px;display: flex;align-items: center;justify-content: center;">
                              <div class="spinner-grow" role="status">
                                <span class="visually-hidden">Loading...</span>
                              </div>
                            </div>
      <form action="#" method="POST" id="edit_employee_form" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="emp_id" id="emp_id">
         <div class="modal-body p-4 bg-light">
          <div class="row mb-4">
            <div class="col-lg">
              <label for="team_update">Team</label>
              <select name="team_update" id="team_update"  class="form-control" required>
                <option value="">Select Team</option>
                @foreach($teamsData as $teamName)
                    <option value="{{ $teamName->id }}">{{  $teamName->team_fullname }} </option>
                @endforeach
            </select>
            </div>

            <div class="col-lg">
              <label for="category">Category</label>
              <select name="category_update"  id="category_update" class="form-control" required>
                    <option value="The Good">The Good</option>
                    <option value="The Bad">The Bad</option>
                    <option value="The Ugly">The Ugly</option>
                    <option value="Misc">Misc</option>
            </select>
            </div>

          </div>
          <div class="row mb-4">
            <div class="col-lg">
              <label for="fname">Line</label>
               <input type="text" name="mrt_update" id="mrt_update" class="form-control" placeholder="Line">
            </div>
            <div class="col-lg">
              <label for="one_loss">Day Site</label>
               <input type="text" name="one_loss_update" id="one_loss_update" class="form-control" placeholder="Day Site" >
            </div>
            <div class="col-lg">
              <label for="type">Day Week</label>
               <input type="text" name="type_update" id="type_update" class="form-control" placeholder="Day of Week" >
            </div>          
          </div>


          <div class="row mb-4">
            <div class="col-lg">
              <label for="fname">Middle Text</label>
               <input type="text" name="middle_update" id="middle_update" class="form-control" placeholder="Middle Text">
            </div>         
          </div>


          <div class="row mb-4">
            <div class="col-lg">
              <label for="fname">Game Number</label>
               <input type="text" name="game_update" id="game_update" class="form-control" placeholder="Game Rotation Number">
            </div>
            <div class="col-lg">
              <label for="two_loss">Series MRT</label>
               <input type="text" name="two_loss_update" id="two_loss_update" class="form-control" placeholder="Series MRT" >
            </div>  
            <div class="col-lg">
              <label for="the_category">Series Site</label>
              <input type="text" name="the_category_update" id="the_category_update" class="form-control" placeholder="Series Site">
            </div>           
          </div>


          <div class="col-lg" id="stat">
              <label for="team_update">Status</label>
              <select name="team_status" id="team_status"  class="form-control">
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
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" id="edit_employee_btn" class="btn btn-success">Update MLB2Mins</button>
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
          <div class="form-group">
              <label for="date_settings">Date</label>
              <input type="text" class="form-control" placeholder="Enter Date"  name="date_settings" id="date_settings">
          </div>
          <div class="row">
                    <div class="col-sm-6">
                      <!-- select -->
                      <div class="form-group">
                        <label>Yesterday W-L Tally</label>
                         <input type="text" name="yesterday_1_settings" id="yesterday_1_settings" class="form-control" placeholder="">
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-group">
                        <label>&nbsp</label>
                          <input type="text" name="yesterday_2_settings" id="yesterday_2_settings" class="form-control" placeholder="" required>
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-sm-6">
                      <!-- select -->
                      <div class="form-group">
                        <label>Week W-L Tally</label>
                            <input type="text" name="thisweek_1_settings" id="thisweek_1_settings" class="form-control" placeholder="">
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-group">
                        <label>&nbsp</label>
                <input type="text" name="thisweek_2_settings" id="thisweek_2_settings" class="form-control" placeholder="" required>
                      </div>
                    </div>
                  </div>

                   <div class="row">
                    <div class="col-sm-12">
                      <!-- select -->
                      <div class="form-group">
                        <label>Week W-L Tally Text</label>
                            <input type="text" name="week_text" id="week_text" class="form-control" placeholder="">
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
 
    </section>
    <!-- /.content -->
  <script src='https://cdn.jsdelivr.net/npm/jquery@3.7.0/dist/jquery.min.js'></script>
  <!-- <script src='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js'></script>  -->
  <!-- <script type="text/javascript" src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script> -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
    // Safe DataTable initialization function
    function safeInitDT(selector, options) {
      var $table = typeof selector === 'string' ? $(selector) : selector;
      // Only initialize if table exists
      if ($table.length === 0 || !$table.is('table')) {
        return false;
      }
      // Destroy existing DataTable if it exists
      if ($.fn.DataTable.isDataTable($table)) {
        $table.DataTable().clear().destroy();
      }
      // Initialize DataTable
      $table.DataTable(options || {});
      return true;
    }

    $(function() {
 
      // add new employee ajax request
      $("#add_employee_form").submit(function(e) {
        e.preventDefault();
        const fd = new FormData(this);
        $("#add_employee_btn").text('Adding...');
        $.ajax({
          url: '{{ route('store_mlb') }}',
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
            $("#add_employee_btn").text('Add MLB2Mins');
            $("#add_employee_form")[0].reset();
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
          url: '{{ route('edit_mlb') }}',
          method: 'get',
          data: {
            id: id,
            _token: '{{ csrf_token() }}'
          },
          success: function(response) {
            $("#team_update").val(response.team_id);
            $("#mrt_update").val(response.MLine);
            $("#one_loss_update").val(response.Even);
            $("#two_loss_update").val(response.Np);
            $("#type_update").val(response.Week_Text);
            $("#the_category_update").val(response.Series_Text);
            $("#game_update").val(response.Game_Number);
            $("#category_update").val(response.Category);
            $("#middle_update").val(response.Middle_text);
            $("#team_status").val(response.status);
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
          url: '{{ route('update_mlb') }}',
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
            $("#edit_employee_btn").text('Update MLB2Mins');
            $("#edit_employee_form")[0].reset();
            $("#editEmployeeModal").modal('hide');
            $('body').removeClass('modal-open'); // Remove modal-open class from body
            $('.modal-backdrop').remove(); // Remove modal backdrop
          }
        });
      });
 

      // update header ajax request
      $("#edit_header_form_today").submit(function(e) {
        e.preventDefault();
        const fd = new FormData(this);
        $("#edit_header_btn_today").text('Updating...');
        $.ajax({
          url: '{{ route('updateSettings_today') }}',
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
            $("#edit_header_btn_today").text('Update Header Settings');
            $("#edit_header_form_today")[0].reset();
            $("#editheaderModal_today").modal('hide');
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
          url: '{{ route('updateSettings_yesterday') }}',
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
              url: '{{ route('delete_mlb') }}',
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
                url: '{{ route('setYesterday_mlb') }}',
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



// delete employee ajax request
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
                url: '{{ route('setghost_mlb') }}',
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


 
      // fetch all employees ajax request
      fetchAllEmployees();
      fetchSettings();
 
      function fetchAllEmployees() {

        //todays tab
        $.ajax({
          url: '{{ route('fetchall_mlb') }}',
          method: 'get',
          success: function(response) {
            $("#show_all_mlb").html(response);
            setTimeout(function() {
              var $table = $("#show_all_mlb").find('table#list_fetchAll');
              if ($table.length > 0 && $table.find('tbody tr').length > 0) {
                safeInitDT($table, {
                  order: [[0, 'asc']],
                  pageLength: 100
                });
              }
            }, 100);
          }
        });

        $.ajax({
          url: '{{ route('fetchall_mlb_bad') }}',
          method: 'get',
          success: function(response) {
            $("#show_all_mlb_bad").html(response);
            setTimeout(function() {
              var $table = $("#show_all_mlb_bad").find('table#list_fetchAll');
              if ($table.length > 0 && $table.find('tbody tr').length > 0) {
                safeInitDT($table, {
                  order: [[0, 'asc']],
                  pageLength: 100
                });
              }
            }, 100);
          }
        });

        $.ajax({
          url: '{{ route('fetchall_mlb_ugly') }}',
          method: 'get',
          success: function(response) {
            $("#show_all_mlb_ugly").html(response);
            setTimeout(function() {
              var $table = $("#show_all_mlb_ugly").find('table#list_fetchAll');
              if ($table.length > 0 && $table.find('tbody tr').length > 0) {
                safeInitDT($table, {
                  order: [[0, 'asc']],
                  pageLength: 100
                });
              }
            }, 100);
          }
        });

        $.ajax({
          url: '{{ route('fetchall_mlb_misc') }}',
          method: 'get',
          success: function(response) {
            $("#show_all_mlb_misc").html(response);
            setTimeout(function() {
              var $table = $("#show_all_mlb_misc").find('table#list_fetchAll_misc');
              if ($table.length > 0 && $table.find('tbody tr').length > 0) {
                safeInitDT($table, {
                  order: [[0, 'asc']],
                  pageLength: 100
                });
              }
            }, 100);
          }
        });

        //yday tab
        $.ajax({
          url: '{{ route('fetchall_mlby') }}',
          method: 'get',
          success: function(response) {
            $("#show_all_mlb_yday").html(response);
            setTimeout(function() {
              var $table = $("#show_all_mlb_yday").find('table#list_fetchAll_yday');
              if ($table.length > 0 && $table.find('tbody tr').length > 0) {
                safeInitDT($table, {
                  order: [[0, 'asc']],
                  pageLength: 100
                });
              }
            }, 100);
          }
        });

        $.ajax({
          url: '{{ route('fetchall_mlby_bad') }}',
          method: 'get',
          success: function(response) {
            $("#show_all_mlb_yday_bad").html(response);
            setTimeout(function() {
              var $table = $("#show_all_mlb_yday_bad").find('table#list_fetchAll_yday');
              if ($table.length > 0 && $table.find('tbody tr').length > 0) {
                safeInitDT($table, {
                  order: [[0, 'asc']],
                  pageLength: 100
                });
              }
            }, 100);
          }
        });

        $.ajax({
          url: '{{ route('fetchall_mlby_ugly') }}',
          method: 'get',
          success: function(response) {
            $("#show_all_mlb_yday_ugly").html(response);
            setTimeout(function() {
              var $table = $("#show_all_mlb_yday_ugly").find('table#list_fetchAll_yday');
              if ($table.length > 0 && $table.find('tbody tr').length > 0) {
                safeInitDT($table, {
                  order: [[0, 'asc']],
                  pageLength: 100
                });
              }
            }, 100);
          }
        });

        $.ajax({
          url: '{{ route('fetchall_mlby_misc') }}',
          method: 'get',
          success: function(response) {
            $("#show_all_mlb_yday_misc").html(response);
            setTimeout(function() {
              var $table = $("#show_all_mlb_yday_misc").find('table#list_fetchAll_yday_misc');
              if ($table.length > 0 && $table.find('tbody tr').length > 0) {
                safeInitDT($table, {
                  order: [[0, 'asc']],
                  pageLength: 100
                });
              }
            }, 100);
          }
        });


      }

      function fetchSettings() {
        $.ajax({
          url: '{{ route('fetchSettings_mlb') }}',
          method: 'get',
          success: function(response) {
            $("#show_settings").html(response);
            // Settings tables are simple tables, not DataTables
          }
        });

        $.ajax({
          url: '{{ route('fetchsettings_mlb_yday') }}',
          method: 'get',
          success: function(response) {
            $("#show_settings_yday").html(response);
            // Settings tables are simple tables, not DataTables
          }
        });
      }


      // edit Header ajax request
      $(document).on('click', '.editIconSettings_today', function(e) {
        e.preventDefault();
        show_load();
        let id = $(this).attr('id');
        $.ajax({
          url: '{{ route('editSettings_mlb_today') }}',
          method: 'get',
          data: {
            id: id,
            _token: '{{ csrf_token() }}'
          },
          success: function(response) {
            $("#date_settings_today").val(response.Series_Text);
            $("#header_id_today").val(response.id);
            hide_load()
          }
        });
      });


          // edit Header ajax request
      $(document).on('click', '.editIconSettings', function(e) {
        e.preventDefault();
        show_load();
        let id = $(this).attr('id');
        $.ajax({
          url: '{{ route('editSettings_mlb_today') }}',
          method: 'get',
          data: {
            id: id,
            _token: '{{ csrf_token() }}'
          },
          success: function(response) {
            $("#yesterday_1_settings").val(response.MLine);
            $("#yesterday_2_settings").val(response.Even);
            $("#thisweek_1_settings").val(response.Np);
            $("#thisweek_2_settings").val(response.Week_Text);
            $("#date_settings").val(response.Series_Text);
            $("#week_text").val(response.Week_header_Text);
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
    
@endsection