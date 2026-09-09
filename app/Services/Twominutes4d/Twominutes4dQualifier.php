<?php

namespace App\Services\Twominutes4d;

/**
 * Marc $Smart placement:
 * - Always 10-x: 10-0 / 10-1 / 10-2 (Overall)
 * - TV = Overall + national TV
 * - Top 24 = Overall + top24 flag (often TV; foe may not be)
 * - Misc = 9-x (losses still &lt; 3)
 * - Discard = xx-3 (losses &gt;= 3)
 */
class Twominutes4dQualifier
{
    public const OVERALL = 'overall';
    public const MISC = 'misc';
    public const DISCARD = 'discard';
    public const OTHER = 'other';

    /**
     * @return array{wins:?int,losses:?int}
     */
    public function parseWl(?string $record): array
    {
        $record = trim((string) $record);
        if ($record === '' || ! preg_match('/^(\d+)\s*-\s*(\d+)$/', $record, $m)) {
            return ['wins' => null, 'losses' => null];
        }

        return [
            'wins' => (int) $m[1],
            'losses' => (int) $m[2],
        ];
    }

    public function formatWl(int $wins, int $losses): string
    {
        return $wins . '-' . $losses;
    }

    /**
     * Primary bucket: overall | misc | discard | other.
     */
    public function bucket(?int $wins, ?int $losses): string
    {
        if ($wins === null || $losses === null) {
            return self::OTHER;
        }
        if ($losses >= 3) {
            return self::DISCARD;
        }
        if ($wins === 10 && $losses <= 2) {
            return self::OVERALL;
        }
        if ($wins === 9) {
            return self::MISC;
        }

        return self::OTHER;
    }

    public function isOverall(?int $wins, ?int $losses): bool
    {
        return $this->bucket($wins, $losses) === self::OVERALL;
    }

    public function isMisc(?int $wins, ?int $losses): bool
    {
        return $this->bucket($wins, $losses) === self::MISC;
    }

    public function isDiscard(?int $wins, ?int $losses): bool
    {
        return $this->bucket($wins, $losses) === self::DISCARD;
    }

    public function isTv(?int $wins, ?int $losses, bool $isNationalTv): bool
    {
        return $this->isOverall($wins, $losses) && $isNationalTv;
    }

    public function isTop24(?int $wins, ?int $losses, bool $isTop24): bool
    {
        return $this->isOverall($wins, $losses) && $isTop24;
    }

    /**
     * @return array{streak_wins:?int,streak_losses:?int,qualify_bucket:string}
     */
    public function enrichFromStreak(?string $streak): array
    {
        $wl = $this->parseWl($streak);

        return [
            'streak_wins' => $wl['wins'],
            'streak_losses' => $wl['losses'],
            'qualify_bucket' => $this->bucket($wl['wins'], $wl['losses']),
        ];
    }

    public function looksLikeNationalTv(?string ...$haystacks): bool
    {
        $tokens = config('twominutes_4d.national_tv_tokens', []);
        if (! is_array($tokens) || $tokens === []) {
            return false;
        }
        $blob = strtoupper(implode(' ', array_map(static fn ($v) => (string) $v, $haystacks)));
        foreach ($tokens as $token) {
            $t = strtoupper(trim((string) $token));
            if ($t !== '' && str_contains($blob, $t)) {
                return true;
            }
        }

        return false;
    }
}
