<?php

namespace App\Http\Controllers\Api\RomperLobby;

use App\Http\Controllers\Controller;
use App\Services\RomperLobby\RomperBuzzContentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RomperBuzzController extends Controller
{
    public function show(RomperBuzzContentService $buzz): JsonResponse
    {
        return response()->json([
            'status' => true,
            'message' => 'Buzz content loaded',
            'data' => $buzz->get(),
        ]);
    }

    public function update(Request $request, RomperBuzzContentService $buzz): JsonResponse
    {
        $validated = $request->validate([
            'buzz_greeting' => 'nullable|string|max:4000',
            'buzz_body' => 'nullable|string|max:50000',
            'greeting' => 'nullable|string|max:4000',
            'body' => 'nullable|string|max:50000',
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

        $data = $buzz->save($greeting, $body);

        return response()->json([
            'status' => true,
            'message' => 'Buzz content saved to Romper Lobby.',
            'data' => $data,
        ]);
    }
}
