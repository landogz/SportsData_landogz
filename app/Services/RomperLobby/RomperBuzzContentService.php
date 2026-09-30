<?php

namespace App\Services\RomperLobby;

use App\Support\RomperLobby\LobbyText;
use Illuminate\Support\Facades\Storage;

class RomperBuzzContentService
{
    private const STORAGE_PATH = 'romper_buzz.json';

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

        $greeting = LobbyText::plain($data['greeting'] ?? '');
        $body = LobbyText::plain($data['body'] ?? '');

        return [
            'greeting' => $greeting !== '' ? $greeting : $defaults['greeting'],
            'body' => $body !== '' ? $body : $defaults['body'],
            'icon' => (string) ($data['icon'] ?? $defaults['icon']),
            'ticker_left' => (string) ($data['ticker_left'] ?? $defaults['ticker_left']),
            'ticker_right' => (string) ($data['ticker_right'] ?? $defaults['ticker_right']),
            'updated_at' => $data['updated_at'] ?? null,
        ];
    }

    public function save(?string $greeting, ?string $body): array
    {
        $current = $this->get();
        $greeting = LobbyText::plain($greeting);
        $body = LobbyText::plain($body);

        $payload = [
            'greeting' => $greeting !== '' ? $greeting : $current['greeting'],
            'body' => $body !== '' ? $body : $current['body'],
            'icon' => $current['icon'] ?? '⚡',
            'ticker_left' => $current['ticker_left'],
            'ticker_right' => $current['ticker_right'],
            'updated_at' => now()->toIso8601String(),
        ];

        Storage::disk('local')->put(
            self::STORAGE_PATH,
            json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
        );

        return $payload;
    }

    private function defaults(): array
    {
        $cfg = config('romper_lobby.buzz', []);
        $emailCfg = config('email_romper_room', []);

        return [
            'greeting' => (string) ($cfg['greeting'] ?? $emailCfg['buzz_greeting_default'] ?? '🌅 Good Morning Everyone'),
            'body' => (string) ($cfg['body'] ?? ''),
            'icon' => (string) ($cfg['icon'] ?? '⚡'),
            'ticker_left' => (string) ($cfg['ticker_left'] ?? 'Real-Time Overview'),
            'ticker_right' => (string) ($cfg['ticker_right'] ?? 'Today · Tomorrow'),
            'updated_at' => null,
        ];
    }
}
