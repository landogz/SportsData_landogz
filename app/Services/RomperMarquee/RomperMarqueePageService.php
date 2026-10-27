<?php

namespace App\Services\RomperMarquee;

use App\Services\Weather\WeatherApiService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class RomperMarqueePageService
{
    public function __construct(
        private RomperMarqueeBuzzContentService $buzzContent,
        private RomperMarqueeExpertsService $expertsService,
        private RomperMarqueeFeaturedLineService $featuredLine,
        private WeatherApiService $weatherApi
    ) {}

    public function build(?string $forcedDaypart = null): array
    {
        $cfg = config('romper_marquee', []);
        $buzz = $this->buzzContent->get();
        $live = $this->expertsService->get();
        $cfgFeatured = $cfg['featured'] ?? [];
        $weatherCfg = $cfg['weather'] ?? [];
        $weather = $this->buildWeather($weatherCfg);
        $nowNy = Carbon::now('America/New_York');
        $forcedDaypart = strtolower(trim((string) $forcedDaypart));
        if (! in_array($forcedDaypart, ['morning', 'afternoon', 'evening'], true)) {
            $forcedDaypart = null;
        }
        if ($forcedDaypart !== null) {
            $cfg['mood'] = $forcedDaypart;
        }
        $daypart = $this->buildDaypart($cfg, $nowNy, $forcedDaypart);
        $daypartKey = (string) ($daypart['current']['key'] ?? 'morning');
        // Shell theme must follow NY daypart (same as title), not weather-IP local hour.
        $mood = $daypartKey;
        $skylines = $cfg['skylines'] ?? [];
        $skyline = (string) (
            ($daypart['current']['image'] ?? null)
            ?: ($skylines[$mood] ?? $skylines['morning'] ?? 'img/romper-marquee/skyline-morning.jpg')
        );

        // Marquee greeting matches NY daypart, even if weather city is elsewhere.
        $weather['greeting'] = match ($daypartKey) {
            'evening' => 'Good Evening',
            'afternoon' => 'Good Afternoon',
            default => 'Good Morning',
        };

        $featured = $live['featured'] ?? null;
        if (! is_array($featured) || $featured === []) {
            $featured = [
                'name' => (string) ($cfgFeatured['name'] ?? 'Matt Fargo'),
                'photo' => (string) ($cfgFeatured['photo'] ?? ''),
                'badge' => (string) ($cfgFeatured['badge'] ?? 'M'),
                'odds' => '',
                'risk' => '',
                'wager_type' => '',
                'line' => '',
                'result_icon' => (string) ($cfgFeatured['result_icon'] ?? ''),
                'period' => (string) ($cfgFeatured['period'] ?? 'yday'),
                'url' => '#',
                'pick_loaded' => false,
                'away' => ['name' => 'Away', 'logo' => '/img/nbalogo/noimage.png'],
                'home' => ['name' => 'Home', 'logo' => '/img/nbalogo/noimage.png'],
            ];
        }

        $featured = $this->featuredLine->overlay($featured);
        $featured['event_when'] = $this->eventWhen((string) ($featured['event_at'] ?? ''));
        if (empty($featured['badge'])) {
            $featured['badge'] = (string) ($cfgFeatured['badge'] ?? 'M');
        }

        $experts = $live['experts'] ?? [];
        if ($experts === []) {
            $experts = array_values($cfg['experts'] ?? []);
        }

        $titleWord = match ($daypartKey) {
            'evening' => 'Evening',
            'afternoon' => 'Afternoon',
            default => 'Morning',
        };
        $previewWord = $titleWord;

        return [
            'brand' => (string) ($cfg['brand'] ?? 'SportsData Odds'),
            'hero_title' => (string) ($cfg['hero_title'] ?? 'SDXperts Marquee'),
            'schedule_note' => (string) ($cfg['schedule_note'] ?? 'Mon–Sat after 4:20 • Sun after 11am'),
            'mood' => $mood,
            'skyline' => $skyline,
            'skyline_morning' => (string) ($skylines['morning'] ?? 'img/romper-marquee/skyline-morning.jpg'),
            'skyline_evening' => (string) ($skylines['evening'] ?? 'img/romper-marquee/skyline-evening.jpg'),
            'title' => 'Marquee · ' . $titleWord,
            'title_word' => $titleWord,
            'preview_label' => $previewWord . ' Card — Preview Mode',
            'strip_label' => (string) ($cfg['strip_label'] ?? 'SPORTSDATA ODDS · 2 MINS REPORTS'),
            'locked_label' => $nowNy->format('g:i A') . ' — ' . (string) ($cfg['locked_label'] ?? 'Marquee locked'),
            'weather' => $weather,
            'experts' => $experts,
            'experts_today' => array_values($live['experts_today'] ?? []),
            'buzz' => $buzz,
            'buzz_date' => $nowNy->format('D · M j'),
            'buzz_footer' => $titleWord . ' Text *',
            'featured' => $featured,
            'footer' => $cfg['footer'] ?? [],
            'flex_note' => (string) ($cfg['flex_note'] ?? ''),
            'purchase_special' => $cfg['purchase_special'] ?? [],
            'daypart' => $daypart,
            'choices_note' => (string) ($cfg['choices_note'] ?? ''),
            'tagline' => (string) ($cfg['tagline'] ?? 'May the ball bounce our way'),
        ];
    }

    /**
     * Weather + daypart greeting for lobby/marquee UI chips (same source as /romper-marquee).
     *
     * @return array{weather: array<string, mixed>, mood: string}
     */
    public function weatherBanner(?string $forcedDaypart = null): array
    {
        $cfg = config('romper_marquee', []);
        $weather = $this->buildWeather($cfg['weather'] ?? []);
        $nowNy = Carbon::now('America/New_York');
        $forcedDaypart = strtolower(trim((string) $forcedDaypart));
        if (! in_array($forcedDaypart, ['morning', 'afternoon', 'evening'], true)) {
            $forcedDaypart = null;
        }
        $daypart = $this->buildDaypart($cfg, $nowNy, $forcedDaypart);
        $daypartKey = (string) ($daypart['current']['key'] ?? 'morning');
        $weather['greeting'] = match ($daypartKey) {
            'evening' => 'Good Evening',
            'afternoon' => 'Good Afternoon',
            default => 'Good Morning',
        };

        return [
            'weather' => $weather,
            'mood' => $daypartKey,
        ];
    }

    /**
     * Same WeatherAPI + greeting rules as /email-custom (EmailSenderController).
     */
    private function buildWeather(array $weatherCfg): array
    {
        $fallbackGreeting = $this->greetingFromHour((int) Carbon::now('America/New_York')->format('G'));
        $authName = trim((string) (Auth::user()->name ?? ''));
        $fallback = [
            'greeting' => (string) ($weatherCfg['greeting'] ?? $fallbackGreeting),
            'temp' => (string) ($weatherCfg['temp'] ?? '25'),
            'temp_display' => rtrim((string) ($weatherCfg['temp'] ?? '25'), '°') . '°',
            'condition' => (string) ($weatherCfg['condition'] ?? 'Partly Cloudy'),
            'icon_url' => null,
            'icon_emoji' => $this->emojiForCondition((string) ($weatherCfg['condition'] ?? 'Partly Cloudy'), (int) Carbon::now('America/New_York')->format('G')),
            'name' => $authName,
            'location' => '',
            'datetime' => Carbon::now('America/New_York')->format('D, d M, H:i'),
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
        $location = trim((string) ($payload['locationName'] ?? ''));

        $iconUrl = is_string($payload['iconUrl'] ?? null) ? trim((string) $payload['iconUrl']) : '';
        if ($iconUrl !== '') {
            // Prefer larger WeatherAPI art so the overlapping icon stays crisp.
            $iconUrl = str_replace('/64x64/', '/128x128/', $iconUrl);
        }
        $datetime = $fallback['datetime'];
        $localtimeStr = is_string($payload['localtime'] ?? null) ? trim((string) $payload['localtime']) : '';
        if ($localtimeStr !== '') {
            try {
                $datetime = Carbon::parse($localtimeStr)->format('D, d M, H:i');
            } catch (\Throwable $e) {
                // keep fallback datetime
            }
        }

        return [
            'greeting' => $this->greetingFromHour($hour),
            'temp' => (string) $tempC,
            'temp_display' => ((int) round((float) $tempC)) . '°',
            'condition' => $desc,
            'icon_url' => $iconUrl !== '' ? $iconUrl : null,
            'icon_emoji' => $this->emojiForCondition($desc, $hour),
            'name' => $name,
            'location' => $location,
            'datetime' => $datetime,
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

        $ip = $this->visitorPublicIp();
        if ($ip !== '') {
            return $ip;
        }

        // Localhost / private IP: let WeatherAPI resolve the server's public egress IP.
        return 'auto:ip';
    }

    private function visitorPublicIp(): string
    {
        $candidates = [
            (string) request()->header('CF-Connecting-IP', ''),
            (string) request()->header('True-Client-IP', ''),
            (string) request()->header('X-Real-IP', ''),
        ];

        $forwarded = (string) request()->header('X-Forwarded-For', '');
        if ($forwarded !== '') {
            $first = trim(explode(',', $forwarded)[0] ?? '');
            if ($first !== '') {
                array_unshift($candidates, $first);
            }
        }

        $candidates[] = (string) (request()->ip() ?? '');

        foreach ($candidates as $ip) {
            $ip = trim($ip);
            if ($ip !== '' && ! $this->isPrivateIp($ip)) {
                return $ip;
            }
        }

        return '';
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

    private function emojiForCondition(string $desc, ?int $localHour = null): string
    {
        $d = mb_strtolower($desc);
        $hour = is_int($localHour) ? $localHour : (int) Carbon::now('America/New_York')->format('G');
        $isNight = $hour < 6 || $hour >= 19;

        if (str_contains($d, 'thunder') || str_contains($d, 'storm')) {
            return '⛈️';
        }
        if (str_contains($d, 'snow') || str_contains($d, 'blizzard') || str_contains($d, 'sleet') || str_contains($d, 'ice')) {
            return '❄️';
        }
        if (str_contains($d, 'rain') || str_contains($d, 'drizzle') || str_contains($d, 'shower')) {
            return '🌧️';
        }
        if (str_contains($d, 'fog') || str_contains($d, 'mist') || str_contains($d, 'haze')) {
            return '🌫️';
        }
        if (str_contains($d, 'wind')) {
            return '💨';
        }
        if (str_contains($d, 'overcast')) {
            return '☁️';
        }
        if (str_contains($d, 'partly') || str_contains($d, 'cloud')) {
            return $isNight ? '☁️' : '⛅';
        }
        if (str_contains($d, 'clear') || str_contains($d, 'sunny') || str_contains($d, 'fair')) {
            return $isNight ? '🌙' : '☀️';
        }

        return $isNight ? '🌙' : '⛅';
    }

    private function resolveMood(array $cfg, ?int $localHour = null): string
    {
        $forced = strtolower(trim((string) ($cfg['mood'] ?? '')));
        if (in_array($forced, ['morning', 'afternoon', 'evening'], true)) {
            return $forced;
        }

        $hour = is_int($localHour) ? $localHour : (int) Carbon::now('America/New_York')->format('G');

        return $this->resolveDaypartKey($cfg, $hour);
    }

    /**
     * @return array{
     *   current: array{key: string, label: string, image: string},
     *   next: array{key: string, label: string, image: string},
     *   starts_at: string,
     *   starts_at_ms: int,
     *   pieces: list<array{key: string, label: string, range: string, active: bool}>
     * }
     */
    private function buildDaypart(array $cfg, Carbon $nowNy, ?string $forcedKey = null): array
    {
        $parts = $this->daypartConfig($cfg);
        $hour = (int) $nowNy->format('G');
        $currentKey = $forcedKey ?: $this->resolveDaypartKey($cfg, $hour);
        $order = ['morning', 'afternoon', 'evening'];
        $currentIndex = array_search($currentKey, $order, true);
        if ($currentIndex === false) {
            $currentIndex = 0;
            $currentKey = 'morning';
        }
        $nextKey = $order[($currentIndex + 1) % 3];

        $nextStart = $this->nextDaypartStart($nowNy, (int) $parts[$nextKey]['start_hour']);

        $pieces = [];
        foreach ($order as $key) {
            $part = $parts[$key];
            $start = (int) $part['start_hour'];
            $end = (int) $part['end_hour'];
            $pieces[] = [
                'key' => $key,
                'label' => (string) $part['label'],
                'range' => $this->formatHourRange($start, $end),
                'active' => $key === $currentKey,
            ];
        }

        return [
            'current' => [
                'key' => $currentKey,
                'label' => (string) $parts[$currentKey]['label'],
                'image' => (string) $parts[$currentKey]['image'],
            ],
            'next' => [
                'key' => $nextKey,
                'label' => (string) $parts[$nextKey]['label'],
                'image' => (string) $parts[$nextKey]['image'],
            ],
            'starts_at' => $nextStart->toIso8601String(),
            'starts_at_ms' => (int) ($nextStart->getTimestamp() * 1000),
            'pieces' => $pieces,
        ];
    }

    /**
     * @return array<string, array{key: string, label: string, start_hour: int, end_hour: int, image: string}>
     */
    private function daypartConfig(array $cfg): array
    {
        $defaults = [
            'morning' => [
                'key' => 'morning',
                'label' => 'Morning Review',
                'start_hour' => 4,
                'end_hour' => 12,
                'image' => 'img/romper-marquee/skyline-morning.jpg',
            ],
            'afternoon' => [
                'key' => 'afternoon',
                'label' => 'Afternoon',
                'start_hour' => 12,
                'end_hour' => 16,
                'image' => 'img/romper-marquee/afternoon.jpeg',
            ],
            'evening' => [
                'key' => 'evening',
                'label' => 'Evening Marquee',
                'start_hour' => 16,
                'end_hour' => 4,
                'image' => 'img/romper-marquee/skyline-evening.jpg',
            ],
        ];

        $configured = is_array($cfg['dayparts'] ?? null) ? $cfg['dayparts'] : [];

        foreach ($defaults as $key => $part) {
            if (isset($configured[$key]) && is_array($configured[$key])) {
                $defaults[$key] = array_merge($part, $configured[$key], ['key' => $key]);
            }
        }

        return $defaults;
    }

    private function resolveDaypartKey(array $cfg, int $hour): string
    {
        $parts = $this->daypartConfig($cfg);
        $morningStart = (int) $parts['morning']['start_hour'];
        $afternoonStart = (int) $parts['afternoon']['start_hour'];
        $eveningStart = (int) $parts['evening']['start_hour'];

        if ($hour >= $morningStart && $hour < $afternoonStart) {
            return 'morning';
        }
        if ($hour >= $afternoonStart && $hour < $eveningStart) {
            return 'afternoon';
        }

        return 'evening';
    }

    private function nextDaypartStart(Carbon $nowNy, int $startHour): Carbon
    {
        $candidate = $nowNy->copy()->setTime($startHour, 0, 0);
        if ($candidate->lessThanOrEqualTo($nowNy)) {
            $candidate->addDay();
        }

        return $candidate;
    }

    private function eventWhen(string $eventAt): string
    {
        $eventAt = trim($eventAt);
        if ($eventAt === '') {
            return '';
        }

        try {
            $dt = Carbon::parse($eventAt)->setTimezone('America/New_York');

            return strtolower($dt->format('g:ia')).' • '.$dt->format('n/j');
        } catch (\Throwable $e) {
            return '';
        }
    }

    private function formatHourRange(int $startHour, int $endHour): string
    {
        $fmt = static function (int $hour): string {
            $h = $hour % 12;
            if ($h === 0) {
                $h = 12;
            }

            return $h.($hour < 12 ? 'am' : 'pm');
        };

        return $fmt($startHour).' – '.$fmt($endHour);
    }
}
