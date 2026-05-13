<?php

namespace App\Services;

use App\Models\MlbGame;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use SimpleXMLElement;

/**
 * Pulls moneylines from DonBest v2 odds XML and updates mlb_games.
 *
 * Matching (in order):
 * 1) mlb_games.event_id = DonBest id (MLB gamePk — rarely matches; kept for safety)
 * 2) mlb_games.donbest_event_id = DonBest id (after first match we persist the id)
 * 3) game_date + home_team_id + away_team_id (team codes normalized like MlbScheduleScraper)
 */
class MlbDonBestOddsSync
{
    /** Same mapping as MlbScheduleScraper — DonBest/MLB API → sportsdata team_id. */
    private const ABBR_MAP = [
        'CHC' => 'CUB',
        'CHW' => 'CWS',
        'KC'  => 'KAN',
        'SD'  => 'SDG',
        'SF'  => 'SFO',
        'TB'  => 'TAM',
        'WSH' => 'WAS',
        'AZ'  => 'ARI',
        'ATH' => 'OAK',
    ];

    public function sync(): void
    {
        try {
            $this->syncInternal();
        } catch (\Throwable $e) {
            Log::error('[MlbDonBestOddsSync] sync aborted: ' . $e->getMessage(), ['exception' => $e]);
        }
    }

    private function syncInternal(): void
    {
        if (! config('odds_api.enabled', true)) {
            return;
        }

        // config() works when `php artisan config:cache` is used; env() alone can be null in app code.
        $token = (string) config('services.donbest.token', '');
        if ($token === '') {
            return;
        }

        $base = 'https://xml.donbest.com/v2/odds';
        $mode = (string) config('services.donbest.odds_url_mode', 'query');
        if ($mode === 'path_token') {
            $url = $base . '/' . rawurlencode($token);
            $query = [];
        } else {
            $sportId = (string) config('services.donbest.mlb_sport_id', '5');
            $url = $base . '/' . rawurlencode($sportId);
            $query = ['token' => $token];
        }
        $response = Http::timeout(45)
            ->withHeaders([
                'User-Agent' => 'SportsData-MLB2026/1.0',
                'Accept'     => 'application/xml, text/xml, application/xhtml+xml, */*',
            ])
            ->get($url, $query);

        if (!$response->successful()) {
            $this->logWarning('[MlbDonBestOddsSync] HTTP ' . $response->status() . ' from DonBest odds URL');

            return;
        }

        $body = $response->body();
        $xml  = $this->parseOddsResponseXml($body);
        if ($xml === null) {
            $preview = $this->bodyPreview($body, 200);
            $this->logWarning(
                '[MlbDonBestOddsSync] could not parse DonBest odds as XML (length ' . strlen($body) . '): ' . $preview
            );

            return;
        }

        // path_token: URL is /v2/odds/{token} (all sports) — we must pick MLB. query mode: /v2/odds/{sportId}?token= is already one sport; do not filter by name.
        $pathTokenMode = (string) config('services.donbest.odds_url_mode', 'query') === 'path_token';
        $sports         = $this->listSportElements($xml);
        if ($sports === []) {
            if (isset($xml->event)) {
                foreach ($xml->event as $event) {
                    $this->processEvent($event);
                }
            } elseif (isset($xml->lines) && isset($xml->lines->event)) {
                foreach ($xml->lines->event as $event) {
                    $this->processEvent($event);
                }
            }
        } else {
            foreach ($sports as $sport) {
                $sportName = (string) ($sport['name'] ?? '');
                $sportId   = (string) ($sport['id'] ?? '');
                if ($pathTokenMode && ! $this->isMlbSport($sportName) && ! $this->isMlbSport($sportId)) {
                    continue;
                }
                foreach ($this->listEventElements($sport) as $event) {
                    $this->processEvent($event);
                }
            }
        }
    }

    /**
     * DonBest wraps nodes as <lines><sport>… or puts <sport> at root; sometimes only <event> exists.
     *
     * @return list<SimpleXMLElement>
     */
    private function listSportElements(SimpleXMLElement $xml): array
    {
        $out = [];
        if (isset($xml->odds) && isset($xml->odds->lines) && isset($xml->odds->lines->sport)) {
            foreach ($xml->odds->lines->sport as $s) {
                $out[] = $s;
            }
        }
        if ($out === [] && isset($xml->lines) && isset($xml->lines->sport)) {
            foreach ($xml->lines->sport as $s) {
                $out[] = $s;
            }
        }
        if ($out === [] && isset($xml->sports) && isset($xml->sports->sport)) {
            foreach ($xml->sports->sport as $s) {
                $out[] = $s;
            }
        }
        if ($out === [] && isset($xml->sport)) {
            foreach ($xml->sport as $s) {
                $out[] = $s;
            }
        }
        if ($out === [] && $xml->getName() === 'sport') {
            $out[] = $xml;
        }

        return $out;
    }

    /**
     * @return \Generator<SimpleXMLElement>
     */
    private function listEventElements(SimpleXMLElement $sport): \Generator
    {
        if (isset($sport->event)) {
            foreach ($sport->event as $e) {
                yield $e;
            }
        }
        if (isset($sport->line)) {
            foreach ($sport->line as $line) {
                if (isset($line->event)) {
                    foreach ($line->event as $e) {
                        yield $e;
                    }
                } else {
                    yield $line;
                }
            }
        }
    }

    /**
     * File logging can throw if the worker user (e.g. ec2-user) cannot append to storage/logs
     * while the directory is owned by php-fpm. Never let that abort the sync.
     */
    private function logWarning(string $message, array $context = []): void
    {
        try {
            if ($context === []) {
                Log::warning($message);
            } else {
                Log::warning($message, $context);
            }
        } catch (\Throwable $e) {
            error_log($message);
        }
    }

    /**
     * v2 expected URL is /v2/odds/{SPORT_ID}?token= not /v2/odds/{token}; wrong URL often returns ~4KB HTML.
     */
    private function parseOddsResponseXml(string $body): ?SimpleXMLElement
    {
        $body = preg_replace("/^\xEF\xBB\xBF/", '', $body);
        $body = trim((string) $body);
        if ($body === '') {
            return null;
        }
        if ($body[0] === '{' || $body[0] === '[') {
            return null;
        }
        if (preg_match('/^\s*<(!DOCTYPE|html|HTML)\b/i', $body) === 1) {
            return null;
        }

        $oldUse = libxml_use_internal_errors(true);
        libxml_clear_errors();
        $xml = simplexml_load_string(
            $body,
            'SimpleXMLElement',
            LIBXML_NOCDATA | LIBXML_NOBLANKS
        );
        libxml_clear_errors();
        libxml_use_internal_errors($oldUse);

        return $xml === false ? null : $xml;
    }

    private function bodyPreview(string $body, int $max = 200): string
    {
        $s = trim(preg_replace('/\s+/', ' ', $body));

        return strlen($s) > $max ? (substr($s, 0, $max) . '…') : $s;
    }

    private function isMlbSport(string $nameOrId): bool
    {
        $n = strtolower(trim($nameOrId));
        if ($n === '') {
            return false;
        }
        if (in_array($n, ['baseball', 'mlb'], true)) {
            return true;
        }
        // Some feeds use numeric sport_id for MLB (often 5 in v2 examples).
        if (in_array($n, ['5'], true)) {
            return true;
        }

        return str_contains($n, 'baseball') || str_contains($n, 'mlb');
    }

    private function processEvent(SimpleXMLElement $event): bool
    {
        $donbestId = (string) (
            $event['id'] ?? $event['eid'] ?? $event['event_id'] ?? $event['e_id'] ?? $event['game_id'] ?? ''
        );
        if ($donbestId === '') {
            return false;
        }

        $lines = $this->extractMoneylines($event);
        $game  = $this->resolveGame($donbestId, $event);
        if (!$game) {
            return false;
        }

        $payload = ['donbest_event_id' => $donbestId];
        if ($lines !== null) {
            if ($lines['suspended'] ?? false) {
                $payload['moneyline_home'] = null;
                $payload['moneyline_away'] = null;
            } else {
                $payload['moneyline_home'] = $lines['home'];
                $payload['moneyline_away'] = $lines['away'];
            }
        }

        $game->update($payload);

        return true;
    }

    private function extractMoneylines(SimpleXMLElement $event): ?array
    {
        if (($pair = $this->readMlPair($event)) !== null) {
            return $pair;
        }

        if (isset($event->ml)) {
            foreach ($event->ml as $ml) {
                if (($pair = $this->readMlPair($ml)) !== null) {
                    return $pair;
                }
            }
        }

        if (($h = $this->readMl($event, 'ml_home', 'ml_hom', 'home_ml', 'line_home', 'h')) !== null
            && ($a = $this->readMl($event, 'ml_away', 'ml_aw', 'ml_vis', 'away_ml', 'line_away', 'a')) !== null) {
            return $this->packLines($h, $a);
        }

        $oddsNodes = [];
        if (isset($event->odds)) {
            foreach ($event->odds as $n) {
                $oddsNodes[] = $n;
            }
        }
        if ($oddsNodes === []) {
            foreach ($event->children() as $ch) {
                if (strtolower($ch->getName()) === 'odds') {
                    $oddsNodes[] = $ch;
                }
            }
        }

        foreach ($oddsNodes as $odds) {
            if (($pair = $this->readMlPair($odds)) !== null) {
                return $pair;
            }
            if (isset($odds->ml)) {
                foreach ($odds->ml as $ml) {
                    if (($pair = $this->readMlPair($ml)) !== null) {
                        return $pair;
                    }
                }
            }
            $home = $this->readMl($odds, 'ml_home', 'ml_hom', 'home_price', 'ml_hom');
            $away = $this->readMl($odds, 'ml_away', 'ml_aw', 'ml_vis', 'away_price', 'ml_awa');
            if ($home !== null && $away !== null) {
                return $this->packLines($home, $away);
            }
        }

        if (isset($event->line)) {
            foreach ($event->line as $line) {
                if (($pair = $this->readMlPair($line)) !== null) {
                    return $pair;
                }
                if (isset($line->ml)) {
                    foreach ($line->ml as $ml) {
                        if (($pair = $this->readMlPair($ml)) !== null) {
                            return $pair;
                        }
                    }
                }
                $home = $this->readMl($line, 'ml_home', 'ml_hom', 'home_price', 'line_home');
                $away = $this->readMl($line, 'ml_away', 'ml_aw', 'away_price', 'line_away');
                if ($home !== null && $away !== null) {
                    return $this->packLines($home, $away);
                }
            }
        }

        return null;
    }

    /**
     * DonBest commonly uses <ml home_price="…" away_price="…" /> (see integration examples).
     */
    private function readMlPair(SimpleXMLElement $el): ?array
    {
        $h = $this->readMl($el, 'home_price', 'line_home', 'hprice', 'ml_home', 'ml_hom', 'hom', 'h');
        $a = $this->readMl($el, 'away_price', 'line_away', 'aprice', 'ml_away', 'ml_aw', 'ml_vis', 'away_ml', 'awy', 'a', 'v');
        if ($h !== null && $a !== null) {
            return $this->packLines($h, $a);
        }

        return null;
    }

    private function packLines(int $home, int $away): array
    {
        $suspended = ($home === 0 && $away === 0);

        return [
            'home'        => $suspended ? null : $home,
            'away'        => $suspended ? null : $away,
            'suspended'   => $suspended,
        ];
    }

    private function readMl(SimpleXMLElement $odds, string ...$names): ?int
    {
        foreach ($names as $name) {
            if (isset($odds[$name])) {
                $v = trim((string) $odds[$name]);
                if ($v !== '' && is_numeric($v)) {
                    return (int) $v;
                }
            }
        }
        foreach ($names as $name) {
            if (isset($odds->{$name})) {
                $v = trim((string) $odds->{$name});
                if ($v !== '' && is_numeric($v)) {
                    return (int) $v;
                }
            }
        }

        return null;
    }

    private function resolveGame(string $donbestId, SimpleXMLElement $event): ?MlbGame
    {
        $q = MlbGame::query();

        if ($g = (clone $q)->where('event_id', $donbestId)->first()) {
            return $g;
        }
        if ($g = (clone $q)->where('donbest_event_id', $donbestId)->first()) {
            return $g;
        }

        $date = $this->parseEventDate($event);
        $home = $this->normalizeAbbr($this->parseTeamCode($event, 'home'));
        $away = $this->normalizeAbbr($this->parseTeamCode($event, 'away'));
        if (! $date || ! $home || ! $away) {
            return null;
        }

        $base = MlbGame::query()
            ->whereDate('game_date', $date);

        if ($g = (clone $base)->where('home_team_id', $home)->where('away_team_id', $away)->orderBy('game_time')->first()) {
            return $g;
        }

        if ($g = (clone $base)->where('home_team_id', $away)->where('away_team_id', $home)->orderBy('game_time')->first()) {
            return $g;
        }

        return null;
    }

    private function parseEventDate(SimpleXMLElement $event): ?string
    {
        $candidates = [
            (string) ($event['date'] ?? ''),
            (string) ($event['event_date'] ?? ''),
            (string) ($event['game_date'] ?? ''),
            (string) ($event['str_date'] ?? ''),
            (string) ($event['gamedate'] ?? ''),
            (string) ($event['event_time'] ?? ''),
            (string) ($event['start_time'] ?? ''),
        ];
        if (isset($event->date)) {
            $candidates[] = trim((string) $event->date);
        }

        foreach ($candidates as $raw) {
            if ($raw === '') {
                continue;
            }
            try {
                return Carbon::parse($raw)->format('Y-m-d');
            } catch (\Throwable $e) {
                continue;
            }
        }

        return null;
    }

    private function parseTeamCode(SimpleXMLElement $event, string $side): ?string
    {
        $prefix = $side === 'home' ? 'home' : 'away';
        $attrs = [
            $side === 'home' ? 'home' : 'away',
            $side === 'home' ? 'h' : 'v',
            $side === 'home' ? 'home_team' : 'visiting',
            $side === 'home' ? 'hometeam' : 'visitingteam',
            $side === 'home' ? 'home_alias' : 'away_alias',
            $side === 'home' ? 'home_team_abbr' : 'away_team_abbr',
            $prefix . '_alias',
            $prefix . '_abbr',
            $prefix . '_code',
            $prefix . '_id',
            $prefix . '_team',
            $side === 'home' ? 'h_team' : 'a_team',
            $side === 'home' ? 'hteam' : 'vteam',
            'i' . ($side === 'home' ? 'h' : 'a'),
        ];
        foreach ($attrs as $attr) {
            $v = trim((string) ($event[$attr] ?? ''));
            if ($v !== '' && $v !== '0') {
                return $v;
            }
        }

        $child = $side === 'home' ? 'home_team' : 'away_team';
        if (isset($event->{$child})) {
            $n = $event->{$child};
            foreach (['alias', 'abbr', 'code', 'id'] as $a) {
                $v = trim((string) ($n[$a] ?? ''));
                if ($v !== '') {
                    return $v;
                }
            }
        }

        if (isset($event->contestant)) {
            $wantHome = $side === 'home';
            foreach ($event->contestant as $c) {
                $t = strtoupper(trim((string) ($c['type'] ?? $c['side'] ?? $c['position'] ?? '')));
                $isHome = in_array($t, ['H', 'HOME', '1', 'H1', 'HOME_TEAM'], true) || (is_numeric($t) && (int) $t === 1);
                $isAway = in_array($t, ['A', 'AWAY', 'V', 'VIS', '2', 'H2', 'AWAY_TEAM', 'ROAD', 'R'], true) || (is_numeric($t) && (int) $t === 2);
                if (! $isHome && ! $isAway) {
                    continue;
                }
                if (($wantHome && ! $isHome) || (! $wantHome && ! $isAway)) {
                    continue;
                }
                foreach (['alias', 'abbr', 'code', 'id', 'name'] as $a) {
                    $v = trim((string) ($c[$a] ?? ''));
                    if ($v !== '' && $v !== '0') {
                        return $v;
                    }
                }
            }
        }

        return null;
    }

    private function normalizeAbbr(?string $abbr): ?string
    {
        if ($abbr === null) {
            return null;
        }
        $abbr = strtoupper(preg_replace('/\s+/', '', $abbr)) ?: '';
        if ($abbr === '') {
            return null;
        }
        if (array_key_exists($abbr, self::ABBR_MAP)) {
            $abbr = self::ABBR_MAP[$abbr];
        }

        return $abbr;
    }
}
