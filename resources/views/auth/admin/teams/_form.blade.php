{{-- Shared create/edit form. Expects: $team, $sports, $leagues, $action, $method, $submitLabel --}}
@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Please fix the following:</strong>
        <ul class="mb-0 mt-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<form action="{{ $action }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if($method === 'PUT')
        @method('PUT')
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold"><i class="bi bi-info-circle me-2"></i>Team details</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Team ID <span class="text-danger">*</span></label>
                            <input type="number" name="team_id" class="form-control @error('team_id') is-invalid @enderror"
                                   value="{{ old('team_id', $team->team_id) }}" required>
                            <div class="form-text">External/DonBest ID used to join odds &amp; logos.</div>
                            @error('team_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Sport</label>
                            <select name="sport_id" id="sportSelect"
                                    class="form-select @error('sport_id') is-invalid @enderror">
                                <option value="">— Select sport —</option>
                                @foreach($sports as $s)
                                    <option value="{{ $s->sport_id }}" {{ (string) old('sport_id', $team->sport_id) === (string) $s->sport_id ? 'selected' : '' }}>{{ $s->sport_name }}</option>
                                @endforeach
                            </select>
                            @error('sport_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">League</label>
                            <select name="league_id" id="leagueSelect"
                                    class="form-select @error('league_id') is-invalid @enderror">
                                <option value="">— Select league —</option>
                                @foreach($leagues as $l)
                                    <option value="{{ $l->league_id }}" data-sport="{{ $l->sport_id }}"
                                            {{ (string) old('league_id', $team->league_id) === (string) $l->league_id ? 'selected' : '' }}>
                                        {{ $l->league_name }}@if($l->league_abbreviation) ({{ $l->league_abbreviation }})@endif
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text">Filtered by the selected sport.</div>
                            @error('league_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Name (city / short)</label>
                            <input type="text" name="team_name" class="form-control @error('team_name') is-invalid @enderror"
                                   value="{{ old('team_name', $team->team_name) }}" placeholder="e.g. Dallas">
                            @error('team_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Abbreviation</label>
                            <input type="text" name="team_abbreviation" class="form-control @error('team_abbreviation') is-invalid @enderror"
                                   value="{{ old('team_abbreviation', $team->team_abbreviation) }}" placeholder="e.g. DAL">
                            @error('team_abbreviation') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Full name</label>
                            <input type="text" name="team_fullname" class="form-control @error('team_fullname') is-invalid @enderror"
                                   value="{{ old('team_fullname', $team->team_fullname) }}" placeholder="e.g. Dallas Cowboys">
                            @error('team_fullname') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Information</label>
                            <textarea name="team_information" rows="2" class="form-control @error('team_information') is-invalid @enderror"
                                      placeholder="Optional notes">{{ old('team_information', $team->team_information) }}</textarea>
                            @error('team_information') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold"><i class="bi bi-image me-2"></i>Logo</div>
                <div class="card-body text-center">
                    @php
                        $previewLogo = $displayLogo ?? ($team->logo ?? null);
                        $isHelmetPreview = is_string($previewLogo)
                            && (str_contains($previewLogo, 'CFB_Helmets') || str_contains($previewLogo, 'img/helmets/'));

                        // A stored path whose file is gone used to render as a
                        // broken image with no explanation. 71 CFB teams on the
                        // 2026 board point at files that were never added, so
                        // say which path is missing rather than showing a
                        // shattered icon.
                        $previewExists = is_string($previewLogo) && $previewLogo !== ''
                            && is_file(public_path(ltrim(parse_url($previewLogo, PHP_URL_PATH) ?? $previewLogo, '/')));
                        $missingLogoPath = (is_string($previewLogo) && $previewLogo !== '' && ! $previewExists)
                            ? $previewLogo
                            : null;
                        if (! $previewExists) { $previewLogo = null; }
                    @endphp
                    <div class="mb-3">
                        <img id="logoPreview"
                             src="{{ $previewLogo ? asset($previewLogo) : '' }}"
                             alt="Logo preview"
                             class="img-fluid rounded border p-2 bg-light"
                             style="max-height: 140px; {{ $previewLogo ? '' : 'display:none;' }}">
                        <div id="logoPlaceholder" class="rounded border border-dashed p-4 bg-light text-muted"
                             style="{{ $previewLogo ? 'display:none;' : '' }}">
                            <i class="bi bi-image fs-1 d-block mb-1"></i>
                            {{ $missingLogoPath ? 'Logo file not found' : 'No logo yet' }}
                        </div>
                    </div>
                    @if($missingLogoPath)
                        <p class="small text-warning-emphasis text-start mb-3">
                            Nothing on disk at <code>{{ $missingLogoPath }}</code>. Upload a file, or point
                            “Logo path” at one that exists.
                        </p>
                    @endif
                    @if($isHelmetPreview)
                        <p class="small text-muted text-start mb-3">
                            Preview shows the mapped NFL/CFB helmet (same as /odds). Stored logo path below is unchanged unless you upload or edit it.
                        </p>
                    @endif

                    <div class="mb-3 text-start">
                        <label class="form-label">Upload new logo</label>
                        <input type="file" id="logoFile" name="logo_file"
                               accept=".png,.jpg,.jpeg,.gif,.webp,.svg"
                               class="form-control @error('logo_file') is-invalid @enderror">
                        <div class="form-text">PNG, JPG, GIF, WEBP or SVG · max 4 MB. Saved to <code>public/img/logos/</code>.</div>
                        @error('logo_file') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>

                    <div class="text-start">
                        <label class="form-label">Logo path</label>
                        <input type="text" name="logo" class="form-control @error('logo') is-invalid @enderror"
                               value="{{ old('logo', $team->logo) }}" placeholder="img/logos/example.png">
                        <div class="form-text">Auto-filled on upload. You can also point to an existing path (e.g. <code>img/nfllogo/DAL.png</code>). NFL/CFB list &amp; odds prefer mapped helmets when available.</div>
                        @error('logo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>{{ $submitLabel }}</button>
        <a href="{{ route('teams.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>

@push('scripts')
<script>
$(function () {
    // Cascade: show only leagues that belong to the selected sport.
    var sportSelect  = document.getElementById('sportSelect');
    var leagueSelect = document.getElementById('leagueSelect');
    if (sportSelect && leagueSelect) {
        var filterLeagues = function (resetIfHidden) {
            var sport = sportSelect.value;
            Array.prototype.forEach.call(leagueSelect.options, function (opt) {
                if (!opt.value) return; // keep the placeholder
                var match = !sport || opt.getAttribute('data-sport') === sport;
                opt.hidden = !match;
                opt.disabled = !match;
            });
            // If the current league no longer matches the chosen sport, clear it.
            if (resetIfHidden) {
                var sel = leagueSelect.selectedOptions[0];
                if (sel && sel.value && sel.hidden) { leagueSelect.value = ''; }
            }
        };
        sportSelect.addEventListener('change', function () { filterLeagues(true); });
        filterLeagues(false); // initial pass keeps a valid pre-selected league (edit mode)
    }

    var input = document.getElementById('logoFile');
    if (input) {
        input.addEventListener('change', function (e) {
            var file = e.target.files[0];
            if (!file) return;
            var url = URL.createObjectURL(file);
            var img = document.getElementById('logoPreview');
            var ph  = document.getElementById('logoPlaceholder');
            img.src = url;
            img.style.display = '';
            if (ph) ph.style.display = 'none';
        });
    }
});
</script>
@endpush
