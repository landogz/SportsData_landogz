<?php

namespace App\Http\Controllers\Api\Bobo;

use App\Http\Controllers\Controller;
use App\Services\Bobo\BoboService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;
use Throwable;

class BoboNflController extends Controller
{
    /**
     * NFL BOBO board for inmate automation — same text as /bobos with NFL selected.
     *
     * Query:
     *   ?date=YYYY-MM-DD  (default: today ET; yesterday = grade mode)
     *   Markets: Pass Yds + Rec Yds only.
     */
    public function index(Request $request, BoboService $boboService): JsonResponse
    {
        $dateInput = trim((string) $request->input('date', $request->query('date', '')));
        $date = $dateInput !== ''
            ? $dateInput
            : Carbon::now('America/New_York')->toDateString();

        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return response()->json([
                'status' => false,
                'message' => 'Select a valid date.',
                'errors' => [],
            ], 422);
        }

        try {
            $result = $boboService->generateNflFile([
                'sport' => 'NFL',
                'date' => $date,
                'markets' => ['pass_yds', 'rec_yds'],
            ]);

            $empty = ! empty($result['empty']);

            return response()->json([
                'status' => true,
                'message' => $empty
                    ? "BOBO's NFL board generated (empty — no prop rows)."
                    : "BOBO's NFL board generated.",
                'data' => [
                    'sport' => $result['sport'],
                    'date' => $result['date'],
                    'markets' => $result['markets'],
                    'mode' => $result['mode'],
                    'rows' => $result['rows'],
                    'empty' => $empty,
                    'character_count' => $result['character_count'],
                    'file_count' => $result['file_count'],
                    'filename' => $result['filename'],
                    'file' => $result['file'],
                    'url' => $result['url'],
                    'directory' => $result['directory'],
                    'directory_url' => $result['directory_url'],
                    'files' => $result['files'],
                    'text' => $result['text'],
                ],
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
                'message' => "Unable to generate BOBO's NFL board right now.",
                'errors' => [],
            ], 500);
        }
    }

}
