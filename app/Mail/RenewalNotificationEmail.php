<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class RenewalNotificationEmail extends Mailable
{
    public function __construct(
        public string $memberName,
        public ?string $nextRenewalDate,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'PPF Kuwait Membership Renewal Confirmed');
    }

    public function content(): Content
    {
        return new Content(view: 'admin.email.renewal-notification');
    }
}
