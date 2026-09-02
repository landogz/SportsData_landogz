<?php

namespace App\Services\AdminHome;

use App\Repositories\AdminHome\AdminHomeRepository;
use Illuminate\Support\Facades\Route;

class AdminHomeService
{
    public function __construct(
        protected AdminHomeRepository $repository
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function page(): array
    {
        $users = $this->repository->userCounts();
        $subs = $this->repository->subscriptionCounts();
        $orders = $this->repository->orderCounts();
        $emailCount = $this->repository->emailListCount();
        $fourDCount = $this->repository->twominutes4dCount();
        $last4d = $this->repository->last4dActivityAt();
        $loggedIn24h = $this->repository->loggedInLast24hCount();
        $inmateExpired = $this->repository->inmateExpiredCount();

        $adminPct = $users['total'] > 0
            ? (int) round(($users['admins'] / $users['total']) * 100)
            : 0;
        $memberPct = max(0, 100 - $adminPct);

        $membershipTotal = max(1, $subs['active'] + $subs['expired'] + $subs['none']);
        $membershipBars = [
            'active' => (int) round(($subs['active'] / $membershipTotal) * 100),
            'expired' => (int) round(($subs['expired'] / $membershipTotal) * 100),
            'none' => (int) round(($subs['none'] / $membershipTotal) * 100),
        ];

        return [
            'kpis' => $this->kpis($users, $subs, $orders, $fourDCount, $loggedIn24h, $inmateExpired, $adminPct, $memberPct, $last4d),
            'alerts' => $this->alerts($subs, $emailCount, $fourDCount, $last4d, $inmateExpired),
            'quick_actions' => $this->quickActions(),
            'activity' => $this->activity(),
            'membership' => [
                'counts' => $subs,
                'bars' => $membershipBars,
            ],
            'modules' => $this->modules(),
            'clock' => now()->timezone(config('app.timezone'))->format('D, M j · g:i A'),
        ];
    }

    /**
     * @param  array{total:int,admins:int,members:int}  $users
     * @param  array{active:int,expired:int,none:int}  $subs
     * @param  array{total:int,today:int}  $orders
     * @return array<int, array<string, mixed>>
     */
    private function kpis(
        array $users,
        array $subs,
        array $orders,
        int $fourDCount,
        int $loggedIn24h,
        int $inmateExpired,
        int $adminPct,
        int $memberPct,
        $last4d
    ): array {
        return [
            [
                'label' => 'Accounts',
                'value' => $users['total'],
                'meta' => $users['admins'] . ' admin · ' . $users['members'] . ' member',
                'icon' => 'bi-people',
                'tone' => 'navy',
                'url' => $this->usersUrl(),
                'alert' => false,
                'bar' => ['admin' => $adminPct, 'member' => $memberPct],
            ],
            [
                'label' => 'Active plans',
                'value' => $subs['active'],
                'meta' => 'live subscriptions',
                'icon' => 'bi-shield-check',
                'tone' => 'green',
                'url' => $this->usersUrl('active', 'user'),
                'alert' => false,
            ],
            [
                'label' => 'Expired plans',
                'value' => $subs['expired'],
                'meta' => $subs['none'] . ' members with no plan',
                'icon' => 'bi-exclamation-triangle',
                'tone' => 'orange',
                'url' => $this->usersUrl('expired', 'user'),
                'alert' => $subs['expired'] > 0,
            ],
            [
                'label' => 'Inmate expired',
                'value' => $inmateExpired,
                'meta' => 'Insidescore sub exp',
                'icon' => 'bi-person-x',
                'tone' => 'orange',
                'url' => $this->inmateAccountsUrl('expired', 'renewals'),
                'alert' => $inmateExpired > 0 || (int) now()->day === 24,
            ],
            [
                'label' => 'Orders today',
                'value' => $orders['today'],
                'meta' => number_format($orders['total']) . ' all-time',
                'icon' => 'bi-receipt',
                'tone' => 'orange',
                'url' => $this->usersUrl(),
                'alert' => false,
            ],
            [
                'label' => 'Logged in 24h',
                'value' => $loggedIn24h,
                'meta' => 'across all accounts',
                'icon' => 'bi-clock-history',
                'tone' => 'blue',
                'url' => $this->usersUrl('logged24h'),
                'alert' => false,
            ],
            [
                'label' => '4D ingest',
                'value' => $fourDCount,
                'meta' => $last4d
                    ? 'last import ' . $last4d->timezone(config('app.timezone'))->diffForHumans()
                    : 'no imports yet',
                'icon' => 'bi-database',
                'tone' => 'navy',
                'url' => $this->routeOrNull('twominutes-4d.index'),
                'alert' => $fourDCount === 0,
            ],
        ];
    }

    /**
     * @param  array{active:int,expired:int,none:int}  $subs
     * @return array<int, array<string, mixed>>
     */
    private function alerts(array $subs, int $emailCount, int $fourDCount, $last4d, int $inmateExpired): array
    {
        $alerts = [];

        if ($subs['expired'] > 0) {
            $alerts[] = [
                'level' => 'danger',
                'title' => $subs['expired'] . ' expired membership' . ($subs['expired'] === 1 ? '' : 's'),
                'body' => 'Open User Accounts and filter members whose plan has lapsed.',
                'href' => $this->usersUrl('expired', 'user'),
                'cta' => 'Review accounts',
            ];
        }

        if ($inmateExpired > 0) {
            $alerts[] = [
                'level' => 'danger',
                'title' => $inmateExpired . ' inmate subscription' . ($inmateExpired === 1 ? '' : 's') . ' expired',
                'body' => 'Open Insidescore Inmate Accounts and renew or update Sub Exp dates.',
                'href' => $this->inmateAccountsUrl('expired', 'renewals'),
                'cta' => 'Review inmate accounts',
            ];
        }

        if ((int) now()->day === 24) {
            $alerts[] = [
                'level' => 'warn',
                'title' => 'Renewals day — review expired inmate subs',
                'body' => 'It is the 24th. Help manage Insidescore renewals (+30 days) for expired accounts.',
                'href' => $this->inmateAccountsUrl('expired', 'renewals'),
                'cta' => 'Open renewals',
            ];
        }

        if ($subs['none'] > 0) {
            $alerts[] = [
                'level' => 'warn',
                'title' => $subs['none'] . ' member' . ($subs['none'] === 1 ? '' : 's') . ' with no plan',
                'body' => 'They can still log in, but have no active gateway subscription.',
                'href' => $this->usersUrl('none', 'user'),
                'cta' => 'User Accounts',
            ];
        }

        if ($fourDCount === 0) {
            $alerts[] = [
                'level' => 'warn',
                'title' => 'No 4D ingest rows',
                'body' => 'Import a daily TXT / XLSX feed so Matrix boards have data.',
                'href' => $this->routeOrNull('twominutes-4d.index'),
                'cta' => 'Open ingest',
            ];
        } elseif ($last4d && $last4d->lt(now()->subDays(3))) {
            $alerts[] = [
                'level' => 'warn',
                'title' => '4D ingest looks stale',
                'body' => 'Last row created ' . $last4d->timezone(config('app.timezone'))->diffForHumans() . '.',
                'href' => $this->routeOrNull('twominutes-4d.index'),
                'cta' => 'Import now',
            ];
        }

        if ($emailCount === 0) {
            $alerts[] = [
                'level' => 'info',
                'title' => 'Email list is empty',
                'body' => 'Add subscribers before running Email Sender campaigns.',
                'href' => $this->routeOrNull('email-list.index'),
                'cta' => 'Email List',
            ];
        }

        return $alerts;
    }

    /**
     * @return array<int, array{label:string,href:?string,icon:string,primary:bool}>
     */
    private function quickActions(): array
    {
        $items = [
            ['label' => 'User Accounts', 'route' => 'users.index', 'icon' => 'bi-people', 'primary' => true],
            ['label' => '4D Ingest', 'route' => 'twominutes-4d.index', 'icon' => 'bi-upload', 'primary' => true],
            ['label' => 'Email Sender', 'route' => 'email-sender.index', 'icon' => 'bi-send', 'primary' => false],
            ['label' => 'MLB 2026 Admin', 'route' => 'mlb2026.admin', 'icon' => 'bi-graph-up', 'primary' => false],
            ['label' => '2 Mins Admin', 'route' => 'twomins-admin.index', 'icon' => 'bi-trophy', 'primary' => false],
        ];

        $out = [];
        foreach ($items as $item) {
            $href = $this->routeOrNull($item['route']);
            if (!$href) {
                continue;
            }
            $out[] = [
                'label' => $item['label'],
                'href' => $href,
                'icon' => $item['icon'],
                'primary' => $item['primary'],
            ];
        }

        return $out;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function activity(): array
    {
        $items = [];

        foreach ($this->repository->recentOrders(6) as $order) {
            $when = $order->created_at ? \Carbon\Carbon::parse($order->created_at) : null;
            $who = $order->user_name ?: ($order->user_email ?: 'Member');
            $items[] = [
                'at' => $when ? $when->timestamp : 0,
                'when' => $when ? $when->timezone(config('app.timezone'))->diffForHumans() : '—',
                'title' => $order->label ?: 'Order',
                'meta' => $who . ' · ' . ucfirst((string) $order->kind) . ' · $' . number_format((float) $order->amount, 2),
                'icon' => 'bi-receipt',
                'tone' => 'orange',
            ];
        }

        foreach ($this->repository->recentLogins(6) as $login) {
            $when = $login->last_login_at ? \Carbon\Carbon::parse($login->last_login_at) : null;
            $role = ($login->privilege === 'User') ? 'Member' : 'Admin';
            $items[] = [
                'at' => $when ? $when->timestamp : 0,
                'when' => $when ? $when->timezone(config('app.timezone'))->diffForHumans() : '—',
                'title' => ($login->name ?: 'User') . ' signed in',
                'meta' => $role . ' · ' . ($login->email ?: ''),
                'icon' => 'bi-box-arrow-in-right',
                'tone' => 'blue',
            ];
        }

        usort($items, static fn ($a, $b) => ($b['at'] <=> $a['at']));

        return array_slice($items, 0, 10);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function modules(): array
    {
        $defs = [
            [
                'title' => 'NBA',
                'icon' => 'bi-trophy',
                'tone' => 'orange',
                'blurb' => '2Mins boards, SOU, and 4-Core tools.',
                'primary' => 'nba2mins.index',
                'links' => [
                    ['label' => 'NBA2Mins', 'url' => 'nba2mins.index'],
                    ['label' => 'NBA2Mins SOU', 'url' => 'sousettings'],
                    ['label' => 'CBB2Mins', 'url' => 'cbbsettings'],
                    ['label' => 'CBB2Mins SOU', 'url' => 'cbbsousettings'],
                    ['label' => 'NBA 4 Core', 'url' => 'nba4'],
                    ['label' => 'WNBA 4 Core', 'url' => 'wnba4'],
                    ['label' => 'CBB 4 Core', 'url' => 'cbb4'],
                    ['label' => 'CBB Upcoming', 'url' => 'cbbgames.index'],
                ],
            ],
            [
                'title' => 'MLB',
                'icon' => 'bi-graph-up',
                'tone' => 'green',
                'blurb' => 'Classic 2Mins and 2026 Matrix admin.',
                'primary' => 'mlb2026.admin',
                'links' => [
                    ['label' => 'MLB2Mins', 'url' => 'mlbsettings'],
                    ['label' => 'MLB 2026 Dashboard', 'url' => 'mlb2026.admin'],
                ],
            ],
            [
                'title' => 'NFL',
                'icon' => 'bi-lightning-charge',
                'tone' => 'navy',
                'blurb' => 'NFL 2Mins, SOU, 4-Core, and games.',
                'primary' => 'nflsettings',
                'links' => [
                    ['label' => 'NFL2Mins', 'url' => 'nflsettings'],
                    ['label' => 'NFL2Mins SOU', 'url' => 'nflsousettings'],
                    ['label' => 'NFL 4 Core', 'url' => 'nfl4'],
                    ['label' => 'NFL Games', 'url' => 'nflgames.index'],
                ],
            ],
            [
                'title' => 'CFB',
                'icon' => 'bi-flag',
                'tone' => 'blue',
                'blurb' => 'CFB boards, playoffs Top 24, and ATS tools.',
                'primary' => 'cfbsettings',
                'links' => [
                    ['label' => 'CFB2Mins', 'url' => 'cfbsettings'],
                    ['label' => 'CFB2Mins SOU', 'url' => 'cfbsousettings'],
                    ['label' => 'CFB 4 Core', 'url' => 'cfb4'],
                    ['label' => 'CFB Games', 'url' => 'cbfgames.index'],
                    ['label' => 'Top 24', 'url' => 'cfbTop24'],
                    ['label' => 'ATS Results', 'url' => 'cfbAtsResults'],
                ],
            ],
            [
                'title' => '2 Mins from 4D',
                'icon' => 'bi-grid-3x3-gap',
                'tone' => 'orange',
                'blurb' => 'Daily ingest and public matrix boards.',
                'primary' => 'twominutes-4d.index',
                'links' => [
                    ['label' => 'Admin ingest', 'url' => 'twominutes-4d.index'],
                    ['label' => 'Matrix board', 'url' => 'twominutes-matrix'],
                    ['label' => 'Complex board', 'url' => 'twominutes-complex'],
                ],
            ],
            [
                'title' => 'Settings',
                'icon' => 'bi-gear',
                'tone' => 'navy',
                'blurb' => 'Accounts, email, teams, and site chrome.',
                'primary' => 'users.index',
                'links' => [
                    ['label' => 'User Accounts', 'url' => 'users.index'],
                    ['label' => 'Home Settings', 'url' => 'home.settings'],
                    ['label' => "BOBO's", 'url' => 'bobos.index'],
                    ['label' => 'Romper Lobby', 'url' => 'romper-lobby.marquee-heroes'],
                    ['label' => 'Edit Teams', 'url' => 'teams.index'],
                    ['label' => 'Email List', 'url' => 'email-list.index'],
                    ['label' => 'Email Sender', 'url' => 'email-sender.index'],
                ],
            ],
            [
                'title' => 'Content & Ops',
                'icon' => 'bi-layout-text-window-reverse',
                'tone' => 'blue',
                'blurb' => 'Blogs, Insidescore, and mailbox tools.',
                'primary' => 'blogs.admin.index',
                'links' => [
                    ['label' => 'Blogs', 'url' => 'blogs.admin.index'],
                    ['label' => 'Insidescore accounts', 'url' => 'inmate-accounts.index'],
                    ['label' => 'Live Chat Admin', 'url' => 'live-chat.admin.index'],
                    ['label' => 'Mailbox', 'url' => 'mailbox.index'],
                ],
            ],
        ];

        $out = [];
        foreach ($defs as $def) {
            $links = $this->safeLinks($def['links'], $def['primary'] ?? null);
            if ($links === []) {
                continue;
            }
            $primary = null;
            $secondary = [];
            foreach ($links as $link) {
                if (!empty($link['is_primary']) && $primary === null) {
                    $primary = $link;
                } else {
                    $secondary[] = $link;
                }
            }
            if ($primary === null) {
                $primary = array_shift($secondary);
            }

            $out[] = [
                'title' => $def['title'],
                'icon' => $def['icon'],
                'tone' => $def['tone'],
                'blurb' => $def['blurb'],
                'primary' => $primary,
                'links' => $secondary,
            ];
        }

        return $out;
    }

    /**
     * @param  array<int, array{label:string,url:string}>  $items
     * @return array<int, array{label:string,href:string,is_primary:bool}>
     */
    private function safeLinks(array $items, ?string $primaryRoute = null): array
    {
        $out = [];
        foreach ($items as $item) {
            $name = $item['url'];
            $href = $this->routeOrNull($name);
            if (!$href) {
                continue;
            }
            $out[] = [
                'label' => $item['label'],
                'href' => $href,
                'is_primary' => $primaryRoute !== null && $primaryRoute === $name,
            ];
        }

        return $out;
    }

    private function routeOrNull(string $name): ?string
    {
        if (!Route::has($name)) {
            return null;
        }
        try {
            return route($name);
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function usersUrl(?string $focus = null, ?string $type = null): ?string
    {
        if (!Route::has('users.index')) {
            return null;
        }

        $query = [];
        if ($type !== null && $type !== '') {
            $query['type'] = $type;
        }
        if ($focus !== null && $focus !== '') {
            $query['focus'] = $focus;
        }

        try {
            return $query === []
                ? route('users.index')
                : route('users.index', $query);
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function inmateAccountsUrl(?string $focus = null, ?string $mode = null): ?string
    {
        if (!Route::has('inmate-accounts.index')) {
            return null;
        }

        $query = [];
        if ($focus !== null && $focus !== '') {
            $query['focus'] = $focus;
        }
        if ($mode !== null && $mode !== '') {
            $query['mode'] = $mode;
        }

        try {
            return $query === []
                ? route('inmate-accounts.index')
                : route('inmate-accounts.index', $query);
        } catch (\Throwable $e) {
            return null;
        }
    }
}
