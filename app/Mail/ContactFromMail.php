<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;

class ContactFromMail extends Mailable
{
    use Queueable, SerializesModels;

    public array $data;

    /**
     * Create a new message instance.
     */
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Build the message (classic approach).
     */
    public function build()
    {
        return $this->from($this->data['email'], $this->data['name'])
                    ->subject($this->data['subject'] ?? 'Contact Form Message')
                    ->view('front.contact-mail')
                    ->with(['data' => $this->data]);
    }

    /**
     * Get the message content definition (new approach in Laravel 9+).
     */
    public function content(): Content
    {
        return new Content(
            view: 'front.contact-mail',
            with: ['data' => $this->data],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array
     */
    public function attachments(): array
    {
        return [];
    }
}
