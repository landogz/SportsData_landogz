<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TestEmailCommand extends Command
{
    protected $signature = 'email:test {address? : Optional recipient email (default: MAIL_FROM_ADDRESS)}';
    protected $description = 'Send a test email to verify mail configuration.';

    public function handle()
    {
        $to = $this->argument('address') ?: config('mail.from.address');

        if (empty($to) || !filter_var($to, FILTER_VALIDATE_EMAIL)) {
            $this->error('Provide a valid email address or set MAIL_FROM_ADDRESS in .env');
            return 1;
        }

        $this->info("Sending test email to: {$to}");

        try {
            Mail::raw(
                "This is a test email from " . config('app.name') . ".\n\nSent at: " . now()->toDateTimeString() . "\n\nIf you received this, your mail configuration is working.",
                function ($message) use ($to) {
                    $message->to($to)
                        ->subject('Test Email - ' . config('app.name'));
                }
            );
            $this->info('Test email sent successfully.');
            return 0;
        } catch (\Throwable $e) {
            $this->error('Failed to send test email: ' . $e->getMessage());
            return 1;
        }
    }
}
