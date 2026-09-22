@extends('auth.layouts')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
    .page-header .breadcrumb-item.active { color: white; }
    .teams-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 24px rgba(0,0,0,0.08);
        border: 1px solid #e9ecef;
        overflow: hidden;
    }
    .teams-card .card-header {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-bottom: 2px solid #dee2e6;
        padding: 1rem 1.5rem;
        font-weight: 600;
        color: #2c3e50;
    }
    .teams-toolbar { padding: 1rem 1.5rem; border-bottom: 1px solid #eef1f4; }
    #teamsTable thead th {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        padding: 0.6rem 1rem;
        font-weight: 600;
        color: #495057;
        font-size: 0.85rem;
    }
    #teamsTable tbody td {
        border: 1px solid #dee2e6;
        padding: 0.5rem 1rem;
        vertical-align: middle;
        font-size: 0.9rem;
    }
    #teamsTable tbody tr:nth-of-type(even) { background-color: rgba(0,0,0,.02); }
    #teamsTable tbody tr:hover { background-color: rgba(0,123,255,.06); }
    .logo-thumb {
        width: 40px; height: 40px; object-fit: contain;
        background: #f1f3f5; border-radius: 6px; padding: 3px; border: 1px solid #e9ecef;
    }
    .logo-missing {
        width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center;
        background: #f1f3f5; border-radius: 6px; border: 1px dashed #ced4da; color: #adb5bd; font-size: 1.1rem;
    }
    .actions-cell { white-space: nowrap; }
    .actions-cell .btn { padding: 0.35rem 0.55rem; font-size: 0.8rem; margin-left: 0.25rem; }
    .actions-cell .btn:first-child { margin-left: 0; }
</style>

<div class="page-header">
    <div class="p-2">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Edit Teams</li>
            </ol>
        </nav>
        <h1>Edit Teams</h1>
    </div>
</div>

<section class="section">
    <div class="row">
        <div class="col-12">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="teams-card">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <span><i class="bi bi-shield-shaded me-2"></i>Teams <small class="text-muted fw-normal">({{ number_format($teams->total()) }} total)</small></span>
                    <a href="{{ route('teams.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-lg me-1"></i> Add team
                    </a>
                </div>

                <div class="teams-toolbar">
                    <form method="GET" action="{{ route('teams.index') }}" class="row g-2 align-items-end">
                        <div class="col-md-5">
                            <label class="form-label mb-1 small text-muted">Search</label>
                            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm"
                                   placeholder="Name, full name, abbreviation or team ID">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label mb-1 small text-muted">Sport</label>
                            <select name="sport_id" class="form-select form-select-sm">
                                <option value="">All sports</option>
                                @foreach($sports as $s)
                                    <option value="{{ $s->sport_id }}" {{ request('sport_id') == $s->sport_id ? 'selected' : '' }}>{{ $s->sport_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label mb-1 small text-muted">League</label>
                            <select name="league_id" class="form-select form-select-sm">
                                <option value="">All</option>
                                @foreach($leagues as $l)
                                    <option value="{{ $l->league_id }}" {{ request('league_id') == $l->league_id ? 'selected' : '' }}>{{ $l->league_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 d-flex gap-2">
                            <button type="submit" class="btn btn-sm btn-primary w-100"><i class="bi bi-search me-1"></i>Filter</button>
                            <a href="{{ route('teams.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
                        </div>
                    </form>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table id="teamsTable" class="table table-bordered mb-0 w-100">
                            <thead>
                                <tr>
                                    <th style="width:60px;">Logo</th>
                                    <th style="width:80px;">Team ID</th>
                                    <th>Name</th>
                                    <th>Full name</th>
                                    <th style="width:70px;">Abbr</th>
                                    <th style="width:70px;">Sport</th>
                                    <th style="width:70px;">League</th>
                                    <th class="text-end" style="width:110px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($teams as $team)
                                    <tr>
                                        <td>
                                            @php $thumb = $team->display_logo ?? $team->logo; @endphp
                                            @if($thumb)
                                                <img src="{{ asset($thumb) }}" alt="" class="logo-thumb"
                                                     onerror="this.outerHTML='<span class=&quot;logo-missing&quot;><i class=&quot;bi bi-image&quot;></i></span>';">
                                            @else
                                                <span class="logo-missing"><i class="bi bi-image"></i></span>
                                            @endif
                                        </td>
                                        <td>{{ $team->team_id }}</td>
                                        <td>{{ $team->team_name ?? '—' }}</td>
                                        <td>{{ $team->team_fullname ?? '—' }}</td>
                                        <td>{{ $team->team_abbreviation ?? '—' }}</td>
                                        <td>{{ $sportMap[$team->sport_id] ?? ($team->sport_id ?? '—') }}</td>
                                        <td>{{ $leagueMap[$team->league_id] ?? ($team->league_id ?? '—') }}</td>
                                        <td class="text-end actions-cell">
                                            <a href="{{ route('teams.edit', $team->id) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                                            <form action="{{ route('teams.destroy', $team->id) }}" method="POST" class="d-inline team-delete-form"
                                                  data-team-name="{{ $team->team_fullname ?: $team->team_name ?: ('Team #' . $team->team_id) }}">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="password" class="delete-password">
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Remove"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="8" class="text-center text-muted py-4">No teams found. <a href="{{ route('teams.create') }}">Add one</a>.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 px-3 py-3 border-top">
                    <div class="small text-muted">
                        Showing {{ $teams->firstItem() ?? 0 }}–{{ $teams->lastItem() ?? 0 }} of {{ number_format($teams->total()) }}
                    </div>
                    <div>
                        {{ $teams->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
$(function() {
    $(document).on('submit', 'form.team-delete-form', function(e) {
        e.preventDefault();
        var form = this;
        var teamName = $(form).data('team-name') || 'this team';
        Swal.fire({
            title: 'Remove team?',
            html: 'You are about to delete <strong></strong>.<br>' +
                  '<span class="text-muted small">This removes the team record (the logo file on disk is kept).</span><br>' +
                  '<span class="text-muted small">Enter your account password to confirm.</span>',
            icon: 'warning',
            input: 'password',
            inputPlaceholder: 'Your password',
            inputAttributes: { autocapitalize: 'off', autocorrect: 'off', autocomplete: 'current-password' },
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Delete team',
            didOpen: function () {
                // Inject the team name safely (avoid HTML injection from team data).
                Swal.getHtmlContainer().querySelector('strong').textContent = teamName;
            },
            preConfirm: function (password) {
                if (!password) {
                    Swal.showValidationMessage('Password is required to delete.');
                    return false;
                }
                return password;
            }
        }).then(function(result) {
            if (result.isConfirmed) {
                $(form).find('.delete-password').val(result.value);
                form.submit();
            }
        });
        return false;
    });
});
</script>
@endpush
@endsection
