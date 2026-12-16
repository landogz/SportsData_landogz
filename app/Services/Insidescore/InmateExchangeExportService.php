<?php

namespace App\Services\Insidescore;

use App\Services\Insidescore\InmateExchangeEspn\InmateExchangeEspnClient;
use App\Http\Controllers\OddsController;
use App\Models\InmateAccount;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class InmateExchangeExportService
{
    /** Corrlinks safe limit per message / file. */
    public const MAX_CHARS = 12750;

    /**
     * Soft cap for appending NFL weekly at 7 AM–2 PM ET.
     * If daily + weekly would reach this size, omit weekly from the generated output.
     */
    public const NFL_WEEKLY_APPEND_CHAR_LIMIT = 12700;

    /** Leagues ESPN can build a slate for (automatic fallback when the odds feed has no games). */
    public const ESPN_LEAGUES = ['NFL', 'NCAAFB', 'NBA', 'NCAAB', 'WNBA', 'MLB', 'NHL'];

    private const DISK = 'public';

    private const RELATIVE_ROOT = 'insidescore/inmate-exchange';

    /** @var array<string, string> */
    private array $leagueTextCache = [];

    public function __construct(
        private OddsController $oddsController
    ) {}

    /**
     * Map inmate sub_options tokens → Inmate Exchange league keys.
     * Skips options with no exchange format (ufc, nascar, picks_expert).
     *
     * @return list<string>
     */
    public function leaguesFromSubOptions(?string $subOptions): array
    {
        $map = [
            'nfl' => 'NFL',
            'nba' => 'NBA',
            'wnba' => 'WNBA',
            'cfl' => 'CFL',
            'mlb' => 'MLB',
            'ncaafb' => 'NCAAFB',
            'cfb' => 'NCAAFB',
            'ncaab' => 'NCAAB',
            'cbb' => 'NCAAB',
            'nhl' => 'NHL',
            'soccer' => 'SOCCER',
            'golf' => 'GOLF',
        ];

        $tokens = preg_split('/\s*,\s*/', strtolower(trim((string) $subOptions))) ?: [];
        $leagues = [];
        foreach ($tokens as $token) {
            $token = trim($token);
            if ($token === '' || ! isset($map[$token])) {
                continue;
            }
            $leagues[] = $map[$token];
        }

        return array_values(array_unique($leagues));
    }

    /**
     * Early-morning window (America/New_York): include yesterday + today so
     * overnight finals still ship with the morning slate.
     */
    public function isEarlyMorningWindow(?Carbon $now = null): bool
    {
        $now = $now ?: Carbon::now('America/New_York');

        return $now->hour >= 1 && $now->hour < 6;
    }

    /**
     * 5:30–6:30 PM America/New_York (inclusive): Corrlinks daily file is tomorrow's games.
     */
    public function isEveningTomorrowWindow(?Carbon $now = null): bool
    {
        $now = $now ?: Carbon::now('America/New_York');
        $minutes = ($now->hour * 60) + $now->minute;

        return $minutes >= (17 * 60 + 30) && $minutes <= (18 * 60 + 30);
    }

    /**
     * 7:00 AM–1:59 PM America/New_York —
     * NFL weekly may append under the daily slate; CFB weekly ships as its own Corrlinks file.
     */
    public function isNflWeeklyAppendWindow(?Carbon $now = null): bool
    {
        $now = $now ?: Carbon::now('America/New_York');

        return $now->hour >= 7 && $now->hour < 14;
    }

    /** Alias for the shared 7 AM–2 PM ET weekly window. */
    public function isMorningWeeklyWindow(?Carbon $now = null): bool
    {
        return $this->isNflWeeklyAppendWindow($now);
    }

    /**
     * NFL weekly day blocks (current Tue–Mon), no MSG / thanks wrapper.
     *
     * @return list<string>
     */
    public function nflWeeklyParts(?Carbon $now = null): array
    {
        $parts = [];
        foreach ($this->upcomingWeekDates($now) as $exportDate) {
            $text = $this->leagueText('NFL', $exportDate);
            if ($text !== '') {
                $parts[] = $text;
            }
        }

        return $parts;
    }

    /**
     * CFB weekly day blocks (current Tue–Mon), no MSG / thanks wrapper.
     *
     * @return list<string>
     */
    public function cfbWeeklyParts(?Carbon $now = null): array
    {
        $parts = [];
        foreach ($this->upcomingWeekDates($now) as $exportDate) {
            $text = $this->leagueText('NCAAFB', $exportDate);
            if ($text !== '') {
                $parts[] = $text;
            }
        }

        return $parts;
    }

    /**
     * 7 AM–2 PM ET only: write CFB Weekly as its own Corrlinks file(s), split at MAX_CHARS.
     * Returns null outside the window.
     *
     * @return array{
     *   active: bool,
     *   league: string,
     *   label: string,
     *   week_start: string,
     *   week_end: string,
     *   dates: list<string>,
     *   empty: bool,
     *   character_count: int,
     *   file_count: int,
     *   directory: string,
     *   directory_url: string,
     *   files: list<array{part: int, filename: string, path: string, url: string, characters: int}>
     * }|null
     */
    public function exportCfbWeeklyForCorrlinks(?Carbon $now = null): ?array
    {
        $now = $now ?: Carbon::now('America/New_York');
        if (! $this->isMorningWeeklyWindow($now)) {
            return null;
        }

        $calendarDates = $this->calendarWeekDates($now);
        $dates = $this->upcomingWeekDates($now);
        $weekStart = $calendarDates[0];
        $weekEnd = $calendarDates[count($calendarDates) - 1];
        $parts = $this->cfbWeeklyParts($now);
        $dateLabel = $weekStart.'–'.$weekEnd;
        $empty = $parts === [];
        $full = $empty
            ? "MSG\n\nNo odds for {$dateLabel} (NCAAFB weekly)\n\nthanks and be safe"
            : $this->composeMessage($parts);

        $relativeDir = self::RELATIVE_ROOT.'/'.$weekStart;
        Storage::disk(self::DISK)->makeDirectory($relativeDir);
        $this->clearWeeklyPrefixedFiles($relativeDir, 'cfb-weekly');

        $chunks = $empty ? [$full] : $this->splitByCharLimit($full, self::MAX_CHARS);
        $files = [];
        $multi = ! $empty && count($chunks) > 1;

        foreach ($chunks as $i => $chunk) {
            $part = $i + 1;
            $filename = $empty
                ? 'cfb-weekly_empty.txt'
                : ($multi ? "cfb-weekly_part{$part}.txt" : 'cfb-weekly.txt');
            $relativePath = $relativeDir.'/'.$filename;
            Storage::disk(self::DISK)->put($relativePath, $chunk);
            $files[] = [
                'part' => $part,
                'filename' => $filename,
                'path' => 'storage/'.$relativePath,
                'url' => Storage::disk(self::DISK)->url($relativePath),
                'characters' => strlen($chunk),
            ];
            if ($empty) {
                break;
            }
        }

        return [
            'active' => true,
            'league' => 'NCAAFB',
            'label' => 'CFB Weekly Update',
            'week_start' => $weekStart,
            'week_end' => $weekEnd,
            'dates' => $dates,
            'empty' => $empty,
            'character_count' => strlen($full),
            'file_count' => count($files),
            'directory' => 'storage/'.$relativeDir,
            'directory_url' => Storage::disk(self::DISK)->url($relativeDir),
            'files' => $files,
        ];
    }

    /**
     * Wrap league blocks into a Corrlinks MSG body.
     *
     * @param  list<string>  $parts
     */
    public function composeMessage(array $parts): string
    {
        if ($parts === []) {
            return '';
        }

        return "MSG\n\n".implode("\n\n", $parts)."\n\nthanks and be safe";
    }

    /**
     * During 7 AM–2 PM ET, append NFL weekly at the bottom under {@see NFL_WEEKLY_APPEND_CHAR_LIMIT}:
     * 1) all leagues + NFL weekly — keep if under limit
     * 2) else drop NHL, keep NFL weekly — keep if under limit
     * 3) else restore NHL and omit NFL weekly
     *
     * @param  list<array{league: string, text: string}>  $blocks
     * @return array{
     *   0: list<array{league: string, text: string}>,
     *   1: bool,
     *   2: bool
     * } [blocks, weeklyAppended, nhlOmitted]
     */
    public function applyNflWeeklyAppend(array $blocks, ?Carbon $now = null): array
    {
        $now = $now ?: Carbon::now('America/New_York');
        if ($blocks === [] || ! $this->isNflWeeklyAppendWindow($now)) {
            return [$blocks, false, false];
        }

        $weekly = $this->nflWeeklyParts($now);
        if ($weekly === []) {
            return [$blocks, false, false];
        }

        $limit = self::NFL_WEEKLY_APPEND_CHAR_LIMIT;
        $weeklyBlocks = [];
        foreach ($weekly as $text) {
            $weeklyBlocks[] = ['league' => 'NFL-WEEKLY', 'text' => $text];
        }

        $allParts = array_column($blocks, 'text');
        $withWeekly = array_merge($allParts, $weekly);
        if (strlen($this->composeMessage($withWeekly)) < $limit) {
            return [array_merge($blocks, $weeklyBlocks), true, false];
        }

        $withoutNhl = array_values(array_filter(
            $blocks,
            static fn (array $b): bool => strtoupper((string) ($b['league'] ?? '')) !== 'NHL'
        ));
        $noNhlParts = array_column($withoutNhl, 'text');
        $withWeeklyNoNhl = array_merge($noNhlParts, $weekly);
        if ($withWeeklyNoNhl !== [] && strlen($this->composeMessage($withWeeklyNoNhl)) < $limit) {
            return [array_merge($withoutNhl, $weeklyBlocks), true, true];
        }

        // Still over the soft cap — keep NHL, drop weekly.
        return [$blocks, false, false];
    }

    /**
     * Dates to generate for a request date.
     * - 1:00–5:59 AM ET + today → [yesterday, today]
     * - 5:30–6:30 PM ET + today → [tomorrow]
     *
     * @return list<string>
     */
    public function resolveExportDates(string $date, ?Carbon $now = null): array
    {
        $now = $now ?: Carbon::now('America/New_York');
        $date = Carbon::parse($date, 'America/New_York')->toDateString();
        $today = $now->copy()->startOfDay()->toDateString();

        if ($this->isEarlyMorningWindow($now) && $date === $today) {
            $yesterday = Carbon::parse($date, 'America/New_York')->subDay()->toDateString();

            return [$yesterday, $date];
        }

        if ($this->isEveningTomorrowWindow($now) && $date === $today) {
            // Only tomorrow — no today rows during the evening handoff window.
            return [$now->copy()->startOfDay()->addDay()->toDateString()];
        }

        return [$date];
    }

    /**
     * Build combined exchange text for leagues, write split TXT files, return metadata.
     *
     * @return array{
     *   date: string,
     *   dates: list<string>,
     *   early_morning_window: bool,
     *   evening_tomorrow_window: bool,
     *   nfl_weekly_append_window: bool,
     *   nfl_weekly_appended: bool,
     *   nhl_omitted_for_nfl_weekly: bool,
     *   leagues: list<string>,
     *   character_count: int,
     *   file_count: int,
     *   directory: string,
     *   directory_url: string,
     *   files: list<array{part: int, path: string, url: string, characters: int, filename: string}>
     * }
     */
    public function exportForInmate(InmateAccount $inmate, string $date): array
    {
        $now = Carbon::now('America/New_York');
        $date = Carbon::parse($date, 'America/New_York')->toDateString();
        $today = $now->copy()->startOfDay()->toDateString();
        $dates = $this->resolveExportDates($date, $now);
        $earlyMorning = $this->isEarlyMorningWindow($now) && $date === $today;
        $eveningTomorrow = $this->isEveningTomorrowWindow($now) && $date === $today;
        // Evening remap: store under tomorrow so folder matches the slate.
        $storageDate = $eveningTomorrow ? ($dates[0] ?? $date) : $date;
        $leagues = $this->leaguesFromSubOptions($inmate->sub_options);
        $blocks = [];

        // Yesterday first (when in 1–6 AM ET window), then today / tomorrow / request date.
        foreach ($dates as $exportDate) {
            foreach ($leagues as $league) {
                $text = $this->leagueText($league, $exportDate);
                if ($text !== '') {
                    $blocks[] = ['league' => $league, 'text' => $text];
                }
            }
        }

        $nflWeeklyAppended = false;
        $nhlOmitted = false;
        // 7 AM–2 PM ET: NFL weekly at bottom (may drop NHL to fit under 12,700).
        if ($blocks !== [] && in_array('NFL', $leagues, true)) {
            [$blocks, $nflWeeklyAppended, $nhlOmitted] = $this->applyNflWeeklyAppend($blocks, $now);
        }

        $parts = array_column($blocks, 'text');
        $dateLabel = implode(' + ', $dates);
        $full = $parts === []
            ? "MSG\n\nNo odds for {$dateLabel} (leagues: ".implode(', ', $leagues ?: ['none']).")\n\nthanks and be safe"
            : $this->composeMessage($parts);

        $relativeDir = self::RELATIVE_ROOT.'/'.$storageDate;
        Storage::disk(self::DISK)->makeDirectory($relativeDir);

        $slug = $this->inmateSlug($inmate);
        $this->clearPriorParts($relativeDir, $slug);

        $chunks = $this->splitByCharLimit($full, self::MAX_CHARS);
        $files = [];
        $multi = count($chunks) > 1;
        $isEmpty = $parts === [];

        foreach ($chunks as $i => $chunk) {
            $part = $i + 1;
            $filename = $isEmpty
                ? "{$slug}_empty.txt"
                : ($multi ? "{$slug}_part{$part}.txt" : "{$slug}.txt");

            $relativePath = $relativeDir.'/'.$filename;
            Storage::disk(self::DISK)->put($relativePath, $chunk);
            $files[] = [
                'part' => $part,
                'filename' => $filename,
                'path' => 'storage/'.$relativePath,
                'url' => Storage::disk(self::DISK)->url($relativePath),
                'characters' => strlen($chunk),
            ];

            if ($isEmpty) {
                break;
            }
        }

        return [
            'date' => $storageDate,
            'dates' => $dates,
            'early_morning_window' => $earlyMorning,
            'evening_tomorrow_window' => $eveningTomorrow,
            'nfl_weekly_append_window' => $this->isNflWeeklyAppendWindow($now),
            'nfl_weekly_appended' => $nflWeeklyAppended,
            'nhl_omitted_for_nfl_weekly' => $nhlOmitted,
            'leagues' => $leagues,
            'character_count' => strlen($full),
            'file_count' => count($files),
            'directory' => 'storage/'.$relativeDir,
            'directory_url' => Storage::disk(self::DISK)->url($relativeDir),
            'files' => $files,
        ];
    }

    public function resetCache(): void
    {
        $this->leagueTextCache = [];
    }

    /**
     * Same league set as /insidescore/inmate-exchange "All".
     *
     * @return list<string>
     */
    public static function allLeagues(): array
    {
        return ['NFL', 'NBA', 'NCAAB', 'NCAAFB', 'MLB', 'NHL', 'CFL', 'WNBA', 'SOCCER', 'GOLF'];
    }

    /**
     * Generate combined All-leagues TXT for history — finals only (FScore/ATS).
     * Open / Public% slate games are omitted. Used by API + 2:00/3:30 AM schedule.
     *
     * @return array{
     *   date: string,
     *   dates: list<string>,
     *   early_morning_window: bool,
     *   evening_tomorrow_window: bool,
     *   empty: bool,
     *   character_count: int,
     *   filename: string,
     *   file: string,
     *   url: string
     * }
     */
    public function exportAll(string $date): array
    {
        $now = Carbon::now('America/New_York');
        $date = Carbon::parse($date, 'America/New_York')->toDateString();
        $today = $now->copy()->startOfDay()->toDateString();
        $dates = $this->resolveExportDates($date, $now);
        $earlyMorning = $this->isEarlyMorningWindow($now) && $date === $today;
        $eveningTomorrow = $this->isEveningTomorrowWindow($now) && $date === $today;
        $storageDate = $eveningTomorrow ? ($dates[0] ?? $date) : $date;
        $parts = [];

        foreach ($dates as $exportDate) {
            foreach (self::allLeagues() as $league) {
                $text = $this->leagueTextFinalsOnly($league, $exportDate);
                if ($text !== '') {
                    $parts[] = $text;
                }
            }
        }

        $dateLabel = implode(' + ', $dates);
        $empty = $parts === [];
        $full = $empty
            ? "MSG\n\nNo finals for {$dateLabel} (All leagues)\n\nthanks and be safe"
            : "MSG\n\n".implode("\n\n", $parts)."\n\nthanks and be safe";

        $relativeDir = self::RELATIVE_ROOT.'/'.$storageDate;
        Storage::disk(self::DISK)->makeDirectory($relativeDir);

        $filename = 'all.txt';
        $relativePath = $relativeDir.'/'.$filename;
        Storage::disk(self::DISK)->put($relativePath, $full);

        return [
            'date' => $storageDate,
            'dates' => $dates,
            'early_morning_window' => $earlyMorning,
            'evening_tomorrow_window' => $eveningTomorrow,
            'empty' => $empty,
            'character_count' => strlen($full),
            'filename' => $filename,
            'file' => 'storage/'.$relativePath,
            'url' => Storage::disk(self::DISK)->url($relativePath),
        ];
    }

    /**
     * Past All generations on disk (date folders that contain all.txt).
     *
     * @return list<array{date: string, file: string, url: string, filename: string}>
     */
    public function listAllHistory(): array
    {
        $disk = Storage::disk(self::DISK);
        if (! $disk->exists(self::RELATIVE_ROOT)) {
            return [];
        }

        $rows = [];
        foreach ($disk->directories(self::RELATIVE_ROOT) as $dir) {
            $date = basename($dir);
            if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
                continue;
            }
            $relativePath = $dir.'/all.txt';
            if (! $disk->exists($relativePath)) {
                continue;
            }
            $rows[] = [
                'date' => $date,
                'filename' => 'all.txt',
                'file' => 'storage/'.$relativePath,
                'url' => $disk->url($relativePath),
            ];
        }

        usort($rows, static function (array $a, array $b): int {
            return strcmp($b['date'], $a['date']);
        });

        return $rows;
    }

    /**
     * Full calendar slate week Tue–Mon (ET), including days already played.
     * Mon rolls forward to tomorrow (new Tue). Tue–Sun = week starting this / most recent Tue.
     * Used for week_start / week_end labels and storage folder names.
     *
     * @return list<string>
     */
    public function calendarWeekDates(?Carbon $now = null): array
    {
        $today = ($now ?: Carbon::now('America/New_York'))->copy()->startOfDay();
        if ($today->isMonday()) {
            // Week just ended Monday — pull the slate that opens tomorrow.
            $start = $today->copy()->addDay();
        } else {
            // Tue–Sun: current week began on this / the most recent Tuesday.
            $start = $today->copy()->startOfWeek(Carbon::TUESDAY);
        }

        $dates = [];
        for ($i = 0; $i < 7; $i++) {
            $dates[] = $start->copy()->addDays($i)->toDateString();
        }

        return $dates;
    }

    /**
     * Remaining slate days for Weekly Update (today + future only).
     * Past days in the Tue–Mon window are dropped so inmates only get what's still live.
     * Same window as /insidescore/inmate-exchange NFL/CFB Weekly Update.
     *
     * @return list<string>
     */
    public function upcomingWeekDates(?Carbon $now = null): array
    {
        $today = ($now ?: Carbon::now('America/New_York'))->copy()->startOfDay()->toDateString();
        $dates = [];
        foreach ($this->calendarWeekDates($now) as $date) {
            if ($date >= $today) {
                $dates[] = $date;
            }
        }

        return $dates;
    }

    /**
     * Leagues available for Weekly Update API (Bowl excluded).
     *
     * @return list<string>
     */
    public static function weeklyLeagues(): array
    {
        return ['NFL', 'NCAAFB'];
    }

    /**
     * Normalize weekly league token (NFL / NCAAFB / CFB).
     */
    public function normalizeWeeklyLeague(string $league): ?string
    {
        $key = strtoupper(trim($league));
        if ($key === 'CFB') {
            $key = 'NCAAFB';
        }

        return in_array($key, self::weeklyLeagues(), true) ? $key : null;
    }

    /**
     * Generate one Weekly Update TXT (NFL or NCAAFB) for the upcoming Tue–Mon week.
     * Bowl is not supported. Saves under insidescore/inmate-exchange/{week_start}/.
     *
     * @return array{
     *   league: string,
     *   label: string,
     *   date: string,
     *   dates: list<string>,
     *   week_start: string,
     *   week_end: string,
     *   empty: bool,
     *   character_count: int,
     *   filename: string,
     *   file: string,
     *   url: string
     * }
     */
    public function exportWeekly(string $league, ?Carbon $now = null): array
    {
        $league = $this->normalizeWeeklyLeague($league);
        if ($league === null) {
            throw new \InvalidArgumentException('Weekly Update supports NFL and NCAAFB (CFB) only — Bowl is excluded.');
        }

        $calendarDates = $this->calendarWeekDates($now);
        $dates = $this->upcomingWeekDates($now);
        $weekStart = $calendarDates[0];
        $weekEnd = $calendarDates[count($calendarDates) - 1];
        $parts = [];

        foreach ($dates as $exportDate) {
            $text = $this->leagueText($league, $exportDate);
            if ($text !== '') {
                $parts[] = $text;
            }
        }

        $dateLabel = $weekStart.'–'.$weekEnd;
        $empty = $parts === [];
        $full = $empty
            ? "MSG\n\nNo odds for {$dateLabel} ({$league} weekly)\n\nthanks and be safe"
            : "MSG\n\n".implode("\n\n", $parts)."\n\nthanks and be safe";

        $relativeDir = self::RELATIVE_ROOT.'/'.$weekStart;
        Storage::disk(self::DISK)->makeDirectory($relativeDir);

        $filename = $league === 'NFL' ? 'nfl-weekly.txt' : 'cfb-weekly.txt';
        $relativePath = $relativeDir.'/'.$filename;
        Storage::disk(self::DISK)->put($relativePath, $full);

        return [
            'league' => $league,
            'label' => 'Weekly Update',
            'date' => $weekStart,
            'dates' => $dates,
            'week_start' => $weekStart,
            'week_end' => $weekEnd,
            'empty' => $empty,
            'character_count' => strlen($full),
            'filename' => $filename,
            'file' => 'storage/'.$relativePath,
            'url' => Storage::disk(self::DISK)->url($relativePath),
        ];
    }

    /**
     * NFL + CFB Weekly Updates (no Bowl). Optional league filter.
     *
     * @param  list<string>|null  $leagues
     * @return array{
     *   week_start: string,
     *   week_end: string,
     *   week_dates: list<string>,
     *   updates: list<array<string, mixed>>
     * }
     */
    public function exportWeeklyUpdates(?array $leagues = null, ?Carbon $now = null): array
    {
        $targets = self::weeklyLeagues();
        if ($leagues !== null && $leagues !== []) {
            $normalized = [];
            foreach ($leagues as $league) {
                $key = $this->normalizeWeeklyLeague((string) $league);
                if ($key !== null) {
                    $normalized[] = $key;
                }
            }
            $targets = array_values(array_unique($normalized));
        }

        $calendarDates = $this->calendarWeekDates($now);
        $weekDates = $this->upcomingWeekDates($now);
        $updates = [];
        foreach ($targets as $league) {
            $updates[] = $this->exportWeekly($league, $now);
        }

        return [
            'week_start' => $calendarDates[0],
            'week_end' => $calendarDates[count($calendarDates) - 1],
            'week_dates' => $weekDates,
            'updates' => $updates,
        ];
    }

    private function leagueText(string $league, string $date): string
    {
        $cacheKey = strtoupper($league).'|'.$date;
        if (array_key_exists($cacheKey, $this->leagueTextCache)) {
            return $this->leagueTextCache[$cacheKey];
        }

        $text = $this->oddsController->generateOddsText($league, $date, 158, true);
        if (strpos($text, 'Unknown league') !== false) {
            return $this->leagueTextCache[$cacheKey] = '';
        }
        if (! $this->hasOddsData($text)) {
            $withFinals = $this->oddsController->generateOddsText($league, $date, 158, true);
            if (strpos($withFinals, 'Unknown league') === false && $this->hasOddsData($withFinals)) {
                $text = $withFinals;
            } else {
                return $this->leagueTextCache[$cacheKey] = $this->espnFallbackText($league, $date, false);
            }
        }

        return $this->leagueTextCache[$cacheKey] = $this->stripThanksAndBeSafe($text);
    }

    /** Odds feed (DonBest) had no games for this league/date: build the block from ESPN instead. */
    private function espnFallbackText(string $league, string $date, bool $finalsOnly): string
    {
        if (! InmateExchangeEspnClient::fallbackEnabled() || ! in_array(strtoupper($league), self::ESPN_LEAGUES, true)) {
            return '';
        }
        $text = $this->oddsController->generateOddsText($league, $date, 158, true, $finalsOnly, true);
        if (strpos($text, 'Unknown league') !== false || ! $this->hasOddsData($text)) {
            return '';
        }

        return $this->stripThanksAndBeSafe($text);
    }

    /**
     * League block for All / history: finished games only (FScore + ATS columns).
     */
    private function leagueTextFinalsOnly(string $league, string $date): string
    {
        $cacheKey = strtoupper($league).'|'.$date.'|finals';
        if (array_key_exists($cacheKey, $this->leagueTextCache)) {
            return $this->leagueTextCache[$cacheKey];
        }

        $text = $this->oddsController->generateOddsText($league, $date, 158, true, true);
        if (strpos($text, 'Unknown league') !== false) {
            return $this->leagueTextCache[$cacheKey] = '';
        }
        if (! $this->hasOddsData($text)) {
            return $this->leagueTextCache[$cacheKey] = $this->espnFallbackText($league, $date, true);
        }

        return $this->leagueTextCache[$cacheKey] = $this->stripThanksAndBeSafe($text);
    }

    private function stripThanksAndBeSafe(string $text): string
    {
        $lines = explode("\n", $text);
        while (count($lines) > 0) {
            $last = trim((string) end($lines));
            if ($last === '' || strpos($last, 'thanks and be safe') !== false) {
                array_pop($lines);
            } else {
                break;
            }
        }

        return implode("\n", $lines);
    }

    private function hasOddsData(string $text): bool
    {
        $lines = explode("\n", $text);
        $endIdx = null;
        foreach ($lines as $i => $line) {
            if (strpos(trim($line), 'thanks and be safe') !== false) {
                $endIdx = $i;
                break;
            }
        }
        if ($endIdx === null) {
            $endIdx = count($lines);
        }
        if ($endIdx <= 2) {
            return false;
        }
        $content = array_slice($lines, 2, $endIdx - 2);
        $nonBlank = array_filter($content, static fn ($l) => trim((string) $l) !== '');

        return count($nonBlank) > 1;
    }

    /**
     * Split text into chunks ≤ $maxChars, preferring blank-line / newline boundaries.
     * Never leave a league title (e.g. "NBA\t\t11.12.26") alone at the end of a part —
     * that title moves with its game rows into the next file.
     *
     * @return list<string>
     */
    public function splitByCharLimit(string $text, int $maxChars = self::MAX_CHARS): array
    {
        if ($text === '') {
            return [''];
        }
        if (strlen($text) <= $maxChars) {
            return [$text];
        }

        $chunks = [];
        $remaining = $text;
        while ($remaining !== '') {
            if (strlen($remaining) <= $maxChars) {
                $chunks[] = $remaining;
                break;
            }
            $window = substr($remaining, 0, $maxChars);
            $breakAt = $this->bestBreakOffset($window);
            if ($breakAt <= 0) {
                $breakAt = $maxChars;
            }
            $chunk = rtrim(substr($remaining, 0, $breakAt), "\n");
            if ($chunk === '') {
                $chunk = substr($remaining, 0, $maxChars);
                $breakAt = strlen($chunk);
            }

            // Peel orphan league title off the end so it stays with details in the next part.
            // Keep original $breakAt (title was inside this cut); prepend peeled title onto remaining.
            [$kept, $orphan] = $this->peelTrailingOrphanLeagueHeaders($chunk);
            if ($kept === '') {
                // Title alone filled the window — hard-split so we still progress.
                $kept = $chunk;
                $orphan = '';
            }

            $chunks[] = $kept;
            $remaining = ltrim(substr($remaining, $breakAt), "\n");
            if ($orphan !== '') {
                $remaining = $orphan.($remaining !== '' ? "\n\n".$remaining : '');
            }
        }

        return $chunks;
    }

    /**
     * League title line: "NBA\t\t11.12.26" / "NFL\t\t11.10.26".
     */
    private function isLeagueTitleLine(string $line): bool
    {
        return (bool) preg_match('/^[A-Z]{2,12}\t+\d{1,2}\.\d{1,2}\.\d{2}\s*$/', trim($line));
    }

    /**
     * True when text is only a league title (plus blank lines) — no game rows yet.
     */
    private function isOnlyOrphanLeagueHeader(string $text): bool
    {
        $lines = preg_split("/\r\n|\n|\r/", $text) ?: [];
        $seenTitle = false;
        foreach ($lines as $line) {
            if (trim($line) === '') {
                continue;
            }
            if ($this->isLeagueTitleLine($line)) {
                $seenTitle = true;
                continue;
            }

            return false;
        }

        return $seenTitle;
    }

    /**
     * Move trailing orphan league title block(s) out of $chunk so the next part keeps title + details together.
     *
     * @return array{0: string, 1: string} [keptChunk, orphanToPrepend]
     */
    private function peelTrailingOrphanLeagueHeaders(string $chunk): array
    {
        $trimmed = rtrim($chunk, "\n");
        if ($trimmed === '' || ! $this->isOnlyOrphanLeagueHeader($this->trailingBlock($trimmed))) {
            // May still end with title after a blank line — check last non-empty line.
            $lines = preg_split("/\r\n|\n|\r/", $trimmed) ?: [];
            $i = count($lines) - 1;
            while ($i >= 0 && trim((string) $lines[$i]) === '') {
                $i--;
            }
            if ($i < 0 || ! $this->isLeagueTitleLine((string) $lines[$i])) {
                return [$chunk, ''];
            }
            // Peel consecutive trailing title-only stretch (title + blanks after previous content).
            $titleStart = $i;
            while ($titleStart > 0 && trim((string) $lines[$titleStart - 1]) === '') {
                // keep blanks with previous content — stop before blank run
                break;
            }
            // Include only the title line and any blanks after it (none if title is last).
            $keptLines = array_slice($lines, 0, $titleStart);
            while (count($keptLines) > 0 && trim((string) end($keptLines)) === '') {
                array_pop($keptLines);
            }
            if ($keptLines === []) {
                return [$chunk, ''];
            }
            $orphanLines = array_slice($lines, $titleStart);
            // Drop leading blanks from orphan so next file starts on the title.
            while (count($orphanLines) > 0 && trim((string) $orphanLines[0]) === '') {
                array_shift($orphanLines);
            }

            return [implode("\n", $keptLines), implode("\n", $orphanLines)];
        }

        // Whole trailing double-newline block is title-only — peel that block.
        $pos = strrpos($trimmed, "\n\n");
        if ($pos === false) {
            return [$chunk, ''];
        }
        $kept = rtrim(substr($trimmed, 0, $pos), "\n");
        $orphan = ltrim(substr($trimmed, $pos + 2), "\n");
        if ($kept === '' || $orphan === '') {
            return [$chunk, ''];
        }

        return [$kept, $orphan];
    }

    /**
     * Text after the last blank-line boundary (or whole string).
     */
    private function trailingBlock(string $text): string
    {
        $pos = strrpos($text, "\n\n");
        if ($pos === false) {
            return $text;
        }

        return substr($text, $pos + 2);
    }

    private function bestBreakOffset(string $window): int
    {
        $minPos = (int) (strlen($window) * 0.4);

        // Prefer \n\n breaks that do not leave only a league title in the tail of this window.
        $pos = strlen($window);
        while ($pos > $minPos) {
            $chunk = substr($window, 0, $pos);
            $double = strrpos($chunk, "\n\n");
            if ($double === false || $double < $minPos) {
                break;
            }
            $tail = substr($window, $double + 2);
            if ($this->isOnlyOrphanLeagueHeader(rtrim($tail, "\n"))) {
                // This break would orphan the title at end of part — try an earlier \n\n.
                $pos = $double;
                continue;
            }

            return $double + 2;
        }

        $newline = strrpos($window, "\n");
        if ($newline !== false && $newline > $minPos) {
            return $newline + 1;
        }

        return strlen($window);
    }

    private function inmateSlug(InmateAccount $inmate): string
    {
        $id = (string) ($inmate->inmate_id ?: $inmate->id);
        $name = Str::slug((string) $inmate->name, '_');
        if ($name === '') {
            $name = 'inmate';
        }

        return $id.'_'.$name;
    }

    private function clearPriorParts(string $relativeDir, string $slug): void
    {
        $disk = Storage::disk(self::DISK);
        if (! $disk->exists($relativeDir)) {
            return;
        }
        foreach ($disk->files($relativeDir) as $file) {
            $base = basename($file);
            if (Str::startsWith($base, $slug)) {
                $disk->delete($file);
            }
        }
    }

    private function clearWeeklyPrefixedFiles(string $relativeDir, string $prefix): void
    {
        $disk = Storage::disk(self::DISK);
        if (! $disk->exists($relativeDir)) {
            return;
        }
        foreach ($disk->files($relativeDir) as $file) {
            $base = basename($file);
            if (Str::startsWith($base, $prefix)) {
                $disk->delete($file);
            }
        }
    }
}
