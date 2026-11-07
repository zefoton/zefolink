<?php

namespace App\Mail;

use App\Support\SiteSettings;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ResetPasswordOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $code,
        public int $expiresMinutes = 15
    ) {}

    public function envelope(): Envelope
    {
        $siteName = SiteSettings::name();

        return new Envelope(
            subject: "[{$siteName}] Kode OTP Pemulihan Kata Sandi",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.reset-password-otp',
            with: [
                'code' => $this->code,
                'expiresMinutes' => $this->expiresMinutes,
                'siteName' => SiteSettings::name(),
                'baseUrl' => SiteSettings::baseUrl(),
            ],
        );
    }
}
