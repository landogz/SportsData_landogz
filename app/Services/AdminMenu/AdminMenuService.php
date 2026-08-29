<?php

namespace App\Services\AdminMenu;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class AdminMenuService
{
    /**
     * Full mega-menu payload for the current admin user.
     *
     * @return array{groups: list<array<string, mixed>>, flat: list<array<string, mixed>>}
     */
    public function forUser(?Authenticatable $user = null): array
    {
        $user = $user ?? Auth::user();
        if (!$user || ($user->privilege ?? '') === 'User') {
            return ['groups' => [], 'flat' => []];
        }

        $cfg = config('admin_menu', []);
        $groupsCfg = is_array($cfg['groups'] ?? null) ? $cfg['groups'] : [];
        $groups = [];
        $flat = [];

        foreach ($groupsCfg as $group) {
            if (!is_array($group)) {
                continue;
            }

            $groupGate = (string) ($group['gate'] ?? '');
            if ($groupGate !== '' && !$this->passesGate($groupGate, $user)) {
                continue;
            }

            $items = [];
            foreach (($group['items'] ?? []) as $item) {
                if (!is_array($item)) {
                    continue;
                }

                $itemGate = (string) ($item['gate'] ?? $groupGate);
                if ($itemGate !== '' && !$this->passesGate($itemGate, $user)) {
                    continue;
                }

                $resolved = $this->resolveItem($item, (string) ($group['label'] ?? ''), (string) ($group['key'] ?? ''));
                if ($resolved === null) {
                    continue;
                }

                $items[] = $resolved;
                $flat[] = $resolved;
            }

            if ($items === []) {
                continue;
            }

            $groups[] = [
                'key' => (string) ($group['key'] ?? ''),
                'label' => (string) ($group['label'] ?? ''),
                'icon' => (string) ($group['icon'] ?? 'bi-folder'),
                'items' => $items,
            ];
        }

        return [
            'groups' => $groups,
            'flat' => $flat,
        ];
    }

    /**
     * @param  array<string, mixed>  $item
     * @return array{id:string,label:string,group:string,group_key:string,href:string,icon:string,keywords:string}|null
     */
    private function resolveItem(array $item, string $groupLabel, string $groupKey): ?array
    {
        $label = trim((string) ($item['label'] ?? ''));
        if ($label === '') {
            return null;
        }

        $href = null;
        $routeName = trim((string) ($item['route'] ?? ''));
        if ($routeName !== '') {
            if (!Route::has($routeName)) {
                return null;
            }
            try {
                $href = route($routeName);
            } catch (\Throwable $e) {
                return null;
            }
        } else {
            $url = trim((string) ($item['url'] ?? ''));
            if ($url === '') {
                return null;
            }
            $href = str_starts_with($url, 'http://') || str_starts_with($url, 'https://')
                ? $url
                : url($url);
        }

        $keywords = $item['keywords'] ?? [];
        if (!is_array($keywords)) {
            $keywords = [];
        }
        $keywordStr = strtolower(trim(implode(' ', array_map('strval', $keywords))));

        $icon = trim((string) ($item['icon'] ?? 'bi-link-45deg'));
        if ($icon !== '' && !str_starts_with($icon, 'bi-') && !str_starts_with($icon, 'fa')) {
            $icon = 'bi-' . ltrim($icon, '-');
        }

        $id = $groupKey . ':' . strtolower(preg_replace('/[^a-z0-9]+/i', '-', $label) ?? 'item');

        return [
            'id' => $id,
            'label' => $label,
            'group' => $groupLabel,
            'group_key' => $groupKey,
            'href' => $href,
            'icon' => $icon,
            'keywords' => $keywordStr,
        ];
    }

    private function passesGate(string $gate, Authenticatable $user): bool
    {
        if ($gate === 'mailbox') {
            $allowed = config('admin_menu.mailbox_emails', []);
            if (!is_array($allowed)) {
                return false;
            }
            $email = strtolower(trim((string) ($user->email ?? '')));

            return $email !== '' && in_array($email, array_map('strtolower', $allowed), true);
        }

        return true;
    }
}
