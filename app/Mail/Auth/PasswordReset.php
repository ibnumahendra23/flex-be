<?php

namespace App\Mail\Auth;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PasswordReset extends Mailable
{
    use Queueable;
    use SerializesModels;

    /**
     * Create a new message instance.
     *
     * @param User   $user
     * @param string $token
     *
     * @return void
     */
    public function __construct(private User $user, private string $token) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = __('email.password_reset.subject');

        assert(is_string($subject));

        return new Envelope(
            subject: $subject,
        );
    }

    public function build()
    {
        $subject = __('email.password_reset.subject');

        $supportEmail = config('mail.from.address');
        $supportPhone = config('app.support_phone') ?? null;
        $companyName = config('app.name');
        $frontendUrl = config('app.frontend_url');
        $privacyUrl = $frontendUrl ? rtrim($frontendUrl, '/') . '/privacy-policy' : url('/privacy');
        $termsUrl = $frontendUrl ? rtrim($frontendUrl, '/') . '/terms' : url('/terms');
        $viewOnlineUrl = $frontendUrl ?: url('/');

        return $this->subject($subject)
                    ->view('emails.Auth.forgot-password')
                    ->with([
                        'user' => $this->user,
                        'token' => $this->token,
                        'companyName' => $companyName,
                        'supportEmail' => $supportEmail,
                        'supportPhone' => $supportPhone,
                        'logoUrl' => asset('assets/img/emails/logo.png'),
                        'resetUrl' => $frontendUrl
                            ? rtrim($frontendUrl, '/') . '/reset-password?token=' . urlencode($this->token) . '&email=' . urlencode($this->user->email)
                            : url('/password/reset/' . $this->token . '?email=' . urlencode($this->user->email)),
                        'emailSubject' => $subject,
                        'viewOnlineUrl' => $viewOnlineUrl,
                        'privacyUrl' => $privacyUrl,
                        'termsUrl' => $termsUrl,
                        'visitUrl' => $frontendUrl ?: url('/'),
                        'unsubscribeUrl' => null,
                        'socialLinks' => [
                            'facebook' => config('services.facebook.url') ?? '#',
                            'instagram' => config('services.instagram.url') ?? '#',
                            'whatsapp' => config('services.whatsapp.url') ?? '#',
                            'location' => $frontendUrl ?: url('/'),
                        ],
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
