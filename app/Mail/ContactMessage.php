<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactMessage extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: 'dagohmeranda@gmail.com',
            subject: 'Nouveau message de contact - ProductReview',
            replyTo: $this->data['email'], // L'utilisateur reçoit la réponse s'il répond à l'email
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.contact',
            with: ['data' => $this->data]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}