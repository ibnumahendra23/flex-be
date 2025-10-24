<?php

namespace App\Mail\Quote;

use App\Models\Company;
use App\Models\Quote;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class QuotationSend extends Mailable
{
    use Queueable;
    use SerializesModels;

    /**
     * Create a new message instance.
     *
     * @param Quote $quoteId
     */
    public function __construct(private string $quoteId, private string $attachmentLink, private mixed $mainCompany, private mixed $input) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {

        $subject = __('email.quote.subject', [
            'quote' => 'Quotation',
        ]);

        assert(is_string($subject));

        return new Envelope(
            subject: $this->input['subject'] ?? $subject, // Use the subject from input or default to the translated subject
        );
    }

    public function build()
    {
        $quote = Quote::where('id', $this->quoteId)->with('leads.address', 'quoteItems')->first();
        $portalUrl = env('FRONTEND_URL') . '/portal/quotation/' . $quote->id;

        return $this->subject(__('email.quote.subject'))
            ->view('emails.Quotation.quotation')
            ->with([
                'body' => $this->input['body'],
                'quote' => $quote,
                'mainCompany' => $this->mainCompany,
                'portalUrl' => $portalUrl,
            ]);
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        $quote = Quote::with('quoteAttachments')->find($this->quoteId);
        $company = Company::find($this->mainCompany->id);
        $companyAttachments = $company->quotation_attachments->pluck('url')->toArray();

        // ambil semua path dari relasi quoteAttachments
        $quoteAttachments = $quote->quoteAttachments->pluck('url')->toArray();

        // gabungkan dengan $this->attachmentLink (pastikan ini array juga)
        $attachments = array_merge($quoteAttachments, (array) $this->attachmentLink, $companyAttachments);

        return $attachments;
    }
}
