<?php

namespace App\Mail;

use App\Models\Pengguna;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Headers;
use Illuminate\Queue\SerializesModels;

class SecurityAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public Pengguna $user;
    public string $changeType; // 'email' atau 'password'
    public string $time;
    public ?string $ipAddress;
    public ?string $location;
    public ?string $device;
    public ?string $oldEmail;
    public ?string $newEmail;
    public bool $byAdmin;

    /**
     * Create a new message instance.
     */
    public function __construct(
        Pengguna $user,
        string $changeType,
        string $time,
        ?string $ipAddress = null,
        ?string $location = null,
        ?string $device = null,
        ?string $oldEmail = null,
        ?string $newEmail = null,
        bool $byAdmin = false
    ) {
        $this->user = $user;
        $this->changeType = $changeType;
        $this->time = $time;
        $this->ipAddress = $ipAddress;
        $this->location = $location;
        $this->device = $device;
        $this->oldEmail = $oldEmail;
        $this->newEmail = $newEmail;
        $this->byAdmin = $byAdmin;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = $this->changeType === 'email'
            ? 'Pemberitahuan Akun: Alamat Email INVENTA Diperbarui'
            : 'Pemberitahuan Akun: Kata Sandi INVENTA Diperbarui';

        return new Envelope(
            from: new Address(config('mail.from.address'), config('mail.from.name')),
            replyTo: [
                new Address(config('mail.from.address'), config('mail.from.name')),
            ],
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.security_alert',
            text: 'emails.security_alert_text',
        );
    }

    /**
     * Get the message headers.
     */
    public function headers(): Headers
    {
        return new Headers(
            text: [
                'X-Auto-Response-Suppress' => 'OOF, AutoReply',
                'Precedence' => 'bulk',
                'Auto-Submitted' => 'auto-generated',
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
