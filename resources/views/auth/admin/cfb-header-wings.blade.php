@extends('auth.layouts')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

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
    
    .category-card {
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        margin-bottom: 2rem;
        overflow: hidden;
    }
    
    .category-header {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        padding: 1rem 1.5rem;
        font-weight: 600;
        font-size: 1.2rem;
    }
    
    .category-body {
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

<div class="container-fluid">
    <div class="page-header">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">CFB Header Wings</li>
                </ol>
            </nav>
            <h1><i class="fas fa-table me-2"></i>CFB Header Wings Management</h1>
        </div>
    </div>

    <div class="container-fluid">
        {{-- Filter Section --}}
        <div class="card mb-4 d-none">
            <div class="card-body">
                <div class="row align-items-end">
                    <div class="col-md-3">
                        <label class="form-label"><strong>Select Existing:</strong></label>
                        <select class="form-select" id="select-existing-combination">
                            <option value="">-- Select --</option>
                            @foreach($existingCombinations as $combo)
                                <option value="{{ $combo['season_type'] }}-{{ $combo['year'] }}" 
                                        data-season="{{ $combo['season_type'] }}" 
                                        data-year="{{ $combo['year'] }}"
                                        {{ ($currentSeasonType === $combo['season_type'] && (string)$currentYear === (string)$combo['year']) ? 'selected' : '' }}>
                                    {{ $combo['label'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label"><strong>Season Type:</strong></label>
                        <select class="form-select" id="filter-season-type">
                            @foreach($availableSeasons as $season)
                                <option value="{{ $season }}" {{ ($currentSeasonType === $season) ? 'selected' : '' }}>{{ ucfirst($season) }}</option>
                            @endforeach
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
        
        <div id="categories-container">
            @foreach($categories as $category)
            <div class="category-card">
                <div class="category-header">
                    {{ $category->category_name }}
                </div>
                <div class="category-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="mb-3">Favs</h5>
                            <table class="stats-table">
                                <thead>
                                    <tr>
                                        <th>Favs</th>
                                        <th>H Favs</th>
                                        <th>DD HF</th>
                                        <th>H Dogs</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="editable-cell" contenteditable="true" data-id="{{ $category->id }}" data-field="favs">{{ $category->favs }}</td>
                                        <td class="editable-cell" contenteditable="true" data-id="{{ $category->id }}" data-field="h_favs">{{ $category->h_favs }}</td>
                                        <td class="editable-cell" contenteditable="true" data-id="{{ $category->id }}" data-field="dd_hf">{{ $category->dd_hf }}</td>
                                        <td class="editable-cell" contenteditable="true" data-id="{{ $category->id }}" data-field="h_dogs">{{ $category->h_dogs }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5 class="mb-3">Dogs</h5>
                            <table class="stats-table">
                                <thead>
                                    <tr>
                                        <th>Dogs</th>
                                        <th>R Dog</th>
                                        <th>DD RF</th>
                                        <th>R Favs</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="editable-cell" contenteditable="true" data-id="{{ $category->id }}" data-field="dogs">{{ $category->dogs }}</td>
                                        <td class="editable-cell" contenteditable="true" data-id="{{ $category->id }}" data-field="r_dog">{{ $category->r_dog }}</td>
                                        <td class="editable-cell" contenteditable="true" data-id="{{ $category->id }}" data-field="dd_rf">{{ $category->dd_rf }}</td>
                                        <td class="editable-cell" contenteditable="true" data-id="{{ $category->id }}" data-field="r_favs">{{ $category->r_favs }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-md-4">
                            <label><strong>SU:</strong></label>
                            <div class="editable-cell" contenteditable="true" data-id="{{ $category->id }}" data-field="su" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">{{ $category->su }}</div>
                        </div>
                        <div class="col-md-4">
                            <label><strong>ATS:</strong></label>
                            <div class="editable-cell" contenteditable="true" data-id="{{ $category->id }}" data-field="ats" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">{{ $category->ats }}</div>
                        </div>
                        <div class="col-md-4">
                            <label><strong>OU:</strong></label>
                            <div class="editable-cell" contenteditable="true" data-id="{{ $category->id }}" data-field="ou" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">{{ $category->ou }}</div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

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

// Handle cell editing
$(document).on('blur', '.editable-cell', function() {
    const $cell = $(this);
    const id = $cell.data('id');
    const field = $cell.data('field');
    const value = $cell.text().trim();
    
    $.ajax({
        url: '{{ route("cfbHeaderWings.update") }}',
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            id: id,
            field: field,
            value: value
        },
        success: function(response) {
            if (response.status === 200) {
                Toast.fire({
                    icon: 'success',
                    title: 'Updated successfully!'
                });
            } else {
                Toast.fire({
                    icon: 'error',
                    title: response.message || 'Failed to update.'
                });
                // Revert the cell value
                location.reload();
            }
        },
        error: function() {
            Toast.fire({
                icon: 'error',
                title: 'Error updating field.'
            });
            // Revert the cell value
            location.reload();
        }
    });
});

// Function to load category data via AJAX
function loadCategoryData(seasonType, year) {
    $('#categories-container').html('<div class="text-center py-5"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
    $.ajax({
        url: '{{ route("cfbHeaderWings.getData") }}',
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        data: { season_type: seasonType, year: year },
        success: function(response) {
            if (response.status === 200) {
                $('#categories-container').html(response.html);
                // Update current display
                $('.text-muted').text(`Current: ${seasonType.charAt(0).toUpperCase() + seasonType.slice(1)} ${year}`);
            } else {
                Toast.fire({
                    icon: 'error',
                    title: response.message || 'Failed to load data.'
                });
                $('#categories-container').html('<div class="alert alert-danger">Failed to load data.</div>');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error:', error);
            Toast.fire({
                icon: 'error',
                title: 'Error loading data.'
            });
            $('#categories-container').html('<div class="alert alert-danger">Failed to load data.</div>');
        }
    });
}

// Function to refresh the existing combinations dropdown
function refreshCombinationsDropdown(selectedSeasonType, selectedYear) {
    $.ajax({
        url: '{{ route("cfbHeaderWings.getExistingCombinations") }}',
        method: 'GET',
        success: function(response) {
            let optionsHtml = '<option value="">-- Select --</option>';
            response.forEach(combo => {
                const isSelected = (combo.season_type === selectedSeasonType && combo.year === selectedYear) ? 'selected' : '';
                optionsHtml += `<option value="${combo.season_type}-${combo.year}" data-season="${combo.season_type}" data-year="${combo.year}" ${isSelected}>${combo.label}</option>`;
            });
            $('#select-existing-combination').html(optionsHtml);
        },
        error: function() {
            Toast.fire({
                icon: 'error',
                title: 'Error refreshing combinations.'
            });
        }
    });
}

// Handle existing combination selection
$(document).on('change', '#select-existing-combination', function() {
    const selectedOption = $(this).find('option:selected');
    if (selectedOption.val()) {
        const seasonType = selectedOption.data('season');
        const year = selectedOption.data('year');
        
        $('#filter-season-type').val(seasonType);
        $('#filter-year').val(year);
        
        const url = new URL(window.location.href);
        url.searchParams.set('season_type', seasonType);
        url.searchParams.set('year', year);
        window.history.pushState({}, '', url.toString());
        
        loadCategoryData(seasonType, year);
    }
});

// Handle filter apply button
$(document).on('click', '#filter-apply-btn', function() {
    const seasonType = $('#filter-season-type').val();
    const year = $('#filter-year').val().trim();
    
    if (!/^\d{4}$/.test(year)) {
        Toast.fire({ icon: 'error', title: 'Please enter a valid 4-digit year' });
        return;
    }
    
    const url = new URL(window.location.href);
    url.searchParams.set('season_type', seasonType);
    url.searchParams.set('year', year);
    window.history.pushState({}, '', url.toString());
    
    loadCategoryData(seasonType, year);
});

// Handle create new button
$(document).on('click', '#create-new-btn', function() {
    const seasonType = $('#filter-season-type').val();
    const year = $('#filter-year').val().trim();
    
    if (!/^\d{4}$/.test(year)) {
        Toast.fire({ icon: 'error', title: 'Please enter a valid 4-digit year' });
        return;
    }
    
    $.ajax({
        url: '{{ route("cfbHeaderWings.check") }}',
        method: 'GET',
        data: { season_type: seasonType, year: year },
        success: function(response) {
            if (response.exists) {
                Toast.fire({ icon: 'warning', title: 'This combination already exists. Loading...' });
                const url = new URL(window.location.href);
                url.searchParams.set('season_type', seasonType);
                url.searchParams.set('year', year);
                window.history.pushState({}, '', url.toString());
                loadCategoryData(seasonType, year);
            } else {
                $.ajax({
                    url: '{{ route("cfbHeaderWings.create") }}',
                    method: 'POST',
                    data: { season_type: seasonType, year: year, _token: '{{ csrf_token() }}' },
                    success: function(response) {
                        if (response.status === 200) {
                            Toast.fire({ icon: 'success', title: 'New entries created successfully!' });
                            const url = new URL(window.location.href);
                            url.searchParams.set('season_type', seasonType);
                            url.searchParams.set('year', year);
                            window.history.pushState({}, '', url.toString());
                            refreshCombinationsDropdown(seasonType, year);
                            loadCategoryData(seasonType, year);
                        } else {
                            Toast.fire({ icon: 'error', title: 'Failed to create new entries' });
                        }
                    },
                    error: function() {
                        Toast.fire({ icon: 'error', title: 'Error creating new entries' });
                    }
                });
            }
        }
    });
});
</script>

@endsection

