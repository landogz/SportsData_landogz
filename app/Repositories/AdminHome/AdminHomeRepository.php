<?php

namespace App\Repositories\AdminHome;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminHomeRepository
{
    /**
     * @return array{total:int,admins:int,members:int}
     */
    public function userCounts(): array
    {
        if (!Schema::hasTable('users')) {
            return ['total' => 0, 'admins' => 0, 'members' => 0];
        }

        $row = DB::table('users')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN privilege = 'User' THEN 1 ELSE 0 END) as members")
            ->selectRaw("SUM(CASE WHEN privilege IS NULL OR privilege = '' OR privilege <> 'User' THEN 1 ELSE 0 END) as admins")
            ->first();

        return [
            'total' => (int) ($row->total ?? 0),
            'admins' => (int) ($row->admins ?? 0),
            'members' => (int) ($row->members ?? 0),
        ];
    }

    /**
     * @return array{active:int,expired:int,none:int}
     */
    public function subscriptionCounts(): array
    {
        if (!Schema::hasTable('users') || !Schema::hasColumn('users', 'subscription_expires_at')) {
            return ['active' => 0, 'expired' => 0, 'none' => 0];
        }

        $now = now();
        $active = (int) DB::table('users')
            ->where('privilege', 'User')
            ->whereNotNull('subscription_plan')
            ->where('subscription_expires_at', '>', $now)
            ->count();
        $expired = (int) DB::table('users')
            ->where('privilege', 'User')
            ->whereNotNull('subscription_expires_at')
            ->where('subscription_expires_at', '<=', $now)
            ->count();
        $totalMembers = (int) DB::table('users')->where('privilege', 'User')->count();
        $none = max(0, $totalMembers - $active - $expired);

        return [
            'active' => $active,
            'expired' => $expired,
            'none' => $none,
        ];
    }

    /**
     * @return array{total:int,today:int}
     */
    public function orderCounts(): array
    {
        if (!Schema::hasTable('member_orders')) {
            return ['total' => 0, 'today' => 0];
        }

        return [
            'total' => (int) DB::table('member_orders')->count(),
            'today' => (int) DB::table('member_orders')->whereDate('created_at', now()->toDateString())->count(),
        ];
    }

    public function emailListCount(): int
    {
        if (!Schema::hasTable('email_list')) {
            return 0;
        }

        return (int) DB::table('email_list')->count();
    }

    public function teamsCount(): int
    {
        if (!Schema::hasTable('teams')) {
            return 0;
        }

        return (int) DB::table('teams')->count();
    }

    public function twominutes4dCount(): int
    {
        if (!Schema::hasTable('twominutes_4d_records')) {
            return 0;
        }

        return (int) DB::table('twominutes_4d_records')->count();
    }

    public function loggedInLast24hCount(): int
    {
        if (!Schema::hasTable('users') || !Schema::hasColumn('users', 'last_login_at')) {
            return 0;
        }

        return (int) DB::table('users')
            ->where('last_login_at', '>=', now()->subDay())
            ->count();
    }

    public function inmateExpiredCount(): int
    {
        if (!Schema::hasTable('inmate_accounts') || !Schema::hasColumn('inmate_accounts', 'sub_exp_date')) {
            return 0;
        }

        return (int) DB::table('inmate_accounts')
            ->whereNotNull('sub_exp_date')
            ->whereDate('sub_exp_date', '<=', now()->toDateString())
            ->count();
    }

    public function last4dActivityAt(): ?Carbon
    {
        if (!Schema::hasTable('twominutes_4d_records') || !Schema::hasColumn('twominutes_4d_records', 'created_at')) {
            return null;
        }

        $raw = DB::table('twominutes_4d_records')->max('created_at');

        return $raw ? Carbon::parse($raw) : null;
    }

    /**
     * @return Collection<int, object>
     */
    public function recentOrders(int $limit = 6): Collection
    {
        if (!Schema::hasTable('member_orders')) {
            return collect();
        }

        return DB::table('member_orders')
            ->leftJoin('users', 'users.id', '=', 'member_orders.user_id')
            ->orderByDesc('member_orders.id')
            ->limit($limit)
            ->get([
                'member_orders.id',
                'member_orders.label',
                'member_orders.kind',
                'member_orders.amount',
                'member_orders.status',
                'member_orders.created_at',
                'users.name as user_name',
                'users.email as user_email',
            ]);
    }

    /**
     * @return Collection<int, object>
     */
    public function recentLogins(int $limit = 6): Collection
    {
        if (!Schema::hasTable('users') || !Schema::hasColumn('users', 'last_login_at')) {
            return collect();
        }

        return DB::table('users')
            ->whereNotNull('last_login_at')
            ->orderByDesc('last_login_at')
            ->limit($limit)
            ->get(['id', 'name', 'email', 'privilege', 'last_login_at']);
    }
}
