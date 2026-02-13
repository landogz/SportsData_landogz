<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BulkEmail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public array $recipients,
        public array $ccAddresses,
        public string $emailSubject,
        public string $emailBody,
        public array $attachmentFiles = [],
        public string $templateView = 'emails.bulk-email',
        public array $templateData = []
    ) {}

    public function build()
    {
        $mail = $this->subject($this->emailSubject)
            ->view($this->templateView, array_merge(
                ['emailBody' => $this->emailBody],
                $this->templateData
            ));

        $mail->to($this->recipients);
        if (!empty($this->ccAddresses)) {
            $mail->cc($this->ccAddresses);
        }

        foreach ($this->attachmentFiles as $file) {
            $path = is_array($file) ? ($file['path'] ?? null) : $file;
            $name = is_array($file) ? ($file['name'] ?? null) : null;
            if ($path && is_file($path)) {
                $mail->attach($path, $name ? ['as' => $name] : []);
            }
        }

        return $mail;
    }
}
