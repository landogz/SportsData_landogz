@extends('auth.layouts')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<style>
    .page-header {
        background: linear-gradient(135deg, #003d7a 0%, #00264d 100%);
        color: white;
        padding: 2rem 0;
        margin-bottom: 2rem;
        border-radius: 0 0 20px 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    .page-header h1 { font-weight: 700; font-size: 2.2rem; margin: 0; }
    .breadcrumb { background: transparent; padding: 0; margin: 0; font-size: 0.9rem; opacity: 0.9; }
    .breadcrumb-item a { color: rgba(255,255,255,0.9); text-decoration: none; }
    .breadcrumb-item.active { color: white; opacity: 1; }

    .ats-table-wrap {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.08);
        overflow-x: auto;
        padding: 1rem;
    }
    table.ats-table { width: 100%; border-collapse: collapse; font-size: 0.85rem; white-space: nowrap; }
    table.ats-table thead th {
        background: #1a1a2e; color: #fff; padding: 8px 6px; text-align: center;
        position: sticky; top: 0;
    }
    table.ats-table td { padding: 4px 5px; text-align: center; border-bottom: 1px solid #eee; }
    table.ats-table td.team-name-cell { text-align: left; font-weight: 600; padding-left: 10px; }
    .stat-input {
        width: 70px; text-align: center; border: 1px solid #ccc; border-radius: 4px;
        padding: 5px 4px; font-size: 0.85rem;
    }
    .stat-input-sm { width: 50px; }
    .btn-save-row { padding: 2px 8px; font-size: 0.75rem; }
    th.section-divider { border-left: 2px solid #555; }
    td.section-divider { border-left: 2px solid #ddd; }
</style>

<div class="container-fluid">
    <div class="page-header">
        <div class="p-2">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('nflgames.index') }}">Home</a></li>
                    <li class="breadcrumb-item active">NFL Quarterly Stats</li>
                </ol>
            </nav>
            <h1>NFL • Box 2 — Quarterly Stats (Q3 ATS Header)</h1>
        </div>
    </div>

    <div class="ats-table-wrap">
        <table class="ats-table" id="q3Table">
            <thead>
                <tr>
                    <th>Team</th>
                    <th colspan="3" style="background:#003d7a;">Q3 Info</th>
                    <th colspan="2" class="section-divider" style="background:#2a5a2a;">Home</th>
                    <th colspan="2" class="section-divider" style="background:#2a2a8a;">Away</th>
                    <th colspan="2" class="section-divider" style="background:#5a2a2a;">Favs</th>
                    <th colspan="2" class="section-divider" style="background:#555;">Dogs</th>
                    <th>Actions</th>
                </tr>
                <tr>
                    <th></th>
                    <th>Nickname</th>
                    <th>Game Range</th>
                    <th>Year</th>
                    <th class="section-divider">W</th>
                    <th>L</th>
                    <th class="section-divider">W</th>
                    <th>L</th>
                    <th class="section-divider">W</th>
                    <th>L</th>
                    <th class="section-divider">W</th>
                    <th>L</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rows as $row)
                <tr data-team-id="{{ $row->team_id }}">
                    <td class="team-name-cell">{{ $row->team_name }}</td>
                    <td><input type="text" class="stat-input" name="q3_nickname" value="{{ $row->q3_nickname ?? '' }}"></td>
                    <td><input type="text" class="stat-input" name="q3_game_range" value="{{ $row->q3_game_range ?? '' }}" placeholder="Games 7-9"></td>
                    <td><input type="text" class="stat-input stat-input-sm" name="q3_year" value="{{ $row->q3_year ?? '' }}" placeholder="2022"></td>
                    <td class="section-divider"><input type="number" class="stat-input stat-input-sm" name="q3_home_w" value="{{ $row->q3_home_w ?? 0 }}" min="0"></td>
                    <td><input type="number" class="stat-input stat-input-sm" name="q3_home_l" value="{{ $row->q3_home_l ?? 0 }}" min="0"></td>
                    <td class="section-divider"><input type="number" class="stat-input stat-input-sm" name="q3_away_w" value="{{ $row->q3_away_w ?? 0 }}" min="0"></td>
                    <td><input type="number" class="stat-input stat-input-sm" name="q3_away_l" value="{{ $row->q3_away_l ?? 0 }}" min="0"></td>
                    <td class="section-divider"><input type="number" class="stat-input stat-input-sm" name="q3_favs_w" value="{{ $row->q3_favs_w ?? 0 }}" min="0"></td>
                    <td><input type="number" class="stat-input stat-input-sm" name="q3_favs_l" value="{{ $row->q3_favs_l ?? 0 }}" min="0"></td>
                    <td class="section-divider"><input type="number" class="stat-input stat-input-sm" name="q3_dogs_w" value="{{ $row->q3_dogs_w ?? 0 }}" min="0"></td>
                    <td><input type="number" class="stat-input stat-input-sm" name="q3_dogs_l" value="{{ $row->q3_dogs_l ?? 0 }}" min="0"></td>
                    <td>
                        <button class="btn btn-sm btn-primary btn-save-row" onclick="saveQ3Row(this)">Save</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function saveQ3Row(btn) {
    const row = btn.closest('tr');
    const teamId = row.dataset.teamId;
    const data = {
        _token: '{{ csrf_token() }}',
        team_id: teamId,
        q3_nickname:  row.querySelector('[name=q3_nickname]').value,
        q3_game_range: row.querySelector('[name=q3_game_range]').value,
        q3_year:      row.querySelector('[name=q3_year]').value,
        q3_home_w:    row.querySelector('[name=q3_home_w]').value,
        q3_home_l:    row.querySelector('[name=q3_home_l]').value,
        q3_away_w:    row.querySelector('[name=q3_away_w]').value,
        q3_away_l:    row.querySelector('[name=q3_away_l]').value,
        q3_favs_w:    row.querySelector('[name=q3_favs_w]').value,
        q3_favs_l:    row.querySelector('[name=q3_favs_l]').value,
        q3_dogs_w:    row.querySelector('[name=q3_dogs_w]').value,
        q3_dogs_l:    row.querySelector('[name=q3_dogs_l]').value,
    };

    fetch('{{ route("nflQuarterlyStats.update") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': data._token },
        body: JSON.stringify(data)
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            Swal.fire({ icon: 'success', title: 'Saved', timer: 1000, showConfirmButton: false });
        } else {
            Swal.fire({ icon: 'error', title: 'Error', text: res.message || 'Save failed' });
        }
    })
    .catch(() => Swal.fire({ icon: 'error', title: 'Error', text: 'Network error' }));
}
</script>
@endsection
