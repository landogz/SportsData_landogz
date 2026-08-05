@php
    $slug    = $teamSlug;
    $slugCap = str_replace(['-', '_', ' '], '', ucwords($slug, '-_ '));
@endphp

<div onclick="openWeather{{ $slugCap }}()"
     style="cursor:pointer;background-image:url(/img/division.png);background-size:cover;background-position:center;
            border-radius:6px;padding:14px 16px;margin-top:8px;
            display:flex;align-items:center;justify-content:space-between;">
    <h2 style="padding:0;margin:0;font-size:17px;color:#fff;font-weight:700;letter-spacing:.5px;">Game Weather</h2>
    <div style="width:26px;height:26px;border:2px solid #fff;border-radius:50%;display:flex;align-items:center;justify-content:center;">
        <span style="color:#fff;font-size:13px;margin-left:2px;">&#9654;</span>
    </div>
</div>

{{-- Weather popup modal --}}
<div id="weather-popup-{{ $slug }}"
     style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;z-index:9999;
            align-items:center;justify-content:center;background:rgba(0,0,0,.55);"
     onclick="if(event.target===this)closeWeather{{ $slugCap }}()">
    <div style="background:#fff;border-radius:10px;max-width:500px;width:92%;max-height:80vh;overflow-y:auto;box-shadow:0 8px 32px rgba(0,0,0,.3);">
        <div style="background-image:url(/img/division.png);background-size:cover;border-radius:10px 10px 0 0;
                    padding:14px 18px;display:flex;align-items:center;justify-content:space-between;">
            <h2 style="margin:0;font-size:17px;color:#fff;font-weight:700;">Game Weather</h2>
            <span onclick="closeWeather{{ $slugCap }}()" style="color:#fff;font-size:24px;cursor:pointer;line-height:1;">&times;</span>
        </div>
        <div style="padding:16px;">
            <div id="weather-container-{{ $slug }}" class="text-center">
                <div class="d-flex justify-content-center align-items-center mb-3">
                    <div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>
                </div>
                <p class="text-muted">Loading weather data...</p>
            </div>
        </div>
    </div>
</div>

<script>
function openWeather{{ $slugCap }}() {
    var el = document.getElementById('weather-popup-{{ $slug }}');
    el.style.display = 'flex';
    if (!el.getAttribute('data-loaded')) {
        loadTeamWeather({{ $teamId }}, '{{ addslashes($teamDisplayName) }}', 'weather-container-{{ $slug }}');
        el.setAttribute('data-loaded', '1');
    }
    document.body.style.overflow = 'hidden';
}
function closeWeather{{ $slugCap }}() {
    document.getElementById('weather-popup-{{ $slug }}').style.display = 'none';
    document.body.style.overflow = '';
}
</script>
