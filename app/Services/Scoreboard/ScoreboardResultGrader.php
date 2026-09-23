<?php

namespace App\Services\Scoreboard;

/**
 * Grade SU / ATS / OU for conference & division scoreboard tiles (Marc lexicon).
 *
 * @phpstan-type Side 'away'|'home'|null
 * @phpstan-type AtsSide 'away'|'home'|'push'|null
 * @phpstan-type OuResult 'over'|'under'|'push'|null
 */
class ScoreboardResultGrader
{
    /**
     * @return array{su_side: Side, ats_side: AtsSide, ou_result: OuResult}
     */
    public function grade(
        string $awayScore,
        string $homeScore,
        string $line,
        string $ou,
        string $ouNumber,
        string $status,
        string $selfSu = '',
        bool $selfIsHome = true
    ): array {
        // Finals only for ATS / OU / SU markers (Marc presentation lexicon).
        if ($status !== 'final') {
            return [
                'su_side' => null,
                'ats_side' => null,
                'ou_result' => null,
            ];
        }

        return [
            'su_side' => $this->suSide($awayScore, $homeScore, $selfSu, $selfIsHome),
            'ats_side' => $this->atsSide($awayScore, $homeScore, $line, $selfIsHome),
            'ou_result' => $this->ouResult($awayScore, $homeScore, $ou, $ouNumber),
        ];
    }

    /**
     * @return Side
     */
    private function suSide(string $awayScore, string $homeScore, string $selfSu, bool $selfIsHome): ?string
    {
        if ($awayScore !== '' && $homeScore !== '' && is_numeric($awayScore) && is_numeric($homeScore)) {
            $a = (int) $awayScore;
            $h = (int) $homeScore;
            if ($a === $h) {
                return null;
            }

            return $a > $h ? 'away' : 'home';
        }

        $su = strtoupper(trim($selfSu));
        if ($su === 'W') {
            return $selfIsHome ? 'home' : 'away';
        }
        if ($su === 'L') {
            return $selfIsHome ? 'away' : 'home';
        }

        return null;
    }

    /**
     * Line is the spread for the self row. Positive = underdog for that side.
     * Cover: self_score + line > foe_score; push when equal.
     *
     * @return AtsSide
     */
    private function atsSide(string $awayScore, string $homeScore, string $line, bool $selfIsHome): ?string
    {
        if ($awayScore === '' || $homeScore === '' || ! is_numeric($awayScore) || ! is_numeric($homeScore)) {
            return null;
        }

        $spread = $this->parseSignedNumber($line);
        if ($spread === null) {
            return null;
        }

        $away = (float) $awayScore;
        $home = (float) $homeScore;
        $self = $selfIsHome ? $home : $away;
        $foe = $selfIsHome ? $away : $home;
        $adj = $self + $spread;

        if (abs($adj - $foe) < 0.0001) {
            return 'push';
        }

        $selfCovers = $adj > $foe;
        if ($selfCovers) {
            return $selfIsHome ? 'home' : 'away';
        }

        return $selfIsHome ? 'away' : 'home';
    }

    /**
     * Prefer Ovr/Und tokens in ou string; else compare total to ou number.
     *
     * @return OuResult
     */
    private function ouResult(string $awayScore, string $homeScore, string $ou, string $ouNumber): ?string
    {
        $raw = strtoupper(trim($ou));
        if ($raw !== '') {
            if (preg_match('/\b(OVR|OVER|OV)\b/', $raw) || preg_match('/\bO\b/', $raw) || str_ends_with($raw, ' O')) {
                return 'over';
            }
            if (preg_match('/\b(UND|UNDER|UN)\b/', $raw) || str_contains($raw, 'UND')) {
                return 'under';
            }
            if (preg_match('/\b(PUSH|P)\b/', $raw)) {
                return 'push';
            }
        }

        if ($awayScore === '' || $homeScore === '' || ! is_numeric($awayScore) || ! is_numeric($homeScore)) {
            return null;
        }

        $totalLine = $this->parseSignedNumber($ouNumber !== '' ? $ouNumber : $ou);
        if ($totalLine === null) {
            return null;
        }

        $total = (float) $awayScore + (float) $homeScore;
        if (abs($total - $totalLine) < 0.0001) {
            return 'push';
        }

        return $total > $totalLine ? 'over' : 'under';
    }

    private function parseSignedNumber(string $value): ?float
    {
        $value = trim($value);
        if ($value === '') {
            return null;
        }
        if (preg_match('/([+-]?\d+(?:\.\d+)?)/', $value, $m)) {
            return (float) $m[1];
        }

        return null;
    }
}
