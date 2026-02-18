@extends('auth.layouts')

@section('content')
<style>
    .page-header {
        background: linear-gradient(135deg, #6b8e4e 0%, #4a6b32 50%, #3d5a2a 100%);
        color: #fff;
        padding: 1.75rem 0;
        margin-bottom: 2rem;
        border-radius: 0 0 24px 24px;
        box-shadow: 0 8px 32px rgba(74, 107, 50, 0.25);
        position: relative;
        overflow: hidden;
    }
    .page-header::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        opacity: 0.6;
        pointer-events: none;
    }
    .page-header .page-header-inner { position: relative; z-index: 1; }
    .page-header .breadcrumb {
        background: transparent;
        padding: 0;
        margin: 0 0 0.75rem 0;
        font-size: 0.875rem;
    }
    .page-header .breadcrumb-item { color: rgba(255,255,255,0.85); }
    .page-header .breadcrumb-item a {
        color: rgba(255,255,255,0.9);
        text-decoration: none;
        transition: color 0.2s;
    }
    .page-header .breadcrumb-item a:hover { color: #fff; }
    .page-header .breadcrumb-item + .breadcrumb-item::before {
        content: '›';
        color: rgba(255,255,255,0.6);
        padding: 0 0.35rem;
    }
    .page-header .breadcrumb-item.active { color: #fff; font-weight: 500; }
    .page-header .page-title {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin: 0;
        font-weight: 700;
        font-size: 1.75rem;
        letter-spacing: -0.02em;
    }
    .page-header .page-title-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: rgba(255,255,255,0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }
    .form-card { background: #fff; border-radius: 12px; box-shadow: 0 4px 24px rgba(0,0,0,0.08); border: 1px solid #e9ecef; }
    .form-card .card-head { background: #f8f9fa; border-bottom: 2px solid #dee2e6; padding: 1rem 1.5rem; font-weight: 600; color: #2c3e50; }
    .form-card .card-body { padding: 1.5rem; }
    .required-asterisk { color: #dc3545; }
    .char-count { font-size: 0.875rem; color: #6c757d; }
    .char-count.at-limit { color: #fd7e14; font-weight: 500; }
    .char-count.over-limit { color: #dc3545; font-weight: 600; }
</style>
<div class="page-header">
    <div class="container-fluid page-header-inner px-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('mailbox.index') }}">Mailbox</a></li>
                <li class="breadcrumb-item active">New Message</li>
            </ol>
        </nav>
        <h1 class="page-title">
            <span class="page-title-icon"><i class="bi bi-envelope-plus"></i></span>
            New Message
        </h1>
    </div>
</div>

<section class="section">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="form-card">
                <div class="card-head"><i class="bi bi-pencil-square me-2"></i>Compose</div>
                <div class="card-body">
                    <form action="{{ route('mailbox.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="recipients" class="form-label"><span class="required-asterisk">*</span> To</label>
                            <select class="form-select @error('recipients') is-invalid @enderror" id="recipients" name="recipients[]" multiple>
                                @foreach($inmateAccounts as $account)
                                    <option value="{{ $account->id }}" {{ is_array(old('recipients')) && in_array($account->id, old('recipients')) ? 'selected' : '' }}>{{ $account->name }}@if($account->inmate_id) ({{ $account->inmate_id }})@endif</option>
                                @endforeach
                            </select>
                            @error('recipients')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label"><span class="required-asterisk">*</span> Subject</label>
                            <input type="text" class="form-control @error('subject') is-invalid @enderror" id="subject" name="subject" value="{{ old('subject') }}" placeholder="Subject">
                            @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-4">
                            <label for="body" class="form-label"><span class="required-asterisk">*</span> Message</label>
                            <textarea class="form-control @error('body') is-invalid @enderror" id="body" name="body" rows="8" placeholder="Message" maxlength="1600">{{ old('body') }}</textarea>
                            <div id="body-char-count" class="char-count mt-1" aria-live="polite">0 / 1600 characters (Twilio SMS limit)</div>
                            @error('body')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" name="send" value="1" class="btn btn-success"><i class="bi bi-send me-1"></i> Send</button>
                            <button type="submit" name="save_draft" value="1" class="btn btn-outline-secondary">Save as draft</button>
                            <a href="{{ route('mailbox.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
$(function() {
    var TWILIO_SMS_LIMIT = 1600;
    var $body = $('#body');
    var $count = $('#body-char-count');

    function updateCharCount() {
        var len = $body.val().length;
        $count.text(len + ' / ' + TWILIO_SMS_LIMIT + ' characters (Twilio SMS limit)');
        $count.removeClass('at-limit over-limit');
        if (len > TWILIO_SMS_LIMIT) {
            $count.addClass('over-limit');
        } else if (len >= TWILIO_SMS_LIMIT - 100) {
            $count.addClass('at-limit');
        }
    }

    $body.on('input keyup', updateCharCount);
    updateCharCount();

    $('#recipients').select2({ theme: 'bootstrap-5', placeholder: 'Select at least one recipient...', allowClear: true, width: '100%' });
});
</script>
@endpush
