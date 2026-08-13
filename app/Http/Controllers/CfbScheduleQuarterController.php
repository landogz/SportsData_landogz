<?php

namespace App\Http\Controllers;

use App\Services\CfbScheduleQuarter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * SDX Schedule Book — current-quarter game selection.
 *
 * POST /api/cfb/schedule-quarter
 *   Body is the schedule payload itself; nothing is read from the database.
 *   { "team": "...", "today": "2026-09-05", "schedule": [ {date, opponent, ...} ] }
 *
 * GET  /api/cfb/schedule-quarter/{teamId}?today=YYYY-MM-DD&season=2026
 *   Builds the schedule from upcoming_events for that team.
 */
class CfbScheduleQuarterController extends Controller
{
    public function __construct(private CfbScheduleQuarter $quarters) {}

    /** Stateless: caller supplies the schedule. */
    public function fromPayload(Request $request): JsonResponse
    {
        $data = $request->validate([
            'team' => ['nullable', 'string'],
            'today' => ['nullable', 'date'],
            'schedule' => ['required', 'array'],
            'schedule.*.date' => ['required'],
            'schedule.*.opponent' => ['nullable', 'string'],
        ]);

        return response()->json($this->quarters->build(
            $data['team'] ?? '',
            $data['schedule'],
            $data['today'] ?? null
        ));
    }

    /** Pulls the team's season out of upcoming_events. */
    public function forTeam(Request $request, int $teamId): JsonResponse
    {
        $season = (string) $request->query('season', '2026');
        $today = $request->query('today');

        $rows = DB::table('upcoming_events as ue1')
            ->leftJoin('upcoming_events as ue2', function ($join) {
                $join->on('ue1.event_id', '=', 'ue2.event_id')
                    ->whereColumn('ue1.team_id', '!=', 'ue2.team_id');
            })
            ->where('ue1.team_id', $teamId)
            ->where('ue1.season', $season)
            ->orderBy('ue1.game_date')
            ->get([
                DB::raw('COALESCE(ue2.team_name, "TBD") as opponent'),
                'ue1.game_date as date',
                'ue1.line',
                'ue1.role',
                'ue1.rvng',
            ]);

        $teamName = DB::table('teams')->where('team_id', $teamId)->value('team_name') ?? (string) $teamId;

        return response()->json($this->quarters->build(
            $teamName,
            $rows->map(fn ($r) => (array) $r)->all(),
            $today
        ));
    }
}
