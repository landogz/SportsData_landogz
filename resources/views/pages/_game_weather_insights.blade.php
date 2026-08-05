@php
    $slug    = $teamSlug;
    $slugCap = str_replace(['-', '_', ' '], '', ucwords($slug, '-_ '));
    $hasData = (isset($injuries) && $injuries && count($injuries['injured_players'] ?? []) > 0)
            || (isset($margins)  && $margins  && count($margins) > 0);
@endphp

{{-- ── Two separate popup buttons matching the reference layout ── --}}
<div style="display:flex; gap:0; margin-top:8px;">

    {{-- Game Weather button --}}
    <div onclick="openPopup{{ $slugCap }}('weather')" class="{{ $slug }}-weather-btn"
         style="flex:1; cursor:pointer; background-image:url(/img/division.png); background-size:cover; background-position:center;
                border-radius:6px 0 0 6px; padding:14px 16px; display:flex; align-items:center;
                justify-content:space-between; margin-right:4px;">
        <h2 style="padding:0; margin:0; font-size:17px; color:#fff; font-weight:700; letter-spacing:.5px;">Game Weather</h2>
        <div style="width:26px;height:26px;border:2px solid #fff;border-radius:50%;display:flex;align-items:center;justify-content:center;">
            <span style="color:#fff;font-size:13px;margin-left:2px;">&#9654;</span>
        </div>
    </div>

    {{-- Game Insights button --}}
    <div onclick="{{ $hasData ? 'openPopup'.$slugCap.'(\'insights\')' : '' }}" class="{{ $slug }}-insights-btn"
         style="flex:1; cursor:{{ $hasData ? 'pointer' : 'not-allowed' }}; opacity:{{ $hasData ? '1' : '.55' }};
                background-image:url(/img/division.png); background-size:cover; background-position:center;
                border-radius:0 6px 6px 0; padding:14px 16px; display:flex; align-items:center;
                justify-content:space-between;">
        <h2 style="padding:0; margin:0; font-size:17px; color:#fff; font-weight:700; letter-spacing:.5px;">Game Insights</h2>
        <div style="width:26px;height:26px;border:2px solid #fff;border-radius:50%;display:flex;align-items:center;justify-content:center;">
            <span style="color:#fff;font-size:13px;margin-left:2px;">&#9654;</span>
        </div>
    </div>
</div>

{{-- ── Weather Popup Modal ── --}}
<div id="weather-popup-{{ $slug }}"
     style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;z-index:9999;align-items:center;justify-content:center;background:rgba(0,0,0,.5);"
     onclick="if(event.target===this)closePopup{{ $slugCap }}('weather')">
    <div style="background:#fff;border-radius:10px;max-width:500px;width:90%;max-height:80vh;overflow-y:auto;box-shadow:0 8px 32px rgba(0,0,0,.3);">
        <div style="background-image:url(/img/division.png);background-size:cover;border-radius:10px 10px 0 0;padding:14px 18px;display:flex;align-items:center;justify-content:space-between;">
            <h2 style="margin:0;font-size:17px;color:#fff;font-weight:700;">Game Weather</h2>
            <span onclick="closePopup{{ $slugCap }}('weather')" style="color:#fff;font-size:22px;cursor:pointer;line-height:1;">&times;</span>
        </div>
        <div style="padding:16px;">
            <div id="weather-container-{{ $slug }}" class="text-center">
                <div class="d-flex justify-content-center align-items-center mb-3">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
                <p class="text-muted">Loading weather data...</p>
            </div>
        </div>
    </div>
</div>

{{-- ── Insights Popup Modal ── --}}
<div id="insights-popup-{{ $slug }}"
     style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;z-index:9999;align-items:center;justify-content:center;background:rgba(0,0,0,.5);"
     onclick="if(event.target===this)closePopup{{ $slugCap }}('insights')">
    <div style="background:#fff;border-radius:10px;max-width:520px;width:90%;max-height:80vh;overflow-y:auto;box-shadow:0 8px 32px rgba(0,0,0,.3);">
        <div style="background-image:url(/img/division.png);background-size:cover;border-radius:10px 10px 0 0;padding:14px 18px;display:flex;align-items:center;justify-content:space-between;">
            <h2 style="margin:0;font-size:17px;color:#fff;font-weight:700;">Game Insights</h2>
            <span onclick="closePopup{{ $slugCap }}('insights')" style="color:#fff;font-size:22px;cursor:pointer;line-height:1;">&times;</span>
        </div>
        <div style="padding:16px;">
            {{-- Injuries --}}
            <div style="margin-bottom:12px;">
                <h5 style="font-weight:600;font-size:1rem;margin-bottom:8px;">
                    <i class="fas fa-hospital-user me-2"></i> Injuries — {{ $teamDisplayName }}
                </h5>
                @if(isset($injuries) && $injuries && count($injuries['injured_players'] ?? []) > 0)
                    @foreach($injuries['injured_players'] as $player)
                        <div style="padding:4px 10px;background:#f8f9fa;border-radius:4px;border-left:3px solid #dc3545;margin-bottom:4px;display:flex;justify-content:space-between;align-items:center;">
                            <div>
                                <span style="font-weight:600;color:#333;">{{ $player['name'] }}</span>
                                <span style="color:#666;margin-left:8px;font-size:.85rem;">{{ $player['position'] }}</span>
                            </div>
                            @php
                                $sc = match($player['status']) {
                                    'Out'          => '#dc3545',
                                    'Doubtful'     => '#ffc107',
                                    'Questionable' => '#17a2b8',
                                    'Probable'     => '#28a745',
                                    default        => '#6c757d',
                                };
                            @endphp
                            <span style="font-size:.85rem;font-weight:600;color:{{ $sc }};">{{ $player['status'] }}</span>
                        </div>
                    @endforeach
                @else
                    <p style="color:#6c757d;font-size:.9rem;margin:0;">No current injury reports.</p>
                @endif
            </div>

            {{-- Margins --}}
            @if(isset($margins) && $margins && count($margins) > 0)
            <div style="border-top:1px solid #e0e0e0;padding-top:12px;">
                @foreach($margins as $margin)
                    <div class="margin-line">
                        <div class="margin-rating">
                            @if($margin['rating'] == 'Pass')
                                <span class="pass-badge">PASS</span>
                            @else
                                <span class="rating-number">{{ $margin['rating'] }}</span>
                                <div class="stars" style="flex-direction:column;">
                                    @for($i = 1; $i <= $margin['rating']; $i++)
                                        <i class="fas fa-star"></i>
                                    @endfor
                                </div>
                            @endif
                        </div>
                        @if(!empty($margin['team_logo']))
                            <img src="{{ $margin['team_logo'] }}" alt="" class="team-logo">
                        @else
                            <div class="team-logo-fallback">{{ strtoupper(substr($teamDisplayName,0,2)) }}</div>
                        @endif
                        <div class="margin-title">{{ $margin['title'] }}</div>
                        <div class="result-badge result-{{ strtolower($margin['result']) }}">
                            <img src="/img/adds/{{ $margin['image_display'] }}" alt="{{ $margin['result'] }}">
                        </div>
                    </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>

<script>
function openPopup{{ $slugCap }}(type) {
    var weatherLoaded = document.getElementById('weather-container-{{ $slug }}').getAttribute('data-loaded');
    if (type === 'weather') {
        document.getElementById('weather-popup-{{ $slug }}').style.display = 'flex';
        if (!weatherLoaded) {
            loadTeamWeather({{ $teamId }}, '{{ addslashes($teamDisplayName) }}', 'weather-container-{{ $slug }}');
            document.getElementById('weather-container-{{ $slug }}').setAttribute('data-loaded', '1');
        }
    } else {
        document.getElementById('insights-popup-{{ $slug }}').style.display = 'flex';
    }
    document.body.style.overflow = 'hidden';
}
function closePopup{{ $slugCap }}(type) {
    document.getElementById(type === 'weather' ? 'weather-popup-{{ $slug }}' : 'insights-popup-{{ $slug }}').style.display = 'none';
    // Only restore scroll if no other popup is open
    var allPopups = document.querySelectorAll('[id^="weather-popup-"],[id^="insights-popup-"]');
    var anyOpen = Array.from(allPopups).some(function(p){ return p.style.display === 'flex'; });
    if (!anyOpen) document.body.style.overflow = '';
}
</script>
