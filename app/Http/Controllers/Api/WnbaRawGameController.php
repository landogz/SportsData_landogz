<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\WnbaRawGame\StoreWnbaRawGameRequest;
use App\Http\Requests\WnbaRawGame\UpdateWnbaRawGameRequest;
use App\Models\WnbaRawGame;
use App\Services\WnbaInmateExchange\WnbaInmateExchangeSyncService;
use App\Services\WnbaRawGameService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;

class WnbaRawGameController extends Controller
{
    public function __construct(
        protected WnbaRawGameService $service
    ) {
        $this->middleware('auth');
    }

    public function index(Request $request): JsonResponse
    {
        if ($request->boolean('datatable')) {
            $orderColumn = 'game_date';
            $orderDir = 'desc';
            $order = $request->input('order.0');
            if (is_array($order)) {
                $colIndex = (int) ($order['column'] ?? 0);
                $columns = $request->input('columns', []);
                if (isset($columns[$colIndex]['data']) && $columns[$colIndex]['data'] !== '') {
                    $orderColumn = (string) $columns[$colIndex]['data'];
                }
                $orderDir = strtolower((string) ($order['dir'] ?? 'desc')) === 'asc' ? 'asc' : 'desc';
            }

            $payload = $this->service->dataTable(
                $request->only(['team', 'season', 'month']),
                (int) $request->input('draw', 1),
                (int) $request->input('start', 0),
                (int) $request->input('length', 25),
                $request->input('search.value'),
                $orderColumn,
                $orderDir
            );

            return response()->json([
                'status' => true,
                'message' => 'Games loaded.',
                'data' => $payload,
            ]);
        }

        $paginator = $this->service->list(
            $request->only(['team', 'season', 'month']),
            (int) $request->input('per_page', 25)
        );

        return response()->json([
            'status' => true,
            'message' => 'Games loaded.',
            'data' => [
                'items' => $paginator->getCollection()->map(
                    fn (WnbaRawGame $g) => $g->toFrontendArray() + ['id' => $g->id]
                )->values(),
                'meta' => [
                    'current_page' => $paginator->currentPage(),
                    'per_page' => $paginator->perPage(),
                    'total' => $paginator->total(),
                    'last_page' => $paginator->lastPage(),
                ],
            ],
        ]);
    }

    public function store(StoreWnbaRawGameRequest $request): JsonResponse
    {
        $game = $this->service->create($request->validated());

        return response()->json([
            'status' => true,
            'message' => 'Game added successfully.',
            'data' => $game->toFrontendArray() + ['id' => $game->id],
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        try {
            $game = $this->service->findOrFail($id);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'errors' => [],
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Game loaded.',
            'data' => $game->toFrontendArray() + ['id' => $game->id],
        ]);
    }

    public function update(UpdateWnbaRawGameRequest $request, int $id): JsonResponse
    {
        try {
            $game = $this->service->findOrFail($id);
            $game = $this->service->update($game, $request->validated());
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'errors' => [],
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Game updated successfully.',
            'data' => $game->toFrontendArray() + ['id' => $game->id],
        ]);
    }

    public function syncFromOdds(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'date' => ['required', 'date'],
        ]);

        $date = $validated['date'];
        $now = Carbon::now('America/New_York');
        $selectedDate = Carbon::parse($date, 'America/New_York')->startOfDay();
        $today = $now->copy()->startOfDay();
        $includeFinalScore = ($now->hour >= 1 && $now->hour < 6) || $selectedDate->lt($today);

        $stats = app(WnbaInmateExchangeSyncService::class)->syncForDate($date, $includeFinalScore);

        return response()->json([
            'status' => true,
            'message' => sprintf(
                'WNBA 4 Core sync complete: %d added, %d updated, %d skipped.',
                $stats['inserted'],
                $stats['updated'],
                $stats['skipped']
            ),
            'data' => $stats,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $game = $this->service->findOrFail($id);
            $this->service->delete($game);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'errors' => [],
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Game deleted successfully.',
            'data' => [],
        ]);
    }
}
