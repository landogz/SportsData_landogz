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
    table.ats-table td.team-name-cell { text-align: left; font-weight: 600; padding-left: 10px; }
    .ats-input {
        width: 34px; text-align: center; border: 1px solid #ccc; border-radius: 3px;
        padding: 2px 1px; font-size: 0.8rem;
    }
    .ats-pair { display: inline-flex; align-items: center; gap: 2px; }
    .manual-badge {
        background: #ffc107; color: #000; border-radius: 4px; font-size: 0.65rem;
        padding: 1px 5px; margin-left: 4px; font-weight: 700;
    }
    .btn-save-row { padding: 2px 8px; font-size: 0.75rem; }
    .btn-reset-row { padding: 2px 8px; font-size: 0.75rem; }
</style>

<div class="container-fluid">
    <div class="page-header">
        <div class="p-2">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('cbfgames.index') }}">Home</a></li>
                    <li class="breadcrumb-item active">ATS Results vs All Foes</li>
                </ol>
            </nav>
            <h1>ATS Results vs All Foes</h1>
        </div>
    </div>

    <div class="ats-table-wrap">
        <h5 class="mb-3">ATS Results vs All Foes</h5>
        <table class="ats-table" id="atsResultsTable">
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
                    <th>AwRvg</th>
                    <th>Off Win</th>
                    <th>Off Loss</th>
                    <th>Foe off Win</th>
                    <th>Foe off Loss</th>
                    <th>Hm off Away</th>
                    <th>Aw off Home</th>
                    <th>2nd BB Home</th>
                    <th>2nd BB Away</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rows as $row)
                <tr data-team-id="{{ $row->team_id }}">
                    <td class="team-name-cell">
                        {{ $row->team_name ?? ('Team ' . $row->team_id) }}
                        @if($row->is_manual)
                            <span class="manual-badge">MANUAL</span>
                        @endif
                    </td>
                    @foreach(['home','hfav','hdog','hrvng','away','afav','adog','arvng','offwin','offloss','foeoffwin','foeoffloss','hmoffaway','awoffhome','bbhome','bbaway'] as $cat)
                    <td>
                        <span class="ats-pair">
                            <input type="number" min="0" class="ats-input" data-field="{{ $cat }}_w" value="{{ $row->{$cat.'_w'} }}">
                            -
                            <input type="number" min="0" class="ats-input" data-field="{{ $cat }}_l" value="{{ $row->{$cat.'_l'} }}">
                        </span>
                    </td>
                    @endforeach
                    <td>
                        <button type="button" class="btn btn-sm btn-primary btn-save-row" onclick="saveAts(this, '{{ route('cfbAtsResults.update') }}', {{ $row->team_id }})">Save</button>
                        @if($row->is_manual)
                        <button type="button" class="btn btn-sm btn-secondary btn-reset-row" onclick="resetAtsRow({{ $row->team_id }})">Auto</button>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="ats-table-wrap mt-4" id="conf-foes-section">
        <h5 class="mb-3">ATS Results vs {Conference} Foes</h5>
        <table class="ats-table" id="atsConfResultsTable">
            <thead>
                <tr>
                    <th>Team</th>
                    <th>Conference</th>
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
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rows as $row)
                <tr data-team-id="{{ $row->team_id }}">
                    <td class="team-name-cell">
                        {{ $row->team_name ?? ('Team ' . $row->team_id) }}
                        @if($row->is_manual)
                            <span class="manual-badge">MANUAL</span>
                        @endif
                    </td>
                    <td>
                        <input type="text" class="ats-input" style="width:80px;" data-field="conference" value="{{ $row->conference }}">
                    </td>
                    @foreach(['home','hfav','hdog','hrvng','away','afav','adog','arvng','hmoffaway','awoffhome','bbhome','bbaway'] as $cat)
                    <td>
                        <span class="ats-pair">
                            <input type="number" min="0" class="ats-input" data-field="conf_{{ $cat }}_w" value="{{ $row->{'conf_'.$cat.'_w'} }}">
                            -
                            <input type="number" min="0" class="ats-input" data-field="conf_{{ $cat }}_l" value="{{ $row->{'conf_'.$cat.'_l'} }}">
                        </span>
                    </td>
                    @endforeach
                    <td>
                        <button type="button" class="btn btn-sm btn-primary btn-save-row" onclick="saveAts(this, '{{ route('cfbAtsResults.confUpdate') }}', {{ $row->team_id }})">Save</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="ats-table-wrap mt-4" id="playoff-teams-section">
        <h5 class="mb-3">vs CFB Playoff Teams 2014</h5>
        <table class="ats-table" id="atsPlayoffResultsTable">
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
                    <th>AwRvg</th>
                    <th>Off Win</th>
                    <th>Off Loss</th>
                    <th>vs Conf</th>
                    <th>Non Conf</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rows as $row)
                <tr data-team-id="{{ $row->team_id }}">
                    <td class="team-name-cell">
                        {{ $row->team_name ?? ('Team ' . $row->team_id) }}
                        @if($row->is_manual)
                            <span class="manual-badge">MANUAL</span>
                        @endif
                    </td>
                    @foreach(['home','hfav','hdog','hrvng','away','afav','adog','arvng','offwin','offloss','vsconf','nonconf'] as $cat)
                    <td>
                        <span class="ats-pair">
                            <input type="number" min="0" class="ats-input" data-field="playoff_{{ $cat }}_w" value="{{ $row->{'playoff_'.$cat.'_w'} }}">
                            -
                            <input type="number" min="0" class="ats-input" data-field="playoff_{{ $cat }}_l" value="{{ $row->{'playoff_'.$cat.'_l'} }}">
                        </span>
                    </td>
                    @endforeach
                    <td>
                        <button type="button" class="btn btn-sm btn-primary btn-save-row" onclick="saveAts(this, '{{ route('cfbAtsResults.playoffUpdate') }}', {{ $row->team_id }})">Save</button>
                    </td>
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

function resetAtsRow(teamId) {
    Swal.fire({
        title: 'Revert to automated computation?',
        text: 'This team will be recomputed automatically on the next sync run.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, revert'
    }).then(result => {
        if (!result.isConfirmed) return;

        fetch("{{ route('cfbAtsResults.resetToAuto') }}", {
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
