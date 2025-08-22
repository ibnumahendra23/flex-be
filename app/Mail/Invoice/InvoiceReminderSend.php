<?php

namespace App\Mail\Invoice;

use App\Models\Invoice;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvoiceReminderSend extends Mailable
{
    use Queueable;
    use SerializesModels;

    /**
     * Create a new message instance.
     *
     * @param Invoice $invoiceId
     */
    public function __construct(
        private mixed $lead,
        private mixed $invoice,
        private mixed $mainCompany,
        ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Reminder', // Use the subject from input or default to the translated subject
        );
    }

    public function build()
    {
        return $this->subject(__('email.invoice.subject'))
                    ->view('emails.Invoice.reminder-invoice')
                    ->with([
                        'lead' => $this->lead,
                        'invoice' => $this->invoice,
                        'mainCompany' => $this->mainCompany,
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
