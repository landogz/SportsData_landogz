<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

/**
 * JSON blobs Marc feeds (Div boxes, etc.) — not git, not scraped.
 */
final class MarcFeedStore
{
    public static function get(string $key, $default = null)
    {
        $path = self::path($key);
        if (! Storage::disk('local')->exists($path)) {
            return $default;
        }
        $raw = Storage::disk('local')->get($path);
        $decoded = json_decode($raw, true);

        return is_array($decoded) ? $decoded : $default;
    }

    public static function put(string $key, array $payload): void
    {
        Storage::disk('local')->put(self::path($key), json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    public static function path(string $key): string
    {
        $safe = preg_replace('/[^a-z0-9_\-]/i', '', $key) ?: 'feed';

        return 'marc_feeds/' . $safe . '.json';
    }
}
