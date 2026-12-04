<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class MembershipStatusUpdateEmail extends Mailable
{
    public function __construct(
        public string $memberName,
        public bool $forRenewal = false,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->forRenewal
            ? 'PPF Kuwait Membership Renewal Pending'
            : 'PPF Kuwait Membership Application Status Update');
    }

    public function content(): Content
    {
        return new Content(view: 'admin.email.membership-status-update');
    }
}
