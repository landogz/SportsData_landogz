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
    .stat-input-wide { width: 260px; text-align: left; }
    .stat-input-sm { width: 50px; }
    .btn-save-row { padding: 2px 8px; font-size: 0.75rem; }
    th.section-divider { border-left: 2px solid #555; }
    td.section-divider { border-left: 2px solid #ddd; }
    .result-select {
        width: 78px; padding: 3px; font-size: 0.8rem; border: 1px solid #ccc; border-radius: 4px;
    }

    /* All three groups are rendered so one Save posts every field; only the
       selected group is shown, which takes the table from 40 columns to 16. */
    .tend-toolbar {
        display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;
        margin-bottom: 0.75rem;
    }
    .tend-tabs { display: inline-flex; border: 1px solid #2a6a2a; border-radius: 8px; overflow: hidden; }
    .tend-tab {
        background: #fff; color: #2a6a2a; border: 0; padding: 6px 18px;
        font-size: 0.85rem; font-weight: 700; cursor: pointer;
    }
    .tend-tab + .tend-tab { border-left: 1px solid #2a6a2a; }
    .tend-tab.is-active { background: #2a6a2a; color: #fff; }
    .tend-search {
        border: 1px solid #ccc; border-radius: 6px; padding: 6px 10px;
        font-size: 0.85rem; min-width: 220px;
    }
    .tend-count { font-size: 0.85rem; color: #666; }

    /* Keep the team visible while scrolling sideways through the lines. */
    table.ats-table th.col-team, table.ats-table td.team-name-cell {
        position: sticky; left: 0; z-index: 3; min-width: 150px;
    }
    table.ats-table td.team-name-cell { background: #fff; }
    table.ats-table tbody tr:nth-child(even) td.team-name-cell { background: #f6f7f9; }
    table.ats-table tbody tr:hover td.team-name-cell { background: #eaf1f8; }
    table.ats-table th.col-team { z-index: 4; }

    table.ats-table tbody tr.is-hidden { display: none; }
    [data-tend-col].is-hidden { display: none; }

    /* The lines stack, so the table needs no horizontal scroll and each input
       can show a whole tendency instead of clipping it mid-word. */
    table.ats-table { white-space: normal; }
    td.tend-lines-cell { padding: 6px 10px; min-width: 520px; }
    .tend-line-row { display: flex; align-items: center; gap: 8px; margin-bottom: 4px; }
    .tend-line-row:last-child { margin-bottom: 0; }
    .tend-line-no {
        flex: 0 0 18px; font-size: 0.72rem; font-weight: 700; color: #999; text-align: right;
    }
    .tend-line-input {
        flex: 1 1 auto; width: auto; min-width: 0; text-align: left;
    }
    table.ats-table td { vertical-align: top; }
    table.ats-table td.team-name-cell { vertical-align: middle; }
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
            <h1>CFB Tendencies & Results</h1>
        </div>
    </div>

    @php
        // Six lines per group — the cards render six slots in G1.
        $tendGroups = ['g1' => '#2a5a2a', 'g2' => '#2a2a8a', 'g3' => '#2a5a5a'];
    @endphp

    <div class="tend-toolbar">
        <div class="tend-tabs" role="tablist" aria-label="Tendency group">
            @foreach (array_keys($tendGroups) as $i => $g)
                <button type="button" role="tab" data-tend-tab="{{ $g }}"
                        aria-selected="{{ $i === 0 ? 'true' : 'false' }}"
                        @class(['tend-tab', 'is-active' => $i === 0])>{{ strtoupper($g) }}</button>
            @endforeach
        </div>
        <input type="search" id="tendSearch" class="tend-search" placeholder="Filter teams…" autocomplete="off">
        <span class="tend-count"><span id="tendShown">{{ count($rows) }}</span> of {{ count($rows) }} teams</span>
    </div>

    <div class="ats-table-wrap">
        <table class="ats-table" id="tendTable">
            <thead>
                <tr>
                    <th rowspan="2" class="col-team">Team</th>
                    <th colspan="2" style="background:#8a4500;">Info</th>
                    @foreach ($tendGroups as $g => $colour)
                        <th class="section-divider" data-tend-col="{{ $g }}"
                            style="background:{{ $colour }};">{{ strtoupper($g) }} Tendencies &amp; Results</th>
                    @endforeach
                    <th rowspan="2">Actions</th>
                </tr>
                <tr>
                    <th>Qtr</th>
                    <th>Year</th>
                    {{-- The six lines stack inside one cell: at ~40 characters each
                         they cannot sit side by side without scrolling the page
                         sideways, and each keeps its result next to it. --}}
                    @foreach (array_keys($tendGroups) as $g)
                        <th class="section-divider" data-tend-col="{{ $g }}">Lines 1&ndash;6 &amp; results</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($rows as $row)
                <tr data-team-id="{{ $row->team_id }}">
                    <td class="team-name-cell">{{ $row->team_name }}</td>
                    <td><input type="text" class="stat-input stat-input-sm" name="tend_quarter" value="{{ $row->tend_quarter ?? '' }}" placeholder="Q3"></td>
                    <td><input type="text" class="stat-input stat-input-sm" name="tend_results_year" value="{{ $row->tend_results_year ?? '' }}" placeholder="2025"></td>
                    @foreach (['g1', 'g2', 'g3'] as $g)
                        <td class="section-divider tend-lines-cell" data-tend-col="{{ $g }}">
                            @foreach (range(1, 6) as $n)
                                @php
                                    $lineField = "tend_{$g}_line{$n}";
                                    $resultField = "tend_{$g}_r{$n}";
                                    $current = $row->$resultField ?? '';
                                @endphp
                                <div class="tend-line-row">
                                    <span class="tend-line-no">{{ $n }}</span>
                                    <input type="text" class="stat-input tend-line-input"
                                           name="{{ $lineField }}" value="{{ $row->$lineField ?? '' }}"
                                           placeholder="Line {{ $n }}">
                                    <select class="result-select" name="{{ $resultField }}">
                                        @foreach (['' => '--', 'win' => '💰 Win', 'loss' => '🗑 Loss', 'push' => '➡ Push'] as $value => $label)
                                            <option value="{{ $value }}" {{ $current == $value ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endforeach
                        </td>
                    @endforeach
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
/* Group switcher. Every group stays in the DOM — only its cells are hidden —
   so Save still posts all eighteen lines regardless of which tab is open. */
(function () {
    const table = document.getElementById('tendTable');

    function showGroup(group) {
        table.querySelectorAll('[data-tend-col]').forEach(cell => {
            cell.classList.toggle('is-hidden', cell.dataset.tendCol !== group);
        });
        document.querySelectorAll('.tend-tab').forEach(tab => {
            const on = tab.dataset.tendTab === group;
            tab.classList.toggle('is-active', on);
            tab.setAttribute('aria-selected', on ? 'true' : 'false');
        });
    }

    document.querySelectorAll('.tend-tab').forEach(tab => {
        tab.addEventListener('click', () => showGroup(tab.dataset.tendTab));
    });

    showGroup('g1');

    const search = document.getElementById('tendSearch');
    const shown = document.getElementById('tendShown');

    search.addEventListener('input', function () {
        const q = this.value.trim().toLowerCase();
        let visible = 0;

        table.querySelectorAll('tbody tr').forEach(row => {
            const name = (row.querySelector('.team-name-cell')?.textContent || '').toLowerCase();
            const hit = q === '' || name.includes(q);
            row.classList.toggle('is-hidden', !hit);
            if (hit) { visible++; }
        });

        shown.textContent = visible;
    });
})();

function saveTendRow(btn) {
    const row = btn.closest('tr');
    const teamId = row.dataset.teamId;
    const fields = ['tend_quarter', 'tend_results_year'];
    ['g1', 'g2', 'g3'].forEach(g => {
        [1, 2, 3, 4, 5, 6].forEach(n => fields.push(`tend_${g}_line${n}`, `tend_${g}_r${n}`));
    });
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
