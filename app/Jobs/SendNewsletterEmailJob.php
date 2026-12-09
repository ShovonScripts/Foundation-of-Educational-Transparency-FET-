<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\NewsletterSubscriber;
use App\Services\ActivityLogService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendNewsletterEmailJob implements ShouldQueue
{
    use Dispatchable, Queueable;

    public int $timeout = 60;

    public function __construct(
        protected NewsletterSubscriber $subscriber,
        protected string $subject,
        protected string $content
    ) {}

    public function handle(ActivityLogService $logger): void
    {
        try {
            Mail::send([], [], function ($message) {
                $message->to($this->subscriber->email)
                    ->subject($this->subject)
                    ->html($this->content);
            });

            $logger->log('newsletter_sent', 'sent', $this->subscriber->id, "Newsletter sent to {$this->subscriber->email}", null, [
                'subscriber_id' => $this->subscriber->id,
                'subject' => $this->subject,
            ]);
        } catch (\Throwable $e) {
            Log::error("Failed to send newsletter to {$this->subscriber->email}: {$e->getMessage()}");

            $logger->log('newsletter_failed', 'failed', $this->subscriber->id, "Newsletter failed for {$this->subscriber->email}", null, [
                'subscriber_id' => $this->subscriber->id,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    public function uniqueId(): string
    {
        return "newsletter_{$this->subscriber->id}_".md5($this->subject);
    }
}
