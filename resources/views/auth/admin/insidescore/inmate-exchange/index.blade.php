@extends('auth.layouts')

@section('content')
<style>
    .ie-page-header {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 50%, #020617 100%);
        color: #fff;
        padding: 2.35rem 0 2.6rem;
        margin-bottom: 1.5rem;
        border-radius: 0 0 20px 20px;
        box-shadow: 0 10px 40px rgba(15, 23, 42, 0.4);
        border-left: 5px solid #ea580c;
    }
    .ie-page-header .breadcrumb { background: transparent; padding: 0; margin: 0; font-size: 0.75rem; }
    .ie-page-header .breadcrumb-item a { color: rgba(255,255,255,0.85); text-decoration: none; }
    .ie-page-header .breadcrumb-item.active { color: rgba(255,255,255,0.95); }
    .ie-page-header h1 {
        font-weight: 700;
        font-size: 1.65rem;
        margin: 0;
        margin-top: 0.85rem;
        letter-spacing: -0.02em;
    }

    .ie-row-cards { margin-bottom: 26px; }
    .ie-card {
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 2px 14px rgba(0,0,0,0.06), 0 1px 3px rgba(0,0,0,0.04);
        border: 1px solid #e5e7eb;
        padding: 1.5rem 1.75rem;
        margin-bottom: 1.5rem;
    }
    .ie-card-title {
        font-weight: 600;
        font-size: 0.8125rem;
        color: #475569;
        margin-bottom: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
    }
    .script-option-btn {
        display: inline-block;
        padding: 0.6rem 1.15rem;
        margin: 0.25rem;
        font-size: 0.8125rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #475569;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        cursor: pointer;
        transition: background 0.2s, border-color 0.2s, color 0.2s, box-shadow 0.2s;
    }
    .script-option-btn:hover:not(.selected) {
        background: #e2e8f0;
        border-color: #cbd5e1;
        color: #334155;
        box-shadow: 0 1px 3px rgba(0,0,0,0.06);
    }
    .script-option-btn.selected {
        background: #0f172a;
        border-color: #0f172a;
        color: #fff;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.25);
    }
    .script-options-wrap { display: flex; flex-wrap: wrap; gap: 0; align-items: center; }
    .ie-league-group { margin-bottom: 1.1rem; }
    .ie-league-group:last-child { margin-bottom: 0; }
    .ie-league-group-label {
        font-size: 0.875rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #475569;
        margin-bottom: 0.5rem;
    }
    .ie-date-card .ie-card-title { margin-bottom: 0.5rem; }
    .ie-date-card .ie-date-hint {
        font-size: 0.8125rem;
        color: #64748b;
        margin-bottom: 0.75rem;
    }
    .ie-date-input-wrap {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.85rem 1.25rem;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        width: 100%;
        min-height: 3.25rem;
    }
    .ie-date-input-wrap input[type="date"] {
        border: none;
        background: transparent;
        font-size: 1.125rem;
        font-weight: 500;
        color: #1e293b;
        padding: 0;
        flex: 1;
        min-width: 0;
    }
    .ie-date-input-wrap input[type="date"]:focus { outline: none; }
    .ie-date-input-wrap .bi-calendar3 { color: #64748b; font-size: 1.35rem; flex-shrink: 0; }
    .ie-date-quick-wrap {
        margin-top: 0.65rem;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.35rem;
    }
    .ie-btn-quick-date {
        padding: 0.4rem 0.75rem;
        font-size: 0.8125rem;
        font-weight: 500;
        color: #475569;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        cursor: pointer;
        transition: background 0.2s, border-color 0.2s;
    }
    .ie-btn-quick-date:hover { background: #e2e8f0; border-color: #cbd5e1; color: #334155; }
    .ie-btn-quick-date.active {
        background: #fff7ed;
        border-color: #ea580c;
        color: #c2410c;
    }
    .ie-btn-quick-date.active:hover { background: #ffedd5; border-color: #ea580c; color: #9a3412; }
    .ie-date-quick-sep {
        color: #cbd5e1;
        font-size: 0.5rem;
        line-height: 1;
        user-select: none;
    }
    .ie-summary-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }
    .ie-chip { display: inline-flex; align-items: center; padding: 0.5rem 1rem; font-size: 0.875rem; font-weight: 500; border-radius: 9999px; overflow: hidden; }
    .ie-chip strong { margin-right: 0.4rem; font-weight: 600; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.04em; }
    .ie-chip-league { background: #fff7ed; color: #9a3412; border: 1px solid #fed7aa; }
    .ie-chip-league strong { color: #c2410c; }
    .ie-chip-date { background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; }
    .ie-chip-date strong { color: #2563eb; }
    .ie-btn-generate {
        padding: 0.75rem 1.75rem;
        min-height: 44px;
        font-size: 1rem;
        font-weight: 600;
        border-radius: 12px;
        background: #ea580c;
        border: 1px solid #ea580c;
        color: #fff;
        box-shadow: 0 4px 14px rgba(234, 88, 12, 0.35);
        transition: transform 0.15s, box-shadow 0.2s, background 0.2s, border-color 0.2s;
    }
    .ie-btn-generate:hover { background: #c2410c; border-color: #c2410c; color: #fff; transform: translateY(-1px); box-shadow: 0 6px 20px rgba(234, 88, 12, 0.4); }
    .ie-swoop-wrap {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin: 0;
    }
    .ie-btn-swoop {
        min-height: 44px;
        min-width: 44px;
        padding: 0.75rem 1.25rem;
        font-size: 0.9375rem;
        font-weight: 600;
        border-radius: 12px;
        background: #0f172a;
        border: 1px solid #0f172a;
        color: #fff;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.25);
    }
    .ie-btn-swoop:hover { background: #1e293b; border-color: #1e293b; color: #fff; }
    @media (max-width: 767px) {
        .ie-btn-generate, .ie-btn-swoop { width: 100%; }
    }
    .ie-output-card-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 0.75rem;
    }
    .ie-output-card-header .ie-card-title { margin-bottom: 0; }
    .ie-output-actions { display: flex; gap: 0.5rem; flex-shrink: 0; }
    .ie-output-actions .btn { font-weight: 600; padding: 0.5rem 1rem; }
    .ie-output-card { border-top: 3px solid #ea580c; }
    .ie-output-pre {
        max-height: 70vh;
        font-size: 0.95rem;
        line-height: 1.5;
        white-space: pre;
        font-family: ui-monospace, SFMono-Regular, "SF Mono", Menlo, Consolas, monospace;
        background: #0d1117;
        color: #e6edf3;
        border: 1px solid #30363d;
        border-radius: 12px;
        padding: 1.25rem 1.5rem;
        margin: 0;
        overflow: auto;
    }
    .ie-output-pre .ie-output-line { display: block; }
    .ie-output-pre .ie-output-header-line { font-weight: 600; color: #8b949e; }
    .ie-wnba-sync-wrap {
        margin-top: 1rem;
        padding: 0.85rem 1rem;
        background: #fff7ed;
        border: 1px solid #fed7aa;
        border-radius: 10px;
        display: none;
    }
    .ie-wnba-sync-wrap.is-visible { display: block; }
    .ie-wnba-sync-wrap .form-check-label { font-size: 0.9rem; color: #9a3412; }
    .ie-espn-wrap {
        margin-top: 1rem;
        padding: 0.85rem 1rem;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 10px;
    }
    .ie-espn-wrap .form-check { display: flex; align-items: flex-start; gap: 0.65rem; min-height: 44px; margin: 0; padding-left: 0; }
    .ie-espn-wrap .form-check-input { float: none; flex: 0 0 auto; margin: 0.2rem 0 0; width: 2.5rem; height: 1.35rem; cursor: pointer; }
    .ie-espn-wrap .form-check-label { font-size: 0.9rem; font-weight: 600; color: #166534; cursor: pointer; min-width: 0; }
    .ie-espn-wrap .ie-espn-hint { display: block; margin-top: 0.15rem; font-size: 0.78rem; font-weight: 500; color: #4b7a5a; }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />

<div class="admin-page-header ie-page-header">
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
        <form action="{{ route('inmate-exchange.preview') }}" method="POST" id="inmate-exchange-form">
            @csrf
            <div id="input-leagues-container"></div>
            <input type="hidden" name="swoop" id="ie-swoop" value="">

            <div class="row g-4 align-items-stretch ie-row-cards">
                <div class="col-lg-8">
                    <div class="ie-card h-100">
                        <div class="ie-card-title">League</div>
                        <p class="ie-date-hint mb-2">Select one or more leagues to include (click to toggle).</p>
                        <div class="script-options-wrap">
                            <div class="ie-league-group w-100">
                                <div class="ie-league-group-label">NFL</div>
                                <div class="ie-swoop-wrap">
                                    <button type="submit" class="btn ie-btn-swoop" id="btn-nfl-weekly" data-swoop="nfl-weekly">Weekly Update</button>
                                </div>
                            </div>
                            <div class="ie-league-group w-100">
                                <div class="ie-league-group-label">CFB</div>
                                <div class="ie-swoop-wrap">
                                    <button type="submit" class="btn ie-btn-swoop" id="btn-cfb-weekly" data-swoop="weekly">Weekly Update</button>
                                    <button type="submit" class="btn ie-btn-swoop" id="btn-cfb-bowl" data-swoop="bowl">Bowl Update</button>
                                </div>
                            </div>
                            <div class="ie-league-group w-100">
                                <div class="ie-league-group-label">All</div>
                                <button type="button" class="script-option-btn" id="league-btn-all" data-value="ALL">All</button>
                            </div>
                            <div class="ie-league-group w-100">
                                <div class="ie-league-group-label">Major</div>
                                @foreach(['NFL', 'NBA', 'MLB', 'NHL'] as $opt)
                                    <button type="button" class="script-option-btn league-btn" data-value="{{ $opt }}">{{ $opt }}</button>
                                @endforeach
                            </div>
                            <div class="ie-league-group w-100">
                                <div class="ie-league-group-label">Other</div>
                                @foreach(['NCAAB', 'NCAAFB', 'CFL', 'WNBA', 'SOCCER', 'GOLF'] as $opt)
                                    <button type="button" class="script-option-btn league-btn" data-value="{{ $opt }}">{{ $opt }}</button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="ie-card h-100 ie-date-card">
                        <div class="ie-card-title">Date</div>
                        <p class="ie-date-hint">Choose the date for odds data (same as /odds).</p>
                        <div class="ie-date-input-wrap">
                            <i class="bi bi-calendar3"></i>
                            <input type="date" id="run-date" name="date" value="{{ old('date', date('Y-m-d')) }}">
                        </div>
                        <div class="ie-date-quick-wrap">
                            <button type="button" class="ie-btn-quick-date" data-offset="-1">Yesterday</button>
                            <span class="ie-date-quick-sep">●</span>
                            <button type="button" class="ie-btn-quick-date" data-offset="0">Today</button>
                            <span class="ie-date-quick-sep">●</span>
                            <button type="button" class="ie-btn-quick-date" data-offset="1">Tomorrow</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="ie-card">
                <div class="ie-card-title">Summary</div>
                <div class="ie-summary-row" id="selection-summary">
                    <span class="ie-chip ie-chip-league"><strong>League</strong> <span id="summary-league">—</span></span>
                    <span class="ie-chip ie-chip-date"><strong>Date</strong> <span id="summary-date">{{ date('m/d/Y') }}</span></span>
                </div>
                <div class="ie-wnba-sync-wrap" id="wnba4core-sync-wrap">
                    <div class="form-check mb-0">
                        <input class="form-check-input" type="checkbox" name="feed_wnba4core" value="1" id="feed_wnba4core"
                            {{ old('feed_wnba4core', session('feed_wnba4core')) ? 'checked' : '' }}>
                        <label class="form-check-label" for="feed_wnba4core">
                            Feed WNBA 4 Core — import completed WNBA games into <code>/wnba4core</code> for this date
                        </label>
                    </div>
                </div>
                @php $espnOn = (bool) old('use_espn', session('use_espn')); @endphp
                <div class="ie-espn-wrap">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" name="use_espn" value="1" id="use_espn" {{ $espnOn ? 'checked' : '' }}>
                        <label class="form-check-label" for="use_espn">
                            Use ESPN data
                            <span class="ie-espn-hint">Builds the slate from ESPN (games, open/current lines, finals) and does not use the odds feed. Rotation numbers are assigned in start-time order. NFL, CFB, NBA, CBB, WNBA, MLB, NHL only. Off = odds feed.</span>
                        </label>
                    </div>
                </div>
                <button type="submit" class="btn ie-btn-generate" id="btn-generate"><i class="bi bi-eye me-2"></i>Preview &amp; Generate</button>
            </div>
        </form>

        @if(session('ie_notice'))
            <div class="alert alert-warning mt-4 mb-0" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>{{ session('ie_notice') }}
            </div>
        @endif
        @if(session('ie_info'))
            <div class="alert alert-info mt-4 mb-0" role="alert">
                <i class="bi bi-info-circle me-2"></i>{{ session('ie_info') }}
            </div>
        @endif

        @if(!empty($generatedText))
            <div class="ie-card mt-4 ie-output-card">
                <div class="ie-output-card-header">
                    <div class="ie-card-title">Output</div>
                    <div class="ie-output-actions">
                        <button type="button" class="btn btn-light border" id="btn-copy-output" title="Copy to clipboard">
                            <i class="bi bi-clipboard me-1"></i> Copy
                        </button>
                        <form action="{{ route('inmate-exchange.generate') }}" method="POST" target="_blank" class="d-inline" id="inmate-exchange-download-form">
                            @csrf
                            @foreach($generatedLeagues ?? [] as $g)
                            <input type="hidden" name="leagues[]" value="{{ $g }}">
                            @endforeach
                            <input type="hidden" name="date" value="{{ $generatedDate }}">
                            @if(session('use_espn'))
                            <input type="hidden" name="use_espn" value="1">
                            @endif
                            @if(!empty($generatedSwoop))
                            <input type="hidden" name="swoop" value="{{ $generatedSwoop }}">
                            @endif
                            <button type="submit" class="btn btn-success" title="Download text file">
                                <i class="bi bi-download me-1"></i> Download
                            </button>
                        </form>
                    </div>
                </div>
                <pre id="inmate-exchange-output" class="ie-output-pre">{{ $generatedText }}</pre>
            </div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
$(function() {
    if (typeof toastr !== 'undefined') {
        toastr.options = { closeButton: true, progressBar: true, positionClass: 'toast-top-right', timeOut: 5000 };
        @if(session('wnba4core_sync'))
        var syncStats = @json(session('wnba4core_sync'));
        toastr.success(
            'WNBA 4 Core: ' + syncStats.inserted + ' added, ' + syncStats.updated + ' updated, ' + syncStats.skipped + ' skipped.',
            'Sync complete'
        );
        @endif
        @if(session('ie_notice'))
        toastr.warning(@json(session('ie_notice')), 'No odds generated');
        @endif
        @if(session('ie_info'))
        toastr.info(@json(session('ie_info')), 'Inmate Exchange');
        @endif
    }
    var allLeagues = ['NFL', 'NBA', 'NCAAB', 'NCAAFB', 'MLB', 'NHL', 'CFL', 'WNBA', 'SOCCER', 'GOLF'];
    var selected = { leagues: {!! json_encode($generatedLeagues ?? []) !!} };
    if (selected.leagues.length === 0) {
        selected.leagues = allLeagues.slice();
    }

    function syncLeagueButtons() {
        $('.league-btn').removeClass('selected');
        $(selected.leagues).each(function(_, v) {
            $('.league-btn[data-value="' + v + '"]').addClass('selected');
        });
        $('#league-btn-all').toggleClass('selected', selected.leagues.length === allLeagues.length);
    }
    function syncHiddenInputs() {
        var $c = $('#input-leagues-container').empty();
        $(selected.leagues).each(function(_, v) {
            $c.append($('<input type="hidden" name="leagues[]" value="' + v + '">'));
        });
    }
    syncLeagueButtons();
    syncHiddenInputs();

    $('#league-btn-all').on('click', function() {
        if (selected.leagues.length === allLeagues.length) {
            selected.leagues = [];
        } else {
            selected.leagues = allLeagues.slice();
        }
        syncLeagueButtons();
        syncHiddenInputs();
        updateSummary();
    });

    $('.league-btn').on('click', function() {
        var value = $(this).data('value');
        var i = selected.leagues.indexOf(value);
        if (i === -1) {
            selected.leagues.push(value);
            selected.leagues.sort(function(a, b) { return allLeagues.indexOf(a) - allLeagues.indexOf(b); });
        } else {
            selected.leagues.splice(i, 1);
        }
        $(this).toggleClass('selected', selected.leagues.indexOf(value) !== -1);
        $('#league-btn-all').toggleClass('selected', selected.leagues.length === allLeagues.length);
        syncHiddenInputs();
        updateSummary();
    });

    $('#run-date').on('change', function() { updateSummary(); updateQuickDateActive(); });

    // Tabs / default calendar follow America/New_York (same as backend headers).
    function getEtParts(dateObj) {
        var parts = new Intl.DateTimeFormat('en-US', {
            timeZone: 'America/New_York',
            year: 'numeric',
            month: '2-digit',
            day: '2-digit'
        }).formatToParts(dateObj || new Date());
        var map = {};
        parts.forEach(function(p) {
            if (p.type !== 'literal') map[p.type] = p.value;
        });
        return map;
    }

    function getEtYMD(dateObj) {
        var p = getEtParts(dateObj);
        return p.year + '-' + p.month + '-' + p.day;
    }

    function addEtDays(offset) {
        // Noon UTC avoids DST edge cases when shifting calendar days in ET.
        var base = getEtYMD(new Date());
        var noonUtc = new Date(base + 'T12:00:00Z');
        noonUtc.setUTCDate(noonUtc.getUTCDate() + offset);
        return getEtYMD(noonUtc);
    }

    $('.ie-btn-quick-date').on('click', function() {
        var offset = parseInt($(this).data('offset'), 10) || 0;
        $('#run-date').val(addEtDays(offset));
        updateSummary();
        updateQuickDateActive();
    });

    function getTodayYMD() {
        return getEtYMD(new Date());
    }

    function updateQuickDateActive() {
        var val = $('#run-date').val() || '';
        var today = getTodayYMD();
        $('.ie-btn-quick-date').removeClass('active');
        if (!val) return;
        var todayParts = today.split('-').map(Number);
        var valParts = val.split('-').map(Number);
        if (todayParts.length !== 3 || valParts.length !== 3) return;
        var todayUtc = Date.UTC(todayParts[0], todayParts[1] - 1, todayParts[2]);
        var valUtc = Date.UTC(valParts[0], valParts[1] - 1, valParts[2]);
        var diff = Math.round((valUtc - todayUtc) / (24 * 60 * 60 * 1000));
        var $btn = $('.ie-btn-quick-date[data-offset="' + diff + '"]');
        if ($btn.length) $btn.addClass('active');
    }

    function updateWnbaSyncVisibility() {
        var show = selected.leagues.indexOf('WNBA') !== -1;
        $('#wnba4core-sync-wrap').toggleClass('is-visible', show);
        if (!show) {
            $('#feed_wnba4core').prop('checked', false);
        }
    }

    function updateSummary() {
        var leagueStr = selected.leagues.length === 0 ? '—' : (selected.leagues.length === allLeagues.length ? 'All' : selected.leagues.join(', '));
        var dateVal = $('#run-date').val();
        var dateStr = dateVal ? (new Date(dateVal + 'T00:00:00')).toLocaleDateString('en-US', { month: '2-digit', day: '2-digit', year: 'numeric' }) : '—';
        $('#summary-league').text(leagueStr);
        $('#summary-date').text(dateStr);
        updateQuickDateActive();
        updateWnbaSyncVisibility();
    }

    $('#btn-generate').on('click', function() {
        $('#ie-swoop').val('');
    });
    $('.ie-btn-swoop').on('click', function() {
        $('#ie-swoop').val($(this).data('swoop') || '');
    });

    $('#inmate-exchange-form').on('submit', function() {
        var swoop = $('#ie-swoop').val();
        if (!swoop && selected.leagues.length === 0) {
            alert('Please select at least one league.');
            return false;
        }
        syncHiddenInputs();
        var $btn = swoop ? $('.ie-btn-swoop[data-swoop="' + swoop + '"]') : $('#btn-generate');
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Loading...');
    });

    $('#btn-copy-output').on('click', function() {
        var pre = document.getElementById('inmate-exchange-output');
        if (!pre) return;
        var text = pre.getAttribute('data-raw') || pre.textContent || pre.innerText;
        var btn = $('#btn-copy-output');
        navigator.clipboard.writeText(text).then(function() {
            btn.html('<i class="bi bi-clipboard-check me-1"></i> Copied!');
            setTimeout(function() {
                btn.html('<i class="bi bi-clipboard me-1"></i> Copy');
            }, 2000);
        }).catch(function() {
            alert('Copy failed.');
        });
    });

    updateSummary();
});
</script>
@endpush
