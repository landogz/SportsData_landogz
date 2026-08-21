@foreach($divisions as $division)
<div class="division-card">
    <div class="division-header">
        {{ $division->division_name }}
    </div>
    <div class="division-body">
        <table class="stats-table">
            <thead>
                <tr>
                    <th>Category</th>
                    <th>HF</th>
                    <th>RF</th>
                    <th>HD</th>
                    <th>RD</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $vsDivisions = json_decode($division->vs_divisions, true) ?? [];
                @endphp
                {{-- Dynamic "Vs Division" rows --}}
                @foreach($vsDivisions as $vsDiv)
                @php
                    if(!isset($vsDiv['division']) || $vsDiv['division'] == '') continue;
                    $vsDivName = $vsDiv['division'];
                @endphp
                <tr class="category-row vs-division-row" data-category="Vs {{ $vsDivName }}" data-division-id="{{ $division->id }}" data-vs-div="{{ $vsDivName }}">
                    <td>
                        <select class="form-select category-select" data-id="{{ $division->id }}" data-row-category="Vs {{ $vsDivName }}" style="min-width: 200px;">
                            <option value="">Select Category</option>
                            @foreach($allDivisions as $div)
                                <option value="Vs {{ $div }}" {{ $vsDivName === $div ? 'selected' : '' }}>Vs {{ $div }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td class="editable-cell" contenteditable="true" data-id="{{ $division->id }}" data-field="vs_hf" data-vs-div="{{ $vsDivName }}">
                        {{ $vsDiv['hf'] ?? '0-0' }}
                    </td>
                    <td class="editable-cell" contenteditable="true" data-id="{{ $division->id }}" data-field="vs_rf" data-vs-div="{{ $vsDivName }}">
                        {{ $vsDiv['rf'] ?? '0-0' }}
                    </td>
                    <td class="editable-cell" contenteditable="true" data-id="{{ $division->id }}" data-field="vs_hd" data-vs-div="{{ $vsDivName }}">
                        {{ $vsDiv['hd'] ?? '0-0' }}
                    </td>
                    <td class="editable-cell" contenteditable="true" data-id="{{ $division->id }}" data-field="vs_rd" data-vs-div="{{ $vsDivName }}">
                        {{ $vsDiv['rd'] ?? '0-0' }}
                    </td>
                </tr>
                @endforeach
                {{-- Fixed "vs All Non Div" row (second row) --}}
                <tr class="category-row fixed-non-div-row" data-category="vs All Non Div" data-division-id="{{ $division->id }}" style="background-color: #fff3cd;">
                    <td>
                        <strong>vs All Non Div</strong>
                    </td>
                    <td class="editable-cell" contenteditable="true" data-id="{{ $division->id }}" data-field="non_div_hf" data-vs-div="">
                        {{ $division->non_div_hf }}
                    </td>
                    <td class="editable-cell" contenteditable="true" data-id="{{ $division->id }}" data-field="non_div_rf" data-vs-div="">
                        {{ $division->non_div_rf }}
                    </td>
                    <td class="editable-cell" contenteditable="true" data-id="{{ $division->id }}" data-field="non_div_hd" data-vs-div="">
                        {{ $division->non_div_hd }}
                    </td>
                    <td class="editable-cell" contenteditable="true" data-id="{{ $division->id }}" data-field="non_div_rd" data-vs-div="">
                        {{ $division->non_div_rd }}
                    </td>
                </tr>
            </tbody>
        </table>
        
        <div class="row mt-3">
            <div class="col-md-3">
                <label><strong>SU:</strong></label>
                <div class="editable-cell" contenteditable="true" data-id="{{ $division->id }}" data-field="su" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">{{ $division->su }}</div>
            </div>
            <div class="col-md-3">
                <label><strong>ATS:</strong></label>
                <div class="editable-cell" contenteditable="true" data-id="{{ $division->id }}" data-field="ats" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">{{ $division->ats }}</div>
            </div>
            <div class="col-md-3">
                <label><strong>OU:</strong></label>
                <div class="editable-cell" contenteditable="true" data-id="{{ $division->id }}" data-field="ou" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">{{ $division->ou }}</div>
            </div>
            <div class="col-md-3">
                <label><strong>Rank:</strong></label>
                <div class="editable-cell" contenteditable="true" data-id="{{ $division->id }}" data-field="division_rank" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">{{ $division->division_rank ?? '' }}</div>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-12 mb-2">
                <strong>Public banner HOME / AWAY</strong>
            </div>
            <div class="col-md-2">
                <label><strong>HF:</strong></label>
                <div class="editable-cell" contenteditable="true" data-id="{{ $division->id }}" data-field="h_favs" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">{{ $division->h_favs ?? '0-0' }}</div>
            </div>
            <div class="col-md-2">
                <label><strong>DD HF:</strong></label>
                <div class="editable-cell" contenteditable="true" data-id="{{ $division->id }}" data-field="dd_hf" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">{{ $division->dd_hf ?? '0-0' }}</div>
            </div>
            <div class="col-md-2">
                <label><strong>H Dogs:</strong></label>
                <div class="editable-cell" contenteditable="true" data-id="{{ $division->id }}" data-field="h_dogs" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">{{ $division->h_dogs ?? '0-0' }}</div>
            </div>
            <div class="col-md-2">
                <label><strong>NH Favs:</strong></label>
                <div class="editable-cell" contenteditable="true" data-id="{{ $division->id }}" data-field="r_favs" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">{{ $division->r_favs ?? '0-0' }}</div>
            </div>
            <div class="col-md-2">
                <label><strong>NH Dogs:</strong></label>
                <div class="editable-cell" contenteditable="true" data-id="{{ $division->id }}" data-field="r_dog" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">{{ $division->r_dog ?? '0-0' }}</div>
            </div>
            <div class="col-md-2">
                <label><strong>NH DD:</strong></label>
                <div class="editable-cell" contenteditable="true" data-id="{{ $division->id }}" data-field="dd_rf" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">{{ $division->dd_rf ?? '0-0' }}</div>
            </div>
        </div>
    </div>
</div>
@endforeach
