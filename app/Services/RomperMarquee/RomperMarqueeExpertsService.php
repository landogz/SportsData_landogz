<?php

namespace App\Services\RomperMarquee;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

/**
 * SDXperts for Marquee Morning — same get_featured payload as /home spotlight.
 */
class RomperMarqueeExpertsService
{
    private const YESTERDAY_URL = 'https://www.playbooksports.com/sdexperts/api.php';

    /**
     * sportsdata-experts get_featured endpoint. A method rather than a const so
     * it can read config -- this previously hardcoded the retired server's IP
     * and its /sportsdata-experts/ subdirectory path. See config/picks.php.
     */
    private function featuredUrl(): string
    {
        return config('picks.sdxperts_api_base') . '/api/get_featured';
    }

    public function get(): array
    {
        $featured = $this->fetchFeatured();
        $yesterdayRows = $this->fetchYesterdayRows();

        if ($featured === null) {
            $experts = $this->expertsFromYesterday($yesterdayRows, []);
            if ($experts === []) {
                $experts = array_values(config('romper_marquee.experts', []));
            }

            return [
                'experts' => $experts,
                'experts_today' => [],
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

        $marqueeIds = $this->marqueeIdsFromSlots($slots);
        $experts = $this->expertsFromYesterday($yesterdayRows, $marqueeIds);
        if ($experts === []) {
            $experts = $this->expertsFromFeaturedSlots($slots, $yesterdayRows);
        }
        $expertsToday = $this->todayExtrasFromSlots($slots, $yesterdayRows);

        $main = $slots[0];
        $featuredPanel = [
            'name' => (string) ($main['full'] ?? 'Featured'),
            'photo' => $this->headshotPath((string) ($main['avatar'] ?? '')),
            'badge' => 'M',
            'odds' => '',
            'risk' => '',
            'wager_type' => '',
            'line' => '',
            'result' => (string) ($main['result'] ?? ''),
            'result_icon' => $this->resultIcon((string) ($main['result'] ?? '')),
            'period' => 'yday',
            'url' => (string) ($main['url'] ?? '#'),
            'yday' => $this->cleanRecord((string) ($main['yday'] ?? '')),
            'streak' => $this->cleanRecord((string) ($main['streak'] ?? '')),
            'pick_line' => $this->firstLine((string) ($featured['short_desc'] ?? '')),
            'event_at' => $this->eventAt((string) ($featured['eventdate'] ?? '')),
            'away' => $this->teamSide($featured, 'away'),
            'home' => $this->teamSide($featured, 'home'),
        ];

        return [
            'experts' => $experts,
            'experts_today' => $expertsToday,
            'featured' => $featuredPanel,
        ];
    }

    /**
     * Today rail: the four extras on the locked Marquee (sdx1–4), not the main face.
     *
     * @param  list<array<string, mixed>>  $slots
     * @param  list<array{id:string,name:string,photo:string,W:int,L:int,yday:string,l10:string}>  $yesterdayRows
     * @return list<array{name:string,initials:string,photo:string,record:string,l10:string,url:string,is_trophy:bool}>
     */
    private function todayExtrasFromSlots(array $slots, array $yesterdayRows): array
    {
        $byId = [];
        foreach ($yesterdayRows as $row) {
            $id = (string) ($row['id'] ?? '');
            if ($id !== '') {
                $byId[$id] = $row;
            }
        }

        $extras = [];
        foreach ($slots as $slot) {
            if (! empty($slot['is_main']) || $this->isAdsOrEmpty($slot)) {
                continue;
            }

            $id = strtolower(trim((string) ($slot['ecapper_id'] ?? '')));
            $ydayApi = $id !== '' ? ($byId[$id] ?? null) : null;
            $result = strtolower(trim((string) ($slot['result'] ?? '')));
            $streak = $this->cleanRecord((string) ($slot['streak'] ?? ''));
            if ($result === 'win') {
                $record = '1-0';
            } elseif ($result === 'loss') {
                $record = '0-1';
            } elseif ($streak !== '' && preg_match('/^(\d+)-(\d+)$/', $streak)) {
                $record = $streak;
            } else {
                $record = '0-0';
            }

            $l10 = $this->cleanRecord((string) ($ydayApi['l10'] ?? ''));
            $full = trim((string) ($slot['full'] ?? ''));
            if ($full === '') {
                $full = trim(((string) ($slot['first'] ?? '')).' '.((string) ($slot['last'] ?? '')));
            }
            $nameSlot = $this->slotFromFullName($full);

            $extras[] = [
                'name' => $this->railDisplayName($nameSlot['full'], $nameSlot),
                'initials' => $this->initials($slot),
                'photo' => $this->headshotPath((string) ($slot['avatar'] ?? '')),
                'record' => $record,
                'l10' => $l10 !== '' ? $l10 : '0-0',
                'url' => (string) ($slot['url'] ?? '#'),
                'is_trophy' => false,
            ];

            if (count($extras) >= 4) {
                break;
            }
        }

        return $extras;
    }

    /**
     * Y'DAY rail: yesterday winners ranked by W then L, skipping Marquee cappers.
     *
     * @param  list<array{id:string,name:string,photo:string,W:int,L:int,yday:string,l10:string}>  $yesterdayRows
     * @param  list<string>  $excludeIds
     * @return list<array{name:string,initials:string,photo:string,yday:string,l10:string,url:string,is_trophy:bool}>
     */
    private function expertsFromYesterday(array $yesterdayRows, array $excludeIds): array
    {
        $exclude = array_fill_keys(array_filter($excludeIds), true);
        $ranked = [];
        foreach ($yesterdayRows as $row) {
            $id = (string) ($row['id'] ?? '');
            if ($id === '' || isset($exclude[$id])) {
                continue;
            }
            $ranked[] = $row;
        }

        usort($ranked, static function (array $a, array $b): int {
            $w = ((int) ($b['W'] ?? 0)) <=> ((int) ($a['W'] ?? 0));
            if ($w !== 0) {
                return $w;
            }

            return ((int) ($a['L'] ?? 0)) <=> ((int) ($b['L'] ?? 0));
        });

        $experts = [];
        foreach (array_slice($ranked, 0, 4) as $row) {
            $w = (int) ($row['W'] ?? 0);
            $l = (int) ($row['L'] ?? 0);
            $full = (string) ($row['name'] ?? '');
            $slot = $this->slotFromFullName($full);
            $experts[] = [
                'name' => $this->railDisplayName($full, $slot),
                'initials' => $this->initials($slot),
                'photo' => (string) ($row['photo'] ?? ''),
                'yday' => (string) (($row['yday'] ?? '') !== '' ? $row['yday'] : '0-0'),
                'l10' => (string) (($row['l10'] ?? '') !== '' ? $row['l10'] : '0-0'),
                'url' => $this->capperUrlFromId((string) ($row['id'] ?? '')),
                'is_trophy' => $w > 0 && $l === 0,
            ];
        }

        return $experts;
    }

    /**
     * Fallback when yesterday feed is empty: featured slots with y'day records overlaid.
     *
     * @param  list<array<string, mixed>>  $slots
     * @param  list<array{id:string,name:string,photo:string,W:int,L:int,yday:string,l10:string}>  $yesterdayRows
     * @return list<array{name:string,initials:string,photo:string,yday:string,l10:string,url:string,is_trophy:bool}>
     */
    private function expertsFromFeaturedSlots(array $slots, array $yesterdayRows): array
    {
        $byId = [];
        foreach ($yesterdayRows as $row) {
            $id = (string) ($row['id'] ?? '');
            if ($id !== '') {
                $byId[$id] = $row;
            }
        }

        $experts = [];
        foreach ($slots as $slot) {
            if ($this->isAdsOrEmpty($slot)) {
                continue;
            }

            $id = strtolower(trim((string) ($slot['ecapper_id'] ?? '')));
            $ydayApi = $id !== '' ? ($byId[$id] ?? null) : null;

            $yday = $this->cleanRecord((string) ($ydayApi['yday'] ?? ($slot['yday'] ?? '')));
            if ($yday === '') {
                $yday = $this->cleanRecord((string) ($slot['streak'] ?? ''));
            }

            $l10 = $this->cleanRecord((string) ($ydayApi['l10'] ?? ($slot['streak'] ?? '')));
            $w = (int) ($ydayApi['W'] ?? 0);
            $l = (int) ($ydayApi['L'] ?? 0);
            if ($ydayApi === null && preg_match('/^(\d+)-(\d+)$/', $yday, $m)) {
                $w = (int) $m[1];
                $l = (int) $m[2];
            }

            $experts[] = [
                'name' => $this->displayName($slot),
                'initials' => $this->initials($slot),
                'photo' => $this->headshotPath((string) ($slot['avatar'] ?? '')),
                'yday' => $yday !== '' ? $yday : '0-0',
                'l10' => $l10 !== '' ? $l10 : '0-0',
                'url' => (string) ($slot['url'] ?? '#'),
                'is_trophy' => $w > 0 && $l === 0,
            ];
        }

        return array_slice($experts, 0, 4);
    }

    /**
     * @param  list<array<string, mixed>>  $slots
     * @return list<string>
     */
    private function marqueeIdsFromSlots(array $slots): array
    {
        $ids = [];
        foreach ($slots as $slot) {
            if ($this->isAdsOrEmpty($slot)) {
                continue;
            }
            $id = strtolower(trim((string) ($slot['ecapper_id'] ?? '')));
            if ($id !== '') {
                $ids[] = $id;
            }
        }

        return array_values(array_unique($ids));
    }

    /** @return array{first:string,last:string,full:string} */
    private function slotFromFullName(string $full): array
    {
        $full = trim($full);
        $parts = preg_split('/\s+/', $full) ?: [];
        if (count($parts) >= 2) {
            return [
                'first' => $parts[0],
                'last' => implode(' ', array_slice($parts, 1)),
                'full' => $full,
            ];
        }

        return ['first' => $full, 'last' => '', 'full' => $full];
    }

    /**
     * Prefer a short brand-style first token (Docs, Brian, CD) when scannable;
     * otherwise the existing J. Last rail format.
     */
    private function railDisplayName(string $full, array $slot): string
    {
        $first = trim((string) ($slot['first'] ?? ''));
        $last = trim((string) ($slot['last'] ?? ''));

        // Brand / nickname first names that read better alone on the rail.
        $brandFirst = ['docs', 'doc', 'nelly', 'nellie', 'brian', 'cd', 'mf', 'rocky'];
        $firstKey = strtolower((string) preg_replace('/[^a-z]/i', '', $first));
        if ($firstKey !== '' && in_array($firstKey, $brandFirst, true)) {
            if ($firstKey === 'docs' || $firstKey === 'doc') {
                return 'Doc';
            }
            if ($firstKey === 'nelly' || $firstKey === 'nellie') {
                return 'Nelly';
            }

            return $first;
        }

        // "Docs Sports" / "CD Sports" style brands — keep both tokens.
        if ($last !== '' && preg_match('/^(sports|sport)$/i', $last) === 1) {
            if (strcasecmp($first, 'docs') === 0 || strcasecmp($first, 'doc') === 0) {
                return 'Doc';
            }

            return $this->displayName($slot);
        }

        return $this->displayName($slot);
    }

    private function capperUrlFromId(string $id): string
    {
        $id = strtolower(trim($id));
        if ($id === '') {
            return '#';
        }

        return 'https://www.playbooksports.com/picks?ecapper_id=' . rawurlencode($id);
    }

    /**
     * Rows for the "Today's Picks" list.
     *
     * Featured slot + sdx1..4, each with the capper's full name, the play title
     * (short_desc / sdx{n}_position), the matchup and the streak badge.
     * The money/trash icon and badge colour come from result{n} (win|loss),
     * mirroring how the home page paints its result icons.
     *
     * @return list<array{name:string,title:string,matchup:string,badge:string,result:string}>
     */
    public function picks(): array
    {
        $f = $this->fetchFeatured();
        if ($f === null) {
            return [];
        }

        $rows = [];

        $mainName = trim((string) ($f['EcapersName'] ?? ''));
        if ($mainName !== '' && ! $this->looksLikeAds($mainName)) {
            $rows[] = [
                'name' => $mainName,
                'title' => $this->firstLine((string) ($f['short_desc'] ?? '')),
                'matchup' => $this->matchupFor($f, ''),
                'badge' => trim((string) ($f['streak'] ?? '')),
                'result' => strtolower(trim((string) ($f['result'] ?? ''))),
            ];
        }

        for ($i = 1; $i <= 4; $i++) {
            $name = trim(((string) ($f["sdx{$i}FirstName"] ?? '')).' '.((string) ($f["sdx{$i}LastName"] ?? '')));
            if ($name === '') {
                $name = trim((string) ($f["EcapersName{$i}"] ?? ''));
            }
            if ($name === '' || $this->looksLikeAds($name)) {
                continue;
            }

            $rows[] = [
                'name' => $name,
                'title' => trim((string) ($f["sdx{$i}_position"] ?? '')),
                'matchup' => $this->matchupFor($f, (string) $i),
                'badge' => trim((string) ($f["sdx{$i}streak"] ?? '')),
                'result' => strtolower(trim((string) ($f["result{$i}"] ?? ''))),
            ];
        }

        return $rows;
    }

    /** "away @ home" from away{n}location / home{n}location; '' when absent. */
    private function matchupFor(array $f, string $n): string
    {
        $away = trim((string) ($f["away{$n}location"] ?? ''));
        $home = trim((string) ($f["home{$n}location"] ?? ''));

        if ($away === '' && $home === '') {
            return '';
        }
        // some slots carry a sport name in both fields ("Basketball @ Basketball")
        if ($away !== '' && strcasecmp($away, $home) === 0) {
            return $away;
        }

        return trim($away.' @ '.$home, ' @');
    }

    /** eventdate is UTC ("2026-10-14 23:30:00" = 7:30 PM EDT per the feed's NYTime fields). */
    private function eventAt(string $raw): ?string
    {
        $raw = trim($raw);
        if ($raw === '' || str_starts_with($raw, '0000')) {
            return null;
        }

        try {
            return Carbon::parse($raw, 'UTC')->toIso8601String();
        } catch (\Throwable $e) {
            return null;
        }
    }

    /** short_desc arrives as HTML paragraphs; take the first meaningful line. */
    private function firstLine(string $html): string
    {
        $text = preg_replace('/<[^>]+>/', "\n", $html);
        foreach (preg_split('/\r?\n/', (string) $text) as $line) {
            // \s misses the non-breaking spaces this feed uses, hence \x{00A0}
            $line = html_entity_decode($line, ENT_QUOTES, 'UTF-8');
            $line = trim(preg_replace('/[\s\x{00A0}]+/u', ' ', $line));
            if ($line !== '' && $line !== '[' && $line !== ']') {
                return $line;
            }
        }

        return '';
    }

    private function looksLikeAds(string $name): bool
    {
        return (bool) preg_match('/^ADS\d*$/i', trim($name));
    }

    private function fetchFeatured(): ?array
    {
        try {
            $response = Http::timeout(12)->get($this->featuredUrl(), ['req_from' => 'odds']);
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
     * First rows of the yesterday feed, in feed order, for the ticket cards.
     *
     * @return list<array{name:string,photo:string,yday:string,l10:string,url:string}>
     */
    public function yesterdayTicketCards(int $limit = 4): array
    {
        $fallback = [
            'bitler' => 'Brian Bitler',
            'cdsports' => 'CD Sports',
            'dasosh' => 'Damian Sosh',
            'ddamico' => "Dionne D'Amico",
            'docsport' => 'Docs Sports',
            'pbjamesp' => 'James Patrick',
            'mfsports' => 'Matt Fargo',
            'rvinci' => 'Rob Vinciletti',
        ];

        try {
            $response = Http::timeout(12)->get(self::YESTERDAY_URL, ['timeframe' => 'yesterday']);
            if (! $response->successful()) {
                return [];
            }
            $rows = $response->json();
            if (! is_array($rows)) {
                return [];
            }
        } catch (\Throwable $e) {
            return [];
        }

        $cards = [];
        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }
            $id = strtolower(trim((string) ($row['ecapper_id'] ?? '')));
            $name = trim((string) ($row['ecapper_name'] ?? ''));
            if ($name === '' && isset($fallback[$id])) {
                $name = $fallback[$id];
            }
            if ($id === '' || $name === '' || $this->looksLikeAds($name)) {
                continue;
            }
            $yday = trim((string) ($row['total_record'] ?? ''));
            if ($yday === '') {
                $yday = ((int) ($row['W'] ?? 0)).' - '.((int) ($row['L'] ?? 0))." = Y'Day";
            }
            $cards[] = [
                'name' => $name,
                'photo' => $this->yesterdayPhotoUrl((string) ($row['photo_lrg'] ?? '')),
                'yday' => $yday,
                'l10' => trim((string) ($row['total_record_10'] ?? '')),
                'url' => 'https://www.picksite.com/picks?ECAPPER_ID='.rawurlencode($id),
            ];
            if (count($cards) >= $limit) {
                break;
            }
        }

        return $cards;
    }

    /**
     * Yesterday winners from playbooksports (W / L / photo / records).
     *
     * @return list<array{id:string,name:string,photo:string,W:int,L:int,yday:string,l10:string}>
     */
    private function fetchYesterdayRows(): array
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

            $out = [];
            foreach ($rows as $row) {
                if (! is_array($row)) {
                    continue;
                }
                $id = strtolower(trim((string) ($row['ecapper_id'] ?? '')));
                $name = trim((string) ($row['ecapper_name'] ?? ''));
                if ($id === '' || $name === '' || $this->looksLikeAds($name)) {
                    continue;
                }
                $out[] = [
                    'id' => $id,
                    'name' => $name,
                    'photo' => $this->yesterdayPhotoUrl((string) ($row['photo_lrg'] ?? '')),
                    'W' => (int) ($row['W'] ?? 0),
                    'L' => (int) ($row['L'] ?? 0),
                    'yday' => $this->cleanRecord((string) ($row['total_record'] ?? '')),
                    'l10' => $this->cleanRecord((string) ($row['total_record_10'] ?? '')),
                ];
            }

            return $out;
        } catch (\Throwable $e) {
            return [];
        }
    }

    private function yesterdayPhotoUrl(string $photo): string
    {
        $photo = trim($photo);
        if ($photo === '') {
            return '';
        }
        if (str_starts_with($photo, 'http://') || str_starts_with($photo, 'https://')) {
            return $photo;
        }
        if (str_starts_with($photo, '/')) {
            return 'https://www.playbooksports.com' . $photo;
        }

        return 'https://www.playbooksports.com/' . ltrim($photo, '/');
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
