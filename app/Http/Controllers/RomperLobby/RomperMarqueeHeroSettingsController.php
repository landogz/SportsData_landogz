<?php

namespace App\Http\Controllers\RomperLobby;

use App\Http\Controllers\Controller;
use App\Services\RomperLobby\RomperMarqueeContentService;
use Illuminate\Contracts\View\View;

class RomperMarqueeHeroSettingsController extends Controller
{
    public function index(RomperMarqueeContentService $marquee): View
    {
        // Editable fields come from storage (not live ESPN overlay).
        $content = $marquee->getStored();

        return view('auth.admin.romper-lobby.marquee-heroes', [
            'selected' => $content['hero_images'] ?? [],
            'updatedAt' => $content['updated_at'] ?? null,
            'badge' => $content['badge'] ?? '',
            'body' => $content['body'] ?? '',
            'score' => $content['score'] ?? '',
            'autoCopy' => (bool) ($content['auto_copy'] ?? true),
        ]);
    }
}
