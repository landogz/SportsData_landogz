<?php

namespace App\Services\Twominutes4d;

/**
 * Marc classic 2 Mins loss bands for matrix display.
 *
 * MRT      = any x-0 (undefeated)
 * One Loss = 3-1 … 8-1 (playdough also includes short undefeated 3-0 …)
 * Two Loss = 5-2 · 6-2 · 7-2 · 8-2 …
 * Three Loss (L >= 3) = hidden from customer boards; still graded in admin
 */
class Twominutes4dLossBands
{
    public function __construct(
        private Twominutes4dQualifier $qualifier
    ) {}

    /**
     * @return array{wins:?int,losses:?int}
     */
    public function parse(?string $record): array
    {
        return $this->qualifier->parseWl($record);
    }

    public function isHiddenFromDisplay(?string $record): bool
    {
        $wl = $this->parse($record);
        if ($wl['losses'] === null) {
            return false;
        }

        return $wl['losses'] >= 3;
    }

    /** MRT column: any undefeated x-0. */
    public function isMrtBand(?string $record): bool
    {
        $wl = $this->parse($record);
        if ($wl['wins'] === null || $wl['losses'] === null) {
            return false;
        }

        return $wl['losses'] === 0 && $wl['wins'] >= 1;
    }

    /** One Loss column: 3-1 … 8-1. */
    public function isOneLossBand(?string $record): bool
    {
        $wl = $this->parse($record);
        if ($wl['wins'] === null || $wl['losses'] === null) {
            return false;
        }

        return $wl['losses'] === 1 && $wl['wins'] >= 3 && $wl['wins'] <= 8;
    }

    /** Playdough undefeated short: 3-0 … 8-0 (shown with One Loss / playdough family). */
    public function isPlaydoughUndefeated(?string $record): bool
    {
        $wl = $this->parse($record);
        if ($wl['wins'] === null || $wl['losses'] === null) {
            return false;
        }

        return $wl['losses'] === 0 && $wl['wins'] >= 3 && $wl['wins'] <= 8;
    }

    /** Two Loss column: 5-2 and up. */
    public function isTwoLossBand(?string $record): bool
    {
        $wl = $this->parse($record);
        if ($wl['wins'] === null || $wl['losses'] === null) {
            return false;
        }

        return $wl['losses'] === 2 && $wl['wins'] >= 5;
    }

    public function displayMrt(?string $raw): string
    {
        $raw = $this->nz($raw);

        return $this->isMrtBand($raw) ? $raw : '—';
    }

    public function displayOneLoss(?string $raw): string
    {
        $raw = $this->nz($raw);
        if ($raw === '—') {
            return '—';
        }
        if ($this->isOneLossBand($raw) || $this->isPlaydoughUndefeated($raw)) {
            return $raw;
        }

        return '—';
    }

    public function displayTwoLoss(?string $raw): string
    {
        $raw = $this->nz($raw);

        return $this->isTwoLossBand($raw) ? $raw : '—';
    }

    /**
     * Row may show on customer boards when streak is not a 3-loss discard.
     */
    public function rowVisibleOnBoard(?string $streak, ?string $qualifyBucket = null): bool
    {
        if ($qualifyBucket === Twominutes4dQualifier::DISCARD) {
            return false;
        }
        if ($this->isHiddenFromDisplay($streak)) {
            return false;
        }

        return true;
    }

    private function nz(?string $value): string
    {
        $value = trim((string) $value);

        return $value === '' ? '—' : $value;
    }
}
