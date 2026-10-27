<?php

namespace App\Repositories\RomperMarquee;

use Illuminate\Support\Facades\Storage;

class RomperMarqueeFeaturedLineRepository
{
    private const STORAGE_PATH = 'romper_marquee_featured_line.json';

    /**
     * @return array<string, mixed>|null
     */
    public function get(): ?array
    {
        if (! Storage::disk('local')->exists(self::STORAGE_PATH)) {
            return null;
        }

        try {
            $raw = Storage::disk('local')->get(self::STORAGE_PATH);
            $data = json_decode((string) $raw, true);

            return is_array($data) ? $data : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function save(array $payload): void
    {
        Storage::disk('local')->put(
            self::STORAGE_PATH,
            json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
        );
    }
}
