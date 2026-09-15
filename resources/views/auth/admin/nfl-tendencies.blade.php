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
        position: sticky; top: 0; z-index: 2;
    }
    table.ats-table td { padding: 4px 5px; text-align: center; border-bottom: 1px solid #eee; vertical-align: middle; }
    table.ats-table tbody tr:nth-child(even) { background: #f6f7f9; }
    table.ats-table tbody tr:hover { background: #eaf1f8; }
    table.ats-table td.team-name-cell { text-align: left; font-weight: 600; padding-left: 10px; }
    .tend-team-cell {
        display: inline-flex; align-items: center; gap: 8px; min-height: 44px;
    }
    .tend-team-logo {
        width: 32px; height: 32px; object-fit: contain; flex: 0 0 32px;
    }
    .tend-team-name { line-height: 1.2; }
    .stat-input {
        width: 70px; text-align: center; border: 1px solid #ccc; border-radius: 4px;
        padding: 5px 4px; font-size: 0.85rem; min-height: 44px;
    }
    .stat-input-wide { width: 160px; text-align: left; }
    .stat-input-sm { width: 50px; }
    .btn-save-row { padding: 8px 12px; font-size: 0.75rem; min-height: 44px; }
    th.section-divider { border-left: 2px solid #555; }
    td.section-divider { border-left: 2px solid #ddd; }
    .result-select {
        width: 70px; padding: 3px; font-size: 0.8rem; border: 1px solid #ccc; border-radius: 4px; min-height: 44px;
    }
    @media (max-width: 767px) {
        .stat-input-wide { width: 120px; }
    }
</style>

<div class="container-fluid">
    <div class="page-header">
        <div class="p-2">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('nflgames.index') }}">Home</a></li>
                    <li class="breadcrumb-item active">NFL Tendencies</li>
                </ol>
            </nav>
            <h1>NFL • Tendencies (this-season chemistry) — G1 / G2 / G3</h1>
            <p class="mb-0 mt-2" style="opacity:0.9;font-size:0.95rem;">Edits show on <code>/nfltouchdown2026</code> team cards. Lines = chemistry copy; R1–R4 = result icons.</p>
        </div>
    </div>

    <div class="ats-table-wrap">
        <table class="ats-table" id="tendTable">
            <thead>
                <tr>
                    <th rowspan="2">Team</th>
                    <th colspan="2" style="background:#003d7a;">Info</th>
                    <th colspan="4" class="section-divider" style="background:#2a5a2a;">G1 Lines</th>
                    <th colspan="4" class="section-divider" style="background:#2a2a8a;">G2 Lines</th>
                    <th colspan="4" class="section-divider" style="background:#5a3a6a;">G3 Lines</th>
                    <th colspan="4" class="section-divider" style="background:#5a5a00;">G1 Results</th>
                    <th colspan="4" class="section-divider" style="background:#5a2a2a;">G2 Results</th>
                    <th colspan="4" class="section-divider" style="background:#3a5a5a;">G3 Results</th>
                    <th rowspan="2">Actions</th>
                </tr>
                <tr>
                    <th>Qtr</th>
                    <th>Year</th>
                    @foreach (['G1','G2','G3'] as $g)
                        <th class="section-divider">L1</th><th>L2</th><th>L3</th><th>L4</th>
                    @endforeach
                    @foreach (['G1','G2','G3'] as $g)
                        <th class="section-divider">R1</th><th>R2</th><th>R3</th><th>R4</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($rows as $row)
                <tr data-team-id="{{ $row->team_id }}">
                    <td class="team-name-cell">
                        <span class="tend-team-cell">
                            @if (! empty($row->logo))
                                <img src="{{ asset($row->logo) }}" alt="" class="tend-team-logo" width="32" height="32" loading="lazy">
                            @endif
                            <span class="tend-team-name">{{ $row->team_name }}</span>
                        </span>
                    </td>
                    <td><input type="text" class="stat-input stat-input-sm" name="tend_quarter" value="{{ $row->tend_quarter ?? '' }}" placeholder="Q3"></td>
                    <td><input type="text" class="stat-input stat-input-sm" name="tend_results_year" value="{{ $row->tend_results_year ?? '' }}" placeholder="{{ date('Y') }}"></td>
                    @foreach (['g1','g2','g3'] as $g)
                        @foreach (range(1, 4) as $i)
                            @php $field = "tend_{$g}_line{$i}"; @endphp
                            <td @if($i === 1) class="section-divider" @endif>
                                <input type="text" class="stat-input stat-input-wide" name="{{ $field }}" value="{{ $row->$field ?? '' }}">
                            </td>
                        @endforeach
                    @endforeach
                    @foreach (['g1','g2','g3'] as $g)
                        @foreach (range(1, 4) as $i)
                            @php $field = "tend_{$g}_r{$i}"; @endphp
                            <td @if($i === 1) class="section-divider" @endif>
                                <select class="result-select" name="{{ $field }}">
                                    <option value="" {{ ($row->$field ?? '') == '' ? 'selected' : '' }}>--</option>
                                    <option value="win"  {{ ($row->$field ?? '') == 'win'  ? 'selected' : '' }}>Win</option>
                                    <option value="loss" {{ ($row->$field ?? '') == 'loss' ? 'selected' : '' }}>Loss</option>
                                    <option value="push" {{ ($row->$field ?? '') == 'push' ? 'selected' : '' }}>Push</option>
                                </select>
                            </td>
                        @endforeach
                    @endforeach
                    <td>
                        <button type="button" class="btn btn-sm btn-primary btn-save-row" onclick="saveTendRow(this)">Save</button>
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
        'tend_g1_line1','tend_g1_line2','tend_g1_line3','tend_g1_line4',
        'tend_g2_line1','tend_g2_line2','tend_g2_line3','tend_g2_line4',
        'tend_g3_line1','tend_g3_line2','tend_g3_line3','tend_g3_line4',
        'tend_g1_r1','tend_g1_r2','tend_g1_r3','tend_g1_r4',
        'tend_g2_r1','tend_g2_r2','tend_g2_r3','tend_g2_r4',
        'tend_g3_r1','tend_g3_r2','tend_g3_r3','tend_g3_r4'
    ];
    const data = { _token: '{{ csrf_token() }}', team_id: teamId };
    fields.forEach(f => {
        const el = row.querySelector('[name=' + f + ']');
        data[f] = el ? el.value : '';
    });

    btn.disabled = true;
    fetch('{{ route("nflTendencies.update") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': data._token },
        body: JSON.stringify(data)
    })
    .then(r => r.json())
    .then(res => {
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: res.success ? 'success' : 'error',
            title: res.message || (res.success ? 'Saved' : 'Failed'),
            showConfirmButton: false,
            timer: 2800,
            timerProgressBar: true
        });
    })
    .catch(() => {
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'error',
            title: 'Failed to save tendencies.',
            showConfirmButton: false,
            timer: 3200,
            timerProgressBar: true
        });
    })
    .finally(() => { btn.disabled = false; });
}
</script>
@endsection
