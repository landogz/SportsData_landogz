@extends('auth.layouts')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />

@include('auth.admin.four-core.partials.styles')

@include('auth.partials.admin-page-header', [
  'title' => 'WBA 4 Core',
  'crumbs' => [
    ['label' => 'Dashboard', 'url' => route('dashboard')],
    ['label' => 'WBA 4 Core'],
  ],
  'subtitle' => 'Manage raw WNBA/WBA game log rows for the public 4 Core board.',
])

<section class="section fc4-page fc4-wrap px-3 px-md-4">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3" style="border-bottom: 1px solid var(--fc4-line);">
            <h5 class="card-title mb-0">Raw games ({{ number_format(\App\Models\WnbaRawGame::count()) }} total)</h5>
            <div class="fc4-toolbar">
              <button type="button" class="btn btn-outline-dark btn-sm" data-bs-toggle="modal" data-bs-target="#wnbaYtdModal" id="btn-ytd-winloss" title="Set YTD wins and losses shown on /wnba4core">
                <i class="bi bi-trophy me-1"></i>Win / Loss box
              </button>
              <a href="{{ route('wnba4core') }}" class="btn btn-outline-secondary btn-sm" target="_blank" rel="noopener">
                <i class="bi bi-box-arrow-up-right me-1"></i>View public page
              </a>
              <button type="button" class="btn btn-outline-primary btn-sm" id="btn-sync-odds" title="Import completed games from odds for a date">
                <i class="bi bi-arrow-repeat me-1"></i>Sync from odds
              </button>
              <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#wnbaGameModal" id="btn-add-game">
                <i class="bi bi-plus-circle me-1"></i>Add game
              </button>
            </div>
          </div>

          <div class="row g-2 mb-3">
            <div class="col-12 col-md-4 col-lg-3">
              <label class="form-label" for="filter-team">Team</label>
              <select id="filter-team" class="form-select">
                <option value="">All teams</option>
                @foreach($franchises as $franchise)
                  <option value="{{ $franchise['key'] }}">{{ $franchise['label'] }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-6 col-md-3 col-lg-2">
              <label class="form-label" for="filter-season">Season</label>
              <select id="filter-season" class="form-select">
                <option value="">All</option>
                @foreach($seasons as $season)
                  <option value="{{ $season }}">{{ $season }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-6 col-md-3 col-lg-2">
              <label class="form-label" for="filter-month">Month</label>
              <select id="filter-month" class="form-select">
                <option value="">All</option>
                @foreach($months as $month)
                  <option value="{{ $month }}">{{ $month }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="table-responsive">
            <table id="wnba-games-table" class="table table-striped table-bordered w-100" style="width:100%">
              <thead>
                <tr>
                  <th>Date</th>
                  <th>Team</th>
                  <th>Season</th>
                  <th>Month</th>
                  <th>Opponent</th>
                  <th>Score</th>
                  <th>ATS</th>
                  <th>Result</th>
                  <th>OU</th>
                  <th>Home</th>
                  <th>Fav</th>
                  <th class="text-end">Actions</th>
                </tr>
              </thead>
              <tbody></tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="wnbaGameModal" tabindex="-1" aria-labelledby="wnbaGameModalLabel" data-bs-backdrop="static" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="wnbaGameModalLabel">Add WNBA game</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="wnba-game-form">
          <div class="modal-body">
            <input type="hidden" id="game-id" name="id" value="">
            <div class="row g-3">
              <div class="col-md-6">
                <label for="team" class="form-label">Team</label>
                <select id="team" name="team" class="form-select" required>
                  <option value="" disabled selected>Select team</option>
                  @foreach($franchises as $franchise)
                    <option value="{{ $franchise['key'] }}">{{ $franchise['label'] }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-3">
                <label for="season" class="form-label">Season</label>
                <select id="season" name="season" class="form-select" required>
                  @foreach($seasons as $season)
                    <option value="{{ $season }}">{{ $season }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-3">
                <label for="game_date" class="form-label">Game date</label>
                <input type="date" id="game_date" name="game_date" class="form-control" required>
              </div>
              <div class="col-md-3">
                <label for="month" class="form-label">Month</label>
                <select id="month" name="month" class="form-select">
                  <option value="">Auto from date</option>
                  @foreach($months as $month)
                    <option value="{{ $month }}">{{ $month }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-5">
                <label for="opponent" class="form-label">Opponent</label>
                <select id="opponent" class="form-select" required>
                  <option value="" disabled selected>Select opponent</option>
                  @foreach($franchises as $franchise)
                    <option value="{{ $franchise['abbr'] }}">{{ $franchise['abbr'] }} — {{ $franchise['label'] }}</option>
                  @endforeach
                </select>
                <p class="form-text small text-muted mb-0 mt-1">Away games add <code>@</code> when Home is unchecked.</p>
              </div>
              <div class="col-md-4">
                <label for="score" class="form-label">Score</label>
                <input type="text" id="score" name="score" class="form-control" placeholder="W 80-75" maxlength="64">
              </div>
              <div class="col-md-4">
                <label for="ats" class="form-label">ATS line</label>
                <input type="text" id="ats" name="ats" class="form-control" placeholder="W 5.5" maxlength="32">
              </div>
              <div class="col-md-2">
                <label for="ats_result" class="form-label">ATS result</label>
                <select id="ats_result" name="ats_result" class="form-select">
                  <option value="">—</option>
                  @foreach($atsResults as $res)
                    <option value="{{ $res }}">{{ $res }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-4">
                <label for="ou" class="form-label">O/U</label>
                <input type="text" id="ou" name="ou" class="form-control" placeholder="U 161.5" maxlength="32">
              </div>
              <div class="col-md-3">
                <div class="form-check mt-4">
                  <input class="form-check-input" type="checkbox" id="is_home" name="is_home" value="1">
                  <label class="form-check-label" for="is_home">Home</label>
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-check mt-4">
                  <input class="form-check-input" type="checkbox" id="is_favorite" name="is_favorite" value="1">
                  <label class="form-check-label" for="is_favorite">Favorite</label>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary" id="wnba-game-submit">Save game</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  {{-- YTD Win / Loss (public /wnba4core header) --}}
  <div class="modal fade" id="wnbaYtdModal" tabindex="-1" aria-labelledby="wnbaYtdModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form id="wnba-ytd-form">
          <div class="modal-header">
            <h5 class="modal-title" id="wnbaYtdModalLabel">YTD Win / Loss</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <p class="small text-muted mb-3">These values appear in the header on <a href="{{ route('wnba4core') }}" target="_blank" rel="noopener">/wnba4core</a> (<code>#ytd-wins</code> / <code>#ytd-losses</code>).</p>
            <div class="mb-3">
              <label for="ytd-season" class="form-label">Season</label>
              <select id="ytd-season" name="season" class="form-select" required>
                @foreach($seasons as $season)
                  <option value="{{ $season }}" @selected($season == date('Y'))>{{ $season }}</option>
                @endforeach
              </select>
            </div>
            <div class="row g-3">
              <div class="col-6">
                <label for="ytd-wins-input" class="form-label">Wins</label>
                <input type="number" class="form-control" id="ytd-wins-input" name="wins" min="0" max="9999" value="0" required>
              </div>
              <div class="col-6">
                <label for="ytd-losses-input" class="form-label">Losses</label>
                <input type="number" class="form-control" id="ytd-losses-input" name="losses" min="0" max="9999" value="0" required>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary" id="wnba-ytd-submit">Save YTD</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
  window.WNBA_RAW_GAMES_ADMIN = {
    franchises: @json($franchises),
    routes: {
      list: @json(route('api.v1.wnba4core.games.index')),
      store: @json(route('api.v1.wnba4core.games.store')),
      show: @json(url('/api/v1/wnba4core/games')),
      update: @json(url('/api/v1/wnba4core/games')),
      destroy: @json(url('/api/v1/wnba4core/games')),
      syncFromOdds: @json(route('api.v1.wnba4core.sync-from-odds')),
      ytdShow: @json(route('api.v1.wnba4core.ytd.show')),
      ytdUpdate: @json(route('api.v1.wnba4core.ytd.update')),
    },
    csrf: @json(csrf_token()),
  };
</script>
<script src="{{ asset('js/modules/wnba-raw-games.js') }}?v=6"></script>
@endpush
