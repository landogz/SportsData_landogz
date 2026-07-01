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
