@php
    $defaultCodes = \App\Repositories\CfbPlayoffs2026\CfbConferenceRepository::defaultHeaderWingsCodes();
    $badgeHint = $badgeHint ?? 'Public badge';
    $conferenceLogo = \App\Repositories\CfbPlayoffs2026\CfbConferenceRepository::logoForWingsCategory($category->category_name);
@endphp
<div class="category-card">
    <div class="category-header">
        <div class="category-header-row">
            @if ($conferenceLogo)
                <div class="category-header-logo-wrap" aria-hidden="true">
                    <img
                        src="{{ asset(ltrim($conferenceLogo, '/')) }}"
                        alt=""
                        class="category-header-logo"
                        width="56"
                        height="56"
                        loading="lazy"
                    >
                </div>
            @endif
            <div class="category-header-fields">
                <div class="category-header-field">
                    <span class="category-header-label">Title</span>
                    <input
                        type="text"
                        class="category-title-input editable-title"
                        data-id="{{ $category->id }}"
                        data-field="display_title"
                        data-fallback="{{ $category->category_name }}"
                        value="{{ $category->display_title ?: $category->category_name }}"
                        maxlength="120"
                        aria-label="Display title for {{ $category->category_name }}"
                    >
                    <span class="category-key-hint">Key: {{ $category->category_name }}</span>
                </div>
                <div class="category-header-field">
                    <span class="category-header-label">Card</span>
                    <input
                        type="text"
                        class="category-title-input editable-title"
                        data-id="{{ $category->id }}"
                        data-field="display_code"
                        data-fallback="{{ $defaultCodes[$category->category_name] ?? $category->category_name }}"
                        value="{{ $category->display_code ?: ($defaultCodes[$category->category_name] ?? $category->category_name) }}"
                        maxlength="40"
                        aria-label="Card title for {{ $category->category_name }}"
                    >
                    <span class="category-key-hint">{{ $badgeHint }}</span>
                </div>
            </div>
        </div>
    </div>
    <div class="category-body">
        <div class="row">
            <div class="col-md-6">
                <h5 class="mb-3">Favs</h5>
                <table class="stats-table">
                    <thead>
                        <tr>
                            <th>Favs</th>
                            <th>H Favs</th>
                            <th>DD HF</th>
                            <th>H Dogs</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="editable-cell" contenteditable="true" data-id="{{ $category->id }}" data-field="favs">{{ $category->favs }}</td>
                            <td class="editable-cell" contenteditable="true" data-id="{{ $category->id }}" data-field="h_favs">{{ $category->h_favs }}</td>
                            <td class="editable-cell" contenteditable="true" data-id="{{ $category->id }}" data-field="dd_hf">{{ $category->dd_hf }}</td>
                            <td class="editable-cell" contenteditable="true" data-id="{{ $category->id }}" data-field="h_dogs">{{ $category->h_dogs }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="col-md-6">
                <h5 class="mb-3">Dogs</h5>
                <table class="stats-table">
                    <thead>
                        <tr>
                            <th>Dogs</th>
                            <th>R Dog</th>
                            <th>DD RF</th>
                            <th>R Favs</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="editable-cell" contenteditable="true" data-id="{{ $category->id }}" data-field="dogs">{{ $category->dogs }}</td>
                            <td class="editable-cell" contenteditable="true" data-id="{{ $category->id }}" data-field="r_dog">{{ $category->r_dog }}</td>
                            <td class="editable-cell" contenteditable="true" data-id="{{ $category->id }}" data-field="dd_rf">{{ $category->dd_rf }}</td>
                            <td class="editable-cell" contenteditable="true" data-id="{{ $category->id }}" data-field="r_favs">{{ $category->r_favs }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-4">
                <label><strong>SU:</strong></label>
                <div class="editable-cell" contenteditable="true" data-id="{{ $category->id }}" data-field="su" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">{{ $category->su }}</div>
            </div>
            <div class="col-md-4">
                <label><strong>ATS:</strong></label>
                <div class="editable-cell" contenteditable="true" data-id="{{ $category->id }}" data-field="ats" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">{{ $category->ats }}</div>
            </div>
            <div class="col-md-4">
                <label><strong>OU:</strong></label>
                <div class="editable-cell" contenteditable="true" data-id="{{ $category->id }}" data-field="ou" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">{{ $category->ou }}</div>
            </div>
        </div>
    </div>
</div>
