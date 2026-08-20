@php
    $top24Board = $top24Board ?? ['groups' => []];
    $conferences = app(\App\Repositories\CfbPlayoffs2026\CfbConferenceRepository::class);
@endphp

@foreach (($top24Board['groups'] ?? []) as $group)
    @php
        $stats = $cfbHeaderWingsData[$group['wings_key']] ?? null;
        $customTitle = trim((string) (optional($stats)->display_title ?? ''));
        if ($customTitle === '') {
            $customTitle = trim((string) (optional($stats)->category_name ?? ''));
        }
        $customCode = trim((string) (optional($stats)->display_code ?? ''));
        $bannerName = $customTitle !== '' ? $customTitle : ($group['label'] ?? 'Top 24');
        $bannerCode = $customCode !== '' ? $customCode : ($group['card_title'] ?? $bannerName);
    @endphp
    <div
        class="column-span-every-division"
        data-cfb-playoff-banner="1"
        data-cfb-top24-group="{{ $group['key'] }}"
    >
        @include('pages.cfb-playoffs-2026.conference-header', [
            'wingsKey' => $group['wings_key'],
            'stats' => $stats,
            'bannerId' => 'cfb-top24-' . $group['key'],
            'bannerCode' => $bannerCode,
            'bannerName' => $bannerName,
            'bannerLogo' => '/img/cfb-playoffs-2026/sportsdata-orange.png',
            'isPlayoff' => true,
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
