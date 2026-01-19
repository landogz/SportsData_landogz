<style>
    /* Weather Card Styles */
.weather-card {
    background: #ffffff;
    border: 2px solid #007A33;
    border-radius: 12px;
    padding: 20px;
    max-width: 500px;
    margin: 20px auto;
    font-family: Arial, sans-serif;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.weather-header {
    border-bottom: 2px solid #BA9653;
    margin-bottom: 15px;
    padding-bottom: 5px;
}

.weather-team {
    font-size: 1.5rem;
    color: #007A33;
    margin: 0;
}

.weather-content {
    font-size: 0.95rem;
    line-height: 1.4;
    color: #333;
}

.weather-forecast {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 12px;
    font-weight: bold;
}

.weather-icon {
    width: 40px;
    height: 40px;
}

.weather-detail {
    margin: 6px 0;
}

.label {
    font-weight: bold;
    color: #000000ff;
    margin-right: 6px;
}

.value {
    color: #444;
}

    .site-foe td{
        color: white !important;
    }
    .table_ou tr td:nth-child(7) {
    text-align: center !important;    
    padding: 0px !important;
}
.categories-border-right-header{
    border-right: none !important;
}

.text-center{
    text-align: center !important;
}
.second-column-background{
    background-color: white;
    color: black;
}

.blue-table table tbody tr .first-column {
    font-size: 10px !important;
}

div.blue-table table tbody tr td.first-column {
    font-size: 10px !important;
}

@media (max-width: 768px) {
    .blue-table table tbody tr td.first-column {
        font-size: 9px !important;
    }
    
    .blue-table table tbody tr td {
        font-size: 9px !important;
    }
}

.rvng-column-locked {
    background-color: #f8f9fa !important;
    color: #6c757d !important;
    cursor: pointer !important;
    position: relative;
}

.rvng-column-locked::after {
    content: "🔒";
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-size: 16px;
    z-index: 10;
}

.tendency-bracket-wrapper {
    position: relative;
    display: flex;
    flex-direction: column;
    gap: 4px;
    padding: 0;
    width: 100%;
}

.tendency-bracket-line {
    position: relative;
    display: flex;
    align-items: center;
    min-height: 20px;
    width: 100%;
}

.tendency-bracket-left {
    position: absolute;
    left: 0;
    color: #BA9653;
    font-size: 13px;
    font-weight: bold;
    line-height: 1;
    z-index: 1;
}

.tendency-bracket-right {
    position: absolute;
    right: 0;
    color: #BA9653;
    font-size: 13px;
    font-weight: bold;
    line-height: 1;
    z-index: 1;
}

.tendency-bracket-content {
    flex: 1;
    text-align: center;
    width: 100%;
}

.tendency-bracket-content h6 {
    margin: 0;
}

.tendency-text-no-bracket {
    text-align: center;
    margin: 0;
}

.tendency-bracket-content h6, .tendency-text-no-bracket h6 {
    font-weight: 800 !important;
}
    </style>

@if(!auth()->check())
<style>
.blue-table {
    position: relative;
}

.rvng-overlay {
    position: absolute;
    background-color: rgb(248, 249, 250);
    z-index: 1000;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    color: #963821;
    border: 2px dashed #963821;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.rvng-overlay::before {
    content: "🔒";
    font-size: 32px;
}

.blue-table.loaded .rvng-overlay {
    opacity: 1;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    window.addEventListener('load', function() {
        const table = document.querySelector('.table_ou');
        if (table) {
            const firstRvngCell = table.querySelector('tbody tr:first-child td:nth-child(2)');
            const lastRvngCell = table.querySelector('tbody tr:last-child td:nth-child(2)');
            
            if (firstRvngCell && lastRvngCell) {
                const overlay = document.createElement('div');
                overlay.className = 'rvng-overlay';
                overlay.onclick = function() {
                    window.location.href = "{{ route('login') }}?redirect={{ urlencode(request()->url()) }}";
                };
                
                const firstRect = firstRvngCell.getBoundingClientRect();
                const lastRect = lastRvngCell.getBoundingClientRect();
                const containerRect = document.querySelector('.blue-table').getBoundingClientRect();
                
                overlay.style.left = (firstRect.left - containerRect.left) + 'px';
                overlay.style.top = (firstRect.top - containerRect.top) + 'px';
                overlay.style.width = firstRect.width + 'px';
                overlay.style.height = (lastRect.bottom - firstRect.top) + 'px';
                
                document.querySelector('.blue-table').appendChild(overlay);
                
                setTimeout(function() {
                    document.querySelector('.blue-table').classList.add('loaded');
                }, 100);
            }
        }
    });
});
</script>
@endif

<div class="blue-table boston-celtics-table">
    <div class="border-blue-outline-header" style="background-color: #FFFFFF !important; background-image: url(/img/nbaback.jpg); background-size: cover; background-position: center; border-color: #007A33 !important; display: flex; justify-content: space-between; align-items: center; padding: 8px;">
        <div style="display: flex; flex-direction: column; gap: 22px;">
            @if((isset($bypassAuth) && $bypassAuth) || auth()->check())
            <h6 style="font-size: 10px; color: #000000 !important; font-weight: 800; margin: 0; line-height: 1.2;">PPG : {{ $rushingStats['ppg'] ?? '0' }}</h6>
            <h6 style="font-size: 10px; color: #000000 !important; font-weight: 800; margin: 0; line-height: 1.2;">RMg : {{ $rushingStats['fg_percent'] ?? '0.0' }}</h6>
            <h6 style="font-size: 10px; color: #000000 !important; font-weight: 800; margin: 0; line-height: 1.2;">FT% : {{ $rushingStats['three_pt_percent'] ?? '0' }}</h6>
            @else
            <h6 style="font-size: 10px; color: #963821; cursor: pointer; transition: background-color 0.3s ease; margin: 0; line-height: 1.2;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">PPG : 🔒</h6>
            <h6 style="font-size: 10px; color: #963821; cursor: pointer; transition: background-color 0.3s ease; margin: 0; line-height: 1.2;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">RMg : 🔒</h6>
            <h6 style="font-size: 10px; color: #963821; cursor: pointer; transition: background-color 0.3s ease; margin: 0; line-height: 1.2;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">FT% : 🔒</h6>
            @endif
        </div>

        <div style="display: flex; flex-direction: column; gap: 8px; align-items: center; border-left: 1px solid #007A33; padding-left: 8px;">
            @if((isset($bypassAuth) && $bypassAuth) || auth()->check())
            <h6 style="font-size: 10px; color: #000000 !important; font-weight: 800; margin: 0; line-height: 1.2; text-align: center;">2024</h6>
            <h6 style="font-size: 10px; color: #000000 !important; font-weight: 800; margin: 0; line-height: 1.2; text-align: center;">Wins : {{ $rushingStats['wins_2024'] ?? '0' }}</h6>
            <h6 style="font-size: 10px; color: #000000 !important; font-weight: 800; margin: 0; line-height: 1.2; text-align: center;">SU : {{ $rushingStats['su_2024'] ?? '0-0' }}</h6>
            <h6 style="font-size: 10px; color: #000000 !important; font-weight: 800; margin: 0; line-height: 1.2; text-align: center;">ATS : {{ $rushingStats['ats_2024'] ?? '0-0' }}</h6>
            @else
            <h6 style="font-size: 10px; color: #963821; cursor: pointer; transition: background-color 0.3s ease; margin: 0; line-height: 1.2; text-align: center;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">2024</h6>
            <h6 style="font-size: 10px; color: #963821; cursor: pointer; transition: background-color 0.3s ease; margin: 0; line-height: 1.2; text-align: center;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">Wins : 🔒</h6>
            <h6 style="font-size: 10px; color: #963821; cursor: pointer; transition: background-color 0.3s ease; margin: 0; line-height: 1.2; text-align: center;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">SU : 🔒</h6>
            <h6 style="font-size: 10px; color: #963821; cursor: pointer; transition: background-color 0.3s ease; margin: 0; line-height: 1.2; text-align: center;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">ATS : 🔒</h6>
            @endif
        </div>

        <div style="display: flex; flex-direction: column; align-items: center; gap: 8px;">
            @php
                $teamNameFull = $rushingStats['team_name'] ?? 'BOSTON CELTICS • ATLANTIC';
                $teamNameParts = explode(' • ', $teamNameFull);
                $teamName = $teamNameParts[0] ?? 'BOSTON CELTICS';
                $division = isset($teamNameParts[1]) ? $teamNameParts[1] . ' DIV' : 'ATLANTIC DIV';
            @endphp
            <div style="background-color: white; border: 1px solid #007A33; padding: 8px; border-radius: 4px;">
                <h6 style="font-size: 10px; color: #007A33 !important; font-weight: 800; margin: 0; line-height: 1.5;">{{ $teamName }}</h6>
                <h6 style="font-size: 10px; color: #007A33 !important; font-weight: 800; margin: 0; line-height: 1.5;">{{ $division }}</h6>
            </div>
            <small style="color: #000000 !important; font-size: 10px; font-weight: 600; line-height: 1.2; margin: 0;">{{ ($rushingStats['first_place_2024'] ?? '') ? '' . ($rushingStats['first_place_2024'] ?? '') : '' }}</small>
            <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 4px; margin-top: 2px; margin-bottom: 3px;">
                <div style="display: flex; align-items: center; justify-content: center; gap: 8px;">
                    <span id="quarter-btn-q1" class="quarter-btn-celtics" data-quarter="q1" style="display:inline-block; min-width:20px; text-align:center; padding:0 4px; background-color:#007A33; border:1px solid #007A33; border-radius:4px; font-weight:700; letter-spacing:1px; color:#FFFFFF; font-size:10px; cursor:pointer; transition:all 0.2s ease;" onclick="filterGamesByQuarterCeltics('q1')">Q1</span>
                    <span id="quarter-btn-q2" class="quarter-btn-celtics" data-quarter="q2" style="display:inline-block; min-width:20px; text-align:center; padding:0 4px; background-color:#007A33; border:1px solid #007A33; border-radius:4px; font-weight:700; letter-spacing:1px; color:#FFFFFF; font-size:10px; cursor:pointer; transition:all 0.2s ease;" onclick="filterGamesByQuarterCeltics('q2')">Q2</span>
                </div>
                <div style="display: flex; align-items: center; justify-content: center; gap: 8px;">
                    <span id="quarter-btn-q3" class="quarter-btn-celtics" data-quarter="q3" style="display:inline-block; min-width:20px; text-align:center; padding:0 4px; background-color:#007A33; border:1px solid #007A33; border-radius:4px; font-weight:700; letter-spacing:1px; color:#FFFFFF; font-size:10px; cursor:pointer; transition:all 0.2s ease;" onclick="filterGamesByQuarterCeltics('q3')">Q3</span>
                    <span id="quarter-btn-q4" class="quarter-btn-celtics" data-quarter="q4" style="display:inline-block; min-width:20px; text-align:center; padding:0 4px; background-color:#007A33; border:1px solid #007A33; border-radius:4px; font-weight:700; letter-spacing:1px; color:#FFFFFF; font-size:10px; cursor:pointer; transition:all 0.2s ease;" onclick="filterGamesByQuarterCeltics('q4')">Q4</span>
                </div>
            </div>
        </div>

        <div style="display: flex; gap: 8px; align-items: flex-start;">
            <div style="display: flex; flex-direction: column; gap: 8px; align-items: center; border-right: 1px solid #007A33; padding-right: 8px;">
                @if((isset($bypassAuth) && $bypassAuth) || auth()->check())
                <h6 style="font-size: 10px; color: #000000 !important; font-weight: 800; margin: 0; line-height: 1.2; text-align: center;">2025</h6>
                <h6 style="font-size: 10px; color: #000000 !important; font-weight: 800; margin: 0; line-height: 1.2; text-align: center;">Wins : {{ $rushingStats['wins_2025'] ?? '0' }}</h6>
                <h6 style="font-size: 10px; color: #000000 !important; font-weight: 800; margin: 0; line-height: 1.2; text-align: center;">SU : {{ $rushingStats['su'] ?? '0-0' }}</h6>
                <h6 style="font-size: 10px; color: #000000 !important; font-weight: 800; margin: 0; line-height: 1.2; text-align: center;">ATS : {{ $rushingStats['ats'] ?? '0-0' }}</h6>
                @else
                <h6 style="font-size: 10px; color: #963821; cursor: pointer; transition: background-color 0.3s ease; margin: 0; line-height: 1.2; text-align: center;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">2025</h6>
                <h6 style="font-size: 10px; color: #963821; cursor: pointer; transition: background-color 0.3s ease; margin: 0; line-height: 1.2; text-align: center;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">Wins : 🔒</h6>
                <h6 style="font-size: 10px; color: #963821; cursor: pointer; transition: background-color 0.3s ease; margin: 0; line-height: 1.2; text-align: center;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">SU : 🔒</h6>
                <h6 style="font-size: 10px; color: #963821; cursor: pointer; transition: background-color 0.3s ease; margin: 0; line-height: 1.2; text-align: center;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">ATS : 🔒</h6>
                @endif
            </div>
            <div style="display: flex; flex-direction: column; gap: 22px; align-items: flex-end;">
                @if((isset($bypassAuth) && $bypassAuth) || auth()->check())
                <h6 style="font-size: 10px; color: #000000 !important; font-weight: 800; margin: 0; line-height: 1.2; text-align: right;">{{ $rushingStats['right_3pt_percent'] ?? '2' }} : 3PT%</h6>
                <h6 style="font-size: 10px; color: #000000 !important; font-weight: 800; margin: 0; line-height: 1.2; text-align: right;">{{ $rushingStats['asst'] ?? '2' }} : ATR%</h6>
                <h6 style="font-size: 10px; color: #000000 !important; font-weight: 800; margin: 0; line-height: 1.2; text-align: right;">{{ $rushingStats['topg'] ?? '2' }} : ToPG</h6>
                @else
                <h6 style="font-size: 10px; color: #963821; cursor: pointer; transition: background-color 0.3s ease; margin: 0; line-height: 1.2; text-align: right;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒 : 3PT%</h6>
                <h6 style="font-size: 10px; color: #963821; cursor: pointer; transition: background-color 0.3s ease; margin: 0; line-height: 1.2; text-align: right;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒 : ATR%</h6>
                <h6 style="font-size: 10px; color: #963821; cursor: pointer; transition: background-color 0.3s ease; margin: 0; line-height: 1.2; text-align: right;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒 : ToPG</h6>
                @endif
            </div>
        </div>
    </div>
    <table id="celtics-games-table" class="table_ou" style="height: 722px;min-height: 722px;">
        <thead>
            <tr style="background-color: white !important; color: #007A33 !important; border: 1px solid #007A33 !important;">
                <th style="padding: 2px 3px;">
                    <div style="display: flex; align-items: center; gap: 4px;">
                        <span style="flex-grow: 1; text-align: left; font-size: 10px; color: #007A33 !important;">Site</span>
                        <span style="flex-shrink: 0; font-size: 10px; min-width: 20px; text-align: center; color: #007A33 !important;">Frest</span>
                        <span style="width: 20px; text-align: right; flex-shrink: 0; font-size: 10px; color: #007A33 !important;">Foe</span>
                    </div>
                </th>
                <th style="padding: 2px 8px; text-align: center !important; color: #007A33 !important;">Rvng/Marg</th>
                <th style="padding: 2px; text-align: center !important; color: #007A33 !important;">DATE</th>
                <th style="padding: 2px; text-align: center !important; color: #007A33 !important;">PF-PA</th>
                <th style="padding: 2px 0px !important;text-align: center !important; color: #007A33 !important;">LINE</th>
                <th style="padding: 2px; text-align: center !important; max-width: 50px; width: 50px; color: #007A33 !important;">ROLE</th>
                <th style="padding: 2px 4px !important; text-align: center !important; min-width: 55px; width: 55px; color: #007A33 !important;">OU</th>
            </tr>
        </thead>
        <tbody>
            <!-- START AUTOMATION -->
            @php
                // Helper function to get Tuesday of the week (Tuesday-Monday week)
                $getWeekStart = function($date) {
                    $dayOfWeek = $date->dayOfWeek; // 0=Sunday, 1=Monday, 2=Tuesday, etc.
                    
                    if ($dayOfWeek == 2) {
                        // It's Tuesday, week starts today
                        return $date->copy()->startOfDay();
                    } elseif ($dayOfWeek == 1) {
                        // It's Monday, go back 6 days to Tuesday
                        return $date->copy()->subDays(6)->startOfDay();
                    } elseif ($dayOfWeek == 0) {
                        // It's Sunday, go back 5 days to Tuesday
                        return $date->copy()->subDays(5)->startOfDay();
                    } else {
                        // Wednesday (3) through Saturday (6), go back to Tuesday
                        $daysBack = $dayOfWeek - 2;
                        return $date->copy()->subDays($daysBack)->startOfDay();
                    }
                };
                
                // Helper function to get quarter based on game number (1-82)
                $getQuarter = function($gameNum) {
                    if ($gameNum >= 1 && $gameNum <= 20) {
                        return 'q1';
                    } elseif ($gameNum >= 21 && $gameNum <= 41) {
                        return 'q2';
                    } elseif ($gameNum >= 42 && $gameNum <= 61) {
                        return 'q3';
                    } elseif ($gameNum >= 62 && $gameNum <= 82) {
                        return 'q4';
                    }
                    return 'q1';
                };
                
                // Create array of 82 positions (1-82), initialize with null
                $gameRows = array_fill(1, 82, null);
                
                // Map existing games to their positions (1-based index = game number)
                $gameIndex = 0;
                $latestGameNumber = 0;
                foreach ($teamStats as $stat) {
                    $gameIndex++;
                    if ($gameIndex <= 82) {
                        $gameRows[$gameIndex] = $stat;
                        $latestGameNumber = $gameIndex; // Track the latest game number
                    }
                }
                
                // Determine default quarter based on latest game number
                $defaultQuarter = $getQuarter($latestGameNumber);
                
                // Collect week data for existing games
                $weekData = [];
                foreach ($teamStats as $stat) {
                    $gameDate = null;
                    if (!empty($stat->game_date)) {
                        try {
                            $gameDate = \Carbon\Carbon::parse($stat->game_date);
                        } catch (\Exception $e) {
                            $gameDate = \Carbon\Carbon::parse($stat->created_at ?? now());
                        }
                    } else {
                        $gameDate = \Carbon\Carbon::parse($stat->created_at ?? now());
                    }
                    
                    $weekStart = $getWeekStart($gameDate);
                    $weekEnd = $weekStart->copy()->addDays(6);
                    $weekKey = $weekStart->format('Y-m-d');
                    
                    if (!isset($weekData[$weekKey])) {
                        $monthStart = $weekStart->copy()->startOfMonth();
                        $firstTuesday = $monthStart->copy();
                        while ($firstTuesday->dayOfWeek != 2) {
                            $firstTuesday->addDay();
                        }
                        $weekNumber = 1;
                        if ($weekStart->greaterThanOrEqualTo($firstTuesday)) {
                            $daysDiff = $weekStart->diffInDays($firstTuesday);
                            $weekNumber = floor($daysDiff / 7) + 1;
                        }
                        
                        $weekData[$weekKey] = [
                            'start' => $weekStart,
                            'end' => $weekEnd,
                            'startFormatted' => $weekStart->format('M j'),
                            'endFormatted' => $weekEnd->format('M j'),
                            'monthName' => $weekStart->format('F'),
                            'weekNumber' => $weekNumber,
                        ];
                    }
                }
                
                ksort($weekData);
                $previousWeekKey = null;
            @endphp
            
            @for($rowNumber = 1; $rowNumber <= 82; $rowNumber++)
                @php
                    // Use game number (rowNumber) to determine quarter
                    $gameNumber = $rowNumber;
                    $quarter = $getQuarter($gameNumber);
                    $stat = $gameRows[$rowNumber];
                    
                    // Check if we need to show week header
                    $showWeekHeader = false;
                    $weekInfo = null;
                    
                    if ($stat) {
                        $gameDate = null;
                        if (!empty($stat->game_date)) {
                            try {
                                $gameDate = \Carbon\Carbon::parse($stat->game_date);
                            } catch (\Exception $e) {
                                $gameDate = \Carbon\Carbon::parse($stat->created_at ?? now());
                            }
                        } else {
                            $gameDate = \Carbon\Carbon::parse($stat->created_at ?? now());
                        }
                        
                        $weekStart = $getWeekStart($gameDate);
                        $currentWeekKey = $weekStart->format('Y-m-d');
                        
                        if ($previousWeekKey !== $currentWeekKey) {
                            if (isset($weekData[$currentWeekKey])) {
                                $showWeekHeader = true;
                                $weekInfo = $weekData[$currentWeekKey];
                            }
                            $previousWeekKey = $currentWeekKey;
                        }
                    }
                @endphp
                
                @if($showWeekHeader && $weekInfo)
                    <tr class="game-row week-header" data-quarter="{{ $quarter }}" style="background-color: #007A33 !important; border: 1px solid #007A33 !important; box-shadow: inset 0 0 0 3px white !important;">
                        <td colspan="7" style="text-align: center !important; font-size: 11px; font-weight: 700; text-transform: uppercase; color: #FFFFFF;">
                            {{ $weekInfo['monthName'] }} - Week {{ $weekInfo['weekNumber'] }}
                        </td>
                    </tr>
                @endif
                
                <tr class="game-row" data-quarter="{{ $quarter }}" data-row-index="{{ $rowNumber }}" style="border-bottom: 1px solid #007A33 !important;">
                    @if($stat)
                        {{-- Game row with data --}}
                        @php
                            $site = $stat->site ?? '';
                            $foeRest = $stat->foe_rest ?? '';
                            $teamAbbr = $stat->team_abbreviation ?? '';
                            // Extract abbreviation from team_name if not available (e.g., "vs PHI •" -> "PHI")
                            if (empty($teamAbbr) && !empty($stat->team_name)) {
                                $teamNameParts = preg_split('/\s+/', $stat->team_name);
                                foreach ($teamNameParts as $part) {
                                    $cleanPart = str_replace(['vs', '@', '•'], '', trim($part));
                                    if (!empty($cleanPart) && strlen($cleanPart) <= 5) {
                                        $teamAbbr = strtoupper($cleanPart);
                                        break;
                                    }
                                }
                            }
                        @endphp
                        <td class="first-column" style="
                            padding: 3px;
                            background-color: #d3dae4 !important;
                            background-image: url('/img/nbaback.jpg');
                            background-size: cover;
                            background-position: center;
                            color: #000000 !important;
                            font-size: 9px !important;
                        ">
                            <div style="display: flex; align-items: center; gap: 4px;">
                                
                                <span style="flex-grow: 1; text-align: left; font-size: 9px !important;">
                                    @if($site === 'Home')
                                        vs {{ $teamAbbr ? strtoupper($teamAbbr) : ($stat->team_name ?? '') }}
                                    @elseif($site === 'Away')
                                        @ {{ $teamAbbr ? strtoupper($teamAbbr) : ($stat->team_name ?? '') }}
                                    @else
                                        {{ $teamAbbr ? strtoupper($teamAbbr) : ($stat->team_name ?? 'No opponent') }}
                                    @endif
                                    @php
                                        // Check if same division (has • in original team_name)
                                        if (!empty($stat->team_name) && strpos($stat->team_name, '•') !== false) {
                                            echo ' •';
                                        }
                                    @endphp
                                </span>
                                <span style="flex-shrink: 0; font-size: 9px !important; min-width: 20px; text-align: center;">
                                    {{ $foeRest }}
                                </span>
                                @if(!empty($stat->team_logo))
                                    <span style="width: 20px; text-align: right; flex-shrink: 0;">
                                        <img src="{{ $stat->team_logo }}" alt="logo" style="height: 16px; width: auto; display: block; margin-left: auto;" loading="lazy">
                                    </span>
                                @endif
                            </div>
                        </td>
                        <td class="categories-border-right second-column-background" style="padding: 0 1px !important;">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <span style="flex: 1; text-align: right; font-size: 9px;">
                                    {{ $stat->rvng ?? '' }}
                                </span>
                                <span style="flex: 1; text-align: left; font-size: 9px;">
                                    {{ $stat->marg ?? '' }}
                                </span>
                            </div>
                        </td>
                        <td class="categories-border-right" style="text-align: center !important; font-weight: 900; margin: 0; padding: 0;">
                            @php
                                $date = \Carbon\Carbon::parse($stat->created_at ?? $stat->game_date ?? now());
                                $dayName = strtoupper($date->format('D'));
                                $dayNumber = $date->format('j');
                                $ordinal = $dayNumber . ($dayNumber % 10 == 1 && $dayNumber % 100 != 11 ? 'st' : ($dayNumber % 10 == 2 && $dayNumber % 100 != 12 ? 'nd' : ($dayNumber % 10 == 3 && $dayNumber % 100 != 13 ? 'rd' : 'th')));
                            @endphp
                            {{ $dayName }} {{ $ordinal }}
                        </td>
                        @if((isset($bypassAuth) && $bypassAuth) || auth()->check())
                        <td>
                            @php
                                $pointsSummary = $stat->points_summary ?? '0 - 0';
                                $pointsParts = preg_split('/\s*-\s*/', $pointsSummary);
                                $score1 = isset($pointsParts[0]) ? trim($pointsParts[0]) : '0';
                                $score2 = isset($pointsParts[1]) ? trim($pointsParts[1]) : '0';
                                
                                if ((int)$score1 > (int)$score2) {
                                    echo '<span style="color: #FF4C00 !important;">' . $score1 . '</span> - ' . $score2;
                                } elseif ((int)$score2 > (int)$score1) {
                                    echo $score1 . ' - <span style="color: #FF4C00 !important;">' . $score2 . '</span>';
                                } else {
                                    echo str_replace('-', ' - ', $pointsSummary);
                                }
                            @endphp
                        </td>
                        <td style="padding: 0px !important;">
                            {!! ($stat->game_line ?? 0) < 0 ? '&nbsp;&nbsp;' . ($stat->game_line ?? 0) : '&nbsp;&nbsp;&nbsp;' . ($stat->game_line ?? 0) !!}
                        </td>
                        <td class="categories-border-right" style="padding: 0 2px !important; max-width: 50px; width: 50px;">
                            <div style="display: flex; align-items: center; gap: 2px;">
                                <span style="min-width: 14px; text-align: left; flex-shrink: 0; font-size: 10px;">
                                    {{ str_replace(['W', 'L'], '', $stat->role_code ?? '') }}
                                </span>
                                <span style="flex-grow: 1; text-align: right;">
                                    @php
                                        $icon = $stat->role_icon ?? null;
                                    @endphp
                                    @if($icon)
                                        <img src="/img/adds/{{ $icon }}" alt="role icon" loading="lazy" style="width: 14px !important; padding: 0;" class="desktop-image1">
                                    @endif
                                </span>
                            </div>
                        </td>
                        @php
                            $ouParts = explode(' ', $stat->over_under_result ?? '');
                            $ouNumber = $ouParts[0] ?? '';
                            $ouTextRaw = $ouParts[1] ?? '';
                            $ouText = $ouTextRaw
                                ? (strtolower($ouTextRaw) === 'ovr'
                                    ? 'OVR'
                                    : (strtolower($ouTextRaw) === 'und' ? 'Und' : $ouTextRaw))
                                : '';
                            $ouIcon = null;
                            if ($ouText === 'Und') {
                                $ouIcon = 'up_.png';
                            } elseif ($ouText === 'OVR') {
                                $ouIcon = 'down_.png';
                            }
                        @endphp
                        <td style="min-width: 55px; width: 55px; padding: 0 4px !important;">
                            <div style="display: flex; align-items: center; gap: 2px;">
                                @if($ouText === 'OVR')
                                    <span style="min-width: 28px; text-align: left; flex-shrink: 0; font-size: 10px;">{{ $ouNumber }}</span>
                                    <span style="flex-shrink: 0; text-align: right;">
                                        @if($ouIcon)
                                            <img src="/img/adds/{{ $ouIcon }}" alt="{{ $ouText }}" loading="lazy" style="width: 18px !important; padding: 0;" class="desktop-image1">
                                        @endif
                                    </span>
                                @elseif($ouText === 'Und')
                                    <span style="flex-shrink: 0; text-align: left;">
                                        @if($ouIcon)
                                            <img src="/img/adds/{{ $ouIcon }}" alt="{{ $ouText }}" loading="lazy" style="width: 18px !important; padding: 0;" class="desktop-image1">
                                        @endif
                                    </span>
                                    <span style="min-width: 28px; text-align: left; flex-shrink: 0; font-size: 10px;">{{ $ouNumber }}</span>
                                @else
                                    <span style="min-width: 28px; text-align: left; flex-shrink: 0; font-size: 10px;">{{ $ouNumber }}</span>
                                    <span style="flex-shrink: 0; text-align: right;">
                                        @if($ouIcon)
                                            <img src="/img/adds/{{ $ouIcon }}" alt="{{ $ouText }}" loading="lazy" style="width: 18px !important; padding: 0;" class="desktop-image1">
                                        @endif
                                    </span>
                                @endif
                            </div>
                        </td>
                        @else
                        <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #963821; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                            <span style="font-size: 14px;">🔒</span>
                        </td>
                        <td style="text-align: center;">&nbsp;&nbsp;{{ $stat->game_line ?? '' }}</td>
                        <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #963821; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                            <span style="font-size: 14px;">🔒</span>
                        </td>
                        <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #963821; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                            <span style="font-size: 14px;">🔒</span>
                        </td>
                        @endif
                    @else
                        {{-- Empty row --}}
                        <td class="first-column" style="
                            padding: 3px;
                            background-color: #d3dae4 !important;
                            background-image: url('/img/nbaback.jpg');
                            background-size: cover;
                            background-position: center;
                            color: #000000 !important;
                            font-size: 9px !important;
                        ">&nbsp;</td>
                        <td class="categories-border-right second-column-background" style="text-align: center !important;">&nbsp;</td>
                        <td class="categories-border-right" style="margin: 0; padding: 0;">&nbsp;</td>
                        @if((isset($bypassAuth) && $bypassAuth) || auth()->check())
                        <td>&nbsp;</td>
                        <td style="padding: 0px !important;">&nbsp;</td>
                        <td class="categories-border-right" style="padding: 0 2px !important;">&nbsp;</td>
                        <td style="min-width: 55px; width: 55px; padding: 0 4px !important;">&nbsp;</td>
                        @else
                        <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #963821; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                            <span style="font-size: 14px;">🔒</span>
                        </td>
                        <td style="text-align: center;">&nbsp;</td>
                        <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #963821; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                            <span style="font-size: 14px;">🔒</span>
                        </td>
                        <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #963821; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                            <span style="font-size: 14px;">🔒</span>
                        </td>
                        @endif
                    @endif
                </tr>
            @endfor
            <!-- END AUTOMATION -->

            <tr class="site-foe" style="background-color: #007A33 !important; border-bottom: 1px solid #007A33 !important;">
                <td class="first-column" style="
                    padding: 3px;
                    background-color: #d3dae4 !important;
                    background-image: url('/img/nbaback.jpg');
                    background-size: cover;
                    background-position: center;
                    color: #000000 !important;
                    font-size: 10px !important;
                "></td>
                <td class="categories-border-right text-center"></td>
                <td>DATE</td>
                <td colspan="2">ATS SERIES</td>
                <td colspan="3">GAME NO. MRT</td>
            </tr>

            <!-- START AUTOMATION -->
            @forelse($games as $game)
            @php
                $gameSite = $game->site ?? '';
                $gameFoeRest = $game->foe_rest ?? '';
                $gameTeamAbbr = $game->team_abbreviation ?? '';
                // Extract abbreviation from team_name if not available
                if (empty($gameTeamAbbr) && !empty($game->team_name)) {
                    $teamNameParts = preg_split('/\s+/', $game->team_name);
                    foreach ($teamNameParts as $part) {
                        $cleanPart = str_replace(['vs', '@', '•'], '', trim($part));
                        if (!empty($cleanPart) && strlen($cleanPart) <= 5) {
                            $gameTeamAbbr = strtoupper($cleanPart);
                            break;
                        }
                    }
                }
            @endphp
            <tr style="border-bottom: 1px solid #007A33 !important;">
                <td class="first-column" style="
                    padding: 3px;
                    background-color: #d3dae4 !important;
                    background-image: url('/img/nbaback.jpg');
                    background-size: cover;
                    background-position: center;
                    color: #000000 !important;
                    font-size: 10px !important;
                ">
                    <div style="display: flex; align-items: center; gap: 4px;">
                        <span style="flex-shrink: 0; font-size: 9px !important; min-width: 20px; text-align: center;">
                            {{ $gameFoeRest }}
                        </span>
                        <span style="flex-grow: 1; text-align: left; font-size: 9px !important;">
                            @if($gameSite === 'Home')
                                vs {{ $gameTeamAbbr ? strtoupper($gameTeamAbbr) : ($game->team_name ?? '') }}
                            @elseif($gameSite === 'Away')
                                @ {{ $gameTeamAbbr ? strtoupper($gameTeamAbbr) : ($game->team_name ?? '') }}
                            @else
                                {{ $gameTeamAbbr ? strtoupper($gameTeamAbbr) : ($game->team_name ?? 'No opponent') }}
                            @endif
                            @php
                                // Check if same division (has • in original team_name)
                                if (!empty($game->team_name) && strpos($game->team_name, '•') !== false) {
                                    echo ' •';
                                }
                            @endphp
                        </span>
                    </div>
                </td>
                <td class="categories-border-right second-column-background" style="padding: 0 1px !important;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span style="flex: 1; text-align: right; font-size: 9px;">
                            {{ $game->rvng ?? '' }}
                        </span>
                        <span style="flex: 1; text-align: left; font-size: 9px;">
                            {{ $game->marg ?? '' }}
                        </span>
                    </div>
                </td>
                <td class="categories-border-right" style="text-align: center !important; font-weight: 900; margin: 0; padding: 0;">
                    @php
                        $date = \Carbon\Carbon::parse($game->event_datetime_input ?? $game->game_date ?? now());
                        $dayName = strtoupper($date->format('D'));
                        $dayNumber = $date->format('j');
                        $ordinal = $dayNumber . ($dayNumber % 10 == 1 && $dayNumber % 100 != 11 ? 'st' : ($dayNumber % 10 == 2 && $dayNumber % 100 != 12 ? 'nd' : ($dayNumber % 10 == 3 && $dayNumber % 100 != 13 ? 'rd' : 'th')));
                    @endphp
                    {{ $dayName }} {{ $ordinal }}
                </td>
                <td colspan="2" style="color: black !important;">{{ $game->ats_series ?? '' }}</td>
                <td colspan="3" style="color: black !important;">{{ $game->game_no_mrt ?? '' }}</td>
            </tr>
            @empty
            @endforelse
        </tbody>
    </table>

    <!-- Weather & Insights Toggle Bar -->
    <div class="celtics-toggle-bar" style="margin: 20px 0;">
        <div class="toggle-bar-container" style="
            background-image: url(/img/helmets/matchup_back.png);
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            border-radius: 10px;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            box-shadow: 0 4px 15px rgba(0, 122, 51, 0.3);
            position: relative;
        ">
            <span class="toggle-option weather-toggle" onclick="toggleCelticsContent('weather')" style="
                color: #ffffff;
                font-size: 16px;
                font-weight: 700;
                padding: 8px 20px;
                border-radius: 6px;
                transition: all 0.3s ease;
                cursor: pointer;
            ">Days</span>
            <span style="color:rgb(255, 255, 255); font-size: 18px; font-weight: 300;">«</span>
            <span style="color:rgb(255, 255, 255); font-size: 14px; font-weight: 600; letter-spacing: 1px;">Game</span>
            <span style="color:rgb(255, 255, 255); font-size: 18px; font-weight: 300;">»</span>
            @php
                $hasInsightsData = (isset($injuries) && $injuries && count($injuries['injured_players'] ?? []) > 0) || (isset($margins) && $margins && count($margins) > 0);
            @endphp
            <span class="toggle-option insights-toggle" onclick="toggleCelticsContent('insights')" 
                data-has-data="{{ $hasInsightsData ? 'true' : 'false' }}"
                style="
                color: {{ $hasInsightsData ? '#ffffff' : '#6c757d' }};
                font-size: 16px;
                font-weight: 700;
                padding: 8px 20px;
                border-radius: 6px;
                transition: all 0.3s ease;
                cursor: {{ $hasInsightsData ? 'pointer' : 'not-allowed' }};
                opacity: {{ $hasInsightsData ? '1' : '0.5' }};
            ">Insights</span>
        </div>
    </div>

    <!-- Weather Content Container -->
    <div id="weather-content-celtics" class="collapsible-content celtics-content-panel" style="display: none;">
        <div style="background-color: #d3dae4 !important; background-image: url(/img/nbaback.jpg); background-size: cover; background-position: center; padding: 20px; border-radius: 8px;">
            <!-- Development Notice -->
            <div style="background-color: #FFA500; border: 2px solid #007A33; border-radius: 6px; padding: 12px; margin-bottom: 20px; text-align: center;">
                <p style="font-weight: 700; font-size: 14px; color: #000000; margin: 0; font-family: Arial, sans-serif;">
                    ⚠️ We're testing this team for development purposes
                </p>
            </div>
            
            @php
                $currentDay = strtolower(date('D')); // Gets Mon, Tue, Wed, etc.
                // Get DaysOfWeek data from database, fallback to defaults if not available
                $dowData = $daysOfWeekData['BOSTON-CELTICS'] ?? [];
                
                // Map day abbreviations to full day names and get current day data
                $dayMap = [
                    'mon' => ['label' => 'Mon', 'full' => 'Monday'],
                    'tue' => ['label' => 'Tue', 'full' => 'Tuesday'],
                    'wed' => ['label' => 'Wed', 'full' => 'Wednesday'],
                    'thu' => ['label' => 'Thu', 'full' => 'Thursday'],
                    'fri' => ['label' => 'Fri', 'full' => 'Friday'],
                    'sat' => ['label' => 'Sat', 'full' => 'Saturday'],
                    'sun' => ['label' => 'Sun', 'full' => 'Sunday']
                ];
                
                // Get current day's data
                $currentDayLabel = $dayMap[$currentDay]['label'] ?? 'Mon';
                $currentDayRecord = $dowData[$currentDay] ?? '1-0';
                $currentDayRecord2020 = $dowData[$currentDay . '_2020'] ?? '0-0';
                $currentDayStatus = $dowData['status'] ?? '';
                $currentDayStatus2020 = $dowData['status_2020'] ?? '';
                
                // Helper function to get status image path
                $getStatusImage = function($status) {
                    if (!$status || $status === '') return '/img/adds/noimage.png';
                    $imageMap = [
                        'money.png' => '/img/adds/money.png',
                        'trash.png' => '/img/adds/trash.png',
                        'push.png' => '/img/adds/push.png',
                        'down_.png' => '/img/adds/down_.png',
                        'up_.png' => '/img/adds/up_.png',
                        'Win' => '/img/adds/money.png',
                        'Loss' => '/img/adds/trash.png',
                        'down' => '/img/adds/down_.png',
                        'up' => '/img/adds/up_.png'
                    ];
                    return $imageMap[$status] ?? '/img/adds/noimage.png';
                };
                
                // Get all days data - use 2022 data for all days (including future days)
                $daysData = [];
                foreach (['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'] as $dayKey) {
                    // Always use 2022 data for all days
                    $record = $dowData[$dayKey . '_2020'] ?? ($dowData[$dayKey] ?? '0-0');
                    $daysData[$dayKey] = [
                        'label' => $dayMap[$dayKey]['label'] ?? ucfirst($dayKey),
                        'record' => $record
                    ];
                }
                
                // Filter out current day from bottom row
                $otherDays = array_filter($daysData, function($key) use ($currentDay) {
                    return $key !== $currentDay;
                }, ARRAY_FILTER_USE_KEY);
            @endphp
            
            <!-- Top Section: Current Day Cards -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <!-- Left: 2020 Card -->
                <div style="display: flex; align-items: center; gap: 10px;">
                    @php
                        $status2020Image = $getStatusImage($currentDayStatus2020);
                    @endphp
                    <div style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border: 1px solid #007A33; border-radius: 4px; background-color: #fff; margin-top: 24px;">
                        <img src="{{ $status2020Image }}" alt="Status" style="width: 30px; height: 30px; object-fit: contain; display: block; margin: 0 auto;">
                    </div>
                    <div>
                        <div style="font-weight: 700; font-size: 14px; color: #000; margin-bottom: 5px; font-family: Arial, sans-serif; text-align: center;">2022</div>
                        <div style="background: #007A33; border: 2px solid #fff; border-radius: 4px; padding: 10px; text-align: center; box-shadow: 0 1px 3px rgba(0,0,0,0.1); filter: drop-shadow(0 0px 12px rgba(0, 0, 0, 1));">
                            <div style="font-weight: 700; font-size: 12px; color: #fff; margin-bottom: 5px; font-family: Arial, sans-serif;">{{ $currentDayLabel }}</div>
                            <div style="font-weight: 700; font-size: 14px; color: #fff; font-family: Arial, sans-serif;">{{ $currentDayRecord2020 }}</div>
                        </div>
                    </div>
                </div>
                
                <!-- Center: Title -->
                <div style="text-align: center; flex: 0 0 auto; min-width: 120px; margin-top: 24px;">
                    <h6 style="font-size: 14px; font-weight: 800; color: #000; margin: 0; font-family: Arial, sans-serif;">DAYS OF<br>THE WEEK</h6>
                </div>
                
                <!-- Right: 2025 Card -->
                <div style="display: flex; align-items: center; gap: 10px; flex-direction: row-reverse;">
                    @php
                        $status2025Image = $getStatusImage($currentDayStatus);
                    @endphp
                    <div style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border: 1px solid #007A33; border-radius: 4px; background-color: #fff; margin-top: 24px;">
                        <img src="{{ $status2025Image }}" alt="Status" style="width: 30px; height: 30px; object-fit: contain; display: block; margin: 0 auto;">
                    </div>
                    <div style="text-align: right;">
                        <div style="font-weight: 700; font-size: 14px; color: #000; margin-bottom: 5px; font-family: Arial, sans-serif; text-align: center;">2025</div>
                        <div style="background: #007A33; border: 2px solid #fff; border-radius: 4px; padding: 10px; text-align: center; box-shadow: 0 1px 3px rgba(0,0,0,0.1); filter: drop-shadow(0 0px 12px rgba(0, 0, 0, 1));">
                            <div style="font-weight: 700; font-size: 12px; color: #fff; margin-bottom: 5px; font-family: Arial, sans-serif;">{{ $currentDayLabel }}</div>
                            <div style="font-weight: 700; font-size: 14px; color: #fff; font-family: Arial, sans-serif;">{{ $currentDayRecord }}</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Bottom Section: Other Days -->
            <div style="display: flex; justify-content: space-between; gap: 6px; flex-wrap: nowrap; width: 100%;">
                @foreach($otherDays as $dayKey => $dayInfo)
                    <div style="flex: 1; background: #fff; border: 1px solid #fff; border-radius: 4px; padding: 10px; text-align: center; box-shadow: 0 1px 3px rgba(0,0,0,0.1); filter: drop-shadow(0 0px 12px rgba(0, 0, 0, 1));">
                        <div style="font-weight: 700; font-size: 12px; color: #000; margin-bottom: 5px; font-family: Arial, sans-serif;">{{ $dayInfo['label'] }}</div>
                        <div style="font-weight: 700; font-size: 14px; color: #000; font-family: Arial, sans-serif;">{{ $dayInfo['record'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
        
        <div style="background: #007A33; padding: 20px; border-radius: 8px;">
            @php
                // Get active division from DaysOfWeek data, fallback to old fields for backward compatibility
                $dowData = $daysOfWeekData['BOSTON-CELTICS'] ?? [];
                $activeDivision = $dowData['active_division'] ?? $dowData['active_division_east'] ?? $dowData['active_division_west'] ?? '';
            @endphp
            <div style="display: flex; justify-content: space-between; gap: 8px; flex-wrap: wrap; align-items: center;">
                <div style="flex: 1; min-width: 120px; padding: 10px; text-align: center;">
                    <div style="font-weight: 700; font-size: 12px; color: #fff; font-family: Arial, sans-serif;">Eastern Conference</div>
                </div>
                @php
                    // Get division data from DaysOfWeek, fallback to defaults if not available
                    $dowData = $daysOfWeekData['BOSTON-CELTICS'] ?? [];
                    $easternDivisions = [
                        ['name' => 'Atlantic', 'record' => $dowData['atlantic'] ?? '0-0'],
                        ['name' => 'Central', 'record' => $dowData['central'] ?? '0-1'],
                        ['name' => 'S East', 'record' => $dowData['seast'] ?? '0-0']
                    ];
                    $westernDivisions = [
                        ['name' => 'N West', 'record' => $dowData['nwest'] ?? '0-1'],
                        ['name' => 'Pacific', 'record' => $dowData['pacific'] ?? '0-0'],
                        ['name' => 'S West', 'record' => $dowData['swest'] ?? '1-0']
                    ];
                @endphp
                @foreach($easternDivisions as $division)
                    @php
                        $isActive = ($division['name'] === $activeDivision);
                        if ($isActive) {
                            $boxStyle = 'background: #fff; border: 2px solid #007A33; border-radius: 4px; padding: 10px; text-align: center; filter: drop-shadow(0 0px 12px rgba(0, 0, 0, 1));';
                            $textColor = '#000';
                        } else {
                            $boxStyle = 'padding: 10px; text-align: center; filter: drop-shadow(0 0px 12px rgba(0, 0, 0, 1));';
                            $textColor = '#fff';
                        }
                    @endphp
                    <div style="flex: 1; min-width: 80px; {{ $boxStyle }}">
                        <div style="font-weight: 700; font-size: 12px; color: {{ $textColor }}; margin-bottom: 5px; font-family: Arial, sans-serif;">{{ $division['name'] }}</div>
                        <div style="font-weight: 700; font-size: 14px; color: {{ $textColor }}; font-family: Arial, sans-serif;">{{ $division['record'] }}</div>
                    </div>
                @endforeach
                <div style="flex: 1; min-width: 120px; padding: 10px; text-align: center;">
                    <div style="font-weight: 700; font-size: 12px; color: #fff; font-family: Arial, sans-serif;">Western Conference</div>
                </div>
                @foreach($westernDivisions as $division)
                    @php
                        $isActive = ($division['name'] === $activeDivision);
                        if ($isActive) {
                            $boxStyle = 'background: #fff; border: 2px solid #007A33; border-radius: 4px; padding: 10px; text-align: center; filter: drop-shadow(0 0px 12px rgba(0, 0, 0, 1));';
                            $textColor = '#000';
                        } else {
                            $boxStyle = 'padding: 10px; text-align: center; filter: drop-shadow(0 0px 12px rgba(0, 0, 0, 1));';
                            $textColor = '#fff';
                        }
                    @endphp
                    <div style="flex: 1; min-width: 80px; {{ $boxStyle }}">
                        <div style="font-weight: 700; font-size: 12px; color: {{ $textColor }}; margin-bottom: 5px; font-family: Arial, sans-serif;">{{ $division['name'] }}</div>
                        <div style="font-weight: 700; font-size: 14px; color: {{ $textColor }}; font-family: Arial, sans-serif;">{{ $division['record'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Insights Content Container -->
    <div id="rightsidehere_celtics" style="display: none;">
        <div class="professional-weather-card">
            <div class="weather-card-header">
                <h5 class="text-dark mb-2 text-center" style="font-weight: 600; font-size: 1.1rem;">
                    <i class="fas fa-hospital-user me-2"></i> Injuries - Boston Celtics
                </h5>
            </div>
            <div class="text-center">
                @if(isset($injuries) && $injuries && count($injuries['injured_players'] ?? []) > 0)
                    <div class="injuries-list" style="max-height: {{ count($injuries['injured_players']) > 3 ? '120px' : 'auto' }}; overflow-y: {{ count($injuries['injured_players']) > 3 ? 'auto' : 'visible' }};">
                        @foreach($injuries['injured_players'] as $player)
                            <div class="injury-item mb-2" style="padding: 1px 12px; background: #f8f9fa; border-radius: 4px; border-left: 3px solid #dc3545;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <span style="font-weight: 600; color: #333;">{{ $player['name'] }}</span>
                                        <span style="color: #666; margin-left: 8px;">{{ $player['position'] }}</span>
                                    </div>
                                    <div>
                                        @php
                                            $statusClass = 'text-muted';
                                            if($player['status'] == 'Out') $statusClass = 'text-danger';
                                            elseif($player['status'] == 'Doubtful') $statusClass = 'text-warning';
                                            elseif($player['status'] == 'Questionable') $statusClass = 'text-info';
                                            elseif($player['status'] == 'Probable') $statusClass = 'text-success';
                                        @endphp
                                        <span class="{{ $statusClass }}" style="font-size: 0.9rem; font-weight: 500;">
                                            {{ $player['status'] }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted mb-0" style="font-size: 0.9rem;">No current injury reports.</p>
                @endif
            </div>
        </div>
        <div class="professional-weather-card">
            <div class="weather-card-header">
                <div class="text-center">
                    @if(isset($margins) && $margins && count($margins) > 0)
                        <div class="margins-list" style="max-height: 150px; overflow-y: auto;">
                            @foreach($margins as $margin)
                                <div class="margin-line">
                                    <div class="margin-rating">
                                        @if($margin['rating'] == 'Pass')
                                            <span class="pass-badge">PASS</span>
                                        @else
                                            <span class="rating-number">{{ $margin['rating'] }}</span>
                                            <div class="stars" style="flex-direction: column;">
                                                @for($i = 1; $i <= $margin['rating']; $i++)
                                                    <i class="fas fa-star"></i>
                                                @endfor
                                            </div>
                                        @endif
                                    </div>
                                    
                                    @if($margin['team_logo'] && $margin['team_logo'] != '')
                                        <img src="{{ $margin['team_logo'] }}" alt="Team Logo" class="team-logo">
                                    @else
                                        <div class="team-logo-fallback">BOS</div>
                                    @endif
                                    
                                    <div class="margin-title">
                                        {{ $margin['title'] }}
                                    </div>
                                    
                                    <div class="result-badge result-{{ strtolower($margin['result']) }}">
                                        <img src="/img/adds/{{ $margin['image_display'] }}" alt="{{ $margin['result'] }}">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                </div>
                @foreach($margins as $margin)
                    <div class="margin-synopsis">
                        @php
                            $synopsis = $margin['synopsis'] ?? '';
                            $firstParagraph = '';
                            
                            if (preg_match('/<p[^>]*>(.*?)<\/p>/s', $synopsis, $matches)) {
                                $firstParagraph = '<p>' . $matches[1] . '</p>';
                            } else {
                                $firstParagraph = '<p>' . $synopsis . '</p>';
                            }
                        @endphp
                        
                        {!! $firstParagraph !!}
                        @if(trim($synopsis) != '')
                            <button class="btn btn-outline-primary btn-sm continue-reading-btn" 
                                    onclick="showSynopsisModalNFL({{ $margin['id'] ?? 0 }}, '{{ addslashes($margin['title']) }}', 'synopsisModalNFL', 'synopsisContentNFL')" 
                                    data-synopsis="{{ htmlspecialchars($margin['synopsis'] ?? '', ENT_QUOTES, 'UTF-8') }}"
                                    data-rating="{{ $margin['rating'] }}"
                                    data-team-logo="{{ $margin['team_logo'] ?? '' }}"
                                    data-result="{{ $margin['result'] }}"
                                    data-image-display="{{ $margin['image_display'] }}"
                                    style="
                                        margin-top: 8px;
                                        font-size: 0.8rem;
                                        padding: 4px 12px;
                                        border-radius: 20px;
                                        font-weight: 500;
                                        transition: all 0.2s ease;
                                        border: 1px solid #BA9653;
                                        background: transparent;
                                        color: #BA9653;
                                    "
                                    onmouseover="this.style.background='#BA9653'; this.style.color='white'; this.style.transform='translateY(-1px)'; this.style.boxShadow='0 2px 8px rgba(186,150,83,0.3)';"
                                    onmouseout="this.style.background='transparent'; this.style.color='#BA9653'; this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                                <i class="fas fa-arrow-right me-1"></i>Continue Reading
                            </button>
                        @endif
                    </div>
                @endforeach
                    @else
                        <p class="text-muted mb-0" style="font-size: 0.9rem;">No margin data available.</p>
                </div>
                    @endif
            </div>
        </div>
    </div>
</div>

<!--### BLUE TABLE SOLID COLOR-->
<div class="blue-solid-table">
    <div class="border-blue-solid-header" style="background-color: #007A33 !important; padding: 9px;">
        <h6 class="fourteen-px">CELTICS {{ $boxes['q3']['title'] ?? 'Q3 • ATS RESULTS GAMES 9-12 • 2024' }}</h6>
        @if((isset($bypassAuth) && $bypassAuth) || auth()->check())
        <h6 class="fourteen-px">HOME: {{ $boxes['q3']['home'] ?? '0-0' }} • AWAY: {{ $boxes['q3']['away'] ?? '0-0' }} • FAVS: {{ $boxes['q3']['favs'] ?? '0-0' }} • DOGS: {{ $boxes['q3']['dogs'] ?? '0-0' }}</h6>
        @else
        <h6 class="fourteen-px" style="color: #963821; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">HOME: 🔒 • AWAY: 🔒 • FAVS: 🔒 • DOGS: 🔒</h6>
        @endif
    </div>

    <div class="tendencies-blue-wrapper" style="padding: 15px;margin-top: 10px;margin-bottom: 10px;height: 229px;background-color: #d3dae4 !important;background-image: url(/img/nbalogo/nba_floors/boston.png);background-size: cover;background-position: center;border: 2px solid #007A33;border-radius: 4px;box-shadow: inset 0 0 0 1px #FFFFFF;align-items: center;">
        

    </div>

    <div class="tendencies-blue-wrapper" style="margin-top: 1rem;">
        <div class="outline-tendencies w-100" style="background-color: #BA9653 !important; border: 4px solid #007A33 !important; border-radius: 15px; padding: 0.1rem 0.5rem;">
            <h6 style="font-size: 12px; text-transform: uppercase; color: #FFFFFF !important; font-weight: 800;">CELTICS ATS RESULTS VS ALL FOES SINCE 2021</h6>
        </div>
    </div>

    <div class="tendecies-blue-wrapper-table-between">
        <div class="tendecies-blue-wrapper-table-between-border">
            <div class="tendecies-blue-wrapper-table-between-inside">
                <h6>Home</h6>
                @if((isset($bypassAuth) && $bypassAuth) || auth()->check())
                <h6>{{ $boxes['all_foes']['home'] ?? '0-0' }}</h6>
                @else
                <h6 style="color: #963821; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endif
            </div>
            <div class="tendecies-blue-wrapper-table-between-inside">
                <h6>H Fav</h6>
                @if((isset($bypassAuth) && $bypassAuth) || auth()->check())
                <h6>{{ $boxes['all_foes']['h_fav'] ?? '0-0' }}</h6>
                @else
                <h6 style="color: #963821; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endif
            </div>
            <div class="tendecies-blue-wrapper-table-between-inside">
                <h6>H Dog</h6>
                @if((isset($bypassAuth) && $bypassAuth) || auth()->check())
                <h6>{{ $boxes['all_foes']['h_dog'] ?? '0-0' }}</h6>
                @else
                <h6 style="color: #963821; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endif
            </div>
            <div class="tendecies-blue-wrapper-table-between-inside">
                <h6>H Conf</h6>
                @if((isset($bypassAuth) && $bypassAuth) || auth()->check())
                <h6>{{ $boxes['all_foes']['h_conf'] ?? '0-0' }}</h6>
                @else
                <h6 style="color: #963821; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endif
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="tendecies-blue-wrapper-table-between-border">
            <div class="tendecies-blue-wrapper-table-between-inside">
                <h6>Away</h6>
                @if((isset($bypassAuth) && $bypassAuth) || auth()->check())
                <h6>{{ $boxes['all_foes']['away'] ?? '0-0' }}</h6>
                @else
                <h6 style="color: #963821; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endif
            </div>
            <div class="tendecies-blue-wrapper-table-between-inside">
                <h6>A Fav</h6>
                @if((isset($bypassAuth) && $bypassAuth) || auth()->check())
                <h6>{{ $boxes['all_foes']['a_fav'] ?? '0-0' }}</h6>
                @else
                <h6 style="color: #963821; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endif
            </div>
            <div class="tendecies-blue-wrapper-table-between-inside">
                <h6>A Dog</h6>
                @if((isset($bypassAuth) && $bypassAuth) || auth()->check())
                <h6>{{ $boxes['all_foes']['a_dog'] ?? '0-0' }}</h6>
                @else
                <h6 style="color: #963821; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endif
            </div>
            <div class="tendecies-blue-wrapper-table-between-inside">
                <h6>A Conf</h6>
                @if((isset($bypassAuth) && $bypassAuth) || auth()->check())
                <h6>{{ $boxes['all_foes']['a_conf'] ?? '0-0' }}</h6>
                @else
                <h6 style="color: #963821; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endif
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="">
            <div class="tendecies-blue-wrapper-table-between-inside">
                <h6>Hm off Away</h6>
                @if((isset($bypassAuth) && $bypassAuth) || auth()->check())
                <h6>{{ $boxes['all_foes']['hm_off_away'] ?? '0-0' }}</h6>
                @else
                <h6 style="color: #963821; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endif
            </div>
            <div class="tendecies-blue-wrapper-table-between-inside">
                <h6>2nd BB Home</h6>
                @if((isset($bypassAuth) && $bypassAuth) || auth()->check())
                <h6>{{ $boxes['all_foes']['second_bb_home'] ?? '0-0' }}</h6>
                @else
                <h6 style="color: #963821; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endif
            </div>
            <div class="tendecies-blue-wrapper-table-between-inside">
                <h6>Aw off Home</h6>
                @if((isset($bypassAuth) && $bypassAuth) || auth()->check())
                <h6>{{ $boxes['all_foes']['aw_off_home'] ?? '0-0' }}</h6>
                @else
                <h6 style="color: #963821; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endif
            </div>
            <div class="tendecies-blue-wrapper-table-between-inside">
                <h6>2nd BB Away</h6>
                @if((isset($bypassAuth) && $bypassAuth) || auth()->check())
                <h6>{{ $boxes['all_foes']['second_bb_away'] ?? '0-0' }}</h6>
                @else
                <h6 style="color: #963821; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endif
            </div>
        </div>
    </div>

    <div class="border-blue-solid-header" style="background-color: #007A33 !important;">
        <h6>CELTICS DIVISION DATA SINCE 2021</h6>
        <div class="border-blue-solid-header-between mt-2">
            <div class="border-blue-solid-header-between-white">
                <div class="border-blue-solid-header-between-white-inside">
                    <h6>H Favs</h6>
                    @if((isset($bypassAuth) && $bypassAuth) || auth()->check())
                    <h6>{{ $boxes['division_data']['h_favs'] ?? '0-0' }}</h6>
                    @else
                    <h6 style="color: #963821; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                    @endif
                </div>
                <div class="border-blue-solid-header-between-white-inside">
                    <h6>H Dogs</h6>
                    @if((isset($bypassAuth) && $bypassAuth) || auth()->check())
                    <h6>{{ $boxes['division_data']['h_dogs'] ?? '0-0' }}</h6>
                    @else
                    <h6 style="color: #963821; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                    @endif
                </div>
                <div class="border-blue-solid-header-between-white-inside">
                    <h6>H vRvg</h6>
                    @if((isset($bypassAuth) && $bypassAuth) || auth()->check())
                    <h6>{{ $boxes['division_data']['h_vrvg'] ?? '0-0' }}</h6>
                    @else
                    <h6 style="color: #963821; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                    @endif
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="border-blue-solid-header-between-white">
                <div class="border-blue-solid-header-between-white-inside">
                    <h6>A Favs</h6>
                    @if((isset($bypassAuth) && $bypassAuth) || auth()->check())
                    <h6>{{ $boxes['division_data']['a_favs'] ?? '0-0' }}</h6>
                    @else
                    <h6 style="color: #963821; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                    @endif
                </div>
                <div class="border-blue-solid-header-between-white-inside">
                    <h6>A Dogs</h6>
                    @if((isset($bypassAuth) && $bypassAuth) || auth()->check())
                    <h6>{{ $boxes['division_data']['a_dogs'] ?? '0-0' }}</h6>
                    @else
                    <h6 style="color: #963821; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                    @endif
                </div>
                <div class="border-blue-solid-header-between-white-inside">
                    <h6>A wRvg</h6>
                    @if((isset($bypassAuth) && $bypassAuth) || auth()->check())
                    <h6>{{ $boxes['division_data']['a_wrvg'] ?? '0-0' }}</h6>
                    @else
                    <h6 style="color: #963821; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                    @endif
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="">
                <div class="border-blue-solid-header-between-white-inside">
                    <h6>Before Div</h6>
                    @if((isset($bypassAuth) && $bypassAuth) || auth()->check())
                    <h6>{{ $boxes['division_data']['before_div'] ?? '0-0' }}</h6>
                    @else
                    <h6 style="color: #963821; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                    @endif
                </div>
                <div class="border-blue-solid-header-between-white-inside">
                    <h6>2nd BB Div</h6>
                    @if((isset($bypassAuth) && $bypassAuth) || auth()->check())
                    <h6>{{ $boxes['division_data']['second_bb_div'] ?? '0-0' }}</h6>
                    @else
                    <h6 style="color: #963821; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                    @endif
                </div>
                <div class="border-blue-solid-header-between-white-inside">
                    <h6>After Div</h6>
                    @if((isset($bypassAuth) && $bypassAuth) || auth()->check())
                    <h6>{{ $boxes['division_data']['after_div'] ?? '0-0' }}</h6>
                    @else
                    <h6 style="color: #963821; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Main Container with Double Border -->
    <div style="background-color: #FFFFFF; border: 6px solid #007A33; border-radius: 0px; padding: 21px; margin-top: 20px; position: relative; width: 100%; max-width: 600px; margin-left: auto; margin-right: auto;">
        <div style="position: absolute; inset: 3px; border: 2px solid #BA9653; pointer-events: none;"></div>
        <div class="tendencies-blue-wrapper" style="padding: 0px; margin-top: 0px !important; display: flex; gap: 8px; align-items: flex-start; position: relative; z-index: 1;">
        <div style="width: 32%; flex-shrink: 0;">
            <img src="{{ asset('img/nbalogo/BOS.png') }}" width="175" height="175" class="img-fluid" alt="" style="height: 124px; filter: drop-shadow(0 0px 12px rgba(0, 0, 0, 1));">
        </div>

        @php
            // Extract tendencies data - handle both array structure and direct data
            if (isset($tendencies['data']) && $tendencies['data'] !== null && is_array($tendencies['data'])) {
                $tendenciesData = $tendencies['data'];
            } elseif (isset($tendencies) && is_array($tendencies) && isset($tendencies['g1'])) {
                // If tendencies is already the data structure (g1, g2, etc.)
                $tendenciesData = $tendencies;
            } else {
                $tendenciesData = null;
            }
            
            // Extract Q value from boxes['q3']['title'] (text before first •)
            $qValue = 'Q4'; // Default fallback
            if (isset($boxes['q3']['title']) && !empty($boxes['q3']['title'])) {
                $titleParts = explode('•', $boxes['q3']['title']);
                if (!empty($titleParts[0])) {
                    $qValue = trim($titleParts[0]);
                }
            }
            
            // Only use fallback if data is truly missing or invalid
            if (!$tendenciesData || !is_array($tendenciesData) || !isset($tendenciesData['g1'])) {
                $tendenciesData = [
                    'g1' => [['description' => '', 'image_url' => 'noimage.png', 'active' => false], ['description' => '', 'image_url' => 'noimage.png', 'active' => false], ['description' => '', 'image_url' => 'noimage.png', 'active' => false], ['description' => '', 'image_url' => 'noimage.png', 'active' => false]],
                    'g2' => [['description' => '', 'image_url' => 'noimage.png', 'active' => false], ['description' => '', 'image_url' => 'noimage.png', 'active' => false], ['description' => '', 'image_url' => 'noimage.png', 'active' => false], ['description' => '', 'image_url' => 'noimage.png', 'active' => false]],
                    'g3' => [['description' => '', 'image_url' => 'noimage.png', 'active' => false], ['description' => '', 'image_url' => 'noimage.png', 'active' => false], ['description' => '', 'image_url' => 'noimage.png', 'active' => false], ['description' => '', 'image_url' => 'noimage.png', 'active' => false]],
                    'g4' => [['description' => '', 'image_url' => 'noimage.png', 'active' => false], ['description' => '', 'image_url' => 'noimage.png', 'active' => false], ['description' => '', 'image_url' => 'noimage.png', 'active' => false], ['description' => '', 'image_url' => 'noimage.png', 'active' => false]]
                ];
            }
            
            // Normalize data structure - ensure all G groups have 4 items and handle null image_url
            for ($i = 0; $i < 4; $i++) {
                foreach (['g1', 'g2', 'g3', 'g4'] as $gKey) {
                    if (!isset($tendenciesData[$gKey][$i])) {
                        $tendenciesData[$gKey][$i] = ['description' => '', 'image_url' => 'noimage.png', 'active' => false];
                    } else {
                        // Normalize image_url: convert null to 'noimage.png'
                        if (!isset($tendenciesData[$gKey][$i]['image_url']) || $tendenciesData[$gKey][$i]['image_url'] === null || $tendenciesData[$gKey][$i]['image_url'] === '') {
                            $tendenciesData[$gKey][$i]['image_url'] = 'noimage.png';
                        }
                        // Ensure description exists
                        if (!isset($tendenciesData[$gKey][$i]['description'])) {
                            $tendenciesData[$gKey][$i]['description'] = '';
                        }
                        // Ensure active exists
                        if (!isset($tendenciesData[$gKey][$i]['active'])) {
                            $tendenciesData[$gKey][$i]['active'] = false;
                        }
                    }
                }
            }
        @endphp
        @if((isset($bypassAuth) && $bypassAuth) || auth()->check())
        <div style="flex: 1; display: flex; flex-direction: column; gap: 10px;">
            <!-- Top: TENDENCIES Box (Full Width) -->
            <div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center; cursor: pointer; background-color: #BA9653 !important; border: 4px solid #007A33 !important; border-radius: 15px; padding: 0.1rem 0.5rem; width: 100%;">
                <h6 style="font-size: 12px; text-transform: uppercase; color: #FFFFFF !important; font-weight: 800; margin: 0;">CELTICS {{ $qValue }} TENDENCIES</h6>
            </div>
            
            <!-- Bottom: 2025 RESULTS and G1-G4 (Side by Side) -->
            <div style="display: flex; align-items: baseline; gap: 10px;">
                <!-- Left: 2025 RESULTS Box -->
                <div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center; background-color: #BA9653 !important; border: 4px solid #007A33 !important; border-radius: 15px; padding: 0.1rem 0.5rem; flex-shrink: 0;">
                    <h6 style="font-size: 12px; text-transform: uppercase; color: #FFFFFF !important; font-weight: 800; margin: 0;">2025 RESULTS</h6>
                </div>
                
                <!-- Right: G1-G4 Boxes -->
                <div class="tendecies-score-data-flex texas-g1-header" style="display: flex; gap: 8px; align-items: center; justify-content: flex-start; width: 116px; flex-shrink: 0;">
                    <h6 style="display: flex; align-items: center; justify-content: center; background-color: #FFFFFF; border: 1px solid #BA9653; border-radius: 4px; cursor: pointer; transition: all 0.3s ease; margin: 0; font-weight: bold; color: #007A33; font-size: 11px; padding: 0px; width: 23px; height: 30px; flex-shrink: 0; box-sizing: border-box;">G1</h6>
                    <h6 style="display: flex; align-items: center; justify-content: center; background-color: #FFFFFF; border: 1px solid #BA9653; border-radius: 4px; cursor: pointer; transition: all 0.3s ease; margin: 0; font-weight: bold; color: #007A33; font-size: 11px; padding: 0px; width: 23px; height: 30px; flex-shrink: 0; box-sizing: border-box;">G2</h6>
                    <h6 style="display: flex; align-items: center; justify-content: center; background-color: #FFFFFF; border: 1px solid #BA9653; border-radius: 4px; cursor: pointer; transition: all 0.3s ease; margin: 0; font-weight: bold; color: #007A33; font-size: 11px; padding: 0px; width: 23px; height: 30px; flex-shrink: 0; box-sizing: border-box;">G3</h6>
                    <h6 style="display: flex; align-items: center; justify-content: center; background-color: #FFFFFF; border: 1px solid #BA9653; border-radius: 4px; cursor: pointer; transition: all 0.3s ease; margin: 0; font-weight: bold; color: #007A33; font-size: 11px; padding: 0px; width: 23px; height: 30px; flex-shrink: 0; box-sizing: border-box;">G4</h6>
                </div>
            </div>
        </div>
        @else
        <div class="locked-content" style="cursor: pointer; width: 59%;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
            <div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center; background-color: #f8f9fa; border: 2px dashed #963821; transition: all 0.3s ease;">
                <h6 style="color: #963821; margin: 0; display: flex; align-items: center; gap: 8px;">
                    <span style="font-size: 16px;">🔒</span>
                    <span>Login Required</span>
                </h6>
            </div>
            <div class="tendecies-score-data-flex" style="justify-content: center; background-color: #f8f9fa; border: 2px dashed #963821; border-top: none; transition: all 0.3s ease; padding: 5px 0px;">
                <h6 style="color: #963821; margin: 0;">Sign in to view</h6>
            </div>
            <div class="tendecies-score-data-flex" style="justify-content: center; background-color: #f8f9fa; border: 2px dashed #963821; border-top: none; transition: all 0.3s ease; padding: 5px 0px;">
                <h6 style="color: #963821; margin: 0;">2025 results</h6>
            </div>
            <div class="tendecies-score-data-flex" style="justify-content: center; background-color: #f8f9fa; border: 2px dashed #963821; border-top: none; transition: all 0.3s ease; padding: 5px 0px;">
                <h6 style="color: #963821; margin: 0;">and data</h6>
            </div>
            <div class="tendecies-score-data-flex" style="justify-content: center; background-color: #f8f9fa; border: 2px dashed #963821; border-top: none; transition: all 0.3s ease; padding: 5px 0px;">
                <h6 style="color: #963821; margin: 0;">🔒</h6>
            </div>
        </div>
        @endif
    </div>

    <div class="tendencies-blue-wrapper" style="padding: 0px;margin-top: 25px;margin-bottom: 25px;height: 169px;background-size: cover;background-position: center;border-radius: 4px;box-shadow: inset 0 0 0 1px #FFFFFF;align-items: center;">
        <div class="outline-tendencies-wrapper" style="width: 100%;">
            <div style="width: 100%;">
                <table cellspacing="0" cellpadding="0" style="width: 100%;">
                    <tbody>
                        @for($i = 0; $i < 4; $i++)
                        @php
                            // Use G1 for description (no dependency on Gtendy)
                            $description = isset($tendenciesData['g1'][$i]['description']) && !empty($tendenciesData['g1'][$i]['description']) ? $tendenciesData['g1'][$i]['description'] : '&nbsp;';
                            $isActive = !empty($tendenciesData) && isset($tendenciesData['g1'][$i]['active']) && ($tendenciesData['g1'][$i]['active'] == true || $tendenciesData['g1'][$i]['active'] == '1' || $tendenciesData['g1'][$i]['active'] === 'yes');
                            // Handle image_url - convert null/empty to 'noimage.png'
                            $g1Image = (isset($tendenciesData['g1'][$i]['image_url']) && $tendenciesData['g1'][$i]['image_url'] && $tendenciesData['g1'][$i]['image_url'] !== 'noimage.png') ? $tendenciesData['g1'][$i]['image_url'] : 'noimage.png';
                            $g2Image = (isset($tendenciesData['g2'][$i]['image_url']) && $tendenciesData['g2'][$i]['image_url'] && $tendenciesData['g2'][$i]['image_url'] !== 'noimage.png') ? $tendenciesData['g2'][$i]['image_url'] : 'noimage.png';
                            $g3Image = (isset($tendenciesData['g3'][$i]['image_url']) && $tendenciesData['g3'][$i]['image_url'] && $tendenciesData['g3'][$i]['image_url'] !== 'noimage.png') ? $tendenciesData['g3'][$i]['image_url'] : 'noimage.png';
                            $g4Image = (isset($tendenciesData['g4'][$i]['image_url']) && $tendenciesData['g4'][$i]['image_url'] && $tendenciesData['g4'][$i]['image_url'] !== 'noimage.png') ? $tendenciesData['g4'][$i]['image_url'] : 'noimage.png';
                        @endphp
                        <tr>
                            <th style="width: 500px; padding: 5px; position: relative; padding-inline: 0px !important;">
                                <div class="tendency-bracket-wrapper">
                                    @if($isActive)
                                    <div class="tendency-bracket-line" data-group="g1" data-row="{{ $i + 1 }}">
                                        <span class="tendency-bracket-left">【&nbsp;</span>
                                        <div class="tendency-bracket-content">
                                            <h6 style="margin-top: 0px; font-size: 14px; font-weight: 600; line-height: 1.4; text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.15);">{!! $description ?: '&nbsp;' !!}</h6>
                                        </div>
                                        <span class="tendency-bracket-right"> &nbsp;】</span>
                                    </div>
                                    @else
                                    <div class="tendency-text-no-bracket" data-group="g1" data-row="{{ $i + 1 }}">
                                        <h6 style="margin-top: 0px; font-size: 14px; font-weight: 600; line-height: 1.4; text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.15);">{!! $description ?: '&nbsp;' !!}</h6>
                                    </div>
                                    @endif
                                </div>
                            </th>
                            <th style="padding: 0 !important; width: 116px; vertical-align: middle;">
                                <div class="tendecies-score-data-flex texas-g1-header" style="display: flex; gap: 8px; align-items: center; justify-content: flex-start; width: 116px; margin: 0; padding: 0;">
                                    <h6 style="margin: 0; padding: 0; display: flex; align-items: center; justify-content: center; width: 23px; height: 30px; flex-shrink: 0; box-sizing: border-box;">
                                        @if($g1Image && $g1Image !== 'noimage.png')
                                            <img alt="image" src="img/adds/{{ $g1Image }}" class="nba-image1 image-right" style="width:20px; height:20px; object-fit: contain; display: block; margin: 0 auto;">
                                        @else
                                            <span style="display: inline-block; width: 20px; height: 20px;"></span>
                                        @endif
                                    </h6>
                                    <h6 style="margin: 0; padding: 0; display: flex; align-items: center; justify-content: center; width: 23px; height: 30px; flex-shrink: 0; box-sizing: border-box;">
                                        @if($g2Image && $g2Image !== 'noimage.png')
                                            <img alt="image" src="img/adds/{{ $g2Image }}" class="nba-image1 image-right" style="width:20px; height:20px; object-fit: contain; display: block; margin: 0 auto;">
                                        @else
                                            <span style="display: inline-block; width: 20px; height: 20px;"></span>
                                        @endif
                                    </h6>
                                    <h6 style="margin: 0; padding: 0; display: flex; align-items: center; justify-content: center; width: 23px; height: 30px; flex-shrink: 0; box-sizing: border-box;">
                                        @if($g3Image && $g3Image !== 'noimage.png')
                                            <img alt="image" src="img/adds/{{ $g3Image }}" class="nba-image1 image-right" style="width:20px; height:20px; object-fit: contain; display: block; margin: 0 auto;">
                                        @else
                                            <span style="display: inline-block; width: 20px; height: 20px;"></span>
                                        @endif
                                    </h6>
                                    <h6 style="margin: 0; padding: 0; display: flex; align-items: center; justify-content: center; width: 23px; height: 30px; flex-shrink: 0; box-sizing: border-box;">
                                        @if($g4Image && $g4Image !== 'noimage.png')
                                            <img alt="image" src="img/adds/{{ $g4Image }}" class="nba-image1 image-right" style="width:20px; height:20px; object-fit: contain; display: block; margin: 0 auto;">
                                        @else
                                            <span style="display: inline-block; width: 20px; height: 20px;"></span>
                                        @endif
                                    </h6>
                                </div>
                            </th>
                        </tr>
                        @endfor
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    </div>
    <!-- End Main Container -->

    <script>
    function toggleCelticsContent(type) {
        const weatherContent = document.getElementById('weather-content-celtics');
        const insightsContent = document.getElementById('rightsidehere_celtics');
        const weatherToggle = document.querySelector('.celtics-toggle-bar .weather-toggle');
        const insightsToggle = document.querySelector('.celtics-toggle-bar .insights-toggle');
        
        if (type === 'insights' && insightsToggle.getAttribute('data-has-data') === 'false') {
            return;
        }
        
        weatherToggle.style.backgroundColor = 'transparent';
        weatherToggle.style.color = '#ffffff';
        insightsToggle.style.backgroundColor = 'transparent';
        if (insightsToggle.getAttribute('data-has-data') === 'true') {
            insightsToggle.style.color = '#ffffff';
        }
        
        if (type === 'weather') {
            if (weatherContent.style.display === 'block') {
                weatherContent.style.display = 'none';
                resetContainerStylesCeltics(weatherContent);
            } else {
                weatherContent.style.display = 'block';
                insightsContent.style.display = 'none';
                resetContainerStylesCeltics(insightsContent);
                weatherToggle.style.backgroundColor = '#ffffff';
                weatherToggle.style.color = '#000000';
                
                if (window.innerWidth > 768) {
                    makeContainerFloatCeltics('weather-content-celtics');
                } else {
                    applyMobileStylesCeltics(weatherContent);
                }
            }
        } else if (type === 'insights') {
            if (insightsContent.style.display === 'block') {
                insightsContent.style.display = 'none';
                resetContainerStylesCeltics(insightsContent);
            } else {
                insightsContent.style.display = 'block';
                weatherContent.style.display = 'none';
                resetContainerStylesCeltics(weatherContent);
                insightsToggle.style.backgroundColor = '#ffffff';
                insightsToggle.style.color = '#000000';
                
                if (window.innerWidth > 768) {
                    makeContainerFloatCeltics('rightsidehere_celtics');
                } else {
                    applyMobileStylesCeltics(insightsContent);
                }
            }
        }
    }

    function makeContainerFloatCeltics(containerId) {
        const container = document.getElementById(containerId);
        const toggleBar = document.querySelector('.celtics-toggle-bar .toggle-bar-container');
        
        if (container && toggleBar) {
            const barRect = toggleBar.getBoundingClientRect();
            
            container.style.position = 'fixed';
            container.style.top = (barRect.bottom + 10) + 'px';
            container.style.left = barRect.left + 'px';
            container.style.width = barRect.width + 'px';
            container.style.zIndex = '1000';
            container.style.background = 'white';
            container.style.borderRadius = '8px';
            container.style.boxShadow = '0 4px 20px rgba(0,0,0,0.15)';
            container.style.maxHeight = '70vh';
            container.style.overflowY = 'auto';
        }
    }

    function applyMobileStylesCeltics(container) {
        if (container) {
            container.style.position = 'static';
            container.style.top = 'auto';
            container.style.left = 'auto';
            container.style.width = 'auto';
            container.style.zIndex = 'auto';
            container.style.maxHeight = 'none';
            container.style.overflowY = 'visible';
            container.style.overflowX = 'visible';
            container.style.background = 'transparent';
            container.style.borderRadius = '0';
            container.style.boxShadow = 'none';
        }
    }

    function resetContainerStylesCeltics(container) {
        if (container) {
            container.style.position = 'static';
            container.style.top = 'auto';
            container.style.left = 'auto';
            container.style.width = 'auto';
            container.style.zIndex = 'auto';
            container.style.maxHeight = 'none';
            container.style.overflowY = 'visible';
            container.style.background = 'transparent';
            container.style.boxShadow = 'none';
        }
    }

    function updateFloatingPositionCeltics() {
        if (window.innerWidth <= 768) return;
        
        const weatherContent = document.getElementById('weather-content-celtics');
        const insightsContent = document.getElementById('rightsidehere_celtics');
        const toggleBar = document.querySelector('.celtics-toggle-bar .toggle-bar-container');
        
        if (!toggleBar) return;
        
        const barRect = toggleBar.getBoundingClientRect();
        
        if (weatherContent && weatherContent.style.display === 'block' && weatherContent.style.position === 'fixed') {
            weatherContent.style.top = (barRect.bottom + 10) + 'px';
            weatherContent.style.left = barRect.left + 'px';
            weatherContent.style.width = barRect.width + 'px';
        }
        
        if (insightsContent && insightsContent.style.display === 'block' && insightsContent.style.position === 'fixed') {
            insightsContent.style.top = (barRect.bottom + 10) + 'px';
            insightsContent.style.left = barRect.left + 'px';
            insightsContent.style.width = barRect.width + 'px';
        }
    }

    function handleResizeCeltics() {
        const weatherContent = document.getElementById('weather-content-celtics');
        const insightsContent = document.getElementById('rightsidehere_celtics');
        
        if (window.innerWidth <= 768) {
            if (weatherContent && weatherContent.style.display === 'block') {
                applyMobileStylesCeltics(weatherContent);
            }
            if (insightsContent && insightsContent.style.display === 'block') {
                applyMobileStylesCeltics(insightsContent);
            }
        } else {
            if (weatherContent && weatherContent.style.display === 'block') {
                makeContainerFloatCeltics('weather-content-celtics');
            }
            if (insightsContent && insightsContent.style.display === 'block') {
                makeContainerFloatCeltics('rightsidehere_celtics');
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const weatherContent = document.getElementById('weather-content-celtics');
        const insightsContent = document.getElementById('rightsidehere_celtics');
        
        if (weatherContent) weatherContent.style.display = 'none';
        if (insightsContent) insightsContent.style.display = 'none';
        
        const toggleOptions = document.querySelectorAll('.celtics-toggle-bar .toggle-option');
        toggleOptions.forEach(function(option) {
            option.addEventListener('mouseenter', function() {
                if (this.style.backgroundColor !== 'rgb(255, 255, 255)') {
                    this.style.backgroundColor = 'rgba(255, 255, 255, 0.2)';
                }
            });
            option.addEventListener('mouseleave', function() {
                if (this.style.backgroundColor !== 'rgb(255, 255, 255)') {
                    this.style.backgroundColor = 'transparent';
                }
            });
        });
        
        window.addEventListener('scroll', updateFloatingPositionCeltics);
        window.addEventListener('resize', handleResizeCeltics);
    });
    
    // Quarter filtering functionality for Celtics
    function filterGamesByQuarterCeltics(quarter) {
        // Get only Celtics table rows (scoped to this page's table)
        const table = document.getElementById('celtics-games-table');
        if (!table) return;
        const allRows = table.querySelectorAll('.game-row');
        
        // Team color: Green (#007A33)
        const teamColor = '#007A33';
        const teamTextColor = '#FFFFFF';
        
        // Update button states (only Celtics buttons)
        const buttons = document.querySelectorAll('.quarter-btn-celtics');
        buttons.forEach(function(btn) {
            const btnQuarter = btn.getAttribute('data-quarter');
            
            if (btnQuarter === quarter) {
                // Active button - white background with team color text
                btn.style.backgroundColor = '#FFFFFF';
                btn.style.color = teamColor;
                btn.style.opacity = '1';
            } else {
                // Inactive button - dark color
                btn.style.backgroundColor = teamColor;
                btn.style.color = teamTextColor;
                btn.style.opacity = '1';
            }
        });
        
        // Filter rows based on quarter (only in this table)
        allRows.forEach(function(row) {
            const rowQuarter = row.getAttribute('data-quarter');
            if (rowQuarter === quarter) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
    
    // Initialize: Show default quarter based on latest game number
    document.addEventListener('DOMContentLoaded', function() {
        filterGamesByQuarterCeltics('{{ $defaultQuarter ?? 'q1' }}');
    });
    </script>
</div>
