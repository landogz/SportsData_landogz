<?php

namespace App\Http\Controllers\Api\RomperMarquee;

use App\Http\Controllers\Controller;
use App\Services\RomperMarquee\RomperMarqueeBuzzContentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RomperMarqueeBuzzController extends Controller
{
    public function show(RomperMarqueeBuzzContentService $buzz): JsonResponse
    {
        return response()->json([
            'status' => true,
            'message' => 'Marquee buzz loaded',
            'data' => $buzz->get(),
        ]);
    }

    public function update(Request $request, RomperMarqueeBuzzContentService $buzz): JsonResponse
    {
        $validated = $request->validate([
            'buzz_greeting' => 'nullable|string|max:4000',
            'buzz_body' => 'nullable|string|max:50000',
            'greeting' => 'nullable|string|max:4000',
            'body' => 'nullable|string|max:50000',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:5120',
            'remove_image' => 'nullable|boolean',
        ]);

        $greeting = $validated['buzz_greeting'] ?? $validated['greeting'] ?? '';
        $body = $validated['buzz_body'] ?? $validated['body'] ?? '';

        if (trim((string) $greeting) === '' && trim((string) $body) === '') {
            return response()->json([
                'status' => false,
                'message' => 'Buzz greeting or body is required.',
                'errors' => [
                    'buzz_greeting' => ['Provide a buzzing greeting and/or body.'],
                ],
            ], 422);
        }

        $data = $buzz->save(
            $greeting,
            $body,
            $request->file('image'),
            $request->boolean('remove_image')
        );

        return response()->json([
            'status' => true,
            'message' => 'Buzz content saved to Romper Marquee.',
            'data' => $data,
        ]);
    }
}
