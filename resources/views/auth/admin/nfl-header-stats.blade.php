@extends('auth.layouts')

@section('content')

<style>
    .page-header {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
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
                    <li class="breadcrumb-item active">NFL Team Header Stats</li>
                </ol>
            </nav>
            <h1>NFL NFL Team Header Stats (Rush / Pass / YPR / Record / Rank)</h1>
        </div>
    </div>

    <div class="ats-table-wrap">
        <table class="ats-table" id="headerStatsTable">
            <thead>
                <tr>
                    <th>Team</th>
                    <th colspan="3" style="background:#2a5a2a;">Offense</th>
                    <th colspan="3" class="section-divider" style="background:#5a2a2a;">Defense</th>
                    <th colspan="3" class="section-divider" style="background:#2a2a5a;">Season</th>
                    <th>Status</th>
                </tr>
                <tr>
                    <th></th>
                    <th>RUSH</th>
                    <th>OYPR</th>
                    <th>PASS</th>
                    <th class="section-divider">RUSH</th>
                    <th>DYPR</th>
                    <th>PASS</th>
                    <th class="section-divider">Wins</th>
                    <th>Losses</th>
                    <th>Rank</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($rows as $row)
                <tr data-team-id="{{ $row->team_id }}">
                    <td class="team-name-cell">
                        {{ $row->team_name ?? ('Team ' . $row->team_id) }}
                    </td>
                    <td>
                        <input type="number" min="0" class="stat-input" data-field="rush_off" value="{{ $row->rush_off ?? '' }}">
                    </td>
                    <td>
                        <input type="number" min="0" step="0.1" class="stat-input" data-field="oypr" value="{{ $row->oypr ?? '' }}">
                    </td>
                    <td>
                        <input type="number" min="0" class="stat-input" data-field="pass_off" value="{{ $row->pass_off ?? '' }}">
                    </td>
                    <td class="section-divider">
                        <input type="number" min="0" class="stat-input" data-field="rush_def" value="{{ $row->rush_def ?? '' }}">
                    </td>
                    <td>
                        <input type="number" min="0" step="0.1" class="stat-input" data-field="dypr" value="{{ $row->dypr ?? '' }}">
                    </td>
                    <td>
                        <input type="number" min="0" class="stat-input" data-field="pass_def" value="{{ $row->pass_def ?? '' }}">
                    </td>
                    <td class="section-divider">
                        <input type="number" min="0" class="stat-input" data-field="wins" value="{{ $row->wins ?? 0 }}">
                    </td>
                    <td>
                        <input type="number" min="0" class="stat-input" data-field="losses" value="{{ $row->losses ?? 0 }}">
                    </td>
                    <td>
                        <input type="number" min="0" class="stat-input" data-field="ranking" value="{{ $row->ranking ?? '' }}">
                    </td>
                    <td><span class="row-status" aria-live="polite"></span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
(function () {
    const table = document.getElementById('headerStatsTable');
    if (! table) { return; }

    const url = "{{ route('nflHeaderStats.update') }}";
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // A row saves itself once you leave a field you changed. Firing on every
    // keystroke would put a request behind each digit, and tabbing along a row
    // would send one per cell, so edits settle for a moment first and the row
    // goes up whole.
    const SETTLE_MS = 600;
    const pending = new WeakMap();

    function status(row, text, state) {
        const cell = row.querySelector('.row-status');
        if (! cell) { return; }
        cell.textContent = text;
        cell.className = 'row-status' + (state ? ' is-' + state : '');
    }

    function save(row) {
        const payload = { team_id: Number(row.dataset.teamId) };
        row.querySelectorAll('input[data-field]').forEach(input => {
            // An empty box means "no value", not zero - Rank is usually blank.
            payload[input.dataset.field] = input.value === '' ? null : input.value;
        });

        status(row, 'Saving…', 'saving');

        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token,
                'X-Requested-With': 'XMLHttpRequest'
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
        const input = e.target.closest('[data-field]');
        if (input) { input.classList.add('is-dirty'); }
    });

    table.addEventListener('change', e => {
        const input = e.target.closest('[data-field]');
        if (input) { queue(input.closest('tr')); }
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
