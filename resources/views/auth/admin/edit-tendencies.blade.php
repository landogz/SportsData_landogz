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
</style>

<div class="container-fluid">
    <!-- Professional Header -->
    <div class="page-header">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('cfb4') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('cfb4') }}">CFB4</a></li>
                    <li class="breadcrumb-item active">Edit Tendencies - {{ $team->team_name }}</li>
                </ol>
            </nav>
            <h1>Edit Tendencies - {{ $team->team_name }}</h1>
            <p class="mb-0 mt-2" style="opacity:0.9;font-size:0.95rem;">
                Live CFB4 board store only. Playoffs public cards read
                <a href="{{ route('cfbTendencies') }}" style="color:#fff;text-decoration:underline;">CFB Tendencies &amp; Results</a>.
            </p>
        </div>
    </div>

    <div class="container">
        <a href="{{ route('cfb4') }}" class="back-btn">
            <i class="bi bi-arrow-left me-2"></i>
            Back to CFB4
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
                <!-- Tabs -->
                <ul class="nav nav-tabs" id="tendenciesTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ ($team->Gtendy ?? 'G1') == 'G1' ? 'active' : '' }}" id="g1-tab" data-bs-toggle="tab" data-bs-target="#g1" type="button" role="tab">
                            G1
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ ($team->Gtendy ?? 'G1') == 'G2' ? 'active' : '' }}" id="g2-tab" data-bs-toggle="tab" data-bs-target="#g2" type="button" role="tab">
                            G2
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ ($team->Gtendy ?? 'G1') == 'G3' ? 'active' : '' }}" id="g3-tab" data-bs-toggle="tab" data-bs-target="#g3" type="button" role="tab">
                            G3
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="tendenciesTabContent">
                    <!-- G1 Tab -->
                    <div class="tab-pane fade {{ ($team->Gtendy ?? 'G1') == 'G1' ? 'show active' : '' }}" id="g1" role="tabpanel">
                        <div class="tendency-content mt-3" id="tendencies-g1-content">
                            @foreach($gdata['g1'] as $index => $item)
                            <div class="tendency-item" data-index="{{ $index }}">
                                <div class="row">
                                    <div class="col-md-12 mb-2">
                                        <label class="tendency-active-label">
                                            <input type="checkbox" class="tendency-active-checkbox" name="g1[{{ $index }}][active]" {{ (isset($item['active']) && ($item['active'] == true || $item['active'] == '1' || $item['active'] === 'yes')) ? 'checked' : '' }}>
                                            Active
                                        </label>
                                    </div>
                                    <div class="col-md-9">
                                        <label class="form-label">Description</label>
                                        <input type="text" class="form-control tendency-description" name="g1[{{ $index }}][description]" value="{{ htmlspecialchars(html_entity_decode($item['description'] ?? '', ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8') }}" placeholder="Enter description" maxlength="25">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Result</label>
                                        <div class="d-flex align-items-end gap-2">
                                            <select class="form-select tendency-image" name="g1[{{ $index }}][image_url]" data-preview="g1-preview-{{ $index }}">
                                                <option value="">Select Image</option>
                                                <option value="money.png" {{ ($item['image_url'] ?? '') == 'money.png' ? 'selected' : '' }}>Win</option>
                                                <option value="trash.png" {{ ($item['image_url'] ?? '') == 'trash.png' ? 'selected' : '' }}>Loss</option>
                                                <option value="push.png" {{ ($item['image_url'] ?? '') == 'push.png' ? 'selected' : '' }}>TIE</option>
                                                <option value="checkactive.png" {{ ($item['image_url'] ?? '') == 'checkactive.png' ? 'selected' : '' }}>Active Check</option>
                                                <option value="noimage.png" {{ ($item['image_url'] ?? '') == 'noimage.png' ? 'selected' : '' }}>Blank</option>
                                            </select>
                                            <img id="g1-preview-{{ $index }}" src="{{ ($item['image_url'] ?? '') ? '/img/adds/' . $item['image_url'] : '' }}" alt="Preview" style="width: 40px; height: 40px; object-fit: contain; display: {{ ($item['image_url'] ?? '') ? 'block' : 'none' }}; border: 1px solid #ddd; border-radius: 5px; padding: 2px;">
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" class="tendency-sequence" name="g1[{{ $index }}][sequence]" value="{{ $item['sequence'] ?? '' }}">
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- G2 Tab -->
                    <div class="tab-pane fade {{ ($team->Gtendy ?? 'G1') == 'G2' ? 'show active' : '' }}" id="g2" role="tabpanel">
                        <div class="tendency-content mt-3" id="tendencies-g2-content">
                            @foreach($gdata['g2'] as $index => $item)
                            <div class="tendency-item" data-index="{{ $index }}">
                                <div class="row">
                                    <div class="col-md-12 mb-2">
                                        <label class="tendency-active-label">
                                            <input type="checkbox" class="tendency-active-checkbox" name="g2[{{ $index }}][active]" {{ (isset($item['active']) && ($item['active'] == true || $item['active'] == '1' || $item['active'] === 'yes')) ? 'checked' : '' }}>
                                            Active
                                        </label>
                                    </div>
                                    <div class="col-md-9">
                                        <label class="form-label">Description</label>
                                        <input type="text" class="form-control tendency-description" name="g2[{{ $index }}][description]" value="{{ htmlspecialchars(html_entity_decode($item['description'] ?? '', ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8') }}" placeholder="Enter description" maxlength="25">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Result</label>
                                        <div class="d-flex align-items-end gap-2">
                                            <select class="form-select tendency-image" name="g2[{{ $index }}][image_url]" data-preview="g2-preview-{{ $index }}">
                                                <option value="">Select Image</option>
                                                <option value="money.png" {{ ($item['image_url'] ?? '') == 'money.png' ? 'selected' : '' }}>Win</option>
                                                <option value="trash.png" {{ ($item['image_url'] ?? '') == 'trash.png' ? 'selected' : '' }}>Loss</option>
                                                <option value="push.png" {{ ($item['image_url'] ?? '') == 'push.png' ? 'selected' : '' }}>TIE</option>
                                                <option value="checkactive.png" {{ ($item['image_url'] ?? '') == 'checkactive.png' ? 'selected' : '' }}>Active Check</option>
                                                <option value="noimage.png" {{ ($item['image_url'] ?? '') == 'noimage.png' ? 'selected' : '' }}>Blank</option>
                                            </select>
                                            <img id="g2-preview-{{ $index }}" src="{{ ($item['image_url'] ?? '') ? '/img/adds/' . $item['image_url'] : '' }}" alt="Preview" style="width: 40px; height: 40px; object-fit: contain; display: {{ ($item['image_url'] ?? '') ? 'block' : 'none' }}; border: 1px solid #ddd; border-radius: 5px; padding: 2px;">
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" class="tendency-sequence" name="g2[{{ $index }}][sequence]" value="{{ $item['sequence'] ?? '' }}">
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- G3 Tab -->
                    <div class="tab-pane fade {{ ($team->Gtendy ?? 'G1') == 'G3' ? 'show active' : '' }}" id="g3" role="tabpanel">
                        <div class="tendency-content mt-3" id="tendencies-g3-content">
                            @foreach($gdata['g3'] as $index => $item)
                            <div class="tendency-item" data-index="{{ $index }}">
                                <div class="row">
                                    <div class="col-md-12 mb-2">
                                        <label class="tendency-active-label">
                                            <input type="checkbox" class="tendency-active-checkbox" name="g3[{{ $index }}][active]" {{ (isset($item['active']) && ($item['active'] == true || $item['active'] == '1' || $item['active'] === 'yes')) ? 'checked' : '' }}>
                                            Active
                                        </label>
                                    </div>
                                    <div class="col-md-9">
                                        <label class="form-label">Description</label>
                                        <input type="text" class="form-control tendency-description" name="g3[{{ $index }}][description]" value="{{ htmlspecialchars(html_entity_decode($item['description'] ?? '', ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8') }}" placeholder="Enter description" maxlength="25">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Result</label>
                                        <div class="d-flex align-items-end gap-2">
                                            <select class="form-select tendency-image" name="g3[{{ $index }}][image_url]" data-preview="g3-preview-{{ $index }}">
                                                <option value="">Select Image</option>
                                                <option value="money.png" {{ ($item['image_url'] ?? '') == 'money.png' ? 'selected' : '' }}>Win</option>
                                                <option value="trash.png" {{ ($item['image_url'] ?? '') == 'trash.png' ? 'selected' : '' }}>Loss</option>
                                                <option value="push.png" {{ ($item['image_url'] ?? '') == 'push.png' ? 'selected' : '' }}>TIE</option>
                                                <option value="checkactive.png" {{ ($item['image_url'] ?? '') == 'checkactive.png' ? 'selected' : '' }}>Active Check</option>
                                                <option value="noimage.png" {{ ($item['image_url'] ?? '') == 'noimage.png' ? 'selected' : '' }}>Blank</option>
                                            </select>
                                            <img id="g3-preview-{{ $index }}" src="{{ ($item['image_url'] ?? '') ? '/img/adds/' . $item['image_url'] : '' }}" alt="Preview" style="width: 40px; height: 40px; object-fit: contain; display: {{ ($item['image_url'] ?? '') ? 'block' : 'none' }}; border: 1px solid #ddd; border-radius: 5px; padding: 2px;">
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" class="tendency-sequence" name="g3[{{ $index }}][sequence]" value="{{ $item['sequence'] ?? '' }}">
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="d-flex gap-3 mb-4">
            <button type="button" id="saveTendenciesBtn" class="btn-create">
                <i class="fas fa-save"></i>
                Save Changes
            </button>
            <a href="{{ route('cfb4') }}" class="btn-secondary-custom">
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
    
    // Save Tendencies
    $('#saveTendenciesBtn').on('click', function() {
        var gtendy = $('#gtendy-select').val();
        
        // Collect data from all tabs
        var g1Data = [];
        var g2Data = [];
        var g3Data = [];
        
        // Collect G1 data
        $('#tendencies-g1-content .tendency-item').each(function(index) {
            var description = $(this).find('.tendency-description').val() || '';
            var imageUrl = $(this).find('.tendency-image').val() || '';
            var active = $(this).find('.tendency-active-checkbox').is(':checked') ? true : false;
            // Default to noimage.png if no image selected
            if (!imageUrl || imageUrl === '') {
                imageUrl = 'noimage.png';
            }
            // Auto-set sequence: 1st, 2nd, 3rd
            var sequence = index === 0 ? '1st' : (index === 1 ? '2nd' : '3rd');
            
            g1Data.push({
                sequence: sequence,
                description: description,
                image_url: imageUrl,
                active: active
            });
        });
        
        // Collect G2 data
        $('#tendencies-g2-content .tendency-item').each(function(index) {
            var description = $(this).find('.tendency-description').val() || '';
            var imageUrl = $(this).find('.tendency-image').val() || '';
            var active = $(this).find('.tendency-active-checkbox').is(':checked') ? true : false;
            // Default to noimage.png if no image selected
            if (!imageUrl || imageUrl === '') {
                imageUrl = 'noimage.png';
            }
            // Auto-set sequence: 1st, 2nd, 3rd
            var sequence = index === 0 ? '1st' : (index === 1 ? '2nd' : '3rd');
            
            g2Data.push({
                sequence: sequence,
                description: description,
                image_url: imageUrl,
                active: active
            });
        });
        
        // Collect G3 data
        $('#tendencies-g3-content .tendency-item').each(function(index) {
            var description = $(this).find('.tendency-description').val() || '';
            var imageUrl = $(this).find('.tendency-image').val() || '';
            var active = $(this).find('.tendency-active-checkbox').is(':checked') ? true : false;
            // Default to noimage.png if no image selected
            if (!imageUrl || imageUrl === '') {
                imageUrl = 'noimage.png';
            }
            // Auto-set sequence: 1st, 2nd, 3rd
            var sequence = index === 0 ? '1st' : (index === 1 ? '2nd' : '3rd');
            
            g3Data.push({
                sequence: sequence,
                description: description,
                image_url: imageUrl,
                active: active
            });
        });
        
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
            url: '{{ route("cfb4.saveTendencies", $team->cfb4s_id) }}',
            method: 'POST',
            processData: false,
            contentType: false,
            data: formData,
            success: function(response) {
                console.log('Response:', response); // Debug log
                if (response.success) {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: response.message || 'Tendencies saved successfully',
                        timer: 2000,
                        showConfirmButton: false
                    });
                    $btn.prop('disabled', false).html('<i class="fas fa-save"></i> Save Changes');
                } else {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'error',
                        title: response.message || 'Failed to save tendencies',
                        timer: 3000,
                        showConfirmButton: false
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
                    toast: true,
                    position: 'top-end',
                    icon: 'error',
                    title: errorMsg,
                    timer: 3000,
                    showConfirmButton: false
                });
                $btn.prop('disabled', false).html('<i class="fas fa-save"></i> Save Changes');
            }
        });
    });
});
</script>
@endsection
