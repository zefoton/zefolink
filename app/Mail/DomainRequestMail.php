<?php

namespace App\Mail;

use App\Models\DomainRequest;
use App\Support\SiteSettings;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Notify a user about the outcome of their custom-domain request. The subject
 * and body are written by the admin in the review form. Default mailer is
 * "log" — real delivery needs SMTP configured in .env.
 */
class DomainRequestMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public DomainRequest $domainRequest,
        string $subject,
        public string $body,
    ) {
        $this->subject = $subject;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            to: [$this->domainRequest->email],
            subject: $this->subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.domain-request',
            with: [
                'request' => $this->domainRequest,
                'body' => $this->body,
                'mainDomain' => SiteSettings::baseHost(),
            ],
        );
    }
}
