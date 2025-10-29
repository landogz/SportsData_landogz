@extends('auth.layouts')
@section('content')

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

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
        text-decoration: none;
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
    
    .team-card {
        background: #f8f9fa;
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        border: 1px solid #e9ecef;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    
    .team-header {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 10px;
        font-weight: 700;
        font-size: 1.1rem;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
    }
    
    .team-header i {
        margin-right: 0.75rem;
        font-size: 1.2rem;
    }
    
    .form-label {
        font-weight: 600;
        color: #495057;
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
    }
    
    .form-control {
        border: 2px solid #e9ecef;
        border-radius: 10px;
        padding: 0.25rem 1rem;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        height: 38px;
    }
    
    .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        outline: none;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        border: none;
        border-radius: 10px;
        padding: 0.75rem 2rem;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(0, 123, 255, 0.3);
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(0, 123, 255, 0.4);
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
    
    /* Ensure form fields are visible */
    .form-control {
        display: block !important;
        visibility: visible !important;
        opacity: 1 !important;
    }
    
    .select2-container {
        display: block !important;
        visibility: visible !important;
        opacity: 1 !important;
    }
    
    /* Debug styles */
    .team-card {
        min-height: 200px;
    }
    
    .row {
        min-height: 60px;
    }
</style>

<div class="container-fluid">
    <!-- Professional Header -->
    <div class="page-header">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('nflgames.index') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('nflgames.index') }}">NFL Upcoming Events</a></li>
                    <li class="breadcrumb-item active">Add New Game</li>
                </ol>
            </nav>
            <h1>Add New NFL Game</h1>
        </div>
    </div>

    <div class="container">
        <a href="{{ route('nflgames.index') }}" class="back-btn">
            <i class="bi bi-arrow-left me-2"></i>
            Back to Games
        </a>

    <form action="{{ route('nflgames.store') }}" method="POST" id="addGameForm">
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
            <div class="card-body p-3">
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
     
        <!-- Team 1 Information -->
        <div class="main-card">
            <div class="section-header">
                <h5 class="section-title">
                    <i class="bi bi-people"></i>
                    Team Information
                </h5>
            </div>
            <div class="card-body p-1">
                <div class="team-card">
                    <div class="team-header">
                        <i class="bi bi-trophy"></i>
                        Top Team
                    </div>
                    <div class="row">
                        <div class="col-md-2">
                            <label class="form-label required-field">Team 1</label>
                            <select name="team1_id" id="team1_id" class="form-control select2" required>
                                <option value="">-- Select Team --</option>
                                @foreach($teamIds as $name => $id)
                                    <option value="{{ $id }}" data-name="{{ $name }}">
                                        {{ $name }} (ID: {{ $id }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">SIDE</label>
                            <select name="team1_side" id="team1_side" class="form-control">
                                <option value="HOME">HOME</option>
                                <option value="AWAY">AWAY</option>
                            </select>
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">SU</label>
                            <input type="text" name="team1_su" class="form-control" placeholder="W/L">
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">PF/PA</label>
                            <input type="text" name="team1_pfpa" class="form-control" placeholder="Score">
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">Role</label>
                            <input type="text" name="team1_role" class="form-control" placeholder="Role">
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">Line</label>
                            <input type="text" name="team1_line" class="form-control" placeholder="Line">
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">OU</label>
                            <input type="text" name="team1_ou" class="form-control" placeholder="O/U">
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">RVNG</label>
                            <input type="text" name="team1_rvng" class="form-control" placeholder="Rating">
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">ATS SERIES</label>
                            <input type="text" name="team1_ats_series" class="form-control" placeholder="ATS Series">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">GAME NO MRT</label>
                            <input type="text" name="team1_mrt" class="form-control" placeholder="Game No MRT">
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body p-1">
                <div class="team-card">
                    <div class="team-header">
                        <i class="bi bi-trophy"></i>
                        VS Team
                    </div>
                    <div class="row">
                        <div class="col-md-2">
                            <label class="form-label required-field">Team 2</label>
                            <select name="team2_id" id="team2_id" class="form-control select2" required>
                                <option value="">-- Select Team --</option>
                                @foreach($teams as $team)
                                    <option value="{{ $team->team_id }}" data-name="{{ $team->team_name }}">
                                        {{ $team->team_name }} (ID: {{ $team->team_id }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">SIDE</label>
                            <select name="team2_side" id="team2_side" class="form-control">
                                <option value="HOME">HOME</option>
                                <option value="AWAY">AWAY</option>
                            </select>
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">SU</label>
                            <input type="text" name="team2_su" class="form-control" placeholder="W/L">
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">PF/PA</label>
                            <input type="text" name="team2_pfpa" class="form-control" placeholder="Score">
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">Role</label>
                            <input type="text" name="team2_role" class="form-control" placeholder="Role">
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">Line</label>
                            <input type="text" name="team2_line" class="form-control" placeholder="Line">
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">OU</label>
                            <input type="text" name="team2_ou" class="form-control" placeholder="O/U">
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">RVNG</label>
                            <input type="text" name="team2_rvng" class="form-control" placeholder="Rating">
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">ATS SERIES</label>
                            <input type="text" name="team2_ats_series" class="form-control" placeholder="ATS Series">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">GAME NO MRT</label>
                            <input type="text" name="team2_mrt" class="form-control" placeholder="Game No MRT">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-circle me-2"></i>
                Save Changes
            </button>
        </div>
    </form>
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

    // SIDE field interaction
    const team1Side = document.getElementById('team1_side');
    const team2Side = document.getElementById('team2_side');
    
    if (team1Side && team2Side) {
        team1Side.addEventListener('change', function() {
            team2Side.value = (team1Side.value === 'HOME') ? 'AWAY' : 'HOME';
        });
        
        team2Side.addEventListener('change', function() {
            team1Side.value = (team2Side.value === 'HOME') ? 'AWAY' : 'HOME';
        });
    }

    // Form submission with AJAX
    const form = document.getElementById('addGameForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Disable submit button and show loading
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Saving...';
            
            // Basic client-side validation
            const team1Id = form.querySelector('select[name="team1_id"]').value;
            const team2Id = form.querySelector('select[name="team2_id"]').value;
            const gameDate = form.querySelector('input[name="game_date"]').value;
            
            if (!team1Id || !team2Id || !gameDate) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Missing Information',
                    text: 'Please fill in all required fields (Team 1, Team 2, and Game Date).',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });
                
                // Re-enable submit button
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
                return;
            }
            
            if (team1Id === team2Id) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Invalid Selection',
                    text: 'Please select different teams for Team 1 and Team 2.',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });
                
                // Re-enable submit button
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
                return;
            }
            
            const formData = new FormData(form);
            
            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: data.message || 'Game added successfully!',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000
                    });
                    
                    // Clear form
                    form.reset();
                    // Clear Select2 if available, otherwise clear regular selects
                    if (typeof $ !== 'undefined' && $.fn.select2) {
                        $('.select2').val(null).trigger('change');
                    } else {
                        document.querySelectorAll('select').forEach(select => {
                            select.selectedIndex = 0;
                        });
                    }
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: data.message || 'An error occurred while adding the game.',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'An error occurred while adding the game.',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });
            })
            .finally(() => {
                // Re-enable submit button
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            });
        });
    }
});
</script>

@endsection