<?php

namespace App\Mail\Insidescore;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RenewalNoticeMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  array<int, array{name: string, inmate_id: string, sub_exp_date: string, pay_url: string}>  $inmates
     */
    public function __construct(
        public array $inmates,
        public string $unsubscribeUrl
    ) {
    }

    public function build()
    {
        $subject = 'InsideScore renewal — no auto-charge';

        return $this->subject($subject)
            ->view('emails.insidescore.renewal-notice')
            ->with([
                'inmates' => $this->inmates,
                'unsubscribeUrl' => $this->unsubscribeUrl,
            ]);
    }
}
