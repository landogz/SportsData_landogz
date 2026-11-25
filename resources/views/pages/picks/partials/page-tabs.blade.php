@php $tabView = $view ?? 'active'; @endphp
<div class="page-tabs" role="tablist" aria-label="Picks views">
    <a href="{{ route('picks.index', array_merge(request()->only(['expert', 'sport', 'type']), ['view' => 'active'])) }}"
       class="page-tab {{ $tabView === 'active' ? 'is-active' : '' }}"
       role="tab"
       data-view="active"
       aria-selected="{{ $tabView === 'active' ? 'true' : 'false' }}">
        Today's Picks
    </a>
    <a href="{{ route('picks.purchase') }}"
       class="page-tab {{ $tabView === 'purchase' ? 'is-active' : '' }}"
       role="tab"
       data-view="purchase"
       aria-selected="{{ $tabView === 'purchase' ? 'true' : 'false' }}">
        Your Picks
    </a>
    <a href="{{ route('picks.index', ['view' => 'grading']) }}"
       class="page-tab {{ $tabView === 'grading' ? 'is-active' : '' }}"
       role="tab"
       data-view="grading"
       aria-selected="{{ $tabView === 'grading' ? 'true' : 'false' }}">
        Grading Results
    </a>
</div>
