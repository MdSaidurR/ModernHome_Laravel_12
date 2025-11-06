<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OfferEmail extends Mailable
{
    use Queueable, SerializesModels;

    public string $recipientName;
    public string $emailMessage;
    public string $emailSubject;
    public ?string $attachmentPath;   // stored file path
    public ?string $attachmentName;   // original or clean file name

    /**
     * Create a new message instance.
     */
    public function __construct(
        string $recipientName,
        string $email_body,
        string $subject,
        ?string $attachmentPath = null,
        ?string $attachmentName = null
    ) {
        $this->recipientName  = $recipientName;
        $this->emailMessage   = $email_body;
        $this->emailSubject   = $subject;
        $this->attachmentPath = $attachmentPath;
        $this->attachmentName = $attachmentName;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->emailSubject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'admin.email.mail',
            with: [
                'recipientName' => $this->recipientName,
                'emailMessage'  => $this->emailMessage,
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
        if ($this->attachmentPath && file_exists($this->attachmentPath)) {
            return [
                Attachment::fromPath($this->attachmentPath)
                    ->as($this->attachmentName ?? basename($this->attachmentPath)),
            ];
        }

        return [];
    }

}
