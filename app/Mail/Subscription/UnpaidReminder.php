<?php

namespace App\Mail\Subscription;

use App\Models\Agreement;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UnpaidReminder extends Mailable
{
    use Queueable;
    use SerializesModels;

    /**
     * Create a new message instance.
     *
     * @param Agreement $agreementId
     */
    public function __construct(private mixed $company, private mixed $subscription) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Unpaid Reminder', // Use the subject from input or default to the translated subject
        );
    }

    public function build()
    {
        return $this->subject(__('email.subscription.unpaid_reminder_subject'))
            ->view('emails.Subscription.unpaid_reminder')
            ->with([
                'body' => $this->company,
                'subscription' => $this->subscription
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
