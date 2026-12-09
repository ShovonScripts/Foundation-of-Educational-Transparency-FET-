<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Enums\NewsletterStatus;
use App\Mail\ContentPublishedMail;
use App\Models\NewsletterSubscriber;
use App\Services\ActivityLogService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendContentPublishedNotificationJob implements ShouldQueue
{
    use Dispatchable, Queueable;

    public int $timeout = 60;

    public function __construct(
        protected NewsletterSubscriber $subscriber,
        protected array $content
    ) {}

    public function handle(ActivityLogService $logger): void
    {
        if ($this->subscriber->status instanceof NewsletterStatus
            && $this->subscriber->status !== NewsletterStatus::Subscribed) {
            return;
        }

        try {
            Mail::to($this->subscriber->email)
                ->send(new ContentPublishedMail($this->subscriber, $this->content));

            $logger->log('newsletter_sent', 'sent', null, "Content notification sent to {$this->subscriber->email}", null, [
                'subscriber_id' => $this->subscriber->id,
                'content_type' => $this->content['type'] ?? null,
                'content_title' => $this->content['title'] ?? null,
            ]);
        } catch (\Throwable $e) {
            Log::error("Failed to send content notification to {$this->subscriber->email}: {$e->getMessage()}");

            $logger->log('newsletter_failed', 'failed', null, "Content notification failed for {$this->subscriber->email}", null, [
                'subscriber_id' => $this->subscriber->id,
                'content_type' => $this->content['type'] ?? null,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    public function uniqueId(): string
    {
        $title = $this->content['title'] ?? '';

        return "content_notification_{$this->subscriber->id}_".md5($this->content['type'].'_'.$title);
    }
}
