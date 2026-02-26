<?php

namespace App\Http\Controllers;

use App\Models\Leagues;
use App\Models\LiveChatConfig;
use App\Models\LiveChatMessage;
use Illuminate\Http\Request;

class LiveChatAdminController extends Controller
{
    public function index()
    {
        $config = LiveChatConfig::getConfig();
        $leagues = Leagues::where('active', 1)->orderBy('league_name')->get();
        $messages = LiveChatMessage::orderByDesc('is_pinned')->orderByDesc('created_at')->paginate(50);
        return view('auth.admin.live-chat.index', compact('config', 'leagues', 'messages'));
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

    public function deleteMessage(LiveChatMessage $message)
    {
        $message->delete();
        return redirect()->route('live-chat.admin.index')->with('success', 'Message deleted.');
    }

    public function togglePin(LiveChatMessage $message)
    {
        $message->update(['is_pinned' => !$message->is_pinned]);
        return redirect()->route('live-chat.admin.index')->with('success', $message->is_pinned ? 'Message pinned.' : 'Message unpinned.');
    }

    public function toggleApproved(LiveChatMessage $message)
    {
        $message->update(['is_approved' => !$message->is_approved]);
        return redirect()->route('live-chat.admin.index')->with('success', $message->is_approved ? 'Message approved.' : 'Message hidden.');
    }

    public function clearChat()
    {
        $count = LiveChatMessage::count();
        LiveChatMessage::truncate();
        return redirect()->route('live-chat.admin.index')->with('success', $count ? "Chat cleared. {$count} message(s) removed." : 'Chat is already empty.');
    }

    public function bulkDeleteMessages(Request $request)
    {
        $ids = $request->input('ids', []);
        if (!is_array($ids)) {
            $ids = is_string($ids) ? array_filter(explode(',', $ids)) : [];
        }
        $ids = array_filter(array_map('intval', $ids));
        $count = LiveChatMessage::whereIn('id', $ids)->delete();
        return redirect()->route('live-chat.admin.index', ['tab' => 'chat'])->with('success', $count ? "{$count} message(s) deleted." : 'No messages selected.');
    }
}
