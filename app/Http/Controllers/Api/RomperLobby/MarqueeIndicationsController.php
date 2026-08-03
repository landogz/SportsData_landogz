<?php

namespace App\Http\Controllers\Api\RomperLobby;

use App\Http\Controllers\Controller;
use App\Http\Requests\RomperLobby\StoreMarqueeIndicationRequest;
use App\Http\Requests\RomperLobby\UpdateMarqueeIndicationRequest;
use App\Services\RomperLobby\MarqueeIndicationsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MarqueeIndicationsController extends Controller
{
    public function __construct(
        private MarqueeIndicationsService $service
    ) {}

    public function index(Request $request): JsonResponse
    {
        $weekStart = $request->query('week_start');
        if ($weekStart !== null && $weekStart !== '') {
            $request->validate(['week_start' => 'date_format:Y-m-d']);
        }

        $data = $this->service->weekBoard($weekStart ?: null);

        return response()->json([
            'status' => true,
            'message' => 'Marquee indications loaded',
            'data' => $data,
        ]);
    }

    public function store(StoreMarqueeIndicationRequest $request): JsonResponse
    {
        $row = $this->service->create($request->validated());
        $week = $this->service->weekBoard($row['game_date'] ?? null);

        return response()->json([
            'status' => true,
            'message' => 'Pick saved',
            'data' => [
                'row' => $row,
                'board' => $week,
            ],
        ], 201);
    }

    public function update(UpdateMarqueeIndicationRequest $request, string $uuid): JsonResponse
    {
        $row = $this->service->update($uuid, $request->validated());
        if (! $row) {
            return response()->json([
                'status' => false,
                'message' => 'Pick not found',
                'errors' => [],
            ], 404);
        }

        $week = $this->service->weekBoard($row['game_date'] ?? null);

        return response()->json([
            'status' => true,
            'message' => 'Pick updated',
            'data' => [
                'row' => $row,
                'board' => $week,
            ],
        ]);
    }

    public function destroy(Request $request, string $uuid): JsonResponse
    {
        $weekStart = $request->query('week_start');
        $ok = $this->service->delete($uuid);
        if (! $ok) {
            return response()->json([
                'status' => false,
                'message' => 'Pick not found',
                'errors' => [],
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Pick deleted',
            'data' => [
                'board' => $this->service->weekBoard($weekStart ?: null),
            ],
        ]);
    }
}
