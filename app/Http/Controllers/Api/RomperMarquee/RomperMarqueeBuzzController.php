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
            'image_href' => 'nullable|string|max:2000',
            'link_url' => 'nullable|string|max:2000',
            'link_label' => 'nullable|string|max:80',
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

        $errors = [];
        $imageHref = trim((string) ($validated['image_href'] ?? ''));
        $linkUrl = trim((string) ($validated['link_url'] ?? ''));
        if ($imageHref !== '' && $buzz->normalizeHref($imageHref) === '') {
            $errors['image_href'] = ['Use an https URL or a site path that starts with /.'];
        }
        if ($linkUrl !== '' && $buzz->normalizeHref($linkUrl) === '') {
            $errors['link_url'] = ['Use an https URL or a site path that starts with /.'];
        }
        if ($errors !== []) {
            return response()->json([
                'status' => false,
                'message' => 'Check the URL. Use https:// or a path that starts with /.',
                'errors' => $errors,
            ], 422);
        }

        $data = $buzz->save(
            $greeting,
            $body,
            $request->file('image'),
            $request->boolean('remove_image'),
            $imageHref,
            $linkUrl,
            $validated['link_label'] ?? ''
        );

        return response()->json([
            'status' => true,
            'message' => 'Buzz content saved to Romper Marquee.',
            'data' => $data,
        ]);
    }
}
