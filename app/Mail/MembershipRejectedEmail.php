<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class MembershipRejectedEmail extends Mailable
{
    public function __construct(public string $memberName)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'PPF Kuwait Membership Application Decision');
    }

    public function content(): Content
    {
        return new Content(view: 'admin.email.membership-rejected');
    }
}
