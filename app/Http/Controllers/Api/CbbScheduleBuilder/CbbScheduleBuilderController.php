<?php

namespace App\Http\Controllers\Api\CbbScheduleBuilder;

use App\Http\Controllers\Controller;
use App\Http\Requests\CbbScheduleBuilder\ExportCbbScheduleRequest;
use App\Http\Requests\CbbScheduleBuilder\PreviewCbbScheduleRequest;
use App\Services\CbbScheduleBuilder\CbbScheduleBuilderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Throwable;

class CbbScheduleBuilderController extends Controller
{
    public function __construct(
        private CbbScheduleBuilderService $service
    ) {}

    public function meta(): JsonResponse
    {
        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => $this->service->meta(),
        ]);
    }

    public function preview(PreviewCbbScheduleRequest $request): JsonResponse
    {
        try {
            $files = $request->file('files', []);
            if (! is_array($files)) {
                $files = [$files];
            }
            $conferences = $request->input('conferences', []);
            if (! is_array($conferences)) {
                $conferences = [];
            }
            $fillEspn = $request->boolean('fill_espn', true);

            $data = $this->service->preview($files, $conferences, $fillEspn);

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
            $files = $request->file('files', []);
            if (! is_array($files)) {
                $files = [$files];
            }
            $conferences = $request->input('conferences', []);
            if (! is_array($conferences)) {
                $conferences = [];
            }
            $fillEspn = $request->boolean('fill_espn', true);

            $tsv = $this->service->exportTsv($files, $conferences, $fillEspn);
            $filename = $this->exportFilenameFromUploads($files);

            return response($tsv, 200, [
                'Content-Type' => 'text/tab-separated-values; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage() ?: 'Export failed',
                'errors' => [],
            ], 422);
        }
    }

    /**
     * @param  list<\Illuminate\Http\UploadedFile|null>  $files
     */
    private function exportFilenameFromUploads(array $files): string
    {
        $stems = [];
        foreach ($files as $file) {
            if (! $file) {
                continue;
            }
            $base = pathinfo((string) $file->getClientOriginalName(), PATHINFO_FILENAME);
            $base = preg_replace('/[^A-Za-z0-9._-]+/', '_', (string) $base) ?: '';
            $base = trim($base, '._-');
            if ($base !== '') {
                $stems[] = $base;
            }
        }

        if ($stems === []) {
            return 'cbb_schedule_'.now()->format('Ymd_His').'.txt';
        }

        if (count($stems) === 1) {
            return $stems[0].'_schedule.txt';
        }

        return $stems[0].'_plus'.(count($stems) - 1).'_schedule.txt';
    }
}
