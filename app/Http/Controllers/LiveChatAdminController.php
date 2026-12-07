<?php

namespace App\Http\Controllers;

use App\Models\Leagues;
use App\Models\LiveChatConfig;
use App\Models\LiveChatMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LiveChatAdminController extends Controller
{
    public function index()
    {
        $config = LiveChatConfig::getConfig();
        $leagues = Leagues::where('active', 1)->orderBy('league_name')->get();
        $messages = LiveChatMessage::orderByDesc('is_pinned')->orderByDesc('created_at')->paginate(50);
        $stats = $this->queueStats();

        return view('auth.admin.live-chat.index', compact('config', 'leagues', 'messages', 'stats'));
    }

    /**
     * Live moderation queue (latest 50) — polled by admin Chat tab without full page reload.
     */
    public function moderationQueue(): JsonResponse
    {
        $config = LiveChatConfig::getConfig();
        $host = trim(strtolower((string) ($config->host_name ?? '')));
        $messages = LiveChatMessage::query()
            ->orderByDesc('is_pinned')
            ->orderByDesc('created_at')
            ->limit(50)
            ->get();

        $payload = $messages->map(function (LiveChatMessage $m) use ($host) {
            $name = (string) ($m->user_name ?? $m->user_identifier ?? '—');

            return [
                'id' => $m->id,
                'user_name' => $name,
                'message' => (string) $m->message,
                'message_short' => Str::limit((string) $m->message, 80),
                'message_search' => Str::limit((string) $m->message, 200),
                'is_pinned' => (bool) $m->is_pinned,
                'is_approved' => (bool) $m->is_approved,
                'is_host' => $host !== '' && trim(strtolower($name)) === $host,
                'created_at' => optional($m->created_at)->format('m/d/y H:i'),
                'updated_ts' => optional($m->updated_at)->timestamp ?? 0,
            ];
        })->values();

        $fingerprint = md5($payload->map(function ($row) {
            return $row['id'].':'.(int) $row['is_pinned'].':'.(int) $row['is_approved'].':'.$row['updated_ts'];
        })->implode('|'));

        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => [
                'fingerprint' => $fingerprint,
                'stats' => $this->queueStats(),
                'messages' => $payload,
            ],
        ]);
    }

    public function updateConfig(Request $request)
    {
        $validated = $request->validate([
            'title'            => 'required|string|max:100',
            'host_name'        => 'required|string|max:100',
            'league_id'        => 'nullable|exists:leagues,id',
            'left_title'       => 'nullable|string|max:200',
            'left_description' => 'nullable|string|max:10000',
            'youtube_embed'    => 'nullable|string|max:500',
            'is_live'          => 'boolean',
        ]);
        $validated['is_live'] = $request->boolean('is_live');
        $validated['league_id'] = $request->input('league_id') ?: null;
        $validated['youtube_embed'] = $request->input('youtube_embed') ? trim($request->input('youtube_embed')) : null;

        $config = LiveChatConfig::getConfig();
        $config->update($validated);

        return redirect()->route('live-chat.admin.index')->with('success', 'Live chat settings updated.');
    }

    public function deleteMessage(Request $request, LiveChatMessage $message)
    {
        $message->delete();

        return $this->chatActionResponse($request, 'Message deleted.');
    }

    public function togglePin(Request $request, LiveChatMessage $message)
    {
        // Only one pinned message at a time — pinning this unpins every other row.
        if (! $message->is_pinned) {
            LiveChatMessage::query()
                ->where('is_pinned', true)
                ->where('id', '!=', $message->id)
                ->update(['is_pinned' => false]);
            $message->update(['is_pinned' => true]);
        } else {
            $message->update(['is_pinned' => false]);
        }

        return $this->chatActionResponse(
            $request,
            $message->is_pinned ? 'Message pinned.' : 'Message unpinned.',
            ['id' => $message->id, 'is_pinned' => (bool) $message->is_pinned]
        );
    }

    public function toggleApproved(Request $request, LiveChatMessage $message)
    {
        $message->update(['is_approved' => ! $message->is_approved]);

        return $this->chatActionResponse(
            $request,
            $message->is_approved ? 'Message approved.' : 'Message hidden.',
            ['id' => $message->id, 'is_approved' => (bool) $message->is_approved]
        );
    }

    public function clearChat(Request $request)
    {
        $count = LiveChatMessage::count();
        LiveChatMessage::truncate();

        return $this->chatActionResponse(
            $request,
            $count ? "Chat cleared. {$count} message(s) removed." : 'Chat is already empty.'
        );
    }

    public function bulkDeleteMessages(Request $request)
    {
        $ids = $request->input('ids', []);
        if (! is_array($ids)) {
            $ids = is_string($ids) ? array_filter(explode(',', $ids)) : [];
        }
        $ids = array_filter(array_map('intval', $ids));
        $count = LiveChatMessage::whereIn('id', $ids)->delete();

        return $this->chatActionResponse(
            $request,
            $count ? "{$count} message(s) deleted." : 'No messages selected.'
        );
    }

    /**
     * @return array{total:int,pinned:int,hidden:int}
     */
    private function queueStats(): array
    {
        return [
            'total' => LiveChatMessage::count(),
            'pinned' => LiveChatMessage::where('is_pinned', true)->count(),
            'hidden' => LiveChatMessage::where('is_approved', false)->count(),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function chatActionResponse(Request $request, string $message, array $data = []): JsonResponse|RedirectResponse
    {
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => true,
                'message' => $message,
                'data' => array_merge(['stats' => $this->queueStats()], $data),
            ]);
        }

        return redirect()
            ->route('live-chat.admin.index', ['tab' => 'chat'])
            ->with('success', $message);
    }
}
