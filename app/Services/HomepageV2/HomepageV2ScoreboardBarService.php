<?php

namespace App\Services\HomepageV2;

use App\Services\CfbPlayoffs2026\CfbConferenceScoreboardService;
use App\Services\NflTouchdown\NflDivisionScoreboardService;

/**
 * Featured CFB / NFL scoreboard tiles for homepage_v2 LIVE bar.
 */
class HomepageV2ScoreboardBarService
{
    /** Cap high enough for a peeking 4th card on wide desktops; UI stretches when ≤3. */
    public const LIMIT = 5;

    public function __construct(
        private readonly CfbConferenceScoreboardService $cfb,
        private readonly NflDivisionScoreboardService $nfl
    ) {
    }

    /**
     * @return array{cfb: list<array<string, mixed>>, nfl: list<array<string, mixed>>}
     */
    public function featured(string $season = '2026'): array
    {
        return [
            'cfb' => $this->pick($this->cfb->chunksByConference($season)),
            'nfl' => $this->pick($this->nfl->chunksByDivision($season)),
        ];
    }

    /**
     * Flatten chunked boards → unique events → finals-first → limit.
     *
     * @param  array<string, list<list<array<string, mixed>>>>  $chunksByGroup
     * @return list<array<string, mixed>>
     */
    private function pick(array $chunksByGroup): array
    {
        $byEvent = [];

        foreach ($chunksByGroup as $chunks) {
            if (! is_array($chunks)) {
                continue;
            }
            foreach ($chunks as $chunk) {
                if (! is_array($chunk)) {
                    continue;
                }
                foreach ($chunk as $tile) {
                    if (! is_array($tile)) {
                        continue;
                    }
                    $eventId = (string) ($tile['event_id'] ?? '');
                    $key = $eventId !== ''
                        ? $eventId
                        : md5(json_encode([
                            $tile['away'] ?? '',
                            $tile['home'] ?? '',
                            $tile['date'] ?? '',
                            $tile['kickoff'] ?? '',
                        ]));
                    if (isset($byEvent[$key])) {
                        continue;
                    }
                    $byEvent[$key] = $tile;
                }
            }
        }

        $tiles = array_values($byEvent);
        usort($tiles, static function (array $a, array $b): int {
            $rank = static function (array $t): int {
                return match ((string) ($t['status'] ?? 'upcoming')) {
                    'final' => 0,
                    'live' => 1,
                    'gameday' => 2,
                    default => 3,
                };
            };
            $ra = $rank($a);
            $rb = $rank($b);
            if ($ra !== $rb) {
                return $ra <=> $rb;
            }

            return strcmp((string) ($b['game_date'] ?? $b['date'] ?? ''), (string) ($a['game_date'] ?? $a['date'] ?? ''));
        });

        return array_slice($tiles, 0, self::LIMIT);
    }
}
