<?php

namespace App\Mail;

use App\Models\Pengguna;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AccountDeactivatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public Pengguna $user;

    public function __construct(Pengguna $user)
    {
        $this->user = $user;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(config('mail.from.address'), config('mail.from.name')),
            replyTo: [
                new Address(config('mail.from.address'), config('mail.from.name')),
            ],
            subject: "Pemberitahuan Akun: Perubahan Status Akun INVENTA {$this->user->nama}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.account_deactivated',
            text: 'emails.account_deactivated_text',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
