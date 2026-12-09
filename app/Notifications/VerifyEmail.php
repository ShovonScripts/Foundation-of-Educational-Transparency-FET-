<?php

declare(strict_types=1);

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\URL;

class VerifyEmail extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Get the notification's channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Build the branded mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $siteName = config('fet.name', config('app.name'));
        $fromName = config('fet.email.mail_from_name') ?: $siteName;
        $expiresIn = (int) config('auth.verification.expire', 60);

        return (new MailMessage)
            ->subject('Verify Your Email Address')
            ->from(config('mail.from.address'), $fromName)
            ->view('emails.verify-email', [
                'user' => $notifiable,
                'verificationUrl' => $this->verificationUrl($notifiable),
                'siteName' => $siteName,
                'shortName' => config('fet.short_name'),
                'expiresIn' => $expiresIn,
            ])
            ->text('emails.verify-email-text', [
                'user' => $notifiable,
                'verificationUrl' => $this->verificationUrl($notifiable),
                'siteName' => $siteName,
                'expiresIn' => $expiresIn,
            ]);
    }

    /**
     * Get the signed verification URL for the given notifiable.
     */
    protected function verificationUrl(object $notifiable): string
    {
        return URL::temporarySignedRoute(
            'verification.verify',
            Carbon::now()->addMinutes((int) config('auth.verification.expire', 60)),
            [
                'id' => $notifiable->getKey(),
                'hash' => sha1($notifiable->getEmailForVerification()),
            ]
        );
    }
}
