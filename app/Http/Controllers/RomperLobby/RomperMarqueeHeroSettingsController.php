<?php

namespace App\Http\Controllers\RomperLobby;

use App\Http\Controllers\Controller;
use App\Services\RomperLobby\RomperMarqueeContentService;
use Illuminate\Contracts\View\View;

class RomperMarqueeHeroSettingsController extends Controller
{
    public function index(RomperMarqueeContentService $marquee): View
    {
        $content = $marquee->get();

        return view('auth.admin.romper-lobby.marquee-heroes', [
            'selected' => $content['hero_images'] ?? [],
            'updatedAt' => $content['updated_at'] ?? null,
        ]);
    }
}
