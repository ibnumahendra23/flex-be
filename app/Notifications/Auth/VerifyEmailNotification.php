<?php

namespace App\Mail\Auth\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class VerifyEmailNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct() {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Welcome to Our Platform!')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('Thank you for registering! We\'re excited to have you on board.')
            ->action('Go to Dashboard', url(config('app.frontend_url')))
            ->line('If you have any questions, feel free to contact us.');
    }
}
