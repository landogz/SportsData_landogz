@php
    $confId = strtolower((string) ($confId ?? ''));
    $chunk = (int) ($chunk ?? 0);
    $scoreboards = $nflDivScoreboards ?? $cfbConfScoreboards ?? [];
    $tiles = array_values(array_filter($scoreboards[$confId][$chunk] ?? []));
    $isGuest = ! auth()->check();
    $loginUrl = route('login') . '?redirect=' . urlencode(request()->url());
    $isNflDivision = str_starts_with($confId, 'nfc_') || str_starts_with($confId, 'afc_');
    $useNumberPager = $isNflDivision
        || str_starts_with($confId, 'top24_')
        || $confId === 'playoff';
    $tileCount = count($tiles);
    $emptyCopy = $isNflDivision ? 'No division scores yet.' : 'No conference scores yet.';
    $hintCopy = $isNflDivision ? 'Browse Division Scores' : 'Browse Conference Scores';
    $dotLabel = $isNflDivision ? 'division' : 'conference';
@endphp

<div class="cfb-score-strip__carousel" data-cfb-score-carousel{{ $useNumberPager ? ' data-cfb-score-pager="number"' : '' }}>
    @if ($tiles === [])
        <div class="cfb-score-card cfb-score-card--empty">
            <p class="cfb-score-card__empty-copy">{{ $emptyCopy }}</p>
        </div>
    @else
        <div class="cfb-score-strip__viewport">
            <div class="cfb-score-strip__track" data-cfb-score-track tabindex="0">
                @foreach ($tiles as $index => $tile)
                    @include('pages.scoreboard._score_card', [
                        'tile' => $tile,
                        'index' => $index,
                        'isGuest' => $isGuest,
                        'loginUrl' => $loginUrl,
                    ])
                @endforeach
            </div>
        </div>

        <p class="cfb-score-strip__hint">{{ $hintCopy }}</p>
        <div class="cfb-score-strip__controls">
            <button type="button" class="cfb-score-strip__btn cfb-score-strip__btn--prev" data-cfb-score-prev aria-label="Previous score">
                <svg class="cfb-score-strip__chevron" viewBox="0 0 24 24" width="14" height="14" aria-hidden="true" focusable="false">
                    <path fill="currentColor" d="M15.41 7.41 14 6l-6 6 6 6 1.41-1.41L10.83 12z"/>
                </svg>
            </button>
            @if ($useNumberPager)
                <p
                    class="cfb-score-strip__pager"
                    data-cfb-score-pager-label
                    aria-live="polite"
                >1 of {{ $tileCount }}</p>
            @else
                <div class="cfb-score-strip__dots" data-cfb-score-dots>
                    @foreach ($tiles as $index => $tile)
                        <button
                            type="button"
                            class="cfb-score-strip__dot{{ $index === 0 ? ' is-active' : '' }}"
                            data-cfb-score-dot="{{ $index }}"
                            aria-label="Show {{ $dotLabel }} score {{ $index + 1 }}"
                        ></button>
                    @endforeach
                </div>
            @endif
            <button type="button" class="cfb-score-strip__btn cfb-score-strip__btn--next" data-cfb-score-next aria-label="Next score">
                <svg class="cfb-score-strip__chevron" viewBox="0 0 24 24" width="14" height="14" aria-hidden="true" focusable="false">
                    <path fill="currentColor" d="M8.59 16.59 10 18l6-6-6-6-1.41 1.41L13.17 12z"/>
                </svg>
            </button>
        </div>
    @endif
</div>
