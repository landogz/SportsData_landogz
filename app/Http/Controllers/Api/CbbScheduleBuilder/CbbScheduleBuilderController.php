<?php

namespace App\Http\Controllers\Api\CbbScheduleBuilder;

use App\Http\Controllers\Controller;
use App\Http\Requests\CbbScheduleBuilder\ExportCbbScheduleRequest;
use App\Http\Requests\CbbScheduleBuilder\PreviewCbbScheduleRequest;
use App\Services\CbbScheduleBuilder\CbbScheduleBuilderService;
use App\Services\ScheduleBuilder\SportScheduleBuilderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Throwable;

class CbbScheduleBuilderController extends Controller
{
    public function __construct(
        private CbbScheduleBuilderService $service,
        private SportScheduleBuilderService $sportService,
    ) {}

    public function meta(Request $request): JsonResponse
    {
        $sport = strtolower((string) $request->query('sport', 'cbb')) ?: 'cbb';
        if ($sport !== 'cbb') {
            try {
                return response()->json([
                    'status' => true,
                    'message' => 'OK',
                    'data' => $this->sportService->meta($sport),
                ]);
            } catch (Throwable $e) {
                return response()->json([
                    'status' => false,
                    'message' => $e->getMessage() ?: 'Unknown sport',
                    'errors' => [],
                ], 422);
            }
        }

        $data = $this->service->meta();
        $data['sport'] = 'cbb';
        $data['sports'] = $this->sportService->meta('cbb')['sports'];

        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => $data,
        ]);
    }

    public function preview(PreviewCbbScheduleRequest $request): JsonResponse
    {
        try {
            $sport = strtolower((string) $request->input('sport', 'cbb')) ?: 'cbb';
            if ($sport !== 'cbb') {
                $data = $this->sportService->preview(
                    $sport,
                    $request->input('date'),
                    $request->input('date_from'),
                    $request->input('date_to'),
                    $request->boolean('with_odds', true),
                    (string) $request->input('source', 'espn'),
                    $this->files($request),
                    $request->boolean('fill_espn', true),
                );

                return response()->json([
                    'status' => true,
                    'message' => 'Preview ready',
                    'data' => $data,
                ]);
            }

            $data = $this->service->preview(
                $this->files($request),
                $this->conferences($request),
                $request->boolean('fill_espn', true),
                (string) $request->input('source', 'upload'),
                $request->input('date'),
                $request->input('date_from'),
                $request->input('date_to'),
                $request->boolean('with_odds', true),
                $request->boolean('format_35', false),
            );

            return response()->json([
                'status' => true,
                'message' => 'Preview ready',
                'data' => $data,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage() ?: 'Preview failed',
                'errors' => [],
            ], 422);
        }
    }

    public function export(ExportCbbScheduleRequest $request): Response|JsonResponse
    {
        try {
            $sport = strtolower((string) $request->input('sport', 'cbb')) ?: 'cbb';
            if ($sport !== 'cbb') {
                $out = $this->sportService->export(
                    $sport,
                    $request->input('date'),
                    $request->input('date_from'),
                    $request->input('date_to'),
                    $request->boolean('with_odds', true),
                    (string) $request->input('source', 'espn'),
                    $this->files($request),
                    $request->boolean('fill_espn', true),
                );

                return response($out['body'], 200, [
                    'Content-Type' => $out['content_type'],
                    'Content-Disposition' => 'attachment; filename="'.$out['filename'].'"',
                ]);
            }

            $out = $this->service->export(
                $this->files($request),
                $this->conferences($request),
                $request->boolean('fill_espn', true),
                (string) $request->input('source', 'upload'),
                $request->input('date'),
                $request->input('date_from'),
                $request->input('date_to'),
                $request->boolean('with_odds', true),
                $request->boolean('format_35', false),
            );

            return response($out['body'], 200, [
                'Content-Type' => $out['content_type'],
                'Content-Disposition' => 'attachment; filename="'.$out['filename'].'"',
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage() ?: 'Export failed',
                'errors' => [],
            ], 422);
        }
    }

    /** @return list<\Illuminate\Http\UploadedFile> */
    private function files(PreviewCbbScheduleRequest|ExportCbbScheduleRequest $request): array
    {
        $files = $request->file('files', []);
        if (! is_array($files)) {
            $files = $files ? [$files] : [];
        }

        return array_values(array_filter($files));
    }

    /** @return list<string> */
    private function conferences(PreviewCbbScheduleRequest|ExportCbbScheduleRequest $request): array
    {
        $conferences = $request->input('conferences', []);

        return is_array($conferences) ? $conferences : [];
    }
}
