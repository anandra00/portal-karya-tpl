<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendEmail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public string $resetLink;
    public string $recipientName;
    public int $expiresMinutes;
    public string $mailSubject;

    public function __construct(string $resetLink, string $recipientName = 'Pengguna', int $expiresMinutes = 60, string $mailSubject = 'Atur Ulang Kata Sandi - Portal TRPL SV IPB')
    {
        $this->resetLink = $resetLink;
        $this->recipientName = $recipientName;
        $this->expiresMinutes = $expiresMinutes;
        $this->mailSubject = $mailSubject;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->mailSubject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'forgot-password',
            with: [
                'resetLink' => $this->resetLink,
                'url' => $this->resetLink,
                'name' => $this->recipientName,
                'expires' => $this->expiresMinutes,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
