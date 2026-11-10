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
     * Build combined exchange text for leagues, write split TXT files, return metadata.
     *
     * @return array{
     *   date: string,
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
        $date = Carbon::parse($date, 'America/New_York')->toDateString();
        $leagues = $this->leaguesFromSubOptions($inmate->sub_options);
        $parts = [];

        foreach ($leagues as $league) {
            $text = $this->leagueText($league, $date);
            if ($text !== '') {
                $parts[] = $text;
            }
        }

        $full = $parts === []
            ? "MSG\n\nNo odds for {$date} (leagues: ".implode(', ', $leagues ?: ['none']).")\n\nthanks and be safe"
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
