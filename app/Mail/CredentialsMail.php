<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CredentialsMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $name,
        public string $badgeNumber,
        public string $role,
        public string $setupUrl,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Account Access – Kogi State Cybercrime Investigation System',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.credentials',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
