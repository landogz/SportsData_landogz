@extends('auth.layouts')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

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
        /* The sticky header needs a scroll container to stick inside. With only
           overflow-x set, overflow-y computed to auto but the wrapper had no
           height, so the page scrolled instead and top:0 never engaged. */
        overflow: auto;
        max-height: calc(100vh - 210px);
        padding: 1rem;
    }
    table.ats-table { width: 100%; border-collapse: collapse; font-size: 0.82rem; white-space: nowrap; }
    table.ats-table thead th {
        background: #1a1a2e; color: #fff; padding: 8px 6px; text-align: center;
        position: sticky; top: 0; z-index: 3;
    }
    table.ats-table td { padding: 4px 3px; text-align: center; border-bottom: 1px solid #eee; }
    table.ats-table tbody tr:nth-child(even) { background: #f6f7f9; }
    table.ats-table tbody tr:hover { background: #eaf1f8; }
    table.ats-table td.team-name-cell { text-align: left; font-weight: 600; padding-left: 10px; }
    .ats-input {
        width: 38px; text-align: center; border: 1px solid #ccc; border-radius: 3px;
        padding: 3px 2px; font-size: 0.8rem;
    }
    .ats-pair { display: inline-flex; align-items: center; gap: 2px; }
    .manual-badge {
        background: #ffc107; color: #000; border-radius: 4px; font-size: 0.65rem;
        padding: 1px 5px; margin-left: 4px; font-weight: 700;
    }
    .btn-save-row { padding: 2px 8px; font-size: 0.75rem; }
    .btn-reset-row { padding: 2px 8px; font-size: 0.75rem; }
    /* ATS / SU / OU switcher, sat in the dark page banner */
    .mode-tabs { display: flex; gap: 6px; margin-top: 10px; }
    .mode-tab {
        display: inline-block; padding: 5px 18px; border-radius: 4px;
        font-size: 0.8rem; font-weight: 700; letter-spacing: 0.03em;
        text-decoration: none; color: #fff;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.25);
        transition: background 0.15s ease;
    }
    .mode-tab:hover { background: rgba(255, 255, 255, 0.22); color: #fff; text-decoration: none; }
    .mode-tab.active { background: #fff; color: #12263f; border-color: #fff; }
    .mode-note { margin: 8px 0 0; font-size: 0.85rem; opacity: 0.85; }
    /* Per-row save state. Holds its width so the table does not jump as the
       text changes between blank, Saving and Saved. */
    .row-status {
        display: inline-block; min-width: 62px;
        font-size: 0.75rem; font-weight: 700;
    }
    .row-status.is-saving { color: #6c757d; }
    .row-status.is-saved  { color: #1e7e34; }
    .row-status.is-error  { color: #c82333; font-weight: 700; }
    .ats-input.is-dirty { outline: 2px solid #ffc107; outline-offset: -2px; }
</style>

<div class="container-fluid">
    <div class="page-header">
        <div class="p-2">
            @php
                $mode = $mode ?? 'ats';
                $suMode = $mode === 'su';
                $ouMode = $mode === 'ou';
                $titles = [
                    'ats' => 'NFL ATS Results vs All Foes',
                    'su'  => 'NFL SU Results vs All Foes',
                    'ou'  => 'NFL OU Results vs All Foes',
                ];
                $tabs = [
                    'ats' => ['label' => 'ATS', 'route' => 'nflAtsResults'],
                    'su'  => ['label' => 'SU',  'route' => 'nflSuResults'],
                    'ou'  => ['label' => 'OU',  'route' => 'nflOuResults'],
                ];
                $prefixes = ['ats' => '', 'su' => 'su_', 'ou' => 'ou_'];
                $prefix = $prefixes[$mode];
                $saveRoutes = [
                    'ats' => 'nflAtsResults.update',
                    'su'  => 'nflSuResults.update',
                    'ou'  => 'nflOuResults.update',
                ];
            @endphp
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('nflgames.index') }}">Home</a></li>
                    <li class="breadcrumb-item active">{{ $titles[$mode] }}</li>
                </ol>
            </nav>
            <h1>{{ $titles[$mode] }}</h1>
            <div class="mode-tabs">
                @foreach($tabs as $key => $tab)
                    <a href="{{ route($tab['route']) }}"
                       class="mode-tab {{ $mode === $key ? 'active' : '' }}">{{ $tab['label'] }}</a>
                @endforeach
            </div>
            @if($suMode)
                <p class="mode-note">Won and lost on the scoreline, not against the spread.</p>
            @elseif($ouMode)
                <p class="mode-note">Overs and unders against the posted total. A push counts in neither.</p>
            @endif
        </div>
    </div>

    <div class="ats-table-wrap">
        <table class="ats-table" id="atsResultsTable"
               data-save-url="{{ route($saveRoutes[$mode]) }}">
            <thead>
                <tr>
                    <th>Team</th>
                    <th>Home</th>
                    <th>H Fav</th>
                    <th>H Dog</th>
                    <th>H vRvg</th>
                    <th>Away</th>
                    <th>A Fav</th>
                    <th>A Dog</th>
                    <th>N Fav</th>
                    <th>N Dog</th>
                    <th>AwRvg</th>
                    <th>Off Win</th>
                    <th>Off Loss</th>
                    <th>Foe off Win</th>
                    <th>Foe off Loss</th>
                    <th>Hm off Away</th>
                    <th>Aw off Home</th>
                    <th>2nd BB Home</th>
                    <th>2nd BB Away</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rows as $row)
                <tr data-team-id="{{ $row->team_id }}">
                    <td class="team-name-cell">
                        {{ $row->team_name ?? ('Team ' . $row->team_id) }}
                    </td>
                    @foreach(['home','hfav','hdog','hrvng','away','afav','adog','nfav','ndog','arvng','offwin','offloss','foeoffwin','foeoffloss','hmoffaway','awoffhome','bbhome','bbaway'] as $cat)
                    <td>
                        <span class="ats-pair">
                            <input type="number" min="0" class="ats-input" data-field="{{ $prefix }}{{ $cat }}_w" value="{{ $row->{$prefix.$cat.'_w'} ?? 0 }}">
                            -
                            <input type="number" min="0" class="ats-input" data-field="{{ $prefix }}{{ $cat }}_l" value="{{ $row->{$prefix.$cat.'_l'} ?? 0 }}">
                        </span>
                    </td>
                    @endforeach
                    <td>
                        <span class="row-status" aria-live="polite"></span>
                        @if($row->is_manual)
                        <button type="button" class="btn btn-sm btn-secondary btn-reset-row" onclick="resetAtsRow({{ $row->team_id }})">Auto</button>
                        @endif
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
    const table = document.getElementById('atsResultsTable');
    if (! table) { return; }

    const url = table.dataset.saveUrl;
    if (! url) { return; }   // OU has nothing to save

    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // A row saves itself once you leave a field you changed. Firing on every
    // keystroke would put a request behind each digit, and tabbing along a row
    // would send one per cell, so edits settle for a moment first and the row
    // goes up as a whole - which is what the endpoint validates anyway.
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
        row.querySelectorAll('[data-field]').forEach(input => {
            payload[input.dataset.field] = input.value;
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
                // A rejected value stays on screen so it can be corrected,
                // rather than being silently dropped.
                status(row, data.message || 'Not saved', 'error');
            }
        })
        .catch(() => status(row, 'Not saved', 'error'));
    }

    function queue(row) {
        clearTimeout(pending.get(row));
        pending.set(row, setTimeout(() => save(row), SETTLE_MS));
    }

    // Mark a field as unsaved the moment it is touched, so an edit that is
    // still settling is visibly not yet stored.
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

<script>
function resetAtsRow(teamId) {
    Swal.fire({
        title: 'Revert to automated computation?',
        text: 'This team will be recomputed automatically on the next sync run.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, revert'
    }).then(result => {
        if (!result.isConfirmed) return;

        fetch("{{ route('nflAtsResults.resetToAuto') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ team_id: teamId })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                window.location.reload();
            } else {
                Swal.fire({ icon: 'error', title: 'Error', text: data.message || 'Failed to revert.' });
            }
        });
    });
}
</script>
@endsection
