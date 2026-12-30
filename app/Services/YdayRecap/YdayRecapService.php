<?php

namespace App\Services\YdayRecap;

use App\Models\User;
use App\Repositories\YdayRecap\YdayRecapRepository;
use App\Services\MemberAccess\MemberAccessService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class YdayRecapService
{
    private const RESULTS = ['win' => 'Win', 'loss' => 'Loss', 'push' => 'Push'];

    public function __construct(
        private YdayRecapRepository $repository,
        private MemberAccessService $access
    ) {}

    public function build(?string $product, ?string $sport, ?User $user): array
    {
        $products = (array) config('yday_recap.products');
        $product = strtolower(trim((string) $product));
        if (! isset($products[$product])) {
            $product = array_key_first($products);
        }

        $boards = Cache::remember(
            "yday_recap:v1:{$product}",
            (int) config('yday_recap.cache_seconds', 300),
            fn () => $this->boards($product)
        );

        $sport = strtolower(trim((string) $sport));
        if (! isset($boards[$sport])) {
            $sport = array_key_first($boards);
        }

        $sports = [];
        foreach ($boards as $key => $board) {
            $sports[] = ['key' => $key, 'label' => $board['label']];
        }

        return [
            'product' => $product,
            'product_label' => $products[$product]['label'],
            'products' => array_map(fn ($p) => $p['label'], $products),
            'sport' => $sport,
            'sports' => $sports,
            'board' => $sport === null ? null : $boards[$sport],
            'preview_count' => (int) config('yday_recap.preview_count', 3),
            'offer' => $this->offer($user, $sport),
        ];
    }

    private function boards(string $product): array
    {
        $boards = [];
        foreach ((array) config("yday_recap.products.{$product}.sports") as $sport) {
            $board = $product === '4core' ? $this->fourCore($sport) : $this->twoMins($sport);
            if ($board !== null) {
                $boards[$sport] = $board;
            }
        }

        return $boards;
    }

    private function twoMins(string $sport): ?array
    {
        $sentinels = array_map('intval', (array) config('twomins_admin.sentinel_team_ids'));
        $rows = [];
        foreach ((array) config('twomins_admin.boards') as $board => $boardLabel) {
            foreach ($this->repository->twoMinsRows($sport, $board) as $row) {
                if (! empty($row->hidden) || in_array((int) $row->team_id, $sentinels, true) || ! $this->result($row)) {
                    continue;
                }
                $rows[(int) $row->id] = [$row, $board, $boardLabel];
            }
        }

        if (! $this->isFresh($sport, array_column($rows, 0))) {
            return null;
        }

        $teams = $this->repository->teams($this->ids(array_column($rows, 0), ['team_id', 'play_on']));
        $games = [];
        foreach ($rows as [$row, , $boardLabel]) {
            $team = $teams[(int) $row->team_id] ?? null;
            if (! $team) {
                continue;
            }
            $section = $row->category === 'Misc_ou' ? 'Misc' : (string) $row->category;
            $games[] = $this->game($row, $team, [
                'tag' => $boardLabel.' · '.$section,
                'play_on' => $this->teamRef($row->play_on ?? null, $teams),
                'details' => [
                    'Trend' => $row->the_category ?? null,
                    'Type' => $row->type ?? null,
                    'MRT' => $row->mrt ?? null,
                    '1 Loss' => $row->one_loss ?? null,
                    '2 Loss' => $row->two_loss ?? null,
                    'YTD' => $row->ytd ?? null,
                ],
            ]);
        }

        $board = reset($rows)[1];
        $url = config("twomins_admin.sports.{$sport}.public_url").($board === 'ou' ? 'ouy' : 'y');

        return $this->board($sport, $this->repository->twoMinsDate($sport, $board), $url, $games);
    }

    private function fourCore(string $sport): ?array
    {
        $cfg = config("yday_recap.four_core.{$sport}");
        $rows = $this->repository->fourCoreRows($sport)->filter(fn ($row) => $this->result($row))->values()->all();

        if (! $this->isFresh($sport, $rows)) {
            return null;
        }

        $teams = $this->repository->teams(
            $this->ids($rows, array_filter(['team_id', $cfg['foe'], $cfg['play_on']])),
            $cfg['team_key']
        );

        $games = [];
        foreach ($rows as $row) {
            $team = $teams[(int) $row->team_id] ?? null;
            if (! $team) {
                continue;
            }
            $games[] = $this->game($row, $team, [
                'foe' => $this->teamRef($row->{$cfg['foe']} ?? null, $teams),
                'play_on' => $cfg['play_on'] ? $this->teamRef($row->{$cfg['play_on']} ?? null, $teams) : '',
                'details' => [
                    'Home' => $row->home ?? null,
                    'Favs' => $row->favs ?? null,
                    'Away' => $row->away ?? null,
                    'Dogs' => $row->dogs ?? null,
                ],
            ]);
        }

        return $this->board($sport, $this->repository->fourCoreDate($sport), $cfg['url'], $games);
    }

    private function board(string $sport, ?string $date, string $url, array $games): ?array
    {
        if ($games === []) {
            return null;
        }
        $counts = array_count_values(array_column($games, 'result'));

        return [
            'label' => (string) config("twomins_admin.sports.{$sport}.label", strtoupper($sport)),
            'date' => preg_replace('/^(\d{1,2})\|(\d{1,2})$/', '$1/$2', $this->clean($date)),
            'wins' => $counts['Win'] ?? 0,
            'losses' => $counts['Loss'] ?? 0,
            'pushes' => $counts['Push'] ?? 0,
            'url' => $url,
            'games' => $games,
        ];
    }

    private function game(object $row, object $team, array $extra): array
    {
        $details = [];
        foreach ($extra['details'] as $label => $value) {
            $value = $this->clean($value);
            if ($value !== '' && $value !== '-') {
                $details[] = ['label' => $label, 'value' => $value];
            }
        }

        $logo = trim((string) ($team->logo ?? ''));

        return [
            'team' => $this->teamName($team),
            // Root-relative: this payload is cached and shared across hosts.
            'logo' => $logo === '' ? null : (preg_match('#^https?://#i', $logo) ? $logo : '/'.ltrim($logo, '/')),
            'line' => $this->clean($row->line ?? null),
            'result' => $this->result($row),
            'tag' => $extra['tag'] ?? '',
            'foe' => $extra['foe'] ?? '',
            'play_on' => $extra['play_on'] ?? '',
            'details' => $details,
        ];
    }

    private function offer(?User $user, ?string $sport): array
    {
        // Not hasPaidEntitlement(): with enforce off that counts every login as paid.
        if ($user && ($this->access->isAdmin($user) || $user->isPaid())) {
            $target = $sport;
            if ($target !== null && ! $this->access->canViewSport($user, $target)) {
                $target = $user->entitledSportsList()[0] ?? null;
            }

            return [
                'active' => true,
                'board_url' => '/2mins-matrix'.($target ? '?sport='.urlencode($target) : ''),
                'plans' => [],
            ];
        }

        $plans = [];
        foreach ((array) config('yday_recap.plans') as $code) {
            $plan = config("member_center.plans.{$code}");
            if (! is_array($plan)) {
                continue;
            }
            $query = ['plan' => $code];
            if ($sport !== null && $code === config('member_access.early_plan_code')) {
                $query['sport'] = $sport;
            }
            $checkout = '/subscriptions?'.http_build_query($query);

            $plans[] = [
                'code' => $code,
                'name' => (string) $plan['name'],
                'price' => config('member_center.currency_symbol', '$').rtrim(rtrim(number_format((float) $plan['price'], 2), '0'), '.'),
                'interval' => (string) ($plan['interval'] ?? 'day'),
                'tagline' => (string) ($plan['tagline'] ?? ''),
                'features' => array_values((array) ($plan['features'] ?? [])),
                'featured' => ! empty($plan['featured']),
                'url' => $user ? $checkout : '/login?redirect='.urlencode($checkout),
            ];
        }

        return ['active' => false, 'board_url' => null, 'plans' => $plans];
    }

    private function isFresh(string $sport, array $rows): bool
    {
        $newest = null;
        foreach ($rows as $row) {
            $stamp = ($row->updated_at ?? null) ?: ($row->created_at ?? null);
            if ($stamp && ($newest === null || $stamp > $newest)) {
                $newest = $stamp;
            }
        }

        return $newest !== null
            && Carbon::parse($newest)->gte(now()->subDays((int) config("yday_recap.max_age_days.{$sport}", 3)));
    }

    private function result(object $row): ?string
    {
        return self::RESULTS[strtolower(trim((string) ($row->status ?? '')))] ?? null;
    }

    private function ids(array $rows, array $columns): array
    {
        $ids = [];
        foreach ($rows as $row) {
            foreach ($columns as $column) {
                $value = trim((string) ($row->{$column} ?? ''));
                if (ctype_digit($value)) {
                    $ids[(int) $value] = (int) $value;
                }
            }
        }

        return array_values($ids);
    }

    private function teamRef($value, array $teams): string
    {
        $value = $this->clean($value);
        if ($value === '-') {
            return '';
        }
        if (ctype_digit($value)) {
            return isset($teams[(int) $value]) ? $this->teamName($teams[(int) $value]) : '';
        }

        return $value;
    }

    private function teamName(object $team): string
    {
        return $this->clean(($team->team_name ?? '') ?: ($team->team_fullname ?? ''));
    }

    private function clean($value): string
    {
        $text = preg_replace('/<[^>]*>/', ' ', (string) $value);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim((string) preg_replace('/[\s\x{00A0}]+/u', ' ', $text));
    }
}
