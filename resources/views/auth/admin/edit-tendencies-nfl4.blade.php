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
    
    .form-select {
        border-radius: 10px;
        border: 2px solid #e9ecef;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }
    
    .form-select:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }
    
    .btn-create {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
        border-radius: 10px;
        padding: 0.75rem 2rem;
        font-weight: 600;
        color: white;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        display: inline-flex;
        align-items: center;
        font-size: 1rem;
    }
    
    .btn-create:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(40, 167, 69, 0.4);
        color: white;
    }
    
    .btn-create i {
        margin-right: 0.5rem;
        font-size: 1.1rem;
    }
    
    .btn-secondary-custom {
        background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
        border: none;
        border-radius: 10px;
        padding: 0.75rem 2rem;
        font-weight: 600;
        color: white;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(108, 117, 125, 0.3);
        display: inline-flex;
        align-items: center;
        font-size: 1rem;
        text-decoration: none;
    }
    
    .btn-secondary-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(108, 117, 125, 0.4);
        color: white;
    }
    
    .nav-tabs {
        border-bottom: 3px solid #e9ecef;
        margin-bottom: 1.5rem;
    }
    
    .nav-tabs .nav-link {
        border: none;
        border-bottom: 3px solid transparent;
        color: #6c757d;
        font-weight: 600;
        padding: 1rem 2rem;
        transition: all 0.3s ease;
        margin-right: 0.5rem;
    }
    
    .nav-tabs .nav-link:hover {
        border-color: transparent;
        color: #007bff;
    }
    
    .nav-tabs .nav-link.active {
        color: #007bff;
        border-bottom-color: #007bff;
        background: transparent;
    }
    
    .tendency-item {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        border: 1px solid #e9ecef;
        transition: all 0.3s ease;
    }
    
    .tendency-item:hover {
        box-shadow: 0 5px 20px rgba(0,0,0,0.12);
        transform: translateY(-2px);
    }
    
    .card-body {
        padding: 2rem;
    }
    
    .tendency-active-checkbox {
        transform: scale(1.5);
        -webkit-transform: scale(1.5);
        -moz-transform: scale(1.5);
        margin: 5px;
        cursor: pointer;
    }
    
    .tendency-active-label {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-weight: 600;
        color: #495057;
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
    }
    
    /* Hide G Default Selection section */
    .main-card > .section-header:first-of-type,
    .main-card > .section-header:first-of-type + .card-body {
        display: none !important;
    }
    
    /* Table styling for tendencies */
    .table-responsive table {
        margin-bottom: 0;
    }
    
    .table-responsive table thead th {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        color: white;
        font-weight: 600;
        text-align: center;
        vertical-align: middle;
        border: 1px solid #0056b3;
    }
    
    .table-responsive table tbody td {
        vertical-align: middle;
        padding: 1rem;
    }
    
    .table-responsive table tbody tr:hover {
        background-color: #f8f9fa;
    }
</style>

<div class="container-fluid">
    <!-- Professional Header -->
    <div class="page-header">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('nfl4') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('nfl4') }}">NFL4</a></li>
                    <li class="breadcrumb-item active">Edit Tendencies - {{ $team->team_name }}</li>
                </ol>
            </nav>
            <h1>Edit Tendencies - {{ $team->team_name }}</h1>
        </div>
    </div>

    <div class="container">
        <a href="{{ route('nfl4') }}" class="back-btn">
            <i class="bi bi-arrow-left me-2"></i>
            Back to NFL4
        </a>

        <!-- Main Card -->
        <div class="main-card">
            <!-- G Default Section -->
            <div class="section-header">
                <h5 class="section-title">
                    <i class="bi bi-gear"></i>
                    G Default Selection
                </h5>
            </div>
            <div class="card-body">
                <div class="form-section">
                    <div class="row">
                        <div class="col-md-6">
                            <label for="gtendy-select" class="form-label">G Default</label>
                            <select id="gtendy-select" class="form-control">
                                <option value="G1" {{ ($team->Gtendy ?? '') == 'G1' ? 'selected' : '' }}>G1</option>
                                <option value="G2" {{ ($team->Gtendy ?? '') == 'G2' ? 'selected' : '' }}>G2</option>
                                <option value="G3" {{ ($team->Gtendy ?? '') == 'G3' ? 'selected' : '' }}>G3</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tendencies Section -->
            <div class="section-header">
                <h5 class="section-title">
                    <i class="bi bi-list-ul"></i>
                    Tendencies Data
                </h5>
            </div>
            <div class="card-body">
                <!-- Table Layout: 1 Description Column + 3 Result Columns (G1, G2, G3) -->
                <div class="table-responsive mt-3">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th style="width: 40%;">Description</th>
                                <th style="width: 20%;">G1</th>
                                <th style="width: 20%;">G2</th>
                                <th style="width: 20%;">G3</th>
                            </tr>
                        </thead>
                        <tbody>
                            @for($row = 0; $row < 4; $row++)
                            <tr>
                                <td>
                                    <div class="mb-2">
                                        <label class="tendency-active-label">
                                            <input type="checkbox" class="tendency-active-checkbox" name="row_{{ $row }}_active" 
                                                {{ (isset($gdata['g1'][$row]['active']) && ($gdata['g1'][$row]['active'] == true || $gdata['g1'][$row]['active'] == '1' || $gdata['g1'][$row]['active'] === 'yes')) ? 'checked' : '' }}>
                                            Active
                                        </label>
                                    </div>
                                    @php
                                        // Split description by <br> to get two parts
                                        $description = isset($gdata['g1'][$row]['description']) ? html_entity_decode($gdata['g1'][$row]['description'], ENT_QUOTES, 'UTF-8') : '';
                                        $descParts = explode('<br>', $description);
                                        $desc1 = isset($descParts[0]) ? htmlspecialchars($descParts[0], ENT_QUOTES, 'UTF-8') : '';
                                        $desc2 = isset($descParts[1]) ? htmlspecialchars($descParts[1], ENT_QUOTES, 'UTF-8') : '';
                                    @endphp
                                    <input type="text" class="form-control tendency-description-row mb-2" 
                                        name="row_{{ $row }}_description_1" 
                                        data-row="{{ $row }}"
                                        data-desc="1"
                                        value="{{ $desc1 }}" 
                                        placeholder="Enter description 1" 
                                        maxlength="20">
                                    <input type="text" class="form-control tendency-description-row" 
                                        name="row_{{ $row }}_description_2" 
                                        data-row="{{ $row }}"
                                        data-desc="2"
                                        value="{{ $desc2 }}" 
                                        placeholder="Enter description 2" 
                                        maxlength="20">
                                </td>
                                <td>
                                    <div class="d-flex flex-column align-items-center gap-2">
                                        <select class="form-select tendency-image" 
                                            name="g1[{{ $row }}][image_url]" 
                                            data-preview="g1-preview-{{ $row }}"
                                            data-group="g1"
                                            data-row="{{ $row }}">
                                            <option value="">Select Image</option>
                                            <option value="money.png" {{ (isset($gdata['g1'][$row]['image_url']) && $gdata['g1'][$row]['image_url'] == 'money.png') ? 'selected' : '' }}>Win</option>
                                            <option value="trash.png" {{ (isset($gdata['g1'][$row]['image_url']) && $gdata['g1'][$row]['image_url'] == 'trash.png') ? 'selected' : '' }}>Loss</option>
                                            <option value="push.png" {{ (isset($gdata['g1'][$row]['image_url']) && $gdata['g1'][$row]['image_url'] == 'push.png') ? 'selected' : '' }}>TIE</option>
                                            <option value="checkactive.png" {{ (isset($gdata['g1'][$row]['image_url']) && $gdata['g1'][$row]['image_url'] == 'checkactive.png') ? 'selected' : '' }}>Active Check</option>
                                            <option value="noimage.png" {{ (isset($gdata['g1'][$row]['image_url']) && $gdata['g1'][$row]['image_url'] == 'noimage.png') ? 'selected' : '' }}>Blank</option>
                                        </select>
                                        <img id="g1-preview-{{ $row }}" 
                                            src="{{ (isset($gdata['g1'][$row]['image_url']) && $gdata['g1'][$row]['image_url']) ? '/img/adds/' . $gdata['g1'][$row]['image_url'] : '' }}" 
                                            alt="Preview" 
                                            style="width: 40px; height: 40px; object-fit: contain; display: {{ (isset($gdata['g1'][$row]['image_url']) && $gdata['g1'][$row]['image_url']) ? 'block' : 'none' }}; border: 1px solid #ddd; border-radius: 5px; padding: 2px;">
                                    </div>
                                    <input type="hidden" name="g1[{{ $row }}][active]" value="{{ (isset($gdata['g1'][$row]['active']) && ($gdata['g1'][$row]['active'] == true || $gdata['g1'][$row]['active'] == '1' || $gdata['g1'][$row]['active'] === 'yes')) ? '1' : '0' }}">
                                    <input type="hidden" name="g1[{{ $row }}][description]" class="g1-description-{{ $row }}" value="{{ htmlspecialchars(html_entity_decode($gdata['g1'][$row]['description'] ?? '', ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8') }}">
                                    <input type="hidden" name="g1[{{ $row }}][sequence]" value="{{ $gdata['g1'][$row]['sequence'] ?? ($row === 0 ? '1st' : ($row === 1 ? '2nd' : ($row === 2 ? '3rd' : '4th'))) }}">
                                </td>
                                <td>
                                    <div class="d-flex flex-column align-items-center gap-2">
                                        <select class="form-select tendency-image" 
                                            name="g2[{{ $row }}][image_url]" 
                                            data-preview="g2-preview-{{ $row }}"
                                            data-group="g2"
                                            data-row="{{ $row }}">
                                            <option value="">Select Image</option>
                                            <option value="money.png" {{ (isset($gdata['g2'][$row]['image_url']) && $gdata['g2'][$row]['image_url'] == 'money.png') ? 'selected' : '' }}>Win</option>
                                            <option value="trash.png" {{ (isset($gdata['g2'][$row]['image_url']) && $gdata['g2'][$row]['image_url'] == 'trash.png') ? 'selected' : '' }}>Loss</option>
                                            <option value="push.png" {{ (isset($gdata['g2'][$row]['image_url']) && $gdata['g2'][$row]['image_url'] == 'push.png') ? 'selected' : '' }}>TIE</option>
                                            <option value="checkactive.png" {{ (isset($gdata['g2'][$row]['image_url']) && $gdata['g2'][$row]['image_url'] == 'checkactive.png') ? 'selected' : '' }}>Active Check</option>
                                            <option value="noimage.png" {{ (isset($gdata['g2'][$row]['image_url']) && $gdata['g2'][$row]['image_url'] == 'noimage.png') ? 'selected' : '' }}>Blank</option>
                                        </select>
                                        <img id="g2-preview-{{ $row }}" 
                                            src="{{ (isset($gdata['g2'][$row]['image_url']) && $gdata['g2'][$row]['image_url']) ? '/img/adds/' . $gdata['g2'][$row]['image_url'] : '' }}" 
                                            alt="Preview" 
                                            style="width: 40px; height: 40px; object-fit: contain; display: {{ (isset($gdata['g2'][$row]['image_url']) && $gdata['g2'][$row]['image_url']) ? 'block' : 'none' }}; border: 1px solid #ddd; border-radius: 5px; padding: 2px;">
                                    </div>
                                    <input type="hidden" name="g2[{{ $row }}][active]" value="{{ (isset($gdata['g2'][$row]['active']) && ($gdata['g2'][$row]['active'] == true || $gdata['g2'][$row]['active'] == '1' || $gdata['g2'][$row]['active'] === 'yes')) ? '1' : '0' }}">
                                    <input type="hidden" name="g2[{{ $row }}][description]" class="g2-description-{{ $row }}" value="{{ htmlspecialchars(html_entity_decode($gdata['g2'][$row]['description'] ?? '', ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8') }}">
                                    <input type="hidden" name="g2[{{ $row }}][sequence]" value="{{ $gdata['g2'][$row]['sequence'] ?? ($row === 0 ? '1st' : ($row === 1 ? '2nd' : ($row === 2 ? '3rd' : '4th'))) }}">
                                </td>
                                <td>
                                    <div class="d-flex flex-column align-items-center gap-2">
                                        <select class="form-select tendency-image" 
                                            name="g3[{{ $row }}][image_url]" 
                                            data-preview="g3-preview-{{ $row }}"
                                            data-group="g3"
                                            data-row="{{ $row }}">
                                            <option value="">Select Image</option>
                                            <option value="money.png" {{ (isset($gdata['g3'][$row]['image_url']) && $gdata['g3'][$row]['image_url'] == 'money.png') ? 'selected' : '' }}>Win</option>
                                            <option value="trash.png" {{ (isset($gdata['g3'][$row]['image_url']) && $gdata['g3'][$row]['image_url'] == 'trash.png') ? 'selected' : '' }}>Loss</option>
                                            <option value="push.png" {{ (isset($gdata['g3'][$row]['image_url']) && $gdata['g3'][$row]['image_url'] == 'push.png') ? 'selected' : '' }}>TIE</option>
                                            <option value="checkactive.png" {{ (isset($gdata['g3'][$row]['image_url']) && $gdata['g3'][$row]['image_url'] == 'checkactive.png') ? 'selected' : '' }}>Active Check</option>
                                            <option value="noimage.png" {{ (isset($gdata['g3'][$row]['image_url']) && $gdata['g3'][$row]['image_url'] == 'noimage.png') ? 'selected' : '' }}>Blank</option>
                                        </select>
                                        <img id="g3-preview-{{ $row }}" 
                                            src="{{ (isset($gdata['g3'][$row]['image_url']) && $gdata['g3'][$row]['image_url']) ? '/img/adds/' . $gdata['g3'][$row]['image_url'] : '' }}" 
                                            alt="Preview" 
                                            style="width: 40px; height: 40px; object-fit: contain; display: {{ (isset($gdata['g3'][$row]['image_url']) && $gdata['g3'][$row]['image_url']) ? 'block' : 'none' }}; border: 1px solid #ddd; border-radius: 5px; padding: 2px;">
                                    </div>
                                    <input type="hidden" name="g3[{{ $row }}][active]" value="{{ (isset($gdata['g3'][$row]['active']) && ($gdata['g3'][$row]['active'] == true || $gdata['g3'][$row]['active'] == '1' || $gdata['g3'][$row]['active'] === 'yes')) ? '1' : '0' }}">
                                    <input type="hidden" name="g3[{{ $row }}][description]" class="g3-description-{{ $row }}" value="{{ htmlspecialchars(html_entity_decode($gdata['g3'][$row]['description'] ?? '', ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8') }}">
                                    <input type="hidden" name="g3[{{ $row }}][sequence]" value="{{ $gdata['g3'][$row]['sequence'] ?? ($row === 0 ? '1st' : ($row === 1 ? '2nd' : ($row === 2 ? '3rd' : '4th'))) }}">
                                </td>
                            </tr>
                            @endfor
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="d-flex gap-3 mb-4">
            <button type="button" id="saveTendenciesBtn" class="btn-create">
                <i class="fas fa-save"></i>
                Save Changes
            </button>
            <a href="{{ route('nfl4') }}" class="btn-secondary-custom">
                <i class="fas fa-times"></i>
                Cancel
            </a>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src='https://cdn.jsdelivr.net/npm/jquery@3.7.0/dist/jquery.min.js'></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    // Initialize: Sync descriptions and active status on page load
    for (var row = 0; row < 4; row++) {
        // Get both description fields and combine with <br>
        var desc1 = $('input[name="row_' + row + '_description_1"]').val() || '';
        var desc2 = $('input[name="row_' + row + '_description_2"]').val() || '';
        
        // Combine descriptions with <br>
        var description = '';
        if (desc1 && desc2) {
            description = desc1 + '<br>' + desc2;
        } else if (desc1) {
            description = desc1;
        } else if (desc2) {
            description = desc2;
        }
        
        // Update hidden description fields for g1, g2, g3
        $('.g1-description-' + row).val(description);
        $('.g2-description-' + row).val(description);
        $('.g3-description-' + row).val(description);
    }
    
    // Initialize: Sync active checkboxes on page load
    $('.tendency-active-checkbox').each(function() {
        var row = $(this).closest('tr').find('.tendency-description-row').data('row');
        var isChecked = $(this).is(':checked');
        
        // Update hidden active fields for g1, g2, g3
        $('input[name="g1[' + row + '][active]"]').val(isChecked ? '1' : '0');
        $('input[name="g2[' + row + '][active]"]').val(isChecked ? '1' : '0');
        $('input[name="g3[' + row + '][active]"]').val(isChecked ? '1' : '0');
    });
    
    // Image preview handler
    $(document).on('change', '.tendency-image', function() {
        var selectedValue = $(this).val();
        var previewId = $(this).data('preview');
        var $previewImg = $('#' + previewId);
        
        if (selectedValue && selectedValue !== '') {
            $previewImg.attr('src', '/img/adds/' + selectedValue);
            $previewImg.show();
        } else {
            $previewImg.hide();
        }
    });
    
    // Sync description to all G columns when description field changes
    $(document).on('input', '.tendency-description-row', function() {
        var row = $(this).data('row');
        
        // Get both description fields and combine with <br>
        var desc1 = $('input[name="row_' + row + '_description_1"]').val() || '';
        var desc2 = $('input[name="row_' + row + '_description_2"]').val() || '';
        
        // Combine descriptions with <br>
        var description = '';
        if (desc1 && desc2) {
            description = desc1 + '<br>' + desc2;
        } else if (desc1) {
            description = desc1;
        } else if (desc2) {
            description = desc2;
        }
        
        // Update hidden description fields for g1, g2, g3
        $('.g1-description-' + row).val(description);
        $('.g2-description-' + row).val(description);
        $('.g3-description-' + row).val(description);
    });
    
    // Sync active checkbox to all G columns
    $(document).on('change', '.tendency-active-checkbox', function() {
        var row = $(this).closest('tr').find('.tendency-description-row').data('row');
        var isChecked = $(this).is(':checked');
        
        // Update hidden active fields for g1, g2, g3
        $('input[name="g1[' + row + '][active]"]').val(isChecked ? '1' : '0');
        $('input[name="g2[' + row + '][active]"]').val(isChecked ? '1' : '0');
        $('input[name="g3[' + row + '][active]"]').val(isChecked ? '1' : '0');
    });
    
    // Save Tendencies
    $('#saveTendenciesBtn').on('click', function() {
        var gtendy = $('#gtendy-select').val();
        
        // Collect data from table rows
        var g1Data = [];
        var g2Data = [];
        var g3Data = [];
        
        // Collect data for 4 rows
        for (var row = 0; row < 4; row++) {
            // Get both description fields and combine with <br>
            var desc1 = $('input[name="row_' + row + '_description_1"]').val() || '';
            var desc2 = $('input[name="row_' + row + '_description_2"]').val() || '';
            
            // Combine descriptions with <br>
            var description = '';
            if (desc1 && desc2) {
                description = desc1 + '<br>' + desc2;
            } else if (desc1) {
                description = desc1;
            } else if (desc2) {
                description = desc2;
            }
            
            // Get active status from checkbox
            var active = $('input[name="row_' + row + '_active"]').is(':checked');
            
            // Get G1 data
            var g1ImageUrl = $('select[name="g1[' + row + '][image_url]"]').val() || '';
            if (!g1ImageUrl || g1ImageUrl === '') {
                g1ImageUrl = 'noimage.png';
            }
            var g1Sequence = $('input[name="g1[' + row + '][sequence]"]').val() || (row === 0 ? '1st' : (row === 1 ? '2nd' : (row === 2 ? '3rd' : '4th')));
            
            // Get G2 data
            var g2ImageUrl = $('select[name="g2[' + row + '][image_url]"]').val() || '';
            if (!g2ImageUrl || g2ImageUrl === '') {
                g2ImageUrl = 'noimage.png';
            }
            var g2Sequence = $('input[name="g2[' + row + '][sequence]"]').val() || (row === 0 ? '1st' : (row === 1 ? '2nd' : (row === 2 ? '3rd' : '4th')));
            
            // Get G3 data
            var g3ImageUrl = $('select[name="g3[' + row + '][image_url]"]').val() || '';
            if (!g3ImageUrl || g3ImageUrl === '') {
                g3ImageUrl = 'noimage.png';
            }
            var g3Sequence = $('input[name="g3[' + row + '][sequence]"]').val() || (row === 0 ? '1st' : (row === 1 ? '2nd' : (row === 2 ? '3rd' : '4th')));
            
            // Push data to arrays
            g1Data.push({
                sequence: g1Sequence,
                description: description,
                image_url: g1ImageUrl,
                active: active
            });
            
            g2Data.push({
                sequence: g2Sequence,
                description: description,
                image_url: g2ImageUrl,
                active: active
            });
            
            g3Data.push({
                sequence: g3Sequence,
                description: description,
                image_url: g3ImageUrl,
                active: active
            });
        }
        
        // Prepare data for AJAX - format for Laravel nested array parsing
        var formData = new FormData();
        formData.append('gtendy', gtendy);
        formData.append('_token', '{{ csrf_token() }}');
        
        // Add g1 data
        g1Data.forEach(function(item, index) {
            formData.append('g1[' + index + '][sequence]', item.sequence);
            formData.append('g1[' + index + '][description]', item.description);
            formData.append('g1[' + index + '][image_url]', item.image_url);
            formData.append('g1[' + index + '][active]', item.active ? '1' : '0');
        });
        
        // Add g2 data
        g2Data.forEach(function(item, index) {
            formData.append('g2[' + index + '][sequence]', item.sequence);
            formData.append('g2[' + index + '][description]', item.description);
            formData.append('g2[' + index + '][image_url]', item.image_url);
            formData.append('g2[' + index + '][active]', item.active ? '1' : '0');
        });
        
        // Add g3 data
        g3Data.forEach(function(item, index) {
            formData.append('g3[' + index + '][sequence]', item.sequence);
            formData.append('g3[' + index + '][description]', item.description);
            formData.append('g3[' + index + '][image_url]', item.image_url);
            formData.append('g3[' + index + '][active]', item.active ? '1' : '0');
        });
        
        console.log('Sending data:', {
            g1: g1Data,
            g2: g2Data,
            g3: g3Data,
            gtendy: gtendy
        }); // Debug log
        
        // Disable button during save
        var $btn = $(this);
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');
        
        // Send AJAX request
        $.ajax({
            url: '{{ route("nfl4.saveTendencies", $team->nfl4s_id) }}',
            method: 'POST',
            processData: false,
            contentType: false,
            data: formData,
            success: function(response) {
                console.log('Response:', response); // Debug log
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message || 'Tendencies saved successfully',
                        timer: 2000,
                        showConfirmButton: false
                    });
                    $btn.prop('disabled', false).html('<i class="fas fa-save"></i> Save Changes');
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: response.message || 'Failed to save tendencies'
                    });
                    $btn.prop('disabled', false).html('<i class="fas fa-save"></i> Save Changes');
                }
            },
            error: function(xhr) {
                console.error('Error response:', xhr); // Debug log
                var errorMsg = 'Failed to save tendencies';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: errorMsg
                });
                $btn.prop('disabled', false).html('<i class="fas fa-save"></i> Save Changes');
            }
        });
    });
});
</script>
@endsection

