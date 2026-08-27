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
        overflow-x: auto;
        padding: 1rem;
    }
    table.ats-table { width: 100%; border-collapse: collapse; font-size: 0.82rem; white-space: nowrap; }
    table.ats-table thead th {
        background: #1a1a2e; color: #fff; padding: 8px 6px; text-align: center;
        position: sticky; top: 0;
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
    .mode-empty { opacity: 0.35; }
    .manual-badge {
        background: #ffc107; color: #000; border-radius: 4px; font-size: 0.65rem;
        padding: 1px 5px; margin-left: 4px; font-weight: 700;
    }
    .btn-save-row { padding: 2px 8px; font-size: 0.75rem; }
</style>

<div class="container-fluid">
    <div class="page-header">
        <div class="p-2">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('nflgames.index') }}">Home</a></li>
                    <li class="breadcrumb-item active">NFL ATS Results vs Division Foes</li>
                </ol>
            </nav>
            @php
                $mode = $mode ?? 'ats';
                $suMode = $mode === 'su';
                $ouMode = $mode === 'ou';
                $titles = [
                    'ats' => 'NFL ATS Results vs Division Foes',
                    'su'  => 'NFL SU Results vs Division Foes',
                    'ou'  => 'NFL OU Results vs Division Foes',
                ];
                $tabs = [
                    'ats' => ['label' => 'ATS', 'route' => 'nflAtsResults.divIndex'],
                    'su'  => ['label' => 'SU',  'route' => 'nflSuResults.divIndex'],
                    'ou'  => ['label' => 'OU',  'route' => 'nflOuResults.divIndex'],
                ];
            @endphp
            <h1>{{ $titles[$mode] }}</h1>
            <div class="mode-tabs">
                @foreach($tabs as $key => $tab)
                    <a href="{{ route($tab['route']) }}"
                       class="mode-tab {{ $mode === $key ? 'active' : '' }}">{{ $tab['label'] }}</a>
                @endforeach
            </div>
            @if($suMode)
                <p class="mode-note">
                    Won and lost on the scoreline, not against the spread. Read-only &mdash;
                    these are counted from the games each time the page loads.
                </p>
            @elseif($ouMode)
                <p class="mode-note">Over/under splits are not counted yet.</p>
            @endif
        </div>
    </div>

    <div class="ats-table-wrap">
        <table class="ats-table" id="atsDivResultsTable">
            <thead>
                <tr>
                    <th>Team</th>
                    <th>Division</th>
                    <th>Home</th>
                    <th>H Fav</th>
                    <th>H Dog</th>
                    <th>H vRvg</th>
                    <th>Away</th>
                    <th>A Fav</th>
                    <th>A Dog</th>
                    <th>AwRvg</th>
                    <th>Hm off Away</th>
                    <th>Aw off Home</th>
                    <th>2nd BB Home</th>
                    <th>2nd BB Away</th>
                    @if($mode === 'ats')<th>Actions</th>@endif
                </tr>
            </thead>
            <tbody>
                @foreach($rows as $row)
                <tr data-team-id="{{ $row->team_id }}">
                    <td class="team-name-cell">
                        {{ $row->team_name ?? ('Team ' . $row->team_id) }}
                    </td>
                    <td>
                        @if($mode === 'ats')
                            <input type="text" class="ats-input" style="width:80px;" data-field="conference" value="{{ $row->conference ?? '' }}">
                        @else
                            {{ $row->conference ?? '' }}
                        @endif
                    </td>
                    @foreach(['home','hfav','hdog','hrvng','away','afav','adog','arvng','hmoffaway','awoffhome','bbhome','bbaway'] as $cat)
                    <td>
                        @if($ouMode)
                            <span class="mode-empty">&mdash;</span>
                        @elseif($suMode)
                            {{ $row->{'conf_'.$cat.'_w'} ?? 0 }} - {{ $row->{'conf_'.$cat.'_l'} ?? 0 }}
                        @else
                        <span class="ats-pair">
                            <input type="number" min="0" class="ats-input" data-field="conf_{{ $cat }}_w" value="{{ $row->{'conf_'.$cat.'_w'} ?? 0 }}">
                            -
                            <input type="number" min="0" class="ats-input" data-field="conf_{{ $cat }}_l" value="{{ $row->{'conf_'.$cat.'_l'} ?? 0 }}">
                        </span>
                        @endif
                    </td>
                    @endforeach
                    @if($mode === 'ats')
                    <td>
                        <button type="button" class="btn btn-sm btn-primary btn-save-row" onclick="saveAts(this, '{{ route('nflAtsResults.divUpdate') }}', {{ $row->team_id }})">Save</button>
                    </td>
                    @endif
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function saveAts(button, url, teamId) {
    const row = button.closest('tr');
    const payload = { team_id: teamId };
    row.querySelectorAll('input[data-field]').forEach(input => {
        payload[input.dataset.field] = input.value;
    });

    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify(payload)
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            Swal.fire({ icon: 'success', title: 'Saved', text: data.message, timer: 1500, showConfirmButton: false })
                .then(() => window.location.reload());
        } else {
            Swal.fire({ icon: 'error', title: 'Error', text: data.message || 'Failed to save.' });
        }
    })
    .catch(() => {
        Swal.fire({ icon: 'error', title: 'Error', text: 'An unexpected error occurred.' });
    });
}
</script>
@endsection
