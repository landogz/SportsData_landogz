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
        padding: 5px 4px; font-size: 0.85rem; min-height: 44px;
    }
    .stat-input-sm { width: 50px; }
    .btn-save-row { padding: 8px 12px; font-size: 0.75rem; min-height: 44px; }
    th.section-divider { border-left: 2px solid #555; }
    td.section-divider { border-left: 2px solid #ddd; }
    .result-select {
        width: 78px; padding: 3px; font-size: 0.8rem; border: 1px solid #ccc; border-radius: 4px; min-height: 44px;
    }

    .tend-toolbar {
        display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;
        margin-bottom: 0.75rem;
    }
    .tend-tabs {
        display: flex; flex-wrap: nowrap; gap: 0;
        border: 1px solid #2a6a2a; border-radius: 8px; overflow-x: auto;
        -webkit-overflow-scrolling: touch; max-width: 100%;
    }
    .tend-tab {
        background: #fff; color: #2a6a2a; border: 0; padding: 8px 14px;
        font-size: 0.8rem; font-weight: 700; cursor: pointer; white-space: nowrap;
        min-height: 44px;
    }
    .tend-tab + .tend-tab { border-left: 1px solid #2a6a2a; }
    .tend-tab.is-active { background: #2a6a2a; color: #fff; }
    .tend-search {
        border: 1px solid #ccc; border-radius: 6px; padding: 8px 10px;
        font-size: 0.85rem; min-width: 180px; min-height: 44px; flex: 1 1 180px;
    }
    .tend-count { font-size: 0.85rem; color: #666; }

    table.ats-table th.col-team, table.ats-table td.team-name-cell {
        position: sticky; left: 0; z-index: 3; min-width: 190px;
    }
    table.ats-table td.team-name-cell { background: #fff; }
    table.ats-table tbody tr:nth-child(even) td.team-name-cell { background: #f6f7f9; }
    table.ats-table tbody tr:hover td.team-name-cell { background: #eaf1f8; }
    table.ats-table th.col-team { z-index: 4; }
    .tend-team-cell {
        display: inline-flex; align-items: center; gap: 8px; min-height: 44px;
    }
    .tend-team-logo {
        width: 32px; height: 32px; object-fit: contain; flex: 0 0 32px;
    }
    .tend-team-name { line-height: 1.2; }

    table.ats-table tbody tr.is-hidden { display: none; }

    table.ats-table { white-space: normal; }
    td.tend-lines-cell { padding: 6px 10px; min-width: 420px; }
    .tend-slot {
        display: flex; align-items: stretch; gap: 8px;
        margin-bottom: 10px; padding-bottom: 10px;
        border-bottom: 1px dashed #ddd;
    }
    .tend-slot:last-child { margin-bottom: 0; padding-bottom: 0; border-bottom: 0; }
    .tend-slot-lines { flex: 1 1 auto; min-width: 0; display: flex; flex-direction: column; gap: 4px; }
    .tend-slot-result { flex: 0 0 auto; display: flex; align-items: center; }
    .tend-line-row { display: flex; align-items: center; gap: 8px; }
    .tend-line-no {
        flex: 0 0 18px; font-size: 0.72rem; font-weight: 700; color: #999; text-align: right;
    }
    .tend-line-input {
        flex: 1 1 auto; width: auto; min-width: 0; text-align: left;
    }
    .tend-slot-label {
        font-size: 0.7rem; font-weight: 700; color: #2a6a2a; text-transform: uppercase;
        letter-spacing: 0.03em; margin-bottom: 2px;
    }
    table.ats-table td { vertical-align: top; }
    table.ats-table td.team-name-cell { vertical-align: middle; }

    @media (max-width: 767px) {
        .page-header h1 { font-size: 1.5rem; }
        .tend-toolbar { gap: 0.5rem; }
        .tend-tab { padding: 8px 12px; font-size: 0.75rem; }
        td.tend-lines-cell { min-width: 280px; }
        .tend-line-row { flex-wrap: wrap; }
        .tend-line-input { min-width: 160px; }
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
            <h1>CFB Tendencies & Results</h1>
            <p class="mb-0 mt-2" style="opacity:0.9;font-size:0.95rem;">
                Source of truth for <strong>/cfbplayoffs2026</strong> — G1 / G2 · 3 slots (line pairs 1+2, 3+4, 5+6 with break) + one result each.
            </p>
        </div>
    </div>

    @php
        $tendGroups = ['g1' => '#2a5a2a', 'g2' => '#2a2a8a'];
    @endphp

    <div class="tend-toolbar">
        <div class="tend-tabs" role="tablist" aria-label="Conference">
            <button type="button" role="tab" data-conf-tab="all"
                    aria-selected="true" class="tend-tab is-active">All</button>
            @foreach ($conferences as $conference)
                <button type="button" role="tab" data-conf-tab="{{ $conference['id'] }}"
                        aria-selected="false" class="tend-tab"
                        title="{{ $conference['label'] }}">{{ $conference['short'] ?? $conference['code'] }}</button>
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
                        <th class="section-divider" style="background:{{ $colour }};">{{ strtoupper($g) }} Tendencies &amp; Results</th>
                    @endforeach
                    <th rowspan="2">Actions</th>
                </tr>
                <tr>
                    <th>Qtr</th>
                    <th>Year</th>
                    @foreach (array_keys($tendGroups) as $g)
                        <th class="section-divider">3 slots (2 lines + result)</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($rows as $row)
                <tr data-team-id="{{ $row->team_id }}"
                    data-conference="{{ $row->conference_id ?? 'other' }}"
                    data-top24="{{ !empty($row->is_top24) ? '1' : '0' }}">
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
                    @foreach (['g1', 'g2'] as $g)
                        <td class="section-divider tend-lines-cell">
                            @foreach ([[1, 2, 1], [3, 4, 2], [5, 6, 3]] as [$lineA, $lineB, $resultN])
                                @php
                                    $fieldA = "tend_{$g}_line{$lineA}";
                                    $fieldB = "tend_{$g}_line{$lineB}";
                                    $resultField = "tend_{$g}_r{$resultN}";
                                    $current = $row->$resultField ?? '';
                                @endphp
                                <div class="tend-slot">
                                    <div class="tend-slot-lines">
                                        <div class="tend-slot-label">Slot {{ $resultN }}</div>
                                        <div class="tend-line-row">
                                            <span class="tend-line-no">{{ $lineA }}</span>
                                            <input type="text" class="stat-input tend-line-input"
                                                   name="{{ $fieldA }}" value="{{ $row->$fieldA ?? '' }}"
                                                   placeholder="Line {{ $lineA }}">
                                        </div>
                                        <div class="tend-line-row">
                                            <span class="tend-line-no">{{ $lineB }}</span>
                                            <input type="text" class="stat-input tend-line-input"
                                                   name="{{ $fieldB }}" value="{{ $row->$fieldB ?? '' }}"
                                                   placeholder="Line {{ $lineB }} (break under {{ $lineA }})">
                                        </div>
                                    </div>
                                    <div class="tend-slot-result">
                                        <select class="result-select" name="{{ $resultField }}" aria-label="Slot {{ $resultN }} result">
                                            @foreach (['' => '--', 'win' => 'Win', 'loss' => 'Loss', 'push' => 'Push'] as $value => $label)
                                                <option value="{{ $value }}" {{ $current == $value ? 'selected' : '' }}>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            @endforeach
                        </td>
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
(function () {
    const table = document.getElementById('tendTable');
    const search = document.getElementById('tendSearch');
    const shown = document.getElementById('tendShown');
    let activeConference = 'all';

    function applyFilters() {
        const q = (search.value || '').trim().toLowerCase();
        let visible = 0;

        table.querySelectorAll('tbody tr').forEach(row => {
            const conf = row.dataset.conference || 'other';
            const onTop24 = row.dataset.top24 === '1';
            const name = (row.querySelector('.tend-team-name')?.textContent
                || row.querySelector('.team-name-cell')?.textContent
                || '').toLowerCase();
            let confHit = true;
            if (activeConference === 'all') {
                confHit = true;
            } else if (activeConference === 'playoff') {
                confHit = onTop24;
            } else {
                confHit = conf === activeConference;
            }
            const nameHit = q === '' || name.includes(q);
            const hit = confHit && nameHit;
            row.classList.toggle('is-hidden', !hit);
            if (hit) { visible++; }
        });

        shown.textContent = visible;
    }

    document.querySelectorAll('.tend-tab').forEach(tab => {
        tab.addEventListener('click', () => {
            activeConference = tab.dataset.confTab || 'all';
            document.querySelectorAll('.tend-tab').forEach(t => {
                const on = t === tab;
                t.classList.toggle('is-active', on);
                t.setAttribute('aria-selected', on ? 'true' : 'false');
            });
            applyFilters();
        });
    });

    search.addEventListener('input', applyFilters);
    applyFilters();
})();

function saveTendRow(btn) {
    const row = btn.closest('tr');
    const teamId = row.dataset.teamId;
    const fields = ['tend_quarter', 'tend_results_year'];
    ['g1', 'g2'].forEach(g => {
        [1, 2, 3, 4, 5, 6].forEach(n => fields.push(`tend_${g}_line${n}`));
        [1, 2, 3].forEach(n => fields.push(`tend_${g}_r${n}`));
    });
    const data = { _token: '{{ csrf_token() }}', team_id: teamId };
    fields.forEach(f => {
        const el = row.querySelector('[name=' + f + ']');
        data[f] = el ? el.value : '';
    });

    btn.disabled = true;
    fetch('{{ route("cfbTendencies.update") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': data._token
        },
        body: JSON.stringify(data)
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Saved', timer: 1000, showConfirmButton: false });
        } else {
            Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: res.message || 'Save failed', timer: 3000, showConfirmButton: false });
        }
    })
    .catch(() => Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: 'Network error', timer: 3000, showConfirmButton: false }))
    .finally(() => { btn.disabled = false; });
}
</script>
@endsection
