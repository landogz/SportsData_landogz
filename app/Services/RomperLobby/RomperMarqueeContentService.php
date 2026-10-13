<?php

namespace App\Services\RomperLobby;

use App\Support\RomperLobby\LobbyText;
use Illuminate\Support\Facades\Storage;

class RomperMarqueeContentService
{
    private const STORAGE_PATH = 'romper_marquee.json';

    /**
     * Which part of a photo survives the marquee's object-fit crop/letterbox.
     *
     * Default is contain so the full subject stays visible (isolated on navy).
     * Cover remains available when an editor wants a hard fill crop. Values
     * reach the page as inline object-fit / object-position.
     */
    public const FOCAL_POINTS = [
        'center' => 'Center',
        'top' => 'Top',
        'bottom' => 'Bottom',
        'left' => 'Left',
        'right' => 'Right',
        'top left' => 'Top left',
        'top right' => 'Top right',
        'bottom left' => 'Bottom left',
        'bottom right' => 'Bottom right',
    ];

    public const FOCAL_DEFAULT = 'center';

    /**
     * How a photo fills the marquee box, as an inline object-fit.
     *
     * Cover crops to fill and is the house look. Contain shows the whole frame
     * and lets the card's navy show around it. Stretch distorts to fill, so it
     * is offered but not recommended.
     */
    public const FIT_MODES = [
        'cover' => 'Cover — fill the box, crop the rest',
        'contain' => 'Contain — show the whole photo',
        'fill' => 'Stretch — fill the box, may distort',
        'scale-down' => 'Scale down — never enlarge',
    ];

    public const FIT_DEFAULT = 'contain';

    public const TEASE_MAX_WORDS = 28;

    public function __construct(
        private RomperMarqueeAutoCopyService $autoCopy
    ) {}

    /**
     * Coerce anything to a supported focal point.
     */
    public function sanitizeFocal($value): string
    {
        $focal = strtolower(trim((string) $value));
        // Collapse repeated whitespace so "top   left" still matches.
        $focal = (string) preg_replace('/\s+/', ' ', $focal);

        return isset(self::FOCAL_POINTS[$focal]) ? $focal : self::FOCAL_DEFAULT;
    }

    /**
     * Coerce anything to a supported fit mode.
     */
    public function sanitizeFit($value): string
    {
        $fit = strtolower(trim((string) $value));

        return isset(self::FIT_MODES[$fit]) ? $fit : self::FIT_DEFAULT;
    }

    /**
     * Short preview for carousel tease (~25–30 words).
     */
    public function teaseFromCaption(string $caption, int $maxWords = self::TEASE_MAX_WORDS): string
    {
        $caption = trim($caption);
        if ($caption === '') {
            return '';
        }
        $words = preg_split('/\s+/u', $caption, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        if (count($words) <= $maxWords) {
            return $caption;
        }

        return implode(' ', array_slice($words, 0, $maxWords)).'…';
    }

    /**
     * Lobby / homepage mirror: normalized slides with public URLs and copy fields.
     *
     * @param  array<string, mixed>  $marquee
     * @return array{slides: list<array{url:string,headline:string,tease:string,caption:string,focal:string,fit:string}>, shuffle: bool, global_headline: string}
     */
    public function resolveLobbyHeroSlides(array $marquee): array
    {
        $fallbackBody = $this->plainText($marquee['body'] ?? '');
        $globalHeadline = $this->plainText($marquee['score'] ?? $marquee['headline'] ?? '') ?: 'LIVE MARQUEE';
        $shuffle = (bool) ($marquee['shuffle_slides'] ?? false);

        $heroSlidesRaw = $marquee['hero_slides'] ?? [];
        if (! is_array($heroSlidesRaw) || $heroSlidesRaw === []) {
            $heroImagesRaw = $marquee['hero_images'] ?? [];
            if (! is_array($heroImagesRaw) || $heroImagesRaw === []) {
                $heroImagesRaw = [($marquee['hero_image'] ?? 'img/romper-lobby/marquee-hero.jpg')];
            }
            $heroSlidesRaw = collect($heroImagesRaw)->map(function ($src) {
                return ['url' => $src, 'caption' => ''];
            })->all();
        }

        $slides = collect($heroSlidesRaw)->map(function ($slide) use ($fallbackBody, $globalHeadline) {
            $src = is_array($slide) ? trim((string) ($slide['url'] ?? '')) : trim((string) $slide);
            if ($src === '') {
                return null;
            }
            $url = preg_match('#^https?://#i', $src) ? $src : asset(ltrim($src, '/'));
            $caption = is_array($slide) ? $this->plainText($slide['caption'] ?? '') : '';
            if ($caption === '') {
                $caption = $fallbackBody;
            }
            $headline = is_array($slide) ? $this->plainText($slide['headline'] ?? '') : '';
            if ($headline === '') {
                $headline = $globalHeadline;
            }
            $tease = is_array($slide) ? $this->plainText($slide['tease'] ?? '') : '';
            if ($tease === '') {
                $tease = $this->teaseFromCaption($caption);
            }

            return [
                'url' => $url,
                'headline' => $headline,
                'tease' => $tease,
                'caption' => $caption,
                'focal' => $this->sanitizeFocal(is_array($slide) ? ($slide['focal'] ?? null) : null),
                'fit' => $this->sanitizeFit(is_array($slide) ? ($slide['fit'] ?? null) : null),
            ];
        })->filter()->values()->all();

        if ($slides === []) {
            $slides = [[
                'url' => asset('img/romper-lobby/marquee-hero.jpg'),
                'headline' => $globalHeadline,
                'tease' => $this->teaseFromCaption($fallbackBody),
                'caption' => $fallbackBody,
                'focal' => self::FOCAL_DEFAULT,
                'fit' => self::FIT_DEFAULT,
            ]];
        }

        return [
            'slides' => $slides,
            'shuffle' => $shuffle,
            'global_headline' => $globalHeadline,
        ];
    }

    public function get(): array
    {
        $stored = $this->getStored();
        $autoEnabled = $this->autoCopyEnabled($stored);

        if (! $autoEnabled) {
            return $stored;
        }

        $auto = $this->autoCopy->resolve();
        if (! empty($auto['badge'])) {
            $stored['badge'] = $this->plainText($auto['badge']);
        }
        if (! empty($auto['body'])) {
            $stored['body'] = $this->plainText($auto['body']);
        }
        if (! empty($auto['score'])) {
            $stored['score'] = $this->plainText($auto['score']);
            $stored['headline'] = $stored['score'];
        }
        $stored['auto_copy'] = true;
        $stored['auto_night_date'] = $auto['night_date'] ?? null;

        return $stored;
    }

    /**
     * Raw stored/default payload without ESPN auto overlay.
     */
    public function getStored(): array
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

        $score = $this->plainText($data['score'] ?? $data['headline'] ?? '');
        $odds = $this->plainText($data['odds'] ?? '');
        $streak = $this->plainText($data['streak'] ?? '');
        $trend = $this->plainText($data['trend'] ?? '');
        $badge = $this->plainText($data['badge'] ?? '');
        $body = $this->plainText($data['body'] ?? '');
        $heroSlides = $this->normalizeHeroSlides($data, $defaults);
        $heroImages = array_values(array_map(static fn (array $s) => $s['url'], $heroSlides));
        $autoCopy = array_key_exists('auto_copy', $data)
            ? (bool) $data['auto_copy']
            : (bool) config('romper_lobby.marquee.auto_copy', true);
        $shuffleSlides = array_key_exists('shuffle_slides', $data)
            ? (bool) $data['shuffle_slides']
            : (bool) ($defaults['shuffle_slides'] ?? false);

        return [
            'score' => $score !== '' ? $score : $defaults['score'],
            'headline' => $score !== '' ? $score : $defaults['score'],
            'odds' => $odds !== '' ? $odds : $defaults['odds'],
            'streak' => $streak !== '' ? $streak : $defaults['streak'],
            'trend' => $trend !== '' ? $trend : $defaults['trend'],
            'badge' => $badge !== '' ? $badge : $defaults['badge'],
            'body' => $body !== '' ? $body : $defaults['body'],
            'hero_image' => $heroImages[0] ?? $defaults['hero_image'],
            'hero_images' => $heroImages,
            'hero_slides' => $heroSlides,
            'auto_copy' => $autoCopy,
            'shuffle_slides' => $shuffleSlides,
            'updated_at' => $data['updated_at'] ?? null,
        ];
    }

    public function save(array $fields): array
    {
        $current = $this->getStored();

        $score = $this->plainText($fields['score'] ?? $fields['headline'] ?? '');
        $odds = $this->plainText($fields['odds'] ?? '');
        $streak = $this->plainText($fields['streak'] ?? '');
        $trend = $this->plainText($fields['trend'] ?? '');
        $badge = $this->plainText($fields['badge'] ?? '');
        $body = array_key_exists('body', $fields)
            ? $this->plainText($fields['body'])
            : null;

        $heroSlides = $current['hero_slides'] ?? [];
        if (array_key_exists('hero_slides', $fields)) {
            $heroSlides = $this->sanitizeHeroSlides($fields['hero_slides']);
        } elseif (array_key_exists('hero_images', $fields)) {
            $urls = $this->sanitizeHeroImageList($fields['hero_images']);
            $captionMap = [];
            $headlineMap = [];
            $teaseMap = [];
            $focalMap = [];
            $fitMap = [];
            foreach ($current['hero_slides'] ?? [] as $slide) {
                if (! empty($slide['url'])) {
                    $captionMap[$slide['url']] = (string) ($slide['caption'] ?? '');
                    $headlineMap[$slide['url']] = (string) ($slide['headline'] ?? '');
                    $teaseMap[$slide['url']] = (string) ($slide['tease'] ?? '');
                    $focalMap[$slide['url']] = $this->sanitizeFocal($slide['focal'] ?? null);
                    $fitMap[$slide['url']] = $this->sanitizeFit($slide['fit'] ?? null);
                }
            }
            $heroSlides = [];
            foreach ($urls as $url) {
                $heroSlides[] = [
                    'url' => $url,
                    'headline' => $headlineMap[$url] ?? '',
                    'tease' => $teaseMap[$url] ?? '',
                    'caption' => $captionMap[$url] ?? '',
                    'focal' => $focalMap[$url] ?? self::FOCAL_DEFAULT,
                    'fit' => $fitMap[$url] ?? self::FIT_DEFAULT,
                ];
            }
        } elseif (array_key_exists('hero_image', $fields) && trim((string) $fields['hero_image']) !== '') {
            $url = trim((string) $fields['hero_image']);
            $cap = '';
            $focal = self::FOCAL_DEFAULT;
            $fit = self::FIT_DEFAULT;
            foreach ($current['hero_slides'] ?? [] as $slide) {
                if (($slide['url'] ?? '') === $url) {
                    $cap = (string) ($slide['caption'] ?? '');
                    $focal = $this->sanitizeFocal($slide['focal'] ?? null);
                    $fit = $this->sanitizeFit($slide['fit'] ?? null);
                    break;
                }
            }
            $heroSlides = [[
                'url' => $url,
                'headline' => '',
                'tease' => '',
                'caption' => $cap,
                'focal' => $focal,
                'fit' => $fit,
            ]];
        }

        if ($heroSlides === []) {
            $fallback = $this->defaults()['hero_slides'];
            $heroSlides = $fallback;
        }

        $heroImages = array_values(array_map(static fn (array $s) => $s['url'], $heroSlides));

        // Saving explicit badge/score/body from admin turns off auto unless they pass auto_copy=true.
        $autoCopy = array_key_exists('auto_copy', $fields)
            ? (bool) $fields['auto_copy']
            : ((array_key_exists('score', $fields) || array_key_exists('headline', $fields) || array_key_exists('badge', $fields) || array_key_exists('body', $fields) || array_key_exists('hero_slides', $fields))
                ? false
                : (bool) ($current['auto_copy'] ?? true));
        $shuffleSlides = array_key_exists('shuffle_slides', $fields)
            ? (bool) $fields['shuffle_slides']
            : (bool) ($current['shuffle_slides'] ?? false);

        $payload = [
            'score' => $score !== '' ? $score : $current['score'],
            'odds' => $odds !== '' ? $odds : $current['odds'],
            'streak' => $streak !== '' ? $streak : $current['streak'],
            'trend' => $trend !== '' ? $trend : $current['trend'],
            'badge' => $badge !== '' ? $badge : $current['badge'],
            'body' => $body !== null ? $body : ($current['body'] ?? ''),
            'hero_image' => $heroImages[0],
            'hero_images' => $heroImages,
            'hero_slides' => $heroSlides,
            'auto_copy' => $autoCopy,
            'shuffle_slides' => $shuffleSlides,
            'updated_at' => now()->toIso8601String(),
        ];
        $payload['headline'] = $payload['score'];

        Storage::disk('local')->put(
            self::STORAGE_PATH,
            json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
        );

        // Return stored payload for admin editors (avoid live ESPN overlay swapping fields after save).
        return $this->getStored();
    }

    /**
     * Save only hero images (admin Settings) — keeps auto_copy as-is.
     *
     * @param  array<int, string>  $images
     */
    public function saveHeroImages(array $images): array
    {
        return $this->save([
            'hero_images' => $images,
            'auto_copy' => (bool) ($this->getStored()['auto_copy'] ?? true),
        ]);
    }

    /**
     * @param  mixed  $value
     */
    private function plainText($value): string
    {
        return LobbyText::plain($value);
    }

    private function autoCopyEnabled(array $stored): bool
    {
        if (array_key_exists('auto_copy', $stored)) {
            return (bool) $stored['auto_copy'];
        }

        return (bool) config('romper_lobby.marquee.auto_copy', true);
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $defaults
     * @return list<array{url:string,caption:string,focal:string,fit:string}>
     */
    private function normalizeHeroSlides(array $data, array $defaults): array
    {
        if (array_key_exists('hero_slides', $data)) {
            $slides = $this->sanitizeHeroSlides($data['hero_slides']);
            if ($slides !== []) {
                return $slides;
            }
        }

        $images = $this->normalizeHeroImages($data, $defaults);
        $slides = [];
        foreach ($images as $url) {
            $slides[] = [
                'url' => $url,
                'caption' => '',
                'focal' => self::FOCAL_DEFAULT,
                'fit' => self::FIT_DEFAULT,
            ];
        }

        return $slides !== [] ? $slides : ($defaults['hero_slides'] ?? []);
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
     * @return list<array{url:string,headline:string,tease:string,caption:string,focal:string,fit:string}>
     */
    private function sanitizeHeroSlides($raw): array
    {
        if (! is_array($raw)) {
            return [];
        }

        $out = [];
        $seen = [];
        foreach ($raw as $item) {
            $url = '';
            $headline = '';
            $tease = '';
            $caption = '';
            $focal = self::FOCAL_DEFAULT;
            $fit = self::FIT_DEFAULT;
            if (is_array($item)) {
                $url = trim((string) ($item['url'] ?? $item['hero_image'] ?? ''));
                $headline = $this->plainText($item['headline'] ?? '');
                $tease = $this->plainText($item['tease'] ?? '');
                $caption = $this->plainText($item['caption'] ?? '');
                $focal = $this->sanitizeFocal($item['focal'] ?? null);
                $fit = $this->sanitizeFit($item['fit'] ?? null);
            } else {
                $url = trim((string) $item);
            }
            if ($url === '' || isset($seen[$url])) {
                continue;
            }
            if (strlen($url) > 800) {
                continue;
            }
            if (! preg_match('#^(https?://|/?(img|storage)/)#i', $url)) {
                continue;
            }
            if (mb_strlen($caption) > 2000) {
                $caption = mb_substr($caption, 0, 2000);
            }
            if (mb_strlen($headline) > 160) {
                $headline = mb_substr($headline, 0, 160);
            }
            if (mb_strlen($tease) > 500) {
                $tease = mb_substr($tease, 0, 500);
            }
            if ($tease === '' && $caption !== '') {
                $tease = $this->teaseFromCaption($caption);
            }
            $seen[$url] = true;
            $out[] = [
                'url' => $url,
                'headline' => $headline,
                'tease' => $tease,
                'caption' => $caption,
                'focal' => $focal,
                'fit' => $fit,
            ];
            if (count($out) >= 12) {
                break;
            }
        }

        return $out;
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
            $url = is_array($item)
                ? trim((string) ($item['url'] ?? ''))
                : trim((string) $item);
            if ($url === '' || isset($seen[$url])) {
                continue;
            }
            if (strlen($url) > 800) {
                continue;
            }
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
        $slides = [];
        foreach ($heroes as $url) {
            $slides[] = [
                'url' => $url,
                'headline' => '',
                'tease' => '',
                'caption' => '',
                'focal' => self::FOCAL_DEFAULT,
                'fit' => self::FIT_DEFAULT,
            ];
        }

        return [
            'score' => $score,
            'headline' => $score,
            'odds' => (string) ($cfg['odds'] ?? $email['odds'] ?? '+450'),
            'streak' => (string) ($cfg['streak'] ?? $email['streak'] ?? '12-1'),
            'trend' => (string) ($cfg['trend'] ?? $email['trend'] ?? '98% UP'),
            'badge' => (string) ($cfg['badge'] ?? $email['badge'] ?? 'LIVE MARQUEE'),
            'body' => (string) ($cfg['body'] ?? ''),
            'hero_image' => $heroes[0],
            'hero_images' => $heroes,
            'hero_slides' => $slides,
            'auto_copy' => (bool) ($cfg['auto_copy'] ?? true),
            'shuffle_slides' => (bool) ($cfg['shuffle_slides'] ?? false),
            'updated_at' => null,
        ];
    }
}
