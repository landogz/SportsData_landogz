<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mlb2026Admin\StoreMlb2026AdminGridEntryRequest;
use App\Http\Requests\Mlb2026Admin\StoreMlb2026AdminIssueRequest;
use App\Services\Mlb2026Admin\Mlb2026AdminGridService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class Mlb2026AdminGridController extends Controller
{
    public function __construct(
        protected Mlb2026AdminGridService $service
    ) {
        $this->middleware('auth');
    }

    public function index(Request $request): JsonResponse
    {
        [$from, $to] = $this->parseRange($request);

        return response()->json([
            'status'  => true,
            'message' => 'Admin grid loaded.',
            'data'    => $this->service->bundleForRange($from, $to),
        ]);
    }

    public function panel(Request $request): JsonResponse
    {
        $viewDate = $request->get('view_date', now()->format('Y-m-d'));
        try {
            $viewDate = Carbon::parse($viewDate)->format('Y-m-d');
        } catch (\Throwable $e) {
            $viewDate = now()->format('Y-m-d');
        }

        return response()->json([
            'status'  => true,
            'message' => 'Win-Loss panel loaded.',
            'data'    => $this->service->panelForViewDate($viewDate),
        ]);
    }

    public function store(StoreMlb2026AdminGridEntryRequest $request): JsonResponse
    {
        try {
            $row = $this->service->storeEntry(
                $request->validated(),
                $request->user()?->id
            );
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage(),
                'errors'  => [],
            ], 422);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Grid entry saved.',
            'data'    => $row,
        ], 201);
    }

    public function update(StoreMlb2026AdminGridEntryRequest $request, string $id): JsonResponse
    {
        try {
            $row = $this->service->updateEntry(
                $id,
                $request->validated(),
                $request->user()?->id
            );
        } catch (\RuntimeException $e) {
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage(),
                'errors'  => [],
            ], 404);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Grid entry updated.',
            'data'    => $row,
        ]);
    }

    public function destroy(string $id): JsonResponse
    {
        try {
            $this->service->deleteEntry($id);
        } catch (\RuntimeException $e) {
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage(),
                'errors'  => [],
            ], 404);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Grid entry deleted.',
            'data'    => [],
        ]);
    }

    public function storeIssue(StoreMlb2026AdminIssueRequest $request): JsonResponse
    {
        try {
            $row = $this->service->storeIssue(
                $request->validated(),
                $request->user()?->id
            );
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage(),
                'errors'  => [],
            ], 422);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Issue logged.',
            'data'    => $row,
        ], 201);
    }

    public function destroyIssue(string $id): JsonResponse
    {
        try {
            $this->service->deleteIssue($id);
        } catch (\RuntimeException $e) {
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage(),
                'errors'  => [],
            ], 404);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Issue deleted.',
            'data'    => [],
        ]);
    }

    public function importQualifiers(Request $request): JsonResponse
    {
        [$from, $to] = $this->parseRange($request);
        $count = $this->service->importFromQualifiers($from, $to, $request->user()?->id);

        return response()->json([
            'status'  => true,
            'message' => "Imported {$count} qualifier row(s).",
            'data'    => [
                'imported' => $count,
                'bundle'   => $this->service->bundleForRange($from, $to),
            ],
        ]);
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function parseRange(Request $request): array
    {
        $today = now()->format('Y-m-d');
        $from = $request->get('from', $today);
        $to   = $request->get('to', $from);

        try {
            $from = Carbon::parse($from)->format('Y-m-d');
            $to   = Carbon::parse($to)->format('Y-m-d');
        } catch (\Throwable $e) {
            $from = $today;
            $to   = $today;
        }

        if ($from > $to) {
            [$from, $to] = [$to, $from];
        }

        return [$from, $to];
    }
}
