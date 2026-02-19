@extends('auth.layouts')

@section('content')
<style>
    .page-header {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        color: #fff;
        padding: 1.75rem 0;
        margin-bottom: 2rem;
        border-radius: 0 0 24px 24px;
        box-shadow: 0 8px 32px rgba(0, 86, 179, 0.25);
    }
    .page-header h1 { font-weight: 700; font-size: 1.75rem; margin: 0; }
    .page-header .breadcrumb { background: transparent; padding: 0; margin: 0; font-size: 0.875rem; }
    .page-header .breadcrumb-item a { color: rgba(255,255,255,0.9); text-decoration: none; }
    .page-header .breadcrumb-item.active { color: #fff; }

    .script-panel {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        border: 1px solid #dee2e6;
        padding: 1.25rem 1.5rem;
        margin-bottom: 1.5rem;
    }
    .script-panel-title {
        font-weight: 600;
        font-size: 1rem;
        color: #212529;
        margin-bottom: 1rem;
        text-transform: uppercase;
        letter-spacing: 0.02em;
    }
    .script-option-btn {
        display: inline-block;
        padding: 0.5rem 1rem;
        margin: 0.25rem;
        font-size: 0.875rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: #212529;
        background: #fff;
        border: 1px solid #212529;
        border-radius: 8px;
        cursor: pointer;
        transition: border-color 0.2s, color 0.2s;
    }
    .script-option-btn:hover {
        border-color: #495057;
        color: #495057;
    }
    .script-option-btn.selected {
        border: 2px solid #dc3545;
        color: #dc3545;
        padding: calc(0.5rem - 1px) calc(1rem - 1px);
    }
    .script-options-wrap { display: flex; flex-wrap: wrap; gap: 0; align-items: center; }
</style>

<div class="page-header">
    <div class="container-fluid px-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('inmate-accounts.index') }}">Insidescore</a></li>
                <li class="breadcrumb-item active">Inmate Exchange</li>
            </ol>
        </nav>
        <h1><i class="bi bi-play-btn me-2"></i>Run A Script</h1>
    </div>
</div>

<section class="section">
    <div class="container-fluid px-4">
        <p class="text-muted mb-4">Select league and date, then generate the odds data as a text file (same data as on <a href="{{ url('/odds') }}" target="_blank">/odds</a>).</p>

        <form action="{{ route('inmate-exchange.preview') }}" method="POST" id="inmate-exchange-form">
            @csrf
            <input type="hidden" name="league" id="input-league" value="">

            <div class="row">
                <div class="col-lg-6">
                    <div class="script-panel">
                        <div class="script-panel-title">League</div>
                        <div class="script-options-wrap">
                            <button type="button" class="script-option-btn" data-group="league" data-value="ALL">All</button>
                            @foreach(['NFL', 'NBA', 'NCAAB', 'NCAAFB', 'MLB', 'NHL', 'CFL', 'WNBA', 'SOCCER', 'GOLF'] as $opt)
                                <button type="button" class="script-option-btn" data-group="league" data-value="{{ $opt }}">{{ $opt }}</button>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="script-panel">
                        <div class="script-panel-title">Date</div>
                        <div class="align-items-center">
                            <input type="date" class="form-control" id="run-date" name="date" value="{{ old('date', date('Y-m-d')) }}" style="max-width: 14rem;">
                        </div>
                    </div>
                </div>
            </div>

            <div class="script-panel">
                <div class="script-panel-title mb-3">Summary</div>
                <p class="text-muted mb-3" id="selection-summary">League: — | Date: {{ date('m/d/Y') }}</p>
                <button type="submit" class="btn btn-primary" id="btn-generate"><i class="bi bi-eye me-1"></i> Generate</button>
            </div>
        </form>

        @if(!empty(trim($generatedText ?? '')))
            <div class="script-panel mt-4">
                <div class="script-panel-title mb-3">Output</div>
                <div class="position-relative">
                    <pre id="inmate-exchange-output" class="bg-light border rounded p-3 mb-3 overflow-auto" style="max-height: 70vh; font-size: 0.8rem; white-space: pre;">{{ $generatedText }}</pre>
                    <button type="button" class="btn btn-sm btn-outline-secondary position-absolute top-0 end-0 m-2" id="btn-copy-output" title="Copy to clipboard" style="z-index: 5;">
                        <i class="bi bi-clipboard"></i> Copy
                    </button>
                </div>
                <form action="{{ route('inmate-exchange.generate') }}" method="POST" target="_blank">
                    @csrf
                    <input type="hidden" name="league" value="{{ $generatedLeague }}">
                    <input type="hidden" name="date" value="{{ $generatedDate }}">
                    <button type="submit" class="btn btn-success"><i class="bi bi-download me-1"></i> Download text file</button>
                </form>
            </div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script>
$(function() {
    var selected = { league: {!! json_encode($generatedLeague ?? '') !!} };
    if (selected.league) {
        $('.script-option-btn[data-group="league"][data-value="' + selected.league.replace(/"/g, '\\"') + '"]').addClass('selected');
        $('#input-league').val(selected.league);
    }

    $('.script-option-btn').on('click', function() {
        var group = $(this).data('group');
        var value = $(this).data('value');
        $('.script-option-btn[data-group="' + group + '"]').removeClass('selected');
        $(this).addClass('selected');
        selected[group] = value;
        $('#input-' + group).val(value);
        updateSummary();
    });

    $('#run-date').on('change', updateSummary);

    function updateSummary() {
        var league = selected.league || '—';
        var dateVal = $('#run-date').val();
        var dateStr = dateVal ? (new Date(dateVal + 'T00:00:00')).toLocaleDateString('en-US', { month: '2-digit', day: '2-digit', year: 'numeric' }) : '—';
        $('#selection-summary').text('League: ' + league + ' | Date: ' + dateStr);
    }

    $('#inmate-exchange-form').on('submit', function() {
        if (!selected.league) {
            alert('Please select a league.');
            return false;
        }
    });

    $('#btn-copy-output').on('click', function() {
        var pre = document.getElementById('inmate-exchange-output');
        if (!pre) return;
        var text = pre.textContent || pre.innerText;
        var btn = $('#btn-copy-output');
        navigator.clipboard.writeText(text).then(function() {
            btn.html('<i class="bi bi-clipboard-check"></i> Copied!');
            setTimeout(function() {
                btn.html('<i class="bi bi-clipboard"></i> Copy');
            }, 2000);
        }).catch(function() {
            alert('Copy failed.');
        });
    });

    updateSummary();
});
</script>
@endpush
