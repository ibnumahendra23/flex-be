<?php

namespace App\Mail\General;

use App\Models\Agreement;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class GreetingSend extends Mailable
{
    use Queueable;
    use SerializesModels;

    /**
     * Create a new message instance.
     *
     * @param Agreement $agreementId
     */
    public function __construct(private string $user) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Gefeliciteerd! Uw registratie is geslaagd'
        );
    }

    public function build()
    {
        \Log::info("register" . $this->user);
        // Mapping placeholder ke value
        $user = is_string($this->user) ? json_decode($this->user) : $this->user;
        $placeholders = [
            '[Naam]'         => $user->name,
        ];
        $mailTemplate = 'Hallo [Naam]. Uw registratie is met succes voltooid. We zijn blij u als lid te verwelkomen. U kunt nu inloggen en beginnen met het verkennen van onze diensten.';

        // Ganti placeholder dengan value
        $finalBody = str_replace(array_keys($placeholders), array_values($placeholders), $mailTemplate);

        return $this->subject(__('email.general.greeting.subject'))
            ->view('emails.General.greeting')
            ->with([
                'body' => $finalBody,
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
