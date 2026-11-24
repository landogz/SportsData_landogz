@extends('auth.layouts')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

<!-- Professional Styles -->
<style>
    .page-header {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        color: white;
        padding: 2rem 0;
        margin-bottom: 2rem;
        border-radius: 0 0 20px 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    .page-header h1 {
        font-weight: 700;
        font-size: 2.2rem;
        margin: 0;
        text-shadow: 0 2px 4px rgba(0,0,0,0.3);
    }
    
    .breadcrumb {
        background: transparent;
        padding: 0;
        margin: 0;
        font-size: 0.9rem;
        opacity: 0.9;
    }
    
    .breadcrumb-item + .breadcrumb-item::before {
        content: ">";
        color: rgba(255,255,255,0.7);
    }
    
    .breadcrumb-item a {
        color: rgba(255,255,255,0.9);
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    .breadcrumb-item a:hover {
        color: white;
        text-decoration: underline;
        opacity: 1;
    }
    
    .breadcrumb-item.active {
        color: white;
    }
    
    .main-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        border: none;
        overflow: hidden;
        margin-bottom: 2rem;
    }
    
    .section-header {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-bottom: 3px solid #007bff;
        padding: 1.5rem 2rem;
        margin: 0;
    }
    
    .section-title {
        font-weight: 700;
        color: #2c3e50;
        font-size: 1.3rem;
        margin: 0;
        display: flex;
        align-items: center;
    }
    
    .section-title i {
        margin-right: 0.75rem;
        color: #007bff;
        font-size: 1.4rem;
    }
    
    .form-control, .form-select {
        border-radius: 10px;
        border: 2px solid #e9ecef;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
        font-size: 0.95rem;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }
    
    .form-label {
        font-weight: 600;
        color: #495057;
        margin-bottom: 0.5rem;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        border: none;
        border-radius: 10px;
        padding: 0.75rem 2rem;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(0, 123, 255, 0.3);
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 123, 255, 0.4);
    }
    
    .image-preview {
        max-width: 300px;
        max-height: 300px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        margin-top: 1rem;
    }
    
    .team-logo-preview {
        width: 50px;
        height: 50px;
        object-fit: contain;
        border-radius: 5px;
        border: 2px solid #e9ecef;
    }

    .hs-photo-library {
        margin-top: 0.85rem;
        padding: 0.75rem;
        border: 1px solid #e9ecef;
        border-radius: 12px;
        background: #f8fafc;
    }
    .hs-photo-library-title {
        font-size: 0.8rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #64748b;
        margin-bottom: 0.6rem;
    }
    .hs-photo-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(72px, 1fr));
        gap: 8px;
        max-height: 220px;
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
        padding-right: 2px;
    }
    .hs-photo-tile {
        appearance: none;
        border: 2px solid #e2e8f0;
        background: #fff;
        border-radius: 10px;
        padding: 4px;
        cursor: pointer;
        min-height: 72px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 4px;
        transition: border-color .15s ease, box-shadow .15s ease;
        -webkit-tap-highlight-color: transparent;
        touch-action: manipulation;
    }
    .hs-photo-tile:hover,
    .hs-photo-tile:focus-visible {
        border-color: #007bff;
        box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.18);
        outline: none;
    }
    .hs-photo-tile.is-selected {
        border-color: #007bff;
        box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.22);
    }
    .hs-photo-tile img {
        width: 56px;
        height: 56px;
        object-fit: contain;
        display: block;
    }
    .hs-jumbotron-opts {
        display: flex;
        gap: 0.65rem;
        flex-wrap: wrap;
        margin-top: 0.85rem;
    }
    .hs-jumbotron-opt {
        display: flex;
        flex-direction: column;
        gap: 0.3rem;
        flex: 1 1 200px;
        min-width: 0;
    }
    .hs-jumbotron-opt label {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #64748b;
        margin: 0;
    }
    .hs-jumbotron-opt select {
        width: 100%;
        min-height: 44px;
        border: 1px solid #d0d5dd;
        border-radius: 10px;
        padding: 0.5rem 0.75rem;
        font-weight: 600;
        color: #0b2545;
        background: #f8fafc;
    }
    .hs-jumbotron-opt select:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
    .hs-jumbotron-opt-hint {
        flex: 1 1 100%;
        min-width: 0;
        font-size: 11px;
        line-height: 1.35;
        color: #64748b;
        margin: 0;
    }
    .hs-photo-tile span {
        font-size: 9px;
        line-height: 1.1;
        color: #64748b;
        text-align: center;
        max-width: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    @media (max-width: 575.98px) {
        .hs-photo-grid {
            grid-template-columns: repeat(auto-fill, minmax(64px, 1fr));
            max-height: 180px;
        }
        .hs-photo-tile { min-height: 64px; }
        .hs-photo-tile img { width: 48px; height: 48px; }
    }
</style>

<div class="container-fluid">
    <!-- Professional Header -->
    <div class="page-header">
        <div class="p-2">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active">Home Settings</li>
                </ol>
            </nav>
            <h1>Home Settings</h1>
        </div>
    </div>

    <div class="main-card">
        <div class="section-header">
            <h5 class="section-title">
                <i class="bi bi-gear"></i>
                Edit Home Settings
            </h5>
        </div>
        
        <div class="card-body p-4">
            <form id="homeSettingsForm" enctype="multipart/form-data">
                @csrf
                
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" 
                               value="{{ $homeSettings->Title ?? '' }}" required>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="5" required>{{ $homeSettings->Description ?? '' }}</textarea>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="team_id" class="form-label">Team</label>
                        <div class="d-flex align-items-center gap-2">
                            <select class="form-select select2" id="team_id" name="team_id" style="width: 100%; flex: 1;">
                                <option value="0">-- Select Team --</option>
                                @foreach($allTeams as $team)
                                    @php
                                        $leagueAbbr = $team->league_abbreviation ?? '';
                                        $sportName = $team->sport_name ?? '';
                                        $displayText = $team->team_fullname ?? $team->team_name;
                                        if ($leagueAbbr && $sportName) {
                                            $displayText .= ' - ' . $leagueAbbr . ' (' . $sportName . ')';
                                        } elseif ($leagueAbbr) {
                                            $displayText .= ' - ' . $leagueAbbr;
                                        } elseif ($sportName) {
                                            $displayText .= ' (' . $sportName . ')';
                                        }
                                    @endphp
                                    <option value="{{ $team->team_id }}" 
                                            data-logo="{{ asset($team->logo) }}"
                                            {{ ($homeSettings->Team_ID ?? 0) == $team->team_id ? 'selected' : '' }}>
                                        {{ $displayText }}
                                    </option>
                                @endforeach
                            </select>
                            <div id="team_logo_preview" style="display: none; flex-shrink: 0;">
                                <img src="" alt="Team Logo" class="team-logo-preview" id="team_logo_img">
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="image" class="form-label">Image</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        @if(isset($homeSettings->Image) && $homeSettings->Image != '0' && $homeSettings->Image != '')
                            <div class="mt-2">
                                <p class="text-muted mb-1">Current Image:</p>
                                <img src="{{ asset('storage/' . $homeSettings->Image) }}" alt="Current Image" class="image-preview">
                            </div>
                        @endif
                        <div id="image_preview" class="mt-2" style="display: none;">
                            <p class="text-muted mb-1">New Image Preview:</p>
                            <img src="" alt="Image Preview" class="image-preview" id="image_preview_img">
                        </div>
                    </div>
                </div>

                <hr class="my-4">
                <h6 class="fw-bold text-secondary mb-3">
                    <i class="bi bi-display me-2"></i>Homepage V2 — Hero Scoreboard
                </h6>
                @php
                    $jumbotronPath = trim((string) ($homeSettings->Hero_Jumbotron ?? ''));
                    $logoPath = trim((string) ($homeSettings->Hero_Scoreboard_Logo ?? ''));
                    $jumbotronUrl = $heroJumbotronUrl ?? asset('img/homepage-v2/jumbotron-underside.jpg');
                    $logoUrl = $heroScoreboardLogoUrl ?? asset('img/SportsData_NFL.png');
                    $logoPos = strtolower(trim((string) ($homeSettings->Hero_Scoreboard_Logo_Position ?? 'bottom'))) === 'top' ? 'top' : 'bottom';
                    $logoHidden = (bool) ($homeSettings->Hero_Scoreboard_Logo_Hidden ?? false);
                    $heroJumbotronLibrary = $heroJumbotronLibrary ?? [];
                    $heroLogoLibrary = $heroLogoLibrary ?? [];
                    $jumbotronFitModes = \App\Services\RomperLobby\RomperMarqueeContentService::FIT_MODES;
                    $jumbotronFocalPoints = \App\Services\RomperLobby\RomperMarqueeContentService::FOCAL_POINTS;
                    $marqueeContent = app(\App\Services\RomperLobby\RomperMarqueeContentService::class);
                    // House default for the underside plate is cover (marquee default is contain).
                    $rawJumbotronFit = strtolower(trim((string) ($homeSettings->Hero_Jumbotron_Fit ?? '')));
                    $jumbotronFit = isset($jumbotronFitModes[$rawJumbotronFit]) ? $rawJumbotronFit : 'cover';
                    $jumbotronFocal = $marqueeContent->sanitizeFocal($homeSettings->Hero_Jumbotron_Focal ?? 'center');
                    $jumbotronFitHint = match ($jumbotronFit) {
                        'fill' => 'Stretch fills the whole box, so focus does not apply — the photo may look squashed.',
                        'contain', 'scale-down' => 'The whole photo shows, so focus decides where it sits inside the box.',
                        default => 'Focus keeps this part of the photo when the hero crops it.',
                    };
                @endphp
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="hero_jumbotron" class="form-label">Jumbotron Underside Image</label>
                        <input type="file" class="form-control" id="hero_jumbotron" name="hero_jumbotron" accept="image/*">
                        {{-- Keep last library/upload path so a re-save without re-picking still posts it. --}}
                        <input type="hidden" name="hero_jumbotron_library" id="hero_jumbotron_library" value="{{ $jumbotronPath }}">
                        <small class="text-muted">Arena scoreboard / underside photo behind the hero KPI hang. Upload a new file or pick from the library (e.g. <code>img/homepage-v2/jumbotron-underside.jpg</code>). File inputs never show the saved name — use Current / library selection below.</small>
                        <div class="hs-jumbotron-opts" data-hs-jumbotron-opts>
                            <div class="hs-jumbotron-opt">
                                <label for="hero_jumbotron_fit">Fill</label>
                                <select id="hero_jumbotron_fit" name="hero_jumbotron_fit" data-hs-jumbotron-fit>
                                    @foreach($jumbotronFitModes as $fitValue => $fitLabel)
                                        {{-- Laravel 8: no @selected — use classic selected attribute. --}}
                                        <option value="{{ $fitValue }}" {{ $jumbotronFit === $fitValue ? 'selected' : '' }}>{{ $fitLabel }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="hs-jumbotron-opt">
                                <label for="hero_jumbotron_focal">Focus</label>
                                <select id="hero_jumbotron_focal" name="hero_jumbotron_focal" data-hs-jumbotron-focal {{ $jumbotronFit === 'fill' ? 'disabled' : '' }}>
                                    @foreach($jumbotronFocalPoints as $focalValue => $focalLabel)
                                        <option value="{{ $focalValue }}" {{ $jumbotronFocal === $focalValue ? 'selected' : '' }}>{{ $focalLabel }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <p class="hs-jumbotron-opt-hint" data-hs-jumbotron-hint>{{ $jumbotronFitHint }}</p>
                        </div>
                        <div class="mt-2">
                            <p class="text-muted mb-1">Current:</p>
                            <img src="{{ $jumbotronUrl }}" alt="Jumbotron underside" class="image-preview" id="hero_jumbotron_current_img" data-hs-current-path="{{ $jumbotronPath }}" style="object-fit:{{ $jumbotronFit }};object-position:{{ $jumbotronFocal }};">
                        </div>
                        <div id="hero_jumbotron_preview" class="mt-2" style="display: none;">
                            <p class="text-muted mb-1">New Preview:</p>
                            <img src="" alt="Jumbotron preview" class="image-preview" id="hero_jumbotron_preview_img" style="object-fit:{{ $jumbotronFit }};object-position:{{ $jumbotronFocal }};">
                        </div>
                        @if(count($heroJumbotronLibrary))
                            <div class="hs-photo-library" data-hs-library="jumbotron">
                                <div class="hs-photo-library-title">Photo library</div>
                                <div class="hs-photo-grid" role="listbox" aria-label="Jumbotron underside library">
                                    @foreach($heroJumbotronLibrary as $tile)
                                        <button type="button"
                                                class="hs-photo-tile{{ $jumbotronPath === $tile['path'] ? ' is-selected' : '' }}"
                                                data-hs-pick="jumbotron"
                                                data-path="{{ $tile['path'] }}"
                                                data-url="{{ $tile['url'] }}"
                                                title="{{ $tile['label'] }}"
                                                aria-label="Select {{ $tile['label'] }}">
                                            <img src="{{ $tile['url'] }}" alt="">
                                            <span>{{ $tile['label'] }}</span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="hero_scoreboard_logo" class="form-label">Scoreboard Logo</label>
                        <input type="file" class="form-control" id="hero_scoreboard_logo" name="hero_scoreboard_logo" accept="image/*">
                        <input type="hidden" name="hero_scoreboard_logo_library" id="hero_scoreboard_logo_library" value="{{ $logoPath }}">
                        <small class="text-muted">Shield / crest on the jumbotron — also used in the Homepage V2 footer. Upload or pick a main logo (e.g. <code>img/MLBGroupOrange.png</code>). File inputs never show the saved name — use Current / library selection below.</small>
                        <div class="mt-2">
                            <p class="text-muted mb-1">Current:</p>
                            <img src="{{ $logoUrl }}" alt="Scoreboard logo" class="image-preview" id="hero_scoreboard_logo_current_img" style="max-width: 140px; max-height: 140px;" data-hs-current-path="{{ $logoPath }}">
                        </div>
                        <div id="hero_scoreboard_logo_preview" class="mt-2" style="display: none;">
                            <p class="text-muted mb-1">New Preview:</p>
                            <img src="" alt="Logo preview" class="image-preview" id="hero_scoreboard_logo_preview_img" style="max-width: 140px; max-height: 140px;">
                        </div>
                        @if(count($heroLogoLibrary))
                            <div class="hs-photo-library" data-hs-library="logo">
                                <div class="hs-photo-library-title">Main logos library</div>
                                <div class="hs-photo-grid" role="listbox" aria-label="Scoreboard logo library">
                                    @foreach($heroLogoLibrary as $tile)
                                        <button type="button"
                                                class="hs-photo-tile{{ $logoPath === $tile['path'] ? ' is-selected' : '' }}"
                                                data-hs-pick="logo"
                                                data-path="{{ $tile['path'] }}"
                                                data-url="{{ $tile['url'] }}"
                                                title="{{ $tile['label'] }}"
                                                aria-label="Select {{ $tile['label'] }}">
                                            <img src="{{ $tile['url'] }}" alt="">
                                            <span>{{ $tile['label'] }}</span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                        <div class="mt-3">
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" role="switch"
                                       name="hero_scoreboard_logo_hidden" id="hero_scoreboard_logo_hidden"
                                       value="1" {{ $logoHidden ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="hero_scoreboard_logo_hidden">
                                    Hide logo on Homepage V2
                                </label>
                                <div class="form-text">Removes the crest from the hero hang and footer. Upload / library pick stays saved for when you turn it back on.</div>
                            </div>
                            <label class="form-label d-block">Logo position on Homepage V2</label>
                            <div class="d-flex flex-wrap gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="hero_scoreboard_logo_position" id="logo_pos_bottom" value="bottom" {{ $logoPos === 'bottom' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="logo_pos_bottom">Bottom (underside hang)</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="hero_scoreboard_logo_position" id="logo_pos_top" value="top" {{ $logoPos === 'top' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="logo_pos_top">Top</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">
                <h6 class="fw-bold text-secondary mb-3">
                    <i class="bi bi-signpost-split me-2"></i>Homepage V2 — Top escape links
                </h6>
                @php
                    $escapeDefaults = [
                        1 => ['label' => 'Login', 'url' => '/login'],
                        2 => ['label' => 'Register', 'url' => '/register'],
                        3 => ['label' => 'SDXperts', 'url' => 'https://www.playbooksports.com/sdexperts/'],
                        4 => ['label' => 'Odds', 'url' => '/odds'],
                    ];
                    $escapePresets = [
                        ['label' => 'Login', 'url' => '/login'],
                        ['label' => 'Register', 'url' => '/register'],
                        ['label' => 'SDXperts', 'url' => 'https://www.playbooksports.com/sdexperts/'],
                        ['label' => 'Odds', 'url' => '/odds'],
                        ['label' => 'Member', 'url' => '/member'],
                        ['label' => '2 Mins Matrix', 'url' => '/2mins-matrix'],
                        ['label' => 'Marquee', 'url' => '/romper-marquee'],
                        ['label' => 'Blog', 'url' => '/blog'],
                        ['label' => 'Romper Lobby', 'url' => '/romper-lobby'],
                    ];
                @endphp
                <p class="text-muted small mb-3">
                    Top strip on the homepage: <strong>menu | Member | SDXperts | Odds | LOGIN / Hi Name</strong>.
                    Link 3–4 control SDXperts and Odds (path or full <code>https://</code> URL). Link 1–2 (Login/Register) are unused — auth is a single chip: <em>LOGIN</em> when logged out, <em>Hi FirstName</em> when logged in. Sign out lives in the side menu only.
                </p>
                <div class="row">
                    @foreach($escapeDefaults as $slot => $fallback)
                        @php
                            $eLabel = trim((string) ($homeSettings->{"Hero_Escape{$slot}_Label"} ?? '')) ?: $fallback['label'];
                            $eUrl = trim((string) ($homeSettings->{"Hero_Escape{$slot}_Url"} ?? '')) ?: $fallback['url'];
                            $eEnabledRaw = $homeSettings->{"Hero_Escape{$slot}_Enabled"} ?? true;
                            $eEnabled = $eEnabledRaw === null
                                ? true
                                : (filter_var($eEnabledRaw, FILTER_VALIDATE_BOOLEAN) || $eEnabledRaw === 1 || $eEnabledRaw === '1');
                        @endphp
                        <div class="col-md-6 col-xl-3 mb-3">
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                <label class="form-label fw-semibold mb-0">Link {{ $slot }}</label>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" role="switch"
                                           name="hero_escape{{ $slot }}_enabled"
                                           id="hero_escape{{ $slot }}_enabled"
                                           value="1"
                                           {{ $eEnabled ? 'checked' : '' }}>
                                    <label class="form-check-label small" for="hero_escape{{ $slot }}_enabled">
                                        {{ $eEnabled ? 'Enabled' : 'Disabled' }}
                                    </label>
                                </div>
                            </div>
                            <input type="text" class="form-control mb-2"
                                   name="hero_escape{{ $slot }}_label" id="hero_escape{{ $slot }}_label"
                                   value="{{ $eLabel }}" maxlength="80" placeholder="{{ $fallback['label'] }}">
                            <input type="text" class="form-control"
                                   name="hero_escape{{ $slot }}_url" id="hero_escape{{ $slot }}_url"
                                   value="{{ $eUrl }}" maxlength="500" placeholder="{{ $fallback['url'] }}">
                            <div class="d-flex flex-wrap gap-1 mt-2">
                                @foreach($escapePresets as $preset)
                                    <button type="button" class="btn btn-sm btn-outline-secondary"
                                            data-hs-escape-fill="{{ $slot }}"
                                            data-label="{{ $preset['label'] }}"
                                            data-url="{{ $preset['url'] }}">
                                        {{ $preset['label'] }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <hr class="my-4">
                <h6 class="fw-bold text-secondary mb-3">
                    <i class="bi bi-link-45deg me-2"></i>Homepage V2 — Hero CTAs
                </h6>
                @php
                    $cta1Label = trim((string) ($homeSettings->Hero_Cta1_Label ?? '')) ?: 'View Odds';
                    $cta1Url = trim((string) ($homeSettings->Hero_Cta1_Url ?? '')) ?: '/odds';
                    $cta2Label = trim((string) ($homeSettings->Hero_Cta2_Label ?? '')) ?: 'Explore Lobby';
                    $cta2Url = trim((string) ($homeSettings->Hero_Cta2_Url ?? '')) ?: '/romper-lobby';
                    if (strcasecmp($cta2Label, 'Explore Blog') === 0 && in_array($cta2Url, ['/blog', 'blog'], true)) {
                        $cta2Label = 'Explore Lobby';
                        $cta2Url = '/romper-lobby';
                    }
                    $ctaPresets = [
                        ['label' => 'View Odds', 'url' => '/odds'],
                        ['label' => 'Explore Lobby', 'url' => '/romper-lobby'],
                        ['label' => 'Marquee', 'url' => '/romper-marquee'],
                        ['label' => '2 Mins Matrix', 'url' => '/2mins-matrix'],
                        ['label' => 'NBA 4 Core', 'url' => '/nba4core'],
                        ['label' => 'Login', 'url' => '/login'],
                        ['label' => 'Register', 'url' => '/register'],
                        ['label' => 'Romper Lobby', 'url' => '/romper-lobby'],
                    ];
                @endphp
                <p class="text-muted small mb-3">
                    Two main buttons under the homepage headline. Use a site path (<code>/odds</code>) or a full <code>https://</code> URL. Tap a preset to fill a button.
                </p>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">CTA 1 (solid)</label>
                        <input type="text" class="form-control mb-2" name="hero_cta1_label" id="hero_cta1_label"
                               value="{{ $cta1Label }}" maxlength="80" placeholder="View Odds">
                        <input type="text" class="form-control" name="hero_cta1_url" id="hero_cta1_url"
                               value="{{ $cta1Url }}" maxlength="500" placeholder="/odds">
                        <div class="d-flex flex-wrap gap-2 mt-2" data-hs-cta-presets="1">
                            @foreach($ctaPresets as $preset)
                                <button type="button" class="btn btn-sm btn-outline-secondary"
                                        data-hs-cta-fill="1"
                                        data-label="{{ $preset['label'] }}"
                                        data-url="{{ $preset['url'] }}">
                                    {{ $preset['label'] }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">CTA 2 (outline)</label>
                        <input type="text" class="form-control mb-2" name="hero_cta2_label" id="hero_cta2_label"
                               value="{{ $cta2Label }}" maxlength="80" placeholder="Explore Lobby">
                        <input type="text" class="form-control" name="hero_cta2_url" id="hero_cta2_url"
                               value="{{ $cta2Url }}" maxlength="500" placeholder="/romper-lobby">
                        <div class="d-flex flex-wrap gap-2 mt-2" data-hs-cta-presets="2">
                            @foreach($ctaPresets as $preset)
                                <button type="button" class="btn btn-sm btn-outline-secondary"
                                        data-hs-cta-fill="2"
                                        data-label="{{ $preset['label'] }}"
                                        data-url="{{ $preset['url'] }}">
                                    {{ $preset['label'] }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i>Save Settings
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Load jQuery first, then Select2
    if (typeof $ === 'undefined') {
        const jqueryScript = document.createElement('script');
        jqueryScript.src = 'https://code.jquery.com/jquery-3.7.1.min.js';
        jqueryScript.onload = function() {
            // Load Select2 after jQuery
            const select2Script = document.createElement('script');
            select2Script.src = 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js';
            select2Script.onload = function() {
                initializeSelect2();
                initializePage();
            };
            document.head.appendChild(select2Script);
        };
        document.head.appendChild(jqueryScript);
    } else {
        // jQuery is already loaded, load Select2
        const select2Script = document.createElement('script');
        select2Script.src = 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js';
        select2Script.onload = function() {
            initializeSelect2();
            initializePage();
        };
        document.head.appendChild(select2Script);
    }
    
    function initializeSelect2() {
        // Initialize Select2
        $('.select2').select2({
            placeholder: '-- Select Team --',
            allowClear: true,
            width: '100%'
        });
        
        // Show team logo when team is selected
        $('#team_id').on('change', function() {
            var selectedOption = $(this).find('option:selected');
            var logoUrl = selectedOption.data('logo');
            var teamId = $(this).val();
            
            if (teamId && teamId != '0' && logoUrl) {
                $('#team_logo_img').attr('src', logoUrl);
                $('#team_logo_preview').show();
            } else {
                $('#team_logo_preview').hide();
            }
        });
        
        // Trigger change on page load if team is already selected
        if ($('#team_id').val() && $('#team_id').val() != '0') {
            $('#team_id').trigger('change');
        }
    }
    
    function initializePage() {
        // Image preview
        $('#image').on('change', function(e) {
            var file = e.target.files[0];
            if (file) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#image_preview_img').attr('src', e.target.result);
                    $('#image_preview').show();
                };
                reader.readAsDataURL(file);
            } else {
                $('#image_preview').hide();
            }
        });

        function bindFilePreview(inputId, wrapId, imgId) {
            $('#' + inputId).on('change', function(e) {
                var file = e.target.files[0];
                if (file) {
                    var reader = new FileReader();
                    reader.onload = function(ev) {
                        $('#' + imgId).attr('src', ev.target.result);
                        $('#' + wrapId).show();
                    };
                    reader.readAsDataURL(file);
                } else {
                    $('#' + wrapId).hide();
                }
            });
        }
        bindFilePreview('hero_jumbotron', 'hero_jumbotron_preview', 'hero_jumbotron_preview_img');
        bindFilePreview('hero_scoreboard_logo', 'hero_scoreboard_logo_preview', 'hero_scoreboard_logo_preview_img');

        // Same Fill / Focus pairing as /romper-lobby-marquee-photos.
        (function jumbotronFitFocus() {
            var fitEl = document.querySelector('[data-hs-jumbotron-fit]');
            var focalEl = document.querySelector('[data-hs-jumbotron-focal]');
            var hintEl = document.querySelector('[data-hs-jumbotron-hint]');
            if (!fitEl || !focalEl) return;

            function hintFor(fit) {
                if (fit === 'fill') {
                    return 'Stretch fills the whole box, so focus does not apply — the photo may look squashed.';
                }
                if (fit === 'contain' || fit === 'scale-down') {
                    return 'The whole photo shows, so focus decides where it sits inside the box.';
                }
                return 'Focus keeps this part of the photo when the hero crops it.';
            }

            function sync() {
                var fit = String(fitEl.value || 'cover');
                var focal = String(focalEl.value || 'center');
                focalEl.disabled = fit === 'fill';
                if (hintEl) hintEl.textContent = hintFor(fit);
                ['#hero_jumbotron_current_img', '#hero_jumbotron_preview_img'].forEach(function (sel) {
                    var img = document.querySelector(sel);
                    if (!img) return;
                    img.style.objectFit = fit;
                    img.style.objectPosition = focal;
                });
            }

            fitEl.addEventListener('change', sync);
            focalEl.addEventListener('change', sync);
            sync();
        })();

        // File upload clears library pick; library pick clears the file input.
        $('#hero_jumbotron').on('change', function() {
            if (this.files && this.files.length) {
                $('#hero_jumbotron_library').val('');
                $('[data-hs-pick="jumbotron"]').removeClass('is-selected');
            }
        });
        $('#hero_scoreboard_logo').on('change', function() {
            if (this.files && this.files.length) {
                $('#hero_scoreboard_logo_library').val('');
                $('[data-hs-pick="logo"]').removeClass('is-selected');
            }
        });

        $(document).on('click', '[data-hs-pick]', function() {
            var $btn = $(this);
            var kind = $btn.data('hs-pick');
            var path = $btn.data('path');
            var url = $btn.data('url');
            if (!path || !url) return;

            if (kind === 'jumbotron') {
                $('#hero_jumbotron').val('');
                $('#hero_jumbotron_library').val(path);
                $('#hero_jumbotron_preview_img').attr('src', url);
                $('#hero_jumbotron_preview').show();
                $('#hero_jumbotron_current_img').attr('src', url);
                $('[data-hs-pick="jumbotron"]').removeClass('is-selected');
            } else if (kind === 'logo') {
                $('#hero_scoreboard_logo').val('');
                $('#hero_scoreboard_logo_library').val(path);
                $('#hero_scoreboard_logo_preview_img').attr('src', url);
                $('#hero_scoreboard_logo_preview').show();
                $('#hero_scoreboard_logo_current_img').attr('src', url);
                $('[data-hs-pick="logo"]').removeClass('is-selected');
            }
            $btn.addClass('is-selected');
        });

        $(document).on('click', '[data-hs-cta-fill]', function() {
            var slot = String($(this).data('hs-cta-fill') || '');
            var label = $(this).data('label');
            var url = $(this).data('url');
            if (!slot || !label || !url) return;
            $('#hero_cta' + slot + '_label').val(label);
            $('#hero_cta' + slot + '_url').val(url);
        });

        $(document).on('click', '[data-hs-escape-fill]', function() {
            var slot = String($(this).data('hs-escape-fill') || '');
            var label = $(this).data('label');
            var url = $(this).data('url');
            if (!slot || !label || !url) return;
            $('#hero_escape' + slot + '_label').val(label);
            $('#hero_escape' + slot + '_url').val(url);
        });

        $(document).on('change', '[id^="hero_escape"][id$="_enabled"]', function() {
            var $label = $(this).siblings('label.form-check-label');
            if ($label.length) {
                $label.text(this.checked ? 'Enabled' : 'Disabled');
            }
        });

        function toast(icon, title) {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: icon,
                title: title,
                showConfirmButton: false,
                timer: 2500,
                timerProgressBar: true
            });
        }
        
        // Form submission
        $('#homeSettingsForm').on('submit', function(e) {
            e.preventDefault();

            // Disabled Focus is skipped by FormData; re-enable so Stretch still keeps the saved value.
            var focalSel = document.querySelector('[data-hs-jumbotron-focal]');
            var focalWasDisabled = focalSel && focalSel.disabled;
            if (focalWasDisabled) focalSel.disabled = false;
            var formData = new FormData(this);
            if (focalWasDisabled) focalSel.disabled = true;
            
            $.ajax({
                url: '{{ route("home.settings.update") }}',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        toast('success', response.message || 'Home settings updated successfully!');
                        setTimeout(function() { location.reload(); }, 900);
                    } else {
                        toast('error', response.message || 'Failed to update home settings.');
                    }
                },
                error: function(xhr) {
                    var errorMessage = 'An error occurred while updating home settings.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    toast('error', errorMessage);
                }
            });
        });
    }
});
</script>

@endsection

