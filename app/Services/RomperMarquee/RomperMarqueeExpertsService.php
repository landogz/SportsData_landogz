<?php

namespace App\Services\RomperMarquee;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

/**
 * SDXperts for Marquee Morning — same get_featured payload as /home spotlight.
 */
class RomperMarqueeExpertsService
{
    private const FEATURED_URL = 'http://18.235.249.51/sportsdata-experts/api/get_featured';
    private const YESTERDAY_URL = 'https://www.playbooksports.com/sdexperts/api.php';

    public function get(): array
    {
        $featured = $this->fetchFeatured();
        $yesterdayById = $this->fetchYesterdayById();

        if ($featured === null) {
            return [
                'experts' => config('romper_marquee.experts', []),
                'featured' => null,
            ];
        }

        $slots = [
            [
                'first' => (string) ($featured['EcapersName'] ?? ''),
                'last' => '',
                'full' => (string) ($featured['EcapersName'] ?? ''),
                'avatar' => (string) ($featured['mainecapperAvatar'] ?? ''),
                'yday' => (string) ($featured['yday'] ?? ''),
                'streak' => (string) ($featured['streak'] ?? ''),
                'url' => (string) ($featured['mainCapperUrl'] ?? ''),
                'ecapper_id' => $this->ecapperIdFromUrl((string) ($featured['mainCapperUrl'] ?? '')),
                'result' => (string) ($featured['result'] ?? ''),
                'is_main' => true,
            ],
            $this->slotFromFeatured($featured, 1),
            $this->slotFromFeatured($featured, 2),
            $this->slotFromFeatured($featured, 3),
            $this->slotFromFeatured($featured, 4),
        ];

        $experts = [];
        foreach ($slots as $slot) {
            if ($this->isAdsOrEmpty($slot)) {
                continue;
            }

            $id = strtolower(trim((string) ($slot['ecapper_id'] ?? '')));
            $ydayApi = $id !== '' ? ($yesterdayById[$id] ?? null) : null;

            $yday = $this->cleanRecord($ydayApi['yday'] ?? ($slot['yday'] ?? ''));
            if ($yday === '') {
                $yday = $this->cleanRecord((string) ($slot['streak'] ?? ''));
            }

            $l10 = $this->cleanRecord($ydayApi['l10'] ?? ($slot['streak'] ?? ''));

            $experts[] = [
                'name' => $this->displayName($slot),
                'initials' => $this->initials($slot),
                'photo' => $this->headshotPath((string) ($slot['avatar'] ?? '')),
                'yday' => $yday !== '' ? $yday : '0-0',
                'l10' => $l10 !== '' ? $l10 : '0-0',
                'url' => (string) ($slot['url'] ?? '#'),
            ];
        }

        $main = $slots[0];
        $featuredPanel = [
            'name' => (string) ($main['full'] ?? 'Featured'),
            'photo' => $this->headshotPath((string) ($main['avatar'] ?? '')),
            'badge' => 'M',
            'odds' => '',
            'risk' => (string) config('romper_marquee.featured.risk', '100'),
            'result' => (string) ($main['result'] ?? ''),
            'result_icon' => $this->resultIcon((string) ($main['result'] ?? '')),
            'period' => 'yday',
            'url' => (string) ($main['url'] ?? '#'),
            'yday' => $this->cleanRecord((string) ($main['yday'] ?? '')),
            'streak' => $this->cleanRecord((string) ($main['streak'] ?? '')),
            'away' => $this->teamSide($featured, 'away'),
            'home' => $this->teamSide($featured, 'home'),
        ];

        return [
            'experts' => $experts,
            'featured' => $featuredPanel,
        ];
    }

    private function fetchFeatured(): ?array
    {
        try {
            $response = Http::timeout(12)->get(self::FEATURED_URL, ['req_from' => 'odds']);
            if (! $response->successful()) {
                return null;
            }
            $json = $response->json();
            if (! is_array($json) || $json === []) {
                return null;
            }
            $row = $json[0] ?? null;

            return is_array($row) ? $row : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * @return array<string, array{yday:string,l10:string}>
     */
    private function fetchYesterdayById(): array
    {
        try {
            $response = Http::timeout(12)->get(self::YESTERDAY_URL, ['timeframe' => 'yesterday']);
            if (! $response->successful()) {
                return [];
            }
            $rows = $response->json();
            if (! is_array($rows)) {
                return [];
            }

            $map = [];
            foreach ($rows as $row) {
                if (! is_array($row)) {
                    continue;
                }
                $id = strtolower(trim((string) ($row['ecapper_id'] ?? '')));
                if ($id === '') {
                    continue;
                }
                $map[$id] = [
                    'yday' => $this->cleanRecord((string) ($row['total_record'] ?? '')),
                    'l10' => $this->cleanRecord((string) ($row['total_record_10'] ?? '')),
                ];
            }

            return $map;
        } catch (\Throwable $e) {
            return [];
        }
    }

    private function slotFromFeatured(array $data, int $n): array
    {
        $first = (string) ($data['sdx' . $n . 'FirstName'] ?? '');
        $last = (string) ($data['sdx' . $n . 'LastName'] ?? '');
        $url = (string) ($data['CapperUrl' . $n] ?? '');

        return [
            'first' => $first,
            'last' => $last,
            'full' => trim($first . ' ' . $last),
            'avatar' => (string) ($data['EcapersName' . $n . 'Avatar'] ?? ''),
            'yday' => '',
            'streak' => (string) ($data['sdx' . $n . 'streak'] ?? ''),
            'url' => $url,
            'ecapper_id' => $this->ecapperIdFromUrl($url) ?: strtolower($first . $last),
            'result' => (string) ($data['result' . $n] ?? ''),
            'is_main' => false,
        ];
    }

    private function isAdsOrEmpty(array $slot): bool
    {
        $first = strtoupper(trim((string) ($slot['first'] ?? '')));
        $full = trim((string) ($slot['full'] ?? ''));
        if ($full === '' && $first === '') {
            return true;
        }
        if (preg_match('/^ADS\d*$/', $first) === 1) {
            return true;
        }

        return false;
    }

    private function displayName(array $slot): string
    {
        $first = trim((string) ($slot['first'] ?? ''));
        $last = trim((string) ($slot['last'] ?? ''));
        $full = trim((string) ($slot['full'] ?? ''));

        if ($last === '' && $full !== '') {
            $parts = preg_split('/\s+/', $full) ?: [];
            if (count($parts) >= 2) {
                $first = $parts[0];
                $last = implode(' ', array_slice($parts, 1));
            } else {
                return $full;
            }
        }

        if ($last === '') {
            return $first;
        }

        // Keep short brand-style first names (CD, MF) intact.
        if (strlen($first) <= 3 && strtoupper($first) === $first) {
            return $first . ' ' . $last;
        }

        return mb_strtoupper(mb_substr($first, 0, 1)) . '. ' . $last;
    }

    private function initials(array $slot): string
    {
        $first = trim((string) ($slot['first'] ?? ''));
        $last = trim((string) ($slot['last'] ?? ''));
        $full = trim((string) ($slot['full'] ?? ''));

        if ($first !== '' && $last !== '') {
            if (strlen($first) <= 3 && strtoupper($first) === $first) {
                return strtoupper(mb_substr($first, 0, 2));
            }

            return strtoupper(mb_substr($first, 0, 1) . mb_substr($last, 0, 1));
        }

        $parts = preg_split('/\s+/', $full !== '' ? $full : $first) ?: [];
        if (count($parts) >= 2) {
            return strtoupper(mb_substr($parts[0], 0, 1) . mb_substr($parts[1], 0, 1));
        }

        return strtoupper(mb_substr($full !== '' ? $full : 'SX', 0, 2));
    }

    private function cleanRecord(string $raw): string
    {
        $raw = trim($raw);
        if ($raw === '') {
            return '';
        }

        // "1 - 0 = Y'Day" / "6 - 3 = L10" / "2-0 WNBA" / "4-2"
        if (preg_match('/(\d+)\s*-\s*(\d+)/', $raw, $m)) {
            return $m[1] . '-' . $m[2];
        }

        return $raw;
    }

    private function ecapperIdFromUrl(string $url): string
    {
        if ($url === '') {
            return '';
        }
        if (preg_match('/ECAPPER_ID=([a-zA-Z0-9_-]+)/i', $url, $m)) {
            return strtolower($m[1]);
        }
        // https://www.playbooksports.com/Damian-Sosh/
        if (preg_match('#playbooksports\.com/([^/?]+)/?#i', $url, $m)) {
            $slug = strtolower(str_replace('-', '', $m[1]));

            return $slug;
        }

        return '';
    }

    private function headshotPath(string $avatar): string
    {
        $avatar = trim($avatar);
        if ($avatar === '') {
            return '';
        }
        if (str_starts_with($avatar, 'http://') || str_starts_with($avatar, 'https://') || str_starts_with($avatar, '/')) {
            return $avatar;
        }

        return '/img/headshots/' . ltrim($avatar, '/');
    }

    /**
     * @return array{name:string,logo:string}
     */
    private function teamSide(array $featured, string $side): array
    {
        $isAway = $side === 'away';
        $name = trim((string) ($featured[$isAway ? 'awaynickname' : 'homenickname'] ?? ''));
        if ($name === '') {
            $name = trim((string) ($featured[$isAway ? 'awaylocation' : 'homelocation'] ?? ''));
        }

        $teamId = (int) ($featured[$isAway ? 'main_away_team_id' : 'main_home_team_id'] ?? 0);
        $logo = '';
        if ($teamId > 0) {
            $dbLogo = DB::table('teams')->where('team_id', $teamId)->value('logo');
            if (is_string($dbLogo) && trim($dbLogo) !== '') {
                $logo = '/' . ltrim($dbLogo, '/');
            }
        }

        if ($logo === '') {
            $folder = (string) ($featured['location'] ?? '');
            $image = (string) ($featured[$isAway ? 'awayImage' : 'homeImage'] ?? '');
            if ($folder !== '' || $image !== '') {
                $logo = '/img/' . ltrim($folder . $image, '/');
            }
        }

        if ($logo === '') {
            $logo = '/img/nbalogo/noimage.png';
        }

        return [
            'name' => $name !== '' ? $name : ($isAway ? 'Away' : 'Home'),
            'logo' => $logo,
        ];
    }

    private function resultIcon(string $result): string
    {
        return match (strtolower(trim($result))) {
            'win' => 'img/adds/money.png',
            'loss' => 'img/adds/trash.png',
            'rain' => 'img/adds/rain.png',
            'rain1' => 'img/adds/rain1.png',
            'push' => 'img/adds/push.png',
            default => '',
        };
    }
}
