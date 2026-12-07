<?php

namespace App\Console\Commands\Insidescore;

use App\Mail\Insidescore\RenewalNoticeMail;
use App\Models\InmateAccount;
use App\Repositories\Insidescore\Checkout\CheckoutOrderRepository;
use App\Services\Insidescore\Checkout\RenewalNoticeOptOutService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendRenewalNoticesCommand extends Command
{
    protected $signature = 'insidescore:send-renewal-notices
        {--date= : Run-as date YYYY-MM-DD in America/New_York}
        {--dry-run : Count only; do not send mail}';

    protected $description = 'Email payee contacts for InsideScore renewals (24th ET window). Bound query; mail only.';

    public function __construct(
        protected RenewalNoticeOptOutService $optOuts,
        protected CheckoutOrderRepository $orders
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $tz = 'America/New_York';
        $runDate = $this->option('date')
            ? Carbon::parse((string) $this->option('date'), $tz)->startOfDay()
            : Carbon::now($tz)->startOfDay();

        $past = (int) config('insidescore_checkout.renewal.window_past_days', 14);
        $ahead = (int) config('insidescore_checkout.renewal.window_ahead_days', 37);
        $defaultPackage = (string) config('insidescore_checkout.renewal.default_package', 'basic');
        $dryRun = (bool) $this->option('dry-run');

        $from = $runDate->copy()->subDays($past)->toDateString();
        $to = $runDate->copy()->addDays($ahead)->toDateString();

        $optedOut = array_flip($this->optOuts->optedOutEmails());

        $accounts = InmateAccount::query()
            ->whereNotNull('payee_email')
            ->where('payee_email', '!=', '')
            ->whereNotNull('sub_exp_date')
            ->whereBetween('sub_exp_date', [$from, $to])
            ->get(['id', 'name', 'inmate_id', 'payee_email', 'sub_exp_date']);

        $sent = 0;
        $skippedNoEmail = 0;
        $skippedOptOut = 0;
        $skippedOutOfWindow = 0; // reserved — query already bounds window
        $failed = 0;

        $grouped = [];
        foreach ($accounts as $account) {
            $email = strtolower(trim((string) $account->payee_email));
            if ($email === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $skippedNoEmail++;
                continue;
            }
            if (isset($optedOut[$email])) {
                $skippedOptOut++;
                continue;
            }
            $grouped[$email][] = $account;
        }

        foreach ($grouped as $email => $rows) {
            $inmates = [];
            foreach ($rows as $row) {
                $inmateId = (string) $row->inmate_id;
                $package = $this->orders->lastPackageCodeForInmate($inmateId) ?: $defaultPackage;
                $inmates[] = [
                    'name' => (string) $row->name,
                    'inmate_id' => $inmateId,
                    'sub_exp_date' => $row->sub_exp_date ? $row->sub_exp_date->format('Y-m-d') : '',
                    'pay_url' => route('insidescore.checkout', [
                        'inmate' => $inmateId,
                        'package' => $package,
                    ], true),
                ];
            }

            usort($inmates, fn ($a, $b) => strcmp($a['sub_exp_date'], $b['sub_exp_date']));

            if ($dryRun) {
                $sent++;
                continue;
            }

            try {
                Mail::to($email)->send(new RenewalNoticeMail(
                    $inmates,
                    $this->optOuts->unsubscribeUrl($email)
                ));
                $sent++;
            } catch (Throwable $e) {
                report($e);
                $failed++;
                $this->error($email.': '.$e->getMessage());
            }
        }

        $this->info(sprintf(
            'insidescore:send-renewal-notices date=%s dry_run=%s sent=%d skipped_no_email=%d skipped_opt_out=%d skipped_out_of_window=%d failed=%d candidates=%d',
            $runDate->toDateString(),
            $dryRun ? '1' : '0',
            $sent,
            $skippedNoEmail,
            $skippedOptOut,
            $skippedOutOfWindow,
            $failed,
            $accounts->count()
        ));

        return 0;
    }
}
