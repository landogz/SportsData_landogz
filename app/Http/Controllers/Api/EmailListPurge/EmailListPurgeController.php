<?php

namespace App\Http\Controllers\Api\EmailListPurge;

use App\Http\Controllers\Controller;
use App\Http\Requests\EmailListPurge\PurgeEmailListRequest;
use App\Services\EmailListPurge\EmailListPurgeService;
use Illuminate\Http\JsonResponse;
use InvalidArgumentException;
use Throwable;

class EmailListPurgeController extends Controller
{
    public function __construct(
        private EmailListPurgeService $service
    ) {}

    public function preview(): JsonResponse
    {
        $rows = $this->service->preview();

        return response()->json([
            'status' => true,
            'message' => count($rows) === 0
                ? 'No bot emails found.'
                : 'Found '.count($rows).' suspected bot email'.(count($rows) === 1 ? '' : 's').'.',
            'data' => [
                'suspects' => $rows,
                'count' => count($rows),
            ],
        ]);
    }

    public function purge(PurgeEmailListRequest $request): JsonResponse
    {
        try {
            $data = $this->service->purge($request->input('ids', []));
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'errors' => [],
            ], 422);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'status' => false,
                'message' => 'Unable to purge bot emails.',
                'errors' => [],
            ], 500);
        }

        $count = (int) ($data['affected'] ?? 0);

        return response()->json([
            'status' => true,
            'message' => 'Purged '.$count.' bot email'.($count === 1 ? '' : 's').'.',
            'data' => $data,
        ]);
    }
}
