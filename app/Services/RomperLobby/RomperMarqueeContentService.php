<?php

namespace App\Services\RomperLobby;

use Illuminate\Support\Facades\Storage;

class RomperMarqueeContentService
{
    private const STORAGE_PATH = 'romper_marquee.json';

    public function get(): array
    {
        $defaults = $this->defaults();

        if (! Storage::disk('local')->exists(self::STORAGE_PATH)) {
            return $defaults;
        }

        try {
            $raw = Storage::disk('local')->get(self::STORAGE_PATH);
            $data = json_decode($raw, true);
            if (! is_array($data)) {
                return $defaults;
            }
        } catch (\Throwable $e) {
            return $defaults;
        }

        $score = trim((string) ($data['score'] ?? $data['headline'] ?? ''));
        $odds = trim((string) ($data['odds'] ?? ''));
        $streak = trim((string) ($data['streak'] ?? ''));
        $trend = trim((string) ($data['trend'] ?? ''));
        $badge = trim((string) ($data['badge'] ?? ''));
        $heroImages = $this->normalizeHeroImages($data, $defaults);

        return [
            'score' => $score !== '' ? $score : $defaults['score'],
            'headline' => $score !== '' ? $score : $defaults['score'],
            'odds' => $odds !== '' ? $odds : $defaults['odds'],
            'streak' => $streak !== '' ? $streak : $defaults['streak'],
            'trend' => $trend !== '' ? $trend : $defaults['trend'],
            'badge' => $badge !== '' ? $badge : $defaults['badge'],
            'hero_image' => $heroImages[0] ?? $defaults['hero_image'],
            'hero_images' => $heroImages,
            'updated_at' => $data['updated_at'] ?? null,
        ];
    }

    public function save(array $fields): array
    {
        $current = $this->get();

        $score = trim((string) ($fields['score'] ?? $fields['headline'] ?? ''));
        $odds = trim((string) ($fields['odds'] ?? ''));
        $streak = trim((string) ($fields['streak'] ?? ''));
        $trend = trim((string) ($fields['trend'] ?? ''));
        $badge = trim((string) ($fields['badge'] ?? ''));

        $heroImages = $current['hero_images'] ?? [$current['hero_image']];
        if (array_key_exists('hero_images', $fields)) {
            $heroImages = $this->sanitizeHeroImageList($fields['hero_images']);
        } elseif (array_key_exists('hero_image', $fields) && trim((string) $fields['hero_image']) !== '') {
            $heroImages = [trim((string) $fields['hero_image'])];
        }
        if ($heroImages === []) {
            $heroImages = [$this->defaults()['hero_image']];
        }

        $payload = [
            'score' => $score !== '' ? $score : $current['score'],
            'odds' => $odds !== '' ? $odds : $current['odds'],
            'streak' => $streak !== '' ? $streak : $current['streak'],
            'trend' => $trend !== '' ? $trend : $current['trend'],
            'badge' => $badge !== '' ? $badge : $current['badge'],
            'hero_image' => $heroImages[0],
            'hero_images' => $heroImages,
            'updated_at' => now()->toIso8601String(),
        ];
        $payload['headline'] = $payload['score'];

        Storage::disk('local')->put(
            self::STORAGE_PATH,
            json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
        );

        return $payload;
    }

    /**
     * Save only hero images (admin Settings).
     *
     * @param  array<int, string>  $images
     */
    public function saveHeroImages(array $images): array
    {
        return $this->save(['hero_images' => $images]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $defaults
     * @return array<int, string>
     */
    private function normalizeHeroImages(array $data, array $defaults): array
    {
        if (array_key_exists('hero_images', $data)) {
            $list = $this->sanitizeHeroImageList($data['hero_images']);
            if ($list !== []) {
                return $list;
            }
        }

        $single = trim((string) ($data['hero_image'] ?? ''));
        if ($single !== '') {
            return [$single];
        }

        $fallback = $defaults['hero_images'] ?? [$defaults['hero_image']];

        return $this->sanitizeHeroImageList($fallback);
    }

    /**
     * @param  mixed  $raw
     * @return array<int, string>
     */
    private function sanitizeHeroImageList($raw): array
    {
        if (! is_array($raw)) {
            return [];
        }

        $out = [];
        $seen = [];
        foreach ($raw as $item) {
            $url = trim((string) $item);
            if ($url === '' || isset($seen[$url])) {
                continue;
            }
            if (strlen($url) > 800) {
                continue;
            }
            // Allow relative public paths or absolute http(s) URLs
            if (! preg_match('#^(https?://|/?(img|storage)/)#i', $url)) {
                continue;
            }
            $seen[$url] = true;
            $out[] = $url;
            if (count($out) >= 12) {
                break;
            }
        }

        return $out;
    }

    private function defaults(): array
    {
        $cfg = config('romper_lobby.marquee', []);
        $email = config('email_romper_room.live_marquee', []);

        $score = (string) ($cfg['score'] ?? $email['headline'] ?? 'BREAKING: Check today\'s top play');
        $hero = (string) ($cfg['hero_image'] ?? $email['hero_image'] ?? 'img/romper-lobby/marquee-hero.jpg');
        $heroes = $cfg['hero_images'] ?? [$hero];
        if (! is_array($heroes) || $heroes === []) {
            $heroes = [$hero];
        }
        $heroes = $this->sanitizeHeroImageList($heroes);
        if ($heroes === []) {
            $heroes = ['img/romper-lobby/marquee-hero.jpg'];
        }

        return [
            'score' => $score,
            'headline' => $score,
            'odds' => (string) ($cfg['odds'] ?? $email['odds'] ?? '+450'),
            'streak' => (string) ($cfg['streak'] ?? $email['streak'] ?? '12-1'),
            'trend' => (string) ($cfg['trend'] ?? $email['trend'] ?? '98% UP'),
            'badge' => (string) ($cfg['badge'] ?? $email['badge'] ?? 'LIVE MARQUEE'),
            'hero_image' => $heroes[0],
            'hero_images' => $heroes,
            'updated_at' => null,
        ];
    }
}
