<?php

namespace App\Http\Controllers\HomepageV2;

use App\Http\Controllers\Controller;
use App\Services\HomepageV2\HomepageV2ScoreboardBarService;
use App\Services\RomperLobby\RomperLobbyPageService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;

/**
 * Standalone Peredion index-9 homepage at /homepage_v2.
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
            'heroJumbotronUrl' => $this->heroImage($heroJumbotron, 'img/homepage-v2/jumbotron-underside.jpg'),
            'heroScoreboardLogoUrl' => $this->heroImage($heroScoreboardLogo, 'img/SportsData_NFL.png'),
            'heroScoreboardLogoPosition' => $heroScoreboardLogoPosition,
        ]);
    }

    /**
     * Resolve a hero image: the admin-uploaded file under storage when it
     * actually exists on disk, otherwise the bundled default. A home_settings
     * value can point at an upload that never reached this environment (a DB
     * dump without its storage files), which would otherwise render broken.
     */
    private function heroImage(string $setting, string $default): string
    {
        $setting = ltrim($setting, '/');

        if ($setting !== '' && is_file(storage_path('app/public/' . $setting))) {
            return asset('storage/' . $setting);
        }

        return asset($default);
    }

    /**
     * Graphical Score Buzz block: a slate "pulse" (favorites ATS + O/U splits)
     * plus a short ticker of recent finals.
     *
     * @return array{pulse:array<string,int>,games:array<int,array<string,mixed>>}
     */
    private function scoreBuzzBlock(): array
    {
        $slate = $this->recentScoreBuzz(40);

        $favW = $favL = $ov = $un = 0;
        foreach ($slate as $g) {
            $ats = $g['ats'];
            if ($ats !== '' && $ats !== 'T' && $ats !== 'Z') {
                $teamFav = $g['line'] !== null && $g['line'] < 0;
                if ($teamFav === $g['atsCover']) { $favW++; } else { $favL++; }
            }
            if ($g['ou'] === 'O') { $ov++; } elseif ($g['ou'] === 'U') { $un++; }
        }
        $favTot = $favW + $favL;
        $ouTot = $ov + $un;

        return [
            'pulse' => [
                'games'    => count($slate),
                'favW'     => $favW,
                'favL'     => $favL,
                'coverPct' => $favTot > 0 ? (int) round($favW / $favTot * 100) : 0,
                'over'     => $ov,
                'under'    => $un,
                'overPct'  => $ouTot > 0 ? (int) round($ov / $ouTot * 100) : 0,
            ],
            'games' => array_slice($slate, 0, 6),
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
        $s = strtolower(trim((string) $s));
        $s = (string) @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s);
        $s = str_replace("'", '', $s);
        $s = str_replace('&', ' and ', $s);
        $s = preg_replace('/[^a-z0-9]+/', ' ', $s) ?? $s;
        $s = trim($s);
        $s = preg_replace('/\bst\b/', 'state', $s) ?? $s;
        // Our teams table suffixes some names ("Pittsburgh U", "Minnesota U");
        // ESPN foe names don't, so drop a standalone "u"/"university" to match.
        $s = preg_replace('/\b(u|university)\b/', '', $s) ?? $s;
        $s = preg_replace('/\s+/', ' ', $s) ?? $s;

        return trim($s);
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
