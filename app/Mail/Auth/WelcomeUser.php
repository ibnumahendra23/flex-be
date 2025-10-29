<?php

namespace App\Mail\Auth;

use App\Enums\Language;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use ValueError;

class WelcomeUser extends Mailable
{
    use Queueable;
    use SerializesModels;

    /**
     * Create a new message instance.
     *
     * @param User $user
     */
    public function __construct(private User $user) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = __('email.welcome_user.subject', [
            'name' => $this->user->name,
            'app' => config('app.name'),
        ]);

        assert(is_string($subject));

        return new Envelope(
            subject: $subject,
        );
    }

    public function build()
    {
        $subject = __('email.welcome_user.subject', [
            'name' => $this->user->name,
            'app' => config('app.name'),
        ]);

        assert(is_string($subject));

        $languageLabel = null;

        if (!empty($this->user->language)) {
            try {
                $languageLabel = Language::from($this->user->language)->label();
            } catch (ValueError) {
                $languageLabel = null;
            }
        }

        $supportEmail = config('mail.from.address');
        $supportPhone = config('app.support_phone') ?? null;
        $companyName = config('app.name');
        $frontendUrl = config('app.frontend_url');
        $dashboardUrl = $frontendUrl ?: url('/');
        $privacyUrl = $frontendUrl ? rtrim($frontendUrl, '/') . '/privacy-policy' : url('/privacy');
        $termsUrl = $frontendUrl ? rtrim($frontendUrl, '/') . '/terms' : url('/terms');
        $viewOnlineUrl = $frontendUrl ?: url('/');

        return $this->subject($subject)
            ->view('emails.Auth.welcome-user')
            ->with([
                'user' => $this->user,
                'verificationCode' => $this->user->email_verification_code,
                'dashboardUrl' => $dashboardUrl,
                'languageLabel' => $languageLabel,
                'supportEmail' => $supportEmail,
                'supportPhone' => $supportPhone,
                'companyName' => $companyName,
                'logoUrl' => asset('assets/img/emails/logo.png'),
                'emailSubject' => $subject,
                'viewOnlineUrl' => $viewOnlineUrl,
                'privacyUrl' => $privacyUrl,
                'termsUrl' => $termsUrl,
                'visitUrl' => $frontendUrl ?: url('/'),
                'unsubscribeUrl' => $frontendUrl ? rtrim($frontendUrl, '/') . '/unsubscribe' : url('/unsubscribe'),
                'socialLinks' => [
                    'facebook' => config('services.facebook.url') ?? '#',
                    'instagram' => config('services.instagram.url') ?? '#',
                    'whatsapp' => config('services.whatsapp.url') ?? '#',
                    'location' => config('services.location.url') ?? '#',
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
