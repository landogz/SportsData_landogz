<?php

namespace App\Services\Twominutes4d;

/**
 * Marc Week-2 RAW conflict / $Smart placement for Matrix boards.
 *
 * Placements: smart | conflict | nullified | two_point | schizo | marquee | hidden_fold
 */
class Twominutes4dConflictResolver
{
    public const SMART = 'smart';
    public const CONFLICT = 'conflict';
    public const NULLIFIED = 'nullified';
    public const TWO_POINT = 'two_point';
    public const SCHIZO = 'schizo';
    public const MARQUEE = 'marquee';
    public const HIDDEN_FOLD = 'hidden_fold';

    public function __construct(
        private Twominutes4dQualifier $qualifier,
        private Twominutes4dLossBands $lossBands
    ) {}

    /**
     * @param  list<array<string, mixed>|object>  $rows
     * @return array{
     *   by_uuid: array<string, array<string, mixed>>,
     *   by_team: array<string, array<string, mixed>>,
     *   games: list<array<string, mixed>>
     * }
     */
    public function resolve(array $rows): array
    {
        $normalized = [];
        foreach ($rows as $row) {
            $n = $this->normalizeRow($row);
            if ($n['team'] === '' || $n['uuid'] === '') {
                continue;
            }
            if (! $this->lossBands->rowVisibleOnBoard($n['streak'], $n['bucket'])) {
                continue;
            }
            $normalized[] = $n;
        }

        $byTeam = [];
        foreach ($normalized as $row) {
            $byTeam[$row['team']][] = $row;
        }

        $teamMeta = [];
        foreach ($byTeam as $team => $list) {
            $teamMeta[$team] = ['agg' => ['rot' => (int) ($list[0]['rot'] ?? 0)]];
        }
        $pairs = $this->pairTeams(array_keys($byTeam), $teamMeta);

        $byUuid = [];
        $byTeamTag = [];
        $gamesOut = [];

        foreach ($pairs as $pair) {
            $a = strtoupper((string) $pair[0]);
            $b = strtoupper((string) $pair[1]);
            $rowsA = $byTeam[$a] ?? [];
            $rowsB = $byTeam[$b] ?? [];
            $game = $this->resolveGame($a, $rowsA, $b, $rowsB);
            $gamesOut[] = $game;

            foreach ($game['row_tags'] as $uuid => $tag) {
                $byUuid[$uuid] = $tag;
            }
            $byTeamTag[$a] = $game['team_tags'][$a] ?? ['placement' => self::SMART];
            $byTeamTag[$b] = $game['team_tags'][$b] ?? ['placement' => self::SMART];
        }

        // Unpaired teams (bye / missing rot mate)
        foreach ($byTeam as $team => $list) {
            if (isset($byTeamTag[$team])) {
                continue;
            }
            $solo = $this->resolveSolo($team, $list);
            foreach ($solo['row_tags'] as $uuid => $tag) {
                $byUuid[$uuid] = $tag;
            }
            $byTeamTag[$team] = $solo['team_tag'];
            $gamesOut[] = $solo['game'];
        }

        return [
            'by_uuid' => $byUuid,
            'by_team' => $byTeamTag,
            'games' => $gamesOut,
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $rowsA
     * @param  list<array<string, mixed>>  $rowsB
     * @return array<string, mixed>
     */
    private function resolveGame(string $teamA, array $rowsA, string $teamB, array $rowsB): array
    {
        $sigA = $this->teamSignal($rowsA);
        $sigB = $this->teamSignal($rowsB);

        $rowTags = [];
        $teamTags = [
            $teamA => ['placement' => self::SMART, 'role' => 'play_on', 'foe' => $teamB],
            $teamB => ['placement' => self::SMART, 'role' => 'play_on', 'foe' => $teamA],
        ];

        // Schizo first (same-team pos+neg)
        foreach ([$teamA => $sigA, $teamB => $sigB] as $team => $sig) {
            if ($sig['schizo']) {
                $teamTags[$team]['placement'] = self::SCHIZO;
                foreach (($team === $teamA ? $rowsA : $rowsB) as $row) {
                    $rowTags[$row['uuid']] = $this->tag(self::SCHIZO, $row, true);
                }
            }
        }

        $bothSmart = $sigA['has_overall'] && $sigB['has_overall'];
        $bothGood = $sigA['has_pos'] && $sigB['has_pos'];
        $elevated = $sigA['is_top24'] || $sigA['is_tv'] || $sigB['is_top24'] || $sigB['is_tv'];

        if (($bothSmart || $bothGood) && ! $sigA['schizo'] && ! $sigB['schizo']) {
            // Dual-good / dual-Smart → Conflict (esp. Top24/TV)
            foreach ([$teamA => $rowsA, $teamB => $rowsB] as $team => $list) {
                $teamTags[$team]['placement'] = self::CONFLICT;
                foreach ($list as $row) {
                    if (! isset($rowTags[$row['uuid']])) {
                        $rowTags[$row['uuid']] = $this->tag(self::CONFLICT, $row, $elevated);
                    }
                }
            }
        } else {
            // Smart nullifies foe misc 9-x
            if ($sigA['has_overall'] && $sigB['has_misc_only'] && ! $sigB['schizo']) {
                $teamTags[$teamA]['placement'] = self::SMART;
                $teamTags[$teamB]['placement'] = self::NULLIFIED;
                foreach ($rowsA as $row) {
                    $rowTags[$row['uuid']] = $rowTags[$row['uuid']] ?? $this->tag(self::SMART, $row, false);
                }
                foreach ($rowsB as $row) {
                    if ($row['bucket'] === Twominutes4dQualifier::MISC || $this->isMiscShape($row)) {
                        $rowTags[$row['uuid']] = $this->tag(self::NULLIFIED, $row, false);
                    }
                }
            } elseif ($sigB['has_overall'] && $sigA['has_misc_only'] && ! $sigA['schizo']) {
                $teamTags[$teamB]['placement'] = self::SMART;
                $teamTags[$teamA]['placement'] = self::NULLIFIED;
                foreach ($rowsB as $row) {
                    $rowTags[$row['uuid']] = $rowTags[$row['uuid']] ?? $this->tag(self::SMART, $row, false);
                }
                foreach ($rowsA as $row) {
                    if ($row['bucket'] === Twominutes4dQualifier::MISC || $this->isMiscShape($row)) {
                        $rowTags[$row['uuid']] = $this->tag(self::NULLIFIED, $row, false);
                    }
                }
            }
        }

        // 2-point: Play-on pos vs foe fade (neg / 2-10 shape), or OU same-direction
        $ouSame = $this->ouSameDirection($rowsA, $rowsB);
        $twoPoint =
            $ouSame
            || ($sigA['has_pos'] && $sigB['has_neg'] && ! $bothSmart)
            || ($sigB['has_pos'] && $sigA['has_neg'] && ! $bothSmart);

        if ($twoPoint && ($teamTags[$teamA]['placement'] ?? '') !== self::SCHIZO
            && ($teamTags[$teamB]['placement'] ?? '') !== self::SCHIZO
            && ($teamTags[$teamA]['placement'] ?? '') !== self::CONFLICT
        ) {
            if ($sigA['has_pos'] && $sigB['has_neg']) {
                $teamTags[$teamA]['placement'] = self::TWO_POINT;
                $teamTags[$teamA]['role'] = 'play_on';
                $teamTags[$teamB]['placement'] = self::TWO_POINT;
                $teamTags[$teamB]['role'] = 'px';
            } elseif ($sigB['has_pos'] && $sigA['has_neg']) {
                $teamTags[$teamB]['placement'] = self::TWO_POINT;
                $teamTags[$teamB]['role'] = 'play_on';
                $teamTags[$teamA]['placement'] = self::TWO_POINT;
                $teamTags[$teamA]['role'] = 'px';
            } elseif ($ouSame) {
                $teamTags[$teamA]['placement'] = self::TWO_POINT;
                $teamTags[$teamB]['placement'] = self::TWO_POINT;
                $teamTags[$teamA]['role'] = 'play_on';
                $teamTags[$teamB]['role'] = 'play_on';
            }
            foreach (array_merge($rowsA, $rowsB) as $row) {
                if (! isset($rowTags[$row['uuid']]) || in_array($rowTags[$row['uuid']]['placement'], [self::SMART, self::TWO_POINT], true)) {
                    $rowTags[$row['uuid']] = $this->tag(self::TWO_POINT, $row, false);
                }
            }
        }

        // Marquee + fold per team
        foreach ([$teamA => $rowsA, $teamB => $rowsB] as $team => $list) {
            if (($teamTags[$team]['placement'] ?? '') === self::NULLIFIED) {
                continue;
            }
            $this->applyMarquee($list, $rowTags);
        }

        return [
            'team_a' => $teamA,
            'team_b' => $teamB,
            'team_tags' => $teamTags,
            'row_tags' => $rowTags,
            'elevated' => $elevated,
            'ou_same_direction' => $ouSame,
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $list
     * @return array{team_tag:array<string,mixed>,row_tags:array<string,array>,game:array}
     */
    private function resolveSolo(string $team, array $list): array
    {
        $sig = $this->teamSignal($list);
        $placement = $sig['schizo'] ? self::SCHIZO : ($sig['has_overall'] || $sig['has_neg'] ? self::SMART : self::SMART);
        $rowTags = [];
        foreach ($list as $row) {
            $rowTags[$row['uuid']] = $this->tag($placement, $row, false);
        }
        $this->applyMarquee($list, $rowTags);

        return [
            'team_tag' => ['placement' => $placement, 'role' => 'play_on', 'foe' => null],
            'row_tags' => $rowTags,
            'game' => [
                'team_a' => $team,
                'team_b' => null,
                'team_tags' => [$team => ['placement' => $placement, 'role' => 'play_on', 'foe' => null]],
                'row_tags' => $rowTags,
                'elevated' => $sig['is_top24'] || $sig['is_tv'],
                'ou_same_direction' => false,
            ],
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $list
     * @param  array<string, array<string, mixed>>  $rowTags
     */
    private function applyMarquee(array $list, array &$rowTags): void
    {
        if ($list === []) {
            return;
        }
        $bestUuid = null;
        $bestScore = -1;
        foreach ($list as $row) {
            $placement = $rowTags[$row['uuid']]['placement'] ?? self::SMART;
            if (in_array($placement, [self::NULLIFIED, self::SCHIZO], true)) {
                continue;
            }
            $score = $this->marqueeScore($row);
            if ($score > $bestScore) {
                $bestScore = $score;
                $bestUuid = $row['uuid'];
            }
        }
        if ($bestUuid === null) {
            return;
        }
        foreach ($list as $row) {
            $placement = $rowTags[$row['uuid']]['placement'] ?? self::SMART;
            if (in_array($placement, [self::NULLIFIED, self::SCHIZO, self::CONFLICT], true)) {
                continue;
            }
            if ($row['uuid'] === $bestUuid) {
                $rowTags[$row['uuid']]['placement'] = self::MARQUEE;
                $rowTags[$row['uuid']]['is_marquee'] = true;
            } else {
                $rowTags[$row['uuid']]['placement'] = self::HIDDEN_FOLD;
                $rowTags[$row['uuid']]['is_marquee'] = false;
                $rowTags[$row['uuid']]['fold'] = true;
            }
        }
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     * @return array{has_overall:bool,has_misc_only:bool,has_pos:bool,has_neg:bool,schizo:bool,is_top24:bool,is_tv:bool}
     */
    private function teamSignal(array $rows): array
    {
        $hasOverall = false;
        $hasMisc = false;
        $hasOther = false;
        $hasPos = false;
        $hasNeg = false;
        $isTop24 = false;
        $isTv = false;

        foreach ($rows as $row) {
            if ($row['is_top24']) {
                $isTop24 = true;
            }
            if ($row['is_tv']) {
                $isTv = true;
            }
            if ($row['bucket'] === Twominutes4dQualifier::OVERALL || $this->isOverallShape($row)) {
                $hasOverall = true;
                $hasPos = true;
            } elseif ($row['bucket'] === Twominutes4dQualifier::MISC || $this->isMiscShape($row)) {
                $hasMisc = true;
                $hasPos = true;
            } else {
                $hasOther = true;
            }
            if ($this->isNegShape($row)) {
                $hasNeg = true;
            }
            if ($this->isPosShape($row)) {
                $hasPos = true;
            }
        }

        return [
            'has_overall' => $hasOverall,
            'has_misc_only' => $hasMisc && ! $hasOverall,
            'has_pos' => $hasPos,
            'has_neg' => $hasNeg,
            'schizo' => $hasPos && $hasNeg && ($hasOverall || $hasMisc || $hasOther),
            'is_top24' => $isTop24,
            'is_tv' => $isTv,
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $rowsA
     * @param  list<array<string, mixed>>  $rowsB
     */
    private function ouSameDirection(array $rowsA, array $rowsB): bool
    {
        $dirA = $this->ouFadeDirection($rowsA);
        $dirB = $this->ouFadeDirection($rowsB);

        return $dirA !== null && $dirA === $dirB;
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     * @return 'under'|'over'|null
     */
    private function ouFadeDirection(array $rows): ?string
    {
        foreach ($rows as $row) {
            if ($row['type_key'] !== 'ou') {
                continue;
            }
            if ($this->isNegShape($row)) {
                // 2-10 style on OU = totals fading Under in Marc's Week 2 walkthrough
                return 'under';
            }
        }

        return null;
    }

    private function isOverallShape(array $row): bool
    {
        return $this->qualifier->isOverall($row['wins'], $row['losses']);
    }

    private function isMiscShape(array $row): bool
    {
        return $this->qualifier->isMisc($row['wins'], $row['losses']);
    }

    private function isPosShape(array $row): bool
    {
        if ($this->isOverallShape($row) || $this->isMiscShape($row)) {
            return true;
        }
        $w = $row['wins'];
        $l = $row['losses'];
        if ($w === null || $l === null) {
            return false;
        }
        // Strong playdough / one-loss / two-loss play side
        if ($l <= 2 && $w >= 5 && $w >= ($l * 3)) {
            return true;
        }

        return $this->lossBands->isMrtBand($row['streak'])
            || $this->lossBands->isOneLossBand($row['streak'])
            || $this->lossBands->isTwoLossBand($row['streak']);
    }

    private function isNegShape(array $row): bool
    {
        $w = $row['wins'];
        $l = $row['losses'];
        if ($w === null || $l === null) {
            return false;
        }
        // Classic fade: 2-10 family (losses dominate)
        return $l >= 5 && $w <= 3;
    }

    private function marqueeScore(array $row): int
    {
        $w = (int) ($row['wins'] ?? 0);
        $l = (int) ($row['losses'] ?? 0);
        $score = ($w * 10) - ($l * 3);
        if ($row['bucket'] === Twominutes4dQualifier::OVERALL) {
            $score += 50;
        }
        if ($this->lossBands->isTwoLossBand($row['streak']) && $w >= 15) {
            $score += 40; // Marc Notre Dame 17-2 marquee
        }

        return $score;
    }

    /**
     * @return array<string, mixed>
     */
    private function tag(string $placement, array $row, bool $elevated): array
    {
        return [
            'placement' => $placement,
            'uuid' => $row['uuid'],
            'team' => $row['team'],
            'elevated' => $elevated,
            'is_marquee' => $placement === self::MARQUEE,
            'fold' => $placement === self::HIDDEN_FOLD,
        ];
    }

    /**
     * @param  array<string, mixed>|object  $row
     * @return array<string, mixed>
     */
    private function normalizeRow(array|object $row): array
    {
        $get = static function ($row, string $key, mixed $default = null) {
            if (is_array($row)) {
                return $row[$key] ?? $default;
            }

            return $row->{$key} ?? $default;
        };

        $streak = trim((string) ($get($row, 'streak') ?? ''));
        $wl = $this->qualifier->parseWl($streak);
        $bucket = trim((string) ($get($row, 'qualify_bucket') ?? ''));
        if ($bucket === '') {
            $bucket = $this->qualifier->bucket($wl['wins'], $wl['losses']);
        }
        $type = strtoupper(trim((string) ($get($row, 'type') ?? '')));
        $typeKey = 'ats';
        if ($type === 'OUATS' || (str_contains($type, 'OU') && $type !== 'ATS')) {
            $typeKey = 'ou';
        } elseif ($type === 'SU') {
            $typeKey = 'su';
        }

        return [
            'uuid' => (string) ($get($row, 'uuid') ?? ''),
            'team' => strtoupper(trim((string) ($get($row, 'team') ?? ''))),
            'rot' => (int) ($get($row, 'rot') ?? 0),
            'streak' => $streak,
            'wins' => $wl['wins'],
            'losses' => $wl['losses'],
            'bucket' => $bucket,
            'type' => $type,
            'type_key' => $typeKey,
            'role' => trim((string) ($get($row, 'role') ?? '')),
            'is_top24' => (bool) ($get($row, 'is_top24') ?? false),
            'is_tv' => (bool) ($get($row, 'is_national_tv') ?? false),
            'pct' => $get($row, 'pct'),
        ];
    }

    /**
     * @param  list<string>  $teams
     * @param  array<string, array{agg:array{rot:int}}>  $teamMeta
     * @return list<array{0:string,1:string}>
     */
    private function pairTeams(array $teams, array $teamMeta): array
    {
        $byRot = [];
        foreach ($teams as $team) {
            $rot = (int) ($teamMeta[$team]['agg']['rot'] ?? 0);
            if ($rot > 0) {
                $byRot[$rot] = $team;
            }
        }

        $pairs = [];
        $used = [];
        ksort($byRot);
        $rots = array_keys($byRot);
        for ($i = 0; $i < count($rots) - 1; $i++) {
            $a = $rots[$i];
            $b = $rots[$i + 1];
            if (isset($used[$a]) || isset($used[$b])) {
                continue;
            }
            if ($b === $a + 1) {
                $pairs[] = [$byRot[$a], $byRot[$b]];
                $used[$a] = true;
                $used[$b] = true;
                $i++;
            }
        }

        return $pairs;
    }
}
