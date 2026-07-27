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
        $heroImage = trim((string) ($data['hero_image'] ?? ''));

        return [
            'score' => $score !== '' ? $score : $defaults['score'],
            'headline' => $score !== '' ? $score : $defaults['score'],
            'odds' => $odds !== '' ? $odds : $defaults['odds'],
            'streak' => $streak !== '' ? $streak : $defaults['streak'],
            'trend' => $trend !== '' ? $trend : $defaults['trend'],
            'badge' => $badge !== '' ? $badge : $defaults['badge'],
            'hero_image' => $heroImage !== '' ? $heroImage : $defaults['hero_image'],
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
        $heroImage = trim((string) ($fields['hero_image'] ?? ''));

        $payload = [
            'score' => $score !== '' ? $score : $current['score'],
            'odds' => $odds !== '' ? $odds : $current['odds'],
            'streak' => $streak !== '' ? $streak : $current['streak'],
            'trend' => $trend !== '' ? $trend : $current['trend'],
            'badge' => $badge !== '' ? $badge : $current['badge'],
            'hero_image' => $heroImage !== '' ? $heroImage : $current['hero_image'],
            'updated_at' => now()->toIso8601String(),
        ];
        $payload['headline'] = $payload['score'];

        Storage::disk('local')->put(
            self::STORAGE_PATH,
            json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
        );

        return $payload;
    }

    private function defaults(): array
    {
        $cfg = config('romper_lobby.marquee', []);
        $email = config('email_romper_room.live_marquee', []);

        $score = (string) ($cfg['score'] ?? $email['headline'] ?? 'BREAKING: Check today\'s top play');

        return [
            'score' => $score,
            'headline' => $score,
            'odds' => (string) ($cfg['odds'] ?? $email['odds'] ?? '+450'),
            'streak' => (string) ($cfg['streak'] ?? $email['streak'] ?? '12-1'),
            'trend' => (string) ($cfg['trend'] ?? $email['trend'] ?? '98% UP'),
            'badge' => (string) ($cfg['badge'] ?? $email['badge'] ?? 'LIVE MARQUEE'),
            'hero_image' => (string) ($cfg['hero_image'] ?? $email['hero_image'] ?? 'img/romper-lobby/marquee-hero.jpg'),
            'updated_at' => null,
        ];
    }
}
