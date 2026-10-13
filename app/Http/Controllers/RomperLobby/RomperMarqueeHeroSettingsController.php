<?php

namespace App\Http\Controllers\RomperLobby;

use App\Http\Controllers\Controller;
use App\Services\RomperLobby\RomperBuzzContentService;
use App\Services\RomperLobby\RomperMarqueeContentService;
use Illuminate\Contracts\View\View;

class RomperMarqueeHeroSettingsController extends Controller
{
    public function index(
        RomperMarqueeContentService $marquee,
        RomperBuzzContentService $buzz
    ): View {
        // Editable fields come from storage (not live ESPN overlay).
        $content = $marquee->getStored();
        $buzzContent = $buzz->get();

        return view('auth.admin.romper-lobby.marquee-heroes', [
            'selected' => $content['hero_images'] ?? [],
            'heroSlides' => $content['hero_slides'] ?? [],
            'updatedAt' => $content['updated_at'] ?? null,
            'badge' => $content['badge'] ?? '',
            'body' => $content['body'] ?? '',
            'score' => $content['score'] ?? '',
            'autoCopy' => (bool) ($content['auto_copy'] ?? true),
            'shuffleSlides' => (bool) ($content['shuffle_slides'] ?? false),
            'buzzGreeting' => $buzzContent['greeting'] ?? '',
            'buzzBody' => $buzzContent['body'] ?? '',
        ]);
    }
}
