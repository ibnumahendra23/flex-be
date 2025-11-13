<?php

namespace App\Mail\Appointment;

use App\Models\Agreement;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AppointmentSend extends Mailable
{
    use Queueable;
    use SerializesModels;

    /**
     * Create a new message instance.
     *
     * @param Agreement $agreementId
     */
    public function __construct(private mixed $lead, private mixed $appointment, private mixed $mailTemplate) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        // Decode lead JSON ke object
        $lead = is_string($this->lead) ? json_decode($this->lead) : $this->lead;
        $appointment = is_string($this->appointment) ? json_decode($this->appointment) : $this->appointment;

        // Mapping placeholder ke value
        $placeholders = [
            '[Naam]'         => $lead->name ?? '',
            '[Bedrijfsnaam]' => $lead->company->name ?? '',
            '[Referentie]'    => $appointment->appointment_number ?? '',
            '[Datum]'         => $lead->date ?? '',
        ];

        // Ganti placeholder dengan value
        $finalSubject = str_replace(array_keys($placeholders), array_values($placeholders), $this->mailTemplate->subject);
        return new Envelope(
            subject: $finalSubject
        );
    }

    public function build()
    {
        // Decode lead JSON ke object
        $lead = is_string($this->lead) ? json_decode($this->lead) : $this->lead;
        $appointment = is_string($this->appointment) ? json_decode($this->appointment) : $this->appointment;

        // Mapping placeholder ke value
        $placeholders = [
            '[Naam]'         => $lead->name ?? '',
            '[Bedrijfsnaam]' => $lead->company->name ?? '',
            '[Referentie]'    => $appointment->appointment_number ?? '',
            '[Datum]'         => $lead->date ?? '',
        ];

        // Ganti placeholder dengan value
        $finalBody = str_replace(array_keys($placeholders), array_values($placeholders), $this->mailTemplate->content);

        $portalUrl = $this->buildPortalUrl(data_get($lead, 'id'), data_get($appointment, 'id'));

        return $this->subject(__('email.appointment.subject'))
                    ->view('emails.Appointment.appointment')
                    ->with([
                        'body' => $finalBody,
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
        return [];
    }

    private function buildPortalUrl(?string $leadId, ?string $moduleId): ?string
    {
        if (empty($leadId) || empty($moduleId)) {
            return null;
        }

        $baseUrl = env('FRONTEND_URL') ?: config('app.url') ?: url('/');
        $baseUrl = rtrim($baseUrl, '/');

        return "{$baseUrl}/portal/{$leadId}/appointments/{$moduleId}";
    }
}
