@php
    $slug    = $teamSlug;
    $slugCap = str_replace(['-', '_', ' '], '', ucwords($slug, '-_ '));
    $hasData = (isset($injuries) && $injuries && count($injuries['injured_players'] ?? []) > 0)
            || (isset($margins)  && $margins  && count($margins) > 0);
@endphp

<div onclick="{{ $hasData ? 'openInsights'.$slugCap.'()' : '' }}"
     style="cursor:{{ $hasData ? 'pointer' : 'not-allowed' }};opacity:{{ $hasData ? '1' : '.55' }};
            background-image:url(/img/division.png);background-size:cover;background-position:center;
            border-radius:6px;padding:14px 16px;margin-top:8px;
            display:flex;align-items:center;justify-content:space-between;">
    <h2 style="padding:0;margin:0;font-size:17px;color:#fff;font-weight:700;letter-spacing:.5px;">Game Insights</h2>
    <div style="width:26px;height:26px;border:2px solid #fff;border-radius:50%;display:flex;align-items:center;justify-content:center;">
        <span style="color:#fff;font-size:13px;margin-left:2px;">&#9654;</span>
    </div>
</div>

{{-- Insights popup modal --}}
<div id="insights-popup-{{ $slug }}"
     style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;z-index:9999;
            align-items:center;justify-content:center;background:rgba(0,0,0,.55);"
     onclick="if(event.target===this)closeInsights{{ $slugCap }}()">
    <div style="background:#fff;border-radius:10px;max-width:520px;width:92%;max-height:80vh;overflow-y:auto;box-shadow:0 8px 32px rgba(0,0,0,.3);">
        <div style="background-image:url(/img/division.png);background-size:cover;border-radius:10px 10px 0 0;
                    padding:14px 18px;display:flex;align-items:center;justify-content:space-between;">
            <h2 style="margin:0;font-size:17px;color:#fff;font-weight:700;">Game Insights</h2>
            <span onclick="closeInsights{{ $slugCap }}()" style="color:#fff;font-size:24px;cursor:pointer;line-height:1;">&times;</span>
        </div>
        <div style="padding:16px;">
            {{-- Injuries --}}
            <h5 style="font-weight:600;font-size:1rem;margin-bottom:10px;">
                <i class="fas fa-hospital-user me-2"></i> Injuries — {{ $teamDisplayName }}
            </h5>
            @if(isset($injuries) && $injuries && count($injuries['injured_players'] ?? []) > 0)
                @foreach($injuries['injured_players'] as $player)
                    @php
                        $sc = match($player['status']) {
                            'Out'          => '#dc3545',
                            'Doubtful'     => '#ffc107',
                            'Questionable' => '#17a2b8',
                            'Probable'     => '#28a745',
                            default        => '#6c757d',
                        };
                    @endphp
                    <div style="padding:4px 10px;background:#f8f9fa;border-radius:4px;border-left:3px solid #dc3545;
                                margin-bottom:4px;display:flex;justify-content:space-between;align-items:center;">
                        <div>
                            <span style="font-weight:600;color:#333;">{{ $player['name'] }}</span>
                            <span style="color:#666;margin-left:8px;font-size:.85rem;">{{ $player['position'] }}</span>
                        </div>
                        <span style="font-size:.85rem;font-weight:600;color:{{ $sc }};">{{ $player['status'] }}</span>
                    </div>
                @endforeach
            @else
                <p style="color:#6c757d;font-size:.9rem;margin:0 0 12px;">No current injury reports.</p>
            @endif

            {{-- Margins --}}
            @if(isset($margins) && $margins && count($margins) > 0)
            <div style="border-top:1px solid #e0e0e0;margin-top:10px;padding-top:12px;">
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
function openInsights{{ $slugCap }}() {
    document.getElementById('insights-popup-{{ $slug }}').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}
function closeInsights{{ $slugCap }}() {
    document.getElementById('insights-popup-{{ $slug }}').style.display = 'none';
    document.body.style.overflow = '';
}
</script>
