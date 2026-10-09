<?php

namespace App\Http\Controllers\Docs;

use App\Http\Controllers\Controller;
use Illuminate\Http\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class DocsPageController extends Controller
{
    /**
     * Public shareable HTML masters (Coach / Tim). Whitelist only.
     *
     * @var array<string, string>
     */
    private const PAGES = [
        'membership-activity-master' => 'membership-activity-master.html',
        'member-access-ecosystem' => 'member-access-ecosystem.html',
        'member-access-map' => 'member-access-map.html',
        'plasma-views-master' => 'plasma-views-master.html',
    ];

    public function show(string $slug): Response
    {
        $slug = strtolower(preg_replace('/\.html$/i', '', $slug) ?? '');

        if (! isset(self::PAGES[$slug])) {
            throw new NotFoundHttpException('Doc not found.');
        }

        $file = self::PAGES[$slug];
        $path = $this->resolvePath($file);

        if ($path === null) {
            throw new NotFoundHttpException('Doc file missing on server.');
        }

        return response(
            file_get_contents($path),
            200,
            [
                'Content-Type' => 'text/html; charset=UTF-8',
                'Cache-Control' => 'public, max-age=300',
            ]
        );
    }

    private function resolvePath(string $file): ?string
    {
        $candidates = [
            public_path('docs/' . $file),
            base_path('docs/' . $file),
        ];

        foreach ($candidates as $path) {
            if (is_file($path) && is_readable($path)) {
                return $path;
            }
        }

        return null;
    }
}
