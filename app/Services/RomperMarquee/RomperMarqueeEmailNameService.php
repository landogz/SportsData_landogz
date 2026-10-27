<?php

namespace App\Services\RomperMarquee;

class RomperMarqueeEmailNameService
{
    public function firstName(?string $name, ?string $email = null): string
    {
        $name = trim((string) $name);
        if ($name !== '') {
            $parts = preg_split('/\s+/', $name) ?: [];

            return trim((string) ($parts[0] ?? $name));
        }

        $local = strstr((string) $email, '@', true);

        return is_string($local) ? trim($local) : '';
    }

    public function inject(string $html, string $firstName): string
    {
        $firstName = trim($firstName);
        $safe = htmlspecialchars($firstName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        $replaced = preg_replace(
            '/(<div class="rme-hero-name"[^>]*>)(.*?)(<\/div>)/s',
            '$1'.$safe.'$3',
            $html,
            1
        );

        return is_string($replaced) ? $replaced : $html;
    }
}
