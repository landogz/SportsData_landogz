<?php

namespace App\Services\NflTouchdown;

use App\Services\NflHelmet\NflHelmetService;
use App\Services\ProvisionalEvents;
use App\Services\Scoreboard\ScoreboardResultGrader;
use Illuminate\Support\Facades\DB;

/**
 * Division scoreboard tiles for /nfltouchdown2026 (Plasma Phase D port from CFB).
 * Odds-page style cards (HT / FNL / ATS) in the left logo column.
 */
class NflDivisionScoreboardService
{
    // The strip is a results view (HT / FNL / ATS): it shows games that have
    // scores — finals from the trailing window plus anything live right now —
    // not future or pre-kickoff games that would render as blank cards.
    public const RECENT_DAYS_BACK = 14;

    public function __construct(
        private readonly ScoreboardResultGrader $grader,
        private readonly NflHelmetService $helmets
    ) {
    }

    /**
     * Division key => NFL team_ids (same order as board sections).
     *
     * @var array<string, list<int>>
     */
    public const DIVISION_TEAMS = [
        'nfc_east' => [3, 4, 2, 1],
        'nfc_north' => [5, 7, 6, 8],
        'nfc_south' => [11, 10, 9, 12],
        'nfc_west' => [16, 14, 13, 15],
        'afc_east' => [20, 17, 18, 19],
        'afc_north' => [22, 24, 21, 23],
        'afc_south' => [26, 25, 28, 27],
        'afc_west' => [32, 30, 31, 29],
    ];

    /**
     * @return array<string, list<list<array<string, mixed>>>>
     */
    public function chunksByDivision(string $season = '2026'): array
    {
        $out = [];

        foreach (self::DIVISION_TEAMS as $divId => $teamIds) {
            $tiles = $this->tilesForTeamIds($teamIds, $season);
            // One carousel list per division (number pager), like CFB Top 24 groups.
            $out[$divId] = $tiles === [] ? [] : [$tiles];
        }

        return $out;
    }

    /**
     * @param  list<int>  $teamIds
     * @return list<array<string, mixed>>
     */
    private function tilesForTeamIds(array $teamIds, string $season): array
    {
        if ($teamIds === []) {
            return [];
        }

        $activeDate = $this->activeGameDate();

        $rows = DB::table('upcoming_events as ue1')
            ->leftJoin('upcoming_events as ue2', function ($join) {
                $join->on('ue1.event_id', '=', 'ue2.event_id')
                    ->whereColumn('ue1.team_id', '!=', 'ue2.team_id');
            })
            ->leftJoin('scores', 'scores.event_id', '=', 'ue1.event_id')
            ->leftJoin('teams as t_self', 't_self.team_id', '=', 'ue1.team_id')
            ->leftJoin('teams as t_foe', 't_foe.team_id', '=', 'ue2.team_id')
            ->leftJoin('odds as o_self', function ($join) {
                $join->on('o_self.event_id', '=', 'ue1.event_id')
                    ->on('o_self.team_id', '=', 'ue1.team_id');
            })
            ->leftJoin('odds as o_foe', function ($join) {
                $join->on('o_foe.event_id', '=', 'ue1.event_id')
                    ->on('o_foe.team_id', '=', 'ue2.team_id');
            })
            ->whereIn('ue1.team_id', $teamIds)
            ->where('ue1.season', $season)
            ->whereNull('ue1.game_type') // hide NFLx preseason from the 2026 page
            ->whereRaw(ProvisionalEvents::notSupersededSql('ue1'))
            ->whereRaw(ProvisionalEvents::dedupedSql('ue1'))
            ->whereRaw(ProvisionalEvents::inSeasonSql(1, 'ue1'))
            ->select([
                'ue1.event_id',
                'ue1.team_id',
                'ue1.team_name as self_name',
                'ue1.game_date',
                'ue1.su',
                'ue1.pf_pa',
                'ue1.line',
                'ue1.ou',
                DB::raw('COALESCE(ue2.team_name, "TBD") as foe_name'),
                'ue2.team_id as foe_id',
                'scores.away_score',
                'scores.home_score',
                'scores.period as score_period',
                'scores.away_rot',
                'scores.home_rot',
                'scores.period_summary',
                DB::raw('COALESCE(o_self.rot, scores.away_rot, scores.home_rot, "") as self_rot'),
                DB::raw('COALESCE(o_foe.rot, "") as foe_rot'),
                DB::raw('COALESCE(scores.away_rot, "") as score_away_rot'),
                DB::raw('COALESCE(scores.home_rot, "") as score_home_rot'),
                DB::raw('COALESCE(o_self.time_input, "") as time_input'),
                DB::raw('t_self.team_abbreviation as self_abbr'),
                DB::raw('t_foe.team_abbreviation as foe_abbr'),
                DB::raw('t_self.logo as self_logo'),
                DB::raw('t_foe.logo as foe_logo'),
            ])
            ->orderBy('ue1.game_date', 'asc')
            ->get();

        $seen = [];
        $tiles = [];

        foreach ($rows as $r) {
            $eventId = (string) ($r->event_id ?? '');
            if ($eventId === '' || isset($seen[$eventId])) {
                continue;
            }

            $selfName = $this->formatTeamName((string) ($r->self_name ?? ''));
            $foeName = $this->formatTeamName((string) ($r->foe_name ?? 'TBD'));
            $rawSelf = trim((string) ($r->self_name ?? ''));
            $isHome = str_starts_with($rawSelf, '@ ')
                || (bool) preg_match('/^H\d*\s+/i', $rawSelf);

            $homeName = $isHome ? $selfName : $foeName;
            $awayName = $isHome ? $foeName : $selfName;
            $homeAbbr = $this->normalizeAbbr(
                $isHome ? (string) ($r->self_abbr ?? '') : (string) ($r->foe_abbr ?? ''),
                $homeName
            );
            $awayAbbr = $this->normalizeAbbr(
                $isHome ? (string) ($r->foe_abbr ?? '') : (string) ($r->self_abbr ?? ''),
                $awayName
            );
            $homeLogo = $isHome ? (string) ($r->self_logo ?? '') : (string) ($r->foe_logo ?? '');
            $awayLogo = $isHome ? (string) ($r->foe_logo ?? '') : (string) ($r->self_logo ?? '');
            $selfId = isset($r->team_id) ? (int) $r->team_id : null;
            $foeId = isset($r->foe_id) ? (int) $r->foe_id : null;
            $homeId = $isHome ? $selfId : $foeId;
            $awayId = $isHome ? $foeId : $selfId;
            $homeHelmet = $this->helmets->pathForOddsTeam($homeId, $homeName, $homeAbbr);
            $awayHelmet = $this->helmets->pathForOddsTeam($awayId, $awayName, $awayAbbr);
            if ($homeHelmet !== null) {
                $homeLogo = $homeHelmet;
            }
            if ($awayHelmet !== null) {
                $awayLogo = $awayHelmet;
            }

            $awayRot = trim((string) ($r->score_away_rot ?? $r->away_rot ?? ''));
            $homeRot = trim((string) ($r->score_home_rot ?? $r->home_rot ?? ''));
            $selfRot = trim((string) ($r->self_rot ?? ''));
            $foeRot = trim((string) ($r->foe_rot ?? ''));
            if ($isHome) {
                $homeRot = $homeRot !== '' ? $homeRot : $selfRot;
                $awayRot = $awayRot !== '' ? $awayRot : $foeRot;
            } else {
                $awayRot = $awayRot !== '' ? $awayRot : $selfRot;
                $homeRot = $homeRot !== '' ? $homeRot : $foeRot;
            }
            if ($awayRot === '' && $homeRot === '' && $selfRot !== '') {
                if ($isHome) {
                    $homeRot = $selfRot;
                } else {
                    $awayRot = $selfRot;
                }
            }
            if ($foeRot !== '') {
                if ($isHome && $awayRot === '') {
                    $awayRot = $foeRot;
                } elseif (! $isHome && $homeRot === '') {
                    $homeRot = $foeRot;
                }
            }

            $gameDate = '';
            $displayDate = '';
            $dayName = '';
            $kickoff = trim((string) ($r->time_input ?? ''));
            if (! empty($r->game_date)) {
                try {
                    $dt = \Carbon\Carbon::parse($r->game_date, 'America/New_York');
                    $gameDate = $dt->format('Y-m-d');
                    $displayDate = $dt->format('m/d');
                    $dayName = $dt->format('l');
                    if ($kickoff === '') {
                        $kickoff = $dt->format('g:i A T');
                    }
                } catch (\Throwable $e) {
                    $gameDate = substr((string) $r->game_date, 0, 10);
                    $displayDate = $gameDate;
                }
            }

            $awayScore = $this->cleanScore($r->away_score ?? null);
            $homeScore = $this->cleanScore($r->home_score ?? null);
            // Fallback for graded finals whose box score never linked from the
            // scores table: the final still lives in ue.pf_pa (self PF-PA), so
            // derive the FNL from it instead of dropping the game as blank.
            if ($awayScore === '' && $homeScore === '' && trim((string) ($r->su ?? '')) !== '') {
                [$pf, $pa] = $this->splitPfPa((string) ($r->pf_pa ?? ''));
                if ($pf !== '' || $pa !== '') {
                    $homeScore = $isHome ? $pf : $pa;
                    $awayScore = $isHome ? $pa : $pf;
                }
            }
            $period = trim((string) ($r->score_period ?? ''));
            $hasScore = $awayScore !== '' || $homeScore !== '';
            // A graded game (su set) with a score is final even when the box
            // score carries no FINAL period — e.g. the pf_pa-derived fallback.
            $suSet = trim((string) ($r->su ?? '')) !== '';
            $isFinal = strcasecmp($period, 'FINAL') === 0 || ($suSet && $hasScore);
            $isLive = $hasScore && ! $isFinal;

            $ht = $this->halfScores((string) ($r->period_summary ?? ''));
            $awayHt = $ht['away'];
            $homeHt = $ht['home'];

            $status = 'upcoming';
            if ($isFinal || (trim((string) ($r->su ?? '')) !== '' && ! $isLive)) {
                $status = 'final';
            } elseif ($isLive) {
                $status = 'live';
            } elseif ($gameDate !== '' && $gameDate === $activeDate) {
                $status = 'gameday';
            }

            $line = trim((string) ($r->line ?? ''));
            $ou = trim((string) ($r->ou ?? ''));
            $ouNum = $this->extractOuNumber($ou);
            $badge = $this->statusBadge($status, $period);
            $graded = $this->grader->grade(
                $awayScore,
                $homeScore,
                $line,
                $ou,
                $ouNum,
                $status,
                trim((string) ($r->su ?? '')),
                $isHome
            );

            $seen[$eventId] = true;
            $tiles[] = [
                'event_id' => $eventId,
                'away' => $awayName !== '' ? $awayName : 'TBD',
                'home' => $homeName !== '' ? $homeName : 'TBD',
                'away_abbr' => $awayAbbr,
                'home_abbr' => $homeAbbr,
                'away_logo' => $awayLogo,
                'home_logo' => $homeLogo,
                'away_rot' => $awayRot,
                'home_rot' => $homeRot,
                'away_score' => $awayScore,
                'home_score' => $homeScore,
                'away_ht' => $awayHt,
                'home_ht' => $homeHt,
                'line' => $line,
                'ou' => $ou,
                'ou_number' => $ouNum,
                'su_side' => $graded['su_side'],
                'ats_side' => $graded['ats_side'],
                'ou_result' => $graded['ou_result'],
                'status' => $status,
                'badge' => $badge,
                'period' => $period !== '' ? $period : ($status === 'final' ? 'FINAL' : ''),
                'date' => $displayDate,
                'day' => $dayName,
                'kickoff' => $kickoff,
                'game_date' => $gameDate,
            ];
        }

        $tiles = $this->recentTiles($tiles);

        usort($tiles, static function (array $a, array $b): int {
            $rank = static function (array $t): int {
                return match ($t['status']) {
                    'live' => 0,
                    'gameday' => 1,
                    'final' => 2,
                    default => 3,
                };
            };
            $cmp = $rank($a) <=> $rank($b);
            if ($cmp !== 0) {
                return $cmp;
            }

            return strcmp((string) ($a['game_date'] ?? ''), (string) ($b['game_date'] ?? ''));
        });

        return $tiles;
    }

    /**
     * Keep only games that actually have scores: anything live right now, and
     * finals from the trailing window. Upcoming and pre-kickoff (gameday, no
     * score yet) tiles are dropped so the results strip never shows a blank
     * card, and the pager stays on the latest ~2 weeks of finals.
     *
     * @param  list<array<string, mixed>>  $tiles
     * @return list<array<string, mixed>>
     */
    private function recentTiles(array $tiles): array
    {
        $from = \Carbon\Carbon::parse($this->activeGameDate(), 'America/New_York')
            ->subDays(self::RECENT_DAYS_BACK)->toDateString();

        return array_values(array_filter($tiles, static function (array $t) use ($from): bool {
            $status = $t['status'] ?? '';
            if ($status === 'live') {
                return true;              // in progress now — has a score
            }
            if ($status !== 'final') {
                return false;             // upcoming / pre-kickoff — no score yet
            }
            // Some finals carry only a winner (su) with no box score; those
            // would still render as blank cards, so require an actual score.
            $hasScore = (string) ($t['away_score'] ?? '') !== '' || (string) ($t['home_score'] ?? '') !== '';
            if (! $hasScore) {
                return false;
            }
            $d = (string) ($t['game_date'] ?? '');

            return $d === '' || $d >= $from;   // finals within the last ~2 weeks
        }));
    }

    /**
     * @return array{away: string, home: string}
     */
    private function halfScores(string $periodSummaryJson): array
    {
        $empty = ['away' => '', 'home' => ''];
        if ($periodSummaryJson === '') {
            return $empty;
        }
        $periods = json_decode($periodSummaryJson, true);
        if (! is_array($periods) || $periods === []) {
            return $empty;
        }

        $away = 0;
        $home = 0;
        $found = false;
        $namedHalf = 0;
        foreach ($periods as $p) {
            if (! is_array($p)) {
                continue;
            }
            $name = strtoupper(trim((string) ($p['name'] ?? $p['period'] ?? '')));
            $isHalf = $name === 'HT' || $name === '1H' || $name === '1ST H'
                || $name === '1ST' || $name === 'Q1' || $name === 'Q2'
                || str_contains($name, '1ST') || str_contains($name, '2ND');
            if (! $isHalf) {
                continue;
            }
            $a = $p['away_score'] ?? $p['away'] ?? null;
            $h = $p['home_score'] ?? $p['home'] ?? null;
            if (is_numeric($a) || is_numeric($h)) {
                $away += (int) $a;
                $home += (int) $h;
                $found = true;
                $namedHalf++;
            }
            if ($namedHalf >= 2) {
                break;
            }
        }

        if (! $found) {
            $away = 0;
            $home = 0;
            foreach (array_slice($periods, 0, 2) as $p) {
                if (! is_array($p)) {
                    continue;
                }
                $a = $p['away_score'] ?? $p['away'] ?? null;
                $h = $p['home_score'] ?? $p['home'] ?? null;
                if (is_numeric($a) || is_numeric($h)) {
                    $away += (int) $a;
                    $home += (int) $h;
                    $found = true;
                }
            }
        }

        return $found
            ? ['away' => (string) $away, 'home' => (string) $home]
            : $empty;
    }

    private function extractOuNumber(string $ou): string
    {
        if (preg_match('/(\d+(?:\.\d+)?)/', $ou, $m)) {
            return $m[1];
        }

        return '';
    }

    private function cleanScore($v): string
    {
        $v = trim((string) ($v ?? ''));
        if ($v === '' || strcasecmp($v, 'N/A') === 0) {
            return '';
        }

        return $v;
    }

    /**
     * Split a "PF-PA" string (e.g. "29-22") into [pf, pa], both digit strings
     * or '' when the value isn't a clean two-number score.
     *
     * @return array{0: string, 1: string}
     */
    private function splitPfPa(string $s): array
    {
        $s = trim($s);
        if ($s === '' || ! str_contains($s, '-')) {
            return ['', ''];
        }
        [$pf, $pa] = array_pad(explode('-', $s, 2), 2, '');
        $pf = trim($pf);
        $pa = trim($pa);

        return [ctype_digit($pf) ? $pf : '', ctype_digit($pa) ? $pa : ''];
    }

    private function activeGameDate(): string
    {
        $ny = now('America/New_York');

        return $ny->hour < 2
            ? $ny->copy()->subDay()->toDateString()
            : $ny->toDateString();
    }

    private function cleanTeamLabel(string $name): string
    {
        $name = trim($name);
        if (str_starts_with($name, '@ ')) {
            $name = trim(substr($name, 2));
        }
        $name = preg_replace('/^[HA]\d*\s+/i', '', $name) ?? $name;

        return trim($name) !== '' ? trim($name) : 'TBD';
    }

    private function formatTeamName(string $name): string
    {
        $name = $this->cleanTeamLabel($name);
        if ($name === 'TBD') {
            return $name;
        }

        $name = preg_replace('/[\x{00B7}\x{2022}\x{2023}\x{2219}\x{25CF}\x{25E6}\x{FF0E}•·.]+$/u', '', $name) ?? $name;
        $name = trim($name);
        if ($name === '') {
            return 'TBD';
        }

        $titled = mb_convert_case(mb_strtolower($name, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');

        return preg_replace_callback(
            '/\b(Of|And|The|At)\b/',
            static fn (array $m): string => strtolower($m[1]),
            $titled
        ) ?? $titled;
    }

    private function normalizeAbbr(string $abbr, string $teamName): string
    {
        $abbr = strtoupper(trim($abbr));
        if ($abbr !== '') {
            return $abbr;
        }

        $parts = preg_split('/\s+/', $teamName) ?: [];
        if (count($parts) >= 2) {
            return strtoupper(substr($parts[0], 0, 1).substr($parts[1], 0, 2));
        }

        return strtoupper(substr($teamName, 0, 3));
    }

    private function statusBadge(string $status, string $period): string
    {
        $p = strtoupper(trim($period));
        if ($status === 'final' || $p === 'FINAL' || str_contains($p, 'FINAL')) {
            return 'FINAL';
        }
        if ($status !== 'live') {
            return '';
        }

        if (
            $p === 'HT'
            || $p === 'HALF'
            || $p === '1H'
            || $p === '1ST'
            || str_contains($p, 'HALF')
            || str_contains($p, 'HALFTIME')
        ) {
            return 'HALF';
        }

        return 'LIVE';
    }
}
