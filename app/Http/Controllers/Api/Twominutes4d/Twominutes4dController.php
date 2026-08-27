<?php

namespace App\Http\Controllers\Api\Twominutes4d;

use App\Http\Controllers\Controller;
use App\Http\Requests\Twominutes4d\ImportTwominutes4dRequest;
use App\Http\Requests\Twominutes4d\UpdateTwominutes4dRoleRequest;
use App\Services\Twominutes4d\Twominutes4dService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;
use Throwable;

class Twominutes4dController extends Controller
{
    public function datatable(Request $request, Twominutes4dService $service): JsonResponse
    {
        $payload = $service->datatable($request->all());

        return response()->json($payload);
    }

    public function import(ImportTwominutes4dRequest $request, Twominutes4dService $service): JsonResponse
    {
        try {
            $data = $service->import(
                $request->file('file'),
                (string) $request->input('sport', 'nba')
            );

            return response()->json([
                'status' => true,
                'message' => 'Imported ' . $data['imported'] . ' rows for ' . strtoupper($data['sport']) .
                    ($data['game_date'] ? ' · ' . $data['game_date'] : '') . '.',
                'data' => $data,
            ]);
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
                'message' => 'Import failed.',
                'errors' => [],
            ], 500);
        }
    }

    public function meta(Request $request, Twominutes4dService $service): JsonResponse
    {
        return response()->json([
            'status' => true,
            'message' => '2mins from 4D meta loaded',
            'data' => $service->pageMeta((string) $request->query('sport', 'nba')),
        ]);
    }

    public function updateRole(
        UpdateTwominutes4dRoleRequest $request,
        string $uuid,
        Twominutes4dService $service
    ): JsonResponse {
        try {
            $data = $service->updateRole($uuid, $request->input('role'));

            return response()->json([
                'status' => true,
                'message' => 'Role updated.',
                'data' => $data,
            ]);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'errors' => [],
            ], 404);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'status' => false,
                'message' => 'Unable to update role.',
                'errors' => [],
            ], 500);
        }
    }
}
