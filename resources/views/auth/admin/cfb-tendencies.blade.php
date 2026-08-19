@extends('auth.layouts')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<style>
    .page-header {
        background: linear-gradient(135deg, #2a6a2a 0%, #1a4a1a 100%);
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
        position: sticky; top: 0; z-index: 2;
    }
    table.ats-table td { padding: 4px 5px; text-align: center; border-bottom: 1px solid #eee; vertical-align: middle; }
    table.ats-table tbody tr:nth-child(even) { background: #f6f7f9; }
    table.ats-table tbody tr:hover { background: #eaf1f8; }
    table.ats-table td.team-name-cell { text-align: left; font-weight: 600; padding-left: 10px; }
    .stat-input {
        width: 70px; text-align: center; border: 1px solid #ccc; border-radius: 4px;
        padding: 5px 4px; font-size: 0.85rem;
    }
    .stat-input-wide { width: 180px; text-align: left; }
    .stat-input-sm { width: 50px; }
    .btn-save-row { padding: 2px 8px; font-size: 0.75rem; }
    th.section-divider { border-left: 2px solid #555; }
    td.section-divider { border-left: 2px solid #ddd; }
    .result-select {
        width: 70px; padding: 3px; font-size: 0.8rem; border: 1px solid #ccc; border-radius: 4px;
    }
</style>

<div class="container-fluid">
    <div class="page-header">
        <div class="p-2">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('cbfgames.index') }}">Home</a></li>
                    <li class="breadcrumb-item active">CFB Tendencies</li>
                </ol>
            </nav>
            <h1>CFB Tendencies & Results (G1 / G2)</h1>
        </div>
    </div>

    <div class="ats-table-wrap">
        <table class="ats-table" id="tendTable">
            <thead>
                <tr>
                    <th rowspan="2">Team</th>
                    <th colspan="2" style="background:#8a4500;">Info</th>
                    <th colspan="3" class="section-divider" style="background:#2a5a2a;">G1 Tendencies</th>
                    <th colspan="3" class="section-divider" style="background:#2a2a8a;">G2 Tendencies</th>
                    <th colspan="3" class="section-divider" style="background:#5a5a00;">G1 Results</th>
                    <th colspan="3" class="section-divider" style="background:#5a2a2a;">G2 Results</th>
                    <th rowspan="2">Actions</th>
                </tr>
                <tr>
                    <th>Qtr</th>
                    <th>Year</th>
                    <th class="section-divider">Line 1</th>
                    <th>Line 2</th>
                    <th>Line 3</th>
                    <th class="section-divider">Line 1</th>
                    <th>Line 2</th>
                    <th>Line 3</th>
                    <th class="section-divider">R1</th>
                    <th>R2</th>
                    <th>R3</th>
                    <th class="section-divider">R1</th>
                    <th>R2</th>
                    <th>R3</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rows as $row)
                <tr data-team-id="{{ $row->team_id }}">
                    <td class="team-name-cell">{{ $row->team_name }}</td>
                    <td><input type="text" class="stat-input stat-input-sm" name="tend_quarter" value="{{ $row->tend_quarter ?? '' }}" placeholder="Q3"></td>
                    <td><input type="text" class="stat-input stat-input-sm" name="tend_results_year" value="{{ $row->tend_results_year ?? '' }}" placeholder="2025"></td>
                    <td class="section-divider"><input type="text" class="stat-input stat-input-wide" name="tend_g1_line1" value="{{ $row->tend_g1_line1 ?? '' }}"></td>
                    <td><input type="text" class="stat-input stat-input-wide" name="tend_g1_line2" value="{{ $row->tend_g1_line2 ?? '' }}"></td>
                    <td><input type="text" class="stat-input stat-input-wide" name="tend_g1_line3" value="{{ $row->tend_g1_line3 ?? '' }}"></td>
                    <td class="section-divider"><input type="text" class="stat-input stat-input-wide" name="tend_g2_line1" value="{{ $row->tend_g2_line1 ?? '' }}"></td>
                    <td><input type="text" class="stat-input stat-input-wide" name="tend_g2_line2" value="{{ $row->tend_g2_line2 ?? '' }}"></td>
                    <td><input type="text" class="stat-input stat-input-wide" name="tend_g2_line3" value="{{ $row->tend_g2_line3 ?? '' }}"></td>
                    <td class="section-divider">
                        <select class="result-select" name="tend_g1_r1">
                            <option value="" {{ ($row->tend_g1_r1 ?? '') == '' ? 'selected' : '' }}>--</option>
                            <option value="win" {{ ($row->tend_g1_r1 ?? '') == 'win' ? 'selected' : '' }}>💰 Win</option>
                            <option value="loss" {{ ($row->tend_g1_r1 ?? '') == 'loss' ? 'selected' : '' }}>🗑 Loss</option>
                            <option value="push" {{ ($row->tend_g1_r1 ?? '') == 'push' ? 'selected' : '' }}>➡ Push</option>
                        </select>
                    </td>
                    <td>
                        <select class="result-select" name="tend_g1_r2">
                            <option value="" {{ ($row->tend_g1_r2 ?? '') == '' ? 'selected' : '' }}>--</option>
                            <option value="win" {{ ($row->tend_g1_r2 ?? '') == 'win' ? 'selected' : '' }}>💰 Win</option>
                            <option value="loss" {{ ($row->tend_g1_r2 ?? '') == 'loss' ? 'selected' : '' }}>🗑 Loss</option>
                            <option value="push" {{ ($row->tend_g1_r2 ?? '') == 'push' ? 'selected' : '' }}>➡ Push</option>
                        </select>
                    </td>
                    <td>
                        <select class="result-select" name="tend_g1_r3">
                            <option value="" {{ ($row->tend_g1_r3 ?? '') == '' ? 'selected' : '' }}>--</option>
                            <option value="win" {{ ($row->tend_g1_r3 ?? '') == 'win' ? 'selected' : '' }}>💰 Win</option>
                            <option value="loss" {{ ($row->tend_g1_r3 ?? '') == 'loss' ? 'selected' : '' }}>🗑 Loss</option>
                            <option value="push" {{ ($row->tend_g1_r3 ?? '') == 'push' ? 'selected' : '' }}>➡ Push</option>
                        </select>
                    </td>
                    <td class="section-divider">
                        <select class="result-select" name="tend_g2_r1">
                            <option value="" {{ ($row->tend_g2_r1 ?? '') == '' ? 'selected' : '' }}>--</option>
                            <option value="win" {{ ($row->tend_g2_r1 ?? '') == 'win' ? 'selected' : '' }}>💰 Win</option>
                            <option value="loss" {{ ($row->tend_g2_r1 ?? '') == 'loss' ? 'selected' : '' }}>🗑 Loss</option>
                            <option value="push" {{ ($row->tend_g2_r1 ?? '') == 'push' ? 'selected' : '' }}>➡ Push</option>
                        </select>
                    </td>
                    <td>
                        <select class="result-select" name="tend_g2_r2">
                            <option value="" {{ ($row->tend_g2_r2 ?? '') == '' ? 'selected' : '' }}>--</option>
                            <option value="win" {{ ($row->tend_g2_r2 ?? '') == 'win' ? 'selected' : '' }}>💰 Win</option>
                            <option value="loss" {{ ($row->tend_g2_r2 ?? '') == 'loss' ? 'selected' : '' }}>🗑 Loss</option>
                            <option value="push" {{ ($row->tend_g2_r2 ?? '') == 'push' ? 'selected' : '' }}>➡ Push</option>
                        </select>
                    </td>
                    <td>
                        <select class="result-select" name="tend_g2_r3">
                            <option value="" {{ ($row->tend_g2_r3 ?? '') == '' ? 'selected' : '' }}>--</option>
                            <option value="win" {{ ($row->tend_g2_r3 ?? '') == 'win' ? 'selected' : '' }}>💰 Win</option>
                            <option value="loss" {{ ($row->tend_g2_r3 ?? '') == 'loss' ? 'selected' : '' }}>🗑 Loss</option>
                            <option value="push" {{ ($row->tend_g2_r3 ?? '') == 'push' ? 'selected' : '' }}>➡ Push</option>
                        </select>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-primary btn-save-row" onclick="saveTendRow(this)">Save</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function saveTendRow(btn) {
    const row = btn.closest('tr');
    const teamId = row.dataset.teamId;
    const fields = [
        'tend_quarter','tend_results_year',
        'tend_g1_line1','tend_g1_line2','tend_g1_line3',
        'tend_g2_line1','tend_g2_line2','tend_g2_line3',
        'tend_g1_r1','tend_g1_r2','tend_g1_r3',
        'tend_g2_r1','tend_g2_r2','tend_g2_r3'
    ];
    const data = { _token: '{{ csrf_token() }}', team_id: teamId };
    fields.forEach(f => {
        const el = row.querySelector('[name=' + f + ']');
        data[f] = el ? el.value : '';
    });

    fetch('{{ route("cfbTendencies.update") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            // Without these the controller's $request->ajax() is false and it
            // answers with a 302 redirect (HTML), which r.json() then chokes on.
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': data._token
        },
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
