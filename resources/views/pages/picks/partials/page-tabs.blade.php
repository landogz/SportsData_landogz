<div class="page-tabs" role="tablist" aria-label="Picks views">
    <a href="{{ route('picks.index', array_merge(request()->only(['expert', 'sport', 'date_from', 'date_to', 'result', 'rating_type', 'wager']), ['view' => 'active'])) }}"
       class="page-tab {{ ($view ?? 'active') === 'active' ? 'is-active' : '' }}"
       role="tab"
       aria-selected="{{ ($view ?? 'active') === 'active' ? 'true' : 'false' }}">
        Today's Picks
    </a>
    <a href="{{ route('picks.index', array_merge(request()->only(['expert', 'sport', 'date_from', 'date_to', 'result', 'rating_type', 'wager']), ['view' => 'grading'])) }}"
       class="page-tab {{ ($view ?? 'active') === 'grading' ? 'is-active' : '' }}"
       role="tab"
       aria-selected="{{ ($view ?? 'active') === 'grading' ? 'true' : 'false' }}">
        Grading Results
    </a>
</div>
