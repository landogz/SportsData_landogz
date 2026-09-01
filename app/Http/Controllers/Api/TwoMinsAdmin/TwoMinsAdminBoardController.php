<?php

namespace App\Http\Controllers\Api\TwoMinsAdmin;

use App\Http\Controllers\Concerns\RespondsWithEnvelope;
use App\Http\Controllers\Controller;
use App\Http\Requests\TwoMinsAdmin\MoveTwoMinsRowRequest;
use App\Http\Requests\TwoMinsAdmin\StoreTwoMinsIssueRequest;
use App\Http\Requests\TwoMinsAdmin\StoreTwoMinsRowRequest;
use App\Http\Requests\TwoMinsAdmin\UpdateTwoMinsDisplayRequest;
use App\Http\Requests\TwoMinsAdmin\UpdateTwoMinsHeaderRequest;
use App\Http\Requests\TwoMinsAdmin\UpdateTwoMinsRowRequest;
use App\Services\TwoMinsAdmin\TwoMinsAdminService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Board reads and writes for the 2 Mins admin. Thin by design: every decision
 * lives in TwoMinsAdminService.
 */
class TwoMinsAdminBoardController extends Controller
{
    use RespondsWithEnvelope;

    public function __construct(
        protected TwoMinsAdminService $service
    ) {
        $this->middleware('auth');
    }

    public function index(Request $request): JsonResponse
    {
        return $this->envelope(
            fn () => $this->service->bundle(
                (string) $request->get('sport', 'nfl'),
                (string) $request->get('board', 'ats'),
                (string) $request->get('day', 'today')
            ),
            'Board loaded.'
        );
    }

    public function store(StoreTwoMinsRowRequest $request): JsonResponse
    {
        $data = $request->validated();

        return $this->envelope(function () use ($data) {
            $row = $this->service->createRow($data['sport'], $data['board'], array_merge(
                $data['fields'] ?? [],
                [
                    'team_id' => $data['team_id'],
                    'category' => $data['category'],
                    'game' => $data['day'],
                    'status' => $data['status'] ?? '',
                    'hidden' => $data['hidden'] ?? false,
                ]
            ));

            return $this->service->bundle($data['sport'], $data['board'], $data['day'])
                + ['created_id' => $row->id];
        }, 'Row added.');
    }

    public function update(UpdateTwoMinsRowRequest $request, int $id): JsonResponse
    {
        $data = $request->validated();

        return $this->envelope(function () use ($data, $id) {
            $row = $this->service->updateRow($data['sport'], $data['board'], $id, array_merge(
                $data['fields'] ?? [],
                array_key_exists('status', $data) ? ['status' => $data['status'] ?? ''] : []
            ));

            return $this->service->bundle($data['sport'], $data['board'], (string) $row->game);
        }, 'Row saved.');
    }

    public function move(MoveTwoMinsRowRequest $request, int $id): JsonResponse
    {
        $data = $request->validated();

        return $this->envelope(function () use ($data, $id) {
            $row = $this->service->moveRow($data['sport'], $data['board'], $id, $data['section']);

            return $this->service->bundle($data['sport'], $data['board'], (string) $row->game);
        }, 'Row moved.');
    }

    public function display(UpdateTwoMinsDisplayRequest $request, int $id): JsonResponse
    {
        $data = $request->validated();

        return $this->envelope(function () use ($data, $id) {
            $row = $this->service->updateDisplay($data['sport'], $data['board'], $id, $data);

            return $this->service->bundle($data['sport'], $data['board'], (string) $row->game);
        }, 'Display updated.');
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $sport = (string) $request->get('sport', 'nfl');
        $board = (string) $request->get('board', 'ats');
        $day = (string) $request->get('day', 'today');

        return $this->envelope(function () use ($sport, $board, $day, $id) {
            $this->service->deleteRow($sport, $board, $id);

            return $this->service->bundle($sport, $board, $day);
        }, 'Row removed.');
    }

    public function storeIssue(StoreTwoMinsIssueRequest $request): JsonResponse
    {
        $data = $request->validated();

        return $this->envelope(
            fn () => $this->service->createIssue($data['sport'], $data['board'], $data),
            'Issue logged.'
        );
    }

    public function destroyIssue(string $id): JsonResponse
    {
        return $this->envelope(function () use ($id) {
            $this->service->deleteIssue($id);

            return [];
        }, 'Issue removed.');
    }

    /**
     * Promote today to yesterday. Destructive, so it is a POST and it snapshots
     * before it deletes.
     */
    /**
     * Edit the board header, including the date label the public board prints.
     */
    public function header(UpdateTwoMinsHeaderRequest $request): JsonResponse
    {
        $data = $request->validated();

        return $this->envelope(
            fn () => $this->service->updateHeader(
                $data['sport'],
                $data['board'],
                $data['day'] ?? 'today',
                $data['fields']
            ),
            'Board header saved.'
        );
    }

    public function rollover(Request $request): JsonResponse
    {
        $sport = (string) $request->get('sport', 'nfl');

        return $this->envelope(
            fn () => $this->service->rollover($sport),
            'Board rolled over.'
        );
    }
}
