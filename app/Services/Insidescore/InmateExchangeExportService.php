<?php

namespace App\Services\Insidescore;

use App\Http\Controllers\OddsController;
use App\Models\InmateAccount;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class InmateExchangeExportService
{
    /** Corrlinks safe limit per message / file. */
    public const MAX_CHARS = 12750;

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
     * Dates to generate for a request date. Between 1:00–5:59 AM ET, when the
     * request date is "today", prepend yesterday.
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

        return [$date];
    }

    /**
     * Build combined exchange text for leagues, write split TXT files, return metadata.
     *
     * @return array{
     *   date: string,
     *   dates: list<string>,
     *   early_morning_window: bool,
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
        $dates = $this->resolveExportDates($date, $now);
        $earlyMorning = count($dates) > 1;
        $leagues = $this->leaguesFromSubOptions($inmate->sub_options);
        $parts = [];

        // Yesterday first (when in 1–6 AM ET window), then today / request date.
        foreach ($dates as $exportDate) {
            foreach ($leagues as $league) {
                $text = $this->leagueText($league, $exportDate);
                if ($text !== '') {
                    $parts[] = $text;
                }
            }
        }

        $dateLabel = implode(' + ', $dates);
        $full = $parts === []
            ? "MSG\n\nNo odds for {$dateLabel} (leagues: ".implode(', ', $leagues ?: ['none']).")\n\nthanks and be safe"
            : "MSG\n\n".implode("\n\n", $parts)."\n\nthanks and be safe";

        $relativeDir = self::RELATIVE_ROOT.'/'.$date;
        Storage::disk(self::DISK)->makeDirectory($relativeDir);

        $slug = $this->inmateSlug($inmate);
        $this->clearPriorParts($relativeDir, $slug);

        $chunks = $this->splitByCharLimit($full, self::MAX_CHARS);
        $files = [];
        $multi = count($chunks) > 1;

        foreach ($chunks as $i => $chunk) {
            $part = $i + 1;
            $filename = $parts === []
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

            if ($parts === []) {
                break;
            }
        }

        return [
            'date' => $date,
            'dates' => $dates,
            'early_morning_window' => $earlyMorning,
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
     * Generate combined All-leagues TXT (admin Inmate Exchange All), save under
     * insidescore/inmate-exchange/{date}/all.txt for generation history.
     *
     * @return array{
     *   date: string,
     *   dates: list<string>,
     *   early_morning_window: bool,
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
        $dates = $this->resolveExportDates($date, $now);
        $earlyMorning = count($dates) > 1;
        $parts = [];

        foreach ($dates as $exportDate) {
            foreach (self::allLeagues() as $league) {
                $text = $this->leagueText($league, $exportDate);
                if ($text !== '') {
                    $parts[] = $text;
                }
            }
        }

        $dateLabel = implode(' + ', $dates);
        $empty = $parts === [];
        $full = $empty
            ? "MSG\n\nNo odds for {$dateLabel} (All leagues)\n\nthanks and be safe"
            : "MSG\n\n".implode("\n\n", $parts)."\n\nthanks and be safe";

        $relativeDir = self::RELATIVE_ROOT.'/'.$date;
        Storage::disk(self::DISK)->makeDirectory($relativeDir);

        $filename = 'all.txt';
        $relativePath = $relativeDir.'/'.$filename;
        Storage::disk(self::DISK)->put($relativePath, $full);

        return [
            'date' => $date,
            'dates' => $dates,
            'early_morning_window' => $earlyMorning,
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
                return $this->leagueTextCache[$cacheKey] = '';
            }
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
            $chunks[] = $chunk;
            $remaining = ltrim(substr($remaining, $breakAt), "\n");
        }

        return $chunks;
    }

    private function bestBreakOffset(string $window): int
    {
        $markers = ["\n\n", "\n"];
        foreach ($markers as $marker) {
            $pos = strrpos($window, $marker);
            if ($pos !== false && $pos > (int) (strlen($window) * 0.4)) {
                return $pos + strlen($marker);
            }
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
}
