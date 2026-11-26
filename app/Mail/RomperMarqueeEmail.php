<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RomperMarqueeEmail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  array<int, string>  $recipients
     */
    public function __construct(
        public array $recipients,
        public string $emailSubject,
        public string $letterHtml
    ) {}

    public function build()
    {
        return $this->subject($this->emailSubject)
            ->to($this->recipients)
            ->view('emails.raw-html', ['emailBody' => $this->letterHtml]);
    }
}
