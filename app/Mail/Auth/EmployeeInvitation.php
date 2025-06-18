<?php

namespace App\Mail\Auth;

use App\Models\CompanyInvitation;
use App\Models\User;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EmployeeInvitation extends Mailable
{
    use Queueable;
    use SerializesModels;

    /**
     * Create a new message instance.
     *
     * @param User $user
     */
    public function __construct(private string $invitationId) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {

        $subject = __('email.invitation.subject', [
            'url' => 'url invitation',
        ]);

        assert(is_string($subject));

        return new Envelope(
            subject: $subject,
        );
    }

    public function build()
    {
        $invitation = CompanyInvitation::findOrFail($this->invitationId);

        return $this->subject(__('email.invitation.subject'))
                    ->view('emails.Invitation.employee')
                    ->with([
                        'user' => $invitation,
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
