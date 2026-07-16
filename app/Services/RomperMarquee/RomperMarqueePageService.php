<?php

namespace App\Services\RomperMarquee;

use App\Services\RomperLobby\RomperBuzzContentService;
use App\Services\RomperLobby\RomperMarqueeContentService;
use App\Services\Weather\WeatherApiService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class RomperMarqueePageService
{
    public function __construct(
        private RomperBuzzContentService $buzzContent,
        private RomperMarqueeContentService $marqueeContent,
        private RomperMarqueeExpertsService $expertsService,
        private WeatherApiService $weatherApi
    ) {}

    public function build(): array
    {
        $cfg = config('romper_marquee', []);
        $buzz = $this->buzzContent->get();
        $marquee = $this->marqueeContent->get();
        $live = $this->expertsService->get();
        $cfgFeatured = $cfg['featured'] ?? [];
        $weatherCfg = $cfg['weather'] ?? [];
        $weather = $this->buildWeather($weatherCfg);
        $mood = $this->resolveMood($cfg, $weather['local_hour'] ?? null);
        $skylines = $cfg['skylines'] ?? [];
        $skyline = (string) ($skylines[$mood] ?? $skylines['morning'] ?? 'img/romper-marquee/skyline-morning.jpg');

        $featured = $live['featured'] ?? null;
        if (! is_array($featured) || $featured === []) {
            $featured = [
                'name' => (string) ($cfgFeatured['name'] ?? 'Matt Fargo'),
                'photo' => (string) ($cfgFeatured['photo'] ?? ''),
                'badge' => (string) ($cfgFeatured['badge'] ?? 'M'),
                'odds' => '',
                'risk' => (string) ($cfgFeatured['risk'] ?? '100'),
                'result_icon' => (string) ($cfgFeatured['result_icon'] ?? ''),
                'period' => (string) ($cfgFeatured['period'] ?? 'yday'),
                'url' => '#',
            ];
        }

        $odds = trim((string) ($featured['odds'] ?? ''));
        if ($odds === '') {
            $odds = (string) ($marquee['odds'] ?? ($cfgFeatured['odds'] ?? '+140'));
        }
        $featured['odds'] = $odds;
        if (empty($featured['risk'])) {
            $featured['risk'] = (string) ($cfgFeatured['risk'] ?? '100');
        }
        if (empty($featured['badge'])) {
            $featured['badge'] = (string) ($cfgFeatured['badge'] ?? 'M');
        }

        $experts = $live['experts'] ?? [];
        if ($experts === []) {
            $experts = array_values($cfg['experts'] ?? []);
        }

        $titleWord = $mood === 'evening' ? 'Evening' : 'Morning';
        $previewWord = $mood === 'evening' ? 'Evening' : 'Morning';
        $nowNy = Carbon::now('America/New_York');

        return [
            'brand' => (string) ($cfg['brand'] ?? 'SportsData Odds'),
            'mood' => $mood,
            'skyline' => $skyline,
            'skyline_morning' => (string) ($skylines['morning'] ?? 'img/romper-marquee/skyline-morning.jpg'),
            'skyline_evening' => (string) ($skylines['evening'] ?? 'img/romper-marquee/skyline-evening.jpg'),
            'title' => 'Marquee · ' . $titleWord,
            'preview_label' => $previewWord . ' Card — Preview Mode',
            'strip_label' => (string) ($cfg['strip_label'] ?? 'SPORTSDATA ODDS · 2 MINS REPORTS'),
            'locked_label' => $nowNy->format('g:i A') . ' — ' . (string) ($cfg['locked_label'] ?? 'Marquee locked'),
            'weather' => $weather,
            'experts' => $experts,
            'buzz' => $buzz,
            'buzz_date' => $nowNy->format('D · M j'),
            'buzz_footer' => $titleWord . ' Text *',
            'featured' => $featured,
            'footer' => $cfg['footer'] ?? [],
            'flex_note' => (string) ($cfg['flex_note'] ?? ''),
            'mix_note' => (string) ($cfg['mix_note'] ?? ''),
            'choices_note' => (string) ($cfg['choices_note'] ?? ''),
            'tagline' => (string) ($cfg['tagline'] ?? 'May the ball bounce our way'),
        ];
    }

    /**
     * Same WeatherAPI + greeting rules as /email-custom (EmailSenderController).
     */
    private function buildWeather(array $weatherCfg): array
    {
        $fallbackGreeting = $this->greetingFromHour((int) Carbon::now('America/New_York')->format('G'));
        $fallback = [
            'greeting' => (string) ($weatherCfg['greeting'] ?? $fallbackGreeting),
            'temp' => (string) ($weatherCfg['temp'] ?? '25'),
            'temp_display' => rtrim((string) ($weatherCfg['temp'] ?? '25'), '°') . '°',
            'condition' => (string) ($weatherCfg['condition'] ?? 'Partly Cloudy'),
            'icon_url' => null,
            'icon_emoji' => '⛅',
            'name' => (string) ($weatherCfg['name'] ?? 'Marc Lawrence'),
            'has_live' => false,
            'local_hour' => (int) Carbon::now('America/New_York')->format('G'),
        ];

        $query = $this->weatherQuery($weatherCfg);
        if ($query === '') {
            return $fallback;
        }

        try {
            $payload = $this->weatherApi->getCurrentWeatherByIp($query);
        } catch (\Throwable $e) {
            return $fallback;
        }

        $tempC = $payload['tempC'] ?? null;
        if ($tempC === null || $tempC === '') {
            return $fallback;
        }

        $desc = is_string($payload['desc'] ?? null) ? trim((string) $payload['desc']) : '';
        if ($desc !== '') {
            $desc = mb_convert_case(mb_strtolower($desc), MB_CASE_TITLE, 'UTF-8');
            $desc = rtrim($desc, '.');
        } else {
            $desc = $fallback['condition'];
        }

        $hour = is_int($payload['localHour'] ?? null)
            ? (int) $payload['localHour']
            : $fallback['local_hour'];

        $name = trim((string) (Auth::user()->name ?? ''));
        if ($name === '') {
            $name = trim((string) ($payload['locationName'] ?? ''));
        }
        if ($name === '') {
            $name = $fallback['name'];
        }

        $iconUrl = is_string($payload['iconUrl'] ?? null) ? trim((string) $payload['iconUrl']) : '';

        return [
            'greeting' => $this->greetingFromHour($hour),
            'temp' => (string) $tempC,
            'temp_display' => ((int) round((float) $tempC)) . '°',
            'condition' => $desc,
            'icon_url' => $iconUrl !== '' ? $iconUrl : null,
            'icon_emoji' => $this->emojiForCondition($desc),
            'name' => $name,
            'has_live' => true,
            'local_hour' => $hour,
        ];
    }

    private function weatherQuery(array $weatherCfg): string
    {
        $forced = trim((string) ($weatherCfg['query'] ?? ''));
        if ($forced !== '') {
            return $forced;
        }

        $ip = (string) (request()->ip() ?? '');
        if ($ip !== '' && ! $this->isPrivateIp($ip)) {
            return $ip;
        }

        return (string) ($weatherCfg['fallback_query'] ?? 'New York');
    }

    private function isPrivateIp(string $ip): bool
    {
        if ($ip === '127.0.0.1' || $ip === '::1') {
            return true;
        }

        if (filter_var($ip, FILTER_VALIDATE_IP) === false) {
            return true;
        }

        // Private / reserved ranges fail when these flags are set.
        return filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false;
    }

    private function greetingFromHour(int $hour): string
    {
        // Same thresholds as EmailSenderController weather personalization.
        if ($hour < 12) {
            return 'Good Morning';
        }
        if ($hour < 18) {
            return 'Good Afternoon';
        }

        return 'Good Evening';
    }

    private function emojiForCondition(string $desc): string
    {
        $d = mb_strtolower($desc);
        if (str_contains($d, 'thunder') || str_contains($d, 'storm')) {
            return '⛈️';
        }
        if (str_contains($d, 'snow') || str_contains($d, 'blizzard')) {
            return '❄️';
        }
        if (str_contains($d, 'rain') || str_contains($d, 'drizzle') || str_contains($d, 'shower')) {
            return '🌧️';
        }
        if (str_contains($d, 'fog') || str_contains($d, 'mist')) {
            return '🌫️';
        }
        if (str_contains($d, 'cloud') || str_contains($d, 'overcast')) {
            return '⛅';
        }
        if (str_contains($d, 'clear') || str_contains($d, 'sunny')) {
            return '☀️';
        }

        return '⛅';
    }

    private function resolveMood(array $cfg, ?int $localHour = null): string
    {
        $forced = strtolower(trim((string) ($cfg['mood'] ?? '')));
        if (in_array($forced, ['morning', 'evening'], true)) {
            return $forced;
        }

        $hour = is_int($localHour) ? $localHour : (int) Carbon::now('America/New_York')->format('G');
        $eveningFrom = (int) ($cfg['mood_evening_from_hour'] ?? 17);

        return $hour >= $eveningFrom ? 'evening' : 'morning';
    }
}
