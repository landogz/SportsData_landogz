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

    .category-header-fields {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        gap: 0.75rem 1rem;
        width: 100%;
    }

    .category-header-field {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.5rem 0.75rem;
        flex: 1 1 260px;
        min-width: 0;
    }

    .category-header-label {
        font-size: 0.75rem;
        font-weight: 600;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        opacity: 0.9;
        min-width: 2.75rem;
    }

    .category-title-input {
        flex: 1 1 140px;
        min-width: 0;
        min-height: 44px;
        padding: 0.5rem 0.75rem;
        border: 1px solid rgba(255, 255, 255, 0.55);
        border-radius: 0.5rem;
        background: rgba(255, 255, 255, 0.95);
        color: #0f172a;
        font-size: 1rem;
        font-weight: 600;
    }

    .category-key-hint {
        font-size: 0.8rem;
        font-weight: 500;
        opacity: 0.85;
        white-space: nowrap;
    }

    @media only screen and (max-width: 767px) {
        .category-header-fields {
            flex-direction: column;
            align-items: stretch;
        }

        .category-header-field {
            flex: 1 1 auto;
        }

        .category-key-hint {
            white-space: normal;
        }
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
            <h1><i class="fas fa-table me-2"></i>CFB Header Wings &amp; Quarterly Stats</h1>
        </div>
    </div>

    <div class="container-fluid">

        {{-- Tabs --}}
        <ul class="nav nav-tabs mb-3" id="cfbAdminTabs">
            <li class="nav-item">
                <a class="nav-link active" id="wings-tab" data-bs-toggle="tab" href="#wings">Header Wings</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="q3-tab" data-bs-toggle="tab" href="#q3">Quarterly Stats (Q3)</a>
            </li>
        </ul>

        <div class="tab-content">
        <div class="tab-pane fade show active" id="wings">

        {{-- Filter Section --}}
        <div class="card mb-4">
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
                    <div class="category-header-fields">
                        <div class="category-header-field">
                            <span class="category-header-label">Title</span>
                            <input
                                type="text"
                                class="category-title-input editable-title"
                                data-id="{{ $category->id }}"
                                data-field="display_title"
                                data-fallback="{{ $category->category_name }}"
                                value="{{ $category->display_title ?: $category->category_name }}"
                                maxlength="120"
                                aria-label="Display title for {{ $category->category_name }}"
                            >
                            <span class="category-key-hint">Key: {{ $category->category_name }}</span>
                        </div>
                        <div class="category-header-field">
                            <span class="category-header-label">Card</span>
                            <input
                                type="text"
                                class="category-title-input editable-title"
                                data-id="{{ $category->id }}"
                                data-field="display_code"
                                data-fallback="{{ \App\Repositories\CfbPlayoffs2026\CfbConferenceRepository::defaultHeaderWingsCodes()[$category->category_name] ?? $category->category_name }}"
                                value="{{ $category->display_code ?: (\App\Repositories\CfbPlayoffs2026\CfbConferenceRepository::defaultHeaderWingsCodes()[$category->category_name] ?? $category->category_name) }}"
                                maxlength="40"
                                aria-label="Card title for {{ $category->category_name }}"
                            >
                            <span class="category-key-hint">Top 24 card / public badge</span>
                        </div>
                    </div>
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
        </div>{{-- #categories-container --}}
        </div>{{-- #wings tab-pane --}}

        {{-- Q3 Quarterly Stats Tab --}}
        <div class="tab-pane fade" id="q3">
            <div style="background:#fff;border-radius:10px;box-shadow:0 4px 6px rgba(0,0,0,.08);overflow-x:auto;padding:1rem;">
                <table class="stats-table" id="q3Table" style="white-space:nowrap;font-size:.85rem;">
                    <thead>
                        <tr style="background:#1a1a2e;color:#fff;">
                            <th style="text-align:left;padding-left:10px;">Team</th>
                            <th colspan="2" style="background:#8a4500;">Q3 Info</th>
                            <th colspan="2" style="background:#2a5a2a;border-left:2px solid #555;">Home</th>
                            <th colspan="2" style="background:#2a2a8a;border-left:2px solid #555;">Away</th>
                            <th colspan="2" style="background:#5a2a2a;border-left:2px solid #555;">Favs</th>
                            <th colspan="2" style="background:#555;border-left:2px solid #555;">Dogs</th>
                            <th></th>
                        </tr>
                        <tr style="background:#1a1a2e;color:#fff;">
                            <th></th>
                            <th>Game Range</th><th>Year</th>
                            <th style="border-left:2px solid #555;">W</th><th>L</th>
                            <th style="border-left:2px solid #555;">W</th><th>L</th>
                            <th style="border-left:2px solid #555;">W</th><th>L</th>
                            <th style="border-left:2px solid #555;">W</th><th>L</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($q3Rows as $row)
                        <tr data-team-id="{{ $row->team_id }}" style="border-bottom:1px solid #eee;">
                            <td style="text-align:left;font-weight:600;padding-left:10px;">{{ $row->team_name }}</td>
                                    <td><input type="text" class="q3-input" name="q3_game_range" value="{{ $row->q3_game_range ?? '' }}" placeholder="Games 7-9" style="width:80px;text-align:center;border:1px solid #ccc;border-radius:4px;padding:4px;font-size:.85rem;"></td>
                            <td><input type="text" class="q3-input" name="q3_year"       value="{{ $row->q3_year      ?? '' }}" placeholder="2022" style="width:50px;text-align:center;border:1px solid #ccc;border-radius:4px;padding:4px;font-size:.85rem;"></td>
                            <td style="border-left:2px solid #ddd;"><input type="number" class="q3-input" name="q3_home_w" value="{{ $row->q3_home_w ?? 0 }}" min="0" style="width:45px;text-align:center;border:1px solid #ccc;border-radius:4px;padding:4px;font-size:.85rem;"></td>
                            <td><input type="number" class="q3-input" name="q3_home_l" value="{{ $row->q3_home_l ?? 0 }}" min="0" style="width:45px;text-align:center;border:1px solid #ccc;border-radius:4px;padding:4px;font-size:.85rem;"></td>
                            <td style="border-left:2px solid #ddd;"><input type="number" class="q3-input" name="q3_away_w" value="{{ $row->q3_away_w ?? 0 }}" min="0" style="width:45px;text-align:center;border:1px solid #ccc;border-radius:4px;padding:4px;font-size:.85rem;"></td>
                            <td><input type="number" class="q3-input" name="q3_away_l" value="{{ $row->q3_away_l ?? 0 }}" min="0" style="width:45px;text-align:center;border:1px solid #ccc;border-radius:4px;padding:4px;font-size:.85rem;"></td>
                            <td style="border-left:2px solid #ddd;"><input type="number" class="q3-input" name="q3_favs_w" value="{{ $row->q3_favs_w ?? 0 }}" min="0" style="width:45px;text-align:center;border:1px solid #ccc;border-radius:4px;padding:4px;font-size:.85rem;"></td>
                            <td><input type="number" class="q3-input" name="q3_favs_l" value="{{ $row->q3_favs_l ?? 0 }}" min="0" style="width:45px;text-align:center;border:1px solid #ccc;border-radius:4px;padding:4px;font-size:.85rem;"></td>
                            <td style="border-left:2px solid #ddd;"><input type="number" class="q3-input" name="q3_dogs_w" value="{{ $row->q3_dogs_w ?? 0 }}" min="0" style="width:45px;text-align:center;border:1px solid #ccc;border-radius:4px;padding:4px;font-size:.85rem;"></td>
                            <td><input type="number" class="q3-input" name="q3_dogs_l" value="{{ $row->q3_dogs_l ?? 0 }}" min="0" style="width:45px;text-align:center;border:1px solid #ccc;border-radius:4px;padding:4px;font-size:.85rem;"></td>
                            <td style="padding:4px 8px;">
                                <button class="btn btn-sm btn-primary" style="padding:2px 8px;font-size:.75rem;" onclick="saveQ3Row(this)">Save</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>{{-- #q3 tab-pane --}}

        </div>{{-- .tab-content --}}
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

// Select all text on focus so edits replace rather than append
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

function saveHeaderWingField(id, field, value, $el) {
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
                if ((field === 'display_title' || field === 'display_code') && response.data && response.data.value && $el && $el.is('input')) {
                    $el.val(response.data.value);
                }
                Toast.fire({
                    icon: 'success',
                    title: 'Updated successfully!'
                });
            } else {
                Toast.fire({
                    icon: 'error',
                    title: response.message || 'Failed to update.'
                });
                location.reload();
            }
        },
        error: function(xhr) {
            const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Error updating field.';
            Toast.fire({
                icon: 'error',
                title: msg
            });
            location.reload();
        }
    });
}

// Handle cell editing
$(document).on('blur', '.editable-cell', function() {
    const $cell = $(this);
    saveHeaderWingField($cell.data('id'), $cell.data('field'), $cell.text().trim(), $cell);
});

// Editable section titles (public banner names)
$(document).on('focus', '.editable-title', function() {
    this.select();
});

$(document).on('blur', '.editable-title', function() {
    const $input = $(this);
    let value = String($input.val() || '').trim();
    const fallback = String($input.data('fallback') || '').trim();
    if (value === '') {
        value = fallback;
        $input.val(value);
    }
    saveHeaderWingField($input.data('id'), $input.data('field'), value, $input);
});

$(document).on('keydown', '.editable-title', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        $(this).blur();
    }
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


<script>
function saveQ3Row(btn) {
    const row = btn.closest('tr');
    const teamId = row.dataset.teamId;
    const data = {
        _token: '{{ csrf_token() }}',
        team_id: teamId,
        q3_game_range: row.querySelector('[name=q3_game_range]').value,
        q3_year:       row.querySelector('[name=q3_year]').value,
        q3_home_w:     row.querySelector('[name=q3_home_w]').value,
        q3_home_l:     row.querySelector('[name=q3_home_l]').value,
        q3_away_w:     row.querySelector('[name=q3_away_w]').value,
        q3_away_l:     row.querySelector('[name=q3_away_l]').value,
        q3_favs_w:     row.querySelector('[name=q3_favs_w]').value,
        q3_favs_l:     row.querySelector('[name=q3_favs_l]').value,
        q3_dogs_w:     row.querySelector('[name=q3_dogs_w]').value,
        q3_dogs_l:     row.querySelector('[name=q3_dogs_l]').value,
    };
    fetch('{{ route("cfbQ3Header.update") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': data._token },
        body: JSON.stringify(data)
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            Toast.fire({ icon: 'success', title: 'Q3 stats saved!' });
        } else {
            Toast.fire({ icon: 'error', title: res.message || 'Save failed' });
        }
    })
    .catch(() => Toast.fire({ icon: 'error', title: 'Network error' }));
}
</script>

@endsection

