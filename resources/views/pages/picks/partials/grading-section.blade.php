<section class="grading-section" id="picksGradingSection"
         data-grading-url="{{ route('api.v1.picks.grading') }}"
         data-csrf="{{ csrf_token() }}">
    <div class="grading-section-head">
        <h2>Grading Result List</h2>
        <p class="grading-note">Loaded from your picks database. PENDING picks stay hidden until a result is available. Auto-grading runs only when the Sports Data API is reachable.</p>
    </div>

    <form class="grading-filters" id="picksGradingFilters" aria-label="Grading filters">
        <div class="grading-filter-grid">
            <label>
                <span>From</span>
                <input type="date" name="date_from" id="gradingDateFrom" value="{{ request('date_from') }}" aria-label="From date">
            </label>
            <label>
                <span>To</span>
                <input type="date" name="date_to" id="gradingDateTo" value="{{ request('date_to') }}" aria-label="To date">
            </label>
            <label>
                <span>Sport</span>
                <select name="sport" id="gradingSport" aria-label="Sport">
                    <option value="">All Sports</option>
                    @foreach(($grading['leagues'] ?? []) as $league)
                    @php $leagueVal = (string) ($league['league_id'] ?? $league['league_abbreviation'] ?? ''); @endphp
                    <option value="{{ $leagueVal }}" {{ (string) request('sport') === $leagueVal ? 'selected' : '' }}>
                        {{ $league['league_abbreviation'] ?? $league['league_name'] }}
                    </option>
                    @endforeach
                </select>
            </label>
            <label>
                <span>Expert</span>
                <select name="expert" id="gradingExpert" aria-label="Expert">
                    <option value="">All Experts</option>
                    @foreach($experts as $exp)
                    <option value="{{ $exp['ecapper_id'] }}" {{ (string) request('expert') === (string) $exp['ecapper_id'] ? 'selected' : '' }}>
                        {{ $exp['name_text'] ?: $exp['ecapper_id'] }}
                    </option>
                    @endforeach
                </select>
            </label>
            <label>
                <span>Result</span>
                <select name="result" id="gradingResult" aria-label="Result">
                    <option value="">All</option>
                    @foreach(($grading['results'] ?? []) as $result)
                    <option value="{{ $result }}" {{ (string) request('result') === (string) $result ? 'selected' : '' }}>{{ $result }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                <span>Type</span>
                <select name="rating_type" id="gradingRatingType" aria-label="Type">
                    <option value="">All</option>
                    @foreach(($grading['ratingTypes'] ?? []) as $type)
                    <option value="{{ $type }}" {{ (string) request('rating_type') === (string) $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                <span>Wager</span>
                <select name="wager" id="gradingWager" aria-label="Wager">
                    <option value="">All</option>
                    @foreach(($grading['wagers'] ?? []) as $wager)
                    <option value="{{ $wager }}" {{ (string) request('wager') === (string) $wager ? 'selected' : '' }}>{{ $wager }}</option>
                    @endforeach
                </select>
            </label>
        </div>
        <div class="grading-filter-actions">
            <button type="button" class="btn-filter-ghost" id="gradingFiltersReset">Reset</button>
            <button type="submit" class="btn-filter" id="gradingFiltersApply">Apply Filters</button>
        </div>
    </form>

    <p class="grading-table-scroll-hint">Swipe sideways to see Result · Rating · Profit.</p>
    <div class="grading-table-wrap" tabindex="0" aria-label="Grading results table">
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
