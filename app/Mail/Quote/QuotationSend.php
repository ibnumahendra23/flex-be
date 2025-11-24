<?php

namespace App\Mail\Quote;

use App\Models\Company;
use App\Models\Quote;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Attachment;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Services\PdfStorageService;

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

        $subject = __('email.quote.subject');

        assert(is_string($subject));

        return new Envelope(
            subject: $this->input['subject'] ?? $subject, // Use the subject from input or default to the translated subject
        );
    }

    public function build()
    {
        $quote = Quote::where('id', $this->quoteId)->with('leads.address', 'quoteItems')->first();
        $leadId = optional($quote->leads->first())->id;
        $portalUrl = $this->buildPortalUrl($leadId, $quote->id);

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

        $quoteAttachments = $quote->quoteAttachments->pluck('url')->toArray();

        $fileName = PdfStorageService::buildFileName('Quotation', $quote->quote_number, (string) $quote->id);
        $pdfAttachment = Attachment::fromUrl($quote->pdf_url ?? $this->attachmentLink)
            ->as($fileName)
            ->withMime('application/pdf');

        $otherAttachments = collect(array_merge($quoteAttachments, $companyAttachments))
            ->filter()
            ->map(function ($url) {
                return Attachment::fromUrl($url);
            })
            ->all();

        return array_merge([$pdfAttachment], $otherAttachments);
    }

    private function buildPortalUrl(?string $leadId, ?string $moduleId): ?string
    {
        if (empty($leadId) || empty($moduleId)) {
            return null;
        }

        $baseUrl = env('FRONTEND_URL') ?: config('app.url') ?: url('/');
        $baseUrl = rtrim($baseUrl, '/');

        return "{$baseUrl}/portal/{$leadId}/quotes/{$moduleId}";
    }
}
