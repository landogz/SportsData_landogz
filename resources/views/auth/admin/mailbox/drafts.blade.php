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
</style>
<div class="page-header">
    <div class="container-fluid page-header-inner px-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('mailbox.index') }}">Mailbox</a></li>
                <li class="breadcrumb-item active">Draft Messages</li>
            </ol>
        </nav>
        <h1 class="page-title">
            <span class="page-title-icon"><i class="bi bi-file-earmark-text"></i></span>
            Draft Messages
        </h1>
    </div>
</div>

<section class="section">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            <div class="form-card p-0 overflow-hidden">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Subject</th>
                            <th>Recipients</th>
                            <th>Updated</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($drafts as $draft)
                            <tr>
                                <td>{{ $draft->subject ?: '(No subject)' }}</td>
                                <td>{{ $draft->recipients->pluck('name')->join(', ') ?: '—' }}</td>
                                <td>{{ $draft->updated_at->format('M j, Y g:i A') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-muted text-center py-4">No drafts.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                @if($drafts->hasPages())<div class="p-3 border-top">{{ $drafts->links() }}</div>@endif
            </div>
        </div>
    </div>
</section>
@endsection
