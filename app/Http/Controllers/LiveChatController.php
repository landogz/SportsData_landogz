<?php

namespace App\Http\Controllers;

use App\Models\LiveChatConfig;
use App\Models\LiveChatMessage;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class LiveChatController extends Controller
{
    public function show()
    {
        $config = LiveChatConfig::getConfig();
        return view('live-chat.show', compact('config'));
    }

    public function store(Request $request)
    {
        $config = LiveChatConfig::getConfig();
        if (!$config->is_live) {
            return response()->json(['ok' => false, 'message' => 'Chat is currently closed.'], 403);
        }

        try {
            $validated = $request->validate([
                'user_name' => 'nullable|string|max:100',
                'message'   => 'required|string|max:500',
            ]);
        } catch (ValidationException $e) {
            $errors = $e->errors();
            $first = $errors ? reset($errors) : [];
            $message = is_array($first) ? ($first[0] ?? 'The given data was invalid.') : 'The given data was invalid.';
            return response()->json([
                'ok'      => false,
                'message' => $message,
                'errors'  => $errors,
                'debug'   => config('app.debug') ? ['received_message' => $request->has('message'), 'content_type' => $request->header('Content-Type')] : null,
            ], 422);
        }

        $userIdentifier = 'Guest ' . (auth()->id() ?? rand(100, 999));
        $userName = $validated['user_name'] ?? $userIdentifier;

        // When logged in, always use the authenticated user's name (ignore request)
        if (auth()->check()) {
            $userName = trim(auth()->user()->name ?? auth()->user()->email ?? 'User');
            $userName = $userName === '' ? 'User' : \Str::limit($userName, 100, '');
        }

        $messageText = trim($validated['message'] ?? '');
        if ($messageText === '') {
            return response()->json(['ok' => false, 'message' => 'The message field is required.'], 422);
        }

        LiveChatMessage::create([
            'user_identifier' => $userIdentifier,
            'user_name'       => $userName,
            'message'         => $messageText,
            'is_approved'     => true,
        ]);

        return response()->json(['ok' => true]);
    }

    public function messages(Request $request)
    {
        $afterId = (int) $request->query('after_id', 0);
        $full = $request->boolean('full') || $afterId === 0;
        $config = LiveChatConfig::getConfig();

        if ($full) {
            // Always include pinned rows + latest 100 so pin/unpin syncs without missing older pins.
            $recentIds = LiveChatMessage::approved()
                ->where('is_pinned', false)
                ->orderByDesc('id')
                ->limit(100)
                ->pluck('id');

            $messages = LiveChatMessage::approved()
                ->where(function ($q) use ($recentIds) {
                    $q->where('is_pinned', true);
                    if ($recentIds->isNotEmpty()) {
                        $q->orWhereIn('id', $recentIds);
                    }
                })
                ->orderByDesc('is_pinned')
                ->orderBy('created_at')
                ->get();
        } else {
            $messages = LiveChatMessage::approved()->where('id', '>', $afterId)->orderBy('id')->get();
        }

        $messagesArray = $messages->map(fn ($m) => [
            'id'         => $m->id,
            'user_name'  => $m->user_name ?? $m->user_identifier,
            'message'    => $m->message,
            'is_pinned'  => (bool) $m->is_pinned,
            'created_at' => $m->created_at->toIso8601String(),
        ])->values()->all();

        if ($full && count($messagesArray) === 0 && $config->host_name) {
            $messagesArray[] = [
                'id'         => 0,
                'user_name'  => $config->host_name,
                'message'    => 'Welcome to ' . ($config->title ?: 'SportsData Interactive') . '! Ask your questions below.',
                'is_pinned'  => false,
                'created_at' => now()->toIso8601String(),
            ];
        }

        $fingerprint = md5(collect($messagesArray)->map(function ($row) {
            return $row['id'].':'.((! empty($row['is_pinned'])) ? '1' : '0');
        })->implode('|'));

        return response()->json([
            'config'   => [
                'title'    => $config->title,
                'host_name'=> $config->host_name,
                'is_live'  => $config->is_live,
            ],
            'fingerprint' => $fingerprint,
            'messages' => $messagesArray,
        ]);
    }
}
