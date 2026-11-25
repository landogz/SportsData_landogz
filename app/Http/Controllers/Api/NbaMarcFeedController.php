<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\NbaMarcFeedService;
use App\Services\NbaScheduledResultsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;
use Throwable;

class NbaMarcFeedController extends Controller
{
    public function divisionSplits(NbaMarcFeedService $service): JsonResponse
    {
        return response()->json([
            'status' => true,
            'message' => 'Division splits loaded',
            'data' => $service->divisionSplits(),
        ]);
    }

    public function storeDivisionSplits(Request $request, NbaMarcFeedService $service): JsonResponse
    {
        try {
            if ($request->hasFile('file')) {
                $data = $service->saveDivisionSplitsFromUpload($request->file('file'));
            } elseif (is_array($request->input('splits'))) {
                $data = $service->saveDivisionSplitsPayload($request->input('splits'));
            } else {
                return response()->json([
                    'status' => false,
                    'message' => 'Attach an Excel/CSV file or JSON splits.',
                    'errors' => [],
                ], 422);
            }

            return response()->json([
                'status' => true,
                'message' => 'Div boxes saved.',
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
                'message' => 'Could not save Div boxes.',
                'errors' => [],
            ], 500);
        }
    }

    public function storeDaysOfWeek(Request $request, NbaMarcFeedService $service): JsonResponse
    {
        if (! $request->hasFile('file')) {
            return response()->json([
                'status' => false,
                'message' => 'Attach an Excel/CSV Days of Week file.',
                'errors' => [],
            ], 422);
        }
        try {
            $data = $service->importDaysOfWeek($request->file('file'));

            return response()->json([
                'status' => true,
                'message' => 'Days of Week saved (' . $data['written'] . ' teams).',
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
                'message' => 'Could not save Days of Week.',
                'errors' => [],
            ], 500);
        }
    }

    public function fillResults(Request $request, NbaScheduledResultsService $service): JsonResponse
    {
        $days = (int) $request->input('days', 21);
        $data = $service->fill($days);

        return response()->json([
            'status' => true,
            'message' => 'graded ' . $data['graded'] . ' / unchanged ' . $data['unchanged'] . ' / skipped ' . $data['skipped'],
            'data' => $data,
        ]);
    }
}
