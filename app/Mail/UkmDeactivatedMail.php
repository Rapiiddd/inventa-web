<?php

namespace App\Mail;

use App\Models\Pengguna;
use App\Models\Ukm;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UkmDeactivatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public Ukm $ukm;
    public Pengguna $admin;

    public function __construct(Ukm $ukm, Pengguna $admin)
    {
        $this->ukm = $ukm;
        $this->admin = $admin;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(config('mail.from.address'), config('mail.from.name')),
            replyTo: [
                new Address(config('mail.from.address'), config('mail.from.name')),
            ],
            subject: "Pemberitahuan UKM: {$this->ukm->nama_ukm} Dinonaktifkan",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.ukm_deactivated',
            text: 'emails.ukm_deactivated_text',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
