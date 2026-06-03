<?php

namespace App\Mail;

use App\Models\JadwalManager;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class JadwalReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public $jadwal;
    public $bm;

    /**
     * Create a new message instance.
     */
    public function __construct(JadwalManager $jadwal, User $bm)
    {
        $this->jadwal = $jadwal;
        $this->bm = $bm;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pengingat Jadwal TASPEN: ' . $this->jadwal->judul,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.jadwal_reminder',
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
