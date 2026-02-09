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
    .form-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 24px rgba(0,0,0,0.08);
        border: 1px solid #e9ecef;
        overflow: hidden;
    }
    .form-card .card-head {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-bottom: 2px solid #dee2e6;
        padding: 1rem 1.5rem;
        font-weight: 600;
        color: #2c3e50;
        font-size: 1.05rem;
    }
    .form-card .card-body {
        padding: 1.5rem 1.5rem 2rem;
    }
    .form-card .form-label {
        font-weight: 600;
        color: #495057;
        margin-bottom: 0.4rem;
        font-size: 0.9rem;
    }
    .form-card .form-control {
        border-radius: 8px;
        border: 1px solid #ced4da;
        padding: 0.6rem 0.9rem;
        font-size: 0.95rem;
    }
    .form-card .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.15);
    }
    .form-card .form-control::placeholder { color: #adb5bd; }
    .form-card .btn-primary {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        border: none;
        border-radius: 8px;
        padding: 0.55rem 1.25rem;
        font-weight: 600;
    }
    .form-card .btn-outline-secondary { border-radius: 8px; padding: 0.55rem 1.25rem; }
</style>
<div class="page-header">
    <div class="p-2">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('email-list.index') }}">Email List</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
        <h1>Edit Email List Entry</h1>
    </div>
</div>

<section class="section">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-6">
            <div class="form-card">
                <div class="card-head">
                    <i class="bi bi-pencil-square me-2"></i>Edit entry
                </div>
                <div class="card-body">
                    <form action="{{ route('email-list.update', $emailList) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $emailList->email) }}" required autofocus placeholder="e.g. name@example.com">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="name" class="form-label">Name <span class="text-muted fw-normal">(optional)</span></label>
                            <input type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $emailList->name) }}" placeholder="Display name">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <hr class="my-4">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Update</button>
                            <a href="{{ route('email-list.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
