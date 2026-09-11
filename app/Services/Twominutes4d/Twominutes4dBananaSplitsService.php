<?php

namespace App\Services\Twominutes4d;

use App\Models\Twominutes4dRecord;
use Illuminate\Support\Collection;

/**
 * Marc “banana splits” — per-team graded W-L scoops:
 * Overall · Top 24 · On TV · P√ (play-on) · Px (fade).
 */
class Twominutes4dBananaSplitsService
{
    public function __construct(
        private Twominutes4dQualifier $qualifier,
        private Twominutes4dLossBands $lossBands
    ) {}

    /**
     * @return array{
     *   team:string,
     *   sport:string,
     *   type:string,
     *   week:?int,
     *   from:?string,
     *   to:?string,
     *   graded_rows:int,
     *   overall:array{w:int,l:int,p:int,record:string},
     *   lanes:array<string,array{w:int,l:int,p:int,record:string,label:string}>
     * }
     */
    public function forTeam(
        string $sport,
        string $team,
        string $type = 'ats',
        ?int $week = null,
        ?string $from = null,
        ?string $to = null
    ): array {
        $sport = strtolower(trim($sport)) ?: 'cfb';
        $team = strtoupper(trim($team));
        $type = $this->normalizeType($type);

        $rows = $this->loadGradedRows($sport, $team, $type, $week, $from, $to);

        $overall = $this->emptyRecord();
        $lanes = [
            'top24' => $this->emptyRecord('Top 24'),
            'tv' => $this->emptyRecord('On TV'),
            'play' => $this->emptyRecord('P√'),
            'px' => $this->emptyRecord('Px'),
        ];

        $gradedCount = 0;
        foreach ($rows as $row) {
            $result = $this->gradeToken($row, $type);
            if ($result === null) {
                continue;
            }
            $gradedCount++;
            $this->tally($overall, $result);

            if ($row->is_top24) {
                $this->tally($lanes['top24'], $result);
            }
            if ($row->is_national_tv) {
                $this->tally($lanes['tv'], $result);
            }
            if ($this->isPlayLane($row)) {
                $this->tally($lanes['play'], $result);
            }
            if ($this->isPxLane($row)) {
                $this->tally($lanes['px'], $result);
            }
        }

        return [
            'team' => $team,
            'sport' => $sport,
            'type' => $type,
            'week' => $week,
            'from' => $from,
            'to' => $to,
            'graded_rows' => $gradedCount,
            'overall' => $this->finalize($overall),
            'lanes' => [
                'top24' => $this->finalize($lanes['top24'], 'Top 24'),
                'tv' => $this->finalize($lanes['tv'], 'On TV'),
                'play' => $this->finalize($lanes['play'], 'P√'),
                'px' => $this->finalize($lanes['px'], 'Px'),
            ],
        ];
    }

    /**
     * @return Collection<int, Twominutes4dRecord>
     */
    private function loadGradedRows(
        string $sport,
        string $team,
        string $type,
        ?int $week,
        ?string $from,
        ?string $to
    ): Collection {
        // Include discard-bucket fades (2-10 family) — Px scoops need them.
        $q = Twominutes4dRecord::query()
            ->where('sport', $sport)
            ->whereRaw('UPPER(TRIM(team)) = ?', [$team])
            ->whereNotNull('graded_at');

        if ($week !== null) {
            $q->where('sport_week', $week);
        }
        if ($from) {
            $q->whereDate('game_date', '>=', $from);
        }
        if ($to) {
            $q->whereDate('game_date', '<=', $to);
        }

        // Prefer board-type rows when type is set (ATS / OU / SU).
        $q->where(function ($inner) use ($type) {
            if ($type === 'ou') {
                $inner->where('type', 'OUATS')
                    ->orWhere('type', 'like', '%OU%');
            } elseif ($type === 'su') {
                $inner->where('type', 'SU');
            } else {
                $inner->where('type', 'ATS')
                    ->orWhere(function ($ats) {
                        $ats->where('type', 'like', '%ATS%')
                            ->where('type', 'not like', '%OU%');
                    })
                    ->orWhereNull('type')
                    ->orWhere('type', '');
            }
        });

        return $q->orderBy('game_date')->orderBy('id')->get();
    }

    private function gradeToken(Twominutes4dRecord $row, string $type): ?string
    {
        $raw = match ($type) {
            'ou' => (string) ($row->ou_grade ?? ''),
            'su' => (string) ($row->su_grade ?? ''),
            default => (string) ($row->ats_grade ?? ''),
        };
        $raw = strtoupper(trim($raw));
        if ($raw === '') {
            return null;
        }
        if (str_starts_with($raw, 'W') || $raw === 'ADW') {
            return 'W';
        }
        if (str_starts_with($raw, 'L')) {
            return 'L';
        }
        if (str_starts_with($raw, 'P') || str_starts_with($raw, 'T')) {
            return 'P';
        }
        $last = substr($raw, -1);
        if (in_array($last, ['W', 'L', 'P'], true)) {
            return $last;
        }

        return null;
    }

    private function isPlayLane(Twominutes4dRecord $row): bool
    {
        if ($this->isPxLane($row)) {
            return false;
        }
        $bucket = (string) ($row->qualify_bucket ?? '');
        if (in_array($bucket, [Twominutes4dQualifier::OVERALL, Twominutes4dQualifier::MISC], true)) {
            return true;
        }
        $streak = (string) ($row->pre_grade_streak ?? $row->streak ?? '');
        $wl = $this->qualifier->parseWl($streak);
        $w = $wl['wins'];
        $l = $wl['losses'];
        if ($w === null || $l === null) {
            return false;
        }
        if ($this->qualifier->isOverall($w, $l) || $this->qualifier->isMisc($w, $l)) {
            return true;
        }
        // Strong playdough / one-loss / two-loss (ConflictResolver pos-shape)
        if ($l <= 2 && $w >= 5 && $w >= ($l * 3)) {
            return true;
        }

        return $this->lossBands->isMrtBand($streak)
            || $this->lossBands->isOneLossBand($streak)
            || $this->lossBands->isTwoLossBand($streak);
    }

    private function isPxLane(Twominutes4dRecord $row): bool
    {
        $streak = (string) ($row->pre_grade_streak ?? $row->streak ?? '');
        $wl = $this->qualifier->parseWl($streak);
        $w = $wl['wins'];
        $l = $wl['losses'];
        if ($w === null || $l === null) {
            return false;
        }

        // Classic fade: 2-10 family (ConflictResolver neg-shape)
        return $l >= 5 && $w <= 3;
    }

    private function normalizeType(string $type): string
    {
        $t = strtolower(trim($type));
        if (in_array($t, ['ou', 'ouats'], true)) {
            return 'ou';
        }
        if ($t === 'su') {
            return 'su';
        }

        return 'ats';
    }

    /**
     * @return array{w:int,l:int,p:int,label?:string}
     */
    private function emptyRecord(?string $label = null): array
    {
        $r = ['w' => 0, 'l' => 0, 'p' => 0];
        if ($label !== null) {
            $r['label'] = $label;
        }

        return $r;
    }

    /**
     * @param  array{w:int,l:int,p:int,label?:string}  $rec
     */
    private function tally(array &$rec, string $result): void
    {
        if ($result === 'W') {
            $rec['w']++;
        } elseif ($result === 'L') {
            $rec['l']++;
        } elseif ($result === 'P') {
            $rec['p']++;
        }
    }

    /**
     * @param  array{w:int,l:int,p:int,label?:string}  $rec
     * @return array{w:int,l:int,p:int,record:string,label?:string}
     */
    private function finalize(array $rec, ?string $label = null): array
    {
        $out = [
            'w' => (int) $rec['w'],
            'l' => (int) $rec['l'],
            'p' => (int) $rec['p'],
            'record' => ((int) $rec['w']) . '-' . ((int) $rec['l']),
        ];
        if ($label !== null || isset($rec['label'])) {
            $out['label'] = $label ?? (string) $rec['label'];
        }

        return $out;
    }
}
