<?php

namespace App\Http\Controllers\Api\RomperLobby;

use App\Http\Controllers\Controller;
use App\Services\RomperLobby\RomperMarqueeContentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RomperMarqueeController extends Controller
{
    public function show(RomperMarqueeContentService $marquee): JsonResponse
    {
        return response()->json([
            'status' => true,
            'message' => 'Marquee content loaded',
            'data' => $marquee->get(),
        ]);
    }

    public function update(Request $request, RomperMarqueeContentService $marquee): JsonResponse
    {
        $validated = $request->validate([
            'score' => 'nullable|string|max:4000',
            'headline' => 'nullable|string|max:4000',
            'odds' => 'nullable|string|max:100',
            'streak' => 'nullable|string|max:100',
            'trend' => 'nullable|string|max:100',
            'badge' => 'nullable|string|max:200',
            'body' => 'nullable|string|max:400',
            'hero_image' => 'nullable|string|max:800',
            'hero_images' => 'nullable|array|max:12',
            'hero_images.*' => 'nullable|string|max:800',
        ]);

        $hasHeroes = ! empty($validated['hero_images']);
        $hasAny = collect($validated)
            ->except(['hero_images'])
            ->filter(fn ($v) => trim((string) $v) !== '')
            ->isNotEmpty() || $hasHeroes;
        if (! $hasAny) {
            return response()->json([
                'status' => false,
                'message' => 'Provide at least one marquee field to save.',
                'errors' => [
                    'headline' => ['Provide a marquee headline, odds, streak, trend, or hero images.'],
                ],
            ], 422);
        }

        $data = $marquee->save($validated);

        return response()->json([
            'status' => true,
            'message' => 'Marquee content saved to Romper Lobby.',
            'data' => $data,
        ]);
    }
}
