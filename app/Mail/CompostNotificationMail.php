<?php

namespace App\Mail;

use App\Models\CompostLog;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Queue\SerializesModels;

class CompostNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $log;
    public $type;

    /**
     * Create a new message instance.
     */
    public function __construct(CompostLog $log, string $type)
    {
        $this->log = $log;
        $this->type = $type;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = 'Notifikasi Setoran Sampah - Smart Compost Village';

        if ($this->type === 'submitted') {
            $subject = 'Setoran Sampah Berhasil Diterima - Smart Compost Village';
        } elseif ($this->type === 'reminder_h14') {
            $subject = 'Pengingat H-14: Proses Pengomposan Berlangsung - Smart Compost Village';
        } elseif ($this->type === 'reminder_h7') {
            $subject = 'Pengingat H-7: Proses Pengomposan Berlangsung - Smart Compost Village';
        } elseif ($this->type === 'reminder_h30') {
            $subject = 'Kematangan Kompos: Pengingat Hari Ke-30 - Smart Compost Village';
        } elseif ($this->type === 'reminder_h45') {
            $subject = 'Tahap Akhir Pengomposan: Pengingat Hari Ke-45 - Smart Compost Village';
        }

        return new Envelope(
            from: new Address('noreply@smartcompost.id', 'Smart Compost Village'),
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.compost-notification',
            with: [
                'log' => $this->log,
                'type' => $this->type,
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
