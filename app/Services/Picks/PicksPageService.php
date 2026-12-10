<?php

namespace App\Services\Picks;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PicksPageService
{
    public const SPORTS = ['NBA', 'NFL', 'MLB', 'NHL', 'NCAAFB', 'NCAABB', 'SOC', 'UFC'];

    public function __construct(
        protected StorefrontCatalogueService $storefront,
        protected PicksEntitlementService $entitlements
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function build(Request $request): array
    {
        $filters = $this->filtersFromRequest($request);
        $view = (string) ($request->query('view') ?: $request->input('view', 'active'));
        if ($view === 'cart') {
            $view = 'active';
        }
        if (! in_array($view, ['active', 'grading', 'purchase'], true)) {
            $view = 'active';
        }

        // Skip sports-DB pageMeta here — it was making every tab switch wait on RDS.
        // Grading filter shell uses catalogue sports/experts; rows load via API on open.
        $catalogue = $this->storefront->catalogue();
        $user = Auth::user();
        $experts = $this->expertsFromCatalogue($catalogue['picks']);

        $base = [
            'connectionError' => false,
            'connectionMessage' => '',
            'filters' => $filters,
            'view' => $view,
            'grading' => [
                'connectionError' => false,
                'connectionMessage' => '',
                'leagues' => array_map(
                    static fn (string $sport): array => [
                        'league_id' => $sport,
                        'league_abbreviation' => $sport,
                        'league_name' => $sport,
                    ],
                    self::SPORTS
                ),
                'experts' => $experts,
                'ratingTypes' => ['REG', 'STRONG', 'TOPPLAY', 'TOP PLAY'],
                'results' => ['PENDING', 'WIN', 'LOSS', 'PUSH', 'NO PLAY'],
                'wagers' => ['GAME', 'DRAW', 'TOTAL', 'TEAM TOTAL'],
            ],
            'experts' => $experts,
            'solos' => $this->filterSolos($catalogue['solos'], $filters),
            'multis' => $this->filterMultis($catalogue['multis'], $filters),
            'sports' => self::SPORTS,
            'expiryPayload' => $this->expiryPayload($catalogue['picks']),
            'soloCount' => 0,
            'multiCount' => 0,
            'catalogueSource' => $catalogue['source'],
            'packTotalPaw' => $catalogue['pack_total_paw'],
            'packTotalPrepaid' => $catalogue['pack_total_prepaid'],
            'reportRows' => $catalogue['report_rows'],
            'buyer' => [
                'name' => $user?->name ?? 'Guest',
                'member_ref' => $user?->id ? ('m-'.$user->id) : 'guest',
                'email' => $user?->email ?? '',
            ],
            'vipAssignmentUrl' => 'https://devexperts.sportsdataodds.com/admin/vip/assignment',
            'marqueeUrl' => url('/romper-marquee'),
            'vipOffer' => [
                'title' => (string) config('romper_marquee.purchase_special.title', '5-Pack'),
                'subtitle' => (string) config('romper_marquee.purchase_special.subtitle', ''),
                'vip_line' => (string) config('romper_marquee.purchase_special.vip_line', 'Marquee included'),
                'button' => (string) config('romper_marquee.purchase_special.button', 'Join VIP'),
                'save' => (string) config('romper_marquee.purchase_special.save', ''),
                'retail' => (string) config('romper_marquee.purchase_special.retail', '$140'),
                'prepaid' => (string) config('romper_marquee.purchase_special.prepaid', '$98'),
                'prepaid_note' => (string) config('romper_marquee.purchase_special.prepaid_note', '30% off'),
                'token_bonus' => (string) config('romper_marquee.purchase_special.token_bonus', 'Token Bonus TBD'),
                'pack' => array_values((array) config('romper_marquee.purchase_special.pack', [])),
            ],
            // The analysis is the product. It used to be printed here for every
            // pick on the board, so anyone logged in could read the write-ups
            // out of the page source without buying. It is now included only
            // for picks this member actually owns, decided server-side from
            // picks_orders — never from anything the page sends.
            'deliveryCatalogue' => array_map(function (array $pick): array {
                $owned = $this->entitlements->owns(
                    isset($pick['pick_id']) ? (string) $pick['pick_id'] : null,
                    isset($pick['group_key']) ? (string) $pick['group_key'] : null
                );

                return [
                    'id' => (string) ($pick['pick_id'] ?? $pick['group_key'] ?? ''),
                    'pick_id' => $pick['pick_id'] ?? null,
                    'group_key' => $pick['group_key'] ?? null,
                    'title' => (string) ($pick['title'] ?? ''),
                    'line' => (string) ($pick['line'] ?? ''),
                    'sport' => (string) ($pick['sport'] ?? ''),
                    'expert' => (string) ($pick['expert_name'] ?? ''),
                    'expert_photo' => (string) ($pick['expert_photo'] ?? ''),
                    'video_url' => (string) ($pick['video_url'] ?? ''),
                    'stars' => (int) ($pick['rating_number'] ?? $pick['stars'] ?? 0),
                    'rating_type' => (string) ($pick['rating_type'] ?? ''),
                    'analysis' => $owned ? (string) ($pick['analysis'] ?? '') : '',
                    'owned' => $owned,
                    'event_datetime' => (string) ($pick['event_datetime'] ?? $pick['kickoff'] ?? ''),
                    'price' => (float) ($pick['price'] ?? 0),
                    'price_prepaid' => (float) ($pick['price_prepaid'] ?? 0),
                    'l10' => (string) ($pick['l10'] ?? ''),
                    'yday' => (string) ($pick['yday'] ?? ''),
                ];
            }, $catalogue['picks']),
            // Sits beside catalogueSource: this reports whether the BOARD is
            // live, so it follows the catalogue switch, not the purchase one.
            'apiActive' => (bool) config('picks.catalogue_api_active'),
        ];
        $base['soloCount'] = count($base['solos']);
        $base['multiCount'] = count($base['multis']);

        return $base;
    }

    /**
     * @param  list<array<string, mixed>>  $picks
     * @return list<array{ecapper_id: mixed, name_text: string}>
     */
    private function expertsFromCatalogue(array $picks): array
    {
        $seen = [];
        $out = [];
        foreach ($picks as $pick) {
            $id = $pick['ecapper_id'] ?? $pick['expert_name'] ?? null;
            $key = (string) $id;
            if ($key === '' || isset($seen[$key])) {
                continue;
            }
            $seen[$key] = true;
            $out[] = [
                'ecapper_id' => $id,
                'name_text' => (string) ($pick['expert_name'] ?? $id),
            ];
        }

        return $out;
    }

    /**
     * @param  list<array<string, mixed>>  $solos
     * @param  array{sport: string, expert: string, type: string}  $filters
     * @return list<array<string, mixed>>
     */
    private function filterSolos(array $solos, array $filters): array
    {
        return array_values(array_filter($solos, function (array $pick) use ($filters) {
            if (($filters['type'] ?? 'ALL') === 'MULTI') {
                return false;
            }
            if (($filters['sport'] ?? 'ALL') !== 'ALL' && strtoupper((string) ($pick['sport'] ?? '')) !== $filters['sport']) {
                return false;
            }
            if (($filters['expert'] ?? 'ALL') !== 'ALL'
                && (string) ($pick['ecapper_id'] ?? '') !== (string) $filters['expert']
                && (string) ($pick['expert_name'] ?? '') !== (string) $filters['expert']) {
                return false;
            }

            return true;
        }));
    }

    /**
     * @param  array<string, list<array<string, mixed>>>  $multis
     * @param  array{sport: string, expert: string, type: string}  $filters
     * @return array<string, list<array<string, mixed>>>
     */
    private function filterMultis(array $multis, array $filters): array
    {
        if (($filters['type'] ?? 'ALL') === 'SOLO') {
            return [];
        }

        $out = [];
        foreach ($multis as $key => $legs) {
            $first = $legs[0] ?? [];
            if (($filters['sport'] ?? 'ALL') !== 'ALL' && strtoupper((string) ($first['sport'] ?? '')) !== $filters['sport']) {
                continue;
            }
            if (($filters['expert'] ?? 'ALL') !== 'ALL'
                && (string) ($first['ecapper_id'] ?? '') !== (string) $filters['expert']
                && (string) ($first['expert_name'] ?? '') !== (string) $filters['expert']) {
                continue;
            }
            $out[$key] = $legs;
        }

        return $out;
    }

    /**
     * @return array{sport: string, expert: string, type: string}
     */
    private function filtersFromRequest(Request $request): array
    {
        return [
            'sport' => strtoupper((string) $request->query('sport', 'ALL')),
            'expert' => (string) $request->query('expert', 'ALL'),
            'type' => strtoupper((string) $request->query('type', 'ALL')),
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $allPicks
     * @return list<array{id: mixed, exp: int}>
     */
    private function expiryPayload(array $allPicks): array
    {
        return array_map(static function (array $pick) {
            $exp = ! empty($pick['expiration_date'])
                ? strtotime((string) $pick['expiration_date'])
                : 0;

            return [
                'id' => $pick['pick_id'] ?? $pick['group_key'] ?? null,
                'exp' => $exp ?: 0,
            ];
        }, $allPicks);
    }

    public static function sportIcon(?string $sport): string
    {
        $map = [
            'NBA' => '🏀',
            'NFL' => '🏈',
            'MLB' => '⚾',
            'NHL' => '🏒',
            'NCAAFB' => '🏈',
            'NCAABB' => '🏀',
            'SOC' => '⚽',
            'UFC' => '🥊',
        ];

        return $map[strtoupper((string) $sport)] ?? '🎯';
    }

    /** Initials for avatar fallback when headshot is missing. */
    public static function expertInitials(?string $name, mixed $ecapperId = null): string
    {
        $name = trim((string) $name);
        if ($name !== '') {
            $parts = preg_split('/\s+/', $name) ?: [];
            if (count($parts) >= 2) {
                return strtoupper(substr($parts[0], 0, 1).substr($parts[1], 0, 1));
            }

            return strtoupper(substr($name, 0, min(2, strlen($name))));
        }

        $id = trim((string) $ecapperId);

        return $id !== '' ? strtoupper(substr($id, 0, min(2, strlen($id)))) : '?';
    }

    public static function stars($rating): string
    {
        $n = max(0, min(5, (int) $rating));

        return str_repeat('★', $n).str_repeat('☆', 5 - $n);
    }

    public static function pawPrice($price): string
    {
        return '$'.number_format((float) $price);
    }

    public static function prepaidPrice($price, $prepaid = null): string
    {
        $amount = $prepaid !== null ? (float) $prepaid : round((float) $price * 0.70, 2);

        return '$'.number_format($amount);
    }

    public static function timeRemaining(?string $expirationDate): string
    {
        if (! $expirationDate) {
            return '';
        }

        $diff = strtotime($expirationDate) - time();
        if ($diff <= 0) {
            return '<span class="expired-tag">Expired</span>';
        }
        if ($diff < 3600) {
            return '<span class="expiring-tag">⚡ '.round($diff / 60).'m left</span>';
        }
        if ($diff < 86400) {
            return '<span class="expiring-soon">🕐 '.round($diff / 3600).'h left</span>';
        }

        return '';
    }

    public static function buyUrl($pickId, string $type): string
    {
        return route('picks.cart', [
            'add' => $pickId,
            'pricing' => $type === 'P' ? 'prepaid' : 'paw',
        ]);
    }
}
