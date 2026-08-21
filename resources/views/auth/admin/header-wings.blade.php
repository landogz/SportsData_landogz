@extends('auth.layouts')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />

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
        opacity: 1;
    }
    
    .division-card {
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        margin-bottom: 2rem;
        overflow: hidden;
    }
    
    .division-header {
        background: linear-gradient(135deg, #343a40 0%, #495057 100%);
        color: white;
        padding: 1rem 1.5rem;
        font-weight: 600;
        font-size: 1.2rem;
    }
    
    .division-body {
        padding: 1.5rem;
    }
    
    .stats-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 1rem;
    }
    
    .stats-table th,
    .stats-table td {
        padding: 10px;
        text-align: center;
        border: 1px solid #dee2e6;
    }
    
    .stats-table th {
        background-color: #f8f9fa;
        font-weight: 600;
    }
    
    .editable-cell {
        cursor: pointer;
        transition: background-color 0.2s;
    }
    
    .editable-cell:hover {
        background-color: #e9ecef;
    }
    
    .editable-cell input {
        width: 100%;
        border: none;
        text-align: center;
        padding: 5px;
    }
    
    .vs-division-row {
        background-color: #f8f9fa;
    }
</style>

<div class="container-fluid">
    <div class="page-header">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Header Wings</li>
                </ol>
            </nav>
            <h1><i class="fas fa-table me-2"></i>Header Wings Management</h1>
        </div>
    </div>

    <div class="container-fluid">
        {{-- Filter Section --}}
        <div class="card mb-4">
            <div class="card-body">
                <div class="row align-items-end">
                    <div class="col-md-3">
                        <label class="form-label"><strong>Select Existing:</strong></label>
                        <select class="form-select" id="select-existing-combination">
                            <option value="">-- Select Season/Year --</option>
                            @foreach($existingCombinations ?? [] as $combo)
                                <option value="{{ $combo['season_type'] }}_{{ $combo['year'] }}" 
                                        data-season="{{ $combo['season_type'] }}" 
                                        data-year="{{ $combo['year'] }}"
                                        {{ ($currentSeasonType ?? '') === $combo['season_type'] && ($currentYear ?? '') === $combo['year'] ? 'selected' : '' }}>
                                    {{ $combo['label'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label"><strong>Season Type:</strong></label>
                        <select class="form-select" id="filter-season-type">
                            <option value="regseason" {{ ($currentSeasonType ?? 'regseason') === 'regseason' ? 'selected' : '' }}>NFL Regseason</option>
                            <option value="playoffs" {{ ($currentSeasonType ?? 'regseason') === 'playoffs' ? 'selected' : '' }}>NFL Playoffs</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label"><strong>Year:</strong></label>
                        <input type="text" class="form-control" id="filter-year" value="{{ $currentYear ?? '2025' }}" placeholder="2025" maxlength="4">
                    </div>
                    <div class="col-md-3">
                        <button type="button" class="btn btn-primary" id="filter-apply-btn">
                            <i class="fas fa-filter"></i> Apply Filter
                        </button>
                        <button type="button" class="btn btn-success ms-2" id="create-new-btn">
                            <i class="fas fa-plus"></i> Create New
                        </button>
                    </div>
                    <div class="col-md-2 text-end">
                        <small class="text-muted">Current: {{ ucfirst($currentSeasonType ?? 'regseason') }} {{ $currentYear ?? '2025' }}</small>
                    </div>
                </div>
            </div>
        </div>
        
        <div id="divisions-container">
        @foreach($divisions as $division)
        <div class="division-card">
            <div class="division-header">
                {{ $division->division_name }}
            </div>
            <div class="division-body">
                <table class="stats-table">
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>HF</th>
                            <th>RF</th>
                            <th>HD</th>
                            <th>RD</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $vsDivisions = json_decode($division->vs_divisions, true) ?? [];
                        @endphp
                        {{-- Dynamic "Vs Division" rows --}}
                        @foreach($vsDivisions as $vsDiv)
                        @php
                            if(!isset($vsDiv['division']) || $vsDiv['division'] == '') continue;
                            $vsDivName = $vsDiv['division'];
                        @endphp
                        <tr class="category-row vs-division-row" data-category="Vs {{ $vsDivName }}" data-division-id="{{ $division->id }}" data-vs-div="{{ $vsDivName }}">
                            <td>
                                <select class="form-select category-select" data-id="{{ $division->id }}" data-row-category="Vs {{ $vsDivName }}" style="min-width: 200px;">
                                    <option value="">Select Category</option>
                                    @foreach($allDivisions as $div)
                                        <option value="Vs {{ $div }}" {{ $vsDivName === $div ? 'selected' : '' }}>Vs {{ $div }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="editable-cell" contenteditable="true" data-id="{{ $division->id }}" data-field="vs_hf" data-vs-div="{{ $vsDivName }}">
                                {{ $vsDiv['hf'] ?? '0-0' }}
                            </td>
                            <td class="editable-cell" contenteditable="true" data-id="{{ $division->id }}" data-field="vs_rf" data-vs-div="{{ $vsDivName }}">
                                {{ $vsDiv['rf'] ?? '0-0' }}
                            </td>
                            <td class="editable-cell" contenteditable="true" data-id="{{ $division->id }}" data-field="vs_hd" data-vs-div="{{ $vsDivName }}">
                                {{ $vsDiv['hd'] ?? '0-0' }}
                            </td>
                            <td class="editable-cell" contenteditable="true" data-id="{{ $division->id }}" data-field="vs_rd" data-vs-div="{{ $vsDivName }}">
                                {{ $vsDiv['rd'] ?? '0-0' }}
                            </td>
                        </tr>
                        @endforeach
                        {{-- Fixed "vs All Non Div" row (second row) --}}
                        <tr class="category-row fixed-non-div-row" data-category="vs All Non Div" data-division-id="{{ $division->id }}" style="background-color: #fff3cd;">
                            <td>
                                <strong>vs All Non Div</strong>
                            </td>
                            <td class="editable-cell" contenteditable="true" data-id="{{ $division->id }}" data-field="non_div_hf" data-vs-div="">
                                {{ $division->non_div_hf }}
                            </td>
                            <td class="editable-cell" contenteditable="true" data-id="{{ $division->id }}" data-field="non_div_rf" data-vs-div="">
                                {{ $division->non_div_rf }}
                            </td>
                            <td class="editable-cell" contenteditable="true" data-id="{{ $division->id }}" data-field="non_div_hd" data-vs-div="">
                                {{ $division->non_div_hd }}
                            </td>
                            <td class="editable-cell" contenteditable="true" data-id="{{ $division->id }}" data-field="non_div_rd" data-vs-div="">
                                {{ $division->non_div_rd }}
                            </td>
                        </tr>
                    </tbody>
                </table>
                
                <div class="row mt-3">
                    <div class="col-md-3">
                        <label><strong>SU:</strong></label>
                        <div class="editable-cell" contenteditable="true" data-id="{{ $division->id }}" data-field="su" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">{{ $division->su }}</div>
                    </div>
                    <div class="col-md-3">
                        <label><strong>ATS:</strong></label>
                        <div class="editable-cell" contenteditable="true" data-id="{{ $division->id }}" data-field="ats" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">{{ $division->ats }}</div>
                    </div>
                    <div class="col-md-3">
                        <label><strong>OU:</strong></label>
                        <div class="editable-cell" contenteditable="true" data-id="{{ $division->id }}" data-field="ou" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">{{ $division->ou }}</div>
                    </div>
                    <div class="col-md-3">
                        <label><strong>Rank:</strong></label>
                        <div class="editable-cell" contenteditable="true" data-id="{{ $division->id }}" data-field="division_rank" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">{{ $division->division_rank ?? '' }}</div>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-12 mb-2">
                        <strong>Public banner HOME / AWAY</strong>
                    </div>
                    <div class="col-md-2">
                        <label><strong>HF:</strong></label>
                        <div class="editable-cell" contenteditable="true" data-id="{{ $division->id }}" data-field="h_favs" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">{{ $division->h_favs ?? '0-0' }}</div>
                    </div>
                    <div class="col-md-2">
                        <label><strong>DD HF:</strong></label>
                        <div class="editable-cell" contenteditable="true" data-id="{{ $division->id }}" data-field="dd_hf" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">{{ $division->dd_hf ?? '0-0' }}</div>
                    </div>
                    <div class="col-md-2">
                        <label><strong>H Dogs:</strong></label>
                        <div class="editable-cell" contenteditable="true" data-id="{{ $division->id }}" data-field="h_dogs" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">{{ $division->h_dogs ?? '0-0' }}</div>
                    </div>
                    <div class="col-md-2">
                        <label><strong>NH Favs:</strong></label>
                        <div class="editable-cell" contenteditable="true" data-id="{{ $division->id }}" data-field="r_favs" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">{{ $division->r_favs ?? '0-0' }}</div>
                    </div>
                    <div class="col-md-2">
                        <label><strong>NH Dogs:</strong></label>
                        <div class="editable-cell" contenteditable="true" data-id="{{ $division->id }}" data-field="r_dog" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">{{ $division->r_dog ?? '0-0' }}</div>
                    </div>
                    <div class="col-md-2">
                        <label><strong>NH DD:</strong></label>
                        <div class="editable-cell" contenteditable="true" data-id="{{ $division->id }}" data-field="dd_rf" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">{{ $division->dd_rf ?? '0-0' }}</div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
        </div>
    </div>
</div>

<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
.swal2-container {
    z-index: 9999 !important;
}
.swal2-popup {
    position: fixed !important;
    top: 20px !important;
    right: 20px !important;
    left: auto !important;
    margin: 0 !important;
    width: auto !important;
    min-width: 300px !important;
}
</style>

<script>
// Configure SweetAlert2 for top-right positioning
const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
    didOpen: (toast) => {
        toast.addEventListener('mouseenter', Swal.stopTimer)
        toast.addEventListener('mouseleave', Swal.resumeTimer)
    }
});

// Handle existing combination selection
$(document).on('change', '#select-existing-combination', function() {
    const selectedOption = $(this).find('option:selected');
    if (selectedOption.val()) {
        const seasonType = selectedOption.data('season');
        const year = selectedOption.data('year');
        
        // Update the filter inputs
        $('#filter-season-type').val(seasonType);
        $('#filter-year').val(year);
        
        // Update URL without reload
        const url = new URL(window.location.href);
        url.searchParams.set('season_type', seasonType);
        url.searchParams.set('year', year);
        window.history.pushState({}, '', url.toString());
        
        // Load data via AJAX
        loadDivisionData(seasonType, year);
    }
});

// Function to load division data via AJAX
function loadDivisionData(seasonType, year) {
    // Show loading indicator
    const loadingToast = Toast.fire({
        icon: 'info',
        title: 'Loading data...',
        timer: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    $.ajax({
        url: '{{ route("headerWings.getData") }}',
        method: 'GET',
        data: {
            season_type: seasonType,
            year: year
        },
        success: function(response) {
            if (response.status === 200) {
                // Replace the divisions container
                $('#divisions-container').html(response.html);
                
                // Update current display
                $('.text-muted').last().text(`Current: ${seasonType.charAt(0).toUpperCase() + seasonType.slice(1)} ${year}`);
                
                // Re-initialize event handlers for the new content
                initializeEventHandlers();
                
                Swal.close();
                Toast.fire({
                    icon: 'success',
                    title: 'Data loaded successfully'
                });
            } else {
                Swal.close();
                Toast.fire({
                    icon: 'error',
                    title: 'Failed to load data'
                });
            }
        },
        error: function() {
            Swal.close();
            Toast.fire({
                icon: 'error',
                title: 'Error loading data'
            });
        }
    });
}

// Function to re-initialize event handlers after AJAX load
function initializeEventHandlers() {
    // Event handlers are already bound using $(document).on() so they should work
    // But we can add any specific initialization here if needed
}

// Function to refresh the combinations dropdown
function refreshCombinationsDropdown() {
    $.ajax({
        url: '{{ route("headerWings") }}',
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        data: {
            get_combinations_only: true
        },
        success: function(response) {
            if (response.status === 200 && response.combinations) {
                const $select = $('#select-existing-combination');
                const currentValue = $select.val();
                
                // Clear and rebuild the dropdown
                $select.empty().append('<option value="">-- Select Season/Year --</option>');
                
                // Add all combinations
                response.combinations.forEach(function(combo) {
                    const option = $('<option></option>')
                        .attr('value', combo.value)
                        .attr('data-season', combo.season_type)
                        .attr('data-year', combo.year)
                        .text(combo.label);
                    $select.append(option);
                });
                
                // Restore the selected value if it still exists
                if (currentValue) {
                    $select.val(currentValue);
                }
            }
        },
        error: function() {
            // Silently fail - dropdown will update on next page load
        }
    });
}

// Handle filter apply button
$(document).on('click', '#filter-apply-btn', function() {
    const seasonType = $('#filter-season-type').val();
    const year = $('#filter-year').val().trim();
    
    // Validate year
    if (!/^\d{4}$/.test(year)) {
        Toast.fire({
            icon: 'error',
            title: 'Please enter a valid 4-digit year'
        });
        return;
    }
    
    // Update URL without reload
    const url = new URL(window.location.href);
    url.searchParams.set('season_type', seasonType);
    url.searchParams.set('year', year);
    window.history.pushState({}, '', url.toString());
    
    // Load data via AJAX
    loadDivisionData(seasonType, year);
});

// Handle create new button
$(document).on('click', '#create-new-btn', function() {
    const seasonType = $('#filter-season-type').val();
    const year = $('#filter-year').val().trim();
    
    // Validate year
    if (!/^\d{4}$/.test(year)) {
        Toast.fire({
            icon: 'error',
            title: 'Please enter a valid 4-digit year'
        });
        return;
    }
    
    // Check if this combination already exists
    $.ajax({
        url: '{{ route("headerWings.check") }}',
        method: 'GET',
        data: {
            season_type: seasonType,
            year: year
        },
        success: function(response) {
            if (response.exists) {
                Toast.fire({
                    icon: 'warning',
                    title: 'This combination already exists. Loading...'
                });
                // Update URL and load data without reload
                const url = new URL(window.location.href);
                url.searchParams.set('season_type', seasonType);
                url.searchParams.set('year', year);
                window.history.pushState({}, '', url.toString());
                
                // Load the existing data
                loadDivisionData(seasonType, year);
            } else {
                // Create new entries
                $.ajax({
                    url: '{{ route("headerWings.create") }}',
                    method: 'POST',
                    data: {
                        season_type: seasonType,
                        year: year,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.status === 200) {
                            Toast.fire({
                                icon: 'success',
                                title: 'New entries created successfully!'
                            });
                            
                            // Update URL without reload
                            const url = new URL(window.location.href);
                            url.searchParams.set('season_type', seasonType);
                            url.searchParams.set('year', year);
                            window.history.pushState({}, '', url.toString());
                            
                            // Refresh the dropdown options via AJAX
                            refreshCombinationsDropdown();
                            
                            // Load the new data
                            setTimeout(function() {
                                loadDivisionData(seasonType, year);
                            }, 300);
                        } else {
                            Toast.fire({
                                icon: 'error',
                                title: 'Failed to create new entries'
                            });
                        }
                    },
                    error: function() {
                        Toast.fire({
                            icon: 'error',
                            title: 'Error creating new entries'
                        });
                    }
                });
            }
        }
    });
});

// Allow Enter key on year input to apply filter
$(document).on('keypress', '#filter-year', function(e) {
    if (e.which === 13) {
        $('#filter-apply-btn').click();
    }
});

$(document).ready(function() {
    // Select all text when clicking an editable cell so user replaces rather than appends
    $(document).on('focus', '.editable-cell', function() {
        const el = this;
        setTimeout(function() {
            const range = document.createRange();
            range.selectNodeContents(el);
            const sel = window.getSelection();
            sel.removeAllRanges();
            sel.addRange(range);
        }, 10);
    });

    // Handle editable cell changes — use delegation so AJAX-loaded cells also save
    $(document).on('blur', '.editable-cell', function() {
        const $cell = $(this);
        const id = $cell.data('id');
        const field = $cell.data('field');
        const value = $cell.text().trim();
        const vsDiv = $cell.data('vs-div');
        
        // Handle vs_divisions JSON update
        if (field && field.startsWith('vs_')) {
            updateVsDivision(id, vsDiv, field, value, $cell);
        } else {
            // Regular field update
            $.ajax({
                url: '{{ route("headerWings.update") }}',
                method: 'POST',
                data: {
                    id: id,
                    field: field,
                    value: value,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.status === 200) {
                        Toast.fire({
                            icon: 'success',
                            title: 'Updated successfully'
                        });
                    } else {
                        Toast.fire({
                            icon: 'error',
                            title: 'Failed to update'
                        });
                    }
                },
                error: function() {
                    Toast.fire({
                        icon: 'error',
                        title: 'Error updating data'
                    });
                }
            });
        }
    });
    
    function updateVsDivision(id, vsDiv, field, value, $cell) {
        // Get current vs_divisions data
        $.ajax({
            url: '{{ route("headerWings.get") }}',
            method: 'GET',
            data: { id: id },
            success: function(response) {
                let vsDivisions = response.vs_divisions || [];
                const fieldName = field.replace('vs_', ''); // Remove 'vs_' prefix
                
                // Find and update the division
                let found = false;
                vsDivisions = vsDivisions.map(function(item) {
                    if (item.division === vsDiv) {
                        found = true;
                        item[fieldName] = value;
                    }
                    return item;
                });
                
                // If division not found, add it
                if (!found) {
                    vsDivisions.push({
                        division: vsDiv,
                        [fieldName]: value,
                        hf: fieldName === 'hf' ? value : '0-0',
                        rf: fieldName === 'rf' ? value : '0-0',
                        hd: fieldName === 'hd' ? value : '0-0',
                        rd: fieldName === 'rd' ? value : '0-0'
                    });
                }
                
                // Update the vs_divisions field
                $.ajax({
                    url: '{{ route("headerWings.update") }}',
                    method: 'POST',
                    data: {
                        id: id,
                        field: 'vs_divisions',
                        value: JSON.stringify(vsDivisions),
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.status === 200) {
                            Toast.fire({
                                icon: 'success',
                                title: 'Updated successfully'
                            });
                            // Update the cell value in the UI without reload
                            $cell.text(value);
                        } else {
                            Toast.fire({
                                icon: 'error',
                                title: 'Failed to update'
                            });
                        }
                    },
                    error: function() {
                        Toast.fire({
                            icon: 'error',
                            title: 'Error updating data'
                        });
                    }
                });
            }
        });
    }
    
    // Handle category dropdown change
    $(document).on('change', '.category-select', function() {
        const $select = $(this);
        const divisionId = $select.data('id');
        const oldCategory = $select.data('row-category');
        const newCategory = $select.val();
        const $row = $select.closest('tr');
        const oldVsDiv = $row.data('vs-div');
        
        // If no category selected or same category, revert
        if (!newCategory || oldCategory === newCategory) {
            $select.val(oldCategory);
            return;
        }
        
        // Get current vs_divisions
        $.ajax({
            url: '{{ route("headerWings.get") }}',
            method: 'GET',
            data: { id: divisionId },
            success: function(response) {
                let vsDivisions = response.vs_divisions || [];
                const newDivName = newCategory.replace('Vs ', '');
                
                // Remove old division from vs_divisions
                if (oldVsDiv) {
                    vsDivisions = vsDivisions.filter(item => item.division !== oldVsDiv);
                }
                
                // Check if new division already exists in another row
                const existingDiv = vsDivisions.find(item => item.division === newDivName);
                if (existingDiv) {
                    // Use existing data
                    vsDivisions = vsDivisions.map(item => {
                        if (item.division === newDivName) {
                            return item;
                        }
                        return item;
                    });
                } else {
                    // Add new division with current row's values or defaults
                    const currentHf = $row.find('[data-field="vs_hf"]').text().trim() || '0-0';
                    const currentRf = $row.find('[data-field="vs_rf"]').text().trim() || '0-0';
                    const currentHd = $row.find('[data-field="vs_hd"]').text().trim() || '0-0';
                    const currentRd = $row.find('[data-field="vs_rd"]').text().trim() || '0-0';
                    
                    vsDivisions.push({
                        division: newDivName,
                        hf: currentHf,
                        rf: currentRf,
                        hd: currentHd,
                        rd: currentRd
                    });
                }
                
                // Update the database
                $.ajax({
                    url: '{{ route("headerWings.update") }}',
                    method: 'POST',
                    data: {
                        id: divisionId,
                        field: 'vs_divisions',
                        value: JSON.stringify(vsDivisions),
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.status === 200) {
                            Toast.fire({
                                icon: 'success',
                                title: 'Category updated successfully'
                            });
                            
                            // Update row data attributes
                            $row.attr('data-category', newCategory);
                            $row.attr('data-vs-div', newDivName);
                            $select.data('row-category', newCategory);
                            
                            // Update data-vs-div on all editable cells in this row
                            $row.find('.editable-cell').each(function() {
                                $(this).attr('data-vs-div', newDivName);
                            });
                            
                            // Update cell values if division exists
                            const updatedDiv = vsDivisions.find(item => item.division === newDivName);
                            if (updatedDiv) {
                                $row.find('[data-field="vs_hf"]').text(updatedDiv.hf || '0-0');
                                $row.find('[data-field="vs_rf"]').text(updatedDiv.rf || '0-0');
                                $row.find('[data-field="vs_hd"]').text(updatedDiv.hd || '0-0');
                                $row.find('[data-field="vs_rd"]').text(updatedDiv.rd || '0-0');
                            }
                        } else {
                            Toast.fire({
                                icon: 'error',
                                title: 'Failed to update category'
                            });
                            // Revert dropdown selection
                            $select.val(oldCategory);
                        }
                    },
                    error: function() {
                        Toast.fire({
                            icon: 'error',
                            title: 'Error updating category'
                        });
                        // Revert dropdown selection
                        $select.val(oldCategory);
                    }
                });
            }
        });
    });
    
});
</script>

@endsection

