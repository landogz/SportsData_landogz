    <div class="cbb-mock-scroll">
    <table id="{{ $tableId }}" class="table_ou cbb-mock-table">
        <colgroup>
            <col class="cbb-col-time">
            <col class="cbb-col-foe">
            <col class="cbb-col-fw">
            <col class="cbb-col-main">
            <col class="cbb-col-ou">
        </colgroup>
        <thead>
            <tr class="cbb-mock-head">
                <th>Game Time</th>
                <th>Foe Last</th>
                <th>Fireworks</th>
                <th>Main Event</th>
                <th>Ou Spin</th>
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
                    <tr class="game-row week-header" data-quarter="{{ $quarter }}">
                        <td colspan="5">
                            {{ $weekInfo['monthName'] }} - Week {{ $weekInfo['weekNumber'] }}
                        </td>
                    </tr>
                @endif
                
                <tr class="game-row" data-quarter="{{ $quarter }}" data-row-index="{{ $rowNumber }}" style="border-bottom: 1px solid #000000 !important;">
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
                        @php
                            $nameBit = $teamAbbr ? strtoupper($teamAbbr) : ($stat->team_name ?? '');
                            if ($site === 'Home') {
                                $matchupLabel = 'vs ' . $nameBit;
                            } elseif ($site === 'Away') {
                                $matchupLabel = '@ ' . $nameBit;
                            } else {
                                $matchupLabel = $nameBit !== '' ? $nameBit : 'No opponent';
                            }
                            if (!empty($stat->team_name) && strpos($stat->team_name, '•') !== false && strpos($matchupLabel, '•') === false) {
                                $matchupLabel .= ' •';
                            }
                            $gameTimeName = $matchupLabel;
                            $date = \Carbon\Carbon::parse($stat->game_date ?? $stat->created_at ?? now());
                            $dayNumber = (int) $date->format('j');
                            $suffix = 'th';
                            if (!in_array($dayNumber % 100, [11, 12, 13], true)) {
                                $suffix = [1 => 'st', 2 => 'nd', 3 => 'rd'][$dayNumber % 10] ?? 'th';
                            }
                            $ordinal = $dayNumber . $suffix;
                            $pillLabel = $date->format('l') . ' • ' . $ordinal;
                            $tipRaw = trim((string) ($stat->game_time ?? ''));
                            if ($tipRaw === '' && $date->format('H:i') !== '00:00') {
                                $tipRaw = strtolower($date->format('g:ia'));
                                $tipRaw = preg_replace('/m$/', '', $tipRaw);
                            }
                            $tipLabel = $tipRaw !== '' ? '• ' . $tipRaw : '';
                            $pointsSummary = trim((string) ($stat->points_summary ?? ''));
                            $pointsParts = $pointsSummary !== '' ? preg_split('/\s*-\s*/', $pointsSummary) : [];
                            $score1 = isset($pointsParts[0]) ? trim($pointsParts[0]) : '';
                            $score2 = isset($pointsParts[1]) ? trim($pointsParts[1]) : '';
                            $scoreTight = ($score1 !== '' && $score2 !== '') ? ($score1 . '-' . $score2) : $pointsSummary;
                            $scoreHtml = e($scoreTight);
                            if ($score1 !== '' && $score2 !== '' && (int) $score1 !== (int) $score2) {
                                if ((int) $score1 > (int) $score2) {
                                    $scoreHtml = '<span style="color:#FF4C00 !important;">' . e($score1) . '</span> - ' . e($score2);
                                } else {
                                    $scoreHtml = e($score1) . ' - <span style="color:#FF4C00 !important;">' . e($score2) . '</span>';
                                }
                            } elseif ($score1 !== '' && $score2 !== '') {
                                $scoreHtml = e($score1) . ' - ' . e($score2);
                            }
                            $roleShort = str_replace(['W', 'L'], '', (string) ($stat->role_code ?? ''));
                            $lineLabel = trim((string) ($stat->game_line ?? ''));
                            $icon = $stat->role_icon ?? null;
                            $ouParts = preg_split('/\s+/', trim((string) ($stat->over_under_result ?? '')));
                            $ouNumber = preg_replace('/[^0-9.]/', '', (string) ($ouParts[0] ?? ''));
                            $ouTextRaw = strtolower((string) ($ouParts[1] ?? ''));
                            $ouLabel = '';
                            $ouIcon = '';
                            if (in_array($ouTextRaw, ['ovr', 'over'], true)) {
                                $ouLabel = 'Over';
                                $ouIcon = 'up_.png';
                            } elseif (in_array($ouTextRaw, ['und', 'under'], true)) {
                                $ouLabel = 'Und';
                                $ouIcon = 'down_.png';
                            }
                            $canSee = (isset($bypassAuth) && $bypassAuth) || auth()->check();
                        @endphp
                        <td class="cbb-mock-gametime">
                            <div class="cbb-mock-gametime-name">{{ $gameTimeName }}</div>
                            <div class="cbb-mock-gametime-tip">{{ $tipLabel !== '' ? $tipLabel : '• —' }}</div>
                        </td>
                        <td class="cbb-mock-foelast">
                            <div class="cbb-mock-foelast-opp">{{ $matchupLabel }}</div>
                            @if(!empty($stat->team_logo))
                                <div class="cbb-mock-foelast-logo">
                                    <img src="{{ $stat->team_logo }}" alt="Foe logo" loading="lazy">
                                </div>
                            @endif
                            @if($canSee && $scoreTight !== '')
                                <div class="cbb-mock-foelast-score">{{ $scoreTight }}</div>
                            @endif
                        </td>
                        <td class="cbb-mock-fireworks">
                            <div class="cbb-mock-fireworks-pill">{{ $pillLabel }}</div>
                            <div class="cbb-mock-fireworks-grid">
                                <div><span>Rest</span><b>{{ $foeRest }}</b></div>
                                <div><span>Marg</span><b>{{ $stat->marg ?? '' }}</b></div>
                                <div><span>Rvng</span><b>{{ $stat->rvng ?? '' }}</b></div>
                            </div>
                        </td>
                        <td class="cbb-mock-main">
                            @if($canSee)
                                <div class="cbb-mock-main-box">
                                    <span class="cbb-mock-main-score">{!! $scoreHtml !== '' ? $scoreHtml : '&nbsp;' !!}</span>
                                    <span class="cbb-mock-main-line">{{ $lineLabel }}</span>
                                    <span class="cbb-mock-main-role">{{ $roleShort }}</span>
                                    <span class="cbb-mock-main-icon">
                                        @if($icon)
                                            <img src="/img/adds/{{ $icon }}" alt="role icon" loading="lazy">
                                        @endif
                                    </span>
                                </div>
                            @else
                                <div class="cbb-mock-main-box" style="cursor:pointer;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                                    <span class="cbb-mock-main-score">🔒</span>
                                    <span class="cbb-mock-main-line"></span>
                                    <span class="cbb-mock-main-role"></span>
                                    <span class="cbb-mock-main-icon"></span>
                                </div>
                            @endif
                        </td>
                        <td class="cbb-mock-ouspin">
                            @if($canSee && ($ouNumber !== '' || $ouLabel !== ''))
                                <div class="cbb-mock-ou-ring">
                                    <div class="cbb-mock-ou-num">{{ $ouNumber }}</div>
                                    @if($ouIcon !== '')
                                        <div class="cbb-mock-ou-arrow">
                                            <img src="/img/adds/{{ $ouIcon }}" alt="{{ $ouLabel }}" loading="lazy">
                                        </div>
                                    @endif
                                    @if($ouLabel !== '')
                                        <div class="cbb-mock-ou-label">{{ $ouLabel }}</div>
                                    @endif
                                </div>
                            @elseif(!$canSee)
                                <div class="cbb-mock-ou-ring" style="cursor:pointer;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</div>
                            @endif
                        </td>
                    @else
                        <td class="cbb-mock-gametime">&nbsp;</td>
                        <td class="cbb-mock-foelast">&nbsp;</td>
                        <td class="cbb-mock-fireworks">&nbsp;</td>
                        <td class="cbb-mock-main">&nbsp;</td>
                        <td class="cbb-mock-ouspin">&nbsp;</td>
                    @endif
                </tr>
            @endfor
            <!-- END AUTOMATION -->

            <tr class="site-foe" style="background-color: #000000 !important; border-bottom: 1px solid #000000 !important;">
                <td class="cbb-mock-gametime"></td>
                <td></td>
                <td>DATE</td>
                <td>ATS SERIES</td>
                <td>GAME NO. MRT</td>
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
            <tr style="border-bottom: 1px solid #000000 !important;">
                <td class="first-column" style="
                    padding: 3px;
                    background-color: #d3dae4 !important;
                    background-image: url('/img/cbbback.png');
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
                <td style="color: black !important;">{{ $game->ats_series ?? '' }}</td>
                <td style="color: black !important;">{{ $game->game_no_mrt ?? '' }}</td>
            </tr>
            @empty
            @endforelse
        </tbody>
    </table>
    </div>
<script>
    window.cbbMockDefaultQuarter = window.cbbMockDefaultQuarter || {};
    window.cbbMockDefaultQuarter['{{ $tableId }}'] = '{{ $defaultQuarter ?? "q1" }}';
</script>
