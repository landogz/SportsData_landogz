<div class="page-tabs" role="tablist" aria-label="Picks views">
    <a href="{{ route('picks.index', array_merge(request()->except('view'), ['view' => 'active'])) }}"
       class="page-tab {{ ($view ?? 'active') === 'active' ? 'is-active' : '' }}"
       role="tab"
       aria-selected="{{ ($view ?? 'active') === 'active' ? 'true' : 'false' }}">
        Today's Picks
    </a>
    <a href="{{ route('picks.index', array_merge(request()->except('view'), ['view' => 'grading'])) }}"
       class="page-tab {{ ($view ?? 'active') === 'grading' ? 'is-active' : '' }}"
       role="tab"
       aria-selected="{{ ($view ?? 'active') === 'grading' ? 'true' : 'false' }}">
        Grading Results
    </a>
</div>

@if(($view ?? 'active') === 'grading')
<section class="grading-section" id="picksGradingSection"
         data-grading-url="{{ route('api.v1.picks.grading') }}"
         data-csrf="{{ csrf_token() }}">
    <div class="grading-section-head">
        <h2>Grading Result List</h2>
        <p class="grading-note">Loaded from your picks database. Auto-grading runs only when the Sports Data API is reachable.</p>
    </div>

    <form class="grading-filters" id="picksGradingFilters">
        <div class="grading-filter-grid">
            <label>
                <span>From</span>
                <input type="date" name="date_from" id="gradingDateFrom">
            </label>
            <label>
                <span>To</span>
                <input type="date" name="date_to" id="gradingDateTo">
            </label>
            <label>
                <span>Sport</span>
                <select name="sport" id="gradingSport">
                    <option value="">All Sports</option>
                    @foreach(($grading['leagues'] ?? []) as $league)
                    <option value="{{ $league['league_id'] ?? $league['league_abbreviation'] }}">
                        {{ $league['league_abbreviation'] ?? $league['league_name'] }}
                    </option>
                    @endforeach
                </select>
            </label>
            <label>
                <span>Expert</span>
                <select name="expert" id="gradingExpert">
                    <option value="">All Experts</option>
                    @foreach($experts as $exp)
                    <option value="{{ $exp['ecapper_id'] }}">{{ $exp['name_text'] ?: $exp['ecapper_id'] }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                <span>Result</span>
                <select name="result" id="gradingResult">
                    <option value="">All</option>
                    @foreach(($grading['results'] ?? []) as $result)
                    <option value="{{ $result }}">{{ $result }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                <span>Type</span>
                <select name="rating_type" id="gradingRatingType">
                    <option value="">All</option>
                    @foreach(($grading['ratingTypes'] ?? []) as $type)
                    <option value="{{ $type }}">{{ $type }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                <span>Wager</span>
                <select name="wager" id="gradingWager">
                    <option value="">All</option>
                    @foreach(($grading['wagers'] ?? []) as $wager)
                    <option value="{{ $wager }}">{{ $wager }}</option>
                    @endforeach
                </select>
            </label>
        </div>
        <button type="submit" class="btn-filter">Apply Filters</button>
    </form>

    <div class="grading-table-wrap">
        <table class="grading-table" id="picksGradingTable" width="100%">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Sport</th>
                    <th>SDXpert</th>
                    <th>Wager</th>
                    <th>Type</th>
                    <th>Rot</th>
                    <th>Event</th>
                    <th>Score</th>
                    <th>Value</th>
                    <th>Result</th>
                    <th>Rating</th>
                    <th>Profit</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</section>
@endif
