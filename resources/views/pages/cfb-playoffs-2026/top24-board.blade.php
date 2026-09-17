@php
    $top24Board = $top24Board ?? ['groups' => []];
    $conferences = app(\App\Repositories\CfbPlayoffs2026\CfbConferenceRepository::class);
@endphp

@foreach (($top24Board['groups'] ?? []) as $group)
    @php
        $stats = $cfbHeaderWingsData[$group['wings_key']] ?? null;
        // Prefer live /cfb-header-wings row for this year (display_title + display_code + SU/ATS/OU).
        $customTitle = trim((string) (optional($stats)->display_title ?? ''));
        if ($customTitle === '') {
            $customTitle = trim((string) (optional($stats)->category_name ?? ''));
        }
        if ($customTitle === '') {
            $customTitle = trim((string) ($group['label'] ?? ''));
        }
        $customCode = trim((string) (optional($stats)->display_code ?? ''));
        if ($customCode === '') {
            $customCode = trim((string) ($group['card_title'] ?? ''));
        }
        $bannerName = $customTitle !== '' ? $customTitle : 'Top 24';
        $bannerCode = $customCode !== '' ? $customCode : $bannerName;
    @endphp
    <div
        class="column-span-every-division"
        data-cfb-playoff-banner="1"
        data-cfb-top24-group="{{ $group['key'] }}"
        data-cfb-wings-key="{{ $group['wings_key'] }}"
    >
        @include('pages.cfb-playoffs-2026.conference-header', [
            'wingsKey' => $group['wings_key'],
            'stats' => $stats,
            'bannerId' => 'cfb-top24-' . $group['key'],
            'bannerCode' => $bannerCode,
            'bannerName' => $bannerName,
            'bannerLogo' => '/img/cfb-playoffs-2026/sportsdata-orange.png',
            'isPlayoff' => true,
            'scoreConfId' => 'top24_' . $group['key'],
            'scoreChunk' => 0,
        ])
    </div>

    @foreach (($group['team_keys'] ?? []) as $teamKey)
        @php
            $view = 'pages.sub-tables-cfb-2026.' . $teamKey;
            $conferenceId = $conferences->conferenceIdForTeam($teamKey) ?? '';
        @endphp
        @if (view()->exists($view))
            <div
                class="cfb-team-bundle"
                @if ($conferenceId !== '') data-cfb-conference="{{ $conferenceId }}" @endif
                data-cfb-playoff="1"
                data-cfb-top24-group="{{ $group['key'] }}"
            >
                @include($view, [
                    'weather' => $weatherData[$teamKey] ?? null,
                    'data' => $weatherData[$teamKey] ?? null,
                    'games' => $games[$teamKey] ?? [],
                    'teamStats' => $teamStats[$teamKey] ?? [],
                    'situational' => $situational[$teamKey] ?? [],
                    'injuries' => $injuriesData[$teamKey] ?? null,
                    'margins' => $marginsData[$teamKey] ?? [],
                    'tendencies' => $tendenciesData[$teamKey] ?? null,
                ])
            </div>
        @endif
    @endforeach
@endforeach
