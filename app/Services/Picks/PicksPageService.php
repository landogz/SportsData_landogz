<?php

namespace App\Services\Picks;

use App\Repositories\Picks\PicksRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PicksPageService
{
    public const SPORTS = ['NBA', 'NFL', 'MLB', 'NHL', 'NCAAFB', 'NCAABB', 'SOC', 'UFC'];

    public function __construct(
        protected PicksRepository $repository
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function build(Request $request): array
    {
        $filters = $this->filtersFromRequest($request);
        $view = (string) $request->query('view', 'active');
        if (! in_array($view, ['active', 'grading'], true)) {
            $view = 'active';
        }

        $grading = app(PicksGradingService::class)->pageMeta();

        $empty = [
            'connectionError' => true,
            'connectionMessage' => '',
            'filters' => $filters,
            'view' => $view,
            'grading' => $grading,
            'experts' => [],
            'solos' => [],
            'multis' => [],
            'sports' => self::SPORTS,
            'expiryPayload' => [],
            'soloCount' => 0,
            'multiCount' => 0,
        ];

        $status = $this->repository->connectionStatus();
        if (! $status['ok']) {
            $empty['connectionMessage'] = $status['message'];
            $empty['grading']['connectionError'] = true;
            $empty['grading']['connectionMessage'] = $status['message'];

            return $empty;
        }

        try {
            $experts = $this->repository->expertsForDropdown();

            if ($view === 'grading') {
                return [
                    'connectionError' => false,
                    'connectionMessage' => '',
                    'filters' => $filters,
                    'view' => $view,
                    'grading' => array_merge($grading, ['experts' => $experts]),
                    'experts' => $experts,
                    'solos' => [],
                    'multis' => [],
                    'sports' => self::SPORTS,
                    'expiryPayload' => [],
                    'soloCount' => 0,
                    'multiCount' => 0,
                ];
            }

            $now = Carbon::now()->format('Y-m-d H:i:s');
            $allPicks = $this->repository->activePicks($filters, $now);
            $grouped = $this->groupPicks($allPicks);

            return [
                'connectionError' => false,
                'connectionMessage' => '',
                'filters' => $filters,
                'view' => $view,
                'grading' => array_merge($grading, ['experts' => $experts]),
                'experts' => $experts,
                'solos' => $grouped['solos'],
                'multis' => $grouped['multis'],
                'sports' => self::SPORTS,
                'expiryPayload' => $this->expiryPayload($allPicks),
                'soloCount' => count($grouped['solos']),
                'multiCount' => count($grouped['multis']),
            ];
        } catch (\Throwable $e) {
            if (config('app.debug')) {
                $empty['connectionMessage'] = 'Unable to load picks: '.$e->getMessage();
            } else {
                $empty['connectionMessage'] = 'Unable to load picks right now. Please try again shortly.';
            }
            $empty['grading']['connectionError'] = true;
            $empty['grading']['connectionMessage'] = $empty['connectionMessage'];

            return $empty;
        }
    }

    /**
     * @return array{sport: string, expert: string, type: string}
     */
    private function filtersFromRequest(Request $request): array
    {
        return [
            'sport'  => strtoupper((string) $request->query('sport', 'ALL')),
            'expert' => (string) $request->query('expert', 'ALL'),
            'type'   => strtoupper((string) $request->query('type', 'ALL')),
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $allPicks
     * @return array{solos: list<array<string, mixed>>, multis: array<string, list<array<string, mixed>>>}
     */
    private function groupPicks(array $allPicks): array
    {
        $solos = [];
        $multis = [];

        foreach ($allPicks as $pick) {
            if ((int) ($pick['ticket_type'] ?? 0) === 2 && ! empty($pick['group_key'])) {
                $multis[(string) $pick['group_key']][] = $pick;
            } else {
                $solos[] = $pick;
            }
        }

        return ['solos' => $solos, 'multis' => $multis];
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
                'id'  => $pick['pick_id'] ?? null,
                'exp' => $exp ?: 0,
            ];
        }, $allPicks);
    }

    public static function sportIcon(?string $sport): string
    {
        $map = [
            'NBA'    => '🏀',
            'NFL'    => '🏈',
            'MLB'    => '⚾',
            'NHL'    => '🏒',
            'NCAAFB' => '🏈',
            'NCAABB' => '🏀',
            'SOC'    => '⚽',
            'UFC'    => '🥊',
        ];

        return $map[strtoupper((string) $sport)] ?? '🎯';
    }

    public static function stars($rating): string
    {
        $n = max(0, min(5, (int) $rating));

        return str_repeat('★', $n) . str_repeat('☆', 5 - $n);
    }

    public static function pawPrice($price): string
    {
        return '$' . number_format((float) $price);
    }

    public static function prepaidPrice($price): string
    {
        return '$' . number_format((float) $price * 0.80);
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
            return '<span class="expiring-tag">⚡ ' . round($diff / 60) . 'm left</span>';
        }
        if ($diff < 86400) {
            return '<span class="expiring-soon">🕐 ' . round($diff / 3600) . 'h left</span>';
        }

        return '';
    }

    public static function buyUrl($pickId, string $type): string
    {
        return '/checkout?pick_id=' . urlencode((string) $pickId) . '&type=' . urlencode($type);
    }
}
