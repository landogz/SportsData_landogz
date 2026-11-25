<?php

namespace App\Services;

use App\Repositories\NbaMarcFeedRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class NbaScheduledResultsService
{
    public function __construct(private NbaMarcFeedRepository $repo)
    {
    }

    /**
     * Attach SU / line / OU to nba4s.scheduled_games from odds + scores.
     * Prefetch once; write a row only when JSON actually changes.
     *
     * @return array{graded:int,unchanged:int,skipped:int,teams:int}
     */
    public function fill(?int $days = 21): array
    {
        $counts = ['graded' => 0, 'unchanged' => 0, 'skipped' => 0, 'teams' => 0];
        $rows = $this->repo->nba4TodayByTeamPk();
        if ($rows === []) {
            return $counts;
        }

        $teamPks = array_map('intval', array_keys($rows));
        $teams = DB::table('teams')->whereIn('id', $teamPks)->get()->keyBy('id');
        $oddsIds = [];
        foreach ($teams as $t) {
            if (! empty($t->team_id)) {
                $oddsIds[] = (int) $t->team_id;
            }
        }

        $from = Carbon::now()->subDays(max(1, $days ?? 21))->startOfDay();
        $to = Carbon::now()->addDays(2)->endOfDay();

        $oddsByKey = $this->prefetchOdds($oddsIds, $from, $to);

        foreach ($rows as $pk => $nba4) {
            $counts['teams']++;
            $games = json_decode($nba4->scheduled_games ?? '[]', true);
            if (! is_array($games) || $games === []) {
                $counts['skipped']++;
                continue;
            }
            $selfOddsId = isset($teams[$pk]) ? (int) $teams[$pk]->team_id : 0;
            $changed = false;
            foreach ($games as $i => $game) {
                if (! is_array($game) || empty($game['date']) || empty($game['team_id'])) {
                    continue;
                }
                try {
                    $day = Carbon::parse($game['date'])->format('Y-m-d');
                } catch (\Exception $e) {
                    continue;
                }
                $foeOddsId = (int) $game['team_id'];
                $key = $selfOddsId . ':' . $day . ':' . $foeOddsId;
                if (! isset($oddsByKey[$key])) {
                    continue;
                }
                $hit = $oddsByKey[$key];
                if ($hit['pf'] === null || $hit['pa'] === null) {
                    continue;
                }
                $merged = $this->mergeResult($game, $hit);
                if ($merged !== $game) {
                    $games[$i] = $merged;
                    $changed = true;
                    $counts['graded']++;
                }
            }
            if ($changed && $this->repo->updateScheduledGames((int) $pk, $games)) {
                continue;
            }
            $counts['unchanged']++;
        }

        return $counts;
    }

    private function prefetchOdds(array $oddsTeamIds, Carbon $from, Carbon $to): array
    {
        if ($oddsTeamIds === []) {
            return [];
        }

        $pairs = DB::table('odds as self')
            ->join('odds as foe', function ($join) {
                $join->on('self.event_id', '=', 'foe.event_id')
                    ->whereColumn('self.team_id', '!=', 'foe.team_id');
            })
            ->leftJoin('scores', 'scores.event_id', '=', 'self.event_id')
            ->whereIn('self.team_id', $oddsTeamIds)
            ->whereBetween('self.event_datetime_input', [$from->toDateTimeString(), $to->toDateTimeString()])
            ->select([
                'self.team_id as self_team_id',
                'self.event_datetime_input',
                'self.side',
                'self.game',
                'self.ov_un',
                'foe.team_id as foe_team_id',
                'scores.home_score',
                'scores.away_score',
                'scores.period',
                'scores.period_id',
            ])
            ->get();

        $out = [];
        foreach ($pairs as $row) {
            $day = Carbon::parse($row->event_datetime_input)->format('Y-m-d');
            $key = (int) $row->self_team_id . ':' . $day . ':' . (int) $row->foe_team_id;
            $side = strtoupper((string) $row->side);
            $home = $row->home_score !== null ? (int) $row->home_score : null;
            $away = $row->away_score !== null ? (int) $row->away_score : null;
            $isFinal = strtoupper((string) ($row->period ?? '')) === 'FINAL' || (int) ($row->period_id ?? -1) === 0;
            $pf = null;
            $pa = null;
            if ($isFinal && $home !== null && $away !== null) {
                if ($side === 'HOME') {
                    $pf = $home;
                    $pa = $away;
                } else {
                    $pf = $away;
                    $pa = $home;
                }
            }
            $out[$key] = [
                'pf' => $pf,
                'pa' => $pa,
                'line' => $row->game,
                'ou' => $row->ov_un,
                'side' => $side,
            ];
        }

        return $out;
    }

    private function mergeResult(array $game, array $hit): array
    {
        $pf = (int) $hit['pf'];
        $pa = (int) $hit['pa'];
        $game['pf_pa'] = $pf . '-' . $pa;
        $game['result'] = $pf > $pa ? 'W' : ($pf < $pa ? 'L' : 'P');
        $game['marg'] = (string) abs($pf - $pa);

        $line = $hit['line'];
        if ($line !== null && $line !== '') {
            $game['line'] = (string) $line;
        }
        $ou = $hit['ou'];
        if ($ou !== null && $ou !== '') {
            $game['ou'] = (string) $ou;
            $total = $pf + $pa;
            $ouNum = (float) preg_replace('/[^0-9.\-]/', '', (string) $ou);
            if ($ouNum > 0) {
                $game['ou_result'] = $total > $ouNum ? 'OVR' : ($total < $ouNum ? 'Und' : 'P');
            }
        }

        $site = $game['site'] ?? '';
        $siteCode = $site === 'Home' ? 'H' : ($site === 'Away' ? 'R' : '');
        $lineNum = is_numeric($game['line'] ?? null) ? (float) $game['line'] : null;
        $fd = '';
        if ($lineNum !== null) {
            $fd = $lineNum < 0 ? 'F' : 'D';
        }
        $wl = $game['result'] === 'W' ? 'W' : ($game['result'] === 'L' ? 'L' : '');
        if ($siteCode !== '' && $fd !== '' && $wl !== '') {
            $game['role'] = $siteCode . $fd . $wl;
        }

        return $game;
    }
}
