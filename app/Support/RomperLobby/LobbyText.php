<?php

namespace App\Support\RomperLobby;

class LobbyText
{
    /**
     * Normalize copy that reaches the lobby from feeds, e-mails or older saves.
     *
     * Those sources arrive with HTML entities such as `&#039;` — sometimes
     * double-encoded — which Blade escapes again and prints literally. Decode
     * until stable, drop markup, then tidy spacing while keeping line breaks.
     *
     * @param  mixed  $value
     */
    public static function plain($value): string
    {
        $text = (string) $value;

        for ($i = 0; $i < 3; $i++) {
            $decoded = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if ($decoded === $text) {
                break;
            }
            $text = $decoded;
        }

        $text = strip_tags($text);
        $text = str_replace(["\r\n", "\r", "\xc2\xa0"], ["\n", "\n", ' '], $text);
        $text = preg_replace('/[ \t]+/', ' ', $text) ?? $text;

        return trim($text);
    }
}
