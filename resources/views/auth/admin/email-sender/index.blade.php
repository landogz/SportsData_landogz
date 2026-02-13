@extends('auth.layouts')

@section('content')
<style>
    .page-header {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        color: white;
        padding: 2rem 0;
        margin-bottom: 2rem;
        border-radius: 0 0 20px 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    .page-header h1 { font-weight: 700; font-size: 2.2rem; margin: 0; text-shadow: 0 2px 4px rgba(0,0,0,0.3); }
    .page-header .breadcrumb { background: transparent; padding: 0; margin: 0; font-size: 0.9rem; opacity: 0.9; }
    .page-header .breadcrumb-item + .breadcrumb-item::before { content: ">"; color: rgba(255,255,255,0.7); }
    .page-header .breadcrumb-item a { color: rgba(255,255,255,0.9); text-decoration: none; }
    .page-header .breadcrumb-item a:hover { color: white; text-decoration: underline; }
    .page-header .breadcrumb-item.active { color: white; }

    .email-sender-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 24px rgba(0,0,0,0.08);
        border: 1px solid #e9ecef;
        overflow: hidden;
    }
    .email-sender-card .card-body { padding: 1.5rem; }
    .field-label {
        font-weight: 600;
        color: #212529;
        margin-bottom: 0.35rem;
        font-size: 0.95rem;
    }
    .field-subtitle {
        font-size: 0.85rem;
        color: #6c757d;
        margin-bottom: 0.75rem;
    }
    .form-control, .form-select {
        border-radius: 8px;
        border: 1px solid #ced4da;
        padding: 0.55rem 0.85rem;
        font-size: 0.95rem;
    }
    .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.15);
    }

    /* Right column: To list */
    .to-search-wrap { margin-bottom: 0.6rem; }
    .to-search-wrap .form-control { padding: 0.5rem 0.75rem; }
    .to-list-box {
        border: 1px solid #dee2e6;
        border-radius: 8px;
        max-height: 260px;
        overflow-y: auto;
        background: #fafafa;
    }
    .select-all-row {
        padding: 0.6rem 1rem;
        background: #e9ecef;
        border-bottom: 1px solid #dee2e6;
        font-weight: 600;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .to-list-item {
        padding: 0.6rem 1rem;
        border-bottom: 1px solid #eee;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    .to-list-item:last-child { border-bottom: none; }
    .to-list-item:hover { background: #f0f4f8; }
    .to-list-item input[type="checkbox"] { width: 1.1rem; height: 1.1rem; cursor: pointer; flex-shrink: 0; }
    .contact-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #007bff;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.9rem;
        flex-shrink: 0;
    }
    .contact-info { min-width: 0; }
    .contact-info .contact-email { font-weight: 500; color: #212529; font-size: 0.9rem; }
    .contact-info .contact-name { font-size: 0.8rem; color: #6c757d; margin-top: 0.1rem; }

    /* CC section */
    .cc-input-wrap { margin-bottom: 0.5rem; }
    .help-text { font-size: 0.8rem; color: #6c757d; margin-top: 0.35rem; }

    /* Left column: Subject, Body, Attachments */
    .sender-left .mb-4 { margin-bottom: 1.5rem !important; }
    #body { min-height: 280px; }
    .cke_notifications_area { display: none !important; }

    /* Dropzone */
    .upload-dropzone {
        border: 2px dashed #ced4da;
        border-radius: 8px;
        padding: 2rem;
        text-align: center;
        background: #f8f9fa;
        cursor: pointer;
        transition: border-color 0.2s, background 0.2s;
    }
    .upload-dropzone:hover, .upload-dropzone.dragover {
        border-color: #007bff;
        background: rgba(0, 123, 255, 0.04);
    }
    .upload-dropzone .upload-icon {
        font-size: 2.5rem;
        color: #6c757d;
        margin-bottom: 0.5rem;
    }
    .upload-dropzone:hover .upload-icon { color: #007bff; }
    .upload-dropzone .upload-text { font-size: 0.95rem; color: #495057; margin-bottom: 0.25rem; }
    .upload-dropzone .upload-hint { font-size: 0.8rem; color: #6c757d; }
    #attachments { position: absolute; opacity: 0; width: 0.1px; height: 0.1px; pointer-events: none; }
    .upload-files-list { margin-top: 0.75rem; font-size: 0.85rem; color: #495057; }

    /* Buttons */
    .btn-send {
        background: #007bff;
        border: none;
        border-radius: 8px;
        padding: 0.6rem 1.5rem;
        font-weight: 600;
        color: #fff;
    }
    .btn-send:hover { background: #0056b3; color: #fff; }
    .btn-cancel { border-radius: 8px; padding: 0.6rem 1.5rem; }
</style>
<div class="page-header">
    <div class="p-2">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('email-list.index') }}">Email List</a></li>
                <li class="breadcrumb-item active">Email Sender</li>
            </ol>
        </nav>
        <h1>Email Sender</h1>
    </div>
</div>

<section class="section">
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('email-sender.send') }}" method="POST" enctype="multipart/form-data" id="emailSenderForm">
        @csrf

        <div class="email-sender-card">
            <div class="card-body">
                <div class="row g-4">
                    {{-- Left column: Subject, Body, Attachments --}}
                    <div class="col-lg-8 sender-left">
                        <div class="mb-4">
                            <label for="subject" class="field-label">Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('subject') is-invalid @enderror" id="subject" name="subject" value="{{ old('subject') }}" placeholder="Enter email subject" required>
                            @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-4" id="descriptionWrap">
                            <label for="body" class="field-label">Description <span class="text-danger" id="bodyRequiredStar">*</span></label>
                            <textarea name="body" id="body" class="form-control @error('body') is-invalid @enderror" rows="12" placeholder="Compose your message...">{{ old('body') }}</textarea>
                            <p class="field-subtitle mt-1 d-none" id="customTemplateHint">Not used for Custom email template; the template content is sent as-is.</p>
                            @error('body')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-4" id="attachmentsWrap">
                            <label class="field-label">Attachments</label>
                            <p class="field-subtitle mt-1 d-none" id="customTemplateAttachmentsHint">Attachments are allowed for the Custom email template.</p>
                            <div class="upload-dropzone" id="dropzone" tabindex="0">
                                <input type="file" id="attachments" name="attachments[]" multiple accept="*">
                                <label for="attachments" style="display:block; cursor:pointer; margin:0;">
                                    <div class="upload-icon"><i class="bi bi-cloud-arrow-up"></i></div>
                                    <div class="upload-text">Click to upload or drag and drop</div>
                                    <div class="upload-hint">PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, JPG, PNG, GIF (Max: 10MB per file)</div>
                                </label>
                                <div class="upload-files-list" id="uploadFilesList"></div>
                            </div>
                        </div>
                    </div>

                    {{-- Right column: Template, To, CC, Buttons --}}
                    <div class="col-lg-4">
                        <div class="mb-4">
                            <label class="field-label">Template</label>
                            <p class="field-subtitle">Choose how the email layout will look.</p>
                            @php
                                $selectedTemplate = old('template', 'dark');
                            @endphp
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="template" id="template_dark" value="dark" {{ $selectedTemplate === 'dark' ? 'checked' : '' }}>
                                <label class="form-check-label" for="template_dark">
                                    Dark template (SportsData ODDS header & footer)
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="template" id="template_blank" value="blank" {{ $selectedTemplate === 'blank' ? 'checked' : '' }}>
                                <label class="form-check-label" for="template_blank">
                                    Blank template (just your content)
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="template" id="template_blackbook" value="blackbook" {{ $selectedTemplate === 'blackbook' ? 'checked' : '' }}>
                                <label class="form-check-label" for="template_blackbook">
                                    Custom email template
                                </label>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="field-label">Allowed Users <span class="text-danger">*</span></label>
                            <p class="field-subtitle">Select recipients from your email list.</p>
                            <div class="to-search-wrap">
                                <input type="text" id="toSearch" class="form-control" placeholder="Search contacts..." autocomplete="off">
                            </div>
                            <div class="to-list-box">
                                <div class="select-all-row">
                                    <input type="checkbox" id="selectAllTo" class="form-check-input">
                                    <label for="selectAllTo" class="form-check-label mb-0">Select All</label>
                                </div>
                                @forelse($contacts as $contact)
                                    @php
                                        $initial = $contact->name ? strtoupper(mb_substr($contact->name, 0, 1)) : strtoupper(mb_substr($contact->email, 0, 1));
                                    @endphp
                                    <div class="to-list-item" data-email="{{ strtolower($contact->email) }}" data-name="{{ strtolower($contact->name ?? '') }}">
                                        <input type="checkbox" name="to_ids[]" value="{{ $contact->id }}" id="to_{{ $contact->id }}" class="form-check-input to-checkbox">
                                        <div class="contact-avatar">{{ $initial }}</div>
                                        <div class="contact-info flex-grow-1">
                                            <div class="contact-email">{{ $contact->email }}</div>
                                            @if($contact->name)
                                                <div class="contact-name">{{ $contact->name }}</div>
                                            @endif
                                        </div>
                                    </div>
                                @empty
                                    <div class="p-4 text-center text-muted small">
                                        No contacts in the email list. <a href="{{ route('email-list.create') }}">Add contacts</a> first.
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="cc" class="field-label">CC Emails</label>
                            <p class="field-subtitle">Add other email addresses that should receive a copy.</p>
                            <div class="cc-input-wrap">
                                <input type="text" class="form-control" id="cc" name="cc" value="{{ old('cc') }}" placeholder="email1@example.com, email2@example.com">
                            </div>
                            <p class="help-text">Separate multiple addresses with a comma.</p>
                            @error('cc')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                        <div class="d-flex gap-2 flex-wrap align-items-center">
                            <button type="submit" class="btn btn-send" id="btnSend">
                                <i class="bi bi-send me-1"></i> <span class="btn-text">Send Email</span>
                            </button>
                            <span class="sender-status text-muted small ms-2" id="senderStatus"></span>
                            <a href="{{ route('email-sender.index') }}" class="btn btn-outline-primary btn-cancel">Cancel</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</section>

<script src="https://cdn.ckeditor.com/4.19.1/standard/ckeditor.js"></script>
@push('scripts')
<script>
$(function() {
    CKEDITOR.replace('body');

    // Toggle Description and Attachments hint when Custom email template is selected
    function setDescriptionForTemplate() {
        var isCustom = ($('input[name="template"]:checked').val() === 'blackbook');
        var $wrap = $('#descriptionWrap');
        var $star = $('#bodyRequiredStar');
        var $hint = $('#customTemplateHint');
        var $attachmentsHint = $('#customTemplateAttachmentsHint');
        if (isCustom) {
            $wrap.addClass('opacity-75');
            $('#body').prop('required', false);
            $star.addClass('d-none');
            $hint.removeClass('d-none');
            $attachmentsHint.removeClass('d-none');
            if (CKEDITOR.instances.body) {
                CKEDITOR.instances.body.setReadOnly(true);
            }
        } else {
            $wrap.removeClass('opacity-75');
            $('#body').prop('required', true);
            $star.removeClass('d-none');
            $hint.addClass('d-none');
            $attachmentsHint.addClass('d-none');
            if (CKEDITOR.instances.body) {
                CKEDITOR.instances.body.setReadOnly(false);
            }
        }
    }
    $('input[name="template"]').on('change', setDescriptionForTemplate);
    setDescriptionForTemplate();

    // Search To list
    $('#toSearch').on('input', function() {
        var q = $(this).val().toLowerCase();
        $('.to-list-item').each(function() {
            var email = $(this).data('email') || '';
            var name = $(this).data('name') || '';
            var show = !q || email.indexOf(q) >= 0 || name.indexOf(q) >= 0;
            $(this).toggle(show);
        });
    });

    // Select all To
    $('#selectAllTo').on('change', function() {
        $('.to-list-item .to-checkbox').prop('checked', this.checked);
    });
    $(document).on('change', '.to-checkbox', function() {
        var total = $('.to-list-item .to-checkbox:visible').length;
        var checked = $('.to-list-item .to-checkbox:visible:checked').length;
        $('#selectAllTo').prop('checked', total > 0 && total === checked);
    });

    // Dropzone: click and drag
    var dropzone = document.getElementById('dropzone');
    var fileInput = document.getElementById('attachments');
    var filesList = document.getElementById('uploadFilesList');
    if (dropzone && fileInput) {
        dropzone.addEventListener('click', function() { fileInput.click(); });
        dropzone.addEventListener('dragover', function(e) { e.preventDefault(); dropzone.classList.add('dragover'); });
        dropzone.addEventListener('dragleave', function() { dropzone.classList.remove('dragover'); });
        dropzone.addEventListener('drop', function(e) {
            e.preventDefault();
            dropzone.classList.remove('dragover');
            if (e.dataTransfer.files.length) {
                fileInput.files = e.dataTransfer.files;
                updateFilesList();
            }
        });
        fileInput.addEventListener('change', updateFilesList);
    }
    function updateFilesList() {
        var names = [];
        for (var i = 0; i < fileInput.files.length; i++) names.push(fileInput.files[i].name);
        filesList.textContent = names.length ? names.join(', ') : '';
    }

    // Submit via AJAX with "Sending..." state
    $('#emailSenderForm').on('submit', function(e) {
        e.preventDefault();
        var form = this;

        // Check at least one recipient is selected
        var checkedCount = $('.to-list-item .to-checkbox:checked').length;
        if (checkedCount === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'No recipient selected',
                text: 'Please select at least one recipient from the list before sending.'
            });
            return;
        }

        var $btn = $('#btnSend');
        var $btnText = $btn.find('.btn-text');
        var originalText = $btnText.text();

        if (CKEDITOR.instances.body) {
            CKEDITOR.instances.body.updateElement();
        }

        var formData = new FormData(form);
        // For Custom email template, send empty body so server uses template-only content
        if ($('input[name="template"]:checked').val() === 'blackbook') {
            formData.set('body', '');
        }
        $btn.prop('disabled', true);
        $btnText.text('Sending...');
        $('#senderStatus').text('').removeClass('text-success text-danger');

        $.ajax({
            url: $(form).attr('action'),
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            success: function(res) {
                $btnText.text(originalText);
                $btn.prop('disabled', false);
                Swal.fire({
                    icon: 'success',
                    title: 'Sent',
                    text: res.message || 'Email sent successfully.'
                }).then(function() {
                    window.location.href = '{{ route("email-sender.index") }}';
                });
            },
            error: function(xhr) {
                $btnText.text(originalText);
                $btn.prop('disabled', false);
                var msg = 'Something went wrong. Please try again.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                    var errs = xhr.responseJSON.errors;
                    msg = Object.values(errs).flat().join(' ');
                } else if (xhr.status === 422) {
                    msg = 'Validation failed. Check your inputs.';
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: msg
                });
            }
        });
    });
});
</script>
@endpush
@endsection
