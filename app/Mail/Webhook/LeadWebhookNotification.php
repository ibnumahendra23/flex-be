<?php

namespace App\Mail\Webhook;

use App\Models\Company;
use App\Models\Lead;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LeadWebhookNotification extends Mailable
{
    use Queueable;
    use SerializesModels;

    public function __construct(
        protected Company $company,
        protected Lead $lead,
        protected ?string $message
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Nieuwe lead via WordPress',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.webhooks.lead-created',
            with: [
                'company' => $this->company,
                'lead' => $this->lead,
                'messageContent' => $this->message,
            ]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
