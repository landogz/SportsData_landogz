<?php

namespace App\Http\Controllers\RomperLobby;

use App\Http\Controllers\Controller;
use App\Services\RomperLobby\RomperBuzzContentService;
use App\Services\RomperLobby\RomperMarqueeContentService;
use App\Services\RomperMarquee\RomperMarqueeBuzzContentService;
use App\Services\RomperMarquee\RomperMarqueeEmailSendService;
use App\Services\RomperMarquee\RomperMarqueeFeaturedLineService;
use Illuminate\Contracts\View\View;

class RomperMarqueeHeroSettingsController extends Controller
{
    public function index(
        RomperMarqueeContentService $marquee,
        RomperBuzzContentService $buzz,
        RomperMarqueeBuzzContentService $marqueeBuzz,
        RomperMarqueeFeaturedLineService $featuredLine,
        RomperMarqueeEmailSendService $marqueeEmail
    ): View {
        // Editable fields come from storage (not live ESPN overlay).
        $content = $marquee->getStored();
        $buzzContent = $buzz->get();
        $marqueeBuzzContent = $marqueeBuzz->get();
        $featuredPickLine = $featuredLine->get();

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
            'marqueeBuzzGreeting' => $marqueeBuzzContent['greeting'] ?? '',
            'marqueeBuzzBody' => $marqueeBuzzContent['body'] ?? '',
            'marqueeBuzzImage' => $marqueeBuzzContent['image_url'] ?? '',
            'marqueeBuzzImageHref' => $marqueeBuzzContent['image_href'] ?? '',
            'marqueeBuzzLinkUrl' => $marqueeBuzzContent['link_url'] ?? '',
            'marqueeBuzzLinkLabel' => $marqueeBuzzContent['link_label'] ?? '',
            'featuredLinePrice' => $featuredPickLine['price'] ?? '',
            'featuredLineType' => $featuredPickLine['wager_type'] ?? '',
            'featuredLineBeat' => $featuredPickLine['line'] ?? '',
            'emailContacts' => $marqueeEmail->contacts(),
        ]);
    }
}
