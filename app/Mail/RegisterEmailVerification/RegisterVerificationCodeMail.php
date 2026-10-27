<?php

namespace App\Mail\RegisterEmailVerification;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RegisterVerificationCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $code
    ) {
    }

    public function build(): self
    {
        return $this->subject('Your SportsData verification code')
            ->view('emails.register-email-verification.code', [
                'code' => $this->code,
                'registerUrl' => 'https://sportsdata.com/register',
            ]);
    }
}
