<?php

namespace App\Http\Controllers\HomepageV2;

use App\Http\Controllers\Controller;
use App\Services\HomeSettings\HomeSettingsHeroPhotoLibrary;
use App\Services\HomepageV2\HomepageV2ScoreboardBarService;
use App\Services\RomperLobby\RomperLobbyPageService;
use App\Services\ScoreBuzz\SlateMetrics;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Public homepage at /.
 * LIVE bar + romper-lobby mirror (feeds / marquee / buzz) share lobby build().
 */
class HomepageV2PageController extends Controller
{
    public function index(
        RomperLobbyPageService $lobbyPageService,
        HomepageV2ScoreboardBarService $scoreboardBar
    ): View {
        $lobby = $lobbyPageService->build();
        $spotlight = $this->spotlightScoreboard();
        $featured = $scoreboardBar->featured('2026');
        $homeSettings = DB::table('home_settings')->where('ID', 1)->first();

        $heroJumbotron = trim((string) ($homeSettings->Hero_Jumbotron ?? ''));
        $heroScoreboardLogo = trim((string) ($homeSettings->Hero_Scoreboard_Logo ?? ''));
        $heroScoreboardLogoPosition = strtolower(trim((string) ($homeSettings->Hero_Scoreboard_Logo_Position ?? 'bottom'))) === 'top'
            ? 'top'
            : 'bottom';
        $heroScoreboardLogoHidden = (bool) ($homeSettings->Hero_Scoreboard_Logo_Hidden ?? false);

        $fitModes = \App\Services\RomperLobby\RomperMarqueeContentService::FIT_MODES;
        $rawFit = strtolower(trim((string) ($homeSettings->Hero_Jumbotron_Fit ?? '')));
        $heroJumbotronFit = isset($fitModes[$rawFit]) ? $rawFit : 'cover';
        $heroJumbotronFocal = app(\App\Services\RomperLobby\RomperMarqueeContentService::class)
            ->sanitizeFocal($homeSettings->Hero_Jumbotron_Focal ?? 'center');

        $heroCta1Label = trim((string) ($homeSettings->Hero_Cta1_Label ?? '')) ?: 'View Odds';
        $heroCta1Url = trim((string) ($homeSettings->Hero_Cta1_Url ?? '')) ?: '/odds';
        $heroCta2Label = trim((string) ($homeSettings->Hero_Cta2_Label ?? '')) ?: 'Explore Lobby';
        $heroCta2Url = trim((string) ($homeSettings->Hero_Cta2_Url ?? '')) ?: '/romper-lobby';
        // Stored default was the writing blog. Marc: the blog is the lobby now.
        if (strcasecmp($heroCta2Label, 'Explore Blog') === 0 && in_array($heroCta2Url, ['/blog', 'blog'], true)) {
            $heroCta2Label = 'Explore Lobby';
            $heroCta2Url = '/romper-lobby';
        }

        $escapeDefaults = [
            1 => ['label' => 'Login', 'url' => '/login'],
            2 => ['label' => 'Register', 'url' => '/register'],
            3 => ['label' => 'SDXperts', 'url' => 'https://www.playbooksports.com/sdexperts/'],
            4 => ['label' => 'Odds', 'url' => '/odds'],
        ];
        $heroEscapeLinks = [];
        foreach ($escapeDefaults as $i => $fallback) {
            $enabledRaw = $homeSettings->{"Hero_Escape{$i}_Enabled"} ?? null;
            $heroEscapeLinks[$i] = [
                'label' => trim((string) ($homeSettings->{"Hero_Escape{$i}_Label"} ?? '')) ?: $fallback['label'],
                'url' => trim((string) ($homeSettings->{"Hero_Escape{$i}_Url"} ?? '')) ?: $fallback['url'],
                // Missing column / null => on (legacy). Otherwise treat 0/false as off.
                'enabled' => $enabledRaw === null ? true : (bool) (int) $enabledRaw,
            ];
        }

        return view('pages.homepage-v2.index', [
            'lobby' => $lobby,
            'buzz' => $lobby['buzz'] ?? [],
            'results' => $lobby['results'] ?? [],
            'indicationTabs' => $lobby['indication_tabs'] ?? [],
            'scoreboardCfb' => $featured['cfb'] ?? [],
            'scoreboardNfl' => $featured['nfl'] ?? [],
            'winCount' => $spotlight['winCount'],
            'lossCount' => $spotlight['lossCount'],
            'formattedRecordDate' => $spotlight['formattedRecordDate'],
            'dateString' => $spotlight['dateString'],
            'scoreBuzz' => $this->scoreBuzzBlock(),
            'heroJumbotronUrl' => HomeSettingsHeroPhotoLibrary::url(
                $heroJumbotron,
                'img/homepage-v2/jumbotron-underside.jpg'
            ),
            'heroJumbotronFit' => $heroJumbotronFit,
            'heroJumbotronFocal' => $heroJumbotronFocal,
            'heroScoreboardLogoUrl' => HomeSettingsHeroPhotoLibrary::url(
                $heroScoreboardLogo,
                'img/SportsData_NFL.png'
            ),
            'heroScoreboardLogoPosition' => $heroScoreboardLogoPosition,
            'heroScoreboardLogoHidden' => $heroScoreboardLogoHidden,
            'heroCta1Label' => $heroCta1Label,
            'heroCta1Url' => $heroCta1Url,
            'heroCta2Label' => $heroCta2Label,
            'heroCta2Url' => $heroCta2Url,
            'heroEscapeLinks' => $heroEscapeLinks,
        ]);
    }

    /**
     * Graphical Score Buzz block: the standard slate "pulse" metric set
     * (favorites ATS + SU, home teams, O/U, one-score games, scoring vs the
     * total, cover margin, longest streak) plus a short ticker of finals.
     *
     * One pulse per sport, never a combined one. The sports do not behave
     * alike — on the current slates CFB favourites are 57% ATS against the
     * NFL's 49%, and a third of CFB games finish inside one score against
     * three fifths of NFL games — so averaging them describes neither. NBA is
     * further apart still: its totals run near 230 against football's 45, and
     * "one score" there is a three-point possession, not eight points.
     *
     * longestStreak() reads the whole game log, so the set is cached rather
     * than rebuilt for every visitor; a slate only moves when games finish.
     *
     * @return array{pulses:array<string,array<string,mixed>>,games:array<int,array<string,mixed>>}
     */
    private function scoreBuzzBlock(): array
    {
        // Each pulse carries the season beside it, so every tile can say how
        // this slate compares with the year. The key is versioned because the
        // shape changed; a cached pulse without 'ytd' would render blank
        // comparisons for ten minutes after a deploy.
        $pulses = Cache::remember(
            // v3: NBA joined the set. A v2 entry holds only CFB and NFL, so
            // the switch would be missing a tab for ten minutes after a deploy.
            'homepage_v2:score_buzz_pulses:v3',
            now()->addMinutes(10),
            static function () {
                $metrics = app(SlateMetrics::class);

                $out = [];

                // A sport with no graded games yet is left out rather than
                // shown as a tab full of zeroes - the NBA feed only starts
                // producing rows once its season is under way.
                foreach (['CFB' => 2, 'NFL' => 1, 'NBA' => 3] as $label => $league) {
                    $pulse = $metrics->forLeague($league, SlateMetrics::DEFAULT_SLATE);

                    if ((int) ($pulse['games'] ?? 0) === 0) {
                        continue;
                    }

                    $out[$label] = $pulse + ['ytd' => $metrics->forSeason($league)];
                }

                return $out;
            }
        );

        return [
            'pulses' => $pulses,
            'games' => $this->recentScoreBuzz(6),
        ];
    }

    /**
     * Most recent CFB finals from the Score Buzz series feed, de-duped to one
     * row per matchup, with each side's current-2026 conference.
     *
     * @return array<int,array<string,mixed>>
     */
    private function recentScoreBuzz(int $limit = 8): array
    {
        if (! DB::getSchemaBuilder()->hasTable('score_buzz_series')) {
            return [];
        }

        $confMap = $this->manualJson('conference_map.json'); // ourTeamId => conf
        $foeConf = $this->manualJson('foe_conf_map.json');   // normName  => conf
        $names   = DB::table('teams')->where('league_id', 2)->pluck('team_name', 'team_id');
        $helmets = app(\App\Services\CfbHelmet\CfbHelmetService::class);

        $rows = DB::table('score_buzz_series')
            ->where('league', 2)->where('played', true)
            ->whereNotNull('game_date')
            ->orderByDesc('game_date')
            ->limit($limit * 4) // headroom for the matchup de-dupe
            ->get();

        $seen = [];
        $games = [];
        foreach ($rows as $r) {
            $teamName = $names[$r->team_id] ?? ('Team ' . $r->team_id);
            $fKey = $this->normKey($r->foe_name);
            $pair = [$this->normKey($teamName), $fKey];
            sort($pair);
            $key = substr((string) $r->game_date, 0, 10) . '|' . implode('~', $pair);
            if (isset($seen[$key])) {
                continue;
            }
            $seen[$key] = true;

            $ats = strtoupper((string) $r->ats);
            $games[] = [
                'date'      => Carbon::parse($r->game_date)->format('M j'),
                'game_date' => Carbon::parse($r->game_date)->format('Y-m-d'),
                'team'      => $teamName,
                'foe'       => $this->displayFoe($r->foe_name),
                'teamLogo'  => $helmets->pathForOddsTeam((int) $r->team_id, $teamName, null) ?: 'img/football.png',
                'foeLogo'   => $helmets->pathForOddsTeam(null, $r->foe_name, null) ?: 'img/football.png',
                'teamConf'  => $confMap[(string) $r->team_id] ?? 'Ind',
                'foeConf'   => $foeConf[$fKey] ?? 'Ind',
                'teamScore' => (int) $r->team_score,
                'foeScore'  => (int) $r->foe_score,
                'teamWin'   => strtoupper((string) $r->su) === 'W',
                'line'      => $r->line === null ? null : (float) $r->line,
                'ats'       => $ats,
                'atsCover'  => str_starts_with($ats, 'W'),
                'ou'        => strtoupper((string) $r->ou_ats),
                'ouLine'    => $r->ou_line === null ? null : (float) $r->ou_line,
            ];
            if (count($games) >= $limit) {
                break;
            }
        }

        return $games;
    }

    private function manualJson(string $file): array
    {
        $path = database_path("manual/scorebuzz/{$file}");
        return is_file($path) ? (json_decode((string) file_get_contents($path), true) ?: []) : [];
    }

    private function displayFoe(string $name): string
    {
        $t = trim($name);
        return strlen($t) <= 4 ? $t : ucwords(strtolower($t));
    }

    private function normKey(?string $s): string
    {
        return SlateMetrics::normKey($s);
    }

    /**
     * Same spotlight alltimes row /home uses for the Y'Day Wins/Loss board.
     *
     * @return array{winCount:int,lossCount:int,formattedRecordDate:string,dateString:string}
     */
    private function spotlightScoreboard(): array
    {
        $row = DB::table('alltimes')
            ->where('sport', 'spotlight')
            ->orderByDesc('date')
            ->limit(1)
            ->first();

        $winCount = (int) ($row->win ?? 0);
        $lossCount = (int) ($row->loss ?? 0);
        $formattedRecordDate = '';
        $dateString = "Y'Day";

        if (! empty($row->date)) {
            $recordDate = Carbon::parse($row->date);
            $formattedRecordDate = $recordDate->format('m/d');
            $dateString = $recordDate->isToday() ? 'Today' : "Y'Day";
        }

        return compact('winCount', 'lossCount', 'formattedRecordDate', 'dateString');
    }
}
