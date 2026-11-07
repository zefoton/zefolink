<?php

namespace App\Mail;

use App\Support\SiteSettings;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TestEmailMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $testedBy = 'Admin'
    ) {}

    public function envelope(): Envelope
    {
        $siteName = SiteSettings::name();

        return new Envelope(
            subject: "[{$siteName}] Uji Coba Pengiriman Email Berhasil",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.test-email',
            with: [
                'testedBy' => $this->testedBy,
                'siteName' => SiteSettings::name(),
                'baseUrl' => SiteSettings::baseUrl(),
                'mailer' => config('mail.default'),
                'host' => config('mail.mailers.smtp.host'),
            ],
        );
    }
}
