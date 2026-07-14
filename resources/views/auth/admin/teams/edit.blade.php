@extends('auth.layouts')

@section('content')
<style>
    .page-header {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        color: white; padding: 2rem 0; margin-bottom: 2rem;
        border-radius: 0 0 20px 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    .page-header h1 { font-weight: 700; font-size: 2.2rem; margin: 0; text-shadow: 0 2px 4px rgba(0,0,0,0.3); }
    .page-header .breadcrumb { background: transparent; padding: 0; margin: 0; font-size: 0.9rem; opacity: 0.9; }
    .page-header .breadcrumb-item + .breadcrumb-item::before { content: ">"; color: rgba(255,255,255,0.7); }
    .page-header .breadcrumb-item a { color: rgba(255,255,255,0.9); text-decoration: none; }
    .page-header .breadcrumb-item.active { color: white; }
    .border-dashed { border-style: dashed !important; }
</style>

<div class="page-header">
    <div class="p-2">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('teams.index') }}">Edit Teams</a></li>
                <li class="breadcrumb-item active">{{ $team->team_fullname ?: $team->team_name ?: ('Team #' . $team->team_id) }}</li>
            </ol>
        </nav>
        <h1>Edit Team</h1>
    </div>
</div>

<section class="section">
    @include('auth.admin.teams._form', [
        'action'      => route('teams.update', $team->id),
        'method'      => 'PUT',
        'submitLabel' => 'Save changes',
    ])
</section>
@endsection
