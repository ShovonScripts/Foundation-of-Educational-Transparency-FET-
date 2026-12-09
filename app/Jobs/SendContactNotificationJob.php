<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\ContactMessage;
use App\Services\ActivityLogService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendContactNotificationJob implements ShouldQueue
{
    use Dispatchable, Queueable;

    public int $timeout = 60;

    public function __construct(
        public ContactMessage $message
    ) {}

    public function handle(ActivityLogService $logger): void
    {
        $adminEmail = config('mail.from.address');
        if (! $adminEmail || $adminEmail === 'hello@example.com') {
            return;
        }

        try {
            Mail::send([], [], function ($message) use ($adminEmail) {
                $message->to($adminEmail)
                    ->subject("New Contact Message: {$this->message->subject}")
                    ->replyTo($this->message->email)
                    ->html(view('emails.contact-notification', [
                        'message' => $this->message,
                    ])->render());
            });

            $logger->log('contact_notification', 'sent', $this->message->id, "Contact notification sent for #{$this->message->id}", null, [
                'contact_id' => $this->message->id,
                'email' => $this->message->email,
            ]);
        } catch (\Throwable $e) {
            Log::error("Failed to send contact notification for #{$this->message->id}: {$e->getMessage()}");
            throw $e;
        }
    }

    public function uniqueId(): string
    {
        return "contact_notification_{$this->message->id}";
    }
}
