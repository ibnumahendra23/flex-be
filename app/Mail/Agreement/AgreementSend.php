<?php

namespace App\Mail\Agreement;

use App\Models\Agreement;
use App\Models\Company;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AgreementSend extends Mailable
{
    use Queueable;
    use SerializesModels;

    /**
     * Create a new message instance.
     *
     * @param Agreement $agreementId
     */
    public function __construct(private string $agreementId, private string $attachmentLink, private mixed $mainCompany, private mixed $input) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {

        $subject = __('email.agreement.subject');

        assert(is_string($subject));

        return new Envelope(
            subject: $this->input['subject'] ?? $subject, // Use the subject from input or default to the translated subject
        );
    }

    public function build()
    {
        $agreement = Agreement::where('id', $this->agreementId)->with('lead', 'agreementItems')->first();
        $leadId = optional($agreement->lead->first())->id;
        $portalUrl = $this->buildPortalUrl($leadId, $agreement->id);

        return $this->subject(__('email.agreement.subject'))
            ->view('emails.Agreement.agreement')
            ->with([
                'body' => $this->input['body'],
                'agreement' => $agreement,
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
        $agreement = Agreement::with('agremeentAttachments')->find($this->agreementId);
        $company = Company::find($this->mainCompany->id);
        $companyAttachments = $company->agreement_attachments->pluck('url')->toArray();

        // ambil semua path dari relasi agremeentAttachments
        $agremeentAttachments = $agreement->agremeentAttachments->pluck('url')->toArray();

        // gabungkan dengan $this->attachmentLink (pastikan ini array juga)
        $attachments = array_merge($agremeentAttachments, (array) $this->attachmentLink, $companyAttachments);
        return $attachments;
    }

    private function buildPortalUrl(?string $leadId, ?string $moduleId): ?string
    {
        if (empty($leadId) || empty($moduleId)) {
            return null;
        }

        $baseUrl = env('FRONTEND_URL') ?: config('app.url') ?: url('/');
        $baseUrl = rtrim($baseUrl, '/');

        return "{$baseUrl}/portal/{$leadId}/work-agreements/{$moduleId}";
    }
}
