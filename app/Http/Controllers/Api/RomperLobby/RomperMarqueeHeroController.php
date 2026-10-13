<?php

namespace App\Http\Controllers\Api\RomperLobby;

use App\Http\Controllers\Controller;
use App\Services\RomperLobby\RomperMarqueeContentService;
use App\Services\RomperLobby\RomperMarqueeHeroCandidateService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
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
        $data = $marquee->getStored();

        return response()->json([
            'status' => true,
            'message' => 'Marquee heroes loaded',
            'data' => $this->payload($data),
        ]);
    }

    public function update(Request $request, RomperMarqueeContentService $marquee): JsonResponse
    {
        $validated = $request->validate([
            'hero_images' => 'nullable|array|min:1|max:12',
            'hero_images.*' => 'required_with:hero_images|string|max:800',
            'hero_slides' => 'nullable|array|min:1|max:12',
            'hero_slides.*.url' => 'required_with:hero_slides|string|max:800',
            'hero_slides.*.headline' => 'nullable|string|max:160',
            'hero_slides.*.tease' => 'nullable|string|max:500',
            'hero_slides.*.caption' => 'nullable|string|max:2000',
            'hero_slides.*.focal' => [
                'nullable',
                'string',
                Rule::in(array_keys(RomperMarqueeContentService::FOCAL_POINTS)),
            ],
            'hero_slides.*.fit' => [
                'nullable',
                'string',
                Rule::in(array_keys(RomperMarqueeContentService::FIT_MODES)),
            ],
            'badge' => 'nullable|string|max:160',
            'body' => 'nullable|string|max:2000',
            'score' => 'nullable|string|max:160',
            'auto_copy' => 'nullable|boolean',
            'shuffle_slides' => 'nullable|boolean',
        ]);

        if (
            empty($validated['hero_images'])
            && empty($validated['hero_slides'])
            && ! array_key_exists('badge', $validated)
            && ! array_key_exists('body', $validated)
            && ! array_key_exists('score', $validated)
            && ! array_key_exists('auto_copy', $validated)
            && ! array_key_exists('shuffle_slides', $validated)
        ) {
            return response()->json([
                'status' => false,
                'message' => 'Provide photos and/or marquee copy to save.',
                'errors' => ['hero_images' => ['Select at least one photo or edit the copy fields.']],
            ], 422);
        }

        $payload = [];
        if (! empty($validated['hero_slides'])) {
            $payload['hero_slides'] = $validated['hero_slides'];
        } elseif (! empty($validated['hero_images'])) {
            $payload['hero_images'] = $validated['hero_images'];
        }
        if (array_key_exists('badge', $validated)) {
            $payload['badge'] = (string) ($validated['badge'] ?? '');
        }
        if (array_key_exists('body', $validated)) {
            $payload['body'] = (string) ($validated['body'] ?? '');
        }
        if (array_key_exists('score', $validated)) {
            $payload['score'] = (string) ($validated['score'] ?? '');
        }
        if (array_key_exists('auto_copy', $validated)) {
            $payload['auto_copy'] = (bool) $validated['auto_copy'];
        } elseif (
            array_key_exists('badge', $payload)
            || array_key_exists('body', $payload)
            || array_key_exists('score', $payload)
            || array_key_exists('hero_slides', $payload)
        ) {
            $payload['auto_copy'] = false;
        }
        if (array_key_exists('shuffle_slides', $validated)) {
            $payload['shuffle_slides'] = (bool) $validated['shuffle_slides'];
        }

        $data = $marquee->save($payload);

        return response()->json([
            'status' => true,
            'message' => 'Marquee saved for Romper Lobby.',
            'data' => $this->payload($data),
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function payload(array $data): array
    {
        return [
            'hero_image' => $data['hero_image'] ?? null,
            'hero_images' => $data['hero_images'] ?? [],
            'hero_slides' => $data['hero_slides'] ?? [],
            'badge' => $data['badge'] ?? '',
            'body' => $data['body'] ?? '',
            'score' => $data['score'] ?? '',
            'auto_copy' => (bool) ($data['auto_copy'] ?? true),
            'shuffle_slides' => (bool) ($data['shuffle_slides'] ?? false),
            'updated_at' => $data['updated_at'] ?? null,
        ];
    }
}
