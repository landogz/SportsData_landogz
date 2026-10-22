<?php

namespace App\Services\RomperMarquee;

use App\Services\RomperLobby\RomperBuzzContentService;
use App\Support\RomperLobby\LobbyText;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class RomperMarqueeBuzzContentService
{
    private const STORAGE_PATH = 'romper_marquee_buzz.json';

    public function __construct(
        private RomperBuzzContentService $lobbyBuzz
    ) {}

    public function get(): array
    {
        if (! Storage::disk('local')->exists(self::STORAGE_PATH)) {
            return $this->seedFromLobby();
        }

        try {
            $raw = Storage::disk('local')->get(self::STORAGE_PATH);
            $data = json_decode($raw, true);
            if (! is_array($data)) {
                return $this->seedFromLobby();
            }
        } catch (\Throwable $e) {
            return $this->seedFromLobby();
        }

        return $this->normalize($data);
    }

    public function save(
        ?string $greeting,
        ?string $body,
        ?UploadedFile $image = null,
        bool $removeImage = false,
        ?string $imageHref = null,
        ?string $linkUrl = null,
        ?string $linkLabel = null
    ): array {
        $current = $this->get();
        $greeting = LobbyText::plain($greeting);
        $body = LobbyText::plain($body);
        $imagePath = (string) ($current['image'] ?? '');
        $imageHref = $this->normalizeHref($imageHref);
        $linkUrl = $this->normalizeHref($linkUrl);
        $linkLabel = LobbyText::plain($linkLabel);

        if ($image instanceof UploadedFile) {
            $this->deleteStoredImage($imagePath);
            $imagePath = $image->store('romper-marquee-buzz', 'public') ?: '';
            $imageHref = '';
        } elseif ($removeImage) {
            $this->deleteStoredImage($imagePath);
            $imagePath = '';
            $imageHref = '';
        } elseif ($imageHref !== '') {
            $this->deleteStoredImage($imagePath);
            $imagePath = '';
        } elseif ((string) ($current['image_href'] ?? '') !== '') {
            $imageHref = '';
        } else {
            $imageHref = '';
        }

        $payload = [
            'greeting' => $greeting !== '' ? $greeting : $current['greeting'],
            'body' => $body !== '' ? $body : $current['body'],
            'image' => $imagePath,
            'image_href' => $imageHref,
            'image_url' => $this->imageUrl($imagePath, $imageHref),
            'link_url' => $linkUrl,
            'link_label' => $linkLabel,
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

    private function seedFromLobby(): array
    {
        $lobby = $this->lobbyBuzz->get();
        $payload = $this->normalize($lobby);
        if ($payload['updated_at'] === null) {
            $payload['updated_at'] = now()->toIso8601String();
        }

        Storage::disk('local')->put(
            self::STORAGE_PATH,
            json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
        );

        return $payload;
    }

    private function normalize(array $data): array
    {
        $greeting = LobbyText::plain($data['greeting'] ?? '');
        $body = LobbyText::plain($data['body'] ?? '');

        $image = $this->storedImagePath($data['image'] ?? '');
        $imageHref = $image !== '' ? '' : $this->normalizeHref($data['image_href'] ?? '');

        return [
            'greeting' => $greeting,
            'body' => $body,
            'image' => $image,
            'image_href' => $imageHref,
            'image_url' => $this->imageUrl($image, $imageHref),
            'link_url' => $this->normalizeHref($data['link_url'] ?? ''),
            'link_label' => LobbyText::plain($data['link_label'] ?? ''),
            'icon' => (string) ($data['icon'] ?? '⚡'),
            'ticker_left' => (string) ($data['ticker_left'] ?? 'Real-Time Overview'),
            'ticker_right' => (string) ($data['ticker_right'] ?? 'Today · Tomorrow'),
            'updated_at' => $data['updated_at'] ?? null,
        ];
    }

    private function storedImagePath(mixed $path): string
    {
        $path = trim((string) $path);
        if ($path === '' || str_contains($path, '..')) {
            return '';
        }
        if (! str_starts_with($path, 'romper-marquee-buzz/')) {
            return '';
        }

        return $path;
    }

    public function normalizeHref(mixed $value): string
    {
        $value = trim((string) $value);
        if ($value === '' || str_contains($value, '..') || preg_match('/[\s<>"\'\\\\]/', $value)) {
            return '';
        }
        if (preg_match('#^https?://#i', $value)) {
            return $value;
        }
        if (str_starts_with($value, '/') && ! str_starts_with($value, '//')) {
            return $value;
        }

        return '';
    }

    private function imageUrl(string $path, string $href = ''): string
    {
        if ($path !== '') {
            return '/storage/'.ltrim($path, '/');
        }

        return $href;
    }

    private function deleteStoredImage(string $path): void
    {
        $path = $this->storedImagePath($path);
        if ($path !== '' && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
