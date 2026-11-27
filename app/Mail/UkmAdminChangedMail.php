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

class UkmAdminChangedMail extends Mailable
{
    use Queueable, SerializesModels;

    public Ukm $ukm;
    public Pengguna $oldAdmin;
    public ?Pengguna $newAdmin;

    public function __construct(Ukm $ukm, Pengguna $oldAdmin, ?Pengguna $newAdmin = null)
    {
        $this->ukm = $ukm;
        $this->oldAdmin = $oldAdmin;
        $this->newAdmin = $newAdmin;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(config('mail.from.address'), config('mail.from.name')),
            replyTo: [
                new Address(config('mail.from.address'), config('mail.from.name')),
            ],
            subject: "Pemberitahuan UKM: Pergantian Admin {$this->ukm->nama_ukm}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.ukm_admin_changed',
            text: 'emails.ukm_admin_changed_text',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
