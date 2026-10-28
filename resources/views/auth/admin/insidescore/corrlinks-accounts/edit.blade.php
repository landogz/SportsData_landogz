@extends('auth.layouts')

@section('content')
@include('auth.admin.insidescore.partials.styles')

@include('auth.partials.admin-page-header', [
    'title' => 'Edit Corrlinks Account',
    'crumbs' => [
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Corrlinks Accounts', 'url' => route('corrlinks-accounts.index')],
        ['label' => 'Edit'],
    ],
])

<section class="section ie-admin ie-admin-wrap px-3 px-md-4">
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
                            <button type="submit" class="btn ie-btn-primary"><i class="bi bi-check-lg me-1"></i> Update</button>
                            <a href="{{ route('corrlinks-accounts.index') }}" class="btn ie-btn-ghost">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
