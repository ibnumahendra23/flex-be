<?php

namespace App\Mail\Invoice;

use App\Models\Company;
use App\Models\Invoice;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvoiceSend extends Mailable
{
    use Queueable;
    use SerializesModels;

    /**
     * Create a new message instance.
     *
     * @param Invoice $invoiceId
     */
    public function __construct(
        private string $invoiceId,
        private string $attachmentLink,
        private mixed $mainCompany,
        private mixed $input,
        private string $invoiceLink
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {

        $subject = __('email.invoice.subject');

        assert(is_string($subject));

        return new Envelope(
            subject: $this->input['subject'] ?? $subject, // Use the subject from input or default to the translated subject
        );
    }

    public function build()
    {
        $invoice = Invoice::where('id', $this->invoiceId)->with('lead', 'items')->first();
        $leadId = data_get($invoice->lead, 'id');
        $portalUrl = $this->buildPortalUrl($leadId, $invoice->id);

        return $this->subject(__('email.invoice.subject'))
            ->view('emails.Invoice.invoice')
            ->with([
                'body' => $this->input['body'],
                'invoice' => $invoice,
                'mainCompany' => $this->mainCompany,
                'portalUrl' => $portalUrl,
                'invoiceLink' => $this->invoiceLink,
            ]);
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        $invoice = Invoice::with('invoiceAttachments')->find($this->invoiceId);
        $company = Company::find($this->mainCompany->id);
        $companyAttachments = $company->invoice_attachments->pluck('url')->toArray();

        // ambil semua path dari relasi invoiceAttachments
        $invoiceAttachments = $invoice->invoiceAttachments->pluck('url')->toArray();

        // gabungkan dengan $this->attachmentLink (pastikan ini array juga)
        $attachments = array_merge($invoiceAttachments, (array) $this->attachmentLink, $companyAttachments);

        return $attachments;
    }

    private function buildPortalUrl(?string $leadId, ?string $moduleId): ?string
    {
        if (empty($leadId) || empty($moduleId)) {
            return null;
        }

        $baseUrl = env('FRONTEND_URL') ?: config('app.url') ?: url('/');
        $baseUrl = rtrim($baseUrl, '/');

        return "{$baseUrl}/portal/{$leadId}/invoices/{$moduleId}";
    }
}
