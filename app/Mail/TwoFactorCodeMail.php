<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class TwoFactorCodeMail extends Mailable
{
    public function __construct(
        public User $user,
        public string $code,
        public int $minutes,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: __('Your verification code'));
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.two-factor-code',
            text: 'emails.two-factor-code-text',
        );
    }
}
