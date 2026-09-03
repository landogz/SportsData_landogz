<?php

namespace App\Console\Commands;

use App\Models\MemberOrder;
use App\Models\User;
use App\Repositories\MemberCenter\MemberCenterRepository;
use App\Services\MemberCenter\MemberCenterService;
use Illuminate\Console\Command;

class GrantMemberAccessGrace extends Command
{
    protected $signature = 'member-access:grant-grace
                            {--days=30 : Days of weekly access to grant}
                            {--dry-run : List accounts without writing}';

    protected $description = 'Grant migration grace (weekly plan) to member accounts before MEMBER_ACCESS_ENFORCE flips on';

    public function handle(
        MemberCenterService $memberCenter,
        MemberCenterRepository $repository
    ): int {
        $days = max(1, (int) $this->option('days'));
        $dryRun = (bool) $this->option('dry-run');

        $alreadyGranted = MemberOrder::query()
            ->where('kind', 'migration_grace')
            ->pluck('user_id')
            ->all();

        $users = User::query()
            ->where('privilege', 'User')
            ->when($alreadyGranted !== [], fn ($q) => $q->whereNotIn('id', $alreadyGranted))
            ->where(function ($q) {
                $q->whereNull('subscription_expires_at')
                    ->orWhere('subscription_expires_at', '<', now());
            })
            ->orderBy('id')
            ->get();

        if ($users->isEmpty()) {
            $this->info('No eligible accounts found.');

            return self::SUCCESS;
        }

        $bar = $this->output->createProgressBar($users->count());
        $bar->start();

        foreach ($users as $user) {
            if ($dryRun) {
                $this->newLine();
                $this->line("Would grant {$user->email} (id {$user->id}) · {$days} days weekly");
            } else {
                $expires = now()->addDays($days);
                $memberCenter->grantSubscription($user, 'weekly', $expires, null);
                $repository->createOrder([
                    'user_id' => $user->id,
                    'kind' => 'migration_grace',
                    'plan_code' => 'weekly',
                    'label' => 'Migration grace · ' . $days . ' days',
                    'amount' => 0,
                    'status' => 'paid',
                    'meta' => [
                        'days' => $days,
                        'source' => 'member-access:grant-grace',
                        'grace_until' => config('member_access.grace_until'),
                    ],
                ]);
            }
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);
        $verb = $dryRun ? 'Would grant' : 'Granted';
        $this->info("{$verb} {$users->count()} account(s) a {$days}-day weekly grace period.");

        return self::SUCCESS;
    }
}
