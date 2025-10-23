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

        return $this->subject($subject)
            ->view('emails.Auth.welcome-user')
            ->with([
                'user' => $this->user,
                'verificationCode' => $this->user->email_verification_code,
                'dashboardUrl' => config('app.frontend_url'),
                'languageLabel' => $languageLabel,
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

