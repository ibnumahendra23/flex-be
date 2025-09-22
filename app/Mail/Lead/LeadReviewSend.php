<?php

namespace App\Mail\Lead;

use App\Models\Agreement;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LeadReviewSend extends Mailable
{
    use Queueable;
    use SerializesModels;

    /**
     * Create a new message instance.
     *
     * @param Agreement $agreementId
     */
    public function __construct(private string $subject, private string $body, private string $linkReview) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->subject, // Use the subject from input or default to the translated subject
        );
    }

    public function build()
    {
        return $this->subject(__('email.lead.subject'))
                    ->view('emails.Lead.lead')
                    ->with([
                        'body' => $this->body,
                        'linkReview' => $this->linkReview,
                    ]);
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
