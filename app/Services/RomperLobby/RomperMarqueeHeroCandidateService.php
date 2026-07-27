<?php

namespace App\Services\RomperLobby;

use App\Repositories\RomperLobby\RomperMarqueeHeroCandidateRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class RomperMarqueeHeroCandidateService
{
    /** @var array<int, array{key: string, sport: string, league: string, label: string}> */
    private const LEAGUES = [
        ['key' => 'nba', 'sport' => 'basketball', 'league' => 'nba', 'label' => 'NBA'],
        ['key' => 'wnba', 'sport' => 'basketball', 'league' => 'wnba', 'label' => 'WNBA'],
        ['key' => 'ncaab', 'sport' => 'basketball', 'league' => 'mens-college-basketball', 'label' => 'NCAAB'],
        ['key' => 'mlb', 'sport' => 'baseball', 'league' => 'mlb', 'label' => 'MLB'],
        ['key' => 'nfl', 'sport' => 'football', 'league' => 'nfl', 'label' => 'NFL'],
        ['key' => 'ncaaf', 'sport' => 'football', 'league' => 'college-football', 'label' => 'CFB'],
        ['key' => 'nhl', 'sport' => 'hockey', 'league' => 'nhl', 'label' => 'NHL'],
        ['key' => 'soccer', 'sport' => 'soccer', 'league' => 'usa.1', 'label' => 'MLS'],
    ];

    public function __construct(
        private RomperMarqueeHeroCandidateRepository $repository
    ) {}

    /**
     * Morning list of free sports photos tied to last night's games (ET).
     *
     * @return array{
     *   night_date: string,
     *   night_label: string,
     *   generated_at: string,
     *   games: array<int, array<string, mixed>>,
     *   candidates: array<int, array<string, mixed>>
     * }
     */
    public function list(?string $date = null): array
    {
        $night = $this->resolveNight($date);
        $cacheKey = 'romper_marquee_hero_candidates_v3_' . $night->format('Y-m-d');

        return Cache::remember($cacheKey, now()->addHours(6), function () use ($night) {
            return $this->buildForNight($night);
        });
    }

    /**
     * @return array{
     *   night_date: string,
     *   night_label: string,
     *   generated_at: string,
     *   games: array<int, array<string, mixed>>,
     *   candidates: array<int, array<string, mixed>>
     * }
     */
    public function refresh(?string $date = null): array
    {
        $night = $this->resolveNight($date);
        $cacheKey = 'romper_marquee_hero_candidates_v3_' . $night->format('Y-m-d');
        $payload = $this->buildForNight($night);
        Cache::put($cacheKey, $payload, now()->addHours(6));

        return $payload;
    }

    private function resolveNight(?string $date): Carbon
    {
        $tz = 'America/New_York';

        return $date
            ? Carbon::parse($date, $tz)->startOfDay()
            : Carbon::now($tz)->subDay()->startOfDay();
    }

    /**
     * @return array{
     *   night_date: string,
     *   night_label: string,
     *   generated_at: string,
     *   games: array<int, array<string, mixed>>,
     *   candidates: array<int, array<string, mixed>>
     * }
     */
    private function buildForNight(Carbon $night): array
    {
        $dateYmd = $night->format('Ymd');
        $games = [];
        $candidates = [];
        $seenUrls = [];

        $feeds = $this->repository->fetchAll(self::LEAGUES, $dateYmd);

        foreach (self::LEAGUES as $league) {
            $scoreboard = $feeds['scoreboards'][$league['key']] ?? null;
            $events = is_array($scoreboard['events'] ?? null) ? $scoreboard['events'] : [];
            $teamNeedles = [];

            foreach ($events as $event) {
                if (! is_array($event)) {
                    continue;
                }

                $status = strtolower((string) data_get($event, 'status.type.name', ''));
                $completed = (bool) data_get($event, 'status.type.completed', false);
                if (! $completed && ! in_array($status, ['final', 'final/ot', 'status_final'], true)) {
                    continue;
                }

                $competitors = data_get($event, 'competitions.0.competitors', []);
                if (! is_array($competitors)) {
                    continue;
                }

                $away = null;
                $home = null;
                foreach ($competitors as $comp) {
                    if (! is_array($comp)) {
                        continue;
                    }
                    if (($comp['homeAway'] ?? '') === 'away') {
                        $away = $comp;
                    }
                    if (($comp['homeAway'] ?? '') === 'home') {
                        $home = $comp;
                    }
                }

                $awayName = (string) data_get($away, 'team.displayName', data_get($away, 'team.name', 'Away'));
                $homeName = (string) data_get($home, 'team.displayName', data_get($home, 'team.name', 'Home'));
                $awayLogo = (string) data_get($away, 'team.logo', '');
                $homeLogo = (string) data_get($home, 'team.logo', '');
                $awayScore = (string) data_get($away, 'score', '');
                $homeScore = (string) data_get($home, 'score', '');
                $matchup = trim($awayName . ' @ ' . $homeName);
                $scoreLine = trim($awayScore . '-' . $homeScore, '-');

                $games[] = [
                    'id' => (string) ($event['id'] ?? ''),
                    'league' => $league['label'],
                    'league_key' => $league['key'],
                    'matchup' => $matchup,
                    'score' => $scoreLine,
                    'away' => $awayName,
                    'home' => $homeName,
                ];

                $teamNeedles[] = strtolower($awayName);
                $teamNeedles[] = strtolower($homeName);
                $teamNeedles[] = strtolower((string) data_get($away, 'team.shortDisplayName', ''));
                $teamNeedles[] = strtolower((string) data_get($home, 'team.shortDisplayName', ''));
                $teamNeedles[] = strtolower((string) data_get($away, 'team.abbreviation', ''));
                $teamNeedles[] = strtolower((string) data_get($home, 'team.abbreviation', ''));

                foreach ([
                    ['url' => $homeLogo, 'label' => $homeName . ' · ' . $league['label']],
                    ['url' => $awayLogo, 'label' => $awayName . ' · ' . $league['label']],
                ] as $logo) {
                    $url = trim((string) ($logo['url'] ?? ''));
                    if ($url === '' || isset($seenUrls[$url])) {
                        continue;
                    }
                    $seenUrls[$url] = true;
                    $candidates[] = [
                        'id' => 'logo_' . md5($url),
                        'url' => $url,
                        'thumb' => $url,
                        'label' => $logo['label'],
                        'caption' => $matchup . ($scoreLine !== '' ? ' · ' . $scoreLine : ''),
                        'league' => $league['label'],
                        'league_key' => $league['key'],
                        'matchup' => $matchup,
                        'source' => 'espn-logo',
                        'kind' => 'logo',
                    ];
                }
            }

            $needles = array_values(array_filter(array_unique($teamNeedles)));
            if ($needles === []) {
                continue;
            }

            $newsPayload = $feeds['news'][$league['key']] ?? null;
            $articles = is_array($newsPayload['articles'] ?? null) ? $newsPayload['articles'] : [];

            foreach ($articles as $article) {
                if (! is_array($article)) {
                    continue;
                }

                $headline = (string) ($article['headline'] ?? $article['description'] ?? '');
                $hay = strtolower($headline . ' ' . (string) ($article['description'] ?? ''));
                $matchesGame = false;
                foreach ($needles as $needle) {
                    if ($needle !== '' && str_contains($hay, $needle)) {
                        $matchesGame = true;
                        break;
                    }
                }
                if (! $matchesGame) {
                    continue;
                }

                $images = is_array($article['images'] ?? null) ? $article['images'] : [];
                foreach ($images as $image) {
                    if (! is_array($image)) {
                        continue;
                    }
                    $url = trim((string) ($image['url'] ?? ''));
                    if ($url === '' || isset($seenUrls[$url])) {
                        continue;
                    }
                    $w = (int) ($image['width'] ?? 0);
                    $h = (int) ($image['height'] ?? 0);
                    if (($w > 0 && $w < 400) || ($h > 0 && $h < 220)) {
                        continue;
                    }

                    $seenUrls[$url] = true;
                    $candidates[] = [
                        'id' => 'news_' . md5($url),
                        'url' => $url,
                        'thumb' => $url,
                        'label' => $headline !== '' ? $headline : ($league['label'] . ' photo'),
                        'caption' => (string) ($image['caption'] ?? $headline),
                        'league' => $league['label'],
                        'league_key' => $league['key'],
                        'matchup' => null,
                        'source' => 'espn-news',
                        'kind' => 'photo',
                    ];
                }
            }
        }

        // Always include free stock so the admin grid is never empty.
        foreach ($this->stockFallbacks($night) as $stock) {
            $url = $stock['url'];
            if (isset($seenUrls[$url])) {
                continue;
            }
            $seenUrls[$url] = true;
            $candidates[] = $stock;
        }

        usort($candidates, function (array $a, array $b) {
            $rank = ['photo' => 0, 'logo' => 1, 'stock' => 2];
            $ra = $rank[$a['kind'] ?? 'stock'] ?? 3;
            $rb = $rank[$b['kind'] ?? 'stock'] ?? 3;
            if ($ra !== $rb) {
                return $ra <=> $rb;
            }

            return strcmp((string) ($a['league'] ?? ''), (string) ($b['league'] ?? ''));
        });

        return [
            'night_date' => $night->format('Y-m-d'),
            'night_label' => $night->format('D, M j Y') . ' (ET)',
            'generated_at' => now('America/New_York')->toIso8601String(),
            'games' => $games,
            'candidates' => array_values($candidates),
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function stockFallbacks(Carbon $night): array
    {
        $stocks = [
            ['league' => 'NBA', 'league_key' => 'nba', 'label' => 'Basketball arena lights', 'url' => '/img/romper-lobby/stock/nba-1.jpg'],
            ['league' => 'NBA', 'league_key' => 'nba', 'label' => 'Hardwood action', 'url' => '/img/romper-lobby/stock/nba-2.jpg'],
            ['league' => 'MLB', 'league_key' => 'mlb', 'label' => 'Baseball diamond night', 'url' => '/img/romper-lobby/stock/mlb-1.jpg'],
            ['league' => 'MLB', 'league_key' => 'mlb', 'label' => 'Stadium lights', 'url' => '/img/romper-lobby/stock/mlb-2.jpg'],
            ['league' => 'NFL', 'league_key' => 'nfl', 'label' => 'Football under lights', 'url' => '/img/romper-lobby/stock/nfl-1.jpg'],
            ['league' => 'NFL', 'league_key' => 'nfl', 'label' => 'Gridiron night', 'url' => '/img/romper-lobby/stock/nfl-2.jpg'],
            ['league' => 'NHL', 'league_key' => 'nhl', 'label' => 'Arena action', 'url' => '/img/romper-lobby/stock/nhl-1.jpg'],
            ['league' => 'Soccer', 'league_key' => 'soccer', 'label' => 'Soccer stadium', 'url' => '/img/romper-lobby/stock/soccer-1.jpg'],
            ['league' => 'Soccer', 'league_key' => 'soccer', 'label' => 'Match ball', 'url' => '/img/romper-lobby/stock/soccer-2.jpg'],
            ['league' => 'CFB', 'league_key' => 'ncaaf', 'label' => 'College football crowd', 'url' => '/img/romper-lobby/stock/cfb-1.jpg'],
            ['league' => 'WNBA', 'league_key' => 'wnba', 'label' => 'Women’s basketball', 'url' => '/img/romper-lobby/stock/wnba-1.jpg'],
            ['league' => 'Local', 'league_key' => 'local', 'label' => 'Default marquee hero', 'url' => '/img/romper-lobby/marquee-hero.jpg'],
            ['league' => 'General', 'league_key' => 'general', 'label' => 'Sports energy', 'url' => '/img/romper-lobby/stock/general-1.jpg'],
        ];

        $out = [];
        foreach ($stocks as $s) {
            $out[] = [
                'id' => 'stock_' . md5($s['url']),
                'url' => $s['url'],
                'thumb' => $s['url'],
                'label' => $s['label'],
                'caption' => 'Free stock · ' . $night->format('M j') . ' morning list',
                'league' => $s['league'],
                'league_key' => $s['league_key'],
                'matchup' => null,
                'source' => 'local-stock',
                'kind' => 'stock',
            ];
        }

        return $out;
    }
}
