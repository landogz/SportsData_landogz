<?php

namespace App\Services\HomeSettings;

/**
 * Curated photo library for Homepage V2 hero images on /home-settings.
 * Paths are relative to public/ (e.g. img/MLBGroupOrange.png) or storage
 * uploads (home_settings/… under storage/app/public).
 */
class HomeSettingsHeroPhotoLibrary
{
    /** Brand / group crests for the scoreboard logo hang. */
    private const LOGO_FILES = [
        'img/MLBGroupOrange.png',
        'img/MLBorange.png',
        'img/SportsData_NFL.png',
        'img/SportsData-logo.png',
        'img/SportsData-logo-1.jpg',
        'img/SportsData.png',
        'img/NBA.png',
        'img/HockeyGroupNHL.png',
        'img/balllogo.png',
        'img/logo.png',
        'img/small-logo.png',
        'img/edgeedge-logo.png',
        'img/eastern_logo.png',
        'img/western_logo.png',
        'img/nflleft.png',
        'img/nflleft1.png',
    ];

    /** Arena / underside backgrounds for the jumbotron. */
    private const JUMBOTRON_FILES = [
        'img/homepage-v2/jumbotron-underside.jpg',
        'img/homepage-v2/2-mins-wheel.jpg',
        'img/homepage-v2/4-core-wheel.png',
        'img/homepage-v2/sportsdata-odds-video-thumb.jpg',
        'img/nbaback.jpg',
    ];

    /**
     * @return list<array{path:string,url:string,label:string,source:string}>
     */
    public function logos(): array
    {
        return $this->existing(self::LOGO_FILES, 'library');
    }

    /**
     * @return list<array{path:string,url:string,label:string,source:string}>
     */
    public function jumbotrons(): array
    {
        return $this->existing(self::JUMBOTRON_FILES, 'library');
    }

    /**
     * Prior uploads under storage/app/public/home_settings.
     *
     * @return list<array{path:string,url:string,label:string,source:string}>
     */
    public function uploads(): array
    {
        $dir = storage_path('app/public/home_settings');
        if (! is_dir($dir)) {
            return [];
        }

        $out = [];
        foreach (scandir($dir) ?: [] as $file) {
            if ($file === '.' || $file === '..') {
                continue;
            }
            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            if (! in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
                continue;
            }
            $path = 'home_settings/' . $file;
            if (! is_file(storage_path('app/public/' . $path))) {
                continue;
            }
            $out[] = [
                'path' => $path,
                'url' => asset('storage/' . $path),
                'label' => $file,
                'source' => 'upload',
            ];
        }

        usort($out, static fn (array $a, array $b): int => strcasecmp($b['label'], $a['label']));

        return $out;
    }

    /**
     * Public URL for a saved home_settings hero path (img/… or home_settings/…).
     */
    public static function url(?string $setting, string $defaultRelative): string
    {
        $setting = ltrim(str_replace('\\', '/', (string) $setting), '/');
        $defaultRelative = ltrim(str_replace('\\', '/', $defaultRelative), '/');

        if ($setting !== '') {
            if (str_starts_with($setting, 'img/') && is_file(public_path($setting))) {
                return asset($setting);
            }

            if (is_file(storage_path('app/public/' . $setting))) {
                return asset('storage/' . $setting);
            }

            // Legacy / bare filename under public/img
            if (! str_contains($setting, '/') && is_file(public_path('img/' . $setting))) {
                return asset('img/' . $setting);
            }
        }

        return asset($defaultRelative);
    }

    /**
     * Accept only library paths that exist on disk (no traversal).
     */
    public static function sanitizeSelection(?string $path): ?string
    {
        $path = ltrim(str_replace('\\', '/', trim((string) $path)), '/');
        if ($path === '' || str_contains($path, '..')) {
            return null;
        }

        if (str_starts_with($path, 'img/') && is_file(public_path($path))) {
            return $path;
        }

        if (str_starts_with($path, 'home_settings/') && is_file(storage_path('app/public/' . $path))) {
            return $path;
        }

        return null;
    }

    /**
     * @param  list<string>  $paths
     * @return list<array{path:string,url:string,label:string,source:string}>
     */
    private function existing(array $paths, string $source): array
    {
        $out = [];
        foreach ($paths as $path) {
            $path = ltrim(str_replace('\\', '/', $path), '/');
            if (! is_file(public_path($path))) {
                continue;
            }
            $out[] = [
                'path' => $path,
                'url' => asset($path),
                'label' => basename($path),
                'source' => $source,
            ];
        }

        return $out;
    }
}
