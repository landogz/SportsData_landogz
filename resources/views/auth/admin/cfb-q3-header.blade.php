@extends('auth.layouts')

@section('content')

<style>
    .page-header {
        background: linear-gradient(135deg, #b35c00 0%, #8a4500 100%);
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
    table.ats-table tbody tr:nth-child(even) { background: #f6f7f9; }
    table.ats-table tbody tr:hover { background: #eaf1f8; }
    table.ats-table td.team-name-cell { text-align: left; font-weight: 600; padding-left: 10px; }
    .stat-input {
        width: 70px; text-align: center; border: 1px solid #ccc; border-radius: 4px;
        padding: 5px 4px; font-size: 0.85rem;
    }
    .stat-input-sm {
        width: 50px;
    }
    /* Per-row save state. Holds its width so the table does not jump as the
       text changes between blank, Saving and Saved. */
    .row-status { display: inline-block; min-width: 62px; font-size: 0.75rem; font-weight: 700; }
    .row-status.is-saving { color: #6c757d; }
    .row-status.is-saved  { color: #1e7e34; }
    .row-status.is-error  { color: #c82333; }
    .stat-input.is-dirty { outline: 2px solid #ffc107; outline-offset: -2px; }
    th.section-divider { border-left: 2px solid #555; }
    td.section-divider { border-left: 2px solid #ddd; }
</style>

<div class="container-fluid">
    <div class="page-header">
        <div class="p-2">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('cbfgames.index') }}">Home</a></li>
                    <li class="breadcrumb-item active">CFB Qx Header</li>
                </ol>
            </nav>
            <h1>CFB Qx • ATS RESULTS Header</h1>
        </div>
    </div>

    <div class="ats-table-wrap">
        <table class="ats-table" id="q3Table">
            <thead>
                <tr>
                    <th>Team</th>
                    <th colspan="3" style="background:#8a4500;">Qx Info</th>
                    <th colspan="2" class="section-divider" style="background:#2a5a2a;">Home</th>
                    <th colspan="2" class="section-divider" style="background:#2a2a8a;">Away</th>
                    <th colspan="2" class="section-divider" style="background:#5a2a2a;">Favs</th>
                    <th colspan="2" class="section-divider" style="background:#555;">Dogs</th>
                    <th>Status</th>
                </tr>
                <tr>
                    <th></th>
                    <th>Quarter</th>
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
                    @php
                        // Absent on any environment where the q3_quarter
                        // migration has not run yet, so never touch it bare.
                        $rowQuarter = $row->q3_quarter ?? null;
                    @endphp
                    <td>
                        <select class="stat-input stat-input-sm q3-quarter" name="q3_quarter">
                            <option value="">--</option>
                            @foreach($quarterLabels as $q => $label)
                                <option value="{{ $q }}" {{ (string) ($rowQuarter ?? '') === (string) $q ? 'selected' : '' }}>Q{{ $q }}</option>
                            @endforeach
                        </select>
                    </td>
                    {{-- Derived from the quarter, never typed: free text produced
                         values like "Games8-199". --}}
                    <td><input type="text" class="stat-input q3-range" name="q3_game_range"
                               value="{{ $rowQuarter ? ($quarterLabels[$rowQuarter] ?? '') : ($row->q3_game_range ?? '') }}"
                               readonly tabindex="-1" style="background:#f1f2f4;color:#555;"></td>
                    <td><input type="text" class="stat-input stat-input-sm" name="q3_year" value="{{ $row->q3_year ?? '' }}" placeholder="2022"></td>
                    <td class="section-divider"><input type="number" class="stat-input stat-input-sm" name="q3_home_w" value="{{ $row->q3_home_w ?? 0 }}" min="0"></td>
                    <td><input type="number" class="stat-input stat-input-sm" name="q3_home_l" value="{{ $row->q3_home_l ?? 0 }}" min="0"></td>
                    <td class="section-divider"><input type="number" class="stat-input stat-input-sm" name="q3_away_w" value="{{ $row->q3_away_w ?? 0 }}" min="0"></td>
                    <td><input type="number" class="stat-input stat-input-sm" name="q3_away_l" value="{{ $row->q3_away_l ?? 0 }}" min="0"></td>
                    <td class="section-divider"><input type="number" class="stat-input stat-input-sm" name="q3_favs_w" value="{{ $row->q3_favs_w ?? 0 }}" min="0"></td>
                    <td><input type="number" class="stat-input stat-input-sm" name="q3_favs_l" value="{{ $row->q3_favs_l ?? 0 }}" min="0"></td>
                    <td class="section-divider"><input type="number" class="stat-input stat-input-sm" name="q3_dogs_w" value="{{ $row->q3_dogs_w ?? 0 }}" min="0"></td>
                    <td><input type="number" class="stat-input stat-input-sm" name="q3_dogs_l" value="{{ $row->q3_dogs_l ?? 0 }}" min="0"></td>
                    <td><span class="row-status" aria-live="polite"></span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
/* Quarter -> game range, straight from SeasonQuarters so the screen and the
   cards can never disagree. */
const Q_RANGES = @json($quarterLabels);

document.addEventListener('change', function (e) {
    const sel = e.target.closest('.q3-quarter');
    if (!sel) return;
    const range = sel.closest('tr').querySelector('.q3-range');
    if (range) { range.value = Q_RANGES[sel.value] || ''; }
});

const SAVE_URL = '{{ route("cfbQ3Header.update") }}';
const CSRF = '{{ csrf_token() }}';
const FIELDS = [
    'q3_quarter', 'q3_year',
    'q3_home_w', 'q3_home_l', 'q3_away_w', 'q3_away_l',
    'q3_favs_w', 'q3_favs_l', 'q3_dogs_w', 'q3_dogs_l',
];

(function () {
    const table = document.getElementById('q3Table');
    if (! table) { return; }

    // A row saves itself once you leave a field you changed. Firing on every
    // keystroke would put a request behind each digit, and tabbing along a row
    // would send one per cell, so edits settle for a moment first and the row
    // goes up whole. The settle also lets the quarter dropdown fill in the
    // game range before the row is read.
    const SETTLE_MS = 600;
    const pending = new WeakMap();

    function status(row, text, state) {
        const cell = row.querySelector('.row-status');
        if (! cell) { return; }
        cell.textContent = text;
        cell.className = 'row-status' + (state ? ' is-' + state : '');
    }

    function save(row) {
        const payload = { _token: CSRF, team_id: row.dataset.teamId };
        FIELDS.forEach(function (name) {
            const el = row.querySelector('[name=' + name + ']');
            payload[name] = el ? el.value : '';
        });

        status(row, 'Saving…', 'saving');

        fetch(SAVE_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': CSRF
            },
            body: JSON.stringify(payload)
        })
        .then(r => r.json().then(data => ({ ok: r.ok, data })))
        .then(({ ok, data }) => {
            if (ok && data.success) {
                row.querySelectorAll('.is-dirty').forEach(i => i.classList.remove('is-dirty'));
                status(row, 'Saved', 'saved');
                setTimeout(() => status(row, '', null), 2000);
            } else {
                // A rejected value stays on screen so it can be corrected.
                status(row, data.message || 'Not saved', 'error');
            }
        })
        .catch(() => status(row, 'Not saved', 'error'));
    }

    function queue(row) {
        clearTimeout(pending.get(row));
        pending.set(row, setTimeout(() => save(row), SETTLE_MS));
    }

    table.addEventListener('input', e => {
        const el = e.target.closest('[name]');
        if (el) { el.classList.add('is-dirty'); }
    });

    table.addEventListener('change', e => {
        const el = e.target.closest('[name]');
        if (el) { queue(el.closest('tr')); }
    });

    // Leaving the page with an edit still settling would lose it.
    window.addEventListener('beforeunload', () => {
        table.querySelectorAll('tr[data-team-id]').forEach(row => {
            if (pending.has(row)) {
                clearTimeout(pending.get(row));
                save(row);
            }
        });
    });
})();
</script>
@endsection
