<?php

namespace App\Http\Controllers\Bobo;

use App\Http\Controllers\Controller;
use App\Http\Requests\Bobo\GenerateBoboPropsRequest;
use App\Services\Bobo\BoboService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class BoboController extends Controller
{
    public function index(BoboService $boboService): View
    {
        return view('auth.admin.bobo.index', [
            'page' => $boboService->buildPage(),
        ]);
    }

    public function generate(GenerateBoboPropsRequest $request, BoboService $boboService): JsonResponse
    {
        try {
            $result = $boboService->generate($request->validated());

            return response()->json([
                'status' => true,
                'message' => 'BOBO\'s board generated.',
                'data' => $result,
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
                'message' => 'Unable to generate BOBO\'s board right now.',
                'errors' => [],
            ], 500);
        }
    }

    public function download(GenerateBoboPropsRequest $request, BoboService $boboService): StreamedResponse|JsonResponse
    {
        try {
            $result = $boboService->generate($request->validated());
            $filename = sprintf(
                'bobos-%s-%s.txt',
                strtolower($result['sport']),
                $result['date']
            );

            return response()->streamDownload(static function () use ($result): void {
                echo $result['text'];
            }, $filename, [
                'Content-Type' => 'text/plain; charset=UTF-8',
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
                'message' => 'Unable to download BOBO\'s board right now.',
                'errors' => [],
            ], 500);
        }
    }
}
