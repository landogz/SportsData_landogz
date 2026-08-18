@extends('auth.layouts')
@section('content')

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
    
    .back-btn {
        background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
        border: none;
        border-radius: 10px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        color: white;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(108, 117, 125, 0.3);
        display: inline-flex;
        align-items: center;
        margin-bottom: 1.5rem;
    }
    
    .back-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(108, 117, 125, 0.4);
        color: white;
    }
    
    .form-section {
        background: #f8f9fa;
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        border-left: 4px solid #007bff;
    }
    
    .form-section h5 {
        color: #2c3e50;
        font-weight: 600;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        font-size: 1.1rem;
    }
    
    .form-section h5 i {
        margin-right: 0.5rem;
        color: #007bff;
    }
    
    .form-label {
        font-weight: 600;
        color: #495057;
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
    }
    
    .form-control {
        border-radius: 10px;
        border: 2px solid #e9ecef;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }
    
    .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }
    
    .team-card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        border: 1px solid #e9ecef;
        transition: all 0.3s ease;
    }
    
    .team-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }
    
    .team-header {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 10px;
        margin-bottom: 1.5rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        font-size: 1.1rem;
    }
    
    .team-header i {
        margin-right: 0.75rem;
        font-size: 1.2rem;
    }
    
    .btn-save {
        background: linear-gradient(135deg, #ff6000 0%, #e55a00 100%);
        border: none;
        border-radius: 10px;
        padding: 0.75rem 2rem;
        font-weight: 600;
        color: white;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(255, 96, 0, 0.3);
        display: inline-flex;
        align-items: center;
        font-size: 1rem;
    }
    
    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(255, 96, 0, 0.4);
        color: white;
    }
    
    .btn-save i {
        margin-right: 0.5rem;
        font-size: 1.1rem;
    }
    
    .required-field::after {
        content: " *";
        color: #dc3545;
        font-weight: bold;
    }
    
    .input-group-text {
        background: #f8f9fa;
        border: 2px solid #e9ecef;
        border-left: none;
        border-radius: 0 10px 10px 0;
    }
    
    .form-control:focus + .input-group-text {
        border-color: #007bff;
    }
    
    /* Select2 Custom Styling */
    .select2-container--default .select2-selection--single {
        height: 38px !important;
        border: 2px solid #e9ecef !important;
        border-radius: 10px !important;
        padding: 0 !important;
        line-height: 38px !important;
    }
    
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 34px !important;
        padding-left: 12px !important;
        padding-right: 20px !important;
        color: #495057 !important;
        height: 100% !important;
        display: flex !important;
        align-items: center !important;
    }
    
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 34px !important;
        right: 8px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
    }
    
    .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: #007bff !important;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25) !important;
    }
    
    .select2-dropdown {
        border: 2px solid #e9ecef !important;
        border-radius: 10px !important;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1) !important;
    }
    
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #007bff !important;
    }
    
    .select2-container--default .select2-selection--single .select2-selection__clear {
        height: 34px !important;
        line-height: 34px !important;
        right: 20px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        z-index: 10 !important;
        cursor: pointer !important;
        pointer-events: auto !important;
    }
</style>

<div class="container-fluid">
    <!-- Professional Header -->
    <div class="page-header">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('cbfgames.index') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('cbfgames.index') }}">CFB Upcoming Events</a></li>
                    <li class="breadcrumb-item active">Edit Game</li>
                </ol>
            </nav>
            <h1>Edit CFB Game</h1>
            <h2 class="mt-3 mb-0" style="font-size: 1.5rem; font-weight: 600; opacity: 0.9;">
                Edit Game: {{ $game[0]->team_name }} VS {{ $game[1]->team_name }}
            </h2>
        </div>
    </div>

    <div class="container">
        <a href="{{ route('cbfgames.index') }}" class="back-btn">
            <i class="bi bi-arrow-left me-2"></i>
            Back to Games
        </a>

        <form action="{{ url('/cbfupcoming-event/' . $game[0]->event_id . '/update-pair') }}" method="POST" id="editGameForm">
            @csrf
            
            <!-- Main Card -->
            <div class="main-card">
                <!-- Game Information Section -->
                <div class="section-header">
                    <h5 class="section-title">
                        <i class="bi bi-calendar-event"></i>
                        Game Information
                    </h5>
                </div>
                <div class="card-body p-2">
                    <div class="form-section">
                        <h5><i class="bi bi-clock"></i> Game Date & Time</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label required-field">Game Date & Time</label>
                                <div class="input-group">
                                    <input 
                                        type="datetime-local"
                                        name="game_date"
                                        class="form-control"
                                        value="{{ \Carbon\Carbon::parse($game[0]->game_date)->format('Y-m-d\TH:i') }}"
                                        required>
                                    <span class="input-group-text">
                                        <i class="bi bi-calendar3"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="main-card">
                    <div class="section-header">
                        <h5 class="section-title">
                            <i class="bi bi-people"></i>
                            Team Information
                        </h5>
                    </div>
            @foreach ($game as $index => $team)
                <!-- Team {{ $index + 1 }} Information -->
                    <div class="card-body p-1">
                        <div class="team-card">
                            <div class="team-header">
                                <i class="bi bi-trophy"></i>
                                {{ $team->team_name }}
                            </div>
                            <input type="hidden" name="event[{{ $index }}][id]" value="{{ $team->id }}">
                            
                            <div class="row">
                                <div class="col-md-2">
                                    <label class="form-label required-field">Team Name</label>
                                    <select name="event[{{ $index }}][team_id]" class="form-control select2" required>
                                        <option value="">-- Select Team --</option>
                                        @foreach ($teams as $t)
                                            <option value="{{ $t->team_id }}" {{ $team->team_id == $t->team_id ? 'selected' : '' }}>
                                                {{ $t->team_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-1">
                                    <label class="form-label">SIDE</label>
                                    @php
                                        // `side` is NULL on most rows; the home team is marked by a
                                        // leading '@' on team_name, which is what the team cards read.
                                        // Falling back to it keeps the form from flipping a home team
                                        // to AWAY and stripping that '@' on save.
                                        $sideValue = $team->side
                                            ?: (str_starts_with(ltrim((string) $team->team_name), '@') ? 'HOME' : 'AWAY');
                                    @endphp
                                    <select name="event[{{ $index }}][side]" class="form-control team-side">
                                        <option value="HOME" {{ $sideValue === 'HOME' ? 'selected' : '' }}>HOME</option>
                                        <option value="AWAY" {{ $sideValue === 'AWAY' ? 'selected' : '' }}>AWAY</option>
                                    </select>
                                </div>
                                <div class="col-md-1">
                                    <label class="form-label">SU</label>
                                    <input type="text" name="event[{{ $index }}][su]" class="form-control" value="{{ $team->su }}" placeholder="W/L">
                                </div>
                                <div class="col-md-1">
                                    <label class="form-label">PF/PA</label>
                                    <input type="text" name="event[{{ $index }}][pf_pa]" class="form-control" value="{{ $team->pf_pa }}" placeholder="Score">
                                </div>
                                <div class="col-md-1">
                                    <label class="form-label">Role</label>
                                    <input type="text" name="event[{{ $index }}][role]" class="form-control" value="{{ $team->role }}" placeholder="Role">
                                </div>
                                <div class="col-md-1">
                                    <label class="form-label">Line</label>
                                    <input type="text" name="event[{{ $index }}][line]" class="form-control" value="{{ $team->line }}" placeholder="Line">
                                </div>
                                <div class="col-md-1">
                                    <label class="form-label">OU</label>
                                    <input type="text" name="event[{{ $index }}][ou]" class="form-control" value="{{ $team->ou }}" placeholder="O/U">
                                </div>
                                <div class="col-md-1">
                                    <label class="form-label">RVNG</label>
                                    <input type="text" name="event[{{ $index }}][rvng]" class="form-control" value="{{ $team->rvng }}" placeholder="Rating">
                                </div>
                                <div class="col-md-1">
                                    <label class="form-label">ATS SERIES</label>
                                    <input type="text" name="event[{{ $index }}][ats_series]" class="form-control" value="{{ $team->ats_series }}" placeholder="ATS Series">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">GAME NO MRT</label>
                                    <input type="text" name="event[{{ $index }}][mrt]" class="form-control" value="{{ $team->game_no_mrt }}" placeholder="Game No MRT">
                                </div>
                            </div>
                        </div>
                    </div>
            @endforeach
            
            </div>

            <!-- Submit Button -->
            <div class="text-center mt-4">
                <button type="submit" class="btn-save" id="submitBtn">
                    <i class="bi bi-check-circle"></i>
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Load jQuery first, then Select2
    if (typeof $ === 'undefined') {
        const jqueryScript = document.createElement('script');
        jqueryScript.src = 'https://code.jquery.com/jquery-3.7.1.min.js';
        jqueryScript.onload = function() {
            // Load Select2 after jQuery
            const select2Script = document.createElement('script');
            select2Script.src = 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js';
            select2Script.onload = function() {
                // Initialize Select2
                $('.select2').select2({
                    placeholder: '-- Select Team --',
                    allowClear: true,
                    width: '100%'
                });
            };
            document.head.appendChild(select2Script);
        };
        document.head.appendChild(jqueryScript);
    } else {
        // jQuery is already loaded, load Select2
        const select2Script = document.createElement('script');
        select2Script.src = 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js';
        select2Script.onload = function() {
            // Initialize Select2
            $('.select2').select2({
                placeholder: '-- Select Team --',
                allowClear: true,
                width: '100%'
            });
        };
        document.head.appendChild(select2Script);
    }
    
    const form = document.getElementById('editGameForm');
    const submitBtn = document.getElementById('submitBtn');
    
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Show loading state
        submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Updating Game...';
        submitBtn.disabled = true;
        
        // Get form data
        const formData = new FormData(form);
        
        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show success toast
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'Game Updated Successfully!',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    }
                });
                
                submitBtn.innerHTML = '<i class="bi bi-check-circle me-2"></i>Save Changes';
                submitBtn.disabled = false;
            } else {
                // Show error toast
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'error',
                    title: data.message || 'Error updating game',
                    showConfirmButton: false,
                    timer: 4000,
                    timerProgressBar: true
                });
                
                submitBtn.innerHTML = '<i class="bi bi-check-circle me-2"></i>Save Changes';
                submitBtn.disabled = false;
            }
        })
        .catch(error => {
            // Show error toast
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',
                title: 'An unexpected error occurred',
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true
            });
            
            submitBtn.innerHTML = '<i class="bi bi-check-circle me-2"></i>Save Changes';
            submitBtn.disabled = false;
        });
    });
    
    // SIDE field interaction
    document.addEventListener('DOMContentLoaded', function() {
        const teamSideSelects = document.querySelectorAll('.team-side');
        
        if (teamSideSelects.length >= 2) {
            const team0Side = teamSideSelects[0];
            const team1Side = teamSideSelects[1];
            
            team0Side.addEventListener('change', function() {
                team1Side.value = (team0Side.value === 'HOME') ? 'AWAY' : 'HOME';
            });
            
            team1Side.addEventListener('change', function() {
                team0Side.value = (team1Side.value === 'HOME') ? 'AWAY' : 'HOME';
            });
        }
    });
});
</script>

@endsection




