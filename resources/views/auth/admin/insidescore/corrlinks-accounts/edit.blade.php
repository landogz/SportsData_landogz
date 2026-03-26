@extends('auth.layouts')

@section('content')
<style>
    .page-header { background: linear-gradient(135deg, #007bff 0%, #0056b3 100%); color: white; padding: 2rem 0; margin-bottom: 2rem; border-radius: 0 0 20px 20px; }
    .page-header h1 { font-weight: 700; font-size: 2.2rem; margin: 0; }
    .page-header .breadcrumb { background: transparent; padding: 0; margin: 0; }
    .page-header .breadcrumb-item a { color: rgba(255,255,255,0.9); text-decoration: none; }
    .form-card { background: #fff; border-radius: 12px; box-shadow: 0 4px 24px rgba(0,0,0,0.08); border: 1px solid #e9ecef; }
    .form-card .card-head { background: #f8f9fa; border-bottom: 2px solid #dee2e6; padding: 1rem 1.5rem; font-weight: 600; color: #2c3e50; }
    .form-card .card-body { padding: 1.5rem; }
</style>
<div class="page-header">
    <div class="p-2">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('corrlinks-accounts.index') }}">Corrlinks Accounts</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
        <h1>Edit Corrlinks Account</h1>
    </div>
</div>

<section class="section">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="form-card">
                <div class="card-head"><i class="bi bi-pencil me-2"></i>Edit account</div>
                <div class="card-body">
                    <form action="{{ route('corrlinks-accounts.update', $corrlinksAccount) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username', $corrlinksAccount->username) }}" required>
                            @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('password') is-invalid @enderror" id="password" name="password" value="{{ old('password', $corrlinksAccount->password) }}" required>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="google_password" class="form-label">Google Password</label>
                            <input type="text" class="form-control @error('google_password') is-invalid @enderror" id="google_password" name="google_password" value="{{ old('google_password', $corrlinksAccount->google_password) }}">
                            @error('google_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <hr class="my-4">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Update</button>
                            <a href="{{ route('corrlinks-accounts.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
