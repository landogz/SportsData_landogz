<?php

namespace App\Http\Controllers\Api\RomperLobby;

use App\Http\Controllers\Controller;
use App\Services\RomperLobby\RomperMarqueeContentService;
use App\Services\RomperLobby\RomperMarqueeHeroCandidateService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class RomperMarqueeHeroController extends Controller
{
    public function candidates(Request $request, RomperMarqueeHeroCandidateService $service): JsonResponse
    {
        $validated = $request->validate([
            'date' => 'nullable|date_format:Y-m-d',
            'refresh' => 'nullable|boolean',
        ]);

        try {
            $date = $validated['date'] ?? null;
            $refresh = (bool) ($validated['refresh'] ?? false);
            $data = $refresh ? $service->refresh($date) : $service->list($date);

            return response()->json([
                'status' => true,
                'message' => 'Last-night marquee photo candidates loaded',
                'data' => $data,
            ]);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'status' => false,
                'message' => 'Unable to load last-night sports photos.',
                'errors' => [],
            ], 500);
        }
    }

    public function show(RomperMarqueeContentService $marquee): JsonResponse
    {
        $data = $marquee->get();

        return response()->json([
            'status' => true,
            'message' => 'Marquee heroes loaded',
            'data' => [
                'hero_image' => $data['hero_image'] ?? null,
                'hero_images' => $data['hero_images'] ?? [],
                'updated_at' => $data['updated_at'] ?? null,
            ],
        ]);
    }

    public function update(Request $request, RomperMarqueeContentService $marquee): JsonResponse
    {
        $validated = $request->validate([
            'hero_images' => 'required|array|min:1|max:12',
            'hero_images.*' => 'required|string|max:800',
        ]);

        $data = $marquee->saveHeroImages($validated['hero_images']);

        return response()->json([
            'status' => true,
            'message' => 'Marquee photos saved. Romper Lobby will use a carousel when more than one is selected.',
            'data' => [
                'hero_image' => $data['hero_image'] ?? null,
                'hero_images' => $data['hero_images'] ?? [],
                'updated_at' => $data['updated_at'] ?? null,
            ],
        ]);
    }
}
