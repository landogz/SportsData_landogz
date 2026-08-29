<?php

namespace App\Services\RomperLobby;

use App\Support\RomperLobby\LobbyText;

/**
 * Auto-builds Sports Marquee red band + score line from last night's ESPN
 * scoreboards / news (same feed as marquee hero candidates).
 */
class RomperMarqueeAutoCopyService
{
    public function __construct(
        private RomperMarqueeHeroCandidateService $candidates
    ) {}

    /**
     * @return array{badge: string, score: string, night_date: string|null, auto: bool}
     */
    public function resolve(): array
    {
        $payload = $this->payloadWithGames();
        if ($payload === null) {
            return $this->empty();
        }

        $games = is_array($payload['games'] ?? null) ? $payload['games'] : [];
        $candidates = is_array($payload['candidates'] ?? null) ? $payload['candidates'] : [];

        $badge = $this->pickBadge($candidates, $games);
        $body = $this->pickBody($candidates, $badge);
        $score = $this->pickScoreLine($games, $badge);

        if ($badge === '' && $score === '' && $body === '') {
            return $this->empty();
        }

        return [
            'badge' => $badge,
            'body' => $body,
            'score' => $score,
            'night_date' => $payload['night_date'] ?? null,
            'auto' => true,
        ];
    }

    /**
     * Prefer last night; if empty, try today (ET).
     *
     * @return array<string, mixed>|null
     */
    private function payloadWithGames(): ?array
    {
        try {
            $payload = $this->candidates->list();
            if (! empty($payload['games'])) {
                return $payload;
            }

            $today = now('America/New_York')->toDateString();
            $payload = $this->candidates->refresh($today);
            if (! empty($payload['games'])) {
                return $payload;
            }

            // Bust stale empty cache for yesterday and retry once.
            $yesterday = now('America/New_York')->subDay()->toDateString();
            $payload = $this->candidates->refresh($yesterday);

            return ! empty($payload['games']) ? $payload : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $candidates
     */
    private function pickBody(array $candidates, string $badge): string
    {
        foreach ($candidates as $row) {
            if (($row['kind'] ?? '') !== 'photo') {
                continue;
            }
            // Decode before clipping so entities do not eat the length budget.
            $caption = LobbyText::plain($row['caption'] ?? '');
            $label = LobbyText::plain($row['label'] ?? '');
            $text = $caption !== '' && strcasecmp($caption, $label) !== 0 ? $caption : $label;
            if ($text === '' || strlen($text) < 20) {
                continue;
            }
            if ($badge !== '' && strcasecmp($text, $badge) === 0) {
                continue;
            }

            return $this->clip($text, 180);
        }

        return '';
    }

    /**
     * @param  array<int, array<string, mixed>>  $candidates
     * @param  array<int, array<string, mixed>>  $games
     */
    private function pickBadge(array $candidates, array $games): string
    {
        foreach ($candidates as $row) {
            if (($row['kind'] ?? '') !== 'photo') {
                continue;
            }
            $label = trim((string) ($row['label'] ?? ''));
            if ($label === '' || strlen($label) < 8) {
                continue;
            }

            return $this->clip($label, 72);
        }

        // No news headline — synthesize from a completed game.
        $game = $this->bestGame($games);
        if ($game === null) {
            return '';
        }

        $away = $this->shortName((string) ($game['away'] ?? 'Away'));
        $home = $this->shortName((string) ($game['home'] ?? 'Home'));

        return $this->clip($away . ' @ ' . $home, 72);
    }

    /**
     * @param  array<int, array<string, mixed>>  $games
     */
    private function pickScoreLine(array $games, string $badge): string
    {
        $game = $this->bestGame($games, $badge);
        if ($game === null) {
            return '';
        }

        $away = (string) ($game['away'] ?? 'Away');
        $home = (string) ($game['home'] ?? 'Home');
        $scoreRaw = trim((string) ($game['score'] ?? ''));
        if ($scoreRaw === '' || ! str_contains($scoreRaw, '-')) {
            return $this->clip($this->shortName($away) . ' @ ' . $this->shortName($home), 64);
        }

        [$awayScore, $homeScore] = array_pad(explode('-', $scoreRaw, 2), 2, '0');
        $a = (int) trim($awayScore);
        $h = (int) trim($homeScore);

        if ($a === $h) {
            return $this->clip(
                $this->shortName($away) . ' Tie ' . $a . '-' . $h,
                64
            );
        }

        if ($a > $h) {
            $winner = $this->shortName($away);
            $line = $a . '-' . $h;
        } else {
            $winner = $this->shortName($home);
            $line = $h . '-' . $a;
        }

        $verb = abs($a - $h) <= 2 ? 'Win' : 'Win';

        return $this->clip($winner . ' ' . $verb . ' ' . $line, 64);
    }

    /**
     * Prefer closest final (drama), optionally matching badge team names.
     *
     * @param  array<int, array<string, mixed>>  $games
     * @return array<string, mixed>|null
     */
    private function bestGame(array $games, string $badge = ''): ?array
    {
        if ($games === []) {
            return null;
        }

        $badgeHay = strtolower($badge);
        $scored = [];

        foreach ($games as $idx => $game) {
            if (! is_array($game)) {
                continue;
            }
            $scoreRaw = trim((string) ($game['score'] ?? ''));
            if ($scoreRaw === '' || ! str_contains($scoreRaw, '-')) {
                continue;
            }
            [$awayScore, $homeScore] = array_pad(explode('-', $scoreRaw, 2), 2, '0');
            $a = (int) trim($awayScore);
            $h = (int) trim($homeScore);
            $margin = abs($a - $h);
            $total = $a + $h;

            $matchBonus = 0;
            if ($badgeHay !== '') {
                $away = strtolower((string) ($game['away'] ?? ''));
                $home = strtolower((string) ($game['home'] ?? ''));
                foreach ([$away, $home, $this->shortName($away), $this->shortName($home)] as $needle) {
                    $needle = strtolower(trim($needle));
                    if ($needle !== '' && str_contains($badgeHay, $needle)) {
                        $matchBonus = 1000;
                        break;
                    }
                }
            }

            // Lower margin = more dramatic; slight boost for higher scoring.
            $rank = $matchBonus + (100 - min(99, $margin)) + min(20, (int) floor($total / 10));
            $scored[] = ['rank' => $rank, 'idx' => $idx, 'game' => $game];
        }

        if ($scored === []) {
            return is_array($games[0] ?? null) ? $games[0] : null;
        }

        usort($scored, static fn ($a, $b) => $b['rank'] <=> $a['rank']);

        return $scored[0]['game'];
    }

    private function shortName(string $name): string
    {
        $name = trim($name);
        if ($name === '') {
            return 'Team';
        }
        $parts = preg_split('/\s+/', $name) ?: [];
        $last = (string) end($parts);

        return $last !== '' ? $last : $name;
    }

    private function clip(string $text, int $max): string
    {
        $text = trim(preg_replace('/\s+/', ' ', $text) ?? $text);
        if (mb_strlen($text) <= $max) {
            return $text;
        }

        return rtrim(mb_substr($text, 0, $max - 1)) . '…';
    }

    /**
     * @return array{badge: string, score: string, night_date: string|null, auto: bool}
     */
    private function empty(): array
    {
        return [
            'badge' => '',
            'body' => '',
            'score' => '',
            'night_date' => null,
            'auto' => false,
        ];
    }
}
